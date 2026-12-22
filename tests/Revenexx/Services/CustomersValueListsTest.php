<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\AddressTypeRowCreateRequestTone;
use Revenexx\Enums\AddressTypeRowUpdateRequestTone;
use Revenexx\Enums\ContactEventKindCreateRequestTone;
use Revenexx\Enums\ContactEventKindUpdateRequestTone;
use Revenexx\Enums\ContactLifecycleStageCreateRequestTone;
use Revenexx\Enums\ContactLifecycleStageUpdateRequestTone;
use Revenexx\Enums\ContactPointKindCreateRequestTone;
use Revenexx\Enums\ContactPointKindUpdateRequestTone;
use Revenexx\Enums\CustomerGroupCreateRequestTone;
use Revenexx\Enums\CustomerGroupUpdateRequestTone;
use Revenexx\Enums\LegalFormCreateRequestTone;
use Revenexx\Enums\LegalFormUpdateRequestTone;
use Revenexx\Enums\LifecycleStageCreateRequestTone;
use Revenexx\Enums\LifecycleStageUpdateRequestTone;
use Revenexx\Enums\PaymentTermCreateRequestTone;
use Revenexx\Enums\PaymentTermUpdateRequestTone;
use Revenexx\Enums\CustomersVocabulariesGetName;

final class CustomersValueListsTest extends TestCase
{
    private $client;
    private $customersValueLists;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->customersValueLists = new CustomersValueLists($this->client);
    }

    public function testMethodCustomersAddressTypesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersAddressTypesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersAddressTypesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersAddressTypesCreate(
            "",
            "Shipping address"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersAddressTypesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersAddressTypesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersAddressTypesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersAddressTypesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersAddressTypesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersAddressTypesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactEventKindsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactEventKindsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactEventKindsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactEventKindsCreate(
            "",
            "Phone call"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactEventKindsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactEventKindsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactEventKindsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactEventKindsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactEventKindsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactEventKindsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactLifecycleStagesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactLifecycleStagesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactLifecycleStagesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactLifecycleStagesCreate(
            "",
            "Lead"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactLifecycleStagesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactLifecycleStagesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactLifecycleStagesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactLifecycleStagesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactLifecycleStagesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactLifecycleStagesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactPointKindsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactPointKindsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactPointKindsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactPointKindsCreate(
            "",
            "Invoice"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactPointKindsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactPointKindsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactPointKindsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactPointKindsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersContactPointKindsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersContactPointKindsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersCustomerGroupsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersCustomerGroupsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersCustomerGroupsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersCustomerGroupsCreate(
            "",
            "Electrical installer"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersCustomerGroupsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersCustomerGroupsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersCustomerGroupsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersCustomerGroupsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersCustomerGroupsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersCustomerGroupsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersDefaults(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersDefaults(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLegalFormsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLegalFormsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLegalFormsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLegalFormsCreate(
            "",
            "GmbH"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLegalFormsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLegalFormsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLegalFormsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLegalFormsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLegalFormsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLegalFormsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLifecycleStagesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLifecycleStagesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLifecycleStagesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLifecycleStagesCreate(
            "",
            "Customer"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLifecycleStagesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLifecycleStagesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLifecycleStagesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLifecycleStagesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersLifecycleStagesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersLifecycleStagesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersPaymentTermsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersPaymentTermsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersPaymentTermsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersPaymentTermsCreate(
            "",
            "Net 30 days"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersPaymentTermsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersPaymentTermsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersPaymentTermsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersPaymentTermsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersPaymentTermsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersPaymentTermsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersVocabulariesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersVocabulariesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersValueLists->customersVocabulariesGet(
            CustomersVocabulariesGetName::ADDRESSTYPES()
        );

        $this->assertSame($data, $response);
    }

}
