<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class SalesRepsPortalTest extends TestCase
{
    private $client;
    private $salesRepsPortal;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->salesRepsPortal = new SalesRepsPortal($this->client);
    }

    public function testMethodSalesRepsActingEnd(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsPortal->salesRepsActingEnd(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsMyActingLeave(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsPortal->salesRepsMyActingLeave(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsMyCustomersList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsPortal->salesRepsMyCustomersList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsMyCustomersContactsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsPortal->salesRepsMyCustomersContactsList(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsMyCustomersContactsAct(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsPortal->salesRepsMyCustomersContactsAct(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsMyProfileUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsPortal->salesRepsMyProfileUpdate(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsMyRepsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsPortal->salesRepsMyRepsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsPrincipalResolve(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsPortal->salesRepsPrincipalResolve(
            "VK-04711"
        );

        $this->assertSame($data, $response);
    }

}
