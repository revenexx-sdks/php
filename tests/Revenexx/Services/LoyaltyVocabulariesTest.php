<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class LoyaltyVocabulariesTest extends TestCase
{
    private $client;
    private $loyaltyVocabularies;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->loyaltyVocabularies = new LoyaltyVocabularies($this->client);
    }

    public function testMethodLoyaltyVocabulariesList(): void
    {

        $data = array(
            "app" => "loyalty",
            "vocabularies" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyVocabularies->loyaltyVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyVocabulariesGet(): void
    {

        $data = array(
            "app" => "loyalty",
            "name" => "",
            "values" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyVocabularies->loyaltyVocabulariesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
