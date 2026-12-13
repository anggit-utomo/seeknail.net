<?php

declare(strict_types=1);

use App\ProviderGateway\Json\JsonNumber;
use App\ProviderGateway\Json\JsonObject;
use App\ProviderGateway\Json\LosslessJsonCodec;
use App\ProviderGateway\Adapter\EquticksAdapter;
use App\ProviderGateway\Exception\ProviderErrorKind;
use App\ProviderGateway\Exception\ProviderException;
use App\ProviderGateway\Quota\QuotaValueState;
use App\ProviderGateway\Response\ResponseCompleteness;
use App\ProviderGateway\Transport\MockTransport;
use App\ProviderGateway\Transport\ProviderRequest;
use App\ProviderGateway\Transport\ProviderTransport;
use App\ProviderGateway\Transport\TransportResponse;
use Marko\Testing\TestCase as MarkoTestCase;

uses(MarkoTestCase::class);

describe('M02.3 lossless JSON numeric codec', function (): void {
    beforeEach(function (): void {
        $this->codec = new LosslessJsonCodec();
    });

    it('preserves exact integer, fractional, exponent, sign, and trailing-zero lexemes', function (): void {
        $document = $this->codec->decode(
            '{"large":1234567890123456789012345678901234567890,'
            . '"precise":-12345678901234567890.12345678901234567890,'
            . '"small":0.0000000000000000000000000000000000000000000000000000000000000000000000000000000000000001,'
            . '"scientific":1.2300E-1000,"negative":-9.5,"zero":0}',
        );

        expect($document)->toBeInstanceOf(JsonObject::class)
            ->and($document->get('large'))->toBeInstanceOf(JsonNumber::class)
            ->and($document->get('large')->lexeme)->toBe('1234567890123456789012345678901234567890')
            ->and($document->get('precise')->lexeme)->toBe('-12345678901234567890.12345678901234567890')
            ->and($document->get('small')->lexeme)->toBe('0.0000000000000000000000000000000000000000000000000000000000000000000000000000000000000001')
            ->and($document->get('scientific')->lexeme)->toBe('1.2300E-1000')
            ->and($document->get('negative')->lexeme)->toBe('-9.5')
            ->and($document->get('zero')->lexeme)->toBe('0');
    });

    it('distinguishes number tokens, quoted numbers, null, zero, and missing members', function (): void {
        $document = $this->codec->decode('{"number":0,"string":"0","nullValue":null}');

        expect($document->get('number'))->toBeInstanceOf(JsonNumber::class)
            ->and($document->get('string'))->toBe('0')
            ->and($document->get('nullValue'))->toBeNull()
            ->and($document->has('missing'))->toBeFalse();
    });

    it('parses nested objects, arrays, booleans, and escaped strings', function (): void {
        $document = $this->codec->decode(
            '{"nested":[true,false,null,{"quote":"a \\"quote\\"","slash":"x\\\\y","unicode":"\\u0041"}]}',
        );
        $nested = $document->get('nested');

        expect($nested[0])->toBeTrue()
            ->and($nested[1])->toBeFalse()
            ->and($nested[2])->toBeNull()
            ->and($nested[3]->get('quote'))->toBe('a "quote"')
            ->and($nested[3]->get('slash'))->toBe('x\\y')
            ->and($nested[3]->get('unicode'))->toBe('A');
    });

    it('round-trips typed trees without changing numeric lexemes', function (): void {
        $json = '{"a":[999999999999999999999999999999,1.2300e+7],"b":"1.2300e+7","c":null}';
        $decoded = $this->codec->decode($json);
        $encoded = $this->codec->encode($decoded);
        $again = $this->codec->decode($encoded);

        expect($encoded)->toBe($json)
            ->and($again->get('a')[0]->lexeme)->toBe('999999999999999999999999999999')
            ->and($again->get('a')[1]->lexeme)->toBe('1.2300e+7')
            ->and($again->get('b'))->toBe('1.2300e+7')
            ->and($again->get('c'))->toBeNull();
    });

    it('rejects malformed JSON, malformed numbers, invalid strings, and duplicate decoded keys', function (): void {
        foreach ([
            '',
            '{"x":01}',
            '{"x":-}',
            '{"x":1.}',
            '{"x":1e}',
            '{"x":+1}',
            '{"x":NaN}',
            '{"x":true false}',
            '{"x":"unterminated}',
            '{"x":"bad\\q"}',
            '{"x":1,"\\u0078":2}',
            '{"x":1} trailing',
            '{"x":',
        ] as $invalid) {
            expect(fn () => $this->codec->decode($invalid))
                ->toThrow(InvalidArgumentException::class);
        }
    });

    it('rejects numeric tokens beyond digit, token, and exponent limits', function (): void {
        foreach ([
            '{"n":' . str_repeat('9', LosslessJsonCodec::MAX_MANTISSA_DIGITS + 1) . '}',
            '{"n":1e1001}',
            '{"n":1e' . str_repeat('0', LosslessJsonCodec::MAX_NUMBER_TOKEN_BYTES) . '}',
        ] as $invalid) {
            expect(fn () => $this->codec->decode($invalid))->toThrow(InvalidArgumentException::class);
        }
    });

    it('rejects oversized input and nesting while accepting the configured nesting boundary', function (): void {
        $accepted = str_repeat('[', LosslessJsonCodec::MAX_DEPTH)
            . '0'
            . str_repeat(']', LosslessJsonCodec::MAX_DEPTH);
        $rejected = '[' . $accepted . ']';

        expect($this->codec->decode($accepted))->toBeArray()
            ->and(fn () => $this->codec->decode($rejected))->toThrow(InvalidArgumentException::class)
            ->and(fn () => $this->codec->decode(str_repeat(' ', LosslessJsonCodec::MAX_INPUT_BYTES + 1)))
            ->toThrow(InvalidArgumentException::class);

        $deepValue = 0;
        for ($depth = 0; $depth <= LosslessJsonCodec::MAX_DEPTH; $depth++) {
            $deepValue = [$deepValue];
        }
        expect(fn () => $this->codec->encode($deepValue))->toThrow(InvalidArgumentException::class);
    });

    it('rejects invalid UTF-8 and unsupported values during exact encoding', function (): void {
        expect(fn () => $this->codec->decode("{\"x\":\"\xC3\x28\"}"))
            ->toThrow(InvalidArgumentException::class)
            ->and(fn () => $this->codec->encode(1.25))
            ->toThrow(InvalidArgumentException::class)
            ->and(fn () => new JsonNumber('1e1001'))
            ->toThrow(InvalidArgumentException::class);
    });
});

