<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\AudienceWriteKind;
use Revenexx\Enums\AudienceWriteRuleMatch;
use Revenexx\Enums\AudiencePatchKind;
use Revenexx\Enums\AudiencePatchRuleMatch;
use Revenexx\Enums\AudiencePreviewRequestRuleMatch;
use Revenexx\Enums\Lang;

final class AudiencesTest extends TestCase
{
    private $client;
    private $audiences;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->audiences = new Audiences($this->client);
    }

    public function testMethodAudiencesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesCreate(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesRecomputeAll(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesRecomputeAll(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesPurge(): void
    {

        $data = array(
            "blocked" => array(),
            "purged" => array(),
            "skipped" => true);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesPurge(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesDelete(): void
    {

        $data = array(
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesFreeze(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesFreeze(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesPreview(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesPreview(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesReach(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesReach(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesRecompute(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesRecompute(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesUsage(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesUsage(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesSummary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesSummary(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesVocabulariesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodAudiencesVocabulariesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->audiences->audiencesVocabulariesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
