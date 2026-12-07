<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Dto\MoneyMarketFunds;

/**
 * @phpstan-import-type MoneyMarketFundListItemType from MoneyMarketFundListItem
 * @phpstan-type MoneyMarketFundListType array{
 *     data: list<MoneyMarketFundListItemType>,
 *     count: int,
 *     page: int,
 *     page_size: int,
 *     status: string,
 * }
 */
readonly class MoneyMarketFundList
{
    /** @param list<MoneyMarketFundListItem> $data */
    public function __construct(public array $data, public int $count, public int $page, public int $pageSize, public string $status)
    {
    }

    public static function fromJson(string $json): self
    {
        /** @var MoneyMarketFundListType $responseContents */
        $responseContents = json_decode($json, associative: true);

        return self::fromArray($responseContents);
    }

    /** @param MoneyMarketFundListType $data */
    public static function fromArray(array $data): self
    {
        return new self(
            data: array_map(
                fn (array $item): MoneyMarketFundListItem => MoneyMarketFundListItem::fromArray($item),
                $data['data'],
            ),
            count: $data['count'],
            page: $data['page'],
            pageSize: $data['page_size'],
            status: $data['status'],
        );
    }
}
