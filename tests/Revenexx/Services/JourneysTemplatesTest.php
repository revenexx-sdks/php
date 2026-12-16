<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class JourneysTemplatesTest extends TestCase
{
    private $client;
    private $journeysTemplates;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->journeysTemplates = new JourneysTemplates($this->client);
    }

    public function testMethodJourneysTemplatesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysTemplates->journeysTemplatesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysTemplatesDefaults(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysTemplates->journeysTemplatesDefaults(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysTemplatesEnsure(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysTemplates->journeysTemplatesEnsure(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysTemplatesCopy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysTemplates->journeysTemplatesCopy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysTemplatesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysTemplates->journeysTemplatesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
