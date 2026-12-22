<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpMyGetActing;
use Revenexx\Enums\HelpProgressKind;
use Revenexx\Enums\HelpProgressState;
use Revenexx\Enums\HelpProgressSurface;

final class HelpMyTest extends TestCase
{
    private $client;
    private $helpMy;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->helpMy = new HelpMy($this->client);
    }

    public function testMethodHelpMyGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpMy->helpMyGet(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpMyArticle(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpMy->helpMyArticle(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpMyProgress(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpMy->helpMyProgress(
            HelpProgressKind::WELCOME(),
            "",
            HelpProgressState::STARTED()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpMyTour(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpMy->helpMyTour(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpMySearch(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpMy->helpMySearch(
        );

        $this->assertSame($data, $response);
    }

}
