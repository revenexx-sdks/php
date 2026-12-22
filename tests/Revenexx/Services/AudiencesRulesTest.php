<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\AudienceRuleWriteChannel;
use Revenexx\Enums\AudienceRuleWriteKind;
use Revenexx\Enums\AudienceRuleWriteMatchMode;
use Revenexx\Enums\AudienceRulePatchChannel;
use Revenexx\Enums\AudienceRulePatchKind;
use Revenexx\Enums\AudienceRulePatchMatchMode;

final class AudiencesRulesTest extends TestCase
{
    private $client;
    private $audiencesRules;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->audiencesRules = new AudiencesRules($this->client);
    }

    public function testMethodAudiencesRulesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiencesRules->audiencesRulesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesRulesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiencesRules->audiencesRulesCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesRulesDelete(): void
    {

        $data = array(
            "deleted" => true,
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiencesRules->audiencesRulesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesRulesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiencesRules->audiencesRulesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesRulesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiencesRules->audiencesRulesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
