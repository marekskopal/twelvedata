<?php

declare(strict_types=1);

namespace MarekSkopal\TwelveData\Tests\Fixtures\Client;

use MarekSkopal\TwelveData\Client\Client;
use MarekSkopal\TwelveData\Client\ClientInterface;
use MarekSkopal\TwelveData\Config\Config;

final class ClientFixture implements ClientInterface
{
    private ?string $lastPath = null;

    /** @var array<string, scalar|null> */
    private array $lastQueryParams = [];

    private ?string $lastBody = null;

    public function __construct(private string $responseFilename)
    {
    }

    public static function createDemo(): ClientInterface
    {
        return new Client(new Config(apiKey: 'demo'));
    }

    public static function createWithResponse(string $responseFilename): self
    {
        return new self($responseFilename);
    }

    /** @param array<string, scalar|null> $queryParams */
    public function get(string $path, array $queryParams, int $retryCount = 0): string
    {
        $this->lastPath = $path;
        $this->lastQueryParams = $queryParams;

        return $this->getResponse();
    }

    public function post(string $path, string $body, int $retryCount = 0): string
    {
        $this->lastPath = $path;
        $this->lastBody = $body;

        return $this->getResponse();
    }

    public function getLastPath(): ?string
    {
        return $this->lastPath;
    }

    /** @return array<string, scalar|null> */
    public function getLastQueryParams(): array
    {
        return $this->lastQueryParams;
    }

    public function getLastBody(): ?string
    {
        return $this->lastBody;
    }

    private function getResponse(): string
    {
        return (string) file_get_contents(__DIR__ . '/../Response/' . $this->responseFilename);
    }
}
