<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\VisitsVisitsListOrder;
use Revenexx\Enums\VisitsVisitsListState;
use Revenexx\Enums\ReportState;
use Revenexx\Enums\VisitsVisitsCheckInKind;

final class VisitsVisitsTest extends TestCase
{
    private $client;
    private $visitsVisits;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsVisits = new VisitsVisits($this->client);
    }

    public function testMethodVisitsVisitsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsVisits->visitsVisitsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVisitsStart(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsVisits->visitsVisitsStart(
            array(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVisitsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsVisits->visitsVisitsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVisitsCancel(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsVisits->visitsVisitsCancel(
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

        $response = $this->visitsVisits->visitsCheckInsList(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVisitsCheckIn(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsVisits->visitsVisitsCheckIn(
            "",
            VisitsVisitsCheckInKind::ARRIVAL()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsVisitsComplete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsVisits->visitsVisitsComplete(
            ""
        );

        $this->assertSame($data, $response);
    }

}
