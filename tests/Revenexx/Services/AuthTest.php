<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\AuthRegisterDevicePlatform;

final class AuthTest extends TestCase
{
    private $client;
    private $auth;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->auth = new Auth($this->client);
    }

    public function testMethodAuthRegisterDevice(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->auth->authRegisterDevice(
            AuthRegisterDevicePlatform::IOS(),
            "f1d2c3b4a5"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAuthRemoveDevice(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->auth->authRemoveDevice(
            "f1d2c3b4a5"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAuthLogout(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->auth->authLogout(
            "rvxr_q8Xh2v0Lk9wY3dZ7rT1mB5nC4pF6sJ8eA0uG2iK4oM6"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAuthGetSession(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->auth->authGetSession(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAuthGetTenant(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->auth->authGetTenant(
            "acme-prod"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAuthRefreshToken(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->auth->authRefreshToken(
            "rvxr_q8Xh2v0Lk9wY3dZ7rT1mB5nC4pF6sJ8eA0uG2iK4oM6"
        );

        $this->assertSame($data, $response);
    }

}
