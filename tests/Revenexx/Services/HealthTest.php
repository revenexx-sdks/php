<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class HealthTest extends TestCase
{
    private $client;
    private $health;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->health = new Health($this->client);
    }

    public function testMethodHealthLive(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->health->healthLive(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHealthReady(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->health->healthReady(
        );

        $this->assertSame($data, $response);
    }

}
