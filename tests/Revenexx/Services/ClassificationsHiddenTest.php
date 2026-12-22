<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ClassificationsHiddenListKind;
use Revenexx\Enums\ClassificationsHiddenCreateKind;

final class ClassificationsHiddenTest extends TestCase
{
    private $client;
    private $classificationsHidden;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsHidden = new ClassificationsHidden($this->client);
    }

    public function testMethodClassificationsHiddenList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsHidden->classificationsHiddenList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsHiddenCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsHidden->classificationsHiddenCreate(
            "EV000081",
            ClassificationsHiddenCreateKind::CLASS_(),
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsHiddenDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsHidden->classificationsHiddenDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsHiddenGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsHidden->classificationsHiddenGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
