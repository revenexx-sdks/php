<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class JourneysStepsTest extends TestCase
{
    private $client;
    private $journeysSteps;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->journeysSteps = new JourneysSteps($this->client);
    }

    public function testMethodJourneysStepsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysSteps->journeysStepsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysStepsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysSteps->journeysStepsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
