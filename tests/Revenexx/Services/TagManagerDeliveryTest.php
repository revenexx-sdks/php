<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class TagManagerDeliveryTest extends TestCase
{
    private $client;
    private $tagManagerDelivery;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->tagManagerDelivery = new TagManagerDelivery($this->client);
    }

    public function testMethodTagManagerDeliveryContainer(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->tagManagerDelivery->tagManagerDeliveryContainer(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodTagManagerDeliveryPreview(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->tagManagerDelivery->tagManagerDeliveryPreview(
            ""
        );

        $this->assertSame($data, $response);
    }

}
