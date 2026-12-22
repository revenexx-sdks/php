<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\HelpStepWriteAdvance;
use Revenexx\Enums\HelpStepWritePlacement;
use Revenexx\Enums\HelpStepChangeAdvance;
use Revenexx\Enums\HelpStepChangePlacement;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpStatus;
use Revenexx\Enums\HelpAudience;
use Revenexx\Enums\HelpTourWriteAudience;
use Revenexx\Enums\HelpTourWriteSurface;
use Revenexx\Enums\HelpTourChangeAudience;
use Revenexx\Enums\HelpTourChangeSurface;

final class HelpToursTest extends TestCase
{
    private $client;
    private $helpTours;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->helpTours = new HelpTours($this->client);
    }

    public function testMethodHelpToursStepsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursStepsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursStepsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursStepsCreate(
            "",
            array(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursStepsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursStepsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursStepsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursStepsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursStepsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursStepsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursCreate(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursArchive(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursArchive(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursFigures(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursFigures(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursPreview(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursPreview(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursPublish(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursPublish(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpToursReadiness(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpTours->helpToursReadiness(
            ""
        );

        $this->assertSame($data, $response);
    }

}
