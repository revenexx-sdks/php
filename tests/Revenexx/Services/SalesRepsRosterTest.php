<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class SalesRepsRosterTest extends TestCase
{
    private $client;
    private $salesRepsRoster;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->salesRepsRoster = new SalesRepsRoster($this->client);
    }

    public function testMethodSalesRepsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->salesRepsRoster->salesRepsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->salesRepsRoster->salesRepsCreate(
            "VK-04711",
            "Sabine Vogt"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRecount(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->salesRepsRoster->salesRepsRecount(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->salesRepsRoster->salesRepsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->salesRepsRoster->salesRepsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->salesRepsRoster->salesRepsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsPhotoDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->salesRepsRoster->salesRepsPhotoDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsPhotoSet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->salesRepsRoster->salesRepsPhotoSet(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

}
