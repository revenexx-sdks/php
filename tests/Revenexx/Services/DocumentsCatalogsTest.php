<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Audience;
use Revenexx\Enums\CatalogTrashedMode;
use Revenexx\Enums\CatalogAccess;

final class DocumentsCatalogsTest extends TestCase
{
    private $client;
    private $documentsCatalogs;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->documentsCatalogs = new DocumentsCatalogs($this->client);
    }

    public function testMethodDocumentsCatalogProfilesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogProfilesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogProfilesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogProfilesCreate(
            array(),
            "Standardkataloge"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogProfilesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogProfilesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogProfilesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogProfilesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsCreate(
            "Sortimentskatalog 2027"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsBySku(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsBySku(
            "08834500"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsEmptyTrash(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsPurge(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsPurge(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsLink(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsLink(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsMarks(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsMarks(
            "",
            "50-51"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogVersionsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogVersionsList(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogVersionsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogVersionsCreate(
            "",
            "ast_01K7Q2M4X8V6"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogPagesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogPagesList(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogPagesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogPagesGet(
            "",
            "",
            1
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogPagesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogPagesUpdate(
            "",
            "",
            1,
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogVersionsPublish(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogVersionsPublish(
            "",
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsCatalogVersionsRecognize(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsCatalogs->documentsCatalogVersionsRecognize(
            "",
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

}
