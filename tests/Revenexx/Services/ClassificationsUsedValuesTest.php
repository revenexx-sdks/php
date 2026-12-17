<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ClassificationsSystemsOptionsKind;
use Revenexx\Enums\ClassificationsUsedValuesListOrigin;

final class ClassificationsUsedValuesTest extends TestCase
{
    private $client;
    private $classificationsUsedValues;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->classificationsUsedValues = new ClassificationsUsedValues($this->client);
    }

    public function testMethodClassificationsUsedValuesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsUsedValues->classificationsUsedValuesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsUsedValuesVerify(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsUsedValues->classificationsUsedValuesVerify(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsUsedValuesRemove(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsUsedValues->classificationsUsedValuesRemove(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodClassificationsUsedValuesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->classificationsUsedValues->classificationsUsedValuesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
