<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class JourneysJobsTest extends TestCase
{
    private $client;
    private $journeysJobs;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->journeysJobs = new JourneysJobs($this->client);
    }

    public function testMethodJourneysJobsSteps(): void
    {

        $data = array(
            "done" => true,
            "processed" => 1);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysJobs->journeysJobsSteps(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysJobsTriggers(): void
    {

        $data = array(
            "date_triggers" => array(),
            "sweep" => array(),
            "templates_settled" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysJobs->journeysJobsTriggers(
        );

        $this->assertSame($data, $response);
    }

}
