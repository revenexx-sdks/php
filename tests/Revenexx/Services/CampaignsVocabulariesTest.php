<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class CampaignsVocabulariesTest extends TestCase
{
    private $client;
    private $campaignsVocabularies;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->campaignsVocabularies = new CampaignsVocabularies($this->client);
    }

    public function testMethodCampaignsVocabulariesList(): void
    {

        $data = array(
            "app" => "campaigns",
            "vocabularies" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaignsVocabularies->campaignsVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsVocabulariesGet(): void
    {

        $data = array(
            "app" => "campaigns",
            "name" => "",
            "values" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaignsVocabularies->campaignsVocabulariesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
