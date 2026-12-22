<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\PromotionBundleWriteAllocation;
use Revenexx\Enums\PromotionBundlePatchAllocation;
use Revenexx\Enums\PromotionConditionWriteKind;
use Revenexx\Enums\PromotionConditionWriteMatchMode;
use Revenexx\Enums\ConditionValidateRequestKind;
use Revenexx\Enums\ConditionValidateRequestMatchMode;
use Revenexx\Enums\PromotionConditionPatchKind;
use Revenexx\Enums\PromotionConditionPatchMatchMode;
use Revenexx\Enums\PromotionEffectWriteKind;
use Revenexx\Enums\PromotionEffectWriteTargetScope;
use Revenexx\Enums\PromotionEffectWriteUnitChoice;
use Revenexx\Enums\PromotionEffectWriteValueType;
use Revenexx\Enums\PromotionEffectPatchKind;
use Revenexx\Enums\PromotionEffectPatchTargetScope;
use Revenexx\Enums\PromotionEffectPatchUnitChoice;
use Revenexx\Enums\PromotionEffectPatchValueType;
use Revenexx\Enums\StackingGroupWriteMode;
use Revenexx\Enums\StackingGroupPatchMode;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\PromotionWriteConditionMatch;
use Revenexx\Enums\PromotionWriteReach;
use Revenexx\Enums\PromotionWriteRecurrenceKind;
use Revenexx\Enums\PromotionWriteReturnBehaviour;
use Revenexx\Enums\PromotionWriteStatus;
use Revenexx\Enums\PromotionPatchConditionMatch;
use Revenexx\Enums\PromotionPatchReach;
use Revenexx\Enums\PromotionPatchRecurrenceKind;
use Revenexx\Enums\PromotionPatchReturnBehaviour;
use Revenexx\Enums\PromotionPatchStatus;
use Revenexx\Enums\PromotionCopyRequestParts;
use Revenexx\Enums\PromotionEndRequestWhen;
use Revenexx\Enums\Lang;

final class PromotionsTest extends TestCase
{
    private $client;
    private $promotions;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->promotions = new Promotions($this->client);
    }

    public function testMethodPromotionsBundlesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsBundlesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsBundlesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsBundlesCreate(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsBundlesDelete(): void
    {

        $data = array(
            "deleted" => true,
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsBundlesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsBundlesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsBundlesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsBundlesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsBundlesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsConditionsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsConditionsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsConditionsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsConditionsCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsConditionsValidate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsConditionsValidate(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsConditionsDelete(): void
    {

        $data = array(
            "deleted" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsConditionsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsConditionsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsConditionsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsConditionsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsConditionsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsCustomEffectTypesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsCustomEffectTypesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsCustomEffectTypesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsCustomEffectTypesCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsCustomEffectTypesDelete(): void
    {

        $data = array(
            "deleted" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsCustomEffectTypesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsCustomEffectTypesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsCustomEffectTypesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsCustomEffectTypesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsCustomEffectTypesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsEffectsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsEffectsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsEffectsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsEffectsCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsEffectsDelete(): void
    {

        $data = array(
            "deleted" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsEffectsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsEffectsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsEffectsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsEffectsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsEffectsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsGroupsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsGroupsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsGroupsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsGroupsCreate(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsGroupsDelete(): void
    {

        $data = array(
            "deleted" => true,
            "id" => "");

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsGroupsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsGroupsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsGroupsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsGroupsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsGroupsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsOverlapCheck(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsOverlapCheck(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsEmptyTrash(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsEmptyTrash(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsPurge(): void
    {

        $data = array(
            "blocked" => array(),
            "deleted" => array());

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsPurge(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsConditions(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsConditions(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsConditionsCheck(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsConditionsCheck(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsCopy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsCopy(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsEnd(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsEnd(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsOverlaps(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsOverlaps(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsOverview(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsOverview(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsState(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsState(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsTimeline(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsTimeline(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsSalesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsSalesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsSalesCustomers(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsSalesCustomers(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPromotionsSummary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->promotions->promotionsSummary(
        );

        $this->assertSame($data, $response);
    }

}
