<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpStatus;
use Revenexx\Enums\HelpAudience;
use Revenexx\Enums\HelpArticleWriteAudience;
use Revenexx\Enums\HelpArticleWriteSurface;
use Revenexx\Enums\HelpArticleChangeAudience;
use Revenexx\Enums\HelpArticleChangeSurface;

final class HelpArticlesTest extends TestCase
{
    private $client;
    private $helpArticles;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->helpArticles = new HelpArticles($this->client);
    }

    public function testMethodHelpArticlesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpArticles->helpArticlesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpArticlesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpArticles->helpArticlesCreate(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpArticlesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpArticles->helpArticlesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpArticlesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpArticles->helpArticlesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpArticlesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpArticles->helpArticlesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpArticlesArchive(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpArticles->helpArticlesArchive(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodHelpArticlesPublish(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->helpArticles->helpArticlesPublish(
            ""
        );

        $this->assertSame($data, $response);
    }

}
