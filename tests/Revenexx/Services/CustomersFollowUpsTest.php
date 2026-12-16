<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class CustomersFollowUpsTest extends TestCase
{
    private $client;
    private $customersFollowUps;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->customersFollowUps = new CustomersFollowUps($this->client);
    }

    public function testMethodCustomersContactEventsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersFollowUps->customersContactEventsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactEventsDone(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersFollowUps->customersContactEventsDone(
            ""
        );

        $this->assertSame($data, $response);
    }

}
