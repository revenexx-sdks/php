<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class ConnectTest extends TestCase
{
    private $client;
    private $connect;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->connect = new Connect($this->client);
    }

    public function testMethodConnectCreateToken(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->connect->connectCreateToken(
            "m365_calendar"
        );

        $this->assertSame($data, $response);
    }

}
