<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class QuotesReleasesTest extends TestCase
{
    private $client;
    private $quotesReleases;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->quotesReleases = new QuotesReleases($this->client);
    }

    public function testMethodQuotesReleasesRequest(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotesReleases->quotesReleasesRequest(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesReleasesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotesReleases->quotesReleasesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesReleasesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotesReleases->quotesReleasesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesReleasesDecline(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotesReleases->quotesReleasesDecline(
            "",
            "Above 15 % only with a frame agreement."
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesReleasesRelease(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotesReleases->quotesReleasesRelease(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

}
