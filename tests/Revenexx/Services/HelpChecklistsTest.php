<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\HelpItemWriteDoneWhen;
use Revenexx\Enums\HelpItemChangeDoneWhen;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpStatus;
use Revenexx\Enums\HelpChecklistWriteSurface;
use Revenexx\Enums\HelpChecklistChangeSurface;

final class HelpChecklistsTest extends TestCase
{
    private $client;
    private $helpChecklists;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->helpChecklists = new HelpChecklists($this->client);
    }

    public function testMethodHelpChecklistsItemsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsItemsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsItemsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsItemsCreate(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsItemsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsItemsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsItemsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsItemsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsItemsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsItemsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsCreate(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsArchive(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsArchive(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpChecklistsPublish(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpChecklists->helpChecklistsPublish(
            ""
        );

        $this->assertSame($data, $response);
    }

}
