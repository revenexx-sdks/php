<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ProductsTrashed;
use Revenexx\Enums\ProductsAssetsListSource;
use Revenexx\Enums\ProductsAssetsListLicense;
use Revenexx\Enums\AssetsLicense;
use Revenexx\Enums\AssetsSource;

final class ProductsAssetsTest extends TestCase
{
    private $client;
    private $productsAssets;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->productsAssets = new ProductsAssets($this->client);
    }

    public function testMethodProductsAssetsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->productsAssets->productsAssetsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsAssetsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->productsAssets->productsAssetsCreate(
            "",
            "acme-4711-blk_packshot_1"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsAssetsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->productsAssets->productsAssetsEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsAssetsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->productsAssets->productsAssetsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsAssetsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->productsAssets->productsAssetsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsAssetsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->productsAssets->productsAssetsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsAssetsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->productsAssets->productsAssetsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsAssetsUsage(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->productsAssets->productsAssetsUsage(
            ""
        );

        $this->assertSame($data, $response);
    }

}
