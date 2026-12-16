<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\MarketplaceListInstalledKind;

final class MarketplaceTest extends TestCase
{
    private $client;
    private $marketplace;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->marketplace = new Marketplace($this->client);
    }

    public function testMethodMarketplaceListInstalled(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->marketplace->marketplaceListInstalled(
        );

        $this->assertSame($data, $response);
    }

}
