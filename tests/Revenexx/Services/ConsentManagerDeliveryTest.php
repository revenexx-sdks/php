<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class ConsentManagerDeliveryTest extends TestCase
{
    private $client;
    private $consentManagerDelivery;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->consentManagerDelivery = new ConsentManagerDelivery($this->client);
    }

    public function testMethodConsentManagerDeliveryPolicy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->consentManagerDelivery->consentManagerDeliveryPolicy(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodConsentManagerDeliveryPreview(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->consentManagerDelivery->consentManagerDeliveryPreview(
            ""
        );

        $this->assertSame($data, $response);
    }

}
