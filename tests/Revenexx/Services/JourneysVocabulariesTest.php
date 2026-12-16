<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class JourneysVocabulariesTest extends TestCase
{
    private $client;
    private $journeysVocabularies;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->journeysVocabularies = new JourneysVocabularies($this->client);
    }

    public function testMethodJourneysVocabulariesList(): void
    {

        $data = array(
            "app" => "journeys",
            "vocabularies" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysVocabularies->journeysVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysVocabulariesGet(): void
    {

        $data = array(
            "app" => "journeys",
            "name" => "",
            "values" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeysVocabularies->journeysVocabulariesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