describe('M02.3 synthetic Equticks adapter', function (): void {
    beforeEach(function (): void {
        $this->codec = new LosslessJsonCodec();
    });

    it('API-T01 and API-T03 synthetic shapes plus the candle and quote request contracts', function (): void {
        $transport = new MockTransport([
            new TransportResponse(200, ['Content-Type' => 'application/json'], <<<'JSON'
{"results":[{"symbol":"IDX:TEST01","ticker":"TEST01","exchange":"IDX","description":"Fictional Example One","type":"stock"}]}
JSON),
            new TransportResponse(200, [], <<<'JSON'
{"symbol":{"symbol":"IDX:TEST01","ticker":"TEST01","name":"Fictional Example One","exchange":"IDX","type":"stock","currency":"IDR","resolutions":["D","W"],"updatedAt":"synthetic-time-unverified"}}
JSON),
            new TransportResponse(200, [], <<<'JSON'
{"candles":[{"time":1800000000,"open":1.00000000000000000001,"high":2.00,"low":0.99,"close":1.50,"volume":12345678901234567890.0000000000000001},{"time":1800086400,"open":1.50,"high":2.25,"low":1.25,"close":2.00,"volume":0}],"meta":{"symbol":"IDX:TEST01","timeframe":"D","requested":2,"returned":2}}
JSON),
            new TransportResponse(200, [
                'X-Quota-Remaining' => '0',
                'X-Quota-Period-Remaining' => '008',
            ], <<<'JSON'
{"quotes":{"IDX:TEST01":{"symbol":"IDX:TEST01","ticker":"TEST01","name":"Fictional Example One","last":2.00000000000000000001,"change":0,"changePercent":0.0000,"currency":"IDR","updatedAt":"synthetic-time-unverified"}}}
JSON),
        ]);
        $adapter = new EquticksAdapter($transport, $this->codec);

        $search = $adapter->search('TEST01', 'idx');
        $symbol = $adapter->symbol('IDX:TEST01');
        $candles = $adapter->candles('IDX:TEST01', 'D', 2);
        $quotes = $adapter->quotes(['IDX:TEST01', 'IDX:TEST02']);

        expect($search->results[0]->symbol)->toBe('IDX:TEST01')
            ->and($symbol->symbol->sourceFields->get('updatedAt'))->toBe('synthetic-time-unverified')
            ->and($candles->candles[0]->open->lexeme)->toBe('1.00000000000000000001')
            ->and($candles->candles[0]->volume->lexeme)->toBe('12345678901234567890.0000000000000001')
            ->and($candles->candles[0]->time->lexeme)->toBe('1800000000')
            ->and($candles->candles[1]->volume->lexeme)->toBe('0')
            ->and($candles->providerMetadata->get('returned')->lexeme)->toBe('2')
            ->and($quotes->quotes[0]->last->lexeme)->toBe('2.00000000000000000001')
            ->and($quotes->quotes[0]->changePercent->lexeme)->toBe('0.0000')
            ->and($quotes->quotes[0]->sourceFields->get('updatedAt'))->toBe('synthetic-time-unverified')
            ->and($quotes->missingRequestedSymbols)->toBe(['IDX:TEST02'])
            ->and($quotes->completeness)->toBe(ResponseCompleteness::UNKNOWN)
            ->and($quotes->metadata->quota->dailyRemaining->state)->toBe(QuotaValueState::VALID)
            ->and($quotes->metadata->quota->dailyRemaining->value)->toBe(0)
            ->and($quotes->metadata->quota->periodRemaining->value)->toBe(8)
            ->and($this->codec->encode($candles->sourceFields))->toContain('1.00000000000000000001');

        $requests = $transport->requests();
        expect($requests)->toHaveCount(4)
            ->and($requests[0]->path)->toBe('/api/search')
            ->and($requests[0]->query)->toBe(['q' => 'TEST01', 'market' => 'idx'])
            ->and($requests[1]->path)->toBe('/api/symbol')
            ->and($requests[1]->query)->toBe(['symbol' => 'IDX:TEST01'])
            ->and($requests[2]->path)->toBe('/api/candles')
            ->and($requests[2]->query)->toBe(['symbol' => 'IDX:TEST01', 'timeframe' => 'D', 'count' => 2])
            ->and($requests[3]->path)->toBe('/api/quotes')
            ->and($requests[3]->query)->toBe(['symbols' => 'IDX:TEST01,IDX:TEST02']);
    });

    it('accepts valid empty search, candle, and quote results without claiming completeness', function (): void {
        $adapter = new EquticksAdapter(new MockTransport([
            new TransportResponse(200, [], '{"results":[]}'),
            new TransportResponse(200, [], '{"candles":[]}'),
            new TransportResponse(200, [], '{"quotes":{}}'),
        ]), $this->codec);

        expect($adapter->search('no-match', 'idx')->results)->toBe([])
            ->and($adapter->candles('IDX:TEST01')->candles)->toBe([])
            ->and($adapter->quotes(['IDX:TEST01'])->missingRequestedSymbols)->toBe(['IDX:TEST01']);
    });

    it('rejects absent required fields, incompatible structures, and quoted numeric fields', function (): void {
        $badBodies = [
            ['{"results":[{"symbol":"IDX:TEST01"}]}', fn (EquticksAdapter $adapter) => $adapter->search('TEST01', 'idx')],
            ['{"symbol":null}', fn (EquticksAdapter $adapter) => $adapter->symbol('IDX:TEST01')],
            ['{"candles":[{"time":1,"open":"1","high":2,"low":1,"close":2,"volume":3}]}', fn (EquticksAdapter $adapter) => $adapter->candles('IDX:TEST01')],
            ['{"quotes":{"IDX:TEST01":{"symbol":"IDX:TEST01","ticker":"TEST01","name":"Fictional","last":"1","change":0,"changePercent":0,"currency":"IDR"}}}', fn (EquticksAdapter $adapter) => $adapter->quotes(['IDX:TEST01'])],
            ['[]', fn (EquticksAdapter $adapter) => $adapter->search('TEST01', 'idx')],
        ];

        foreach ($badBodies as [$body, $operation]) {
            $adapter = new EquticksAdapter(new MockTransport([new TransportResponse(200, [], $body)]), $this->codec);
            try {
                $operation($adapter);
                test()->fail('Incompatible synthetic response unexpectedly succeeded.');
            } catch (ProviderException $exception) {
                expect($exception->kind)->toBe(ProviderErrorKind::CONTRACT_VIOLATION);
            }
        }
    });

    it('fails closed on unsolicited or mismatched quote identities', function (): void {
        foreach ([
            '{"quotes":{"IDX:TEST02":{"symbol":"IDX:TEST02","ticker":"TEST02","name":"Fictional","last":1,"change":0,"changePercent":0,"currency":"IDR"}}}',
            '{"quotes":{"IDX:TEST01":{"symbol":"IDX:TEST02","ticker":"TEST02","name":"Fictional","last":1,"change":0,"changePercent":0,"currency":"IDR"}}}',
        ] as $body) {
            $adapter = new EquticksAdapter(new MockTransport([new TransportResponse(200, [], $body)]), $this->codec);
            try {
                $adapter->quotes(['IDX:TEST01']);
                test()->fail('Ambiguous quote identity unexpectedly succeeded.');
            } catch (ProviderException $exception) {
                expect($exception->kind)->toBe(ProviderErrorKind::CONTRACT_VIOLATION);
            }
        }
    });

    it('API-T11: classifies malformed JSON and incompatible numeric syntax as failures', function (): void {
        foreach (['{"results":[', '{"results":[{"symbol":"IDX:TEST01","ticker":"TEST01","exchange":"IDX","description":"Fictional","type":"stock"}],"extra":01}'] as $body) {
            $adapter = new EquticksAdapter(new MockTransport([new TransportResponse(200, [], $body)]), $this->codec);
            try {
                $adapter->search('TEST01', 'idx');
                test()->fail('Malformed JSON unexpectedly succeeded.');
            } catch (ProviderException $exception) {
                expect($exception->kind)->toBe(ProviderErrorKind::MALFORMED_JSON);
            }
        }
    });

    it('API-T04, API-T05, and API-T10: classifies provider errors and never retries', function (): void {
        $cases = [
            [400, ProviderErrorKind::INVALID_REQUEST, []],
            [401, ProviderErrorKind::AUTHENTICATION, []],
            [403, ProviderErrorKind::AUTHORIZATION_OR_PLAN_LIMIT, []],
            [404, ProviderErrorKind::NOT_FOUND, []],
            [429, ProviderErrorKind::RATE_LIMITED, ['Retry-After' => '17']],
            [500, ProviderErrorKind::SERVER_ERROR, []],
            [502, ProviderErrorKind::SERVER_ERROR, []],
            [504, ProviderErrorKind::SERVER_ERROR, []],
            [418, ProviderErrorKind::UNEXPECTED_STATUS, []],
        ];

        foreach ($cases as [$status, $kind, $headers]) {
            $transport = new MockTransport([new TransportResponse($status, $headers, 'synthetic error body')]);
            $adapter = new EquticksAdapter($transport, $this->codec);

            try {
                $adapter->search('TEST01', 'idx');
                test()->fail('Synthetic HTTP error unexpectedly succeeded.');
            } catch (ProviderException $exception) {
                expect($exception->kind)->toBe($kind)
                    ->and($exception->httpStatus)->toBe($status)
                    ->and($transport->requests())->toHaveCount(1);
                if ($status === 429) {
                    expect($exception->quota->retryAfterSeconds->state)->toBe(QuotaValueState::VALID)
                        ->and($exception->quota->retryAfterSeconds->value)->toBe(17);
                }
            }
        }
    });

    it('API-T08 and API-T09: preserves absent, malformed, zero, and valid quota metadata distinctly', function (): void {
        $transport = new MockTransport([
            new TransportResponse(200, [], '{"results":[]}'),
            new TransportResponse(200, [
                'x-quota-remaining' => 'invalid',
                'X-QUOTA-REMAINING' => '2',
                'X-Quota-Period-Remaining' => '999999999999999999999999',
                'Retry-After' => '-1',
            ], '{"results":[]}'),
        ]);
        $adapter = new EquticksAdapter($transport, $this->codec);
        $absent = $adapter->search('TEST01', 'idx')->metadata->quota;
        $malformed = $adapter->search('TEST01', 'idx')->metadata->quota;

        expect($absent->dailyRemaining->state)->toBe(QuotaValueState::ABSENT)
            ->and($malformed->dailyRemaining->state)->toBe(QuotaValueState::MALFORMED)
            ->and($malformed->periodRemaining->state)->toBe(QuotaValueState::MALFORMED)
            ->and($malformed->retryAfterSeconds->state)->toBe(QuotaValueState::MALFORMED);
    });

    it('maps synthetic timeout and transport failures without retrying', function (): void {
        foreach ([
            [TransportResponse::timeout(), ProviderErrorKind::TIMEOUT],
            [TransportResponse::connectionFailure(), ProviderErrorKind::TRANSPORT_FAILURE],
        ] as [$response, $expected]) {
            $transport = new MockTransport([$response]);
            $adapter = new EquticksAdapter($transport, $this->codec);

            try {
                $adapter->search('TEST01', 'idx');
                test()->fail('Synthetic transport failure unexpectedly succeeded.');
            } catch (ProviderException $exception) {
                expect($exception->kind)->toBe($expected)
                    ->and($transport->requests())->toHaveCount(1);
            }
        }
    });

    it('rejects a transport that is not the explicit mock implementation', function (): void {
        $unauthorized = new class implements ProviderTransport {
            public function send(ProviderRequest $request): TransportResponse
            {
                throw new RuntimeException('This unauthorized transport must never be called.');
            }
        };

        expect(fn () => new EquticksAdapter($unauthorized, $this->codec))
            ->toThrow(InvalidArgumentException::class);
    });

    it('restricts synthetic requests to the four read-only B0 endpoint paths', function (): void {
        expect(fn () => new ProviderRequest('screen', 'POST', '/api/screen', []))
            ->toThrow(InvalidArgumentException::class)
            ->and(fn () => new ProviderRequest('quotes', 'GET', '/api/screen', []))
            ->toThrow(InvalidArgumentException::class);
    });

    it('validates request parameters before dispatch and omits unspecified optional candle parameters', function (): void {
        $transport = new MockTransport([new TransportResponse(200, [], '{"candles":[]}')]);
        $adapter = new EquticksAdapter($transport, $this->codec);

        expect(fn () => $adapter->search('TEST01', 'unknown'))->toThrow(InvalidArgumentException::class);
        expect(fn () => $adapter->candles('IDX:TEST01', '10'))->toThrow(InvalidArgumentException::class);
        expect(fn () => $adapter->candles('IDX:TEST01', count: 0))->toThrow(InvalidArgumentException::class);
        expect(fn () => $adapter->quotes(['IDX:TEST01,IDX:TEST02']))->toThrow(InvalidArgumentException::class);
        expect($adapter->candles('IDX:TEST01')->candles)->toBe([]);
        expect($transport->requests())->toHaveCount(1)
            ->and($transport->requests()[0]->query)->toBe(['symbol' => 'IDX:TEST01']);
    });
});
