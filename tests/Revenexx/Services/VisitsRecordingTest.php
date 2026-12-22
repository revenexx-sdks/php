<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\RecordingPolicyUpdateCheckIn;
use Revenexx\Enums\RecordingPolicyUpdateOnSwitchOff;

final class VisitsRecordingTest extends TestCase
{
    private $client;
    private $visitsRecording;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->visitsRecording = new VisitsRecording($this->client);
    }

    public function testMethodVisitsRecordingList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsRecording->visitsRecordingList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsRecordingGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsRecording->visitsRecordingGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodVisitsRecordingUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->visitsRecording->visitsRecordingUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
