<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\RoleUpdateRequestTone;

final class CustomersRolesTest extends TestCase
{
    private $client;
    private $customersRoles;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->customersRoles = new CustomersRoles($this->client);
    }

    public function testMethodCustomersPermissionsLedger(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersRoles->customersPermissionsLedger(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersRolesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersRoles->customersRolesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersRolesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersRoles->customersRolesCreate(
            "Einkauf Zentrale"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersRolesDefaults(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersRoles->customersRolesDefaults(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersRolesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersRoles->customersRolesUpdate(
            "einkauf-zentrale"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersRolesCopy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersRoles->customersRolesCopy(
            "buyer",
            "Einkäufer Werk 2"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersRolesPermissionsReplace(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersRoles->customersRolesPermissionsReplace(
            "buyer",
            array()
        );

        $this->assertSame($data, $response);
    }

}
