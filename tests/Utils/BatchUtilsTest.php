<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Tests\Utils;

use MarekSkopal\TwelveData\Utils\BatchUtils;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(BatchUtils::class)]
final class BatchUtilsTest extends TestCase
{
    public function testEncodeRequests(): void
    {
        self::assertSame(
            '{"r1":{"url":"\/price?symbol=AAPL"}}',
            BatchUtils::encodeRequests(['r1' => '/price?symbol=AAPL']),
        );
    }

    public function testDecodeResponse(): void
    {
        $json = '{"code":200,"status":"success","data":{'
            . '"r1":{"status":"success","response":{"price":"348.17"}},'
            . '"r2":{"status":"error","response":{"code":400,"message":"bad","status":"error"}}}}';

        self::assertSame(
            [
                'r1' => '{"price":"348.17"}',
                'r2' => '{"code":400,"message":"bad","status":"error"}',
            ],
            BatchUtils::decodeResponse($json),
        );
    }
}
