<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class ReviewsVocabulariesTest extends TestCase
{
    private $client;
    private $reviewsVocabularies;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->reviewsVocabularies = new ReviewsVocabularies($this->client);
    }

    public function testMethodReviewsVocabulariesList(): void
    {

        $data = array(
            "app" => "reviews",
            "vocabularies" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviewsVocabularies->reviewsVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsVocabulariesGet(): void
    {

        $data = array(
            "app" => "reviews",
            "name" => "",
            "values" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviewsVocabularies->reviewsVocabulariesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
