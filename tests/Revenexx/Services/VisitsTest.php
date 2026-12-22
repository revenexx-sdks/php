<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\VisitsListOrder;
use Revenexx\Enums\VisitsListState;
use Revenexx\Enums\VisitsListReportState;
use Revenexx\Enums\VisitsCheckInKind;

final class VisitsTest extends TestCase
{
    private $client;
    private $visits;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visits = new Visits($this->client);
    }

    public function testMethodVisitsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visits->visitsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsStart(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visits->visitsStart(
            array(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visits->visitsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsCancel(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visits->visitsCancel(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsCheckInsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visits->visitsCheckInsList(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsCheckIn(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visits->visitsCheckIn(
            "",
            VisitsCheckInKind::ARRIVAL()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsComplete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visits->visitsComplete(
            ""
        );

        $this->assertSame($data, $response);
    }

}
