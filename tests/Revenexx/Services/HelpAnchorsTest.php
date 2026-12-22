<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpAnchorsListState;
use Revenexx\Enums\HelpAnchorWriteSurface;
use Revenexx\Enums\AnchorReportSurface;
use Revenexx\Enums\HelpAnchorChangeSurface;

final class HelpAnchorsTest extends TestCase
{
    private $client;
    private $helpAnchors;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->helpAnchors = new HelpAnchors($this->client);
    }

    public function testMethodHelpAnchorsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpAnchors->helpAnchorsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpAnchorsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpAnchors->helpAnchorsCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpAnchorsExpected(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpAnchors->helpAnchorsExpected(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpAnchorsReport(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpAnchors->helpAnchorsReport(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpAnchorsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpAnchors->helpAnchorsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpAnchorsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpAnchors->helpAnchorsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpAnchorsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpAnchors->helpAnchorsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

}
