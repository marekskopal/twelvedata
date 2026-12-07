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
        $client = ClientFixture::createWithResponse('earnings_estimate.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            EarningsEstimate::class,
            $analysis->earningsEstimate('AAPL', micCode: 'XNGS'),
        );
        self::assertSame('/earnings_estimate', $client->getLastPath());
        self::assertSame('XNGS', $client->getLastQueryParams()['mic_code']);
    }

    public function testRevenueEstimate(): void
    {
        $client = ClientFixture::createWithResponse('revenue_estimate.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            RevenueEstimate::class,
            $analysis->revenueEstimate('AAPL', micCode: 'XNGS'),
        );
        self::assertSame('/revenue_estimate', $client->getLastPath());
        self::assertSame('XNGS', $client->getLastQueryParams()['mic_code']);
    }

    public function testEpsTrend(): void
    {
        $client = ClientFixture::createWithResponse('eps_trend.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            EpsTrend::class,
            $analysis->epsTrend('AAPL', micCode: 'XNGS'),
        );
        self::assertSame('/eps_trend', $client->getLastPath());
        self::assertSame('XNGS', $client->getLastQueryParams()['mic_code']);
    }

    public function testEpsRevisions(): void
    {
        $client = ClientFixture::createWithResponse('eps_revisions.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            EpsRevisions::class,
            $analysis->epsRevisions('AAPL', micCode: 'XNGS'),
        );
        self::assertSame('/eps_revisions', $client->getLastPath());
        self::assertSame('XNGS', $client->getLastQueryParams()['mic_code']);
    }

    public function testGrowthEstimates(): void
    {
        $client = ClientFixture::createWithResponse('growth_estimates.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            GrowthEstimates::class,
            $analysis->growthEstimates('AAPL', micCode: 'XNGS'),
        );
        self::assertSame('/growth_estimates', $client->getLastPath());
        self::assertSame('XNGS', $client->getLastQueryParams()['mic_code']);
    }

    public function testRecommendations(): void
    {
        $client = ClientFixture::createWithResponse('recommendations.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            Recommendations::class,
            $analysis->recommendations('AAPL', micCode: 'XNGS'),
        );
        self::assertSame('/recommendations', $client->getLastPath());
        self::assertSame('XNGS', $client->getLastQueryParams()['mic_code']);
    }

    public function testPriceTarget(): void
    {
        $client = ClientFixture::createWithResponse('price_target.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            PriceTarget::class,
            $analysis->priceTarget('AAPL', micCode: 'XNGS'),
        );
        self::assertSame('/price_target', $client->getLastPath());
        self::assertSame('XNGS', $client->getLastQueryParams()['mic_code']);
    }

    public function testAnalystRatingsSnapshot(): void
    {
        $client = ClientFixture::createWithResponse('analyst_ratings_snapshot.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            AnalystRatingsSnapshot::class,
            $analysis->analystRatingsSnapshot('AAPL', micCode: 'XNGS'),
        );
        self::assertSame('/analyst_ratings/light', $client->getLastPath());
        self::assertSame('XNGS', $client->getLastQueryParams()['mic_code']);
    }

    public function testAnalystRatingsUsEquities(): void
    {
        $client = ClientFixture::createWithResponse('analyst_ratings_us_equities.json');
        $analysis = new Analysis($client);

        self::assertInstanceOf(
            AnalystRatingsUsEquities::class,
            $analysis->analystRatingsUsEquities('AAPL', micCode: 'XNGS'),
        );
        self::assertSame('/analyst_ratings/us_equities', $client->getLastPath());
        self::assertSame('XNGS', $client->getLastQueryParams()['mic_code']);
    }
}
