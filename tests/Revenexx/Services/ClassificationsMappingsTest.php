<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ClassificationsMappingsListKind;
use Revenexx\Enums\ClassificationsMappingsListRelation;
use Revenexx\Enums\ClassificationsMappingsCreateKind;
use Revenexx\Enums\ClassificationsMappingsCreateRelation;
use Revenexx\Enums\ClassificationsMappingsUpdateRelation;

final class ClassificationsMappingsTest extends TestCase
{
    private $client;
    private $classificationsMappings;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsMappings = new ClassificationsMappings($this->client);
    }

    public function testMethodClassificationsMappingsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsMappings->classificationsMappingsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsMappingsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsMappings->classificationsMappingsCreate(
            "EC000062",
            "ETIM",
            "39111800",
            "UNSPSC"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsMappingsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsMappings->classificationsMappingsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsMappingsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsMappings->classificationsMappingsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsMappingsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsMappings->classificationsMappingsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
