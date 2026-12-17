<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class ClassificationsCustomClassesTest extends TestCase
{
    private $client;
    private $classificationsCustomClasses;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsCustomClasses = new ClassificationsCustomClasses($this->client);
    }

    public function testMethodClassificationsCustomClassesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomClasses->classificationsCustomClassesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsCustomClassesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomClasses->classificationsCustomClassesCreate(
            "X-LAMP-01",
            array(),
            "EG000017",
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsCustomClassesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomClasses->classificationsCustomClassesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsCustomClassesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomClasses->classificationsCustomClassesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsCustomClassesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomClasses->classificationsCustomClassesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
