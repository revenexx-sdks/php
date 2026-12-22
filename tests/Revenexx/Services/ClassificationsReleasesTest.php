<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ClassificationsReleasesSwitchesStatus;
use Revenexx\Enums\ClassificationsReleasesCompareKind;
use Revenexx\Enums\ClassificationsReleasesCompareChange;

final class ClassificationsReleasesTest extends TestCase
{
    private $client;
    private $classificationsReleases;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsReleases = new ClassificationsReleases($this->client);
    }

    public function testMethodClassificationsReleasesSwitches(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsReleases->classificationsReleasesSwitches(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsReleasesSwitchGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsReleases->classificationsReleasesSwitchGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsReleasesContinue(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsReleases->classificationsReleasesContinue(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsReleasesStop(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsReleases->classificationsReleasesStop(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsReleasesCompare(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsReleases->classificationsReleasesCompare(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsReleasesSwitch(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsReleases->classificationsReleasesSwitch(
            "ETIM",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

}
