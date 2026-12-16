<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class MailingsVocabulariesTest extends TestCase
{
    private $client;
    private $mailingsVocabularies;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->mailingsVocabularies = new MailingsVocabularies($this->client);
    }

    public function testMethodMailingsVocabulariesList(): void
    {

        $data = array(
            "app" => "mailings",
            "vocabularies" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsVocabularies->mailingsVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsVocabulariesGet(): void
    {

        $data = array(
            "app" => "mailings",
            "name" => "",
            "values" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailingsVocabularies->mailingsVocabulariesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
