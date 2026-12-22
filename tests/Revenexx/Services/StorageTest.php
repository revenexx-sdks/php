<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\StoreAssetRequestVisibility;
use Revenexx\Enums\AssetUpdateVisibility;
use Revenexx\Enums\CreateUploadRequestVisibility;

final class StorageTest extends TestCase
{
    private $client;
    private $storage;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->storage = new Storage($this->client);
    }

    public function testMethodAssetIndex(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetIndex(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetStore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetStore(
            InputFile::withData('', "image/png")
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetBulk(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetBulk(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetDestroy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetDestroy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetShow(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetShow(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentShow(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->documentShow(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDocumentStore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->documentStore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetDownload(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetDownload(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetPermanent(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetPermanent(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetReprocess(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetReprocess(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetSign(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetSign(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAssetUnpack(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->assetUnpack(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFolderIndex(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->folderIndex(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFolderStore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->folderStore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFolderDestroy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->folderDestroy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFolderShow(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->folderShow(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFolderUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->folderUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSyncRuleIndex(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->syncRuleIndex(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSyncRuleStore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->syncRuleStore(
            "",
            "/uploads"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSyncRuleDestroy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->syncRuleDestroy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSyncRuleShow(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->syncRuleShow(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSyncRuleUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->syncRuleUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSyncRuleRun(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->syncRuleRun(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSyncRuleRunProtocol(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->syncRuleRunProtocol(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSyncRuleHistory(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->syncRuleHistory(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodTenantSettingsShow(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->tenantSettingsShow(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodTenantSettingsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->tenantSettingsUpdate(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodTenantStats(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->tenantStats(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodTenantUsage(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->tenantUsage(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodUploadStore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->uploadStore(
            "",
            1
        );

        $this->assertSame($data, $response);
    }

    public function testMethodUploadDestroy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->uploadDestroy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodUploadShow(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->uploadShow(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodUploadComplete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->uploadComplete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodUploadPart(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->storage->uploadPart(
            "",
            1
        );

        $this->assertSame($data, $response);
    }

}
