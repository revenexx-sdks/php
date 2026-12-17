<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Tone;
use Revenexx\Enums\MaterialCategoryTone;
use Revenexx\Enums\MaterialTrashedMode;
use Revenexx\Enums\MaterialSource;

final class DocumentsMaterialsTest extends TestCase
{
    private $client;
    private $documentsMaterials;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->documentsMaterials = new DocumentsMaterials($this->client);
    }

    public function testMethodDocumentsMaterialCategoriesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialCategoriesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialCategoriesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialCategoriesCreate(
            "price_lists",
            "Price lists"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialCategoriesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialCategoriesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialCategoriesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialCategoriesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialCategoriesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialCategoriesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialCategoriesMakeDefault(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialCategoriesMakeDefault(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialSharesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialSharesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialSharesOpen(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialSharesOpen(
            "q3Xv2Lr9TzB7cWm1Ka0pYe5uJ8fHd4Ns6Gi1Ro2Ex0A"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialSharesRevoke(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialSharesRevoke(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsCreate(
            "price_lists",
            "Preisliste-Industrie-2027.pdf",
            "Preisliste Industrie 2027"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsEmptyTrash(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsPurge(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsPurge(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsLink(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsLink(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsReplace(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsReplace(
            "",
            "Preisliste-Industrie-2027.pdf"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentsMaterialSharesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->documentsMaterials->documentsMaterialSharesCreate(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

}
