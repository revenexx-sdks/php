<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\ProductsBadgesListTone;
use Revenexx\Enums\RuleMatch;
use Revenexx\Enums\BadgesRuleMatch;
use Revenexx\Enums\BadgesTone;
use Revenexx\Enums\BadgeRuleMatch;
use Revenexx\Enums\ProductsProductBadgesListSource;

final class ProductsBadgesTest extends TestCase
{
    private $client;
    private $productsBadges;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->productsBadges = new ProductsBadges($this->client);
    }

    public function testMethodProductsBadgeAssignmentsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgeAssignmentsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgeAssignmentsCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgeAssignmentsCreate(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgeAssignmentsDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgeAssignmentsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgeAssignmentsGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgeAssignmentsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgeAssignmentsUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgeAssignmentsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesCreate(
            "sale"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesRecompute(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesRecompute(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesResolve(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesResolve(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesAssign(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesAssign(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesRulesPreview(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesRulesPreview(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsBadgesUnassign(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsBadgesUnassign(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsProductBadgesList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsProductBadgesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodProductsProductBadgesGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->productsBadges->productsProductBadgesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

}
