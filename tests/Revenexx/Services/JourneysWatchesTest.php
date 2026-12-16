<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class JourneysWatchesTest extends TestCase
{
    private $client;
    private $journeysWatches;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->journeysWatches = new JourneysWatches($this->client);
    }

    public function testMethodJourneysWatchesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysWatches->journeysWatchesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysWatchesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysWatches->journeysWatchesCreate(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysWatchesDelete(): void
    {

        $data = array(
            "deleted" => true,
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysWatches->journeysWatchesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysWatchesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysWatches->journeysWatchesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
