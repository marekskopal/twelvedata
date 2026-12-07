<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Tests\Api\ReferenceData;

use MarekSkopal\TwelveData\Api\ReferenceData\AssetCatalogs;
use MarekSkopal\TwelveData\Api\TwelveDataApi;
use MarekSkopal\TwelveData\Client\Client;
use MarekSkopal\TwelveData\Config\Config;
use MarekSkopal\TwelveData\Dto\ReferenceData\Access;
use MarekSkopal\TwelveData\Dto\ReferenceData\Bonds;
use MarekSkopal\TwelveData\Dto\ReferenceData\BondsResult;
use MarekSkopal\TwelveData\Dto\ReferenceData\BondsResultList;
use MarekSkopal\TwelveData\Dto\ReferenceData\Commodities;
use MarekSkopal\TwelveData\Dto\ReferenceData\CommoditiesData;
use MarekSkopal\TwelveData\Dto\ReferenceData\CrossListingsList;
use MarekSkopal\TwelveData\Dto\ReferenceData\CrossListingsResult;
use MarekSkopal\TwelveData\Dto\ReferenceData\CryptocurrencyExchanges;
use MarekSkopal\TwelveData\Dto\ReferenceData\CryptocurrencyExchangesData;
use MarekSkopal\TwelveData\Dto\ReferenceData\CryptocurrencyPairs;
use MarekSkopal\TwelveData\Dto\ReferenceData\CryptocurrencyPairsData;
use MarekSkopal\TwelveData\Dto\ReferenceData\EarliestTimestamp;
use MarekSkopal\TwelveData\Dto\ReferenceData\Etfs;
use MarekSkopal\TwelveData\Dto\ReferenceData\EtfsData;
use MarekSkopal\TwelveData\Dto\ReferenceData\Exchanges;
use MarekSkopal\TwelveData\Dto\ReferenceData\ExchangesData;
use MarekSkopal\TwelveData\Dto\ReferenceData\ForexPairs;
use MarekSkopal\TwelveData\Dto\ReferenceData\ForexPairsData;
use MarekSkopal\TwelveData\Dto\ReferenceData\Funds;
use MarekSkopal\TwelveData\Dto\ReferenceData\FundsResult;
use MarekSkopal\TwelveData\Dto\ReferenceData\FundsResultList;
use MarekSkopal\TwelveData\Dto\ReferenceData\Indices;
use MarekSkopal\TwelveData\Dto\ReferenceData\IndicesData;
use MarekSkopal\TwelveData\Dto\ReferenceData\MarketState;
use MarekSkopal\TwelveData\Dto\ReferenceData\Stocks;
use MarekSkopal\TwelveData\Dto\ReferenceData\StocksData;
use MarekSkopal\TwelveData\Dto\ReferenceData\SymbolSearch;
use MarekSkopal\TwelveData\Dto\ReferenceData\SymbolSearchData;
use MarekSkopal\TwelveData\Tests\Fixtures\Client\ClientFixture;
use MarekSkopal\TwelveData\Utils\DateUtils;
use MarekSkopal\TwelveData\Utils\QueryParamsUtils;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AssetCatalogs::class)]
#[UsesClass(TwelveDataApi::class)]
#[UsesClass(Client::class)]
#[UsesClass(Config::class)]
#[UsesClass(DateUtils::class)]
#[UsesClass(QueryParamsUtils::class)]
#[UsesClass(Bonds::class)]
#[UsesClass(BondsResultList::class)]
#[UsesClass(Access::class)]
#[UsesClass(BondsResult::class)]
#[UsesClass(CryptocurrencyPairs::class)]
#[UsesClass(CryptocurrencyPairsData::class)]
#[UsesClass(CryptocurrencyExchanges::class)]
#[UsesClass(CryptocurrencyExchangesData::class)]
#[UsesClass(EarliestTimestamp::class)]
#[UsesClass(Etfs::class)]
#[UsesClass(EtfsData::class)]
#[UsesClass(Exchanges::class)]
#[UsesClass(ExchangesData::class)]
#[UsesClass(ForexPairs::class)]
#[UsesClass(ForexPairsData::class)]
#[UsesClass(Funds::class)]
#[UsesClass(FundsResultList::class)]
#[UsesClass(FundsResult::class)]
#[UsesClass(Indices::class)]
#[UsesClass(IndicesData::class)]
#[UsesClass(MarketState::class)]
#[UsesClass(Stocks::class)]
#[UsesClass(StocksData::class)]
#[UsesClass(SymbolSearch::class)]
#[UsesClass(SymbolSearchData::class)]
#[UsesClass(CrossListingsList::class)]
#[UsesClass(CrossListingsResult::class)]
#[UsesClass(Commodities::class)]
#[UsesClass(CommoditiesData::class)]
final class AssetCatalogsTest extends TestCase
{
    public function testStocks(): void
    {
        $client = ClientFixture::createWithResponse('stocks.json');
        $referenceData = new AssetCatalogs($client);

        $stocks = $referenceData->stocks('AAPL', cik: '0000320193', page: 2, outputsize: 10);

        self::assertCount(12, $stocks->data);
        self::assertSame(12, $stocks->count);
        self::assertSame('/stocks', $client->getLastPath());
        self::assertSame('0000320193', $client->getLastQueryParams()['cik']);
        self::assertSame(2, $client->getLastQueryParams()['page']);
        self::assertSame(10, $client->getLastQueryParams()['outputsize']);
    }

