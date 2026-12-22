<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\VisitsAppointmentsListOrder;
use Revenexx\Enums\VisitsAppointmentsListState;
use Revenexx\Enums\VisitsAppointmentsListKind;
use Revenexx\Enums\AppointmentCreateKind;
use Revenexx\Enums\AppointmentUpdateKind;
use Revenexx\Enums\AppointmentUpdateState;

final class VisitsAppointmentsTest extends TestCase
{
    private $client;
    private $visitsAppointments;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsAppointments = new VisitsAppointments($this->client);
    }

    public function testMethodVisitsAppointmentsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsAppointments->visitsAppointmentsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsAppointmentsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsAppointments->visitsAppointmentsCreate(
            "",
            "2026-01-01T12:00:00Z"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsAppointmentsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsAppointments->visitsAppointmentsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsAppointmentsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsAppointments->visitsAppointmentsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsAppointmentsCancel(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsAppointments->visitsAppointmentsCancel(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsPlannerRange(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsAppointments->visitsPlannerRange(
        );

        $this->assertSame($data, $response);
    }

}
