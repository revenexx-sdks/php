<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\AdsPlatformsAccountsPlatform;
use Revenexx\Enums\PlatformAccountAddPlatform;

final class AdsPlatformsTest extends TestCase
{
    private $client;
    private $adsPlatforms;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->adsPlatforms = new AdsPlatforms($this->client);
    }

    public function testMethodAdsPlatformsTargets(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsPlatforms->adsPlatformsTargets(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsPlatformsAccounts(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsPlatforms->adsPlatformsAccounts(
            AdsPlatformsAccountsPlatform::GOOGLEADS()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsPlatformsAdd(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsPlatforms->adsPlatformsAdd(
            "",
            PlatformAccountAddPlatform::GOOGLEADS()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsPlatformsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsPlatforms->adsPlatformsList(
        );

        $this->assertSame($data, $response);
    }

}
