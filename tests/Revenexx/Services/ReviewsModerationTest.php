<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Lang;

final class ReviewsModerationTest extends TestCase
{
    private $client;
    private $reviewsModeration;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->reviewsModeration = new ReviewsModeration($this->client);
    }

    public function testMethodReviewsModerationPublishPending(): void
    {

        $data = array(
            "ids" => array(),
            "published" => 1,
            "rating" => 1,
            "remaining" => true,
            "waiting" => 1);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviewsModeration->reviewsModerationPublishPending(
            1
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsModerationPublish(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviewsModeration->reviewsModerationPublish(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsModerationReject(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviewsModeration->reviewsModerationReject(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsModerationReply(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviewsModeration->reviewsModerationReply(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsModerationSummary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviewsModeration->reviewsModerationSummary(
        );

        $this->assertSame($data, $response);
    }

}
