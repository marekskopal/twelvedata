<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Tests\Api;

use MarekSkopal\TwelveData\Api\MoneyMarketFunds;
use MarekSkopal\TwelveData\Api\TwelveDataApi;
use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFund;
use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFundAllData;
use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFundList;
use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFundListItem;
use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFundSummary;
use MarekSkopal\TwelveData\Exception\InvalidArgumentException;
use MarekSkopal\TwelveData\Tests\Fixtures\Client\ClientFixture;
use MarekSkopal\TwelveData\Utils\Guard;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MoneyMarketFunds::class)]
#[UsesClass(TwelveDataApi::class)]
#[UsesClass(Guard::class)]
#[UsesClass(InvalidArgumentException::class)]
#[UsesClass(MoneyMarketFund::class)]
#[UsesClass(MoneyMarketFundAllData::class)]
#[UsesClass(MoneyMarketFundList::class)]
#[UsesClass(MoneyMarketFundListItem::class)]
#[UsesClass(MoneyMarketFundSummary::class)]
final class MoneyMarketFundsTest extends TestCase
{
    public function testList(): void
    {
        $client = ClientFixture::createWithResponse('money_market_funds_list.json');
        $moneyMarketFunds = new MoneyMarketFunds($client);

        $list = $moneyMarketFunds->list(page: 2, outputsize: 3);

        self::assertCount(3, $list->data);
        self::assertSame('/money_market_funds/list', $client->getLastPath());
        self::assertSame(2, $client->getLastQueryParams()['page']);
        self::assertSame(3, $client->getLastQueryParams()['outputsize']);
    }

    public function testAllData(): void
    {
        $client = ClientFixture::createWithResponse('money_market_funds_world.json');
        $moneyMarketFunds = new MoneyMarketFunds($client);

        $allData = $moneyMarketFunds->allData('0P0001JPU9');

        self::assertSame('0P0001JPU9', $allData->moneyMarketFund->summary->symbol);
        self::assertSame(75, $allData->moneyMarketFund->summary->wamDays);
        self::assertNotNull($allData->moneyMarketFund->keyRisks);
        self::assertSame('/money_market_funds/world', $client->getLastPath());
    }

    public function testAllDataRequiresIdentifier(): void
    {
        $moneyMarketFunds = new MoneyMarketFunds(ClientFixture::createWithResponse('money_market_funds_world.json'));

        $this->expectException(InvalidArgumentException::class);
        $moneyMarketFunds->allData();
    }
}
