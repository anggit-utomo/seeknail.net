<?php

declare(strict_types=1);

namespace App\ProviderGateway\Json;

use OutOfBoundsException;

/**
 * Object member list avoids PHP array-key coercion for numeric JSON property names.
 *
 * @implements \IteratorAggregate<int, JsonMember>
 */
final readonly class JsonObject implements \IteratorAggregate, \Countable
{
    /**
     * @param list<JsonMember> $members
     */
    public function __construct(private array $members)
    {
        if (!array_is_list($members)) {
            throw new \InvalidArgumentException('JSON object members must be an ordered list.');
        }

        $seen = [];
        foreach ($members as $member) {
            if (!$member instanceof JsonMember) {
                throw new \InvalidArgumentException('JSON object members must be JsonMember values.');
            }

            $key = base64_encode($member->name);
            if (isset($seen[$key])) {
                throw new \InvalidArgumentException('Duplicate JSON object member.');
            }
            $seen[$key] = true;
        }
    }

    public function has(string $name): bool
    {
        foreach ($this->members as $member) {
            if ($member->name === $name) {
                return true;
            }
        }

        return false;
    }

    public function get(string $name): mixed
    {
        foreach ($this->members as $member) {
            if ($member->name === $name) {
                return $member->value;
            }
        }

        throw new OutOfBoundsException('JSON object member is absent.');
    }

    /**
     * @return list<JsonMember>
     */
    public function members(): array
    {
        return $this->members;
    }

    public function getIterator(): \Traversable
    {
        yield from $this->members;
    }

    public function count(): int
    {
        return count($this->members);
    }
}
