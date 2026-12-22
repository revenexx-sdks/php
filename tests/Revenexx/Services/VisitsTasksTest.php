<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\VisitsTasksListOrder;
use Revenexx\Enums\VisitsTasksListState;
use Revenexx\Enums\VisitsTasksListSource;
use Revenexx\Enums\TaskCreateLinkKind;
use Revenexx\Enums\TaskUpdateLinkKind;

final class VisitsTasksTest extends TestCase
{
    private $client;
    private $visitsTasks;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsTasks = new VisitsTasks($this->client);
    }

    public function testMethodVisitsTasksList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTasks->visitsTasksList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTasksCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTasks->visitsTasksCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTasksGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTasks->visitsTasksGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTasksUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTasks->visitsTasksUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTasksAssign(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTasks->visitsTasksAssign(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTasksDone(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTasks->visitsTasksDone(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsTasksReopen(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsTasks->visitsTasksReopen(
            ""
        );

        $this->assertSame($data, $response);
    }

}
