<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class CampaignsAssetsTest extends TestCase
{
    private $client;
    private $campaignsAssets;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->campaignsAssets = new CampaignsAssets($this->client);
    }

    public function testMethodCampaignsAssetsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaignsAssets->campaignsAssetsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsAssetsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaignsAssets->campaignsAssetsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsAssetsDetach(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaignsAssets->campaignsAssetsDetach(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

}
