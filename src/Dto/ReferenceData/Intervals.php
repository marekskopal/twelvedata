<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Dto\ReferenceData;

/**
 * @phpstan-type IntervalsType array{
 *     data: list<string>,
 *     status: string,
 * }
 */
readonly class Intervals
{
    /** @param list<string> $data */
    public function __construct(public array $data, public string $status)
    {
    }

    public static function fromJson(string $json): self
    {
        /** @var IntervalsType $responseContents */
        $responseContents = json_decode($json, associative: true);

        return self::fromArray($responseContents);
    }

    /** @param IntervalsType $data */
    public static function fromArray(array $data): self
    {
        return new self(data: $data['data'], status: $data['status']);
    }
}
