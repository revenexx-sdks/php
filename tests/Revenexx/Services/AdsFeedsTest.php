<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\FeedRefWriteDestination;
use Revenexx\Enums\FeedRefPatchDestination;

final class AdsFeedsTest extends TestCase
{
    private $client;
    private $adsFeeds;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->adsFeeds = new AdsFeeds($this->client);
    }

    public function testMethodAdsFeedsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsFeeds->adsFeedsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsFeedsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsFeeds->adsFeedsCreate(
            FeedRefWriteDestination::GOOGLEMERCHANTCENTER(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsFeedsDelete(): void
    {

        $data = array(
            "deleted" => true,
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsFeeds->adsFeedsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsFeedsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsFeeds->adsFeedsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsFeedsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsFeeds->adsFeedsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
