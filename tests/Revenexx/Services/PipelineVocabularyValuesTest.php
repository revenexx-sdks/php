<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\PipelineVocabularyValuesListVocabulary;
use Revenexx\Enums\ValueCreateVocabulary;

final class PipelineVocabularyValuesTest extends TestCase
{
    private $client;
    private $pipelineVocabularyValues;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->pipelineVocabularyValues = new PipelineVocabularyValues($this->client);
    }

    public function testMethodPipelineVocabularyValuesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineVocabularyValues->pipelineVocabularyValuesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineVocabularyValuesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineVocabularyValues->pipelineVocabularyValuesCreate(
            "",
            array(),
            ValueCreateVocabulary::LOSTREASONS()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineVocabularyValuesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineVocabularyValues->pipelineVocabularyValuesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineVocabularyValuesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineVocabularyValues->pipelineVocabularyValuesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
