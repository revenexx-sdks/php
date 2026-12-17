<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class NewsFeedTest extends TestCase
{
    private $client;
    private $newsFeed;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->newsFeed = new NewsFeed($this->client);
    }

    public function testMethodNewsFeedList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsFeed->newsFeedList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsFeedReadAll(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsFeed->newsFeedReadAll(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsFeedGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsFeed->newsFeedGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsFeedAcknowledge(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsFeed->newsFeedAcknowledge(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsFeedArchive(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsFeed->newsFeedArchive(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsFeedRead(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsFeed->newsFeedRead(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsFeedUnarchive(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsFeed->newsFeedUnarchive(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsFeedUnread(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsFeed->newsFeedUnread(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodNewsFeedUnreadCount(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->newsFeed->newsFeedUnreadCount(
        );

        $this->assertSame($data, $response);
    }

}
