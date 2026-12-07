<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Api;

use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFundList;
use MarekSkopal\TwelveData\Enum\FormatEnum;

readonly class MoneyMarketFunds extends TwelveDataApi
{
    /** @return BatchableRequest<MoneyMarketFundList> */
    public function listRequest(
        ?string $symbol = null,
        ?FormatEnum $format = null,
        ?string $delimiter = null,
        ?int $page = null,
        ?int $outputsize = null,
    ): BatchableRequest {
        return new BatchableRequest(
            path: '/money_market_funds/list',
            queryParams: [
                'symbol' => $symbol,
                'format' => $format?->value,
                'delimiter' => $delimiter,
                'page' => $page,
                'outputsize' => $outputsize,
            ],
            responseFactory: MoneyMarketFundList::fromJson(...),
        );
    }

    public function list(
        ?string $symbol = null,
        ?FormatEnum $format = null,
        ?string $delimiter = null,
        ?int $page = null,
        ?int $outputsize = null,
    ): MoneyMarketFundList {
        return $this->listRequest($symbol, $format, $delimiter, $page, $outputsize)->execute($this->client);
    }
}
