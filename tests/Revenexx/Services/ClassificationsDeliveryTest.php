<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class ClassificationsDeliveryTest extends TestCase
{
    private $client;
    private $classificationsDelivery;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsDelivery = new ClassificationsDelivery($this->client);
    }

    public function testMethodClassificationsDeliveryDeliver(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsDelivery->classificationsDeliveryDeliver(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsDeliveryDefault(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsDelivery->classificationsDeliveryDefault(
        );

        $this->assertSame($data, $response);
    }

}
