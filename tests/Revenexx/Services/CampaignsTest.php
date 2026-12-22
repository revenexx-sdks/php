<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\CampaignWriteAttributionModel;
use Revenexx\Enums\CampaignWriteGoalMetric;
use Revenexx\Enums\CampaignWriteStatus;
use Revenexx\Enums\CampaignPatchAttributionModel;
use Revenexx\Enums\CampaignPatchGoalMetric;
use Revenexx\Enums\CampaignPatchStatus;
use Revenexx\Enums\CampaignAttachRequestAssetApp;
use Revenexx\Enums\CampaignDetachRequestAssetApp;
use Revenexx\Enums\CampaignsModel;
use Revenexx\Enums\Lang;

final class CampaignsTest extends TestCase
{
    private $client;
    private $campaigns;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->campaigns = new Campaigns($this->client);
    }

    public function testMethodCampaignsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsPurge(): void
    {

        $data = array(
            "blocked" => array(),
            "purged" => array(),
            "skipped" => true);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsPurge(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsDelete(): void
    {

        $data = array(
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsAttach(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsAttach(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCollect(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsCollect(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsDetach(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsDetach(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsLinks(): void
    {

        $data = array(
            "campaign_id" => "",
            "url" => "",
            "utm" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsLinks(
            "",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsPerformance(): void
    {

        $data = array(
            "assets" => array(),
            "budget" => array(),
            "campaign_id" => "",
            "figures" => array(),
            "model" => "first_touch");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsPerformance(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsResults(): void
    {

        $data = array(
            "campaign_id" => "",
            "channels" => array(),
            "started" => true,
            "view" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsResults(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsWorkspace(): void
    {

        $data = array(
            "audience" => array(),
            "campaign_id" => "",
            "channels" => array(),
            "open_points" => array(),
            "steps" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsWorkspace(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsSummary(): void
    {

        $data = array(
            "attention" => array(),
            "kpis" => array(),
            "upcoming" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->campaigns->campaignsSummary(
        );

        $this->assertSame($data, $response);
    }

}
