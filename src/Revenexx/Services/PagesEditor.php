<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PageEditStateStatus;

class PagesEditor extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The drafts overview — the "what is unpublished right now" list, across
     * every page: who holds it, since when, and whether it is parked for a date.
     * Always newest-first — this route does not read `order`. An edit state
     * whose page has been deleted is dropped from `items` but still counted in
     * `total`.
     *
     * @param ?PageEditStateStatus $status
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorEditStates(?PageEditStateStatus $status = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/editor/edit-states'
        );

        $apiQuery = [];
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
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
     * The translation is the tenant's provider's, not this app's, and a tenant
     * that has configured none gets no translation at all. The endpoint comes
     * from the tenant setting `translate_endpoint` (PAGES_TRANSLATE_ENDPOINT
     * remains a fallback). The bearer token does NOT: the gateway masks every
     * setting flagged `sensitive`, so a key stored as one could never be read
     * back — it stays the PAGES_TRANSLATE_KEY function secret. This app does
     * not translate anything itself; it forwards `items` and hands the answer
     * back.
     *
     * @param ?array $actor
     * @param array|\Revenexx\Omitted|null $items
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorTranslate(?array $actor = null, array|\Revenexx\Omitted|null $items = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/editor/translate'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($items !== \Revenexx\Omitted::Value) {
            $apiParams['items'] = $items;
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
     * Per-user editor preferences — one row per user, scoped to this app. Not
     * tenant configuration: nothing here changes what the API does, only how one
     * person's editor looks.
     *
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorUserSettingsGet(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/editor/user-settings'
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
     * Replaces the caller's preferences wholesale — this is not a merge, so
     * send the whole bag.
     *
     * @param ?array $actor
     * @param array|\Revenexx\Omitted|null $settings
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorUserSettingsPut(?array $actor = null, array|\Revenexx\Omitted|null $settings = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/editor/user-settings'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($settings !== \Revenexx\Omitted::Value) {
            $apiParams['settings'] = $settings;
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
     * Undo and redo. The pointer is the edit state's `current_index`, the
     * position in the mutation log the page is materialized at, and this route is
     * the only thing that moves it — `GET …/state?index=` looks at another
     * position without going there. The log itself is never rewritten — only
     * the pointer moves — so redo stays available until the next change is
     * appended.
     *
     * @param string $pageId
     * @param int $index
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $langcode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorHistory(string $pageId, int $index, ?array $actor = null, string|\Revenexx\Omitted|null $langcode = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/history'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        $apiParams['index'] = $index;
        if ($langcode !== \Revenexx\Omitted::Value) {
            $apiParams['langcode'] = $langcode;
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
     * The cheap poll behind "someone else is editing this page": one integer, the
     * moment the open edit state last moved, in epoch seconds rather than as a
     * timestamp so a comparison is a subtraction. Compare it with the `updatedAt`
     * you last saw and re-fetch the state only when it moved.
     *
     * @param string $pageId
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorLastChanged(string $pageId): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/last-changed'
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
     * Take one change out of the replay without deleting it — "what would the
     * page look like without this edit". The entry stays in the history and can
     * be switched back on.
     *
     * @param string $pageId
     * @param bool $enabled
     * @param int $index
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $langcode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorMutationStatus(string $pageId, bool $enabled, int $index, ?array $actor = null, string|\Revenexx\Omitted|null $langcode = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/mutation-status'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        $apiParams['enabled'] = $enabled;
        $apiParams['index'] = $index;
        if ($langcode !== \Revenexx\Omitted::Value) {
            $apiParams['langcode'] = $langcode;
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
     * The one way page CONTENT changes. Each call appends one entry to the
     * append-only log and answers the whole re-materialized state, so a client
     * never re-fetches. A page nobody has opened yet needs no separate call to
     * open it: the first mutation creates the edit state and takes ownership of
     * it, and every later one asks for that ownership, so a second person editing
     * the same page is refused until they take it over. Appending while the
     * pointer sits mid-history discards the redo branch, exactly as an editor
     * expects.
     *
     * @param string $pageId
     * @param string $plugin
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $langcode
     * @param array|\Revenexx\Omitted|null $payload
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorMutate(string $pageId, string $plugin, ?array $actor = null, string|\Revenexx\Omitted|null $langcode = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $payload = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/mutations'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if ($langcode !== \Revenexx\Omitted::Value) {
            $apiParams['langcode'] = $langcode;
        }
        if ($payload !== \Revenexx\Omitted::Value) {
            $apiParams['payload'] = $payload;
        }
        $apiParams['plugin'] = $plugin;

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
     * Mints a link that shows this page's current edit state — the UNPUBLISHED
     * one — to somebody without an editor account. The token is the whole
     * credential — anyone holding it sees the page — so it expires, and a new
     * one is cheap.
     *
     * @param string $pageId
     * @param ?array $actor
     * @param ?int $ttlHours
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorPreviewGrant(string $pageId, ?array $actor = null, ?int $ttlHours = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/preview-grant'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if (!is_null($ttlHours)) {
            $apiParams['ttlHours'] = $ttlHours;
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
     * Four things in one call: the mutation log is replayed into a finished block
     * tree, that tree is snapshotted into a new revision, the page's canonical
     * blocks are replaced by it, and the edit state is archived — so the page
     * comes out of this with nothing unpublished and the working copy behind it
     * closed rather than deleted. The revision is written FIRST and the canonical
     * blocks replaced after, so a failure mid-way leaves the page recoverable.
     * Block uuids survive, which is why comments anchored to a block outlive the
     * publish. With `dry_run: true` nothing of this happens: the call answers
     * what it would put live — the page, its languages, the revision it
     * replaces and what changes — and the state the page would be left with,
     * without the new revision's id.
     *
     * @param string $pageId
     * @param ?array $actor
     * @param bool|\Revenexx\Omitted|null $force
     * @param string|\Revenexx\Omitted|null $label
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorPublish(string $pageId, ?array $actor = null, bool|\Revenexx\Omitted|null $force = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $label = \Revenexx\Omitted::Value, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/publish'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        if ($force !== \Revenexx\Omitted::Value) {
            $apiParams['force'] = $force;
        }
        if ($label !== \Revenexx\Omitted::Value) {
            $apiParams['label'] = $label;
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
     * Throws the whole working copy away: the edit state row is deleted and its
     * mutation log with it, so the history goes too — this is not an undo and
     * cannot itself be undone. Unlike publishing, which archives the edit state,
     * nothing of it survives to be reopened. The published page is untouched.
     *
     * @param string $pageId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorRevert(string $pageId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/revert'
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
     * Gated on the tenant setting `enable_scheduled_publishing`, which is off by
     * default: nothing in the platform publishes a scheduled edit state yet, so a
     * date accepted here would be a promise the app cannot keep. Every editor
     * state carries `features.scheduledPublishing` so the control can be hidden
     * rather than the refusal discovered.
     *
     * @param string $pageId
     * @param string $scheduledAt
     * @param ?array $actor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorSchedule(string $pageId, string $scheduledAt, ?array $actor = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/schedule'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($actor)) {
            $apiParams['_actor'] = $actor;
        }
        $apiParams['scheduledAt'] = $scheduledAt;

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
     * The one call the visual editor boots on, and the only place the UNPUBLISHED
     * page can be seen whole: the canonical blocks with every enabled mutation of
     * the log replayed over them, the resulting field lists, the mutation history
     * itself, who owns the edit state and where the undo pointer sits, and the
     * tenant's editor feature flags. `langcode` decides which language the props
     * resolve in, falling back to the page's source language. `index` replays the
     * log up to a given position instead of the current one, which is how the
     * editor previews an undo without performing it — it changes nothing, so it
     * is safe to call at any position. Reading this creates nothing either: a
     * page nobody has opened answers with a null `editState`, an empty history,
     * and the published blocks as they stand.
     *
     * @param string $pageId
     * @param ?string $langcode
     * @param ?int $index
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorState(string $pageId, ?string $langcode = null, ?int $index = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/state'
        );

        $apiQuery = [];
        if (!is_null($langcode)) {
            Client::appendQuery($apiQuery, 'langcode', $langcode, 'form', true, false);
        }
        if (!is_null($index)) {
            Client::appendQuery($apiQuery, 'index', $index, 'form', true, false);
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
     * One page has one writer. This is how the second person gets the pen — the
     * previous owner is notified rather than silently locked out.
     *
     * @param string $pageId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorTakeOwnership(string $pageId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/take-ownership'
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
     * Freezes a selection into a reusable starting point. The blocks are read out
     * of the page's CURRENT edit state rather than out of what is published, so a
     * template can be cut from work in progress and the uuids you send are the
     * ones the editor is showing. Unlike making a block reusable, this COPIES:
     * pages later made from the template are independent of it and of each other.
     *
     * @param string $pageId
     * @param string $label
     * @param array $uuids
     * @param ?array $actor
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $fieldName
     * @param bool|\Revenexx\Omitted|null $isDefault
     * @param string|\Revenexx\Omitted|null $pageBundle
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorTemplatesCreate(string $pageId, string $label, array $uuids, ?array $actor = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $fieldName = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $isDefault = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $pageBundle = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/templates'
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
            $apiParams['fieldName'] = $fieldName;
        }
        if ($isDefault !== \Revenexx\Omitted::Value) {
            $apiParams['isDefault'] = $isDefault;
        }
        $apiParams['label'] = $label;
        if ($pageBundle !== \Revenexx\Omitted::Value) {
            $apiParams['pageBundle'] = $pageBundle;
        }
        $apiParams['uuids'] = $uuids;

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
     * Takes a parked edit state back to `active` and clears its date, so the
     * scheduled publication simply does not happen. The work is not touched —
     * the mutation log, the undo position and the owner all stay as they were —
     * and the page can then be published by hand or scheduled again for a
     * different date. Like every other write to an edit state it asks for
     * ownership, and a page with no open edit state answers 404 rather than
     * pretending to have cancelled something.
     *
     * @param string $pageId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pagesEditorUnschedule(string $pageId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{page_id}'],
            [\rawurlencode(Client::simpleValue($pageId, false, false))],
            '/v1/pages/editor/{page_id}/unschedule'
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
}
