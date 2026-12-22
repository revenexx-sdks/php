<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\NewsAnnouncementsListState;
use Revenexx\Enums\NewsAnnouncementsListKind;
use Revenexx\Enums\NewsAnnouncementsListPurpose;
use Revenexx\Enums\AnnouncementWritePriority;
use Revenexx\Enums\AnnouncementWritePurpose;
use Revenexx\Enums\AnnouncementChangePriority;
use Revenexx\Enums\AnnouncementChangePurpose;

final class NewsAnnouncementsTest extends TestCase
{
    private $client;
    private $newsAnnouncements;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->newsAnnouncements = new NewsAnnouncements($this->client);
    }

    public function testMethodNewsAnnouncementsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsAnnouncements->newsAnnouncementsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsAnnouncementsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsAnnouncements->newsAnnouncementsCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsAnnouncementsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsAnnouncements->newsAnnouncementsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsAnnouncementsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsAnnouncements->newsAnnouncementsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsAnnouncementsLog(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsAnnouncements->newsAnnouncementsLog(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsAnnouncementsPublish(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsAnnouncements->newsAnnouncementsPublish(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsAnnouncementsReceipts(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsAnnouncements->newsAnnouncementsReceipts(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsAnnouncementsRelease(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsAnnouncements->newsAnnouncementsRelease(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsAnnouncementsWithdraw(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsAnnouncements->newsAnnouncementsWithdraw(
            ""
        );

        $this->assertSame($data, $response);
    }

}
