<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ConversionRuleWriteEvent;
use Revenexx\Enums\ConversionRuleWriteValueSource;
use Revenexx\Enums\ConversionRulePatchEvent;
use Revenexx\Enums\ConversionRulePatchValueSource;

final class AdsRulesTest extends TestCase
{
    private $client;
    private $adsRules;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->adsRules = new AdsRules($this->client);
    }

    public function testMethodAdsRulesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsRules->adsRulesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsRulesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsRules->adsRulesCreate(
            "",
            ConversionRuleWriteEvent::ORDERPLACED(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsRulesDelete(): void
    {

        $data = array(
            "id" => "",
            "status" => "deleted");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsRules->adsRulesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsRulesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsRules->adsRulesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAdsRulesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->adsRules->adsRulesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
