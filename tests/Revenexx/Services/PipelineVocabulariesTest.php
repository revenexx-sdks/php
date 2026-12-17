<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\PipelineVocabulariesGetName;

final class PipelineVocabulariesTest extends TestCase
{
    private $client;
    private $pipelineVocabularies;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->pipelineVocabularies = new PipelineVocabularies($this->client);
    }

    public function testMethodPipelineVocabulariesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineVocabularies->pipelineVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineVocabulariesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineVocabularies->pipelineVocabulariesGet(
            PipelineVocabulariesGetName::LOSTREASONS()
        );

        $this->assertSame($data, $response);
    }

}
