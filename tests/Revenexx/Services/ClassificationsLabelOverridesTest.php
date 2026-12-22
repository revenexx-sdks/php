<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ClassificationsLabelOverridesListKind;
use Revenexx\Enums\ClassificationsLabelOverridesCreateKind;

final class ClassificationsLabelOverridesTest extends TestCase
{
    private $client;
    private $classificationsLabelOverrides;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsLabelOverrides = new ClassificationsLabelOverrides($this->client);
    }

    public function testMethodClassificationsLabelOverridesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsLabelOverrides->classificationsLabelOverridesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsLabelOverridesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsLabelOverrides->classificationsLabelOverridesCreate(
            "EC000062",
            ClassificationsLabelOverridesCreateKind::CLASS_(),
            array(),
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsLabelOverridesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsLabelOverrides->classificationsLabelOverridesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsLabelOverridesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsLabelOverrides->classificationsLabelOverridesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsLabelOverridesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsLabelOverrides->classificationsLabelOverridesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
