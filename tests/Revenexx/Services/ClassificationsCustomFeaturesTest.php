<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ClassificationsCustomFeaturesListDataType;
use Revenexx\Enums\ClassificationsCustomFeaturesListOrigin;
use Revenexx\Enums\ClassificationsCustomFeaturesCreateDataType;
use Revenexx\Enums\ClassificationsCustomFeaturesUpdateDataType;

final class ClassificationsCustomFeaturesTest extends TestCase
{
    private $client;
    private $classificationsCustomFeatures;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsCustomFeatures = new ClassificationsCustomFeatures($this->client);
    }

    public function testMethodClassificationsCustomFeaturesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomFeatures->classificationsCustomFeaturesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsCustomFeaturesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomFeatures->classificationsCustomFeaturesCreate(
            "EC000062",
            "X-FINISH",
            "ETIM"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsCustomFeaturesBatch(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomFeatures->classificationsCustomFeaturesBatch(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsCustomFeaturesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomFeatures->classificationsCustomFeaturesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsCustomFeaturesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomFeatures->classificationsCustomFeaturesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsCustomFeaturesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsCustomFeatures->classificationsCustomFeaturesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
