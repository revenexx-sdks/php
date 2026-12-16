<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\PaymentMethodKind;
use Revenexx\Enums\PaymentFeeType;

final class PaymentsMethodsTest extends TestCase
{
    private $client;
    private $paymentsMethods;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->paymentsMethods = new PaymentsMethods($this->client);
    }

    public function testMethodPaymentsMethodsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->paymentsMethods->paymentsMethodsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPaymentsMethodsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->paymentsMethods->paymentsMethodsCreate(
            "invoice",
            "Invoice"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPaymentsMethodsCleanup(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->paymentsMethods->paymentsMethodsCleanup(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPaymentsMethodsDefaults(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->paymentsMethods->paymentsMethodsDefaults(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPaymentsMethodsEligible(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->paymentsMethods->paymentsMethodsEligible(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPaymentsMethodsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->paymentsMethods->paymentsMethodsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPaymentsMethodsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->paymentsMethods->paymentsMethodsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPaymentsMethodsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->paymentsMethods->paymentsMethodsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPaymentsTaxClassesUsage(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->paymentsMethods->paymentsTaxClassesUsage(
            "reduced"
        );

        $this->assertSame($data, $response);
    }

}
