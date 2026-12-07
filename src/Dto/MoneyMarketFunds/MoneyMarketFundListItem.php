<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Dto\MoneyMarketFunds;

/**
 * @phpstan-type MoneyMarketFundListItemType array{
 *     symbol: string,
 *     name: string,
 *     currency?: string|null,
 *     share_class?: string|null,
 *     fund_family?: string|null,
 *     fund_type?: string|null,
 *     regulatory_structure?: string|null,
 *     domicile?: string|null,
 *     issuing_company?: string|null,
 * }
 */
readonly class MoneyMarketFundListItem
{
    public function __construct(
        public string $symbol,
        public string $name,
        public ?string $currency,
        public ?string $shareClass,
        public ?string $fundFamily,
        public ?string $fundType,
        public ?string $regulatoryStructure,
        public ?string $domicile,
        public ?string $issuingCompany,
    ) {
    }

    /** @param MoneyMarketFundListItemType $data */
    public static function fromArray(array $data): self
    {
        return new self(
            symbol: $data['symbol'],
            name: $data['name'],
            currency: $data['currency'] ?? null,
            shareClass: $data['share_class'] ?? null,
            fundFamily: $data['fund_family'] ?? null,
            fundType: $data['fund_type'] ?? null,
            regulatoryStructure: $data['regulatory_structure'] ?? null,
            domicile: $data['domicile'] ?? null,
            issuingCompany: $data['issuing_company'] ?? null,
        );
    }
}
