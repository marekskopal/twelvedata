<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Dto\ReferenceData;

/**
 * @phpstan-import-type AccessType from Access
 * @phpstan-type BondsResultListType array{
 *     symbol: string,
 *     name: string,
 *     country: string,
 *     currency: string,
 *     exchange: string,
 *     type: string,
 *     mic_code?: string,
 *     access?: AccessType,
 * }
 */
readonly class BondsResultList
{
    public function __construct(
        public string $symbol,
        public string $name,
        public string $country,
        public string $currency,
        public string $exchange,
        public string $type,
        public ?string $micCode = null,
        public ?Access $access = null,
    ) {
    }

    /** @param BondsResultListType $data */
    public static function fromArray(array $data): self
    {
        return new self(
            symbol: $data['symbol'],
            name: $data['name'],
            country: $data['country'],
            currency: $data['currency'],
            exchange: $data['exchange'],
            type: $data['type'],
            micCode: $data['mic_code'] ?? null,
            access: isset($data['access']) ? Access::fromArray($data['access']) : null,
        );
    }
}
