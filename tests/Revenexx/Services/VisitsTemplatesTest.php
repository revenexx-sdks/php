<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\VisitsVocabulariesGetName;
use Revenexx\Enums\VisitsVocabularyValuesListVocabulary;
use Revenexx\Enums\VocabularyValueCreateVocabulary;
use Revenexx\Enums\VocabularyValueUpdateVocabulary;

final class VisitsTemplatesTest extends TestCase
{
    private $client;
    private $visitsTemplates;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsTemplates = new VisitsTemplates($this->client);
    }

    public function testMethodVisitsDefaults(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsDefaults(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTemplatesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsTemplatesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTemplatesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsTemplatesCreate(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTemplatesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsTemplatesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTemplatesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsTemplatesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTemplatesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsTemplatesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVocabulariesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVocabulariesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsVocabulariesGet(
            VisitsVocabulariesGetName::PURPOSE()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVocabularyValuesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsVocabularyValuesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVocabularyValuesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsVocabularyValuesCreate(
            "",
            VocabularyValueCreateVocabulary::PURPOSE()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVocabularyValuesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsVocabularyValuesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVocabularyValuesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsVocabularyValuesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVocabularyValuesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTemplates->visitsVocabularyValuesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
