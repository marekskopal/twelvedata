<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Tests\Api;

use MarekSkopal\TwelveData\Api\MoneyMarketFunds;
use MarekSkopal\TwelveData\Api\TwelveDataApi;
use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFundList;
use MarekSkopal\TwelveData\Dto\MoneyMarketFunds\MoneyMarketFundListItem;
use MarekSkopal\TwelveData\Tests\Fixtures\Client\ClientFixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MoneyMarketFunds::class)]
#[UsesClass(TwelveDataApi::class)]
#[UsesClass(MoneyMarketFundList::class)]
#[UsesClass(MoneyMarketFundListItem::class)]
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
}
