<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\MailingWriteAbWinnerRule;
use Revenexx\Enums\MailingWriteStarter;
use Revenexx\Enums\MailingWriteTimezoneMode;
use Revenexx\Enums\MailingPatchAbWinnerRule;
use Revenexx\Enums\MailingPatchStarter;
use Revenexx\Enums\MailingPatchTimezoneMode;
use Revenexx\Enums\MailingPreviewRequestDevice;
use Revenexx\Enums\MailingScheduleRequestTimezoneMode;

final class MailingsTest extends TestCase
{
    private $client;
    private $mailings;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->mailings = new Mailings($this->client);
    }

    public function testMethodMailingsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsPurge(): void
    {

        $data = array(
            "blocked" => array(),
            "purged" => array(),
            "skipped" => true);

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsPurge(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsDelete(): void
    {

        $data = array(
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsAbSplit(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsAbSplit(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsAbTest(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsAbTest(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsArchive(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsArchive(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsCancel(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsCancel(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsChecklist(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsChecklist(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsDuplicate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsDuplicate(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsInbox(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsInbox(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsPreview(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsPreview(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsReach(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsReach(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsSchedule(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsSchedule(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsTest(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsTest(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodMailingsUnarchive(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->mailings->mailingsUnarchive(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

}
