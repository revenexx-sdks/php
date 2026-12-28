<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\CampaignWriteAttributionModel;
use Revenexx\Enums\CampaignWriteGoalMetric;
use Revenexx\Enums\CampaignWriteStatus;
use Revenexx\Enums\CampaignPatchAttributionModel;
use Revenexx\Enums\CampaignPatchGoalMetric;
use Revenexx\Enums\CampaignPatchStatus;
use Revenexx\Enums\CampaignAttachRequestAssetApp;
use Revenexx\Enums\CampaignDetachRequestAssetApp;
use Revenexx\Enums\CampaignsModel;
use Revenexx\Enums\Lang;

class Campaigns extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every campaign of this tenant. Filter `?effective_state=running` for what
     * runs now, `?utm_campaign=` to resolve the campaign a tracked landing names,
     * `?audience_id=` for the campaigns that speak to an audience (its „Wo
     * verwendet“): every campaign naming it among its `audience_ids`, with the
     * usual paging, total and other filters, and `audience_id` echoed in
     * `filter`. A version without this filter refuses it with 400
     * `unknown_filter`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?Trashed $trashed
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $description
     * @param ?string $status
     * @param ?string $effectiveState
     * @param ?string $startMissed
     * @param ?string $ownerId
     * @param ?string $firstAudienceId
     * @param ?string $utmCampaign
     * @param ?string $goalMetric
     * @param ?string $currency
     * @param ?string $attributionModel
     * @param ?string $compareCampaignId
     * @param ?string $ordersCount
     * @param ?string $externalId
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeBlockedReason
     * @param ?string $audienceId
     * @throws RevenexxException
     * @return array
     */
    public function campaignsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $id = null, ?string $code = null, ?string $name = null, ?string $description = null, ?string $status = null, ?string $effectiveState = null, ?string $startMissed = null, ?string $ownerId = null, ?string $firstAudienceId = null, ?string $utmCampaign = null, ?string $goalMetric = null, ?string $currency = null, ?string $attributionModel = null, ?string $compareCampaignId = null, ?string $ordersCount = null, ?string $externalId = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeBlockedReason = null, ?string $audienceId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/campaigns'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
        }
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($effectiveState)) {
            Client::appendQuery($apiQuery, 'effective_state', $effectiveState, 'form', true, false);
        }
        if (!is_null($startMissed)) {
            Client::appendQuery($apiQuery, 'start_missed', $startMissed, 'form', true, false);
        }
        if (!is_null($ownerId)) {
            Client::appendQuery($apiQuery, 'owner_id', $ownerId, 'form', true, false);
        }
        if (!is_null($firstAudienceId)) {
            Client::appendQuery($apiQuery, 'first_audience_id', $firstAudienceId, 'form', true, false);
        }
        if (!is_null($utmCampaign)) {
            Client::appendQuery($apiQuery, 'utm_campaign', $utmCampaign, 'form', true, false);
        }
        if (!is_null($goalMetric)) {
            Client::appendQuery($apiQuery, 'goal_metric', $goalMetric, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($attributionModel)) {
            Client::appendQuery($apiQuery, 'attribution_model', $attributionModel, 'form', true, false);
        }
        if (!is_null($compareCampaignId)) {
            Client::appendQuery($apiQuery, 'compare_campaign_id', $compareCampaignId, 'form', true, false);
        }
        if (!is_null($ordersCount)) {
            Client::appendQuery($apiQuery, 'orders_count', $ordersCount, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($deletedBy)) {
            Client::appendQuery($apiQuery, 'deleted_by', $deletedBy, 'form', true, false);
        }
        if (!is_null($deletedById)) {
            Client::appendQuery($apiQuery, 'deleted_by_id', $deletedById, 'form', true, false);
        }
        if (!is_null($trashBatch)) {
            Client::appendQuery($apiQuery, 'trash_batch', $trashBatch, 'form', true, false);
        }
        if (!is_null($purgeBlockedReason)) {
            Client::appendQuery($apiQuery, 'purge_blocked_reason', $purgeBlockedReason, 'form', true, false);
        }
        if (!is_null($audienceId)) {
            Client::appendQuery($apiQuery, 'audience_id', $audienceId, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Creates a campaign, as a `draft` unless the body sets another `status`.
     * `name` is required, and a missing `code` is made from the name. A code or
     * UTM value another campaign holds is refused with 409 `code_taken` or
     * `utm_taken`, or `in_trash` when that campaign is in the trash. A
     * `compare_campaign_id` that names no campaign is refused with 400
     * `unknown_campaign`.
     *
     * @param string $name
     * @param CampaignWriteAttributionModel|\Revenexx\Omitted|null $attributionModel
     * @param ?mixed $audienceIds
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $compareCampaignId
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $endsAt
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param CampaignWriteGoalMetric|\Revenexx\Omitted|null $goalMetric
     * @param float|\Revenexx\Omitted|null $goalValue
     * @param ?mixed $metadata
     * @param string|\Revenexx\Omitted|null $ownerId
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $startsAt
     * @param ?CampaignWriteStatus $status
     * @param ?mixed $tags
     * @param string|\Revenexx\Omitted|null $utmCampaign
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCreate(string $name, CampaignWriteAttributionModel|\Revenexx\Omitted|null $attributionModel = \Revenexx\Omitted::Value, mixed $audienceIds = null, ?string $code = null, string|\Revenexx\Omitted|null $compareCampaignId = \Revenexx\Omitted::Value, ?string $currency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $endsAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = null, CampaignWriteGoalMetric|\Revenexx\Omitted|null $goalMetric = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $goalValue = \Revenexx\Omitted::Value, mixed $metadata = null, string|\Revenexx\Omitted|null $ownerId = \Revenexx\Omitted::Value, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $startsAt = \Revenexx\Omitted::Value, ?CampaignWriteStatus $status = null, mixed $tags = null, string|\Revenexx\Omitted|null $utmCampaign = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/campaigns'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($attributionModel !== \Revenexx\Omitted::Value) {
            $apiParams['attribution_model'] = $attributionModel;
        }
        if (!is_null($audienceIds)) {
            $apiParams['audience_ids'] = $audienceIds;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($compareCampaignId !== \Revenexx\Omitted::Value) {
            $apiParams['compare_campaign_id'] = $compareCampaignId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($endsAt !== \Revenexx\Omitted::Value) {
            $apiParams['ends_at'] = $endsAt;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($goalMetric !== \Revenexx\Omitted::Value) {
            $apiParams['goal_metric'] = $goalMetric;
        }
        if ($goalValue !== \Revenexx\Omitted::Value) {
            $apiParams['goal_value'] = $goalValue;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if ($ownerId !== \Revenexx\Omitted::Value) {
            $apiParams['owner_id'] = $ownerId;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($startsAt !== \Revenexx\Omitted::Value) {
            $apiParams['starts_at'] = $startsAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if (!is_null($tags)) {
            $apiParams['tags'] = $tags;
        }
        if ($utmCampaign !== \Revenexx\Omitted::Value) {
            $apiParams['utm_campaign'] = $utmCampaign;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Every campaign in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. Not for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/campaigns/trash/empty'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * What the nightly purge does, callable by hand: every campaign in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/campaigns/trash/purge'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * The first DELETE moves the campaign into the trash: it stays, with
     * everything hanging off it, and counts nowhere until it is restored. A
     * campaign with attribution facts or touches is refused (`trash_blocked`,
     * blocker `campaign_in_use`) — archive it instead; one still holding assets
     * is not deleted for good (`delete_blocked`, blocker `campaign_has_assets`).
     * A DELETE on a campaign already in the trash deletes it for good — refused
     * while something still needs it, and not for a storefront contact.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Returns one campaign with its effective state, budget totals and result
     * figures. A campaign in the trash is still returned, with `deleted_at` set.
     * An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function campaignsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Changes the fields the body names; fields the app keeps itself are ignored.
     * The effective state is read again against the window, and a new goal or
     * attribution model recalculates the result figures. An emptied `code` is
     * made again from the name, and a code or UTM value held by another campaign
     * is refused with 409. A campaign in the trash is refused with 409
     * `in_trash`.
     *
     * @param string $id
     * @param CampaignPatchAttributionModel|\Revenexx\Omitted|null $attributionModel
     * @param ?mixed $audienceIds
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $compareCampaignId
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $endsAt
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param CampaignPatchGoalMetric|\Revenexx\Omitted|null $goalMetric
     * @param float|\Revenexx\Omitted|null $goalValue
     * @param ?mixed $metadata
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $ownerId
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $startsAt
     * @param ?CampaignPatchStatus $status
     * @param ?mixed $tags
     * @param string|\Revenexx\Omitted|null $utmCampaign
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsUpdate(string $id, CampaignPatchAttributionModel|\Revenexx\Omitted|null $attributionModel = \Revenexx\Omitted::Value, mixed $audienceIds = null, ?string $code = null, string|\Revenexx\Omitted|null $compareCampaignId = \Revenexx\Omitted::Value, ?string $currency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $endsAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = null, CampaignPatchGoalMetric|\Revenexx\Omitted|null $goalMetric = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $goalValue = \Revenexx\Omitted::Value, mixed $metadata = null, ?string $name = null, string|\Revenexx\Omitted|null $ownerId = \Revenexx\Omitted::Value, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $startsAt = \Revenexx\Omitted::Value, ?CampaignPatchStatus $status = null, mixed $tags = null, string|\Revenexx\Omitted|null $utmCampaign = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($attributionModel !== \Revenexx\Omitted::Value) {
            $apiParams['attribution_model'] = $attributionModel;
        }
        if (!is_null($audienceIds)) {
            $apiParams['audience_ids'] = $audienceIds;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($compareCampaignId !== \Revenexx\Omitted::Value) {
            $apiParams['compare_campaign_id'] = $compareCampaignId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($endsAt !== \Revenexx\Omitted::Value) {
            $apiParams['ends_at'] = $endsAt;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($goalMetric !== \Revenexx\Omitted::Value) {
            $apiParams['goal_metric'] = $goalMetric;
        }
        if ($goalValue !== \Revenexx\Omitted::Value) {
            $apiParams['goal_value'] = $goalValue;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($ownerId !== \Revenexx\Omitted::Value) {
            $apiParams['owner_id'] = $ownerId;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($startsAt !== \Revenexx\Omitted::Value) {
            $apiParams['starts_at'] = $startsAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if (!is_null($tags)) {
            $apiParams['tags'] = $tags;
        }
        if ($utmCampaign !== \Revenexx\Omitted::Value) {
            $apiParams['utm_campaign'] = $utmCampaign;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Claims a promotion, mailing, journey or form by writing the campaign id
     * into its own campaign_ref through the owning app, and records the asset
     * here. Pages and ad campaigns are recorded here only. Attaching what is
     * already attached to this campaign answers the existing row.
     *
     * @param string $id
     * @param ?string $adCampaignLinkId
     * @param ?CampaignAttachRequestAssetApp $assetApp
     * @param ?string $assetEntity
     * @param ?string $assetId
     * @param ?string $formId
     * @param ?string $journeyId
     * @param ?string $label
     * @param ?string $libraryItemId
     * @param ?string $mailingId
     * @param ?string $pageId
     * @param ?string $promotionId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsAttach(string $id, ?string $adCampaignLinkId = null, ?CampaignAttachRequestAssetApp $assetApp = null, ?string $assetEntity = null, ?string $assetId = null, ?string $formId = null, ?string $journeyId = null, ?string $label = null, ?string $libraryItemId = null, ?string $mailingId = null, ?string $pageId = null, ?string $promotionId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}/attach'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($adCampaignLinkId)) {
            $apiParams['ad_campaign_link_id'] = $adCampaignLinkId;
        }
        if (!is_null($assetApp)) {
            $apiParams['asset_app'] = $assetApp;
        }
        if (!is_null($assetEntity)) {
            $apiParams['asset_entity'] = $assetEntity;
        }
        if (!is_null($assetId)) {
            $apiParams['asset_id'] = $assetId;
        }
        if (!is_null($formId)) {
            $apiParams['form_id'] = $formId;
        }
        if (!is_null($journeyId)) {
            $apiParams['journey_id'] = $journeyId;
        }
        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }
        if (!is_null($libraryItemId)) {
            $apiParams['library_item_id'] = $libraryItemId;
        }
        if (!is_null($mailingId)) {
            $apiParams['mailing_id'] = $mailingId;
        }
        if (!is_null($pageId)) {
            $apiParams['page_id'] = $pageId;
        }
        if (!is_null($promotionId)) {
            $apiParams['promotion_id'] = $promotionId;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Reads promotions, mailings, journeys and forms filtered by `campaign_ref`
     * and makes the asset rows follow them: an asset that names this campaign
     * gets a row (moved here from another campaign if needed), a row whose asset
     * no longer names it is released. Pages and ad campaigns are untouched.
     * Idempotent; the hourly `sweep-attribution` run does the same for every
     * campaign that is not archived. An app that did not answer is `false` in
     * `sources` and changes nothing.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCollect(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}/collect'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Clears the campaign_ref on the asset, if it still names this campaign, and
     * removes the asset row.
     *
     * @param string $id
     * @param ?string $adCampaignLinkId
     * @param ?CampaignDetachRequestAssetApp $assetApp
     * @param ?string $assetEntity
     * @param ?string $assetId
     * @param ?string $formId
     * @param ?string $journeyId
     * @param ?string $label
     * @param ?string $libraryItemId
     * @param ?string $mailingId
     * @param ?string $pageId
     * @param ?string $promotionId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsDetach(string $id, ?string $adCampaignLinkId = null, ?CampaignDetachRequestAssetApp $assetApp = null, ?string $assetEntity = null, ?string $assetId = null, ?string $formId = null, ?string $journeyId = null, ?string $label = null, ?string $libraryItemId = null, ?string $mailingId = null, ?string $pageId = null, ?string $promotionId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}/detach'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($adCampaignLinkId)) {
            $apiParams['ad_campaign_link_id'] = $adCampaignLinkId;
        }
        if (!is_null($assetApp)) {
            $apiParams['asset_app'] = $assetApp;
        }
        if (!is_null($assetEntity)) {
            $apiParams['asset_entity'] = $assetEntity;
        }
        if (!is_null($assetId)) {
            $apiParams['asset_id'] = $assetId;
        }
        if (!is_null($formId)) {
            $apiParams['form_id'] = $formId;
        }
        if (!is_null($journeyId)) {
            $apiParams['journey_id'] = $journeyId;
        }
        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }
        if (!is_null($libraryItemId)) {
            $apiParams['library_item_id'] = $libraryItemId;
        }
        if (!is_null($mailingId)) {
            $apiParams['mailing_id'] = $mailingId;
        }
        if (!is_null($pageId)) {
            $apiParams['page_id'] = $pageId;
        }
        if (!is_null($promotionId)) {
            $apiParams['promotion_id'] = $promotionId;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Adds utm_source (default from the settings), utm_medium, utm_campaign and
     * optionally utm_content and utm_term to a URL, replacing UTM values it
     * already carried. A campaign without a UTM value gets its code slug the
     * first time.
     *
     * @param string $id
     * @param string $medium
     * @param string $url
     * @param ?string $content
     * @param ?string $source
     * @param ?string $term
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsLinks(string $id, string $medium, string $url, ?string $content = null, ?string $source = null, ?string $term = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}/links'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($content)) {
            $apiParams['content'] = $content;
        }
        $apiParams['medium'] = $medium;
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if (!is_null($term)) {
            $apiParams['term'] = $term;
        }
        $apiParams['url'] = $url;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Revenue and orders under the chosen model (first touch, last touch, linear
     * or time decay; the campaign own model, else the tenant default), returns
     * netted out; the same under every model in `by_model`; redemptions, clicks,
     * impressions, subscriptions and leads; goal progress; budget planned and
     * spent with return on ad spend; the same figures per attached asset, a form
     * with its submissions and a page with its views instead of revenue
     * (`metric`, `count`), listed after the revenue ranking. `results`,
     * `goal_rows`, `budget_rows` and `asset_rows` carry the same figures as rows
     * of label and value, worded and formatted in the caller language
     * (Accept-Language; German unless English is asked for); `days` carries
     * clicks, redemptions, sign-ups and credited orders per day.
     *
     * @param string $id
     * @param ?CampaignsModel $model
     * @throws RevenexxException
     * @return array
     */
    public function campaignsPerformance(string $id, ?CampaignsModel $model = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}/performance'
        );

        $apiQuery = [];
        if (!is_null($model)) {
            Client::appendQuery($apiQuery, 'model', $model, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Clears the trash marks on the campaign. Its parts were never touched, so
     * they come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}/restore'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Revenue with goal progress and pace (`on_track`, `behind`; `reached`,
     * `missed` once ended), compared with the campaign named in
     * `compare_campaign_id`, else the latest one that ended before this one
     * started — over the same number of days while this one runs, as a whole
     * afterwards. Orders and the average order. Revenue per euro of budget, with
     * how much of the spend the ads app booked. `channels` is what brought the
     * most: each attached mail, automation and promotion, the ad campaigns
     * together with their costs and what came back per euro, and revenue through
     * links and the shop, the most revenue first; after them each attached form
     * with its submissions and each page with its views (`metric`, `count`),
     * outside the revenue ranking — never as 0 €. `view` names the way
     * revenue is counted in one plain sentence, with the other ways and their
     * revenue. Before the start `started` is false and the rows are empty.
     * `headline_rows`, `channel_rows` and `view_rows` carry the same as rows
     * worded in the caller language.
     *
     * @param string $id
     * @param ?CampaignsModel $model
     * @throws RevenexxException
     * @return array
     */
    public function campaignsResults(string $id, ?CampaignsModel $model = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}/results'
        );

        $apiQuery = [];
        if (!is_null($model)) {
            Client::appendQuery($apiQuery, 'model', $model, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * The campaign as a workspace. `steps` are goal, audience, channels, schedule
     * and result, each `done`, `current` (the first with a gap), `open`,
     * `blocked` (nobody reachable, an app did not answer, a missed start) or
     * `pending` (the result before the start) with a value, a hint and the tab it
     * opens; `next` is the next step with one button, `ready` and `items` the
     * readiness check. `open_points` lists every gap in step order, `next_step`
     * is the first, `can_start` says there is none. `audience` is the reach of
     * the campaign audiences: the union of their members without duplicates,
     * `reachable` counting only members the audiences app marks as allowed to
     * receive marketing; `null` when the audiences app did not answer, `exact:
     * false` when one audience was too large to read whole. `channels` lists
     * every mail, automation, promotion and form that names the campaign in its
     * own app (attached here or not), every page attached here and every ad
     * campaign the ads app maps to it, each with its date and a state (`ready`,
     * `open`, `running`, `done`, `unknown`); a draft mail is judged by the
     * mailings app own check (at most ten per read). Ad rows carry the spend the
     * ads app booked. `prefill` is what a channel created from the campaign
     * starts with. `step_rows`, `open_rows`, `audience_rows` and `channel_rows`
     * carry the same as rows worded in the caller language (Accept-Language;
     * German unless English is asked for). Writes nothing.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function campaignsWorkspace(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/campaigns/{id}/workspace'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * For the Cockpit marketing start page „Was steht an?“: the campaigns
     * running now (with how many start in the window) and those that ended this
     * month (with how many reached their goal) as KPIs; a draft whose window has
     * opened and tasks past their due date as attention; campaign starts and ends
     * and due tasks in the window as upcoming. States are read against now.
     * Archived and trashed campaigns are left out. Plain strings in the language
     * of `lang` or Accept-Language.
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @param ?string $market
     * @throws RevenexxException
     * @return array
     */
    public function campaignsSummary(?Lang $lang = null, ?string $from = null, ?string $to = null, ?string $market = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/summary'
        );

        $apiQuery = [];
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }
}
