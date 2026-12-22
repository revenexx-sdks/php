<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\AvatarsGetBrowserCode;
use Revenexx\Enums\AvatarsGetCreditCardCode;
use Revenexx\Enums\AvatarsGetFlagCode;
use Revenexx\Enums\AvatarsGetScreenshotTheme;
use Revenexx\Enums\AvatarsGetScreenshotTimezone;
use Revenexx\Enums\AvatarsGetScreenshotPermissions;
use Revenexx\Enums\AvatarsGetScreenshotOutput;

final class AvatarsTest extends TestCase
{
    private $client;
    private $avatars;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->avatars = new Avatars($this->client);
    }

    public function testMethodAvatarsGetBrowser(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->avatars->avatarsGetBrowser(
            AvatarsGetBrowserCode::AA()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAvatarsGetCreditCard(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->avatars->avatarsGetCreditCard(
            AvatarsGetCreditCardCode::AMEX()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAvatarsGetFlag(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->avatars->avatarsGetFlag(
            AvatarsGetFlagCode::AF()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAvatarsGetImage(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->avatars->avatarsGetImage(
            "https://www.revenexx.com/img/hero-revenexx-poster.webp"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAvatarsGetInitials(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->avatars->avatarsGetInitials(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAvatarsGetQR(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->avatars->avatarsGetQR(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAvatarsGetScreenshot(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->avatars->avatarsGetScreenshot(
            "https://example.com"
        );

        $this->assertSame($data, $response);
    }

}
