<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class JourneysVersionsTest extends TestCase
{
    private $client;
    private $journeysVersions;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->journeysVersions = new JourneysVersions($this->client);
    }

    public function testMethodJourneysVersionsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysVersions->journeysVersionsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysVersionsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysVersions->journeysVersionsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
