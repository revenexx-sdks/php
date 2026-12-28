<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\AdAccountWritePlatform;
use Revenexx\Enums\AdAccountPatchPlatform;
use Revenexx\Enums\AccountStatusStatus;

final class AdsAccountsTest extends TestCase
{
    private $client;
    private $adsAccounts;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->adsAccounts = new AdsAccounts($this->client);
    }

    public function testMethodAdsAccountsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsCreate(
            "",
            "",
            AdAccountWritePlatform::META()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsPurge(): void
    {

        $data = array(
            "blocked" => array(),
            "purged" => array(),
            "skipped" => true);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsPurge(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsDelete(): void
    {

        $data = array(
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsConnect(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsConnect(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsImportSpend(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsImportSpend(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsAccountsStatus(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsAccounts->adsAccountsStatus(
            "",
            AccountStatusStatus::CONNECTED()
        );

        $this->assertSame($data, $response);
    }

}
