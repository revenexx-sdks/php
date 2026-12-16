<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class ReviewsPrivacyTest extends TestCase
{
    private $client;
    private $reviewsPrivacy;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->reviewsPrivacy = new ReviewsPrivacy($this->client);
    }

    public function testMethodReviewsPrivacyAnonymise(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviewsPrivacy->reviewsPrivacyAnonymise(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

}
