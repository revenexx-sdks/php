<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\VisitsActivitiesListOrder;
use Revenexx\Enums\VisitsActivitiesListKind;
use Revenexx\Enums\ActivityCreateKind;

final class VisitsActivitiesTest extends TestCase
{
    private $client;
    private $visitsActivities;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsActivities = new VisitsActivities($this->client);
    }

    public function testMethodVisitsActivitiesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsActivities->visitsActivitiesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsActivitiesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsActivities->visitsActivitiesCreate(
            ActivityCreateKind::NOTE(),
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsActivitiesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsActivities->visitsActivitiesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
