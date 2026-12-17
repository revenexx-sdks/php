<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class VisitsMyTest extends TestCase
{
    private $client;
    private $visitsMy;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsMy = new VisitsMy($this->client);
    }

    public function testMethodVisitsAgendaDay(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsMy->visitsAgendaDay(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsMyRecording(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsMy->visitsMyRecording(
        );

        $this->assertSame($data, $response);
    }

}
