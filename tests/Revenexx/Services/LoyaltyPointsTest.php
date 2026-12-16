<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class LoyaltyPointsTest extends TestCase
{
    private $client;
    private $loyaltyPoints;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->loyaltyPoints = new LoyaltyPoints($this->client);
    }

    public function testMethodLoyaltyPointsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPoints->loyaltyPointsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyPointsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPoints->loyaltyPointsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLoyaltyPointsAward(): void
    {

        $data = array(
            "balance" => 1,
            "created" => true,
            "membership_id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyPoints->loyaltyPointsAward(
            1
        );

        $this->assertSame($data, $response);
    }

}
