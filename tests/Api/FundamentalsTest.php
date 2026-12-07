<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Tests\Api;

use MarekSkopal\TwelveData\Api\BatchableRequest;
use MarekSkopal\TwelveData\Api\Fundamentals;
use MarekSkopal\TwelveData\Api\TwelveDataApi;
use MarekSkopal\TwelveData\Client\Client;
use MarekSkopal\TwelveData\Config\Config;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheet;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetAssets;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetBalanceSheet;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidated;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedAssets;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedBalanceSheet;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedCapitalStock;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedCurrentAssets;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedCurrentLiabilities;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedEquity;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedEquityAdjustments;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedInventory;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedLiabilities;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedLongTermDebtAndCapitalLeaseObligation;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedNonCurrentAssets;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedNonCurrentLiabilities;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedPayablesAndAccruedExpenses;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetConsolidatedReceivables;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetCurrentAssets;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetCurrentLiabilities;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetLiabilities;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetNonCurrentAssets;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetNonCurrentLiabilities;
use MarekSkopal\TwelveData\Dto\Fundamentals\BalanceSheetShareholdersEquity;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlow;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowCashFlow;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowConsolidated;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowConsolidatedCashFlow;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowConsolidatedCashFlowFromFinancingActivities;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowConsolidatedCashFlowFromInvestingActivities;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowConsolidatedCashFlowFromOperatingActivities;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowConsolidatedCashPosition;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowConsolidatedSupplementalData;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowFinancingActivities;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowInvestingActivities;
use MarekSkopal\TwelveData\Dto\Fundamentals\CashFlowOperatingActivities;
use MarekSkopal\TwelveData\Dto\Fundamentals\Dividends;
use MarekSkopal\TwelveData\Dto\Fundamentals\DividendsCalendar;
use MarekSkopal\TwelveData\Dto\Fundamentals\DividendsDividend;
use MarekSkopal\TwelveData\Dto\Fundamentals\Earnings;
use MarekSkopal\TwelveData\Dto\Fundamentals\EarningsCalendar;
use MarekSkopal\TwelveData\Dto\Fundamentals\EarningsCalendarEarning;
use MarekSkopal\TwelveData\Dto\Fundamentals\EarningsEarning;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatement;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidated;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedCostOfRevenue;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedDepreciation;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedDividendsAndShares;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedEarningsPerShare;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedEbitda;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedExpenses;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedGrossProfit;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedIncomeStatement;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedNetIncome;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedOperatingIncome;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedOtherIncomeAndExpenses;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedPretaxIncome;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedRevenue;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementConsolidatedTaxes;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementIncomeStatement;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementNonOperatingInterest;
use MarekSkopal\TwelveData\Dto\Fundamentals\IncomeStatementOperationExpense;
use MarekSkopal\TwelveData\Dto\Fundamentals\IpoCalendar;
use MarekSkopal\TwelveData\Dto\Fundamentals\KeyExecutives;
use MarekSkopal\TwelveData\Dto\Fundamentals\KeyExecutivesKeyExecutive;
use MarekSkopal\TwelveData\Dto\Fundamentals\LastChanges;
use MarekSkopal\TwelveData\Dto\Fundamentals\LastChangesData;
use MarekSkopal\TwelveData\Dto\Fundamentals\LastChangesPagination;
use MarekSkopal\TwelveData\Dto\Fundamentals\Logo;
use MarekSkopal\TwelveData\Dto\Fundamentals\LogoMeta;
use MarekSkopal\TwelveData\Dto\Fundamentals\MarketCapitalization;
use MarekSkopal\TwelveData\Dto\Fundamentals\MarketCapitalizationMarketCap;
use MarekSkopal\TwelveData\Dto\Fundamentals\Meta;
use MarekSkopal\TwelveData\Dto\Fundamentals\PressRelease;
use MarekSkopal\TwelveData\Dto\Fundamentals\PressReleases;
use MarekSkopal\TwelveData\Dto\Fundamentals\PressReleasesPagination;
use MarekSkopal\TwelveData\Dto\Fundamentals\Profile;
use MarekSkopal\TwelveData\Dto\Fundamentals\Splits;
use MarekSkopal\TwelveData\Dto\Fundamentals\SplitsCalendar;
use MarekSkopal\TwelveData\Dto\Fundamentals\SplitsSplit;
use MarekSkopal\TwelveData\Dto\Fundamentals\Statistics;
use MarekSkopal\TwelveData\Dto\Fundamentals\StatisticsBalanceSheet;
use MarekSkopal\TwelveData\Dto\Fundamentals\StatisticsCashFlow;
use MarekSkopal\TwelveData\Dto\Fundamentals\StatisticsDividendsAndSplits;
use MarekSkopal\TwelveData\Dto\Fundamentals\StatisticsFinancials;
use MarekSkopal\TwelveData\Dto\Fundamentals\StatisticsIncomeStatement;
use MarekSkopal\TwelveData\Dto\Fundamentals\StatisticsStatistics;
use MarekSkopal\TwelveData\Dto\Fundamentals\StatisticsStockPriceSummary;
use MarekSkopal\TwelveData\Dto\Fundamentals\StatisticsStockStatistics;
use MarekSkopal\TwelveData\Dto\Fundamentals\StatisticsValuationsMetrics;
use MarekSkopal\TwelveData\Dto\Regulatory\DirectHolders;
use MarekSkopal\TwelveData\Dto\Regulatory\Holder;
use MarekSkopal\TwelveData\Dto\Regulatory\InsiderTransactions;
use MarekSkopal\TwelveData\Dto\Regulatory\InsiderTransactionsInsiderTransaction;
use MarekSkopal\TwelveData\Dto\Regulatory\InstitutionalHolders;
use MarekSkopal\TwelveData\Enum\EndpointEnum;
use MarekSkopal\TwelveData\Tests\Fixtures\Client\ClientFixture;
use MarekSkopal\TwelveData\Utils\DateUtils;
use MarekSkopal\TwelveData\Utils\QueryParamsUtils;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Fundamentals::class)]
#[UsesClass(BatchableRequest::class)]
#[UsesClass(TwelveDataApi::class)]
#[UsesClass(Client::class)]
#[UsesClass(Config::class)]
#[UsesClass(DateUtils::class)]
#[UsesClass(QueryParamsUtils::class)]
#[UsesClass(BalanceSheet::class)]
#[UsesClass(BalanceSheetAssets::class)]
#[UsesClass(BalanceSheetBalanceSheet::class)]
#[UsesClass(BalanceSheetConsolidated::class)]
#[UsesClass(BalanceSheetConsolidatedAssets::class)]
#[UsesClass(BalanceSheetConsolidatedBalanceSheet::class)]
#[UsesClass(BalanceSheetConsolidatedCapitalStock::class)]
#[UsesClass(BalanceSheetConsolidatedCurrentAssets::class)]
#[UsesClass(BalanceSheetConsolidatedCurrentLiabilities::class)]
#[UsesClass(BalanceSheetConsolidatedEquity::class)]
#[UsesClass(BalanceSheetConsolidatedEquityAdjustments::class)]
#[UsesClass(BalanceSheetConsolidatedInventory::class)]
#[UsesClass(BalanceSheetConsolidatedLiabilities::class)]
#[UsesClass(BalanceSheetConsolidatedLongTermDebtAndCapitalLeaseObligation::class)]
#[UsesClass(BalanceSheetConsolidatedNonCurrentAssets::class)]
#[UsesClass(BalanceSheetConsolidatedNonCurrentLiabilities::class)]
#[UsesClass(BalanceSheetConsolidatedPayablesAndAccruedExpenses::class)]
#[UsesClass(BalanceSheetConsolidatedReceivables::class)]
#[UsesClass(BalanceSheetCurrentAssets::class)]
#[UsesClass(BalanceSheetCurrentLiabilities::class)]
#[UsesClass(BalanceSheetLiabilities::class)]
#[UsesClass(BalanceSheetNonCurrentAssets::class)]
#[UsesClass(BalanceSheetNonCurrentLiabilities::class)]
#[UsesClass(BalanceSheetShareholdersEquity::class)]
#[UsesClass(CashFlow::class)]
#[UsesClass(CashFlowCashFlow::class)]
#[UsesClass(CashFlowFinancingActivities::class)]
#[UsesClass(CashFlowInvestingActivities::class)]
#[UsesClass(CashFlowOperatingActivities::class)]
#[UsesClass(CashFlowConsolidated::class)]
#[UsesClass(CashFlowConsolidatedCashFlow::class)]
#[UsesClass(CashFlowConsolidatedCashFlowFromFinancingActivities::class)]
#[UsesClass(CashFlowConsolidatedCashFlowFromInvestingActivities::class)]
#[UsesClass(CashFlowConsolidatedCashFlowFromOperatingActivities::class)]
#[UsesClass(CashFlowConsolidatedCashPosition::class)]
#[UsesClass(CashFlowConsolidatedSupplementalData::class)]
#[UsesClass(DirectHolders::class)]
#[UsesClass(Dividends::class)]
#[UsesClass(DividendsDividend::class)]
#[UsesClass(DividendsCalendar::class)]
#[UsesClass(Earnings::class)]
#[UsesClass(EarningsEarning::class)]
#[UsesClass(EarningsCalendar::class)]
#[UsesClass(EarningsCalendarEarning::class)]
#[UsesClass(Holder::class)]
#[UsesClass(IncomeStatement::class)]
#[UsesClass(IncomeStatementConsolidated::class)]
#[UsesClass(IncomeStatementConsolidatedCostOfRevenue::class)]
#[UsesClass(IncomeStatementConsolidatedDepreciation::class)]
#[UsesClass(IncomeStatementConsolidatedDividendsAndShares::class)]
#[UsesClass(IncomeStatementConsolidatedEarningsPerShare::class)]
#[UsesClass(IncomeStatementConsolidatedEbitda::class)]
#[UsesClass(IncomeStatementConsolidatedExpenses::class)]
#[UsesClass(IncomeStatementConsolidatedGrossProfit::class)]
#[UsesClass(IncomeStatementConsolidatedIncomeStatement::class)]
#[UsesClass(IncomeStatementConsolidatedNetIncome::class)]
#[UsesClass(IncomeStatementConsolidatedOperatingIncome::class)]
#[UsesClass(IncomeStatementConsolidatedOtherIncomeAndExpenses::class)]
#[UsesClass(IncomeStatementConsolidatedPretaxIncome::class)]
#[UsesClass(IncomeStatementConsolidatedRevenue::class)]
#[UsesClass(IncomeStatementConsolidatedTaxes::class)]
#[UsesClass(IncomeStatementIncomeStatement::class)]
#[UsesClass(IncomeStatementNonOperatingInterest::class)]
#[UsesClass(IncomeStatementOperationExpense::class)]
#[UsesClass(InsiderTransactions::class)]
#[UsesClass(InsiderTransactionsInsiderTransaction::class)]
#[UsesClass(InstitutionalHolders::class)]
#[UsesClass(KeyExecutives::class)]
#[UsesClass(KeyExecutivesKeyExecutive::class)]
#[UsesClass(IpoCalendar::class)]
#[UsesClass(Logo::class)]
#[UsesClass(LogoMeta::class)]
#[UsesClass(Meta::class)]
#[UsesClass(PressRelease::class)]
#[UsesClass(PressReleases::class)]
#[UsesClass(PressReleasesPagination::class)]
#[UsesClass(Profile::class)]
#[UsesClass(Splits::class)]
#[UsesClass(SplitsSplit::class)]
#[UsesClass(SplitsCalendar::class)]
#[UsesClass(Statistics::class)]
#[UsesClass(StatisticsBalanceSheet::class)]
#[UsesClass(StatisticsCashFlow::class)]
#[UsesClass(StatisticsDividendsAndSplits::class)]
#[UsesClass(StatisticsFinancials::class)]
#[UsesClass(StatisticsIncomeStatement::class)]
#[UsesClass(StatisticsStatistics::class)]
#[UsesClass(StatisticsStockPriceSummary::class)]
#[UsesClass(StatisticsStockStatistics::class)]
#[UsesClass(StatisticsValuationsMetrics::class)]
#[UsesClass(MarketCapitalization::class)]
#[UsesClass(MarketCapitalizationMarketCap::class)]
#[UsesClass(LastChanges::class)]
#[UsesClass(LastChangesPagination::class)]
#[UsesClass(LastChangesData::class)]
final class FundamentalsTest extends TestCase
{
    public function testLogo(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createDemo());

