<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class AdsVocabulariesTest extends TestCase
{
    private $client;
    private $adsVocabularies;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->adsVocabularies = new AdsVocabularies($this->client);
    }

    public function testMethodAdsVocabulariesList(): void
    {

        $data = array(
            "app" => "ads",
            "vocabularies" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsVocabularies->adsVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsVocabulariesGet(): void
    {

        $data = array(
            "app" => "ads",
            "name" => "",
            "values" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsVocabularies->adsVocabulariesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
