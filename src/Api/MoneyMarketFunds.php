<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Api;

use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFundAllData;
use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFundList;
use MarekSkopal\TwelveData\Enum\FormatEnum;
use MarekSkopal\TwelveData\Utils\Guard;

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

    /** @return BatchableRequest<MoneyMarketFundAllData> */
    public function allDataRequest(?string $symbol = null, ?string $figi = null, ?string $isin = null, ?int $dp = null,): BatchableRequest
    {
        Guard::requireSymbolIdentifier($symbol, $figi, $isin, null);

        return new BatchableRequest(
            path: '/money_market_funds/world',
            queryParams: [
                'symbol' => $symbol,
                'figi' => $figi,
                'isin' => $isin,
                'dp' => $dp,
            ],
            responseFactory: MoneyMarketFundAllData::fromJson(...),
        );
    }

    public function allData(?string $symbol = null, ?string $figi = null, ?string $isin = null, ?int $dp = null,): MoneyMarketFundAllData
    {
        return $this->allDataRequest($symbol, $figi, $isin, $dp)->execute($this->client);
    }
}
