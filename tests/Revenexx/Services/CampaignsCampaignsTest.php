<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\AttributionModel;
use Revenexx\Enums\GoalMetric;
use Revenexx\Enums\CampaignsCampaignsCreateStatus;
use Revenexx\Enums\AssetApp;
use Revenexx\Enums\CampaignsCampaignsPerformanceModel;
use Revenexx\Enums\Lang;

final class CampaignsCampaignsTest extends TestCase
{
    private $client;
    private $campaignsCampaigns;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->campaignsCampaigns = new CampaignsCampaigns($this->client);
    }

    public function testMethodCampaignsCampaignsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsPurge(): void
    {

        $data = array(
            "blocked" => array(),
            "purged" => array(),
            "skipped" => true);

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsPurge(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsDelete(): void
    {

        $data = array(
            "id" => "");

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsAttach(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsAttach(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsCollect(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsCollect(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsDetach(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsDetach(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsLinks(): void
    {

        $data = array(
            "campaign_id" => "",
            "url" => "",
            "utm" => array());

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsLinks(
            "",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsPerformance(): void
    {

        $data = array(
            "assets" => array(),
            "budget" => array(),
            "campaign_id" => "",
            "figures" => array(),
            "model" => "first_touch");

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsPerformance(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsRestore(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsResults(): void
    {

        $data = array(
            "campaign_id" => "",
            "channels" => array(),
            "started" => true,
            "view" => array());

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsResults(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsWorkspace(): void
    {

        $data = array(
            "audience" => array(),
            "campaign_id" => "",
            "channels" => array(),
            "open_points" => array(),
            "steps" => array());

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsWorkspace(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCampaignsCampaignsSummary(): void
    {

        $data = array(
            "attention" => array(),
            "kpis" => array(),
            "upcoming" => array());

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->campaignsCampaigns->campaignsCampaignsSummary(
        );

        $this->assertSame($data, $response);
    }

}
