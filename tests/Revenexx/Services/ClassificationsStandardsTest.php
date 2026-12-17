<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class ClassificationsStandardsTest extends TestCase
{
    private $client;
    private $classificationsStandards;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsStandards = new ClassificationsStandards($this->client);
    }

    public function testMethodClassificationsStandardsMakeFilterable(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsMakeFilterable(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsOverview(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsOverview(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsCreate(
            "ACME_GROUPS",
            true,
            "ACME product groups"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsRequests(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsRequests(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsWithdraw(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsWithdraw(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsDelete(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsGet(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsUpdate(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsReleases(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsReleases(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsReleaseRemove(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsReleaseRemove(
            "ETIM",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsReleaseLanguages(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsReleaseLanguages(
            "ETIM",
            "10.0"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsRequest(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsRequest(
            "ETIM",
            "ETIM membership 4711, valid through 2027"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsStop(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsStop(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsStandardsUse(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsStandards->classificationsStandardsUse(
            "ETIM",
            array(),
            "10.0"
        );

        $this->assertSame($data, $response);
    }

}
