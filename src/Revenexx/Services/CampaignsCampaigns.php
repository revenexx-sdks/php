<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\AttributionModel;
use Revenexx\Enums\GoalMetric;
use Revenexx\Enums\CampaignsCampaignsCreateStatus;
use Revenexx\Enums\AssetApp;
use Revenexx\Enums\CampaignsCampaignsPerformanceModel;
use Revenexx\Enums\Lang;

class CampaignsCampaigns extends Service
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
    public function campaignsCampaignsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $id = null, ?string $code = null, ?string $name = null, ?string $description = null, ?string $status = null, ?string $effectiveState = null, ?string $startMissed = null, ?string $ownerId = null, ?string $firstAudienceId = null, ?string $utmCampaign = null, ?string $goalMetric = null, ?string $currency = null, ?string $attributionModel = null, ?string $compareCampaignId = null, ?string $ordersCount = null, ?string $externalId = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeBlockedReason = null, ?string $audienceId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/campaigns'
        );

        $apiParams = [];

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
        }

        if (!is_null($order)) {
            $apiParams['order'] = $order;
        }

        if (!is_null($trashed)) {
            $apiParams['trashed'] = $trashed;
        }

        if (!is_null($id)) {
            $apiParams['id'] = $id;
        }

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }

        if (!is_null($effectiveState)) {
            $apiParams['effective_state'] = $effectiveState;
        }

        if (!is_null($startMissed)) {
            $apiParams['start_missed'] = $startMissed;
        }

        if (!is_null($ownerId)) {
            $apiParams['owner_id'] = $ownerId;
        }

        if (!is_null($firstAudienceId)) {
            $apiParams['first_audience_id'] = $firstAudienceId;
        }

        if (!is_null($utmCampaign)) {
            $apiParams['utm_campaign'] = $utmCampaign;
        }

        if (!is_null($goalMetric)) {
            $apiParams['goal_metric'] = $goalMetric;
        }

        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }

        if (!is_null($attributionModel)) {
            $apiParams['attribution_model'] = $attributionModel;
        }

        if (!is_null($compareCampaignId)) {
            $apiParams['compare_campaign_id'] = $compareCampaignId;
        }

        if (!is_null($ordersCount)) {
            $apiParams['orders_count'] = $ordersCount;
        }

        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }

        if (!is_null($deletedBy)) {
            $apiParams['deleted_by'] = $deletedBy;
        }

        if (!is_null($deletedById)) {
            $apiParams['deleted_by_id'] = $deletedById;
        }

        if (!is_null($trashBatch)) {
            $apiParams['trash_batch'] = $trashBatch;
        }

        if (!is_null($purgeBlockedReason)) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }

        if (!is_null($audienceId)) {
            $apiParams['audience_id'] = $audienceId;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $name
     * @param ?AttributionModel $attributionModel
     * @param ?mixed $audienceIds
     * @param ?string $code
     * @param ?string $compareCampaignId
     * @param ?string $currency
     * @param ?string $description
     * @param ?string $endsAt
     * @param ?string $externalId
     * @param ?mixed $externalRefs
     * @param ?GoalMetric $goalMetric
     * @param ?float $goalValue
     * @param ?mixed $metadata
     * @param ?string $ownerId
     * @param ?mixed $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $startsAt
     * @param ?CampaignsCampaignsCreateStatus $status
     * @param ?mixed $tags
     * @param ?string $utmCampaign
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsCreate(string $name, ?AttributionModel $attributionModel = null, mixed $audienceIds = null, ?string $code = null, ?string $compareCampaignId = null, ?string $currency = null, ?string $description = null, ?string $endsAt = null, ?string $externalId = null, mixed $externalRefs = null, ?GoalMetric $goalMetric = null, ?float $goalValue = null, mixed $metadata = null, ?string $ownerId = null, mixed $sourceData = null, ?string $sourceSyncedAt = null, ?string $startsAt = null, ?CampaignsCampaignsCreateStatus $status = null, mixed $tags = null, ?string $utmCampaign = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/campaigns'
        );

        $apiParams = [];
        $apiParams['name'] = $name;
        $apiParams['attribution_model'] = $attributionModel;

        if (!is_null($audienceIds)) {
            $apiParams['audience_ids'] = $audienceIds;
        }

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        $apiParams['compare_campaign_id'] = $compareCampaignId;

        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        $apiParams['description'] = $description;
        $apiParams['ends_at'] = $endsAt;
        $apiParams['external_id'] = $externalId;

        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        $apiParams['goal_metric'] = $goalMetric;
        $apiParams['goal_value'] = $goalValue;

        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['owner_id'] = $ownerId;

        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        $apiParams['source_synced_at'] = $sourceSyncedAt;
        $apiParams['starts_at'] = $startsAt;

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }

        if (!is_null($tags)) {
            $apiParams['tags'] = $tags;
        }
        $apiParams['utm_campaign'] = $utmCampaign;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Every campaign in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. Not for a storefront contact.
     *
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsEmptyTrash(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/campaigns/trash/empty'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * What the nightly purge does, callable by hand: every campaign in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsPurge(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/campaigns/trash/purge'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $id
     * @param ?AttributionModel $attributionModel
     * @param ?mixed $audienceIds
     * @param ?string $code
     * @param ?string $compareCampaignId
     * @param ?string $currency
     * @param ?string $description
     * @param ?string $endsAt
     * @param ?string $externalId
     * @param ?mixed $externalRefs
     * @param ?GoalMetric $goalMetric
     * @param ?float $goalValue
     * @param ?mixed $metadata
     * @param ?string $name
     * @param ?string $ownerId
     * @param ?mixed $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $startsAt
     * @param ?CampaignsCampaignsCreateStatus $status
     * @param ?mixed $tags
     * @param ?string $utmCampaign
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsUpdate(string $id, ?AttributionModel $attributionModel = null, mixed $audienceIds = null, ?string $code = null, ?string $compareCampaignId = null, ?string $currency = null, ?string $description = null, ?string $endsAt = null, ?string $externalId = null, mixed $externalRefs = null, ?GoalMetric $goalMetric = null, ?float $goalValue = null, mixed $metadata = null, ?string $name = null, ?string $ownerId = null, mixed $sourceData = null, ?string $sourceSyncedAt = null, ?string $startsAt = null, ?CampaignsCampaignsCreateStatus $status = null, mixed $tags = null, ?string $utmCampaign = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['attribution_model'] = $attributionModel;

        if (!is_null($audienceIds)) {
            $apiParams['audience_ids'] = $audienceIds;
        }

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        $apiParams['compare_campaign_id'] = $compareCampaignId;

        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        $apiParams['description'] = $description;
        $apiParams['ends_at'] = $endsAt;
        $apiParams['external_id'] = $externalId;

        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        $apiParams['goal_metric'] = $goalMetric;
        $apiParams['goal_value'] = $goalValue;

        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['owner_id'] = $ownerId;

        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        $apiParams['source_synced_at'] = $sourceSyncedAt;
        $apiParams['starts_at'] = $startsAt;

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }

        if (!is_null($tags)) {
            $apiParams['tags'] = $tags;
        }
        $apiParams['utm_campaign'] = $utmCampaign;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Claims a promotion, mailing, journey or form by writing the campaign id
     * into its own campaign_ref through the owning app, and records the asset
     * here. Pages and ad campaigns are recorded here only. Attaching what is
     * already attached to this campaign answers the existing row.
     *
     * @param string $id
     * @param ?string $adCampaignLinkId
     * @param ?AssetApp $assetApp
     * @param ?string $assetEntity
     * @param ?string $assetId
     * @param ?string $formId
     * @param ?string $journeyId
     * @param ?string $label
     * @param ?string $libraryItemId
     * @param ?string $mailingId
     * @param ?string $pageId
     * @param ?string $promotionId
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsAttach(string $id, ?string $adCampaignLinkId = null, ?AssetApp $assetApp = null, ?string $assetEntity = null, ?string $assetId = null, ?string $formId = null, ?string $journeyId = null, ?string $label = null, ?string $libraryItemId = null, ?string $mailingId = null, ?string $pageId = null, ?string $promotionId = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}/attach'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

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

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsCollect(string $id, array $data): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}/collect'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams = \array_merge($apiParams, $data);

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Clears the campaign_ref on the asset, if it still names this campaign, and
     * removes the asset row.
     *
     * @param string $id
     * @param ?string $adCampaignLinkId
     * @param ?AssetApp $assetApp
     * @param ?string $assetEntity
     * @param ?string $assetId
     * @param ?string $formId
     * @param ?string $journeyId
     * @param ?string $label
     * @param ?string $libraryItemId
     * @param ?string $mailingId
     * @param ?string $pageId
     * @param ?string $promotionId
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsDetach(string $id, ?string $adCampaignLinkId = null, ?AssetApp $assetApp = null, ?string $assetEntity = null, ?string $assetId = null, ?string $formId = null, ?string $journeyId = null, ?string $label = null, ?string $libraryItemId = null, ?string $mailingId = null, ?string $pageId = null, ?string $promotionId = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}/detach'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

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

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsLinks(string $id, string $medium, string $url, ?string $content = null, ?string $source = null, ?string $term = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}/links'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['medium'] = $medium;
        $apiParams['url'] = $url;

        if (!is_null($content)) {
            $apiParams['content'] = $content;
        }

        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }

        if (!is_null($term)) {
            $apiParams['term'] = $term;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @param ?CampaignsCampaignsPerformanceModel $model
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsPerformance(string $id, ?CampaignsCampaignsPerformanceModel $model = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}/performance'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($model)) {
            $apiParams['model'] = $model;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Clears the trash marks on the campaign. Its parts were never touched, so
     * they come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsRestore(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}/restore'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @param ?CampaignsCampaignsPerformanceModel $model
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCampaignsResults(string $id, ?CampaignsCampaignsPerformanceModel $model = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}/results'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($model)) {
            $apiParams['model'] = $model;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
    public function campaignsCampaignsWorkspace(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/campaigns/campaigns/{id}/workspace'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
    public function campaignsCampaignsSummary(?Lang $lang = null, ?string $from = null, ?string $to = null, ?string $market = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/summary'
        );

        $apiParams = [];

        if (!is_null($lang)) {
            $apiParams['lang'] = $lang;
        }

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($to)) {
            $apiParams['to'] = $to;
        }

        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
