<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class PipelineForecastTest extends TestCase
{
    private $client;
    private $pipelineForecast;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->pipelineForecast = new PipelineForecast($this->client);
    }

    public function testMethodPipelineForecastMonths(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineForecast->pipelineForecastMonths(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineForecastByOwner(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineForecast->pipelineForecastByOwner(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineForecastSummary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineForecast->pipelineForecastSummary(
        );

        $this->assertSame($data, $response);
    }

}
