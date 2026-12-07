<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Tests\Api;

use MarekSkopal\TwelveData\Api\Advanced;
use MarekSkopal\TwelveData\Api\TwelveDataApi;
use MarekSkopal\TwelveData\Dto\Advanced\ApiUsage;
use MarekSkopal\TwelveData\Tests\Fixtures\Client\ClientFixture;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Advanced::class)]
#[UsesClass(TwelveDataApi::class)]
#[UsesClass(ApiUsage::class)]
final class AdvancedTest extends TestCase
{
    public function testApiUsage(): void
    {
        $client = ClientFixture::createWithResponse('api_usage.json');
        $advanced = new Advanced($client);

        self::assertInstanceOf(
            ApiUsage::class,
            $advanced->apiUsage(timezone: 'Europe/Prague'),
        );
        self::assertSame('/api_usage', $client->getLastPath());
        self::assertSame('Europe/Prague', $client->getLastQueryParams()['timezone']);
    }
}
