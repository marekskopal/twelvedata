<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Dto\MoneyMarketFunds;

use DateTimeImmutable;

/**
 * @phpstan-type MoneyMarketFundSummaryType array{
 *     symbol?: string|null,
 *     name?: string|null,
 *     currency?: string|null,
 *     share_class?: string|null,
 *     fund_type?: string|null,
 *     total_fund_size_millions?: float|null,
 *     daily_factor?: float|null,
 *     daily_liquidity_pct_nav?: float|null,
 *     weekly_liquidity_pct_nav?: float|null,
 *     wam_days?: int|null,
 *     wal_days?: int|null,
 *     daily_netflows?: float|null,
 *     as_of_date?: string|null,
 *     fund_overview?: string|null,
 *     nav?: float|null,
 *     yield_1m?: float|null,
 *     yield_3m?: float|null,
 *     yield_6m?: float|null,
 *     yield_1y?: float|null,
 * }
 */
readonly class MoneyMarketFundSummary
{
    public function __construct(
        public ?string $symbol,
        public ?string $name,
        public ?string $currency,
        public ?string $shareClass,
        public ?string $fundType,
        public ?float $totalFundSizeMillions,
        public ?float $dailyFactor,
        public ?float $dailyLiquidityPctNav,
        public ?float $weeklyLiquidityPctNav,
        public ?int $wamDays,
        public ?int $walDays,
        public ?float $dailyNetflows,
        public ?DateTimeImmutable $asOfDate,
        public ?string $fundOverview,
        public ?float $nav,
        public ?float $yield1m,
        public ?float $yield3m,
        public ?float $yield6m,
        public ?float $yield1y,
    ) {
    }

    /** @param MoneyMarketFundSummaryType $data */
    public static function fromArray(array $data): self
    {
        $asOfDate = $data['as_of_date'] ?? null;

        return new self(
            symbol: $data['symbol'] ?? null,
            name: $data['name'] ?? null,
            currency: $data['currency'] ?? null,
            shareClass: $data['share_class'] ?? null,
            fundType: $data['fund_type'] ?? null,
            totalFundSizeMillions: $data['total_fund_size_millions'] ?? null,
            dailyFactor: $data['daily_factor'] ?? null,
            dailyLiquidityPctNav: $data['daily_liquidity_pct_nav'] ?? null,
            weeklyLiquidityPctNav: $data['weekly_liquidity_pct_nav'] ?? null,
            wamDays: $data['wam_days'] ?? null,
            walDays: $data['wal_days'] ?? null,
            dailyNetflows: $data['daily_netflows'] ?? null,
            asOfDate: $asOfDate !== null && $asOfDate !== '' ? new DateTimeImmutable($asOfDate) : null,
            fundOverview: $data['fund_overview'] ?? null,
            nav: $data['nav'] ?? null,
            yield1m: $data['yield_1m'] ?? null,
            yield3m: $data['yield_3m'] ?? null,
            yield6m: $data['yield_6m'] ?? null,
            yield1y: $data['yield_1y'] ?? null,
        );
    }
}
