<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\StageCreateReachedBy;
use Revenexx\Enums\StageUpdateReachedBy;

final class PipelineStagesTest extends TestCase
{
    private $client;
    private $pipelineStages;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->pipelineStages = new PipelineStages($this->client);
    }

    public function testMethodPipelineStagesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineStages->pipelineStagesCreate(
            "",
            "",
            1
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineStagesOrder(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineStages->pipelineStagesOrder(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineStagesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineStages->pipelineStagesDelete(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineStagesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineStages->pipelineStagesUpdate(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

}
