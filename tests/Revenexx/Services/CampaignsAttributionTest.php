<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class CampaignsAttributionTest extends TestCase
{
    private $client;
    private $campaignsAttribution;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->campaignsAttribution = new CampaignsAttribution($this->client);
    }

    public function testMethodCampaignsAttributionList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaignsAttribution->campaignsAttributionList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsAttributionGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaignsAttribution->campaignsAttributionGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsAttributionSweep(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaignsAttribution->campaignsAttributionSweep(
            array()
        );

        $this->assertSame($data, $response);
    }

}
