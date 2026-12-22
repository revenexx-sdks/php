<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\JourneyWriteTriggerKind;
use Revenexx\Enums\JourneyPatchTriggerKind;
use Revenexx\Enums\Lang;

final class JourneysTest extends TestCase
{
    private $client;
    private $journeys;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->journeys = new Journeys($this->client);
    }

    public function testMethodJourneysList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysPurge(): void
    {

        $data = array(
            "blocked" => array(),
            "purged" => array(),
            "skipped" => true);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysPurge(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysDelete(): void
    {

        $data = array(
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysArchive(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysArchive(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysEnrol(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysEnrol(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysGraph(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysGraph(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysSaveGraph(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysSaveGraph(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysPause(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysPause(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysPublish(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysPublish(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysReport(): void
    {

        $data = array(
            "exit_bars" => array(),
            "journey_id" => "",
            "step_bars" => array(),
            "steps" => array(),
            "totals" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysReport(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysResume(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysResume(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysRun(): void
    {

        $data = array(
            "done" => true,
            "processed" => 1);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysRun(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysStory(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysStory(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysTimeline(): void
    {

        $data = array(
            "days" => array(),
            "journey_id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysTimeline(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodJourneysSummary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->journeys->journeysSummary(
        );

        $this->assertSame($data, $response);
    }

}
