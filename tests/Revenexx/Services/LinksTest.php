<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\LinksHostSettingsCodeAlphabet;
use Revenexx\Enums\LinksHostSettingsUnknownPath;
use Revenexx\Enums\LinkInputKind;
use Revenexx\Enums\LinkInputMatch;
use Revenexx\Enums\LinkInputRedirectStatus;
use Revenexx\Enums\LinkInputStatus;

final class LinksTest extends TestCase
{
    private $client;
    private $links;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->links = new Links($this->client);
    }

    public function testMethodLinksHostIndex(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksHostIndex(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksHostUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksHostUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksLinkIndex(): void
    {

        $data = array(
            "data" => array(),
            "meta" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksLinkIndex(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksLinkStore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksLinkStore(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksLinkDestroy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksLinkDestroy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksLinkShow(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksLinkShow(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksLinkUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksLinkUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksLinkQr(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksLinkQr(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksLinkQrCheck(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksLinkQrCheck(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksLinkStats(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksLinkStats(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksMeShow(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksMeShow(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrColorIndex(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrColorIndex(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrColorStore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrColorStore(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrColorDestroy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrColorDestroy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrColorUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrColorUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrDesignIndex(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrDesignIndex(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrDesignStore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrDesignStore(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrDesignDestroy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrDesignDestroy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrDesignUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrDesignUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrDesignLogoDestroy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrDesignLogoDestroy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodLinksQrDesignLogoStore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->links->linksQrDesignLogoStore(
            ""
        );

        $this->assertSame($data, $response);
    }

}
