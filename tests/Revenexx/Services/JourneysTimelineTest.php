<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class JourneysTimelineTest extends TestCase
{
    private $client;
    private $journeysTimeline;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->journeysTimeline = new JourneysTimeline($this->client);
    }

    public function testMethodJourneysTimelineList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysTimeline->journeysTimelineList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysTimelineGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysTimeline->journeysTimelineGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
