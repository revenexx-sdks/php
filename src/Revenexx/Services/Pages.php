<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PageSite;
use Revenexx\Enums\MenuUpdateRequestSite;
use Revenexx\Enums\PageStatus;
use Revenexx\Enums\PagesDeleted;
use Revenexx\Enums\PageUpdateRequestSite;
use Revenexx\Enums\SeedRequestMode;
use Revenexx\Enums\PagesVocabulariesGetName;

class Pages extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The pool an editor picks a reusable block from. A library item is ONE block
     * subtree that many pages share BY REFERENCE — edit the item and every page
     * using it changes — which is what separates it from a template, the other
     * reusable thing here, which copies instead and is at `GET /pages/templates`.
     * So the two filters are the two questions the picker asks: `bundles` narrows
     * to the block types that fit the field being filled, `text` matches the
     * label a person gave the item.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $bundles
     * @param ?string $text
     * @throws RevenexxException
     * @return array
     */
    public function pagesLibraryList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $bundles = null, ?string $text = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/library'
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
        if (!is_null($bundles)) {
            Client::appendQuery($apiQuery, 'bundles', $bundles, 'form', true, false);
        }
        if (!is_null($text)) {
            Client::appendQuery($apiQuery, 'text', $text, 'form', true, false);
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
     * Retires a reusable block. It leaves the picker and every list, but the
     * blocks pointing at it keep their `library_item_id` — the FK's `set null`
     * belongs to a hard delete, and this writes a tombstone. Delivery then skips
     * the expansion for a struck item rather than failing on it, so a page that
     * used it falls back to the block content stored in its own published
     * revision: nothing breaks, but the pages quietly stop tracking each other.
     * Nothing here tells you which pages those are, so establish that before
     * striking it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesLibraryDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/library/{id}'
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
     * The stored subtree behind one reusable block, so a picker can preview what
     * dropping it into a page would produce. Because delivery expands the
     * reference against THIS row at read time, what comes back is also what every
     * page already using the item is currently rendering — which makes this the
     * call to make before editing one.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pagesLibraryGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/library/{id}'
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
     * The one write in this app whose blast radius is not a single page. Delivery
     * expands a library reference against this row every time it serves, so
     * replacing `tree` re-renders every page that points at the item —
     * published ones included — without any of them being edited, republished
     * or even touched. Nothing warns you first and no revision records it,
     * because the pages did not change; the item did. Changing `label` or
     * `bundle` only moves the item around the picker. Detaching one page from the
     * item, so it keeps a copy of its own, is an editor mutation and not this
     * route.
     *
     * @param string $id
     * @param ?array $actor
     * @param ?string $bundle
     * @param ?string $label
     * @param ?array $metadata
     * @param ?array $tree
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesLibraryUpdate(string $id, ?array $actor = null, ?string $bundle = null, ?string $label = null, ?array $metadata = null, ?array $tree = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/library/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if (!is_null($bundle)) {
            $apiParams['bundle'] = $bundle;
        }
        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($tree)) {
            $apiParams['tree'] = $tree;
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
     * The management view of the menus a tenant keeps — `main`, `footer`,
     * `account` and whatever else the theme asks for, each with the key it is
     * looked up by. This route reads no filter at all — a `?menu_key=` is
     * ignored, which the empty `filter` echo shows — so fetch a page and pick,
     * or address one by id.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?PageSite $site
     * @throws RevenexxException
     * @return array
     */
    public function pagesMenusList(?int $limit = null, ?int $offset = null, ?string $order = null, ?PageSite $site = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/menus'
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
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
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
     * Writes a menu by its KEY rather than by its id, which is what makes theme
     * seeding safe to repeat: a key the tenant already has has its label and
     * items replaced in place, a key it does not have is created. `items` is
     * replaced wholesale and never merged, so sending an empty list empties the
     * navigation. One caveat worth reading before you rely on the idempotence:
     * the key's uniqueness is this route's doing and not the database's —
     * `menu_key` carries an index but no unique constraint — so a duplicate key
     * created any other way leaves this route updating whichever row it finds
     * first.
     *
     * @param string $label
     * @param string $menuKey
     * @param ?array $actor
     * @param ?array $items
     * @param PageSite|\Revenexx\Omitted|null $site
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesMenusUpsert(string $label, string $menuKey, ?array $actor = null, ?array $items = null, PageSite|\Revenexx\Omitted|null $site = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/menus'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if (!is_null($items)) {
            $apiParams['items'] = $items;
        }
        $apiParams['label'] = $label;
        $apiParams['menuKey'] = $menuKey;
        if ($site !== \Revenexx\Omitted::Value) {
            $apiParams['site'] = $site;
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
     * Writes the tombstone. The menu drops out of the management list and out of
     * `GET /pages/delivery/menus` in the same moment, so a theme that reads its
     * key gets nothing back and renders nothing — there is no fallback and no
     * error a storefront could act on. The key is free immediately, which means
     * re-seeding the theme is the way back. Check what reads the key before
     * striking it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesMenusDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/menus/{id}'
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
     * One menu and its whole item tree — the ordered links a theme renders as
     * its header, footer or account navigation. `items` is nested, not one level,
     * so this is the entire navigation for that key in a single read. Addressed
     * by ROW ID here; the key a theme knows it by is `menu_key` on the body, and
     * the route that works by key is the upsert.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pagesMenusGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/menus/{id}'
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
     * The same write as the upsert, for a caller that already holds the row id
     * — use this when editing a menu a person picked from a list, and the
     * upsert when reconciling a theme's defaults. `menu_key` is deliberately not
     * editable here: the key is the handle every theme reads the menu by, so
     * changing it would empty whatever is rendering that key without anything
     * reporting an error. The menu as `GET /pages/menus/{id}` answered it may be
     * sent back whole: `menu_key` and the other fields of the read are dropped
     * when they repeat the record and refused with 400 when they say something
     * else (`store_owned_field` for `id` and `tenant_id`, `read_only_field` for
     * the rest), and a body that changes nothing is answered with the menu. Any
     * other key is refused with 400 `unknown_field`.
     *
     * @param string $id
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $createdAt
     * @param string|\Revenexx\Omitted|null $createdBy
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $idBody
     * @param ?array $items
     * @param ?string $label
     * @param string|\Revenexx\Omitted|null $menuKey
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param string|\Revenexx\Omitted|null $tenantId
     * @param string|\Revenexx\Omitted|null $updatedAt
     * @param MenuUpdateRequestSite|\Revenexx\Omitted|null $site
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesMenusUpdate(string $id, ?array $actor = null, string|\Revenexx\Omitted|null $createdAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $createdBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $idBody = \Revenexx\Omitted::Value, ?array $items = null, ?string $label = null, string|\Revenexx\Omitted|null $menuKey = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $tenantId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $updatedAt = \Revenexx\Omitted::Value, MenuUpdateRequestSite|\Revenexx\Omitted|null $site = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/menus/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($createdAt !== \Revenexx\Omitted::Value) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($createdBy !== \Revenexx\Omitted::Value) {
            $apiParams['created_by'] = $createdBy;
        }
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($idBody !== \Revenexx\Omitted::Value) {
            $apiParams['id'] = $idBody;
        }
        if (!is_null($items)) {
            $apiParams['items'] = $items;
        }
        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }
        if ($menuKey !== \Revenexx\Omitted::Value) {
            $apiParams['menu_key'] = $menuKey;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($site !== \Revenexx\Omitted::Value) {
            $apiParams['site'] = $site;
        }
        if ($tenantId !== \Revenexx\Omitted::Value) {
            $apiParams['tenant_id'] = $tenantId;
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
     * The EDITORIAL index — every live page of the tenant, whatever its status,
     * newest change first. This is the list the Cockpit shows a person: drafts
     * and archived pages are in it, and a row here says nothing about whether a
     * visitor can see the page, because a published status without a published
     * revision still delivers nothing. A storefront wants `GET
     * /pages/delivery/pages` instead, which answers only what is actually
     * servable. Soft-deleted pages are not returned unless `?deleted=only` asks
     * for the trash instead: then ONLY soft-deleted pages come back, most
     * recently deleted first, each carrying its `deleted_at`, and `POST
     * /pages/pages/{id}/restore` brings one back. The two collections never mix
     * in one answer.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $bundle
     * @param ?PageStatus $status
     * @param ?string $q
     * @param ?PagesDeleted $deleted
     * @param ?PageSite $site
     * @throws RevenexxException
     * @return array
     */
    public function pagesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $bundle = null, ?PageStatus $status = null, ?string $q = null, ?PagesDeleted $deleted = null, ?PageSite $site = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/pages'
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
        if (!is_null($bundle)) {
            Client::appendQuery($apiQuery, 'bundle', $bundle, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($deleted)) {
            Client::appendQuery($apiQuery, 'deleted', $deleted, 'form', true, false);
        }
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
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
     * Writes two rows, not one: the page itself and the translation row for its
     * source language, so a page is never without the language it was authored in
     * and `GET /pages/delivery/page?slug=` can match a localized URL from the
     * first moment. Everything the caller leaves out comes from the tenant's
     * settings, not from a literal in this app: `bundle` from
     * default_page_bundle, `sourceLanguage` from default_source_language
     * (resolved for the request's market), and the status of both the page and
     * its source translation from default_page_status (draft | published).
     *
     * @param string $title
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $bundle
     * @param array|\Revenexx\Omitted|null $hostOptions
     * @param array|\Revenexx\Omitted|null $meta
     * @param string|\Revenexx\Omitted|null $route
     * @param string|\Revenexx\Omitted|null $slug
     * @param string|\Revenexx\Omitted|null $sourceLanguage
     * @param string|\Revenexx\Omitted|null $templateId
     * @param PageSite|\Revenexx\Omitted|null $site
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesCreate(string $title, ?array $actor = null, string|\Revenexx\Omitted|null $bundle = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $hostOptions = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $meta = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $route = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $slug = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceLanguage = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $templateId = \Revenexx\Omitted::Value, PageSite|\Revenexx\Omitted|null $site = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/pages'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($bundle !== \Revenexx\Omitted::Value) {
            $apiParams['bundle'] = $bundle;
        }
        if ($hostOptions !== \Revenexx\Omitted::Value) {
            $apiParams['hostOptions'] = $hostOptions;
        }
        if ($meta !== \Revenexx\Omitted::Value) {
            $apiParams['meta'] = $meta;
        }
        if ($route !== \Revenexx\Omitted::Value) {
            $apiParams['route'] = $route;
        }
        if ($site !== \Revenexx\Omitted::Value) {
            $apiParams['site'] = $site;
        }
        if ($slug !== \Revenexx\Omitted::Value) {
            $apiParams['slug'] = $slug;
        }
        if ($sourceLanguage !== \Revenexx\Omitted::Value) {
            $apiParams['sourceLanguage'] = $sourceLanguage;
        }
        if ($templateId !== \Revenexx\Omitted::Value) {
            $apiParams['templateId'] = $templateId;
        }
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
     * Every page type at least one live page has, with how many pages have it —
     * what a type filter on the editorial list offers. The value set belongs to
     * the active theme and is never published by this app, so this is the only
     * place a client learns which types a tenant actually uses. A type whose last
     * page was deleted is not listed. With `?deleted=only` the same answer is
     * given over the trash. Sorted by type; `bundle` is the value `GET
     * /pages/pages?bundle=` filters by.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?PagesDeleted $deleted
     * @param ?PageSite $site
     * @throws RevenexxException
     * @return array
     */
    public function pagesBundles(?int $limit = null, ?int $offset = null, ?PagesDeleted $deleted = null, ?PageSite $site = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/pages/bundles'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($deleted)) {
            Client::appendQuery($apiQuery, 'deleted', $deleted, 'form', true, false);
        }
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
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
     * A one-off repair for pages published before version 1.0.1. A publish then
     * kept the status the page's own language was created with, so `GET
     * /pages/delivery/pages` listed a live page's source language as `draft` with
     * no `published_at`. A publish now marks it published; this route does the
     * same for every live, published page whose source language is not, and
     * creates the entry where a page has none. No other language is touched and
     * nothing is published. Each changed page has its `updated_at` stamped, so a
     * reader of the delivery list with `updated_since` picks the change up. A dry
     * run — the default — writes nothing and answers what a real run would
     * change; a second real run finds nothing to change.
     *
     * @param ?array $actor
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesPublishSourceTranslations(?array $actor = null, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/pages/publish-source-translations'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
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
     * Deletes every page in the trash for good, longest deleted first and at most
     * fifty per call. A page deleted for good takes everything that hangs off it
     * — its translations, blocks, edit state and its log, revisions, comments
     * and preview grants — and cannot be restored; each one is announced as
     * `page.deleted`. Live pages are never touched. A page the data backend
     * refuses to remove stays in the trash and is listed in `blocked` with the
     * reason. POST again while `more` is true. The back office's right, never a
     * buyer's.
     *
     * @param ?array $actor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesTrashEmpty(?array $actor = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/pages/trash/empty'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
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
     * Writes a tombstone. The page leaves every list, every read and all delivery
     * at once, and its slug is immediately free for another page — the unique
     * index counts live rows only. Nothing is erased: the translations, blocks,
     * edit state, revisions, comments and preview grants that hang off the page
     * all keep their rows, because their `on delete cascade` belongs to a hard
     * delete and this is not one. So a page comes back intact through `POST
     * /pages/pages/{id}/restore`, and until then it is listed in the trash at
     * `GET /pages/pages?deleted=only`; `POST /pages/pages/{id}/purge` or `POST
     * /pages/pages/trash/empty` deletes it for good. Announced as `page.trashed`,
     * with the page id as `topic_id`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/pages/{id}'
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
     * One page RECORD: what it is called, where it routes, what type it is, which
     * revision is live. Not its content — the blocks are not on this row and no
     * expansion here returns them. The editor reads them with `GET
     * /pages/editor/{page_id}/state`, a renderer with `GET /pages/delivery/page`.
     * A soft-deleted page answers 404 exactly like one that never existed, so
     * this is also the check for whether an id is still good.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pagesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/pages/{id}'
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
     * Corrects the page RECORD — the six fields an editor changes without
     * opening the visual editor, which are `title`, `slug`, `route`, `status`,
     * `meta` and `bundle`, and no others. The page as `GET /pages/pages/{id}`
     * answered it may be sent back whole with some of those changed: every other
     * field of the read is dropped when it repeats the record and refused with
     * 400 when it says something else (`store_owned_field` for `id` and
     * `tenant_id`, `read_only_field` for the rest, `details.field` naming it),
     * and a body that changes nothing is answered with the record and writes
     * nothing. A key that is neither one of the six nor a field of the read is
     * refused with 400 (`unknown_field`, naming the keys) and nothing is written
     * — only `_actor` and `at`, which every write may carry, are accepted
     * besides. The block tree is unreachable from here by design: content moves
     * only through the editor's mutation log, so a caller cannot half-edit a page
     * behind the undo history's back. Two consequences worth knowing before you
     * call it: a slug and a route are each unique among live pages, so claiming
     * one that is held answers 409; and a page becomes published only through
     * `POST /pages/editor/{page_id}/publish`, which writes the revision delivery
     * serves — writing `status: published` here onto a page that is not
     * published is refused with 400, while a published page may be sent the
     * status it already has. Setting a published page back to draft announces
     * `page.unpublished`, and archiving a page announces `page.archived`.
     *
     * @param string $id
     * @param ?array $actor
     * @param array|\Revenexx\Omitted|null $analyzeIgnored
     * @param ?string $bundle
     * @param string|\Revenexx\Omitted|null $createdAt
     * @param string|\Revenexx\Omitted|null $createdBy
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param array|\Revenexx\Omitted|null $hostOptions
     * @param string|\Revenexx\Omitted|null $idBody
     * @param ?array $meta
     * @param string|\Revenexx\Omitted|null $publishedRevisionId
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param string|\Revenexx\Omitted|null $route
     * @param string|\Revenexx\Omitted|null $searchText
     * @param string|\Revenexx\Omitted|null $slug
     * @param string|\Revenexx\Omitted|null $sourceLanguage
     * @param ?PageStatus $status
     * @param string|\Revenexx\Omitted|null $tenantId
     * @param ?string $title
     * @param string|\Revenexx\Omitted|null $updatedAt
     * @param string|\Revenexx\Omitted|null $updatedBy
     * @param PageUpdateRequestSite|\Revenexx\Omitted|null $site
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesUpdate(string $id, ?array $actor = null, array|\Revenexx\Omitted|null $analyzeIgnored = \Revenexx\Omitted::Value, ?string $bundle = null, string|\Revenexx\Omitted|null $createdAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $createdBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $hostOptions = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $idBody = \Revenexx\Omitted::Value, ?array $meta = null, string|\Revenexx\Omitted|null $publishedRevisionId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $route = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $searchText = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $slug = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceLanguage = \Revenexx\Omitted::Value, ?PageStatus $status = null, string|\Revenexx\Omitted|null $tenantId = \Revenexx\Omitted::Value, ?string $title = null, string|\Revenexx\Omitted|null $updatedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $updatedBy = \Revenexx\Omitted::Value, PageUpdateRequestSite|\Revenexx\Omitted|null $site = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/pages/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($analyzeIgnored !== \Revenexx\Omitted::Value) {
            $apiParams['analyze_ignored'] = $analyzeIgnored;
        }
        if (!is_null($bundle)) {
            $apiParams['bundle'] = $bundle;
        }
        if ($createdAt !== \Revenexx\Omitted::Value) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($createdBy !== \Revenexx\Omitted::Value) {
            $apiParams['created_by'] = $createdBy;
        }
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($hostOptions !== \Revenexx\Omitted::Value) {
            $apiParams['host_options'] = $hostOptions;
        }
        if ($idBody !== \Revenexx\Omitted::Value) {
            $apiParams['id'] = $idBody;
        }
        if (!is_null($meta)) {
            $apiParams['meta'] = $meta;
        }
        if ($publishedRevisionId !== \Revenexx\Omitted::Value) {
            $apiParams['published_revision_id'] = $publishedRevisionId;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($route !== \Revenexx\Omitted::Value) {
            $apiParams['route'] = $route;
        }
        if ($searchText !== \Revenexx\Omitted::Value) {
            $apiParams['search_text'] = $searchText;
        }
        if ($site !== \Revenexx\Omitted::Value) {
            $apiParams['site'] = $site;
        }
        if ($slug !== \Revenexx\Omitted::Value) {
            $apiParams['slug'] = $slug;
        }
        if ($sourceLanguage !== \Revenexx\Omitted::Value) {
            $apiParams['source_language'] = $sourceLanguage;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if ($tenantId !== \Revenexx\Omitted::Value) {
            $apiParams['tenant_id'] = $tenantId;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if ($updatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['updated_at'] = $updatedAt;
        }
        if ($updatedBy !== \Revenexx\Omitted::Value) {
            $apiParams['updated_by'] = $updatedBy;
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
     * Creates a new page from what the source SHOWS: its blocks as they stand,
     * which after a publish are the live tree, every language's title, its type,
     * language, display options and metadata. An open draft on the source is not
     * copied — it lives in the source's edit state, not in its blocks. Every
     * block of the copy gets a new id, so editing the copy never touches the
     * source, while a block that references a library item keeps referencing it.
     * The copy is unpublished, has no revisions and no edit state, and starts at
     * default_page_status. With an empty body (`{}`) its title is the source's
     * plus a copy suffix in the source language and it has no slug, so it
     * collides with nothing.
     *
     * @param string $id
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $slug
     * @param ?string $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesDuplicate(string $id, ?array $actor = null, string|\Revenexx\Omitted|null $slug = \Revenexx\Omitted::Value, ?string $title = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/pages/{id}/duplicate'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($slug !== \Revenexx\Omitted::Value) {
            $apiParams['slug'] = $slug;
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
     * Deletes one page in the trash for good, with everything that hangs off it
     * — its translations, blocks, edit state and its log, revisions, comments
     * and preview grants. It cannot be restored afterwards, and it is announced
     * as `page.deleted`. Only a page already in the trash: a live page is refused
     * with 409, so destroying one always takes a DELETE first. The back office's
     * right, never a buyer's.
     *
     * @param string $id
     * @param ?array $actor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesPurge(string $id, ?array $actor = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/pages/{id}/purge'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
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
     * Clears the tombstone, and that is the whole restore: a soft delete never
     * touched the translations, blocks, edit state, revisions, comments or
     * preview grants, so the page returns to every list, read and delivery
     * exactly as it was, including its published revision. Only the slug and the
     * route can have moved on — deleting freed both, so another live page may
     * hold one now. Then the page stays in the trash and the call answers 409;
     * free or change the other page's slug or route and restore again. A restore
     * is announced as `page.restored`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/pages/{id}/restore'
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
     * One entry per publication, newest first, which is the order a history is
     * read in and the one this route sorts by unless `order` says otherwise. The
     * `snapshot` — the whole published page, in every language — is
     * deliberately not in the index: it is page-sized, and nothing that renders a
     * history needs it.
     *
     * @param string $id
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $label
     * @param ?string $createdBy
     * @param ?string $createdByName
     * @param ?string $createdAt
     * @throws RevenexxException
     * @return array
     */
    public function pagesRevisions(string $id, ?int $limit = null, ?int $offset = null, ?string $order = null, ?string $label = null, ?string $createdBy = null, ?string $createdByName = null, ?string $createdAt = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/pages/{id}/revisions'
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
        if (!is_null($label)) {
            Client::appendQuery($apiQuery, 'label', $label, 'form', true, false);
        }
        if (!is_null($createdBy)) {
            Client::appendQuery($apiQuery, 'created_by', $createdBy, 'form', true, false);
        }
        if (!is_null($createdByName)) {
            Client::appendQuery($apiQuery, 'created_by_name', $createdByName, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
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
     * The library items of the bundle `popup` — the Cockpit list, and the read
     * the campaigns calendar makes for one campaign (`?campaign_ref=`). Never a
     * soft-deleted one.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $campaignRef
     * @throws RevenexxException
     * @return array
     */
    public function pagesPopupsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $campaignRef = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/popups'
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
        if (!is_null($campaignRef)) {
            Client::appendQuery($apiQuery, 'campaign_ref', $campaignRef, 'form', true, false);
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
     * A pop-up is a library item of the bundle `popup`: `tree` is its content
     * (edited like any library item), `popup` how it appears, `campaign_ref` the
     * campaign it counts for. The settings are checked here; the storefront reads
     * the live ones from `GET /pages/delivery/popups`.
     *
     * @param string $label
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param ?array $metadata
     * @param ?array $popup
     * @param ?array $tree
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesPopupsCreate(string $label, ?array $actor = null, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, ?array $metadata = null, ?array $popup = null, ?array $tree = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/popups'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        $apiParams['label'] = $label;
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($popup)) {
            $apiParams['popup'] = $popup;
        }
        if (!is_null($tree)) {
            $apiParams['tree'] = $tree;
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
     * Partial update. `popup` is merged over what is stored and then checked
     * whole, so a caller may send only what it changes; `campaign_ref: null`
     * releases it from its campaign.
     *
     * @param string $id
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param ?string $label
     * @param ?array $metadata
     * @param ?array $popup
     * @param ?array $tree
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesPopupsUpdate(string $id, ?array $actor = null, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, ?string $label = null, ?array $metadata = null, ?array $popup = null, ?array $tree = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/popups/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($popup)) {
            $apiParams['popup'] = $popup;
        }
        if (!is_null($tree)) {
            $apiParams['tree'] = $tree;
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
     * The target of a theme install: hand it the theme's default pages, menus,
     * library items and site settings. In `fill` mode — the default — it
     * creates whatever is missing and leaves everything else alone: idempotent by
     * page `slug`, menu key, library item label and setting key, so re-running
     * after a theme update adds only the new ones and never overwrites what an
     * editor has since changed, and a setting the tenant has set keeps its value.
     * In `reset` mode every section the body carries REPLACES the tenant's own
     * content of that kind: the live pages, menus or library items are
     * soft-deleted first, exactly as their delete does it — so they wait in the
     * trash and can be restored — and the site settings are removed, then the
     * section is seeded as in fill. A section the body leaves out is not touched
     * in either mode, and nothing reaches beyond the calling tenant. A seeded
     * page is published on the spot, immediately servable by delivery: the
     * default_page_status setting deliberately does not apply, because a theme
     * that activates with invisible pages looks broken.
     *
     * @param ?array $actor
     * @param array|\Revenexx\Omitted|null $library
     * @param array|\Revenexx\Omitted|null $menus
     * @param ?SeedRequestMode $mode
     * @param array|\Revenexx\Omitted|null $pages
     * @param array|\Revenexx\Omitted|null $settings
     * @param PageSite|\Revenexx\Omitted|null $site
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesSeed(?array $actor = null, array|\Revenexx\Omitted|null $library = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $menus = \Revenexx\Omitted::Value, ?SeedRequestMode $mode = null, array|\Revenexx\Omitted|null $pages = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $settings = \Revenexx\Omitted::Value, PageSite|\Revenexx\Omitted|null $site = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/seed'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($library !== \Revenexx\Omitted::Value) {
            $apiParams['library'] = $library;
        }
        if ($menus !== \Revenexx\Omitted::Value) {
            $apiParams['menus'] = $menus;
        }
        if (!is_null($mode)) {
            $apiParams['mode'] = $mode;
        }
        if ($pages !== \Revenexx\Omitted::Value) {
            $apiParams['pages'] = $pages;
        }
        if ($settings !== \Revenexx\Omitted::Value) {
            $apiParams['settings'] = $settings;
        }
        if ($site !== \Revenexx\Omitted::Value) {
            $apiParams['site'] = $site;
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
     * Every site setting the tenant has set, ordered by key — what a theme
     * styles the whole storefront with: its appearance, its design tokens, its
     * custom CSS. Not paged: a tenant holds a handful of keys, and this is the
     * whole set in one read. A key nobody set is simply absent here; `GET
     * /pages/delivery/site-settings` is the read that answers it as `null`.
     *
     * @param ?PageSite $site
     * @throws RevenexxException
     * @return array
     */
    public function pagesSettingsSiteList(?PageSite $site = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/settings/site'
        );

        $apiQuery = [];
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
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
     * Takes the value away, so the key reads as unset again — absent from the
     * list, `null` on delivery, which is where a theme falls back to its own
     * default. Not a tombstone: there is nothing to restore, and setting the key
     * again starts afresh.
     *
     * @param string $key
     * @param ?PageSite $site
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesSettingsSiteDelete(string $key, ?PageSite $site = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/pages/settings/site/{key}'
        );

        $apiQuery = [];
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
        }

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
     * One key, with who set it and when. A key the tenant never set answers 404
     * rather than an empty value, so an editor can tell "not set" from "set to
     * nothing".
     *
     * @param string $key
     * @param ?PageSite $site
     * @throws RevenexxException
     * @return array
     */
    public function pagesSettingsSiteGet(string $key, ?PageSite $site = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/pages/settings/site/{key}'
        );

        $apiQuery = [];
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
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
     * Stores the value under the key, creating the key or replacing its value —
     * both answer 200 with the stored row, because after either call the key
     * holds exactly what was sent. The value is replaced whole, never merged. A
     * key of the tenant's own holds any JSON; the three keys every storefront
     * theme reads are refused in another shape — `appearance` and `design` take
     * an object, `customCss` a string. A tenant holds at most 200 keys, the most
     * one read answers: a new key beyond them is refused with 409, while the keys
     * already held can always be set again. It reaches every storefront of the
     * tenant at once, through `GET /pages/delivery/site-settings`.
     *
     * @param string $key
     * @param mixed $value
     * @param ?array $actor
     * @param ?PageSite $site
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesSettingsSitePut(string $key, mixed $value, ?array $actor = null, ?PageSite $site = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/pages/settings/site/{key}'
        );

        $apiQuery = [];
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
        }

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        $apiParams['value'] = $value;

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
     * Which records render with which page: one entry per product or category
     * that has a page of its own as its template. Every other record renders with
     * the theme's default template, so an absent record is not an error. Filter
     * by `resource_type` for one kind of record, by `page_slug` for everything
     * one page is the template of.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $resourceType
     * @param ?string $pageSlug
     * @throws RevenexxException
     * @return array
     */
    public function pagesTemplateAssignmentsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $resourceType = null, ?string $pageSlug = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/template-assignments'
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
        if (!is_null($resourceType)) {
            Client::appendQuery($apiQuery, 'resource_type', $resourceType, 'form', true, false);
        }
        if (!is_null($pageSlug)) {
            Client::appendQuery($apiQuery, 'page_slug', $pageSlug, 'form', true, false);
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
     * Takes the page away from the record, which then renders with the theme's
     * default template again. The page itself is not touched. Not a tombstone:
     * the assignment is gone, and assigning a page again starts afresh.
     *
     * @param string $resourceType
     * @param string $resourceId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesTemplateAssignmentsDelete(string $resourceType, string $resourceId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{resource_type}', '{resource_id}'],
            [\rawurlencode(Client::simpleValue($resourceType, false, false)), \rawurlencode(Client::simpleValue($resourceId, false, false))],
            '/v1/pages/template-assignments/{resource_type}/{resource_id}'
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
     * Makes a page the template one record renders with, replacing any page
     * assigned before — the record is the address, so a second PUT moves it
     * rather than adding another. The page is named by its slug and has to be a
     * live page when the call is made; it need not be published yet, but the
     * storefront only uses it once it is. Answers 200 with the stored assignment
     * either way.
     *
     * @param string $resourceType
     * @param string $resourceId
     * @param string $pageSlug
     * @param ?array $actor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesTemplateAssignmentsPut(string $resourceType, string $resourceId, string $pageSlug, ?array $actor = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{resource_type}', '{resource_id}'],
            [\rawurlencode(Client::simpleValue($resourceType, false, false)), \rawurlencode(Client::simpleValue($resourceId, false, false))],
            '/v1/pages/template-assignments/{resource_type}/{resource_id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        $apiParams['pageSlug'] = $pageSlug;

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
     * The filters are the ones listed here and no others — any other query key
     * is refused with 400 (`unknown_filter`), the blocks (`tree`) among them.
     * Each is an exact match: `?page_bundle=standard&field_name=content` is how a
     * picker asks for the templates offered in one place, and
     * `?page_bundle=standard&is_page_default=true` is how a "new page" flow finds
     * the one to suggest — at most one per type. `?is_default=true` lists the
     * editor's block defaults, which are never a page's starting point.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $label
     * @param ?string $description
     * @param ?string $pageBundle
     * @param ?string $fieldName
     * @param ?bool $isDefault
     * @param ?bool $isPageDefault
     * @param ?string $createdBy
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function pagesTemplatesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $label = null, ?string $description = null, ?string $pageBundle = null, ?string $fieldName = null, ?bool $isDefault = null, ?bool $isPageDefault = null, ?string $createdBy = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/templates'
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
        if (!is_null($label)) {
            Client::appendQuery($apiQuery, 'label', $label, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($pageBundle)) {
            Client::appendQuery($apiQuery, 'page_bundle', $pageBundle, 'form', true, false);
        }
        if (!is_null($fieldName)) {
            Client::appendQuery($apiQuery, 'field_name', $fieldName, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
        }
        if (!is_null($isPageDefault)) {
            Client::appendQuery($apiQuery, 'is_page_default', $isPageDefault, 'form', true, false);
        }
        if (!is_null($createdBy)) {
            Client::appendQuery($apiQuery, 'created_by', $createdBy, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * Removes the template row outright. This is the one delete in the app that
     * is not a tombstone — `templates` carries no `deleted_at` — so it cannot
     * be undone and the id will not come back. Nothing else breaks by it: pages
     * built from the template hold their own copy of the blocks and never
     * referenced the row.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesTemplatesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/templates/{id}'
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
     * The blocks a page would START from if an editor picked this template —
     * read it to preview the insert. A template is a COPY source, the opposite of
     * a library item: nothing links back from the pages already built from it, so
     * this tells you what future pages get and nothing about existing ones.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pagesTemplatesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/templates/{id}'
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
     * Edits what a future page will start from. Because templates copy rather
     * than share, this reaches nothing that already exists — pages built from
     * it keep the blocks they were handed, which is exactly the property that
     * makes a template safe to edit and a library item dangerous. Two fields mark
     * a template, and they mean different things: `is_default` is the page
     * editor's block default (auto-applied when a block of its type is added, so
     * only for a single-block template), and `is_page_default` is the starting
     * point a "new page" dialog suggests for its `page_bundle`. A type has at
     * most one starting point: naming a second answers 409 with the one in the
     * way in `details.existing`, so unset it there first.
     *
     * @param string $id
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $fieldName
     * @param ?bool $isDefault
     * @param bool|\Revenexx\Omitted|null $isPageDefault
     * @param ?string $label
     * @param string|\Revenexx\Omitted|null $pageBundle
     * @param ?array $tree
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesTemplatesPatch(string $id, ?array $actor = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $fieldName = \Revenexx\Omitted::Value, ?bool $isDefault = null, bool|\Revenexx\Omitted|null $isPageDefault = \Revenexx\Omitted::Value, ?string $label = null, string|\Revenexx\Omitted|null $pageBundle = \Revenexx\Omitted::Value, ?array $tree = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/templates/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($fieldName !== \Revenexx\Omitted::Value) {
            $apiParams['field_name'] = $fieldName;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($isPageDefault !== \Revenexx\Omitted::Value) {
            $apiParams['is_page_default'] = $isPageDefault;
        }
        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }
        if ($pageBundle !== \Revenexx\Omitted::Value) {
            $apiParams['page_bundle'] = $pageBundle;
        }
        if (!is_null($tree)) {
            $apiParams['tree'] = $tree;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * Edits what a future page will start from. Because templates copy rather
     * than share, this reaches nothing that already exists — pages built from
     * it keep the blocks they were handed, which is exactly the property that
     * makes a template safe to edit and a library item dangerous. Two fields mark
     * a template, and they mean different things: `is_default` is the page
     * editor's block default (auto-applied when a block of its type is added, so
     * only for a single-block template), and `is_page_default` is the starting
     * point a "new page" dialog suggests for its `page_bundle`. A type has at
     * most one starting point: naming a second answers 409 with the one in the
     * way in `details.existing`, so unset it there first.
     *
     * @param string $id
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $fieldName
     * @param ?bool $isDefault
     * @param bool|\Revenexx\Omitted|null $isPageDefault
     * @param ?string $label
     * @param string|\Revenexx\Omitted|null $pageBundle
     * @param ?array $tree
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesTemplatesUpdate(string $id, ?array $actor = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $fieldName = \Revenexx\Omitted::Value, ?bool $isDefault = null, bool|\Revenexx\Omitted|null $isPageDefault = \Revenexx\Omitted::Value, ?string $label = null, string|\Revenexx\Omitted|null $pageBundle = \Revenexx\Omitted::Value, ?array $tree = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pages/templates/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($fieldName !== \Revenexx\Omitted::Value) {
            $apiParams['field_name'] = $fieldName;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($isPageDefault !== \Revenexx\Omitted::Value) {
            $apiParams['is_page_default'] = $isPageDefault;
        }
        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }
        if ($pageBundle !== \Revenexx\Omitted::Value) {
            $apiParams['page_bundle'] = $pageBundle;
        }
        if (!is_null($tree)) {
            $apiParams['tree'] = $tree;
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
     * Discovery for the vocabulary routes: the enums this app publishes, each
     * with its name, its title and what it is for, and none of them unpacked —
     * the permitted values are not on this route, only on the one that serves a
     * single vocabulary. Names: edit-state-statuses, page-statuses, sites,
     * translation-statuses. Fetch one with GET /pages/vocabularies/{name}; a
     * client holding the qualified pair 'pages.<name>' builds that URL from the
     * pair alone.
     *
     * @throws RevenexxException
     * @return array
     */
    public function pagesVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/vocabularies'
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
     * One vocabulary unpacked: every value the column permits, each with the
     * title to show for it, the sentence explaining it and the badge tone to
     * render it in — everything a select or a status pill needs, so nothing
     * downstream keeps its own copy of the labels. The values are read out of the
     * column's CHECK constraint, so the served set IS the enforced set and the
     * two cannot drift — a value added to the constraint appears here even
     * before anyone labels it, titled from its own key. Values come back in
     * constraint order, which is the order a select should offer. 'closed' says
     * the set is exhaustive, so a value outside it is stale data rather than a
     * missing label. Names: edit-state-statuses, page-statuses, sites,
     * translation-statuses.
     *
     * @param PagesVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function pagesVocabulariesGet(PagesVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/pages/vocabularies/{name}'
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
