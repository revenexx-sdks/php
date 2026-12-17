<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class NewsPreferencesTest extends TestCase
{
    private $client;
    private $newsPreferences;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->newsPreferences = new NewsPreferences($this->client);
    }

    public function testMethodNewsPreferencesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsPreferences->newsPreferencesGet(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsPreferencesSet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsPreferences->newsPreferencesSet(
        );

        $this->assertSame($data, $response);
    }

}
