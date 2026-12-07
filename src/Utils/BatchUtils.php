<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Utils;

use const JSON_THROW_ON_ERROR;

readonly class BatchUtils
{
    public const string Path = '/batch';

    /**
     * Encodes request URLs keyed by request name into the /batch request body.
     *
     * @param array<string, string> $urls
     */
    public static function encodeRequests(array $urls): string
    {
        return json_encode(
            array_map(static fn (string $url): array => ['url' => $url], $urls),
            JSON_THROW_ON_ERROR,
        );
    }

    /**
     * Decodes the /batch response into raw JSON responses keyed by request name.
     *
     * @return array<string, string>
     */
    public static function decodeResponse(string $json): array
    {
        /** @var array{data?: array<string, array{status?: string, response?: array<string, scalar|array<array-key, scalar|null>|null>}>} $responseContents */
        $responseContents = json_decode($json, associative: true, flags: JSON_THROW_ON_ERROR);

        $rawItems = [];
        foreach ($responseContents['data'] ?? [] as $key => $item) {
            $rawItems[$key] = json_encode($item['response'] ?? $item, JSON_THROW_ON_ERROR);
        }

        return $rawItems;
    }
}
