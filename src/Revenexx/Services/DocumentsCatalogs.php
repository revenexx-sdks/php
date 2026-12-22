<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Audience;
use Revenexx\Enums\CatalogTrashedMode;
use Revenexx\Enums\CatalogAccess;

class DocumentsCatalogs extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A profile says how a merchant prints article numbers, so they are found in
     * a catalogue. `### ### ##` finds "088 345 00" and reads it as 08834500.
     *
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogProfilesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/catalog-profiles'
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
     * A profile says how a merchant prints article numbers, so they are found in
     * a catalogue. `### ### ##` finds "088 345 00" and reads it as 08834500.
     *
     * @param array $patterns
     * @param string $title
     * @param ?bool $isDefault
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogProfilesCreate(array $patterns, string $title, ?bool $isDefault = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/catalog-profiles'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        $apiParams['patterns'] = $patterns;
        $apiParams['title'] = $title;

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
     * Deletes a profile no catalogue names.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogProfilesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalog-profiles/{id}'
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
     * A profile says how a merchant prints article numbers, so they are found in
     * a catalogue. `### ### ##` finds "088 345 00" and reads it as 08834500.
     * Catalogues already searched keep their marks until they are searched again.
     *
     * @param string $id
     * @param ?bool $isDefault
     * @param ?array $patterns
     * @param ?string $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogProfilesUpdate(string $id, ?bool $isDefault = null, ?array $patterns = null, ?string $title = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalog-profiles/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if (!is_null($patterns)) {
            $apiParams['patterns'] = $patterns;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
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
     * A catalogue is a printed catalogue a reader turns page by page in the shop.
     * It keeps its address while its file comes in versions. The list a portal
     * shows, ordered by `position` and then by title. A STOREFRONT CALLER (one
     * acting for a buyer, or one asking with `?audience=customer`) is answered
     * only catalogues that are shown to them: active, inside their days, with a
     * published version, and open to everybody, to signed-in buyers or to the
     * buyer's customer group. Anything else is as absent as a catalogue that does
     * not exist. They read `id`, `title`, `slug`, `description`, `section`,
     * `position`, `valid_from`, `valid_until`, `print_order_sku` and
     * `current_version`; the rest is the merchant's.
     *
     * @param ?string $slug
     * @param ?string $section
     * @param ?Audience $audience
     * @param ?CatalogTrashedMode $trashed
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsList(?string $slug = null, ?string $section = null, ?Audience $audience = null, ?CatalogTrashedMode $trashed = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/catalogs'
        );

        $apiQuery = [];
        if (!is_null($slug)) {
            Client::appendQuery($apiQuery, 'slug', $slug, 'form', true, false);
        }
        if (!is_null($section)) {
            Client::appendQuery($apiQuery, 'section', $section, 'form', true, false);
        }
        if (!is_null($audience)) {
            Client::appendQuery($apiQuery, 'audience', $audience, 'form', true, false);
        }
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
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
     * A catalogue is a printed catalogue a reader turns page by page in the shop.
     * It keeps its address while its file comes in versions. Creating one gives
     * it its address and its place. It is shown once a version is published: add
     * the file with POST /documents/catalogs/{id}/versions.
     *
     * @param string $title
     * @param ?CatalogAccess $access
     * @param ?bool $active
     * @param array|\Revenexx\Omitted|null $customerGroups
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $printOrderSku
     * @param string|\Revenexx\Omitted|null $profileId
     * @param string|\Revenexx\Omitted|null $section
     * @param ?string $slug
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsCreate(string $title, ?CatalogAccess $access = null, ?bool $active = null, array|\Revenexx\Omitted|null $customerGroups = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $printOrderSku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $profileId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $section = \Revenexx\Omitted::Value, ?string $slug = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/catalogs'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($access)) {
            $apiParams['access'] = $access;
        }
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($customerGroups !== \Revenexx\Omitted::Value) {
            $apiParams['customer_groups'] = $customerGroups;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($printOrderSku !== \Revenexx\Omitted::Value) {
            $apiParams['print_order_sku'] = $printOrderSku;
        }
        if ($profileId !== \Revenexx\Omitted::Value) {
            $apiParams['profile_id'] = $profileId;
        }
        if ($section !== \Revenexx\Omitted::Value) {
            $apiParams['section'] = $section;
        }
        if (!is_null($slug)) {
            $apiParams['slug'] = $slug;
        }
        $apiParams['title'] = $title;
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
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
     * For the page of a product: which catalogues show it, and on which pages.
     * Looks at published versions only. A STOREFRONT CALLER (one acting for a
     * buyer, or one asking with `?audience=customer`) is answered only catalogues
     * that are shown to them: active, inside their days, with a published
     * version, and open to everybody, to signed-in buyers or to the buyer's
     * customer group. Anything else is as absent as a catalogue that does not
     * exist. They read `id`, `title`, `slug`, `description`, `section`,
     * `position`, `valid_from`, `valid_until`, `print_order_sku` and
     * `current_version`; the rest is the merchant's.
     *
     * @param string $sku
     * @param ?Audience $audience
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsBySku(string $sku, ?Audience $audience = null): array
    {
        $apiPath = str_replace(
            ['{sku}'],
            [\rawurlencode(Client::simpleValue($sku, false, false))],
            '/v1/documents/catalogs/by-sku/{sku}'
        );

        $apiQuery = [];
        if (!is_null($audience)) {
            Client::appendQuery($apiQuery, 'audience', $audience, 'form', true, false);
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
     * Removes every catalogue in the trash for good, with its versions.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsEmptyTrash(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/catalogs/trash/empty'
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
     * What the nightly schedule runs, callable by hand.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsPurge(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/catalogs/trash/purge'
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
     * A live catalogue goes into the trash and out of the shop, and its files are
     * made private. Deleting it once more removes it and its versions for good.
     * The PDFs stay in storage.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalogs/{id}'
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
     * A catalogue is a printed catalogue a reader turns page by page in the shop.
     * It keeps its address while its file comes in versions. A STOREFRONT CALLER
     * (one acting for a buyer, or one asking with `?audience=customer`) is
     * answered only catalogues that are shown to them: active, inside their days,
     * with a published version, and open to everybody, to signed-in buyers or to
     * the buyer's customer group. Anything else is as absent as a catalogue that
     * does not exist. They read `id`, `title`, `slug`, `description`, `section`,
     * `position`, `valid_from`, `valid_until`, `print_order_sku` and
     * `current_version`; the rest is the merchant's.
     *
     * @param string $id
     * @param ?Audience $audience
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsGet(string $id, ?Audience $audience = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalogs/{id}'
        );

        $apiQuery = [];
        if (!is_null($audience)) {
            Client::appendQuery($apiQuery, 'audience', $audience, 'form', true, false);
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
     * A catalogue is a printed catalogue a reader turns page by page in the shop.
     * It keeps its address while its file comes in versions. A partial update.
     * When the catalogue stops being open to everybody, its files are made
     * private before anything is saved, so an address handed out earlier stops
     * working. Copies a cache already holds can outlive that for a while.
     *
     * @param string $id
     * @param ?CatalogAccess $access
     * @param ?bool $active
     * @param array|\Revenexx\Omitted|null $customerGroups
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $printOrderSku
     * @param string|\Revenexx\Omitted|null $profileId
     * @param string|\Revenexx\Omitted|null $section
     * @param ?string $slug
     * @param ?string $title
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsUpdate(string $id, ?CatalogAccess $access = null, ?bool $active = null, array|\Revenexx\Omitted|null $customerGroups = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $printOrderSku = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $profileId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $section = \Revenexx\Omitted::Value, ?string $slug = null, ?string $title = null, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalogs/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($access)) {
            $apiParams['access'] = $access;
        }
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($customerGroups !== \Revenexx\Omitted::Value) {
            $apiParams['customer_groups'] = $customerGroups;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($printOrderSku !== \Revenexx\Omitted::Value) {
            $apiParams['print_order_sku'] = $printOrderSku;
        }
        if ($profileId !== \Revenexx\Omitted::Value) {
            $apiParams['profile_id'] = $profileId;
        }
        if ($section !== \Revenexx\Omitted::Value) {
            $apiParams['section'] = $section;
        }
        if (!is_null($slug)) {
            $apiParams['slug'] = $slug;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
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
     * The address of the published version, for the `src` of a viewer. A
     * catalogue open to everybody has a lasting address every reader shares. Any
     * other has a signed one that works for an hour; ask again when it ran out. A
     * STOREFRONT CALLER (one acting for a buyer, or one asking with
     * `?audience=customer`) is answered only catalogues that are shown to them:
     * active, inside their days, with a published version, and open to everybody,
     * to signed-in buyers or to the buyer's customer group. Anything else is as
     * absent as a catalogue that does not exist. They read `id`, `title`, `slug`,
     * `description`, `section`, `position`, `valid_from`, `valid_until`,
     * `print_order_sku` and `current_version`; the rest is the merchant's.
     *
     * @param string $id
     * @param ?Audience $audience
     * @param ?string $versionId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsLink(string $id, ?Audience $audience = null, ?string $versionId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalogs/{id}/link'
        );

        $apiQuery = [];
        if (!is_null($audience)) {
            Client::appendQuery($apiQuery, 'audience', $audience, 'form', true, false);
        }

        $apiParams = [];
        if (!is_null($versionId)) {
            $apiParams['version_id'] = $versionId;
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
     * What a viewer draws over the pages of the published version: the article
     * numbers a product carries, with their place. A STOREFRONT CALLER (one
     * acting for a buyer, or one asking with `?audience=customer`) is answered
     * only catalogues that are shown to them: active, inside their days, with a
     * published version, and open to everybody, to signed-in buyers or to the
     * buyer's customer group. Anything else is as absent as a catalogue that does
     * not exist. They read `id`, `title`, `slug`, `description`, `section`,
     * `position`, `valid_from`, `valid_until`, `print_order_sku` and
     * `current_version`; the rest is the merchant's.
     *
     * @param string $id
     * @param string $pages
     * @param ?Audience $audience
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsMarks(string $id, string $pages, ?Audience $audience = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalogs/{id}/marks'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'pages', $pages, 'form', true, false);
        if (!is_null($audience)) {
            Client::appendQuery($apiQuery, 'audience', $audience, 'form', true, false);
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
     * The catalogue is back as it was, published version included.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalogs/{id}/restore'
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
     * Every file of one catalogue, the newest first, with the progress of the one
     * being rendered. For the merchant: a storefront caller is answered 404 and
     * reads `current_version` on the catalogue instead.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogVersionsList(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalogs/{id}/versions'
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
     * Upload the PDF to storage first (`POST /v1/storage/uploads` for a large
     * one) and send its id. The file is made private and its pages are rendered,
     * which takes minutes for a large catalogue. What is shown does not change
     * until the new version is published.
     *
     * @param string $id
     * @param string $storageAssetId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogVersionsCreate(string $id, string $storageAssetId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/catalogs/{id}/versions'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['storage_asset_id'] = $storageAssetId;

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
     * One entry per page that was searched, to find the pages that need a look.
     *
     * @param string $id
     * @param string $versionId
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogPagesList(string $id, string $versionId): array
    {
        $apiPath = str_replace(
            ['{id}', '{version_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($versionId, false, false))],
            '/v1/documents/catalogs/{id}/versions/{version_id}/pages'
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
     * For the merchant, unknown numbers included. A page without marks answers an
     * empty list.
     *
     * @param string $id
     * @param string $versionId
     * @param int $page
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogPagesGet(string $id, string $versionId, int $page): array
    {
        $apiPath = str_replace(
            ['{id}', '{version_id}', '{page}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($versionId, false, false)), \rawurlencode(Client::simpleValue($page, false, false))],
            '/v1/documents/catalogs/{id}/versions/{version_id}/pages/{page}'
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
     * Send every mark the page should have. One that is left out is removed, one
     * without a known `id` is added, and one that changed counts as both. On a
     * published version readers see the correction at once.
     *
     * @param string $id
     * @param string $versionId
     * @param int $page
     * @param array $marks
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogPagesUpdate(string $id, string $versionId, int $page, array $marks, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{version_id}', '{page}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($versionId, false, false)), \rawurlencode(Client::simpleValue($page, false, false))],
            '/v1/documents/catalogs/{id}/versions/{version_id}/pages/{page}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['marks'] = $marks;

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
     * From now on the catalogue shows this version, at the address it has always
     * had. An older version can be published again.
     *
     * @param string $id
     * @param string $versionId
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogVersionsPublish(string $id, string $versionId, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{version_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($versionId, false, false))],
            '/v1/documents/catalogs/{id}/versions/{version_id}/publish'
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
     * Runs by itself when the pages of a new file are ready. Call it after a
     * profile changed or products were added. The marks shown now stay until the
     * new search is done. Corrections stay: a mark a person added is kept, one a
     * person removed does not come back.
     *
     * @param string $id
     * @param string $versionId
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCatalogVersionsRecognize(string $id, string $versionId, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{version_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($versionId, false, false))],
            '/v1/documents/catalogs/{id}/versions/{version_id}/recognize'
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
