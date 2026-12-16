<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ReviewsProductsGetSort;

final class ReviewsProductsTest extends TestCase
{
    private $client;
    private $reviewsProducts;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->reviewsProducts = new ReviewsProducts($this->client);
    }

    public function testMethodReviewsProductsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->reviewsProducts->reviewsProductsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
