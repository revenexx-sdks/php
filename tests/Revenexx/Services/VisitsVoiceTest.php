<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class VisitsVoiceTest extends TestCase
{
    private $client;
    private $visitsVoice;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsVoice = new VisitsVoice($this->client);
    }

    public function testMethodVisitsVoiceTranscribe(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsVoice->visitsVoiceTranscribe(
            "",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

}
