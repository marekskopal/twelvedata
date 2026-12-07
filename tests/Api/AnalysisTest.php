<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Tests\Api;

use MarekSkopal\TwelveData\Api\Analysis;
use MarekSkopal\TwelveData\Api\TwelveDataApi;
use MarekSkopal\TwelveData\Client\Client;
use MarekSkopal\TwelveData\Config\Config;
use MarekSkopal\TwelveData\Dto\Analysis\AnalystRatingsSnapshot;
use MarekSkopal\TwelveData\Dto\Analysis\AnalystRatingsSnapshotRating;
use MarekSkopal\TwelveData\Dto\Analysis\AnalystRatingsUsEquities;
use MarekSkopal\TwelveData\Dto\Analysis\AnalystRatingsUsEquitiesRating;
use MarekSkopal\TwelveData\Dto\Analysis\EarningsEstimate;
use MarekSkopal\TwelveData\Dto\Analysis\EarningsEstimateEarningsEstimate;
use MarekSkopal\TwelveData\Dto\Analysis\EpsRevisions;
use MarekSkopal\TwelveData\Dto\Analysis\EpsRevisionsEpsRevision;
use MarekSkopal\TwelveData\Dto\Analysis\EpsTrend;
use MarekSkopal\TwelveData\Dto\Analysis\EpsTrendEpsTrend;
use MarekSkopal\TwelveData\Dto\Analysis\GrowthEstimates;
use MarekSkopal\TwelveData\Dto\Analysis\GrowthEstimatesGrowthEstimates;
use MarekSkopal\TwelveData\Dto\Analysis\Meta;
use MarekSkopal\TwelveData\Dto\Analysis\PriceTarget;
use MarekSkopal\TwelveData\Dto\Analysis\PriceTargetPriceTarget;
use MarekSkopal\TwelveData\Dto\Analysis\Recommendations;
use MarekSkopal\TwelveData\Dto\Analysis\RecommendationsMonth;
use MarekSkopal\TwelveData\Dto\Analysis\RecommendationsTrends;
use MarekSkopal\TwelveData\Dto\Analysis\RevenueEstimate;
use MarekSkopal\TwelveData\Dto\Analysis\RevenueEstimateRevenueEstimate;
use MarekSkopal\TwelveData\Tests\Fixtures\Client\ClientFixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Analysis::class)]
#[UsesClass(TwelveDataApi::class)]
#[UsesClass(Client::class)]
#[UsesClass(Config::class)]
#[UsesClass(Meta::class)]
#[UsesClass(EarningsEstimate::class)]
#[UsesClass(EarningsEstimateEarningsEstimate::class)]
#[UsesClass(RevenueEstimate::class)]
#[UsesClass(RevenueEstimateRevenueEstimate::class)]
#[UsesClass(EpsTrend::class)]
#[UsesClass(EpsTrendEpsTrend::class)]
#[UsesClass(EpsRevisions::class)]
#[UsesClass(EpsRevisionsEpsRevision::class)]
#[UsesClass(GrowthEstimates::class)]
#[UsesClass(GrowthEstimatesGrowthEstimates::class)]
#[UsesClass(Recommendations::class)]
#[UsesClass(RecommendationsTrends::class)]
#[UsesClass(RecommendationsMonth::class)]
#[UsesClass(PriceTarget::class)]
#[UsesClass(PriceTargetPriceTarget::class)]
#[UsesClass(AnalystRatingsSnapshot::class)]
#[UsesClass(AnalystRatingsSnapshotRating::class)]
#[UsesClass(AnalystRatingsUsEquities::class)]
#[UsesClass(AnalystRatingsUsEquitiesRating::class)]
final class AnalysisTest extends TestCase
{
    public function testEarningsEstimate(): void
    {
        $analysis = new Analysis(ClientFixture::createWithResponse('earnings_estimate.json'));

        self::assertInstanceOf(
            EarningsEstimate::class,
            $analysis->earningsEstimate('AAPL'),
        );
    }

    public function testRevenueEstimate(): void
    {
        $analysis = new Analysis(ClientFixture::createWithResponse('revenue_estimate.json'));

        self::assertInstanceOf(
            RevenueEstimate::class,
            $analysis->revenueEstimate('AAPL'),
        );
    }

    public function testEpsTrend(): void
    {
        $analysis = new Analysis(ClientFixture::createWithResponse('eps_trend.json'));

        self::assertInstanceOf(
            EpsTrend::class,
            $analysis->epsTrend('AAPL'),
        );
    }

    public function testEpsRevisions(): void
    {
        $analysis = new Analysis(ClientFixture::createWithResponse('eps_revisions.json'));

        self::assertInstanceOf(
            EpsRevisions::class,
            $analysis->epsRevisions('AAPL'),
        );
    }

    public function testGrowthEstimates(): void
    {
        $analysis = new Analysis(ClientFixture::createWithResponse('growth_estimates.json'));

        self::assertInstanceOf(
            GrowthEstimates::class,
            $analysis->growthEstimates('AAPL'),
        );
    }

    public function testRecommendations(): void
    {
        $analysis = new Analysis(ClientFixture::createWithResponse('recommendations.json'));

        self::assertInstanceOf(
            Recommendations::class,
            $analysis->recommendations('AAPL'),
        );
    }

    public function testPriceTarget(): void
    {
        $analysis = new Analysis(ClientFixture::createWithResponse('price_target.json'));

        self::assertInstanceOf(
            PriceTarget::class,
            $analysis->priceTarget('AAPL'),
        );
    }

    public function testAnalystRatingsSnapshot(): void
    {
        $analysis = new Analysis(ClientFixture::createWithResponse('analyst_ratings_snapshot.json'));

        self::assertInstanceOf(
            AnalystRatingsSnapshot::class,
            $analysis->analystRatingsSnapshot('AAPL'),
        );
    }

    public function testAnalystRatingsUsEquities(): void
    {
        $client = ClientFixture::createWithResponse('analyst_ratings_us_equities.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            AnalystRatingsUsEquities::class,
            $analysis->analystRatingsUsEquities('AAPL'),
        );
        self::assertSame('/analyst_ratings/us_equities', $client->getLastPath());
    }
}