    public function testForexPairs(): void
    {
        $client = ClientFixture::createWithResponse('forex_pairs.json');
        $referenceData = new AssetCatalogs($client);

        $response = $referenceData->forexPairs('EUR/USD', page: 1, outputsize: 2);

        self::assertCount(1, $response->data);
        self::assertSame(1, $response->count);
        self::assertSame('/forex_pairs', $client->getLastPath());
        self::assertSame(1, $client->getLastQueryParams()['page']);
        self::assertSame(2, $client->getLastQueryParams()['outputsize']);
    }

    public function testCryptocurrencyPairs(): void
    {
        $client = ClientFixture::createWithResponse('cryptocurrency_pairs.json');
        $referenceData = new AssetCatalogs($client);

        $response = $referenceData->cryptocurrencyPairs('BTC/USD', page: 1, outputsize: 2);

        self::assertCount(1, $response->data);
        self::assertSame(1, $response->count);
        self::assertSame('/cryptocurrencies', $client->getLastPath());
        self::assertSame(1, $client->getLastQueryParams()['page']);
        self::assertSame(2, $client->getLastQueryParams()['outputsize']);
    }

    public function testEtfs(): void
    {
        $client = ClientFixture::createWithResponse('etfs.json');
        $referenceData = new AssetCatalogs($client);

        $etfs = $referenceData->etfs('QQQ', cik: '0001067839', page: 1, outputsize: 50);

        self::assertCount(4, $etfs->data);
        self::assertSame(4, $etfs->count);
        self::assertSame('/etfs', $client->getLastPath());
        self::assertSame('0001067839', $client->getLastQueryParams()['cik']);
        self::assertSame(1, $client->getLastQueryParams()['page']);
        self::assertSame(50, $client->getLastQueryParams()['outputsize']);
    }

    public function testFunds(): void
    {
        $client = ClientFixture::createWithResponse('funds.json');
        $referenceData = new AssetCatalogs($client);

        $funds = $referenceData->funds(cik: '0000036405', micCode: 'XMUN', showPlan: true);

        self::assertNotNull($funds->result->list[0]->access);
        self::assertSame('/funds', $client->getLastPath());
        self::assertSame('0000036405', $client->getLastQueryParams()['cik']);
        self::assertSame('XMUN', $client->getLastQueryParams()['mic_code']);
        self::assertSame('true', $client->getLastQueryParams()['show_plan']);
    }

    public function testBonds(): void
    {
        $client = ClientFixture::createWithResponse('bonds.json');
        $referenceData = new AssetCatalogs($client);

        $bonds = $referenceData->bonds(showPlan: true, micCode: 'IEXG');

        self::assertSame('IEXG', $bonds->result->list[0]->micCode);
        self::assertSame('Basic', $bonds->result->list[0]->access?->plan);
        self::assertSame('/bonds', $client->getLastPath());
        self::assertSame('true', $client->getLastQueryParams()['show_plan']);
        self::assertSame('IEXG', $client->getLastQueryParams()['mic_code']);
        self::assertArrayNotHasKey('include_delisted', $client->getLastQueryParams());
    }

    public function testIndices(): void
    {
        $referenceData = new AssetCatalogs(ClientFixture::createDemo());

        self::assertInstanceOf(
            Indices::class,
            $referenceData->indices('IXIC'),
        );
    }

    public function testCommodities(): void
    {
        $client = ClientFixture::createWithResponse('commodities.json');
        $referenceData = new AssetCatalogs($client);

        $response = $referenceData->commodities(page: 1, outputsize: 2);

        self::assertCount(2, $response->data);
        self::assertSame(32, $response->count);
        self::assertSame('/commodities', $client->getLastPath());
        self::assertSame(1, $client->getLastQueryParams()['page']);
        self::assertSame(2, $client->getLastQueryParams()['outputsize']);
    }
}
