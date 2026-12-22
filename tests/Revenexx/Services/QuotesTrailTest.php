<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\AttachRequestDirection;
use Revenexx\Enums\AttachRequestVisibility;
use Revenexx\Enums\NoteRequestVisibility;

final class QuotesTrailTest extends TestCase
{
    private $client;
    private $quotesTrail;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->quotesTrail = new QuotesTrail($this->client);
    }

    public function testMethodQuotesTrailAttach(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotesTrail->quotesTrailAttach(
            "",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesTrailNote(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotesTrail->quotesTrailNote(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

}
