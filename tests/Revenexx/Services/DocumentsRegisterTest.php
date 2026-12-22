<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\DocumentsListSource;
use Revenexx\Enums\DocumentsListVisibility;
use Revenexx\Enums\DocumentTrashedMode;
use Revenexx\Enums\DocumentSource;
use Revenexx\Enums\DocumentVisibility;

final class DocumentsRegisterTest extends TestCase
{
    private $client;
    private $documentsRegister;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->documentsRegister = new DocumentsRegister($this->client);
    }

    public function testMethodDocumentsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsRegister->documentsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsRegister->documentsCreate(
            "",
            "order",
            "RE-2026-004711.pdf",
            "invoice"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsRegister->documentsEmptyTrash(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsPurge(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsRegister->documentsPurge(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsRegister->documentsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsRegister->documentsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsRegister->documentsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsLink(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsRegister->documentsLink(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsRegister->documentsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

}
