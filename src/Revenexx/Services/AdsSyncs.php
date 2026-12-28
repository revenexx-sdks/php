<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class AdsSyncs extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?ad_account_id=`, `?audience_id=`, `?state=failed`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $adAccountId
     * @param ?string $audienceId
     * @param ?string $audienceCode
     * @param ?string $subscriptionType
     * @param ?string $externalAudienceId
     * @param ?string $state
     * @param ?string $active
     * @param ?string $stale
     * @param ?string $memberCount
     * @param ?string $matchedCount
     * @param ?string $uploadedCount
     * @param ?string $skippedCount
     * @param ?string $lastError
     * @throws RevenexxException
     * @return array
     */
    public function adsSyncsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $adAccountId = null, ?string $audienceId = null, ?string $audienceCode = null, ?string $subscriptionType = null, ?string $externalAudienceId = null, ?string $state = null, ?string $active = null, ?string $stale = null, ?string $memberCount = null, ?string $matchedCount = null, ?string $uploadedCount = null, ?string $skippedCount = null, ?string $lastError = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/audience-syncs'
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
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($adAccountId)) {
            Client::appendQuery($apiQuery, 'ad_account_id', $adAccountId, 'form', true, false);
        }
        if (!is_null($audienceId)) {
            Client::appendQuery($apiQuery, 'audience_id', $audienceId, 'form', true, false);
        }
        if (!is_null($audienceCode)) {
            Client::appendQuery($apiQuery, 'audience_code', $audienceCode, 'form', true, false);
        }
        if (!is_null($subscriptionType)) {
            Client::appendQuery($apiQuery, 'subscription_type', $subscriptionType, 'form', true, false);
        }
        if (!is_null($externalAudienceId)) {
            Client::appendQuery($apiQuery, 'external_audience_id', $externalAudienceId, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($stale)) {
            Client::appendQuery($apiQuery, 'stale', $stale, 'form', true, false);
        }
        if (!is_null($memberCount)) {
            Client::appendQuery($apiQuery, 'member_count', $memberCount, 'form', true, false);
        }
        if (!is_null($matchedCount)) {
            Client::appendQuery($apiQuery, 'matched_count', $matchedCount, 'form', true, false);
        }
        if (!is_null($uploadedCount)) {
            Client::appendQuery($apiQuery, 'uploaded_count', $uploadedCount, 'form', true, false);
        }
        if (!is_null($skippedCount)) {
            Client::appendQuery($apiQuery, 'skipped_count', $skippedCount, 'form', true, false);
        }
        if (!is_null($lastError)) {
            Client::appendQuery($apiQuery, 'last_error', $lastError, 'form', true, false);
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
     * Links an audience to an ad account. `ad_account_id`, `audience_id` and
     * `subscription_type` are required, and a missing subscription type is
     * refused with 400 `subscription_type_required`. Nothing is uploaded by this
     * call. An audience already synced to the account is refused with 409
     * `sync_exists`, and an account in the trash with 409 `in_trash`.
     *
     * @param string $adAccountId
     * @param string $audienceId
     * @param string $subscriptionType
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $audienceCode
     * @param string|\Revenexx\Omitted|null $externalAudienceId
     * @param ?mixed $metadata
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsSyncsCreate(string $adAccountId, string $audienceId, string $subscriptionType, ?bool $active = null, string|\Revenexx\Omitted|null $audienceCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalAudienceId = \Revenexx\Omitted::Value, mixed $metadata = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/audience-syncs'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['ad_account_id'] = $adAccountId;
        if ($audienceCode !== \Revenexx\Omitted::Value) {
            $apiParams['audience_code'] = $audienceCode;
        }
        $apiParams['audience_id'] = $audienceId;
        if ($externalAudienceId !== \Revenexx\Omitted::Value) {
            $apiParams['external_audience_id'] = $externalAudienceId;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['subscription_type'] = $subscriptionType;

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
     * Removes the sync for good, so no further uploads are requested for it. The
     * call sends nothing to the ad platform, so an audience already there stays.
     * To pause a sync, set `active: false` instead. An unknown id answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsSyncsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/audience-syncs/{id}'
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
     * Returns one audience sync with its state, the counts reported for the last
     * upload and the last error. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function adsSyncsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/audience-syncs/{id}'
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
     * Changes `active`, `subscription_type`, `audience_code`,
     * `external_audience_id` or `metadata`; other fields are ignored. Another
     * account or audience is refused with 400 `sync_fixed`, and an empty
     * subscription type with 400 `subscription_type_required`. A sync of an
     * account in the trash is refused with 409 `in_trash`.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $adAccountId
     * @param string|\Revenexx\Omitted|null $audienceCode
     * @param ?string $audienceId
     * @param string|\Revenexx\Omitted|null $externalAudienceId
     * @param ?mixed $metadata
     * @param ?string $subscriptionType
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsSyncsUpdate(string $id, ?bool $active = null, ?string $adAccountId = null, string|\Revenexx\Omitted|null $audienceCode = \Revenexx\Omitted::Value, ?string $audienceId = null, string|\Revenexx\Omitted|null $externalAudienceId = \Revenexx\Omitted::Value, mixed $metadata = null, ?string $subscriptionType = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/audience-syncs/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($adAccountId)) {
            $apiParams['ad_account_id'] = $adAccountId;
        }
        if ($audienceCode !== \Revenexx\Omitted::Value) {
            $apiParams['audience_code'] = $audienceCode;
        }
        if (!is_null($audienceId)) {
            $apiParams['audience_id'] = $audienceId;
        }
        if ($externalAudienceId !== \Revenexx\Omitted::Value) {
            $apiParams['external_audience_id'] = $externalAudienceId;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($subscriptionType)) {
            $apiParams['subscription_type'] = $subscriptionType;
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
     * SHA-256 of the trimmed, lower-cased e-mail of every member holding a
     * confirmed subscription of the sync type — by default only consent, not
     * the existing-customer exemption. Members without it are counted as skipped
     * and never served.
     *
     * @param string $id
     * @param ?string $cursor
     * @param ?int $limit
     * @throws RevenexxException
     * @return array
     */
    public function adsSyncsMembers(string $id, ?string $cursor = null, ?int $limit = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/audience-syncs/{id}/members'
        );

        $apiQuery = [];
        if (!is_null($cursor)) {
            Client::appendQuery($apiQuery, 'cursor', $cursor, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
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
     * An account used with the own login is uploaded by the next run, within ten
     * minutes, and `announced` is false. For any other, `audience_sync.requested`
     * is announced for the workflow.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsSyncsRequest(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/audience-syncs/{id}/request'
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
     * Records the outcome of an upload, as reported by the connector workflow.
     * With `ok: false` or an `error` the sync becomes `failed`; otherwise it
     * becomes `synced` and `last_synced_at` is set. The ad account takes over the
     * error, or on success its last error is cleared and an `error` status
     * returns to `connected`. A sync of an account in the trash is refused with
     * 409 `account_in_trash`.
     *
     * @param string $id
     * @param ?string $error
     * @param ?string $externalAudienceId
     * @param ?int $matchedCount
     * @param ?int $memberCount
     * @param ?bool $ok
     * @param ?int $skippedCount
     * @param ?int $uploadedCount
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsSyncsResult(string $id, ?string $error = null, ?string $externalAudienceId = null, ?int $matchedCount = null, ?int $memberCount = null, ?bool $ok = null, ?int $skippedCount = null, ?int $uploadedCount = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/audience-syncs/{id}/result'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($error)) {
            $apiParams['error'] = $error;
        }
        if (!is_null($externalAudienceId)) {
            $apiParams['external_audience_id'] = $externalAudienceId;
        }
        if (!is_null($matchedCount)) {
            $apiParams['matched_count'] = $matchedCount;
        }
        if (!is_null($memberCount)) {
            $apiParams['member_count'] = $memberCount;
        }
        if (!is_null($ok)) {
            $apiParams['ok'] = $ok;
        }
        if (!is_null($skippedCount)) {
            $apiParams['skipped_count'] = $skippedCount;
        }
        if (!is_null($uploadedCount)) {
            $apiParams['uploaded_count'] = $uploadedCount;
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
}
