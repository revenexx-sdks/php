<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ConsentManagerCookiesListKind;
use Revenexx\Enums\CookieCreateRequestKind;
use Revenexx\Enums\CookieUpdateRequestKind;
use Revenexx\Enums\ConsentManagerPurposesListLegalBasis;
use Revenexx\Enums\PurposeCreateRequestLegalBasis;
use Revenexx\Enums\PurposeCreateRequestGoogleSignals;
use Revenexx\Enums\PurposeUpdateRequestGoogleSignals;
use Revenexx\Enums\PurposeUpdateRequestLegalBasis;
use Revenexx\Enums\ConsentManagerVendorsListLegalBasisOverride;
use Revenexx\Enums\VendorCreateRequestLegalBasisOverride;
use Revenexx\Enums\VendorUpdateRequestLegalBasisOverride;
use Revenexx\Enums\ConsentManagerVocabulariesGetName;

class ConsentManagerRegistry extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The vendor catalogue this version of the app ships — the vendors met in
     * B2B shops, each with company, purposes, hosts and cookies in German and
     * English — and, per entry, whether this tenant adopted it and whether the
     * copy is older. `?category=` narrows it to one group (analytics,
     * advertising, chat, external_media, …).
     *
     * @param ?string $category
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerCatalogList(?string $category = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/catalog'
        );

        $apiQuery = [];
        if (!is_null($category)) {
            Client::appendQuery($apiQuery, 'category', $category, 'form', true, false);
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
     * Creates a vendor from a catalogue entry — its fields, its cookies and its
     * purpose links — and records the catalogue key and version it came from.
     * The copy is the tenant's: nothing re-reads the catalogue. Adopting an entry
     * already adopted is refused unless `refresh: true` is sent, which takes the
     * catalogue's current fields and replaces the cookies. A `legal_basis_hint`
     * that differs from the purposes' basis becomes the vendor's
     * `legal_basis_override`.
     *
     * @param string $key
     * @param ?array $purposes
     * @param ?bool $refresh
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerCatalogAdopt(string $key, ?array $purposes = null, ?bool $refresh = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/catalog/adopt'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['key'] = $key;
        if (!is_null($purposes)) {
            $apiParams['purposes'] = $purposes;
        }
        if (!is_null($refresh)) {
            $apiParams['refresh'] = $refresh;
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
     * Cookies and storage entries, usually filtered with `?vendor_id=`.
     *
     * @param ?string $id
     * @param ?string $vendorId
     * @param ?string $name
     * @param ?ConsentManagerCookiesListKind $kind
     * @param ?string $host
     * @param ?int $position
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerCookiesList(?string $id = null, ?string $vendorId = null, ?string $name = null, ?ConsentManagerCookiesListKind $kind = null, ?string $host = null, ?int $position = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/cookies'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($vendorId)) {
            Client::appendQuery($apiQuery, 'vendor_id', $vendorId, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($host)) {
            Client::appendQuery($apiQuery, 'host', $host, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * Declare one cookie or storage entry of a vendor this tenant keeps.
     *
     * @param string $name
     * @param string $vendorId
     * @param string|\Revenexx\Omitted|null $createdAt
     * @param ?mixed $description
     * @param ?mixed $duration
     * @param string|\Revenexx\Omitted|null $host
     * @param string|\Revenexx\Omitted|null $id
     * @param CookieCreateRequestKind|\Revenexx\Omitted|null $kind
     * @param int|\Revenexx\Omitted|null $position
     * @param string|\Revenexx\Omitted|null $updatedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerCookiesCreate(string $name, string $vendorId, string|\Revenexx\Omitted|null $createdAt = \Revenexx\Omitted::Value, mixed $description = \Revenexx\Omitted::Value, mixed $duration = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $host = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $id = \Revenexx\Omitted::Value, CookieCreateRequestKind|\Revenexx\Omitted|null $kind = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $updatedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/cookies'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($createdAt !== \Revenexx\Omitted::Value) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($duration !== \Revenexx\Omitted::Value) {
            $apiParams['duration'] = $duration;
        }
        if ($host !== \Revenexx\Omitted::Value) {
            $apiParams['host'] = $host;
        }
        if ($id !== \Revenexx\Omitted::Value) {
            $apiParams['id'] = $id;
        }
        if ($kind !== \Revenexx\Omitted::Value) {
            $apiParams['kind'] = $kind;
        }
        $apiParams['name'] = $name;
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($updatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['updated_at'] = $updatedAt;
        }
        $apiParams['vendor_id'] = $vendorId;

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
     * Removes one cookie.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerCookiesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/cookies/{id}'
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
     * One cookie by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerCookiesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/cookies/{id}'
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
     * Partial update of one cookie. A whole form echoed back is accepted; a null
     * for a field with a default restores the default.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $createdAt
     * @param ?mixed $description
     * @param ?mixed $duration
     * @param string|\Revenexx\Omitted|null $host
     * @param string|\Revenexx\Omitted|null $idBody
     * @param CookieUpdateRequestKind|\Revenexx\Omitted|null $kind
     * @param ?string $name
     * @param int|\Revenexx\Omitted|null $position
     * @param string|\Revenexx\Omitted|null $updatedAt
     * @param ?string $vendorId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerCookiesUpdate(string $id, string|\Revenexx\Omitted|null $createdAt = \Revenexx\Omitted::Value, mixed $description = \Revenexx\Omitted::Value, mixed $duration = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $host = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $idBody = \Revenexx\Omitted::Value, CookieUpdateRequestKind|\Revenexx\Omitted|null $kind = \Revenexx\Omitted::Value, ?string $name = null, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $updatedAt = \Revenexx\Omitted::Value, ?string $vendorId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/cookies/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($createdAt !== \Revenexx\Omitted::Value) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($duration !== \Revenexx\Omitted::Value) {
            $apiParams['duration'] = $duration;
        }
        if ($host !== \Revenexx\Omitted::Value) {
            $apiParams['host'] = $host;
        }
        if ($idBody !== \Revenexx\Omitted::Value) {
            $apiParams['id'] = $idBody;
        }
        if ($kind !== \Revenexx\Omitted::Value) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($updatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['updated_at'] = $updatedAt;
        }
        if (!is_null($vendorId)) {
            $apiParams['vendor_id'] = $vendorId;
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
     * Creates the five standard purposes (necessary, statistics, marketing,
     * comfort, external_media), the shop's banner draft with a German and an
     * English text, and exactly one vendor — `revenexx`, the shop's own
     * necessary cookies — whatever of that is missing, and nothing else. The
     * catalogue is a library: every other vendor, necessary ones included,
     * appears only once the tenant adopts it. Idempotent by code: a purpose or
     * draft the merchant changed is left exactly as it is. The install
     * announcement runs the same seeding, but it is not reliably delivered, so a
     * live check calls this first.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerDefaultsRun(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/defaults'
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
     * Every purpose of this tenant (and market), with the legal basis that
     * decides whether its tools load before a decision.
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?ConsentManagerPurposesListLegalBasis $legalBasis
     * @param ?int $position
     * @param ?bool $isActive
     * @param ?bool $isSystem
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerPurposesList(?string $id = null, ?string $code = null, ?ConsentManagerPurposesListLegalBasis $legalBasis = null, ?int $position = null, ?bool $isActive = null, ?bool $isSystem = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/purposes'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($legalBasis)) {
            Client::appendQuery($apiQuery, 'legal_basis', $legalBasis, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($isActive)) {
            Client::appendQuery($apiQuery, 'is_active', $isActive, 'form', true, false);
        }
        if (!is_null($isSystem)) {
            Client::appendQuery($apiQuery, 'is_system', $isSystem, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * Add a purpose beyond the five seeded ones. `code`, `name` and `legal_basis`
     * are owed; the code is fixed once created.
     *
     * @param string $code
     * @param ?PurposeCreateRequestLegalBasis $legalBasis
     * @param ?mixed $name
     * @param string|\Revenexx\Omitted|null $createdAt
     * @param ?mixed $description
     * @param array|\Revenexx\Omitted|null $googleSignals
     * @param string|\Revenexx\Omitted|null $id
     * @param bool|\Revenexx\Omitted|null $isActive
     * @param int|\Revenexx\Omitted|null $position
     * @param string|\Revenexx\Omitted|null $updatedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerPurposesCreate(string $code, ?PurposeCreateRequestLegalBasis $legalBasis, mixed $name, string|\Revenexx\Omitted|null $createdAt = \Revenexx\Omitted::Value, mixed $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $googleSignals = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $id = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $isActive = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $updatedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/purposes'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if ($createdAt !== \Revenexx\Omitted::Value) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($googleSignals !== \Revenexx\Omitted::Value) {
            $apiParams['google_signals'] = $googleSignals;
        }
        if ($id !== \Revenexx\Omitted::Value) {
            $apiParams['id'] = $id;
        }
        if ($isActive !== \Revenexx\Omitted::Value) {
            $apiParams['is_active'] = $isActive;
        }
        $apiParams['legal_basis'] = $legalBasis;
        $apiParams['name'] = $name;
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($updatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['updated_at'] = $updatedAt;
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
     * Removes a purpose. Refused while any vendor serves it — switch it
     * inactive instead, which leaves it out of the next version.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerPurposesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/purposes/{id}'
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
     * One purpose by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerPurposesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/purposes/{id}'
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
     * Partial update. The code may be sent only unchanged — vendors, records
     * and the catalogue name it. Changing the legal basis affects versions
     * published afterwards; every record keeps the basis it was made under.
     *
     * @param string $id
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $createdAt
     * @param ?mixed $description
     * @param array|\Revenexx\Omitted|null $googleSignals
     * @param string|\Revenexx\Omitted|null $idBody
     * @param bool|\Revenexx\Omitted|null $isActive
     * @param PurposeUpdateRequestLegalBasis|\Revenexx\Omitted|null $legalBasis
     * @param ?mixed $name
     * @param int|\Revenexx\Omitted|null $position
     * @param string|\Revenexx\Omitted|null $updatedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerPurposesUpdate(string $id, ?string $code = null, string|\Revenexx\Omitted|null $createdAt = \Revenexx\Omitted::Value, mixed $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $googleSignals = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $idBody = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $isActive = \Revenexx\Omitted::Value, PurposeUpdateRequestLegalBasis|\Revenexx\Omitted|null $legalBasis = \Revenexx\Omitted::Value, mixed $name = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $updatedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/purposes/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($createdAt !== \Revenexx\Omitted::Value) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($googleSignals !== \Revenexx\Omitted::Value) {
            $apiParams['google_signals'] = $googleSignals;
        }
        if ($idBody !== \Revenexx\Omitted::Value) {
            $apiParams['id'] = $idBody;
        }
        if ($isActive !== \Revenexx\Omitted::Value) {
            $apiParams['is_active'] = $isActive;
        }
        if ($legalBasis !== \Revenexx\Omitted::Value) {
            $apiParams['legal_basis'] = $legalBasis;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($updatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['updated_at'] = $updatedAt;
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
     * Every vendor of this tenant (and market). An adopted vendor whose catalogue
     * entry is newer carries `catalog_update`; its fields are untouched until the
     * merchant refreshes it.
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $category
     * @param ?string $company
     * @param ?string $address
     * @param ?string $country
     * @param ?string $privacyPolicyUrl
     * @param ?string $dpaUrl
     * @param ?bool $thirdCountryTransfer
     * @param ?string $transferBasis
     * @param ?string $registryKey
     * @param ?string $logo
     * @param ?ConsentManagerVendorsListLegalBasisOverride $legalBasisOverride
     * @param ?string $catalogKey
     * @param ?string $catalogVersion
     * @param ?int $position
     * @param ?bool $isActive
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerVendorsList(?string $id = null, ?string $code = null, ?string $name = null, ?string $category = null, ?string $company = null, ?string $address = null, ?string $country = null, ?string $privacyPolicyUrl = null, ?string $dpaUrl = null, ?bool $thirdCountryTransfer = null, ?string $transferBasis = null, ?string $registryKey = null, ?string $logo = null, ?ConsentManagerVendorsListLegalBasisOverride $legalBasisOverride = null, ?string $catalogKey = null, ?string $catalogVersion = null, ?int $position = null, ?bool $isActive = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/vendors'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($category)) {
            Client::appendQuery($apiQuery, 'category', $category, 'form', true, false);
        }
        if (!is_null($company)) {
            Client::appendQuery($apiQuery, 'company', $company, 'form', true, false);
        }
        if (!is_null($address)) {
            Client::appendQuery($apiQuery, 'address', $address, 'form', true, false);
        }
        if (!is_null($country)) {
            Client::appendQuery($apiQuery, 'country', $country, 'form', true, false);
        }
        if (!is_null($privacyPolicyUrl)) {
            Client::appendQuery($apiQuery, 'privacy_policy_url', $privacyPolicyUrl, 'form', true, false);
        }
        if (!is_null($dpaUrl)) {
            Client::appendQuery($apiQuery, 'dpa_url', $dpaUrl, 'form', true, false);
        }
        if (!is_null($thirdCountryTransfer)) {
            Client::appendQuery($apiQuery, 'third_country_transfer', $thirdCountryTransfer, 'form', true, false);
        }
        if (!is_null($transferBasis)) {
            Client::appendQuery($apiQuery, 'transfer_basis', $transferBasis, 'form', true, false);
        }
        if (!is_null($registryKey)) {
            Client::appendQuery($apiQuery, 'registry_key', $registryKey, 'form', true, false);
        }
        if (!is_null($logo)) {
            Client::appendQuery($apiQuery, 'logo', $logo, 'form', true, false);
        }
        if (!is_null($legalBasisOverride)) {
            Client::appendQuery($apiQuery, 'legal_basis_override', $legalBasisOverride, 'form', true, false);
        }
        if (!is_null($catalogKey)) {
            Client::appendQuery($apiQuery, 'catalog_key', $catalogKey, 'form', true, false);
        }
        if (!is_null($catalogVersion)) {
            Client::appendQuery($apiQuery, 'catalog_version', $catalogVersion, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($isActive)) {
            Client::appendQuery($apiQuery, 'is_active', $isActive, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * Declare a vendor the catalogue does not carry. `code` and `name` are owed;
     * `purposes` names the purpose codes it serves — a vendor with none cannot
     * be published.
     *
     * @param string $code
     * @param string $name
     * @param string|\Revenexx\Omitted|null $address
     * @param string|\Revenexx\Omitted|null $catalogKey
     * @param string|\Revenexx\Omitted|null $catalogVersion
     * @param string|\Revenexx\Omitted|null $category
     * @param array|\Revenexx\Omitted|null $chains
     * @param string|\Revenexx\Omitted|null $company
     * @param string|\Revenexx\Omitted|null $country
     * @param string|\Revenexx\Omitted|null $createdAt
     * @param ?mixed $description
     * @param string|\Revenexx\Omitted|null $dpaUrl
     * @param array|\Revenexx\Omitted|null $hosts
     * @param string|\Revenexx\Omitted|null $id
     * @param bool|\Revenexx\Omitted|null $isActive
     * @param VendorCreateRequestLegalBasisOverride|\Revenexx\Omitted|null $legalBasisOverride
     * @param string|\Revenexx\Omitted|null $logo
     * @param int|\Revenexx\Omitted|null $position
     * @param string|\Revenexx\Omitted|null $privacyPolicyUrl
     * @param array|\Revenexx\Omitted|null $purposes
     * @param string|\Revenexx\Omitted|null $registryKey
     * @param ?mixed $retentionNote
     * @param bool|\Revenexx\Omitted|null $thirdCountryTransfer
     * @param string|\Revenexx\Omitted|null $transferBasis
     * @param string|\Revenexx\Omitted|null $updatedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerVendorsCreate(string $code, string $name, string|\Revenexx\Omitted|null $address = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $catalogKey = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $catalogVersion = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $category = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $chains = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $company = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $country = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $createdAt = \Revenexx\Omitted::Value, mixed $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dpaUrl = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $hosts = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $id = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $isActive = \Revenexx\Omitted::Value, VendorCreateRequestLegalBasisOverride|\Revenexx\Omitted|null $legalBasisOverride = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $logo = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $privacyPolicyUrl = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $purposes = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $registryKey = \Revenexx\Omitted::Value, mixed $retentionNote = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $thirdCountryTransfer = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $transferBasis = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $updatedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/vendors'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($address !== \Revenexx\Omitted::Value) {
            $apiParams['address'] = $address;
        }
        if ($catalogKey !== \Revenexx\Omitted::Value) {
            $apiParams['catalog_key'] = $catalogKey;
        }
        if ($catalogVersion !== \Revenexx\Omitted::Value) {
            $apiParams['catalog_version'] = $catalogVersion;
        }
        if ($category !== \Revenexx\Omitted::Value) {
            $apiParams['category'] = $category;
        }
        if ($chains !== \Revenexx\Omitted::Value) {
            $apiParams['chains'] = $chains;
        }
        $apiParams['code'] = $code;
        if ($company !== \Revenexx\Omitted::Value) {
            $apiParams['company'] = $company;
        }
        if ($country !== \Revenexx\Omitted::Value) {
            $apiParams['country'] = $country;
        }
        if ($createdAt !== \Revenexx\Omitted::Value) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($dpaUrl !== \Revenexx\Omitted::Value) {
            $apiParams['dpa_url'] = $dpaUrl;
        }
        if ($hosts !== \Revenexx\Omitted::Value) {
            $apiParams['hosts'] = $hosts;
        }
        if ($id !== \Revenexx\Omitted::Value) {
            $apiParams['id'] = $id;
        }
        if ($isActive !== \Revenexx\Omitted::Value) {
            $apiParams['is_active'] = $isActive;
        }
        if ($legalBasisOverride !== \Revenexx\Omitted::Value) {
            $apiParams['legal_basis_override'] = $legalBasisOverride;
        }
        if ($logo !== \Revenexx\Omitted::Value) {
            $apiParams['logo'] = $logo;
        }
        $apiParams['name'] = $name;
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($privacyPolicyUrl !== \Revenexx\Omitted::Value) {
            $apiParams['privacy_policy_url'] = $privacyPolicyUrl;
        }
        if ($purposes !== \Revenexx\Omitted::Value) {
            $apiParams['purposes'] = $purposes;
        }
        if ($registryKey !== \Revenexx\Omitted::Value) {
            $apiParams['registry_key'] = $registryKey;
        }
        if ($retentionNote !== \Revenexx\Omitted::Value) {
            $apiParams['retention_note'] = $retentionNote;
        }
        if ($thirdCountryTransfer !== \Revenexx\Omitted::Value) {
            $apiParams['third_country_transfer'] = $thirdCountryTransfer;
        }
        if ($transferBasis !== \Revenexx\Omitted::Value) {
            $apiParams['transfer_basis'] = $transferBasis;
        }
        if ($updatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['updated_at'] = $updatedAt;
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
     * Removes the vendor, its cookies and its purpose links. Published versions
     * keep naming it — they are frozen.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerVendorsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/vendors/{id}'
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
     * One vendor, with the codes of the purposes it serves, its cookies and any
     * newer catalogue entry.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerVendorsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/vendors/{id}'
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
     * Partial update. `purposes`, when sent as a list, replaces the vendor's
     * purposes; null leaves them. The code may be sent only unchanged. A whole
     * form echoed back — the stored id, timestamps and provenance included —
     * is accepted, and a null for a field with a default restores the default.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $address
     * @param string|\Revenexx\Omitted|null $catalogKey
     * @param string|\Revenexx\Omitted|null $catalogVersion
     * @param string|\Revenexx\Omitted|null $category
     * @param array|\Revenexx\Omitted|null $chains
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $company
     * @param string|\Revenexx\Omitted|null $country
     * @param string|\Revenexx\Omitted|null $createdAt
     * @param ?mixed $description
     * @param string|\Revenexx\Omitted|null $dpaUrl
     * @param array|\Revenexx\Omitted|null $hosts
     * @param string|\Revenexx\Omitted|null $idBody
     * @param bool|\Revenexx\Omitted|null $isActive
     * @param VendorUpdateRequestLegalBasisOverride|\Revenexx\Omitted|null $legalBasisOverride
     * @param string|\Revenexx\Omitted|null $logo
     * @param ?string $name
     * @param int|\Revenexx\Omitted|null $position
     * @param string|\Revenexx\Omitted|null $privacyPolicyUrl
     * @param array|\Revenexx\Omitted|null $purposes
     * @param string|\Revenexx\Omitted|null $registryKey
     * @param ?mixed $retentionNote
     * @param bool|\Revenexx\Omitted|null $thirdCountryTransfer
     * @param string|\Revenexx\Omitted|null $transferBasis
     * @param string|\Revenexx\Omitted|null $updatedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerVendorsUpdate(string $id, string|\Revenexx\Omitted|null $address = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $catalogKey = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $catalogVersion = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $category = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $chains = \Revenexx\Omitted::Value, ?string $code = null, string|\Revenexx\Omitted|null $company = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $country = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $createdAt = \Revenexx\Omitted::Value, mixed $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dpaUrl = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $hosts = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $idBody = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $isActive = \Revenexx\Omitted::Value, VendorUpdateRequestLegalBasisOverride|\Revenexx\Omitted|null $legalBasisOverride = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $logo = \Revenexx\Omitted::Value, ?string $name = null, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $privacyPolicyUrl = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $purposes = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $registryKey = \Revenexx\Omitted::Value, mixed $retentionNote = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $thirdCountryTransfer = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $transferBasis = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $updatedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/vendors/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($address !== \Revenexx\Omitted::Value) {
            $apiParams['address'] = $address;
        }
        if ($catalogKey !== \Revenexx\Omitted::Value) {
            $apiParams['catalog_key'] = $catalogKey;
        }
        if ($catalogVersion !== \Revenexx\Omitted::Value) {
            $apiParams['catalog_version'] = $catalogVersion;
        }
        if ($category !== \Revenexx\Omitted::Value) {
            $apiParams['category'] = $category;
        }
        if ($chains !== \Revenexx\Omitted::Value) {
            $apiParams['chains'] = $chains;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($company !== \Revenexx\Omitted::Value) {
            $apiParams['company'] = $company;
        }
        if ($country !== \Revenexx\Omitted::Value) {
            $apiParams['country'] = $country;
        }
        if ($createdAt !== \Revenexx\Omitted::Value) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($dpaUrl !== \Revenexx\Omitted::Value) {
            $apiParams['dpa_url'] = $dpaUrl;
        }
        if ($hosts !== \Revenexx\Omitted::Value) {
            $apiParams['hosts'] = $hosts;
        }
        if ($idBody !== \Revenexx\Omitted::Value) {
            $apiParams['id'] = $idBody;
        }
        if ($isActive !== \Revenexx\Omitted::Value) {
            $apiParams['is_active'] = $isActive;
        }
        if ($legalBasisOverride !== \Revenexx\Omitted::Value) {
            $apiParams['legal_basis_override'] = $legalBasisOverride;
        }
        if ($logo !== \Revenexx\Omitted::Value) {
            $apiParams['logo'] = $logo;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($privacyPolicyUrl !== \Revenexx\Omitted::Value) {
            $apiParams['privacy_policy_url'] = $privacyPolicyUrl;
        }
        if ($purposes !== \Revenexx\Omitted::Value) {
            $apiParams['purposes'] = $purposes;
        }
        if ($registryKey !== \Revenexx\Omitted::Value) {
            $apiParams['registry_key'] = $registryKey;
        }
        if ($retentionNote !== \Revenexx\Omitted::Value) {
            $apiParams['retention_note'] = $retentionNote;
        }
        if ($thirdCountryTransfer !== \Revenexx\Omitted::Value) {
            $apiParams['third_country_transfer'] = $thirdCountryTransfer;
        }
        if ($transferBasis !== \Revenexx\Omitted::Value) {
            $apiParams['transfer_basis'] = $transferBasis;
        }
        if ($updatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['updated_at'] = $updatedAt;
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
     * The value sets this app publishes, without their values: legal-bases,
     * cookie-kinds, record-actions, record-surfaces, banner-layouts,
     * google-signals.
     *
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/vocabularies'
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
     * One value set with every value and its German and English label. The sets
     * are closed: a value outside one is refused by the routes that take it.
     *
     * @param ConsentManagerVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerVocabulariesGet(ConsentManagerVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/consent-manager/vocabularies/{name}'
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
