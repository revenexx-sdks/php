<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PunchoutFieldMappingImportRequestProtocol;
use Revenexx\Enums\PunchoutVocabulariesGetName;

class Punchout extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Returns punchout accounts, one page at a time, enabled or not, never with
     * their credentials. Each carries `entry_url`, the address to give the
     * external system. Columns such as `code`, `protocol`, `enabled` and
     * `external_id` filter by exact value; a key that cannot be filtered on is
     * ignored. A `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $fallbackContactId
     * @throws RevenexxException
     * @return array
     */
    public function punchoutAccountsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $fallbackContactId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/accounts'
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
        if (!is_null($fallbackContactId)) {
            Client::appendQuery($apiQuery, 'fallback_contact_id', $fallbackContactId, 'form', true, false);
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
     * Adds a punchout account; its credentials are stored and never returned.
     * `enabled` defaults to false, and creating an enabled account is refused
     * with 409 unless the tenant has switched the entry URL check off. A `code`
     * or `external_id` already in use is refused with 409. A version the protocol
     * does not have, a half-filled `classification_target` or a `frame_ancestors`
     * entry that is not an origin is refused with 400.
     *
     * @param string $channelCode
     * @param string $code
     * @param string $name
     * @param string $protocol
     * @param string|\Revenexx\Omitted|null $authStrategy
     * @param array|\Revenexx\Omitted|null $classificationTarget
     * @param string|\Revenexx\Omitted|null $credentialDomain
     * @param string|\Revenexx\Omitted|null $credentialIdentity
     * @param string|\Revenexx\Omitted|null $credentialSecret
     * @param bool|\Revenexx\Omitted|null $echoEntryParameters
     * @param bool|\Revenexx\Omitted|null $enabled
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param string|\Revenexx\Omitted|null $fallbackContactId
     * @param string|\Revenexx\Omitted|null $frameAncestors
     * @param string|\Revenexx\Omitted|null $idsCustomerName
     * @param string|\Revenexx\Omitted|null $loginToken
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $protocolVersion
     * @param string|\Revenexx\Omitted|null $purchaseMode
     * @param bool|\Revenexx\Omitted|null $secureOci
     * @param int|\Revenexx\Omitted|null $sessionTtlOverrideMinutes
     * @param string|\Revenexx\Omitted|null $sharedSecret
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $startPageUrl
     * @param string|\Revenexx\Omitted|null $unknownUserPolicy
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutAccountsCreate(string $channelCode, string $code, string $name, string $protocol, string|\Revenexx\Omitted|null $authStrategy = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $classificationTarget = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $credentialDomain = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $credentialIdentity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $credentialSecret = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $echoEntryParameters = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $enabled = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $fallbackContactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $frameAncestors = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $idsCustomerName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $loginToken = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $protocolVersion = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purchaseMode = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $secureOci = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $sessionTtlOverrideMinutes = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sharedSecret = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $startPageUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unknownUserPolicy = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/accounts'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($authStrategy !== \Revenexx\Omitted::Value) {
            $apiParams['auth_strategy'] = $authStrategy;
        }
        $apiParams['channel_code'] = $channelCode;
        if ($classificationTarget !== \Revenexx\Omitted::Value) {
            $apiParams['classification_target'] = $classificationTarget;
        }
        $apiParams['code'] = $code;
        if ($credentialDomain !== \Revenexx\Omitted::Value) {
            $apiParams['credential_domain'] = $credentialDomain;
        }
        if ($credentialIdentity !== \Revenexx\Omitted::Value) {
            $apiParams['credential_identity'] = $credentialIdentity;
        }
        if ($credentialSecret !== \Revenexx\Omitted::Value) {
            $apiParams['credential_secret'] = $credentialSecret;
        }
        if ($echoEntryParameters !== \Revenexx\Omitted::Value) {
            $apiParams['echo_entry_parameters'] = $echoEntryParameters;
        }
        if ($enabled !== \Revenexx\Omitted::Value) {
            $apiParams['enabled'] = $enabled;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($fallbackContactId !== \Revenexx\Omitted::Value) {
            $apiParams['fallback_contact_id'] = $fallbackContactId;
        }
        if ($frameAncestors !== \Revenexx\Omitted::Value) {
            $apiParams['frame_ancestors'] = $frameAncestors;
        }
        if ($idsCustomerName !== \Revenexx\Omitted::Value) {
            $apiParams['ids_customer_name'] = $idsCustomerName;
        }
        if ($loginToken !== \Revenexx\Omitted::Value) {
            $apiParams['login_token'] = $loginToken;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        $apiParams['protocol'] = $protocol;
        if ($protocolVersion !== \Revenexx\Omitted::Value) {
            $apiParams['protocol_version'] = $protocolVersion;
        }
        if ($purchaseMode !== \Revenexx\Omitted::Value) {
            $apiParams['purchase_mode'] = $purchaseMode;
        }
        if ($secureOci !== \Revenexx\Omitted::Value) {
            $apiParams['secure_oci'] = $secureOci;
        }
        if ($sessionTtlOverrideMinutes !== \Revenexx\Omitted::Value) {
            $apiParams['session_ttl_override_minutes'] = $sessionTtlOverrideMinutes;
        }
        if ($sharedSecret !== \Revenexx\Omitted::Value) {
            $apiParams['shared_secret'] = $sharedSecret;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($startPageUrl !== \Revenexx\Omitted::Value) {
            $apiParams['start_page_url'] = $startPageUrl;
        }
        if ($unknownUserPolicy !== \Revenexx\Omitted::Value) {
            $apiParams['unknown_user_policy'] = $unknownUserPolicy;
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
     * Deletes the account together with its sessions, its own field mappings and
     * its refused entries. An account with a transfer on record is refused with
     * 409; set `enabled: false` instead. An unknown id answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutAccountsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/accounts/{id}'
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
     * Returns one punchout account with its `entry_url`. Credentials are never
     * returned. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function punchoutAccountsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/accounts/{id}'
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
     * Changes the fields the body names, credentials included. Enabling a
     * disabled account is refused with 409 until its current entry URL has passed
     * the probe, unless the tenant has switched that check off. A change that
     * alters the entry URL clears the stored probe result. Invalid values are
     * refused with 400 as on create. An unknown id answers 404.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $authStrategy
     * @param ?string $channelCode
     * @param array|\Revenexx\Omitted|null $classificationTarget
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $credentialDomain
     * @param string|\Revenexx\Omitted|null $credentialIdentity
     * @param string|\Revenexx\Omitted|null $credentialSecret
     * @param bool|\Revenexx\Omitted|null $echoEntryParameters
     * @param bool|\Revenexx\Omitted|null $enabled
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param string|\Revenexx\Omitted|null $fallbackContactId
     * @param string|\Revenexx\Omitted|null $frameAncestors
     * @param string|\Revenexx\Omitted|null $idsCustomerName
     * @param string|\Revenexx\Omitted|null $loginToken
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?string $protocol
     * @param string|\Revenexx\Omitted|null $protocolVersion
     * @param string|\Revenexx\Omitted|null $purchaseMode
     * @param bool|\Revenexx\Omitted|null $secureOci
     * @param int|\Revenexx\Omitted|null $sessionTtlOverrideMinutes
     * @param string|\Revenexx\Omitted|null $sharedSecret
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $startPageUrl
     * @param string|\Revenexx\Omitted|null $unknownUserPolicy
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutAccountsUpdate(string $id, string|\Revenexx\Omitted|null $authStrategy = \Revenexx\Omitted::Value, ?string $channelCode = null, array|\Revenexx\Omitted|null $classificationTarget = \Revenexx\Omitted::Value, ?string $code = null, string|\Revenexx\Omitted|null $credentialDomain = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $credentialIdentity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $credentialSecret = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $echoEntryParameters = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $enabled = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $fallbackContactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $frameAncestors = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $idsCustomerName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $loginToken = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?string $protocol = null, string|\Revenexx\Omitted|null $protocolVersion = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purchaseMode = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $secureOci = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $sessionTtlOverrideMinutes = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sharedSecret = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $startPageUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unknownUserPolicy = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/accounts/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($authStrategy !== \Revenexx\Omitted::Value) {
            $apiParams['auth_strategy'] = $authStrategy;
        }
        if (!is_null($channelCode)) {
            $apiParams['channel_code'] = $channelCode;
        }
        if ($classificationTarget !== \Revenexx\Omitted::Value) {
            $apiParams['classification_target'] = $classificationTarget;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($credentialDomain !== \Revenexx\Omitted::Value) {
            $apiParams['credential_domain'] = $credentialDomain;
        }
        if ($credentialIdentity !== \Revenexx\Omitted::Value) {
            $apiParams['credential_identity'] = $credentialIdentity;
        }
        if ($credentialSecret !== \Revenexx\Omitted::Value) {
            $apiParams['credential_secret'] = $credentialSecret;
        }
        if ($echoEntryParameters !== \Revenexx\Omitted::Value) {
            $apiParams['echo_entry_parameters'] = $echoEntryParameters;
        }
        if ($enabled !== \Revenexx\Omitted::Value) {
            $apiParams['enabled'] = $enabled;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($fallbackContactId !== \Revenexx\Omitted::Value) {
            $apiParams['fallback_contact_id'] = $fallbackContactId;
        }
        if ($frameAncestors !== \Revenexx\Omitted::Value) {
            $apiParams['frame_ancestors'] = $frameAncestors;
        }
        if ($idsCustomerName !== \Revenexx\Omitted::Value) {
            $apiParams['ids_customer_name'] = $idsCustomerName;
        }
        if ($loginToken !== \Revenexx\Omitted::Value) {
            $apiParams['login_token'] = $loginToken;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($protocol)) {
            $apiParams['protocol'] = $protocol;
        }
        if ($protocolVersion !== \Revenexx\Omitted::Value) {
            $apiParams['protocol_version'] = $protocolVersion;
        }
        if ($purchaseMode !== \Revenexx\Omitted::Value) {
            $apiParams['purchase_mode'] = $purchaseMode;
        }
        if ($secureOci !== \Revenexx\Omitted::Value) {
            $apiParams['secure_oci'] = $secureOci;
        }
        if ($sessionTtlOverrideMinutes !== \Revenexx\Omitted::Value) {
            $apiParams['session_ttl_override_minutes'] = $sessionTtlOverrideMinutes;
        }
        if ($sharedSecret !== \Revenexx\Omitted::Value) {
            $apiParams['shared_secret'] = $sharedSecret;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($startPageUrl !== \Revenexx\Omitted::Value) {
            $apiParams['start_page_url'] = $startPageUrl;
        }
        if ($unknownUserPolicy !== \Revenexx\Omitted::Value) {
            $apiParams['unknown_user_policy'] = $unknownUserPolicy;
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
     * What a buyer's system would receive, before a buyer is in the shop: the
     * account's mappings run over a cart that exists, through the same production
     * code a real hand-back runs, and the field set or the document that comes
     * out. Writes nothing — no visit, no transfer, no correlation key kept —
     * and posts nothing. `mapping` says which mappings produced nothing and why,
     * because a field the document deliberately leaves out reads exactly like one
     * whose source resolved to nothing and only one of the two is a fault.
     *
     * @param string $id
     * @param string $cartId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutAccountsPreview(string $id, string $cartId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/accounts/{id}/preview'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['cart_id'] = $cartId;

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
     * Punchout entry is served on the tenant's own storefront host and never by
     * this app (adr/ADR-0002), so whether an account is reachable is a fact about
     * somebody else's runtime — a per-DOMAIN fact, which no install-time check
     * can see. The probe calls the account's own public entry address, carrying a
     * single-use token this app's entry route echoes back, and records what it
     * found: reachable, not_found, not_entry, wrong_host, tls, timeout,
     * unreachable, unconfigured. Only the echo counts as reachable — a
     * storefront that answers 200 with its own page for every unknown path is
     * exactly the setup this exists to catch. The outcome, the address it was
     * taken on and what came back are answered and kept on the account. Changing
     * the entry URL retires the finding.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutAccountsProbe(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/accounts/{id}/probe'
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
     * The operator's way to tell "the ERP is configured wrong" from "we are
     * broken", with no procurement system in the loop. Builds the entry call this
     * account would receive — its own credentials, in the transport its
     * standard uses — hands it to the same adapter an ERP reaches, and answers
     * the status, the headers and the body the storefront would have written out,
     * rather than a summary of them. It leaves nothing that acts: an entry call
     * opens a visit, so the visit it opened is marked as the tester's and revoked
     * before the answer goes back, its refusals do not count against the
     * credential throttle, and it sends no action that imports a cart. It creates
     * no cart and records no transfer.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutAccountsTest(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/accounts/{id}/test'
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
     * Adds the shipped field mappings the tenant is missing, for all three
     * protocols. A tenant-wide mapping with the same scope and target is left as
     * it is, switched off or not. Some older mappings are also moved to current
     * sources. It runs on install and upgrade too, and is safe to repeat.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutDefaults(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/defaults'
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
     * Returns the refused entry calls and claims, with the reason the external
     * system is not told. The app writes them; callers only read. Every column
     * doubles as an exact-match query filter; an unknown query key is refused
     * with 400 `unknown_filter`. A `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function punchoutEntryRefusalsList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/entry-refusals'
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
     * cXML PunchOutSetupRequest for the account named in the path. The answer
     * must be the PunchOutSetupResponse itself, in the same HTTP response —
     * which is the whole reason ADR-0002 exists. What authenticates is
     * Sender/Credential, not From: in the usual shape a network hub has already
     * verified the buyer and presents its OWN credential (§5.3.2.2). Direct
     * PunchOut (§5.7) authenticates by MAC or client certificate and is not
     * supported. A requisition is reopened with operation — create, edit and
     * inspect are served, with the ERP sending the lines back in the request and
     * inspect recorded as view-only; source is not. Reached from the tenant's
     * storefront host, never from this app's own URL and never as a public
     * gateway route — see adr/ADR-0002. The storefront pass-through forwards
     * the ERP's request as the envelope above and returns this answer unchanged.
     *
     * @param string $accountCode
     * @param string $method
     * @param ?string $bodyB64
     * @param ?string $clientIp
     * @param ?string $contentType
     * @param ?array $headers
     * @param ?array $query
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutEntryCxml(string $accountCode, string $method, ?string $bodyB64 = null, ?string $clientIp = null, ?string $contentType = null, ?array $headers = null, ?array $query = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{account_code}'],
            [\rawurlencode(Client::simpleValue($accountCode, false, false))],
            '/v1/punchout/entry/cxml/{account_code}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($bodyB64)) {
            $apiParams['body_b64'] = $bodyB64;
        }
        if (!is_null($clientIp)) {
            $apiParams['client_ip'] = $clientIp;
        }
        if (!is_null($contentType)) {
            $apiParams['content_type'] = $contentType;
        }
        if (!is_null($headers)) {
            $apiParams['headers'] = $headers;
        }
        $apiParams['method'] = $method;
        if (!is_null($query)) {
            $apiParams['query'] = $query;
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
     * IDS entry on one shared endpoint: the account is resolved from name_kunde
     * in the body and authenticated with pw_kunde, plus kndnr where the tenant
     * requires it or the call sends it — what LI answers is what is enforced.
     * POST-only with multipart/form-data — the standard rules GET out because a
     * cart does not fit in a query string (§5.1a) — and parameter names are
     * lower-case single words. WKE (shop), ADL (one article), AS (a search) and
     * WKS (a cart sent in, which always becomes a NEW cart) authenticate; LI and
     * SV are answered BEFORE authentication, because the standard sends only the
     * action code with them and they are what makes setup self-service. HLS, the
     * heating-label list, is refused as not implemented rather than falling
     * through to "come in and shop". Reached from the tenant's storefront host,
     * never from this app's own URL and never as a public gateway route — see
     * adr/ADR-0002. The storefront pass-through forwards the ERP's request as the
     * envelope above and returns this answer unchanged.
     *
     * @param string $method
     * @param ?string $bodyB64
     * @param ?string $clientIp
     * @param ?string $contentType
     * @param ?array $headers
     * @param ?array $query
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutEntryIds(string $method, ?string $bodyB64 = null, ?string $clientIp = null, ?string $contentType = null, ?array $headers = null, ?array $query = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/entry/ids'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($bodyB64)) {
            $apiParams['body_b64'] = $bodyB64;
        }
        if (!is_null($clientIp)) {
            $apiParams['client_ip'] = $clientIp;
        }
        if (!is_null($contentType)) {
            $apiParams['content_type'] = $contentType;
        }
        if (!is_null($headers)) {
            $apiParams['headers'] = $headers;
        }
        $apiParams['method'] = $method;
        if (!is_null($query)) {
            $apiParams['query'] = $query;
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
     * OCI entry for the account named in the path — V8's externalIdentifier, so
     * an existing ERP configuration migrates unchanged. Answers a 302 to the
     * account's start page carrying the session handle, and nothing else: no
     * credential and no sign-in secret ride in a redirect. FUNCTION is a closed
     * upper-case set and only its ABSENCE means "let the buyer shop"; the Level 2
     * functions (DETAIL, VALIDATE, SOURCING, BACKGROUND_SEARCH, DOWNLOADJSON,
     * DETAILADD, QUANTITYCHECK) answer 501 naming the one asked for, and an
     * undefined one a 400 — neither counts against the credential throttle.
     * This address also carries Secure OCI's two backend legs, INITIALIZE and
     * RETRIEVEOCI, where the cart is FETCHED rather than posted. Reached from the
     * tenant's storefront host, never from this app's own URL and never as a
     * public gateway route — see adr/ADR-0002. The storefront pass-through
     * forwards the ERP's request as the envelope above and returns this answer
     * unchanged.
     *
     * @param string $accountCode
     * @param string $method
     * @param ?string $bodyB64
     * @param ?string $clientIp
     * @param ?string $contentType
     * @param ?array $headers
     * @param ?array $query
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutEntryOci(string $accountCode, string $method, ?string $bodyB64 = null, ?string $clientIp = null, ?string $contentType = null, ?array $headers = null, ?array $query = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{account_code}'],
            [\rawurlencode(Client::simpleValue($accountCode, false, false))],
            '/v1/punchout/entry/oci/{account_code}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($bodyB64)) {
            $apiParams['body_b64'] = $bodyB64;
        }
        if (!is_null($clientIp)) {
            $apiParams['client_ip'] = $clientIp;
        }
        if (!is_null($contentType)) {
            $apiParams['content_type'] = $contentType;
        }
        if (!is_null($headers)) {
            $apiParams['headers'] = $headers;
        }
        $apiParams['method'] = $method;
        if (!is_null($query)) {
            $apiParams['query'] = $query;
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
     * Returns field mappings, one page at a time, both the tenant-wide ones and
     * those of single accounts. Every column doubles as an exact-match query
     * filter; an unknown query key is refused with 400 `unknown_filter`. A
     * `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function punchoutFieldMappingsList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/field-mappings'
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
     * Adds a mapping that fills one field of the hand-back. Without `account_id`
     * it applies to every account of the protocol; with one, it replaces the
     * tenant-wide mapping of the same scope and target for that account. A
     * `target_kind` the protocol cannot serve is refused with 400. A second
     * mapping for the same account, protocol, document, scope and target is
     * refused with 409.
     *
     * @param string $protocol
     * @param string $source
     * @param string $target
     * @param string $targetKind
     * @param ?string $accountId
     * @param ?string $document
     * @param ?string $emit
     * @param ?bool $enabled
     * @param ?array $mutators
     * @param ?int $position
     * @param ?string $scope
     * @param ?array $sourceConfig
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutFieldMappingsCreate(string $protocol, string $source, string $target, string $targetKind, ?string $accountId = null, ?string $document = null, ?string $emit = null, ?bool $enabled = null, ?array $mutators = null, ?int $position = null, ?string $scope = null, ?array $sourceConfig = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/field-mappings'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($accountId)) {
            $apiParams['account_id'] = $accountId;
        }
        if (!is_null($document)) {
            $apiParams['document'] = $document;
        }
        if (!is_null($emit)) {
            $apiParams['emit'] = $emit;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($mutators)) {
            $apiParams['mutators'] = $mutators;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['protocol'] = $protocol;
        if (!is_null($scope)) {
            $apiParams['scope'] = $scope;
        }
        $apiParams['source'] = $source;
        if (!is_null($sourceConfig)) {
            $apiParams['source_config'] = $sourceConfig;
        }
        $apiParams['target'] = $target;
        $apiParams['target_kind'] = $targetKind;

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
     * The inverse of the import, and what makes a configuration reviewable and
     * restorable outside the editor — and diffable against the installation it
     * came from. Not a perfect inverse, and it says so: a mapping whose source
     * the old platform has no driver for is left out and named in `dropped`.
     *
     * @param string $accountId
     * @throws RevenexxException
     * @return array
     */
    public function punchoutFieldMappingsExport(string $accountId): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/field-mappings/export'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'account_id', $accountId, 'form', true, false);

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
     * Takes a V8 `field_mapping` — the whole column, one protocol's sub-object,
     * or what V8's own export action writes — and records it as mappings for
     * one account. Idempotent on the record's own key (protocol, document, scope,
     * target): re-importing a corrected configuration corrects the rows rather
     * than adding beside them, which is what makes a migration rehearsable. A
     * rule this vocabulary cannot express is NEVER stored and comes back in
     * `refused` with the target it filled, the type it named and why; `skipped`
     * names a group the old platform itself never read.
     *
     * @param string $accountId
     * @param array $configuration
     * @param ?PunchoutFieldMappingImportRequestProtocol $protocol
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutFieldMappingsImport(string $accountId, array $configuration, ?PunchoutFieldMappingImportRequestProtocol $protocol = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/field-mappings/import'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['account_id'] = $accountId;
        $apiParams['configuration'] = $configuration;
        if (!is_null($protocol)) {
            $apiParams['protocol'] = $protocol;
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
     * Removes the mapping for good. A deleted shipped default comes back the next
     * time the defaults are seeded, so set `enabled: false` to switch one off. An
     * unknown id answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutFieldMappingsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/field-mappings/{id}'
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
     * Returns one field mapping with its target, source and mutators. An unknown
     * id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function punchoutFieldMappingsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/field-mappings/{id}'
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
     * Changes the fields the body names. The mapping that results must still be
     * one its protocol can serve (400). An unknown id answers 404.
     *
     * @param string $id
     * @param ?string $accountId
     * @param ?string $document
     * @param ?string $emit
     * @param ?bool $enabled
     * @param ?array $mutators
     * @param ?int $position
     * @param ?string $protocol
     * @param ?string $scope
     * @param ?string $source
     * @param ?array $sourceConfig
     * @param ?string $target
     * @param ?string $targetKind
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutFieldMappingsUpdate(string $id, ?string $accountId = null, ?string $document = null, ?string $emit = null, ?bool $enabled = null, ?array $mutators = null, ?int $position = null, ?string $protocol = null, ?string $scope = null, ?string $source = null, ?array $sourceConfig = null, ?string $target = null, ?string $targetKind = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/field-mappings/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($accountId)) {
            $apiParams['account_id'] = $accountId;
        }
        if (!is_null($document)) {
            $apiParams['document'] = $document;
        }
        if (!is_null($emit)) {
            $apiParams['emit'] = $emit;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($mutators)) {
            $apiParams['mutators'] = $mutators;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($protocol)) {
            $apiParams['protocol'] = $protocol;
        }
        if (!is_null($scope)) {
            $apiParams['scope'] = $scope;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if (!is_null($sourceConfig)) {
            $apiParams['source_config'] = $sourceConfig;
        }
        if (!is_null($target)) {
            $apiParams['target'] = $target;
        }
        if (!is_null($targetKind)) {
            $apiParams['target_kind'] = $targetKind;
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
     * Returns punchout sessions, one page at a time, test visits included. Open
     * sessions that have run out are marked `expired` before the list is read.
     * Every column doubles as an exact-match query filter, and other query keys
     * are ignored. A `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function punchoutSessionsList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/sessions'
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
     * Opens a session by hand for an account, without the checks an entry call
     * makes. An `account_id` that names no account is refused with 400. The
     * session always starts as `open` and takes its `purchase_mode` from the
     * account.
     *
     * @param string $accountId
     * @param string $channelCode
     * @param string $expiresAt
     * @param string $protocol
     * @param string $psid
     * @param ?string $cartId
     * @param ?string $claimedAt
     * @param ?string $closedReason
     * @param ?string $contactId
     * @param ?string $correlationKey
     * @param ?string $entryAction
     * @param ?array $entryIntent
     * @param ?array $entryPayload
     * @param ?string $externalUserId
     * @param ?string $orderId
     * @param ?string $orderNumber
     * @param ?string $orderStatus
     * @param ?string $orderedAt
     * @param ?string $organizationId
     * @param ?string $origin
     * @param ?string $purchaseMode
     * @param ?string $returnMethod
     * @param ?string $returnUrl
     * @param ?string $secureSessionId
     * @param ?string $secureSessionUsedAt
     * @param ?string $secureTransmissionId
     * @param ?string $status
     * @param ?string $transferredAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutSessionsCreate(string $accountId, string $channelCode, string $expiresAt, string $protocol, string $psid, ?string $cartId = null, ?string $claimedAt = null, ?string $closedReason = null, ?string $contactId = null, ?string $correlationKey = null, ?string $entryAction = null, ?array $entryIntent = null, ?array $entryPayload = null, ?string $externalUserId = null, ?string $orderId = null, ?string $orderNumber = null, ?string $orderStatus = null, ?string $orderedAt = null, ?string $organizationId = null, ?string $origin = null, ?string $purchaseMode = null, ?string $returnMethod = null, ?string $returnUrl = null, ?string $secureSessionId = null, ?string $secureSessionUsedAt = null, ?string $secureTransmissionId = null, ?string $status = null, ?string $transferredAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/sessions'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['account_id'] = $accountId;
        if (!is_null($cartId)) {
            $apiParams['cart_id'] = $cartId;
        }
        $apiParams['channel_code'] = $channelCode;
        if (!is_null($claimedAt)) {
            $apiParams['claimed_at'] = $claimedAt;
        }
        if (!is_null($closedReason)) {
            $apiParams['closed_reason'] = $closedReason;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($correlationKey)) {
            $apiParams['correlation_key'] = $correlationKey;
        }
        if (!is_null($entryAction)) {
            $apiParams['entry_action'] = $entryAction;
        }
        if (!is_null($entryIntent)) {
            $apiParams['entry_intent'] = $entryIntent;
        }
        if (!is_null($entryPayload)) {
            $apiParams['entry_payload'] = $entryPayload;
        }
        $apiParams['expires_at'] = $expiresAt;
        if (!is_null($externalUserId)) {
            $apiParams['external_user_id'] = $externalUserId;
        }
        if (!is_null($orderId)) {
            $apiParams['order_id'] = $orderId;
        }
        if (!is_null($orderNumber)) {
            $apiParams['order_number'] = $orderNumber;
        }
        if (!is_null($orderStatus)) {
            $apiParams['order_status'] = $orderStatus;
        }
        if (!is_null($orderedAt)) {
            $apiParams['ordered_at'] = $orderedAt;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($origin)) {
            $apiParams['origin'] = $origin;
        }
        $apiParams['protocol'] = $protocol;
        $apiParams['psid'] = $psid;
        if (!is_null($purchaseMode)) {
            $apiParams['purchase_mode'] = $purchaseMode;
        }
        if (!is_null($returnMethod)) {
            $apiParams['return_method'] = $returnMethod;
        }
        if (!is_null($returnUrl)) {
            $apiParams['return_url'] = $returnUrl;
        }
        if (!is_null($secureSessionId)) {
            $apiParams['secure_session_id'] = $secureSessionId;
        }
        if (!is_null($secureSessionUsedAt)) {
            $apiParams['secure_session_used_at'] = $secureSessionUsedAt;
        }
        if (!is_null($secureTransmissionId)) {
            $apiParams['secure_transmission_id'] = $secureTransmissionId;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if (!is_null($transferredAt)) {
            $apiParams['transferred_at'] = $transferredAt;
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
     * Removes the session for good. A session with a transfer on record is
     * refused with 409. To end a visit and keep its record, set `status` to
     * `revoked` instead. An unknown id answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutSessionsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/sessions/{id}'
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
     * Returns one session by its id. An open session past `expires_at` is marked
     * `expired` first. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function punchoutSessionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/sessions/{id}'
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
     * Changes an `open` session; one that is closed or has run out is refused
     * with 409. Setting `status` to `transferred`, `expired` or `revoked` closes
     * it for good. `ordered` is refused with 400, because only POST
     * /punchout/sessions/{psid}/ordered records an order. An unknown id answers
     * 404.
     *
     * @param string $id
     * @param ?string $accountId
     * @param ?string $cartId
     * @param ?string $channelCode
     * @param ?string $claimedAt
     * @param ?string $closedReason
     * @param ?string $contactId
     * @param ?string $correlationKey
     * @param ?string $entryAction
     * @param ?array $entryIntent
     * @param ?array $entryPayload
     * @param ?string $expiresAt
     * @param ?string $externalUserId
     * @param ?string $orderId
     * @param ?string $orderNumber
     * @param ?string $orderStatus
     * @param ?string $orderedAt
     * @param ?string $organizationId
     * @param ?string $origin
     * @param ?string $protocol
     * @param ?string $psid
     * @param ?string $purchaseMode
     * @param ?string $returnMethod
     * @param ?string $returnUrl
     * @param ?string $secureSessionId
     * @param ?string $secureSessionUsedAt
     * @param ?string $secureTransmissionId
     * @param ?string $status
     * @param ?string $transferredAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutSessionsUpdate(string $id, ?string $accountId = null, ?string $cartId = null, ?string $channelCode = null, ?string $claimedAt = null, ?string $closedReason = null, ?string $contactId = null, ?string $correlationKey = null, ?string $entryAction = null, ?array $entryIntent = null, ?array $entryPayload = null, ?string $expiresAt = null, ?string $externalUserId = null, ?string $orderId = null, ?string $orderNumber = null, ?string $orderStatus = null, ?string $orderedAt = null, ?string $organizationId = null, ?string $origin = null, ?string $protocol = null, ?string $psid = null, ?string $purchaseMode = null, ?string $returnMethod = null, ?string $returnUrl = null, ?string $secureSessionId = null, ?string $secureSessionUsedAt = null, ?string $secureTransmissionId = null, ?string $status = null, ?string $transferredAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/sessions/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($accountId)) {
            $apiParams['account_id'] = $accountId;
        }
        if (!is_null($cartId)) {
            $apiParams['cart_id'] = $cartId;
        }
        if (!is_null($channelCode)) {
            $apiParams['channel_code'] = $channelCode;
        }
        if (!is_null($claimedAt)) {
            $apiParams['claimed_at'] = $claimedAt;
        }
        if (!is_null($closedReason)) {
            $apiParams['closed_reason'] = $closedReason;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($correlationKey)) {
            $apiParams['correlation_key'] = $correlationKey;
        }
        if (!is_null($entryAction)) {
            $apiParams['entry_action'] = $entryAction;
        }
        if (!is_null($entryIntent)) {
            $apiParams['entry_intent'] = $entryIntent;
        }
        if (!is_null($entryPayload)) {
            $apiParams['entry_payload'] = $entryPayload;
        }
        if (!is_null($expiresAt)) {
            $apiParams['expires_at'] = $expiresAt;
        }
        if (!is_null($externalUserId)) {
            $apiParams['external_user_id'] = $externalUserId;
        }
        if (!is_null($orderId)) {
            $apiParams['order_id'] = $orderId;
        }
        if (!is_null($orderNumber)) {
            $apiParams['order_number'] = $orderNumber;
        }
        if (!is_null($orderStatus)) {
            $apiParams['order_status'] = $orderStatus;
        }
        if (!is_null($orderedAt)) {
            $apiParams['ordered_at'] = $orderedAt;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($origin)) {
            $apiParams['origin'] = $origin;
        }
        if (!is_null($protocol)) {
            $apiParams['protocol'] = $protocol;
        }
        if (!is_null($psid)) {
            $apiParams['psid'] = $psid;
        }
        if (!is_null($purchaseMode)) {
            $apiParams['purchase_mode'] = $purchaseMode;
        }
        if (!is_null($returnMethod)) {
            $apiParams['return_method'] = $returnMethod;
        }
        if (!is_null($returnUrl)) {
            $apiParams['return_url'] = $returnUrl;
        }
        if (!is_null($secureSessionId)) {
            $apiParams['secure_session_id'] = $secureSessionId;
        }
        if (!is_null($secureSessionUsedAt)) {
            $apiParams['secure_session_used_at'] = $secureSessionUsedAt;
        }
        if (!is_null($secureTransmissionId)) {
            $apiParams['secure_transmission_id'] = $secureTransmissionId;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if (!is_null($transferredAt)) {
            $apiParams['transferred_at'] = $transferredAt;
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
     * The start of a punchout visit in the shop. Resolves the buyer the external
     * system named to an ordinary contact — the named one, else the account's
     * fallback contact, else whatever the account's policy for an unknown name
     * says — gives the visit a cart of its own if it brought none (a new, empty
     * one, owned by the visit's handle rather than by the contact, because one
     * contact may carry several ERP users' visits at once), asks the app that
     * owns buyer authentication to sign that contact in, and answers the secret
     * together with the channel, the action and that cart. The secret is
     * single-use and short-lived: redeem it server-side, and keep it out of a
     * redirect URL, a browser history and a Referer. Answered exactly ONCE —
     * the handle travelled through the external system in the clear. A second
     * claim, an expired or revoked visit, one already handed back and a handle
     * nobody minted all get the same answer, deliberately.
     *
     * @param string $psid
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutSessionsClaim(string $psid, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{psid}'],
            [\rawurlencode(Client::simpleValue($psid, false, false))],
            '/v1/punchout/sessions/{psid}/claim'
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
     * The other way an IDS visit ends, for an account whose purchase mode is
     * order: the buyer checked out in the shop, and the order is an ORDINARY
     * order placed through the ordinary checkout. Call it after the checkout.
     * This app believes the orders app, not the caller: it reads the order the
     * visit's cart became, records its id, number and status on the visit and
     * closes it as ordered. An order awaiting the buyer organisation's approval
     * counts — the cart is converted either way — and a later decline changes
     * nothing here. A visit that ran out while the buyer checked out is still
     * closed as ordered when the order was created before it ran out. A retried
     * call answers the visit as it was closed.
     *
     * @param string $psid
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutSessionsOrdered(string $psid, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{psid}'],
            [\rawurlencode(Client::simpleValue($psid, false, false))],
            '/v1/punchout/sessions/{psid}/ordered'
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
     * The end of a punchout visit. Answers where the cart goes, by which method
     * and encoding, and the mapped fields to submit — one shape for all three
     * protocols, whether that means dozens of named fields (OCI) or one field
     * holding a whole document (cXML, IDS). The payload is ANSWERED, never posted
     * from here: a request from this app carries none of the buyer's ERP session,
     * and the protocols that expect a browser form post would reject it even if
     * it did. Records a transfer with its normalised lines and the exact payload,
     * mints a correlation key into that payload so an order arriving weeks later
     * can be matched to it, and closes the visit as transferred. Creates NO order
     * and reserves NO stock — the procurement system has decided nothing. On an
     * IDS account whose purchase mode is order_and_transfer the cart was already
     * ordered through the ordinary checkout: the hand-back requires that order,
     * reads it from the orders app, names it in the document (RueckgabeKZ,
     * OrderConfNo) and on the transfer, and closes the visit as transferred. A
     * retried call answers the same payload and records no second transfer; a
     * visit that expired or was revoked is refused, with the same answer a handle
     * that never existed gets.
     *
     * @param string $psid
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutSessionsReturn(string $psid, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{psid}'],
            [\rawurlencode(Client::simpleValue($psid, false, false))],
            '/v1/punchout/sessions/{psid}/return'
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
     * The steps are the ones cockpit.json declares under setup.steps: the shipped
     * field mappings and the first punchout account. Each is done when its table
     * holds a row, so none is marked by hand.
     *
     * @throws RevenexxException
     * @return array
     */
    public function punchoutSetupGet(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/setup'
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
     * Returns lines of transfers, one page at a time. Filter by `transfer_id` for
     * the lines of one transfer. Every column doubles as an exact-match query
     * filter; an unknown query key is refused with 400 `unknown_filter`. A
     * `limit` above 200 is read as 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function punchoutTransferItemsList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/transfer-items'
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
     * Records one line on a transfer. The transfer must exist and `quantity` must
     * be greater than 0 (400). The transfer's totals are not calculated again,
     * and a line cannot be changed or removed afterwards.
     *
     * @param string $name
     * @param float $quantity
     * @param string $transferId
     * @param ?string $currency
     * @param ?string $externalRef
     * @param ?float $lineGross
     * @param ?float $lineNet
     * @param ?array $metadata
     * @param ?int $position
     * @param ?string $productId
     * @param ?string $sku
     * @param ?float $taxRate
     * @param ?string $unit
     * @param ?float $unitPrice
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutTransferItemsCreate(string $name, float $quantity, string $transferId, ?string $currency = null, ?string $externalRef = null, ?float $lineGross = null, ?float $lineNet = null, ?array $metadata = null, ?int $position = null, ?string $productId = null, ?string $sku = null, ?float $taxRate = null, ?string $unit = null, ?float $unitPrice = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/transfer-items'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($externalRef)) {
            $apiParams['external_ref'] = $externalRef;
        }
        if (!is_null($lineGross)) {
            $apiParams['line_gross'] = $lineGross;
        }
        if (!is_null($lineNet)) {
            $apiParams['line_net'] = $lineNet;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($productId)) {
            $apiParams['product_id'] = $productId;
        }
        $apiParams['quantity'] = $quantity;
        if (!is_null($sku)) {
            $apiParams['sku'] = $sku;
        }
        if (!is_null($taxRate)) {
            $apiParams['tax_rate'] = $taxRate;
        }
        $apiParams['transfer_id'] = $transferId;
        if (!is_null($unit)) {
            $apiParams['unit'] = $unit;
        }
        if (!is_null($unitPrice)) {
            $apiParams['unit_price'] = $unitPrice;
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
     * Returns one transfer line with its quantity, prices and tax rate. An
     * unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function punchoutTransferItemsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/transfer-items/{id}'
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
     * Returns the records of carts handed back to external systems, one page at a
     * time. Every column doubles as an exact-match query filter; an unknown query
     * key is refused with 400 `unknown_filter`. A `limit` above 200 is read as
     * 200.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function punchoutTransfersList(?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/transfers'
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
     * Records a transfer by hand; nothing is handed back and no session is
     * closed. The hand-back call records its own. `session_id` and `account_id`
     * must exist (400), and a `correlation_key` or `external_id` already in use
     * is refused with 409.
     *
     * @param string $accountId
     * @param string $correlationKey
     * @param string $protocol
     * @param string $sessionId
     * @param ?string $cartId
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?int $itemCount
     * @param ?string $matchedAt
     * @param ?string $matchedOrderId
     * @param ?string $organizationId
     * @param ?array $payload
     * @param ?array $problems
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $targetUrl
     * @param ?float $totalGross
     * @param ?float $totalNet
     * @param ?string $transferredAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutTransfersCreate(string $accountId, string $correlationKey, string $protocol, string $sessionId, ?string $cartId = null, ?string $contactId = null, ?string $currency = null, ?string $externalId = null, ?array $externalRefs = null, ?int $itemCount = null, ?string $matchedAt = null, ?string $matchedOrderId = null, ?string $organizationId = null, ?array $payload = null, ?array $problems = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $targetUrl = null, ?float $totalGross = null, ?float $totalNet = null, ?string $transferredAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/transfers'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['account_id'] = $accountId;
        if (!is_null($cartId)) {
            $apiParams['cart_id'] = $cartId;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        $apiParams['correlation_key'] = $correlationKey;
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($itemCount)) {
            $apiParams['item_count'] = $itemCount;
        }
        if (!is_null($matchedAt)) {
            $apiParams['matched_at'] = $matchedAt;
        }
        if (!is_null($matchedOrderId)) {
            $apiParams['matched_order_id'] = $matchedOrderId;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($payload)) {
            $apiParams['payload'] = $payload;
        }
        if (!is_null($problems)) {
            $apiParams['problems'] = $problems;
        }
        $apiParams['protocol'] = $protocol;
        $apiParams['session_id'] = $sessionId;
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if (!is_null($sourceSyncedAt)) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($targetUrl)) {
            $apiParams['target_url'] = $targetUrl;
        }
        if (!is_null($totalGross)) {
            $apiParams['total_gross'] = $totalGross;
        }
        if (!is_null($totalNet)) {
            $apiParams['total_net'] = $totalNet;
        }
        if (!is_null($transferredAt)) {
            $apiParams['transferred_at'] = $transferredAt;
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
     * Returns one transfer with its correlation key, totals, payload and any
     * missing fields. Its lines are listed separately, filtered by `transfer_id`.
     * An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function punchoutTransfersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/transfers/{id}'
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
     * Changes the fields the body names, for example the receiving system's
     * `external_id` or a matched order. An `external_id` or `correlation_key`
     * already in use is refused with 409. An unknown id answers 404.
     *
     * @param string $id
     * @param ?string $accountId
     * @param ?string $cartId
     * @param ?string $contactId
     * @param ?string $correlationKey
     * @param ?string $currency
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?int $itemCount
     * @param ?string $matchedAt
     * @param ?string $matchedOrderId
     * @param ?string $organizationId
     * @param ?array $payload
     * @param ?array $problems
     * @param ?string $protocol
     * @param ?string $sessionId
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $targetUrl
     * @param ?float $totalGross
     * @param ?float $totalNet
     * @param ?string $transferredAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function punchoutTransfersUpdate(string $id, ?string $accountId = null, ?string $cartId = null, ?string $contactId = null, ?string $correlationKey = null, ?string $currency = null, ?string $externalId = null, ?array $externalRefs = null, ?int $itemCount = null, ?string $matchedAt = null, ?string $matchedOrderId = null, ?string $organizationId = null, ?array $payload = null, ?array $problems = null, ?string $protocol = null, ?string $sessionId = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $targetUrl = null, ?float $totalGross = null, ?float $totalNet = null, ?string $transferredAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/punchout/transfers/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($accountId)) {
            $apiParams['account_id'] = $accountId;
        }
        if (!is_null($cartId)) {
            $apiParams['cart_id'] = $cartId;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($correlationKey)) {
            $apiParams['correlation_key'] = $correlationKey;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($itemCount)) {
            $apiParams['item_count'] = $itemCount;
        }
        if (!is_null($matchedAt)) {
            $apiParams['matched_at'] = $matchedAt;
        }
        if (!is_null($matchedOrderId)) {
            $apiParams['matched_order_id'] = $matchedOrderId;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($payload)) {
            $apiParams['payload'] = $payload;
        }
        if (!is_null($problems)) {
            $apiParams['problems'] = $problems;
        }
        if (!is_null($protocol)) {
            $apiParams['protocol'] = $protocol;
        }
        if (!is_null($sessionId)) {
            $apiParams['session_id'] = $sessionId;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if (!is_null($sourceSyncedAt)) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($targetUrl)) {
            $apiParams['target_url'] = $targetUrl;
        }
        if (!is_null($totalGross)) {
            $apiParams['total_gross'] = $totalGross;
        }
        if (!is_null($totalNet)) {
            $apiParams['total_net'] = $totalNet;
        }
        if (!is_null($transferredAt)) {
            $apiParams['transferred_at'] = $transferredAt;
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
     * Discovery for the vocabulary routes: the enums this app enforces, each with
     * its name, its title and its description — and deliberately WITHOUT its
     * values, so a UI can cache this one small answer and fetch only the value
     * sets it renders. Names: auth-strategies, entry-actions,
     * entry-probe-outcome, mapping-documents, mapping-emit, mapping-mutators,
     * mapping-scopes, mapping-sources, mapping-target-kinds, origins,
     * protocol-versions, protocols, purchase-modes, refusal-details,
     * refusal-reasons, return-methods, session-statuses, unknown-user-policies.
     * Fetch one with GET /punchout/vocabularies/{name}.
     *
     * @throws RevenexxException
     * @return array
     */
    public function punchoutVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/punchout/vocabularies'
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
     * One vocabulary in full: every permitted value with its title, its
     * description and the badge tone a UI colours it with. The values are read
     * out of the column's CHECK constraint, so the served set IS the set the
     * database accepts and the set the mapping engine understands — a mapping
     * editor offering anything else would produce silently empty fields.
     * `mapping-sources` carries the 26 sources of ADR-0003 (three of them
     * namespaced `cxml.*`, offered only for a cXML account) and
     * `mapping-mutators` the 20 chainable mutators; each value's description
     * names the config keys it reads and which of them are required. Answers 404
     * for an unknown name.
     *
     * @param PunchoutVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function punchoutVocabulariesGet(PunchoutVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/punchout/vocabularies/{name}'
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
