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
        $this->marketplace = new Marketplace($this->client);
    }

    public function testMethodMarketplaceListInstalled(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->marketplace->marketplaceListInstalled(
        );

        $this->assertSame($data, $response);
    }

}
