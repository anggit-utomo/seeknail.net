<?php

declare(strict_types=1);

namespace App\ProviderGateway\Adapter;

use App\ProviderGateway\Contract\MarketDataProvider;
use App\ProviderGateway\Exception\ProviderErrorKind;
use App\ProviderGateway\Exception\ProviderException;
use App\ProviderGateway\Json\JsonNumber;
use App\ProviderGateway\Json\JsonObject;
use App\ProviderGateway\Json\LosslessJsonCodec;
use App\ProviderGateway\Quota\QuotaHeaderParser;
use App\ProviderGateway\Quota\QuotaMetadata;
use App\ProviderGateway\Response\Candle;
use App\ProviderGateway\Response\CandlesResponse;
use App\ProviderGateway\Response\Quote;
use App\ProviderGateway\Response\QuotesResponse;
use App\ProviderGateway\Response\ResponseCompleteness;
use App\ProviderGateway\Response\ResponseMetadata;
use App\ProviderGateway\Response\SearchResponse;
use App\ProviderGateway\Response\SearchResult;
use App\ProviderGateway\Response\SymbolDetails;
use App\ProviderGateway\Response\SymbolResponse;
use App\ProviderGateway\Transport\MockTransport;
use App\ProviderGateway\Transport\ProviderRequest;
use App\ProviderGateway\Transport\ProviderTransport;
use App\ProviderGateway\Transport\TransportFailure;
use App\ProviderGateway\Transport\TransportResponse;
use InvalidArgumentException;
use Throwable;

/**
 * Synthetic-only Equticks contract adapter. Live transports are rejected explicitly.
 */
