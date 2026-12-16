<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class MailingsBlocksTest extends TestCase
{
    private $client;
    private $mailingsBlocks;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->mailingsBlocks = new MailingsBlocks($this->client);
    }

    public function testMethodMailingsBlocksRead(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsBlocks->mailingsBlocksRead(
        );

        $this->assertSame($data, $response);
    }

}
