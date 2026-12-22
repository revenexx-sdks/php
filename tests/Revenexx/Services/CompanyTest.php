<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\CompanySlot;
use Revenexx\Enums\CompanyListRevisionsEntity;

final class CompanyTest extends TestCase
{
    private $client;
    private $company;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->company = new Company($this->client);
    }

    public function testMethodCompanyGetBrand(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyGetBrand(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyListBrandProfiles(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyListBrandProfiles(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyCreateBrandProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyCreateBrandProfile(
            "",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyDeleteBrandProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyDeleteBrandProfile(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyGetBrandProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyGetBrandProfile(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyUpdateBrandProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyUpdateBrandProfile(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyDeleteBrandAsset(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyDeleteBrandAsset(
            "",
            CompanySlot::LOGOLIGHT(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyPutBrandAsset(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyPutBrandAsset(
            "",
            CompanySlot::LOGOLIGHT(),
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanySetDefaultBrandProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companySetDefaultBrandProfile(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyRestoreBrandProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyRestoreBrandProfile(
            "",
            1,
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyListBrandProfileUsages(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyListBrandProfileUsages(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyListCertificates(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyListCertificates(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyCreateCertificate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyCreateCertificate(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyDeleteCertificate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyDeleteCertificate(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyGetCertificate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyGetCertificate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyUpdateCertificate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyUpdateCertificate(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyDeleteCertificateDocument(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyDeleteCertificateDocument(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyGetCertificateDocument(): void
    {

        $data = '';

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyGetCertificateDocument(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyPutCertificateDocument(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyPutCertificateDocument(
            "",
            InputFile::withData('', "image/png"),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyListEntities(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyListEntities(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyListLegalEntities(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyListLegalEntities(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyCreateLegalEntity(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyCreateLegalEntity(
            "",
            array(),
            array(),
            "",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyDeleteLegalEntity(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyDeleteLegalEntity(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyGetLegalEntity(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyGetLegalEntity(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyUpdateLegalEntity(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyUpdateLegalEntity(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanySetDefaultLegalEntity(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companySetDefaultLegalEntity(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyListLegalEntityUsages(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyListLegalEntityUsages(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyGetProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyGetProfile(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyUpdateProfile(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyUpdateProfile(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyGetPublic(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyGetPublic(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCompanyListRevisions(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->company->companyListRevisions(
        );

        $this->assertSame($data, $response);
    }

}
