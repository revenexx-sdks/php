<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class PagesDeliveryTest extends TestCase
{
    private $client;
    private $pagesDelivery;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->pagesDelivery = new PagesDelivery($this->client);
    }

    public function testMethodPagesDeliveryMenus(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pagesDelivery->pagesDeliveryMenus(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesDeliveryPage(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pagesDelivery->pagesDeliveryPage(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesDeliveryPages(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pagesDelivery->pagesDeliveryPages(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesDeliveryPopups(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pagesDelivery->pagesDeliveryPopups(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesDeliveryPreview(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pagesDelivery->pagesDeliveryPreview(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesDeliverySiteSettings(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pagesDelivery->pagesDeliverySiteSettings(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesDeliveryTemplate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pagesDelivery->pagesDeliveryTemplate(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesDeliveryVersion(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pagesDelivery->pagesDeliveryVersion(
        );

        $this->assertSame($data, $response);
    }

}
