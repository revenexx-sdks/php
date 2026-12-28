<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\CartStatus;
use Revenexx\Enums\CartMergeStrategy;
use Revenexx\Enums\CartOrderingChannel;
use Revenexx\Enums\CartsVocabulariesGetName;

final class CartsTest extends TestCase
{
    private $client;
    private $carts;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->carts = new Carts($this->client);
    }

    public function testMethodCartsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsCreate(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsClaim(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsClaim(
            "",
            "a1b2c3d4e5f6"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsForOrganization(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsForOrganization(
            "22222222-2222-2222-2222-222222222222"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsHeldCodes(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsHeldCodes(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsMaintenanceRun(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsMaintenanceRun(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsMerge(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsMerge(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsOnBehalf(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsOnBehalf(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsVocabulariesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsVocabulariesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsVocabulariesGet(
            CartsVocabulariesGetName::IOAPPLYMODES()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsAbandon(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsAbandon(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsActivate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsActivate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsCharges(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsCharges(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsMergeInto(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsMergeInto(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsOrder(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsOrder(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsReopen(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsReopen(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCartsReprice(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->carts->cartsReprice(
            ""
        );

        $this->assertSame($data, $response);
    }

}
