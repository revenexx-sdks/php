<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ConsentManagerRecordsListAction;
use Revenexx\Enums\ConsentManagerRecordsListSurface;
use Revenexx\Enums\ConsentRecordCreateRequestAction;
use Revenexx\Enums\ConsentRecordCreateRequestSurface;

class ConsentManagerRecords extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every record, filterable by column. There is no route that edits one — an
     * update answers 405.
     *
     * @param ?string $id
     * @param ?string $consentId
     * @param ?ConsentManagerRecordsListAction $action
     * @param ?ConsentManagerRecordsListSurface $surface
     * @param ?string $policyVersionId
     * @param ?int $policyNumber
     * @param ?string $policySha256
     * @param ?string $locale
     * @param ?string $market
     * @param ?string $recordedAt
     * @param ?string $clientTs
     * @param ?string $expiresAt
     * @param ?string $userAgentClass
     * @param ?string $pagePath
     * @param ?string $contactId
     * @param ?string $createdAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerRecordsList(?string $id = null, ?string $consentId = null, ?ConsentManagerRecordsListAction $action = null, ?ConsentManagerRecordsListSurface $surface = null, ?string $policyVersionId = null, ?int $policyNumber = null, ?string $policySha256 = null, ?string $locale = null, ?string $market = null, ?string $recordedAt = null, ?string $clientTs = null, ?string $expiresAt = null, ?string $userAgentClass = null, ?string $pagePath = null, ?string $contactId = null, ?string $createdAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/records'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($consentId)) {
            Client::appendQuery($apiQuery, 'consent_id', $consentId, 'form', true, false);
        }
        if (!is_null($action)) {
            Client::appendQuery($apiQuery, 'action', $action, 'form', true, false);
        }
        if (!is_null($surface)) {
            Client::appendQuery($apiQuery, 'surface', $surface, 'form', true, false);
        }
        if (!is_null($policyVersionId)) {
            Client::appendQuery($apiQuery, 'policy_version_id', $policyVersionId, 'form', true, false);
        }
        if (!is_null($policyNumber)) {
            Client::appendQuery($apiQuery, 'policy_number', $policyNumber, 'form', true, false);
        }
        if (!is_null($policySha256)) {
            Client::appendQuery($apiQuery, 'policy_sha256', $policySha256, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($recordedAt)) {
            Client::appendQuery($apiQuery, 'recorded_at', $recordedAt, 'form', true, false);
        }
        if (!is_null($clientTs)) {
            Client::appendQuery($apiQuery, 'client_ts', $clientTs, 'form', true, false);
        }
        if (!is_null($expiresAt)) {
            Client::appendQuery($apiQuery, 'expires_at', $expiresAt, 'form', true, false);
        }
        if (!is_null($userAgentClass)) {
            Client::appendQuery($apiQuery, 'user_agent_class', $userAgentClass, 'form', true, false);
        }
        if (!is_null($pagePath)) {
            Client::appendQuery($apiQuery, 'page_path', $pagePath, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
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
     * Stores one decision under the version that was shown. Every purpose of that
     * version is stored explicitly — a consent purpose left out is denied. The
     * contact comes from the identity the gateway injected, never from the body.
     * No IP address, full user agent or query string is stored, whatever the
     * request carries. Two identical decisions in a row under one version answer
     * the existing record with 200 and `deduplicated: true`.
     *
     * @param ConsentRecordCreateRequestAction $action
     * @param string $consentId
     * @param string $locale
     * @param string $policyVersionId
     * @param ConsentRecordCreateRequestSurface $surface
     * @param string|\Revenexx\Omitted|null $clientTs
     * @param ?array $decisions
     * @param string|\Revenexx\Omitted|null $pagePath
     * @param string|\Revenexx\Omitted|null $userAgentClass
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerRecordsCreate(ConsentRecordCreateRequestAction $action, string $consentId, string $locale, string $policyVersionId, ConsentRecordCreateRequestSurface $surface, string|\Revenexx\Omitted|null $clientTs = \Revenexx\Omitted::Value, ?array $decisions = null, string|\Revenexx\Omitted|null $pagePath = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $userAgentClass = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/records'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['action'] = $action;
        if ($clientTs !== \Revenexx\Omitted::Value) {
            $apiParams['client_ts'] = $clientTs;
        }
        $apiParams['consent_id'] = $consentId;
        if (!is_null($decisions)) {
            $apiParams['decisions'] = $decisions;
        }
        $apiParams['locale'] = $locale;
        if ($pagePath !== \Revenexx\Omitted::Value) {
            $apiParams['page_path'] = $pagePath;
        }
        $apiParams['policy_version_id'] = $policyVersionId;
        $apiParams['surface'] = $surface;
        if ($userAgentClass !== \Revenexx\Omitted::Value) {
            $apiParams['user_agent_class'] = $userAgentClass;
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
     * Every record of one consent id, oldest first, each naming the version it
     * was shown under.
     *
     * @param string $consentId
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerRecordsHistory(string $consentId): array
    {
        $apiPath = str_replace(
            ['{consent_id}'],
            [\rawurlencode(Client::simpleValue($consentId, false, false))],
            '/v1/consent-manager/records/by-consent/{consent_id}'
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
     * The records received from `from` (inclusive) to `to` (exclusive), oldest
     * first, as rows and as one CSV rendering. Every row names the version and
     * hash it points to. At most 1000 rows per call; continue with `next_offset`.
     *
     * @param ?string $from
     * @param ?string $to
     * @param ?string $market
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerRecordsExport(?string $from = null, ?string $to = null, ?string $market = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/records/export'
        );

        $apiQuery = [];
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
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
     * Deletes records that ended longer ago than `proof_retention_days` (never
     * less than 365): superseded records from the time the same browser decided
     * again, the newest one from its expiry. The newest record of a browser
     * therefore stays while it is current. Previews unless `dry_run: false` is
     * sent; the daily `prune-records` schedule runs it for real. Bounded per call
     * — `has_more` says whether to call again.
     *
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerRecordsPrune(?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/records/prune'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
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
     * Granted, denied and objected counts per purpose and counts per action for
     * one market (`?market=`, else `x-revenexx-market`, else the shop) and an
     * optional period. A statistic: it carries no consent id, record id or
     * contact.
     *
     * @param ?string $market
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerRecordsSummary(?string $market = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/records/summary'
        );

        $apiQuery = [];
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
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
     * An erasure request for a signed-in contact: sets `contact_id` to null on
     * every record of that contact and changes nothing else. The proof stays,
     * because it is kept for legal claims (Art. 17 (3) e GDPR). The only mutation
     * a record ever sees.
     *
     * @param string $contactId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerRecordsUnlinkContact(string $contactId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/records/unlink-contact'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;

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
     * One record.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerRecordsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/records/{id}'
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
}
