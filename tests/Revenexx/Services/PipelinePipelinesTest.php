<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\PipelineCreateValueBasis;
use Revenexx\Enums\PipelineCreateWonRule;
use Revenexx\Enums\PipelineUpdateValueBasis;
use Revenexx\Enums\PipelineUpdateWonRule;

final class PipelinePipelinesTest extends TestCase
{
    private $client;
    private $pipelinePipelines;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->pipelinePipelines = new PipelinePipelines($this->client);
    }

    public function testMethodPipelinePipelinesSeed(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelinePipelines->pipelinePipelinesSeed(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelinePipelinesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelinePipelines->pipelinePipelinesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelinePipelinesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelinePipelines->pipelinePipelinesCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelinePipelinesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelinePipelines->pipelinePipelinesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelinePipelinesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelinePipelines->pipelinePipelinesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelinePipelinesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelinePipelines->pipelinePipelinesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelinePipelinesBoard(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelinePipelines->pipelinePipelinesBoard(
            ""
        );

        $this->assertSame($data, $response);
    }

}
