<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\MarketingConsentsChannel;
use Revenexx\Enums\MarketingConsentsConsentEventsListKind;
use Revenexx\Enums\MarketingConsentsConsentEventsListSource;
use Revenexx\Enums\MarketingConsentsLegalBasis;
use Revenexx\Enums\MarketingConsentsImportsListLegalBasis;
use Revenexx\Enums\MarketingConsentsImportsListState;
use Revenexx\Enums\ConsentImportRequestLegalBasis;
use Revenexx\Enums\ConsentImportRequestChannel;

class MarketingConsentsEvidence extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The proof, newest last when ordered by `at`. Filter by `subscription_id`,
     * `contact_id`, `kind`, `source`. Read only — no address answers PUT or
     * DELETE.
     *
     * @param ?string $id
     * @param ?string $subscriptionId
     * @param ?string $contactId
     * @param ?string $subscriptionTypeId
     * @param ?MarketingConsentsChannel $channel
     * @param ?string $addressHash
     * @param ?MarketingConsentsConsentEventsListKind $kind
     * @param ?MarketingConsentsConsentEventsListSource $source
     * @param ?string $sourceRef
     * @param ?MarketingConsentsLegalBasis $legalBasis
     * @param ?string $consentTextId
     * @param ?string $campaignRef
     * @param ?string $pageUrl
     * @param ?string $ip
     * @param ?string $userAgent
     * @param ?string $ipTruncatedAt
     * @param ?string $at
     * @param ?string $createdAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentEventsList(?string $id = null, ?string $subscriptionId = null, ?string $contactId = null, ?string $subscriptionTypeId = null, ?MarketingConsentsChannel $channel = null, ?string $addressHash = null, ?MarketingConsentsConsentEventsListKind $kind = null, ?MarketingConsentsConsentEventsListSource $source = null, ?string $sourceRef = null, ?MarketingConsentsLegalBasis $legalBasis = null, ?string $consentTextId = null, ?string $campaignRef = null, ?string $pageUrl = null, ?string $ip = null, ?string $userAgent = null, ?string $ipTruncatedAt = null, ?string $at = null, ?string $createdAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/consent-events'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($subscriptionId)) {
            Client::appendQuery($apiQuery, 'subscription_id', $subscriptionId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($subscriptionTypeId)) {
            Client::appendQuery($apiQuery, 'subscription_type_id', $subscriptionTypeId, 'form', true, false);
        }
        if (!is_null($channel)) {
            Client::appendQuery($apiQuery, 'channel', $channel, 'form', true, false);
        }
        if (!is_null($addressHash)) {
            Client::appendQuery($apiQuery, 'address_hash', $addressHash, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($sourceRef)) {
            Client::appendQuery($apiQuery, 'source_ref', $sourceRef, 'form', true, false);
        }
        if (!is_null($legalBasis)) {
            Client::appendQuery($apiQuery, 'legal_basis', $legalBasis, 'form', true, false);
        }
        if (!is_null($consentTextId)) {
            Client::appendQuery($apiQuery, 'consent_text_id', $consentTextId, 'form', true, false);
        }
        if (!is_null($campaignRef)) {
            Client::appendQuery($apiQuery, 'campaign_ref', $campaignRef, 'form', true, false);
        }
        if (!is_null($pageUrl)) {
            Client::appendQuery($apiQuery, 'page_url', $pageUrl, 'form', true, false);
        }
        if (!is_null($ip)) {
            Client::appendQuery($apiQuery, 'ip', $ip, 'form', true, false);
        }
        if (!is_null($userAgent)) {
            Client::appendQuery($apiQuery, 'user_agent', $userAgent, 'form', true, false);
        }
        if (!is_null($ipTruncatedAt)) {
            Client::appendQuery($apiQuery, 'ip_truncated_at', $ipTruncatedAt, 'form', true, false);
        }
        if (!is_null($at)) {
            Client::appendQuery($apiQuery, 'at', $at, 'form', true, false);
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
     * One fact of the proof by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentEventsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/consent-events/{id}'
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
     * What the contact agreed to, when, where, under which wording and from which
     * IP — every subscription with its full history.
     *
     * @param string $contactId
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsContactsGet(string $contactId): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/marketing-consents/contacts/{contact_id}'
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
     * An erasure request (Art. 17 GDPR). Withdraws every open subscription first
     * (so the sequencer suppresses), then removes address, contact, IP, browser
     * and page from every row and keeps type, basis, times and the address hash
     * — so eligibility answers `erased` and an import cannot bring the address
     * back. A push consent's withdrawal is reported to the sequencer's push
     * consent register; its row keeps the `contact:<id>` address only until the
     * register confirmed it. Publishes `consents.erased` per address.
     *
     * @param string $contactId
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsContactsErase(string $contactId, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/marketing-consents/contacts/{contact_id}/erase'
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
     * The record as one document: addresses, subscriptions, events and the exact
     * wording of every consent text they point at — for a data-subject request
     * or a dispute.
     *
     * @param string $contactId
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsContactsExport(string $contactId): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/marketing-consents/contacts/{contact_id}/export'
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
     * Every list import with its basis, proof note and counts.
     *
     * @param ?string $id
     * @param ?string $subscriptionTypeId
     * @param ?MarketingConsentsChannel $channel
     * @param ?MarketingConsentsImportsListLegalBasis $legalBasis
     * @param ?string $fileRef
     * @param ?string $proofNote
     * @param ?int $rows
     * @param ?int $accepted
     * @param ?int $rejected
     * @param ?MarketingConsentsImportsListState $state
     * @param ?string $createdBy
     * @param ?string $finishedAt
     * @param ?string $createdAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsImportsList(?string $id = null, ?string $subscriptionTypeId = null, ?MarketingConsentsChannel $channel = null, ?MarketingConsentsImportsListLegalBasis $legalBasis = null, ?string $fileRef = null, ?string $proofNote = null, ?int $rows = null, ?int $accepted = null, ?int $rejected = null, ?MarketingConsentsImportsListState $state = null, ?string $createdBy = null, ?string $finishedAt = null, ?string $createdAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/imports'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($subscriptionTypeId)) {
            Client::appendQuery($apiQuery, 'subscription_type_id', $subscriptionTypeId, 'form', true, false);
        }
        if (!is_null($channel)) {
            Client::appendQuery($apiQuery, 'channel', $channel, 'form', true, false);
        }
        if (!is_null($legalBasis)) {
            Client::appendQuery($apiQuery, 'legal_basis', $legalBasis, 'form', true, false);
        }
        if (!is_null($fileRef)) {
            Client::appendQuery($apiQuery, 'file_ref', $fileRef, 'form', true, false);
        }
        if (!is_null($proofNote)) {
            Client::appendQuery($apiQuery, 'proof_note', $proofNote, 'form', true, false);
        }
        if (!is_null($rows)) {
            Client::appendQuery($apiQuery, 'rows', $rows, 'form', true, false);
        }
        if (!is_null($accepted)) {
            Client::appendQuery($apiQuery, 'accepted', $accepted, 'form', true, false);
        }
        if (!is_null($rejected)) {
            Client::appendQuery($apiQuery, 'rejected', $rejected, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($createdBy)) {
            Client::appendQuery($apiQuery, 'created_by', $createdBy, 'form', true, false);
        }
        if (!is_null($finishedAt)) {
            Client::appendQuery($apiQuery, 'finished_at', $finishedAt, 'form', true, false);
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
     * Up to 1000 rows per call. Every accepted row becomes a confirmed
     * subscription on the basis the import claims — consent_single or
     * existing_customer, never double opt-in — with an `imported` proof
     * pointing at the import. Unknown addresses become `customers` contacts
     * first. An address that withdrew or was erased is refused: an import never
     * overrules an objection.
     *
     * @param ConsentImportRequestLegalBasis $legalBasis
     * @param string $proofNote
     * @param array $rows
     * @param string $subscriptionType
     * @param ?ConsentImportRequestChannel $channel
     * @param ?string $fileRef
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsImportsCreate(ConsentImportRequestLegalBasis $legalBasis, string $proofNote, array $rows, string $subscriptionType, ?ConsentImportRequestChannel $channel = null, ?string $fileRef = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/imports'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($channel)) {
            $apiParams['channel'] = $channel;
        }
        if (!is_null($fileRef)) {
            $apiParams['file_ref'] = $fileRef;
        }
        $apiParams['legal_basis'] = $legalBasis;
        $apiParams['proof_note'] = $proofNote;
        $apiParams['rows'] = $rows;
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
     * One import with its refused rows.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsImportsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/imports/{id}'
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
     * Shortens the IP address of every consent event older than
     * `ip_retention_days` (last IPv4 octet, last 80 IPv6 bits). The event stays.
     * Bounded per call; the nightly `ip-retention` schedule runs it.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsIpRetentionRun(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/ip-retention/run'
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
     * Turns every pending subscription whose link expired into lapsed — no
     * reminder is sent — retries suppressions the sequencer did not receive,
     * and reports to the sequencer's push consent register every buyer whose push
     * change it has not confirmed or whose push state changed without a change of
     * their own (the channel switched, a type archived). Bounded per call; the
     * hourly `lapse-pending` schedule runs it.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsLapseRun(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/lapse/run'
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
     * The backfill for marketing by push: sends every buyer's push state —
     * granted while the channel is switched on and an active type offered by push
     * allows the buyer — to the sequencer's push consent register, with the
     * time of the buyer's latest consent change, whether or not it changed.
     * Idempotent: the register keeps the newer change and ignores one it holds.
     * The hourly `lapse-pending` schedule sends only what changed.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsPushRegisterRun(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/push-register/run'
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
     * An idempotent backstop for other apps' announcements: it reads the same
     * facts from their owners and acts through the same handlers, so a lost
     * announcement is caught up and one that arrived changes nothing again —
     * the sequencer's newest unsubscribe and complaint suppressions (48 h) become
     * withdrawals — rows this app wrote itself are skipped; orders placed in
     * the last three hours open the existing-customer basis; subscriptions
     * without a contact are linked to the customers contact of their address.
     * Idempotent; the hourly `sweep-events` schedule runs it.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSweepRun(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/sweep/run'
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
}
