<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class JourneysStatsTest extends TestCase
{
    private $client;
    private $journeysStats;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->journeysStats = new JourneysStats($this->client);
    }

    public function testMethodJourneysStatsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysStats->journeysStatsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysStatsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysStats->journeysStatsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