        self::assertInstanceOf(
            Logo::class,
            $fundamentals->logo('AAPL'),
        );
    }

    public function testProfile(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('profile.json'));

        self::assertInstanceOf(
            Profile::class,
            $fundamentals->profile('AAPL'),
        );
    }

    public function testDividends(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createDemo());

        self::assertInstanceOf(
            Dividends::class,
            $fundamentals->dividends('AAPL'),
        );
    }

    public function testDividendsCalendar(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('dividends_calendar.json'));

        $dividendsCalendar = $fundamentals->dividendsCalendar();

        self::assertInstanceOf(DividendsCalendar::class, $dividendsCalendar[0]);
    }

    public function testSplits(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createDemo());

        self::assertInstanceOf(
            Splits::class,
            $fundamentals->splits('AAPL'),
        );
    }

    public function testSplitsCalendar(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('splits_calendar.json'));

        $splitsCalendar = $fundamentals->splitsCalendar();

        self::assertInstanceOf(SplitsCalendar::class, $splitsCalendar[0]);
    }

    public function testEarnings(): void
    {
        $client = ClientFixture::createWithResponse('earnings.json');
        $fundamentals = new Fundamentals($client);

        $earnings = $fundamentals->earnings('AAPL', outputSize: 2);

        self::assertCount(2, $earnings->earnings);
        self::assertSame('/earnings', $client->getLastPath());
        self::assertSame(2, $client->getLastQueryParams()['outputsize']);
        self::assertArrayNotHasKey('outputSize', $client->getLastQueryParams());
    }

    public function testEarningsCalendar(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('earnings_calendar.json'));

        self::assertInstanceOf(
            EarningsCalendar::class,
            $fundamentals->earningsCalendar(),
        );
    }

    public function testIpoCalendar(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('ipo_calendar.json'));

        $ipoCalendar = $fundamentals->ipoCalendar();

        self::assertInstanceOf(IpoCalendar::class, $ipoCalendar[(string) array_key_first($ipoCalendar)][0]);
    }

    public function testStatistics(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('statistics.json'));

        self::assertInstanceOf(
            Statistics::class,
            $fundamentals->statistics('TSM'),
        );
    }

    public function testIncomeStatement(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('income_statement.json'));

        self::assertInstanceOf(
            IncomeStatement::class,
            $fundamentals->incomeStatement('AAPL'),
        );
    }

    public function testIncomeStatementConsolidated(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createDemo());

        self::assertInstanceOf(
            IncomeStatementConsolidated::class,
            $fundamentals->incomeStatementConsolidated('AAPL'),
        );
    }

    public function testBalanceSheet(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createDemo());

        self::assertInstanceOf(
            BalanceSheet::class,
            $fundamentals->balanceSheet('AAPL'),
        );
    }

    public function testBalanceSheetConsolidated(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('balance_sheet_consolidated.json'));

        self::assertInstanceOf(
            BalanceSheetConsolidated::class,
            $fundamentals->balanceSheetConsolidated('AAPL'),
        );
    }

    public function testCashFlow(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createDemo());

        self::assertInstanceOf(
            CashFlow::class,
            $fundamentals->cashFlow('AAPL'),
        );
    }

    public function testCashFlowConsolidated(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('cash_flow_consolidated.json'));

        self::assertInstanceOf(
            CashFlowConsolidated::class,
            $fundamentals->cashFlowConsolidated('AAPL'),
        );
    }

    public function testKeyExecutives(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createDemo());

        self::assertInstanceOf(
            KeyExecutives::class,
            $fundamentals->keyExecutives('AAPL'),
        );
    }

    public function testMarketCapitalization(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('market_capitalization.json'));

        self::assertInstanceOf(
            MarketCapitalization::class,
            $fundamentals->marketCapitalization('AAPL'),
        );
    }

    public function testPressReleases(): void
    {
        $client = ClientFixture::createWithResponse('press_releases.json');
        $fundamentals = new Fundamentals($client);

        $pressReleases = $fundamentals->pressReleases('AAPL', outputsize: 2, page: 1);

        self::assertCount(2, $pressReleases->pressReleases);
        self::assertSame(1, $pressReleases->pagination?->currentPage);
        self::assertSame(2, $pressReleases->pagination->perPage);
        self::assertSame('/press_releases', $client->getLastPath());
        self::assertSame(1, $client->getLastQueryParams()['page']);
    }

    public function testLastChanges(): void
    {
        $fundamentals = new Fundamentals(ClientFixture::createWithResponse('last_changes.json'));

        self::assertInstanceOf(
            LastChanges::class,
            $fundamentals->lastChanges(EndpointEnum::Statistics),
        );
    }
}
