<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ListBulkJobsType;
use Revenexx\Enums\ListBulkJobsStatus;
use Revenexx\Enums\CreateExportFormat;
use Revenexx\Enums\CreateImportFormat;
use Revenexx\Enums\CreateImportMode;
use Revenexx\Enums\CreateImportTarget;
use Revenexx\Enums\CreateProfileDirection;
use Revenexx\Enums\CreateProfileFormat;
use Revenexx\Enums\CreateProfileApplyMode;
use Revenexx\Enums\UpdateProfileDirection;
use Revenexx\Enums\UpdateProfileFormat;
use Revenexx\Enums\UpdateProfileApplyMode;

final class IoTest extends TestCase
{
    private $client;
    private $io;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->io = new Io($this->client);
    }

    public function testMethodListBulkJobs(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->listBulkJobs(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodGetBulkJob(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->getBulkJob(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodListIoEntities(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->listIoEntities(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCreateExport(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->createExport(
            "",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodGetExportUrl(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->getExportUrl(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCreateImport(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->createImport(
            "",
            "",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDeleteImportSource(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->deleteImportSource(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodListProfiles(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->listProfiles(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCreateProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->createProfile(
            "",
            CreateProfileDirection::IMPORT(),
            "",
            CreateProfileFormat::CSV(),
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodDeleteProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->deleteProfile(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodShowProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->showProfile(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodUpdateProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->updateProfile(
            "",
            "",
            UpdateProfileDirection::IMPORT(),
            "",
            UpdateProfileFormat::CSV(),
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodRunProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->runProfile(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCreateUpload(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->io->createUpload(
        );

        $this->assertSame($data, $response);
    }

}
