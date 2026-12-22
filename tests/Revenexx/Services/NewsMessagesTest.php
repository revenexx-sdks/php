<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\MessageWritePriority;
use Revenexx\Enums\MessageWritePurpose;

final class NewsMessagesTest extends TestCase
{
    private $client;
    private $newsMessages;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->newsMessages = new NewsMessages($this->client);
    }

    public function testMethodNewsMessagesSend(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsMessages->newsMessagesSend(
            array(),
            ""
        );

        $this->assertSame($data, $response);
    }

}
