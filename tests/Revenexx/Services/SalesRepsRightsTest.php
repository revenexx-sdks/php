<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\SalesUserMembershipScope;
use Revenexx\Enums\SalesRepsRolesListScope;

final class SalesRepsRightsTest extends TestCase
{
    private $client;
    private $salesRepsRights;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->salesRepsRights = new SalesRepsRights($this->client);
    }

    public function testMethodSalesRepsPrincipalHolders(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsPrincipalHolders(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsPrincipalMembership(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsPrincipalMembership(
            "customers",
            "VK-04711",
            SalesUserMembershipScope::OWN()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRolesList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsRolesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRolesCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsRolesCreate(
            "Field sales"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRolesDefaults(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsRolesDefaults(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRolesDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsRolesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRolesGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsRolesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRolesUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsRolesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRolesCopy(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsRolesCopy(
            "",
            "Field sales"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRolesPermissions(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsRolesPermissions(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsTeamsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsTeamsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsTeamsCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsTeamsCreate(
            "NORD",
            "Sales North"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsTeamsDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsTeamsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsTeamsGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsTeamsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsTeamsUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsRights->salesRepsTeamsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