final readonly class EquticksAdapter implements MarketDataProvider
{
    public function __construct(
        private ProviderTransport $transport,
        private LosslessJsonCodec $json,
    ) {
        if (!$transport instanceof MockTransport) {
            throw new InvalidArgumentException('Only the synthetic mock transport is authorized for this adapter.');
        }
    }

    public function search(string $query, string $market): SearchResponse
    {
        $this->assertBoundedString($query, 'Search query');
        if (!in_array($market, ['idx', 'us', 'japan', 'hongkong', 'crypto'], true)) {
            throw new InvalidArgumentException('Search market is outside the documented enum.');
        }

        [$root, $metadata] = $this->request('search', '/api/search', ['q' => $query, 'market' => $market]);
        $results = $this->requiredList($root, 'results', $metadata);
        $items = [];

        foreach ($results as $result) {
            if (!$result instanceof JsonObject) {
                throw $this->contractViolation($metadata);
            }
            $items[] = new SearchResult(
                $this->requiredString($result, 'symbol', $metadata),
                $this->requiredString($result, 'ticker', $metadata),
                $this->requiredString($result, 'exchange', $metadata),
                $this->requiredString($result, 'description', $metadata),
                $this->requiredString($result, 'type', $metadata),
                $result,
            );
        }

        return new SearchResponse($items, ResponseCompleteness::UNKNOWN, $metadata, $root);
    }

    public function symbol(string $symbol): SymbolResponse
    {
        $this->assertBoundedString($symbol, 'Symbol');
        [$root, $metadata] = $this->request('symbol', '/api/symbol', ['symbol' => $symbol]);
        $details = $this->requiredObject($root, 'symbol', $metadata);
        $resolutions = $this->requiredList($details, 'resolutions', $metadata);
        $stringResolutions = [];

        foreach ($resolutions as $resolution) {
            if (!is_string($resolution)) {
                throw $this->contractViolation($metadata);
            }
            $stringResolutions[] = $resolution;
        }

        $symbolDetails = new SymbolDetails(
            $this->requiredString($details, 'symbol', $metadata),
            $this->requiredString($details, 'ticker', $metadata),
            $this->requiredString($details, 'name', $metadata),
            $this->requiredString($details, 'exchange', $metadata),
            $this->requiredString($details, 'type', $metadata),
            $this->requiredString($details, 'currency', $metadata),
            $stringResolutions,
            $details,
        );

        return new SymbolResponse($symbolDetails, ResponseCompleteness::UNKNOWN, $metadata, $root);
    }

    public function candles(
        string $symbol,
        ?string $timeframe = null,
        ?int $count = null,
        ?string $adjustment = null,
        ?string $session = null,
    ): CandlesResponse {
        $this->assertBoundedString($symbol, 'Symbol');
        if ($timeframe !== null && !in_array($timeframe, ['1', '5', '15', '60', '240', 'D', 'W'], true)) {
            throw new InvalidArgumentException('Candle timeframe is outside the documented enum.');
        }
        if ($count !== null && $count < 1) {
            throw new InvalidArgumentException('Candle count must be a positive integer.');
        }
        if ($adjustment !== null) {
            $this->assertBoundedString($adjustment, 'Adjustment');
        }
        if ($session !== null) {
            $this->assertBoundedString($session, 'Session');
        }

        $query = ['symbol' => $symbol];
        foreach (['timeframe' => $timeframe, 'count' => $count, 'adjustment' => $adjustment, 'session' => $session] as $name => $value) {
            if ($value !== null) {
                $query[$name] = $value;
            }
        }

        [$root, $metadata] = $this->request('candles', '/api/candles', $query);
        $sourceCandles = $this->requiredList($root, 'candles', $metadata);
        $candles = [];

        foreach ($sourceCandles as $sourceCandle) {
            if (!$sourceCandle instanceof JsonObject) {
                throw $this->contractViolation($metadata);
            }

            $time = $this->requiredNumber($sourceCandle, 'time', $metadata);
            if (preg_match('/\A-?(?:0|[1-9][0-9]*)\z/', $time->lexeme) !== 1) {
                throw $this->contractViolation($metadata);
            }

            $candles[] = new Candle(
                $time,
                $this->requiredNumber($sourceCandle, 'open', $metadata),
                $this->requiredNumber($sourceCandle, 'high', $metadata),
                $this->requiredNumber($sourceCandle, 'low', $metadata),
                $this->requiredNumber($sourceCandle, 'close', $metadata),
                $this->requiredNumber($sourceCandle, 'volume', $metadata),
                $sourceCandle,
            );
        }

        $providerMetadata = null;
        if ($root->has('meta')) {
            $providerMetadata = $this->requiredObject($root, 'meta', $metadata);
            foreach (['requested', 'returned'] as $integerField) {
                if ($providerMetadata->has($integerField)) {
                    $number = $this->requiredNumber($providerMetadata, $integerField, $metadata);
                    if (preg_match('/\A(?:0|[1-9][0-9]*)\z/', $number->lexeme) !== 1) {
                        throw $this->contractViolation($metadata);
                    }
                }
            }
        }

        return new CandlesResponse(
            $candles,
            $providerMetadata,
            ResponseCompleteness::UNKNOWN,
            $metadata,
            $root,
        );
    }

    public function quotes(array $symbols): QuotesResponse
    {
        if (!array_is_list($symbols) || $symbols === []) {
            throw new InvalidArgumentException('Quotes require a non-empty list of symbols.');
        }

        $unique = [];
        foreach ($symbols as $symbol) {
            if (!is_string($symbol)) {
                throw new InvalidArgumentException('Quote symbols must be strings.');
            }
            $this->assertBoundedString($symbol, 'Symbol');
            if (str_contains($symbol, ',')) {
                throw new InvalidArgumentException('A quote symbol cannot contain the batch delimiter.');
            }
            if (isset($unique[$symbol])) {
                throw new InvalidArgumentException('Duplicate quote symbols are ambiguous.');
            }
            $unique[$symbol] = true;
        }

        [$root, $metadata] = $this->request(
            'quotes',
            '/api/quotes',
            ['symbols' => implode(',', $symbols)],
        );
        $sourceQuotes = $this->requiredObject($root, 'quotes', $metadata);
        $quotes = [];
        $returned = [];

        foreach ($sourceQuotes->members() as $member) {
            if (!$member->value instanceof JsonObject) {
                throw $this->contractViolation($metadata);
            }
            if (!isset($unique[$member->name])) {
                throw $this->contractViolation($metadata);
            }
            $quote = $member->value;
            $quoteSymbol = $this->requiredString($quote, 'symbol', $metadata);
            if ($quoteSymbol !== $member->name) {
                throw $this->contractViolation($metadata);
            }
            $quotes[] = new Quote(
                $member->name,
                $quoteSymbol,
                $this->requiredString($quote, 'ticker', $metadata),
                $this->requiredString($quote, 'name', $metadata),
                $this->requiredNumber($quote, 'last', $metadata),
                $this->requiredNumber($quote, 'change', $metadata),
                $this->requiredNumber($quote, 'changePercent', $metadata),
                $this->requiredString($quote, 'currency', $metadata),
                $quote,
            );
            $returned[$member->name] = true;
        }

        $missing = [];
        foreach ($symbols as $symbol) {
            if (!isset($returned[$symbol])) {
                $missing[] = $symbol;
            }
        }

        return new QuotesResponse(
            $quotes,
            array_values($symbols),
            $missing,
            ResponseCompleteness::UNKNOWN,
            $metadata,
            $root,
        );
    }

    /**
     * @param array<string, string|int> $query
     * @return array{JsonObject, ResponseMetadata}
     */
    private function request(string $operation, string $path, array $query): array
    {
        $response = $this->transport->send(new ProviderRequest($operation, 'GET', $path, $query));
        $quota = QuotaHeaderParser::parse($response->headers);

        if ($response->failure !== null) {
            $kind = $response->failure === TransportFailure::TIMEOUT
                ? ProviderErrorKind::TIMEOUT
                : ProviderErrorKind::TRANSPORT_FAILURE;
            throw new ProviderException($kind, null, $quota);
        }

        $status = $response->status;
        if ($status !== 200) {
            throw new ProviderException($this->classifyStatus($status), $status, $quota);
        }

        $metadata = new ResponseMetadata(
            $status,
            $this->header($response->headers, 'Content-Type'),
            $quota,
        );

        try {
            $root = $this->json->decode($response->body);
        } catch (Throwable $exception) {
            throw new ProviderException(ProviderErrorKind::MALFORMED_JSON, $status, $quota, $exception);
        }

        if (!$root instanceof JsonObject) {
            throw $this->contractViolation($metadata);
        }

        return [$root, $metadata];
    }

    private function classifyStatus(?int $status): ProviderErrorKind
    {
        return match (true) {
            $status === 400 => ProviderErrorKind::INVALID_REQUEST,
            $status === 401 => ProviderErrorKind::AUTHENTICATION,
            $status === 403 => ProviderErrorKind::AUTHORIZATION_OR_PLAN_LIMIT,
            $status === 404 => ProviderErrorKind::NOT_FOUND,
            $status === 429 => ProviderErrorKind::RATE_LIMITED,
            $status !== null && $status >= 500 && $status <= 599 => ProviderErrorKind::SERVER_ERROR,
            default => ProviderErrorKind::UNEXPECTED_STATUS,
        };
    }

    private function requiredObject(JsonObject $object, string $name, ResponseMetadata $metadata): JsonObject
    {
        if (!$object->has($name) || !$object->get($name) instanceof JsonObject) {
            throw $this->contractViolation($metadata);
        }

        return $object->get($name);
    }

    /**
     * @return list<mixed>
     */
    private function requiredList(JsonObject $object, string $name, ResponseMetadata $metadata): array
    {
        if (!$object->has($name) || !is_array($object->get($name)) || !array_is_list($object->get($name))) {
            throw $this->contractViolation($metadata);
        }

        return $object->get($name);
    }

    private function requiredString(JsonObject $object, string $name, ResponseMetadata $metadata): string
    {
        if (!$object->has($name) || !is_string($object->get($name))) {
            throw $this->contractViolation($metadata);
        }

        return $object->get($name);
    }

    private function requiredNumber(JsonObject $object, string $name, ResponseMetadata $metadata): JsonNumber
    {
        if (!$object->has($name) || !$object->get($name) instanceof JsonNumber) {
            throw $this->contractViolation($metadata);
        }

        return $object->get($name);
    }

    private function contractViolation(ResponseMetadata $metadata): ProviderException
    {
        return new ProviderException(
            ProviderErrorKind::CONTRACT_VIOLATION,
            $metadata->httpStatus,
            $metadata->quota,
        );
    }

    /**
     * @param array<string, string> $headers
     */
    private function header(array $headers, string $wantedName): ?string
    {
        $matches = [];
        foreach ($headers as $name => $value) {
            if (strcasecmp($name, $wantedName) === 0) {
                $matches[] = $value;
            }
        }

        return count($matches) === 1 ? $matches[0] : null;
    }

    private function assertBoundedString(string $value, string $field): void
    {
        if ($value === '' || strlen($value) > 256 || preg_match('//u', $value) !== 1) {
            throw new InvalidArgumentException($field . ' must be non-empty valid UTF-8 within the local 256-byte limit.');
        }
    }
}
