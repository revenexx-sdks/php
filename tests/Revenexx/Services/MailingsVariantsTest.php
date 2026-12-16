<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class MailingsVariantsTest extends TestCase
{
    private $client;
    private $mailingsVariants;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->mailingsVariants = new MailingsVariants($this->client);
    }

    public function testMethodMailingsVariantsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsVariants->mailingsVariantsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsVariantsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsVariants->mailingsVariantsCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsVariantsDelete(): void
    {

        $data = array(
            "deleted" => true,
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsVariants->mailingsVariantsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsVariantsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsVariants->mailingsVariantsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsVariantsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsVariants->mailingsVariantsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsVariantsWin(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsVariants->mailingsVariantsWin(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

}
