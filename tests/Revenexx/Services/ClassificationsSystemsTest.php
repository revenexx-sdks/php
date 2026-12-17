<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ClassificationsSystemsOptionsKind;

final class ClassificationsSystemsTest extends TestCase
{
    private $client;
    private $classificationsSystems;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsSystems = new ClassificationsSystems($this->client);
    }

    public function testMethodClassificationsSystemsClasses(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsSystems->classificationsSystemsClasses(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsSystemsClassesBatch(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsSystems->classificationsSystemsClassesBatch(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsSystemsClass(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsSystems->classificationsSystemsClass(
            "ETIM",
            "EC000062"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsSystemsValues(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsSystems->classificationsSystemsValues(
            "ETIM",
            "EC000062",
            "EF000007"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsSystemsOptions(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsSystems->classificationsSystemsOptions(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsSystemsResolve(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsSystems->classificationsSystemsResolve(
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

}
