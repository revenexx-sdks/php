<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class VisitsCalendarTest extends TestCase
{
    private $client;
    private $visitsCalendar;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsCalendar = new VisitsCalendar($this->client);
    }

    public function testMethodVisitsCalendarAccounts(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsCalendar->visitsCalendarAccounts(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsCalendarConnect(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsCalendar->visitsCalendarConnect(
            "",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsCalendarDisconnect(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsCalendar->visitsCalendarDisconnect(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsCalendarVerify(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsCalendar->visitsCalendarVerify(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsCalendarBusy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsCalendar->visitsCalendarBusy(
        );

        $this->assertSame($data, $response);
    }

}
