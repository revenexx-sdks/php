<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\LoyaltyProgramWriteKind;
use Revenexx\Enums\LoyaltyProgramWriteHolder;
use Revenexx\Enums\LoyaltyProgramWritePeriod;
use Revenexx\Enums\LoyaltyProgramPatchHolder;
use Revenexx\Enums\LoyaltyProgramPatchKind;
use Revenexx\Enums\LoyaltyProgramPatchPeriod;
use Revenexx\Enums\LoyaltyProgramsNearNextTierOrder;
use Revenexx\Enums\Lang;

final class LoyaltyProgramsTest extends TestCase
{
    private $client;
    private $loyaltyPrograms;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->loyaltyPrograms = new LoyaltyPrograms($this->client);
    }

    public function testMethodLoyaltyProgramsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsCreate(
            LoyaltyProgramWriteKind::POINTS(),
            null
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsPurge(): void
    {

        $data = array(
            "blocked" => array(),
            "purged" => array(),
            "skipped" => true);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsPurge(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsDelete(): void
    {

        $data = array(
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsChecklist(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsChecklist(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsFigures(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsFigures(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsNearNextTier(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsNearNextTier(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsOpenPeriod(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsOpenPeriod(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsPreview(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsPreview(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsStart(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsStart(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyProgramsSummary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPrograms->loyaltyProgramsSummary(
        );

        $this->assertSame($data, $response);
    }

}
