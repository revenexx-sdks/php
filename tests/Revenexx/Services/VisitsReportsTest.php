<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\VisitsReportsListOrder;
use Revenexx\Enums\VisitsReportsListState;

final class VisitsReportsTest extends TestCase
{
    private $client;
    private $visitsReports;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsReports = new VisitsReports($this->client);
    }

    public function testMethodVisitsReportsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsReports->visitsReportsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsReportsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsReports->visitsReportsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsReportsSave(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsReports->visitsReportsSave(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsReportsAmend(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsReports->visitsReportsAmend(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsReportsSubmit(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsReports->visitsReportsSubmit(
            ""
        );

        $this->assertSame($data, $response);
    }

}
