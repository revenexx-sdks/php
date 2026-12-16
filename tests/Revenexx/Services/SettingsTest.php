<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class SettingsTest extends TestCase
{
    private $client;
    private $settings;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->settings = new Settings($this->client);
    }

    public function testMethodSettingsGetAppSettings(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->settings->settingsGetAppSettings(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSettingsListPortals(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->settings->settingsListPortals(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSettingsListStorefronts(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->settings->settingsListStorefronts(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSettingsListTeam(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->settings->settingsListTeam(
        );

        $this->assertSame($data, $response);
    }

}
