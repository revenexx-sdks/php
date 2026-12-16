<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class LoyaltyJobsTest extends TestCase
{
    private $client;
    private $loyaltyJobs;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->loyaltyJobs = new LoyaltyJobs($this->client);
    }

    public function testMethodLoyaltyJobsRecalculate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->loyaltyJobs->loyaltyJobsRecalculate(
            array()
        );

        $this->assertSame($data, $response);
    }

}
