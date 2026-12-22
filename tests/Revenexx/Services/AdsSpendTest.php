<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\AdsSpendRoasModel;
use Revenexx\Enums\Lang;

final class AdsSpendTest extends TestCase
{
    private $client;
    private $adsSpend;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->adsSpend = new AdsSpend($this->client);
    }

    public function testMethodAdsSpendFigures(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsSpend->adsSpendFigures(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsSpendCampaigns(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsSpend->adsSpendCampaigns(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsSpendRoas(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsSpend->adsSpendRoas(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsSpendCampaign(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsSpend->adsSpendCampaign(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsSpendList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsSpend->adsSpendList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsSpendImport(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsSpend->adsSpendImport(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsSpendGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsSpend->adsSpendGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsSpendSummary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsSpend->adsSpendSummary(
        );

        $this->assertSame($data, $response);
    }

}
