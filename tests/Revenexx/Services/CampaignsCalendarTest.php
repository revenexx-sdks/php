<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\CampaignsCalendarReadScope;

final class CampaignsCalendarTest extends TestCase
{
    private $client;
    private $campaignsCalendar;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->campaignsCalendar = new CampaignsCalendar($this->client);
    }

    public function testMethodCampaignsCalendarRead(): void
    {

        $data = array(
            "from" => "2026-01-01T12:00:00Z",
            "items" => array(),
            "sources" => array(),
            "to" => "2026-01-01T12:00:00Z");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaignsCalendar->campaignsCalendarRead(
        );

        $this->assertSame($data, $response);
    }

}
