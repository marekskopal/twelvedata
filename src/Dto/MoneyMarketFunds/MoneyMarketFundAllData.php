<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Dto\MoneyMarketFunds;

/**
 * @phpstan-import-type MoneyMarketFundType from MoneyMarketFund
 * @phpstan-type MoneyMarketFundAllDataType array{
 *     money_market_fund: MoneyMarketFundType,
 *     status: string,
 * }
 */
readonly class MoneyMarketFundAllData
{
    public function __construct(public MoneyMarketFund $moneyMarketFund, public string $status)
    {
    }

    public static function fromJson(string $json): self
    {
        /** @var MoneyMarketFundAllDataType $responseContents */
        $responseContents = json_decode($json, associative: true);

        return self::fromArray($responseContents);
    }

    /** @param MoneyMarketFundAllDataType $data */
    public static function fromArray(array $data): self
    {
        return new self(moneyMarketFund: MoneyMarketFund::fromArray($data['money_market_fund']), status: $data['status']);
    }
}
