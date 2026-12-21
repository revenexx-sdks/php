<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\ReviewsCreateSource;
use Revenexx\Enums\ReviewsCreateState;

final class ReviewsTest extends TestCase
{
    private $client;
    private $reviews;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->reviews = new Reviews($this->client);
    }

    public function testMethodReviewsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviews->reviewsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviews->reviewsCreate(
            "",
            null
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsBackfillProducts(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviews->reviewsBackfillProducts(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviews->reviewsEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsPurge(): void
    {

        $data = array(
            "blocked" => array(),
            "purged" => array(),
            "skipped" => true);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviews->reviewsPurge(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsDelete(): void
    {

        $data = array(
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviews->reviewsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviews->reviewsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodReviewsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviews->reviewsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

}
