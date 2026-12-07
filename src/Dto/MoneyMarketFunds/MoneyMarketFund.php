<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Dto\MoneyMarketFunds;

/**
 * @phpstan-import-type MoneyMarketFundSummaryType from MoneyMarketFundSummary
 * @phpstan-type MoneyMarketFundType array{
 *     summary: MoneyMarketFundSummaryType,
 *     key_facts?: array<string, scalar|array<array-key, scalar|null>|null>|null,
 *     risk_indicator?: array<string, scalar|array<array-key, scalar|null>|null>|null,
 *     key_risks?: list<string>|null,
 * }
 */
readonly class MoneyMarketFund
{
    /**
     * Key facts and risk indicator contents vary by fund and source document, so they are kept as raw arrays.
     *
     * @param array<string, scalar|array<array-key, scalar|null>|null>|null $keyFacts
     * @param array<string, scalar|array<array-key, scalar|null>|null>|null $riskIndicator
     * @param list<string>|null $keyRisks
     */
    public function __construct(
        public MoneyMarketFundSummary $summary,
        public ?array $keyFacts,
        public ?array $riskIndicator,
        public ?array $keyRisks,
    ) {
    }

    /** @param MoneyMarketFundType $data */
    public static function fromArray(array $data): self
    {
        return new self(
            summary: MoneyMarketFundSummary::fromArray($data['summary']),
            keyFacts: $data['key_facts'] ?? null,
            riskIndicator: $data['risk_indicator'] ?? null,
            keyRisks: $data['key_risks'] ?? null,
        );
    }
}
