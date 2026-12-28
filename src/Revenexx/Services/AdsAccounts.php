<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\AdAccountWritePlatform;
use Revenexx\Enums\AdAccountPatchPlatform;
use Revenexx\Enums\AccountStatusStatus;

class AdsAccounts extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every ad account, without the trash unless `trashed` asks for it. Filter
     * `?platform=`, `?status=connected`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?Trashed $trashed
     * @param ?string $id
     * @param ?string $platform
     * @param ?string $externalAccountId
     * @param ?string $name
     * @param ?string $connectionRef
     * @param ?string $status
     * @param ?string $currency
     * @param ?string $lastError
     * @param ?string $clicksTotal
     * @param ?string $conversionsTotal
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeBlockedReason
     * @param ?string $connectionSource
     * @param ?string $managerAccountId
     * @param ?string $customerTermsAccepted
     * @param ?string $problem
     * @param ?string $spendThrough
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $id = null, ?string $platform = null, ?string $externalAccountId = null, ?string $name = null, ?string $connectionRef = null, ?string $status = null, ?string $currency = null, ?string $lastError = null, ?string $clicksTotal = null, ?string $conversionsTotal = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeBlockedReason = null, ?string $connectionSource = null, ?string $managerAccountId = null, ?string $customerTermsAccepted = null, ?string $problem = null, ?string $spendThrough = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/accounts'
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
        if (!is_null($platform)) {
            Client::appendQuery($apiQuery, 'platform', $platform, 'form', true, false);
        }
        if (!is_null($externalAccountId)) {
            Client::appendQuery($apiQuery, 'external_account_id', $externalAccountId, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($connectionRef)) {
            Client::appendQuery($apiQuery, 'connection_ref', $connectionRef, 'form', true, false);
        }
        if (!is_null($connectionSource)) {
            Client::appendQuery($apiQuery, 'connection_source', $connectionSource, 'form', true, false);
        }
        if (!is_null($managerAccountId)) {
            Client::appendQuery($apiQuery, 'manager_account_id', $managerAccountId, 'form', true, false);
        }
        if (!is_null($customerTermsAccepted)) {
            Client::appendQuery($apiQuery, 'customer_terms_accepted', $customerTermsAccepted, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($lastError)) {
            Client::appendQuery($apiQuery, 'last_error', $lastError, 'form', true, false);
        }
        if (!is_null($problem)) {
            Client::appendQuery($apiQuery, 'problem', $problem, 'form', true, false);
        }
        if (!is_null($spendThrough)) {
            Client::appendQuery($apiQuery, 'spend_through', $spendThrough, 'form', true, false);
        }
        if (!is_null($clicksTotal)) {
            Client::appendQuery($apiQuery, 'clicks_total', $clicksTotal, 'form', true, false);
        }
        if (!is_null($conversionsTotal)) {
            Client::appendQuery($apiQuery, 'conversions_total', $conversionsTotal, 'form', true, false);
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
     * Adds an ad account. `platform`, `external_account_id` and `name` are
     * required, and `currency` defaults to EUR. With a `connection_ref` the
     * account starts as `connected`, without one as `disconnected`; status and
     * totals sent in the body are ignored. An account that already exists is
     * refused with 409 `account_exists`, or 409 `in_trash` when it is in the
     * trash.
     *
     * @param string $externalAccountId
     * @param string $name
     * @param AdAccountWritePlatform $platform
     * @param ?int $clicksTotal
     * @param string|\Revenexx\Omitted|null $connectionRef
     * @param ?float $conversionValueTotal
     * @param ?int $conversionsTotal
     * @param ?string $currency
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $figuresAt
     * @param ?mixed $metadata
     * @param float|\Revenexx\Omitted|null $roas
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?float $spendTotal
     * @param ?string $idempotencyKey
     * @param ?bool $customerTermsAccepted
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsCreate(string $externalAccountId, string $name, AdAccountWritePlatform $platform, ?int $clicksTotal = null, string|\Revenexx\Omitted|null $connectionRef = \Revenexx\Omitted::Value, ?float $conversionValueTotal = null, ?int $conversionsTotal = null, ?string $currency = null, mixed $externalRefs = null, string|\Revenexx\Omitted|null $figuresAt = \Revenexx\Omitted::Value, mixed $metadata = null, float|\Revenexx\Omitted|null $roas = \Revenexx\Omitted::Value, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?float $spendTotal = null, ?string $idempotencyKey = null, ?bool $customerTermsAccepted = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/accounts'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($clicksTotal)) {
            $apiParams['clicks_total'] = $clicksTotal;
        }
        if ($connectionRef !== \Revenexx\Omitted::Value) {
            $apiParams['connection_ref'] = $connectionRef;
        }
        if (!is_null($conversionValueTotal)) {
            $apiParams['conversion_value_total'] = $conversionValueTotal;
        }
        if (!is_null($conversionsTotal)) {
            $apiParams['conversions_total'] = $conversionsTotal;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($customerTermsAccepted)) {
            $apiParams['customer_terms_accepted'] = $customerTermsAccepted;
        }
        $apiParams['external_account_id'] = $externalAccountId;
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($figuresAt !== \Revenexx\Omitted::Value) {
            $apiParams['figures_at'] = $figuresAt;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        $apiParams['platform'] = $platform;
        if ($roas !== \Revenexx\Omitted::Value) {
            $apiParams['roas'] = $roas;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($spendTotal)) {
            $apiParams['spend_total'] = $spendTotal;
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
     * Every ad account in the trash is deleted for good on its own terms. One
     * that something still blocks stays in the trash and is named with its
     * reason, so a partial success says exactly what remained. Not for a
     * storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/accounts/trash/empty'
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
     * What the nightly purge does, callable by hand: every ad account in the
     * trash for longer than the tenant trash retention (90 days unless the tenant
     * set another) is deleted for good through the same rules as a second delete.
     * A blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/accounts/trash/purge'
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
     * The first DELETE moves the ad account into the trash: it stays, with
     * everything hanging off it, and counts nowhere until it is restored. Only an
     * account that never booked spend or sent a conversion goes into the trash;
     * one that did is refused (`trash_blocked`, blocker `has_history`) —
     * disconnect it instead. Its audience syncs, conversion rules and campaign
     * links stay untouched and do nothing while it is in the trash; they are
     * deleted with it for good. A DELETE on a ad account already in the trash
     * deletes it for good — refused while something still needs it, and not for
     * a storefront contact.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/accounts/{id}'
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
     * Returns one ad account with its connection state and its spend, click and
     * conversion totals. The totals are recounted by the hourly run and after a
     * spend import. An account in the trash is still returned, with `deleted_at`
     * set. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/accounts/{id}'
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
     * Changes the fields the body names; status and totals are ignored. Another
     * `platform` or `external_account_id` is refused with 400 `account_fixed`. A
     * new `connection_ref` sets the status to `connected`, or `disconnected` when
     * it is empty, and clears `last_error`; the same value leaves both as they
     * are. An account in the trash is refused with 409 `in_trash`.
     *
     * @param string $id
     * @param ?int $clicksTotal
     * @param string|\Revenexx\Omitted|null $connectionRef
     * @param ?float $conversionValueTotal
     * @param ?int $conversionsTotal
     * @param ?string $currency
     * @param ?string $externalAccountId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $figuresAt
     * @param ?mixed $metadata
     * @param ?string $name
     * @param ?AdAccountPatchPlatform $platform
     * @param float|\Revenexx\Omitted|null $roas
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?float $spendTotal
     * @param ?string $idempotencyKey
     * @param ?bool $customerTermsAccepted
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsUpdate(string $id, ?int $clicksTotal = null, string|\Revenexx\Omitted|null $connectionRef = \Revenexx\Omitted::Value, ?float $conversionValueTotal = null, ?int $conversionsTotal = null, ?string $currency = null, ?string $externalAccountId = null, mixed $externalRefs = null, string|\Revenexx\Omitted|null $figuresAt = \Revenexx\Omitted::Value, mixed $metadata = null, ?string $name = null, ?AdAccountPatchPlatform $platform = null, float|\Revenexx\Omitted|null $roas = \Revenexx\Omitted::Value, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?float $spendTotal = null, ?string $idempotencyKey = null, ?bool $customerTermsAccepted = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/accounts/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($clicksTotal)) {
            $apiParams['clicks_total'] = $clicksTotal;
        }
        if ($connectionRef !== \Revenexx\Omitted::Value) {
            $apiParams['connection_ref'] = $connectionRef;
        }
        if (!is_null($conversionValueTotal)) {
            $apiParams['conversion_value_total'] = $conversionValueTotal;
        }
        if (!is_null($conversionsTotal)) {
            $apiParams['conversions_total'] = $conversionsTotal;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($customerTermsAccepted)) {
            $apiParams['customer_terms_accepted'] = $customerTermsAccepted;
        }
        if (!is_null($externalAccountId)) {
            $apiParams['external_account_id'] = $externalAccountId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($figuresAt !== \Revenexx\Omitted::Value) {
            $apiParams['figures_at'] = $figuresAt;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($platform)) {
            $apiParams['platform'] = $platform;
        }
        if ($roas !== \Revenexx\Omitted::Value) {
            $apiParams['roas'] = $roas;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($spendTotal)) {
            $apiParams['spend_total'] = $spendTotal;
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
     * Checks that the login reaches the account and clears its problem. An
     * account a partner served is served by this app from then on, and nothing is
     * announced for it any more.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsConnect(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/accounts/{id}/connect'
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
     * Clears the trash marks on the ad account. Its parts were never touched, so
     * they come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/accounts/{id}/restore'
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
     * The first import reads 30 days, a later one the last week again. `finished`
     * is false when it needs longer than one call: the next run continues.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsImportSpend(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/accounts/{id}/spend/import'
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
     * Called by a connector workflow when a login expired or works again.
     *
     * @param string $id
     * @param AccountStatusStatus $status
     * @param ?string $error
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsAccountsStatus(string $id, AccountStatusStatus $status, ?string $error = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/accounts/{id}/status'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($error)) {
            $apiParams['error'] = $error;
        }
        $apiParams['status'] = $status;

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
