<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class SignalsTest extends TestCase
{
    private $client;
    private $signals;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->signals = new Signals($this->client);
    }

    public function testMethodSignalsCleanup(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsCleanup(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsHintsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsHintsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsHintsTake(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsHintsTake(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsMyBriefingGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsMyBriefingGet(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsMyHintsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsMyHintsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsMyHintsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsMyHintsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsMyHintsDismiss(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsMyHintsDismiss(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsMyHintsDone(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsMyHintsDone(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsMyHintsSnooze(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsMyHintsSnooze(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsMyMutesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsMyMutesGet(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsMyMutesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsMyMutesUpdate(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsRulesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsRulesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsRulesDefaults(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsRulesDefaults(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsRulesSettingsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsRulesSettingsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsRulesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsRulesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsRulesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsRulesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsRulesDryRun(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsRulesDryRun(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsRun(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsRun(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSignalsTeamCounts(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->signals->signalsTeamCounts(
        );

        $this->assertSame($data, $response);
    }

}
