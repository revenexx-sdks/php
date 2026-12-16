<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class MailingsRecipientsTest extends TestCase
{
    private $client;
    private $mailingsRecipients;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->mailingsRecipients = new MailingsRecipients($this->client);
    }

    public function testMethodMailingsRecipientsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsRecipients->mailingsRecipientsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsRecipientsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsRecipients->mailingsRecipientsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
