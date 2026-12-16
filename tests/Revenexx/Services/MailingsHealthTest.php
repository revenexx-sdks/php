<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Lang;

final class MailingsHealthTest extends TestCase
{
    private $client;
    private $mailingsHealth;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->mailingsHealth = new MailingsHealth($this->client);
    }

    public function testMethodMailingsHealthRead(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsHealth->mailingsHealthRead(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsHealthSummary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsHealth->mailingsHealthSummary(
        );

        $this->assertSame($data, $response);
    }

}
