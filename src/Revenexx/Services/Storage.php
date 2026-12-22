<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\StoreAssetRequestVisibility;
use Revenexx\Enums\AssetUpdateVisibility;
use Revenexx\Enums\CreateUploadRequestVisibility;

class Storage extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * List the media assets in this tenant, newest first. Narrow the list with
     * `filter[folder_id]`, `filter[kind]`, `filter[status]` and a
     * `filter[created_at][gte]`/`[lte]` range; search original names, display
     * names, alt text and descriptions with `search`; order by `created_at`,
     * `size_bytes` or `original_name` (prefix with `-` to reverse). One page is
     * returned, 50 records by default and 200 at most.
     *
     * Records only: no file content is returned — fetch bytes with
     * `GET /assets/{id}/download` or hand out a link with
     * `POST /assets/{id}/sign`. Deleted assets are not listed.
     *
     * @param ?string $search
     * @throws RevenexxException
     * @return array
     */
    public function assetIndex(?string $search = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/assets'
        );

        $apiQuery = [];
        if (!is_null($search)) {
            Client::appendQuery($apiQuery, 'search', $search, 'form', true, false);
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
     * Upload one file into this tenant's media library. The file is checked
     * against the tenant's single-file limit and its remaining storage quota,
     * its media type is sniffed from the content rather than trusted from the
     * request, and it is virus-scanned before anything is written. The stored
     * asset comes back with status `pending_processing`; metadata extraction
     * finishes asynchronously and moves it to `available`. `folder_id`,
     * `visibility`, `alt_text`, `description`, `display_name` and `tags` are
     * applied on the way in; set `unpack` to also queue an uploaded archive's
     * members for ingestion.
     *
     * Every call creates a new asset — this never replaces the content of an
     * existing one — and it takes exactly one file. Use `POST /assets/bulk` for
     * several.
     *
     * @param InputFile $file
     * @param string|\Revenexx\Omitted|null $altText
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $displayName
     * @param string|\Revenexx\Omitted|null $folderId
     * @param bool|\Revenexx\Omitted|null $keepArchive
     * @param array|\Revenexx\Omitted|null $tags
     * @param bool|\Revenexx\Omitted|null $unpack
     * @param StoreAssetRequestVisibility|\Revenexx\Omitted|null $visibility
     * @throws RevenexxException
     * @return array
     */
    public function assetStore(InputFile $file, string|\Revenexx\Omitted|null $altText = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $displayName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $folderId = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $keepArchive = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $tags = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $unpack = \Revenexx\Omitted::Value, StoreAssetRequestVisibility|\Revenexx\Omitted|null $visibility = \Revenexx\Omitted::Value, ?callable $onProgress = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/assets'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($altText !== \Revenexx\Omitted::Value) {
            $apiParams['alt_text'] = $altText;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($displayName !== \Revenexx\Omitted::Value) {
            $apiParams['display_name'] = $displayName;
        }
        $apiParams['file'] = $file;
        if ($folderId !== \Revenexx\Omitted::Value) {
            $apiParams['folder_id'] = $folderId;
        }
        if ($keepArchive !== \Revenexx\Omitted::Value) {
            $apiParams['keep_archive'] = $keepArchive;
        }
        if ($tags !== \Revenexx\Omitted::Value) {
            $apiParams['tags'] = $tags;
        }
        if ($unpack !== \Revenexx\Omitted::Value) {
            $apiParams['unpack'] = $unpack;
        }
        if ($visibility !== \Revenexx\Omitted::Value) {
            $apiParams['visibility'] = $visibility;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'multipart/form-data';
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        if ($onProgress !== null) {
            $onProgress([
                '$id' => \is_array($apiResponse) ? ($apiResponse['$id'] ?? null) : null,
                'progress' => 100,
                'sizeUploaded' => Client::payloadSize($apiParams),
                'chunksTotal' => 1,
                'chunksUploaded' => 1,
            ]);
        }

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Upload a batch of files in one request under `files`, each ingested
     * exactly as `POST /assets` ingests a single file. The batch is rejected as
     * a whole when it carries no files, more files than one request may carry,
     * or too many bytes in total. Past that point every file is attempted
     * independently and the call answers 207 with a `results` entry per file:
     * either the created asset or the error that rejected it. A partial failure
     * is therefore a successful call, not an error status — read `results`.
     *
     * Only `folder_id` and `visibility` apply, and they apply to the whole
     * batch; per-file metadata is not accepted here. Set it afterwards with
     * `PATCH /assets/{id}`.
     *
     * @param ?string $folderId
     * @param ?string $visibility
     * @throws RevenexxException
     * @return array
     */
    public function assetBulk(?string $folderId = null, ?string $visibility = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/assets/bulk'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($folderId)) {
            $apiParams['folder_id'] = $folderId;
        }
        if (!is_null($visibility)) {
            $apiParams['visibility'] = $visibility;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Soft-delete an asset: it stops being listed and served, its status
     * becomes `soft_deleted`, and it is scheduled for permanent deletion once
     * the retention window has passed. Until then `POST /assets/{id}/restore`
     * brings it back.
     *
     * The stored file is not erased at this point and its bytes still count
     * against the tenant's storage quota — use `DELETE /assets/{id}/permanent`
     * to erase it and free the quota immediately.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function assetDestroy(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Fetch one asset's record by id: name, folder, media type, size, status,
     * tags, the extracted metadata and the delivery URL (null for a private
     * asset, which is reachable only through a signed URL). Metadata only — the
     * bytes are served by `GET /assets/{id}/download`. A deleted asset is not
     * visible here until `POST /assets/{id}/restore` brings it back.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function assetShow(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}'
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
     * Change an asset's metadata: `display_name`, `alt_text`, `description`,
     * `visibility` and `tags`. Sending `folder_id` moves it and sending `name`
     * renames it; either re-derives the asset's public delivery path, so links
     * built from the old path stop resolving. Only the fields present in the
     * request are touched.
     *
     * The stored file itself is never modified here — to change the content,
     * upload a new asset.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $altText
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $displayName
     * @param string|\Revenexx\Omitted|null $folderId
     * @param string|\Revenexx\Omitted|null $name
     * @param array|\Revenexx\Omitted|null $tags
     * @param AssetUpdateVisibility|\Revenexx\Omitted|null $visibility
     * @throws RevenexxException
     * @return array
     */
    public function assetUpdate(string $id, string|\Revenexx\Omitted|null $altText = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $displayName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $folderId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $tags = \Revenexx\Omitted::Value, AssetUpdateVisibility|\Revenexx\Omitted|null $visibility = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($altText !== \Revenexx\Omitted::Value) {
            $apiParams['alt_text'] = $altText;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($displayName !== \Revenexx\Omitted::Value) {
            $apiParams['display_name'] = $displayName;
        }
        if ($folderId !== \Revenexx\Omitted::Value) {
            $apiParams['folder_id'] = $folderId;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($tags !== \Revenexx\Omitted::Value) {
            $apiParams['tags'] = $tags;
        }
        if ($visibility !== \Revenexx\Omitted::Value) {
            $apiParams['visibility'] = $visibility;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Report how far the rendering of a PDF asset is: `pages_done` of
     * `page_count` while the status is `rendering`, then `ready` or `failed`.
     * `revision` names the render that is delivered; pass it as `v` with the
     * delivery parameters `d=manifest|outline|page|thumb|text`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function documentShow(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}/document'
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
     * Turn a PDF asset into page images, thumbnails, the words of each page
     * with their position, and the table of contents. Runs in the background;
     * a catalogue of 600 pages takes minutes. Poll `GET /assets/{id}/document`
     * or listen for `revenexx.storage.asset.document_rendered`. Calling this
     * for a rendered asset renders it again: the old pages are delivered until
     * the new ones are complete. While a render is running, that one is
     * answered and no second one starts.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function documentStore(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}/document'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * Stream the asset's original file back as an attachment, named after the
     * asset. This is the authenticated read path — every call carries the
     * caller's credentials — and the bytes are the ones that were uploaded: no
     * resizing, re-encoding or other transformation is applied.
     *
     * To let a browser, an email or a third party fetch the file without an API
     * credential, mint a link with `POST /assets/{id}/sign` instead.
     *
     * @param string $id
     * @throws RevenexxException
     * @return string
     */
    public function assetDownload(string $id): string
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}/download'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/octet-stream';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * Erase an asset and its stored file for good and credit its bytes back to
     * the tenant's used storage. Works on live and soft-deleted assets alike.
     *
     * This cannot be undone: there is no restore afterwards, and links to the
     * asset stop resolving at once. Use `DELETE /assets/{id}` for the
     * reversible variant. Requires the elevated (admin) tier.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function assetPermanent(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}/permanent'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Re-run post-upload processing for one asset. It returns to
     * `pending_processing` and the job re-extracts its metadata — and, for a 3D
     * model, re-renders the preview and mesh derivatives — before marking it
     * `available` again. The usual reason is an asset stuck in
     * `processing_failed`.
     *
     * The stored file is neither re-uploaded nor altered, and no thumbnails are
     * produced: delivery transforms are applied on the fly when the asset is
     * served, not here.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function assetReprocess(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}/reprocess'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * Bring a soft-deleted asset back: the scheduled permanent deletion is
     * cleared and the asset returns to `available`, listed and served again
     * under its original path. Only works while the asset is still inside its
     * retention window — once it has been erased, by
     * `DELETE /assets/{id}/permanent` or by the retention sweep, there is
     * nothing left to restore.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function assetRestore(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}/restore'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * Mint a time-limited URL that serves this asset without an API credential
     * — the way to hand a private asset to a browser, an email or a third
     * party. `ttl_seconds` sets the lifetime: one hour by default, seven days
     * at most. The response carries the URL and the lifetime it was issued
     * with.
     *
     * The signature is checked at the delivery edge. A link cannot be revoked
     * before it expires, so keep the lifetime short. A public asset already
     * carries an unsigned delivery URL on its record and does not need this.
     *
     * @param string $id
     * @param int|\Revenexx\Omitted|null $ttlSeconds
     * @throws RevenexxException
     * @return array
     */
    public function assetSign(string $id, int|\Revenexx\Omitted|null $ttlSeconds = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}/sign'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($ttlSeconds !== \Revenexx\Omitted::Value) {
            $apiParams['ttl_seconds'] = $ttlSeconds;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Ingest the members of an already-uploaded archive as individual assets.
     * They land in a folder named after the archive, created under
     * `target_folder_id` or, when that is omitted, under the archive's own
     * folder, and the archive's internal directory structure is mirrored
     * beneath it. Each member goes through the same pipeline as an upload —
     * media-type sniff, virus scan, quota — and a member that fails is skipped
     * rather than failing the run. `keep_archive` (true by default) decides
     * whether the archive asset itself survives.
     *
     * Asynchronous: this answers 202 as soon as the work is queued, so poll the
     * folder or asset list for the results. Only an asset that is an archive of
     * a supported type can be unpacked; an upload can ask for the same thing
     * inline with `unpack`.
     *
     * @param string $id
     * @param bool|\Revenexx\Omitted|null $keepArchive
     * @param string|\Revenexx\Omitted|null $targetFolderId
     * @throws RevenexxException
     * @return array
     */
    public function assetUnpack(string $id, bool|\Revenexx\Omitted|null $keepArchive = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $targetFolderId = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/assets/{id}/unpack'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($keepArchive !== \Revenexx\Omitted::Value) {
            $apiParams['keep_archive'] = $keepArchive;
        }
        if ($targetFolderId !== \Revenexx\Omitted::Value) {
            $apiParams['target_folder_id'] = $targetFolderId;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Return every folder in this tenant as one flat list ordered by path, each
     * record carrying its `parent_id` and its materialized `path`, so a client
     * can rebuild the tree without walking it. Not paginated and not filtered.
     *
     * Folders hold no file content of their own — list a folder's assets with
     * `GET /assets` and `filter[folder_id]`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function folderIndex(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/folders'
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
     * Create a folder under `parent_id`, or at the library root when it is
     * omitted. The `name` is slugged into a path segment and appended to the
     * parent's path; that path is what the public delivery URL of every asset
     * inside it is built from, so two siblings may not slug to the same
     * segment.
     *
     * Creating a folder moves nothing into it — assign assets with
     * `folder_id` on upload or with `PATCH /assets/{id}`.
     *
     * @param string $name
     * @param string|\Revenexx\Omitted|null $parentId
     * @throws RevenexxException
     * @return array
     */
    public function folderStore(string $name, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/folders'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['name'] = $name;
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Delete a folder. By default it has to be empty: a folder that still holds
     * folders or assets is refused, so pass `recursive=true` to delete it
     * together with everything beneath it.
     *
     * A recursive delete soft-deletes the assets it takes with it — their files
     * are not erased and their bytes still count against the tenant's storage
     * quota, and each remains restorable through `POST /assets/{id}/restore`.
     * System folders cannot be deleted.
     *
     * @param string $id
     * @param ?bool $recursive
     * @throws RevenexxException
     * @return array
     */
    public function folderDestroy(string $id, ?bool $recursive = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/folders/{id}'
        );

        $apiQuery = [];
        if (!is_null($recursive)) {
            Client::appendQuery($apiQuery, 'recursive', $recursive, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];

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
     * Fetch one folder's record by id: its name, its parent, the materialized
     * path assets inside it are delivered under, and whether it is a system
     * folder (system folders cannot be renamed, moved or deleted).
     *
     * Its contents are not included — list them with `GET /assets` and
     * `filter[folder_id]`, and its child folders with `GET /folders`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function folderShow(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/folders/{id}'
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
     * Rename a folder with `name`, move it under a different parent with
     * `parent_id` (null for the root), or both at once. Either rewrites the
     * folder's materialized path and the path of every folder beneath it, which
     * changes the public delivery URL of every asset they hold — existing links
     * built from the old path stop resolving.
     *
     * Nothing else about the assets changes; they are not moved, re-uploaded or
     * reprocessed. A system folder cannot be changed, a folder cannot be moved
     * inside its own subtree, and the new name has to slug to a segment free
     * among its new siblings.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $name
     * @param string|\Revenexx\Omitted|null $parentId
     * @throws RevenexxException
     * @return array
     */
    public function folderUpdate(string $id, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/folders/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Return this tenant's SFTP sync rules, newest first, each with the account
     * and remote path it pulls from, the folder it imports into, its cron
     * schedule, whether it is enabled and when it last ran. Not paginated and
     * not filtered.
     *
     * These are the rules themselves, not what they moved: for the files a rule
     * has actually transferred, see `GET /sftp/sync-history`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function syncRuleIndex(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/sftp/rules'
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
     * Schedule a recurring one-way pull from a directory on the tenant's SFTP
     * storage box into this media library. `sftp_account_id` selects the
     * account, `source_path` the remote directory, `target_folder_id` the
     * folder imported assets land in, and `schedule` a cron expression (every
     * five minutes when omitted) at which the rule falls due. `options` carries
     * the per-rule knobs: recursion, include/exclude and size filters, how long
     * a remote file has to have stopped changing before it is taken, and
     * whether it is deleted from the remote after a successful transfer.
     *
     * Each run ingests every matching remote file exactly as an upload would,
     * quota, media-type and virus checks included, and records one history
     * entry per file. Creating the rule transfers nothing: the first run
     * happens when the schedule next falls due, or immediately if you call
     * `POST /sftp/rules/{id}/run`. Nothing is ever pushed back to the remote,
     * beyond the optional delete after a successful transfer. Requires the
     * elevated (admin) tier.
     *
     * @param string $sftpAccountId
     * @param string $sourcePath
     * @param bool|\Revenexx\Omitted|null $enabled
     * @param array|\Revenexx\Omitted|null $options
     * @param string|\Revenexx\Omitted|null $schedule
     * @param string|\Revenexx\Omitted|null $targetFolderId
     * @throws RevenexxException
     * @return array
     */
    public function syncRuleStore(string $sftpAccountId, string $sourcePath, bool|\Revenexx\Omitted|null $enabled = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $options = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $schedule = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $targetFolderId = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/sftp/rules'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($enabled !== \Revenexx\Omitted::Value) {
            $apiParams['enabled'] = $enabled;
        }
        if ($options !== \Revenexx\Omitted::Value) {
            $apiParams['options'] = $options;
        }
        if ($schedule !== \Revenexx\Omitted::Value) {
            $apiParams['schedule'] = $schedule;
        }
        $apiParams['sftp_account_id'] = $sftpAccountId;
        $apiParams['source_path'] = $sourcePath;
        if ($targetFolderId !== \Revenexx\Omitted::Value) {
            $apiParams['target_folder_id'] = $targetFolderId;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Delete a sync rule so it is never scheduled again. The assets it already
     * imported stay exactly where they are, its recorded run history is kept,
     * and nothing on the remote is touched.
     *
     * To stop a rule only for a while, set `enabled` to false with
     * `PATCH /sftp/rules/{id}` instead — a deleted rule cannot be restored.
     * Requires the elevated (admin) tier.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function syncRuleDestroy(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/sftp/rules/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Fetch one sync rule's configuration by id: the account and remote path it
     * pulls from, its target folder, its cron schedule, its `options` and
     * `last_run_at`.
     *
     * Configuration only, and `last_run_at` says when a run was last attempted,
     * not whether it succeeded. What a run did is in
     * `GET /sftp/rules/{id}/runs/{runId}` and `GET /sftp/sync-history`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function syncRuleShow(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/sftp/rules/{id}'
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
     * Change a sync rule in place: its account, remote path, target folder,
     * schedule or options, or `enabled` to pause and resume it without deleting
     * it. Only the fields present in the request are touched, but `options` is
     * replaced wholesale rather than merged — send the whole object.
     *
     * A change takes effect from the next run; a run already in flight is not
     * affected, and nothing a previous run imported is revisited or undone.
     * Requires the elevated (admin) tier.
     *
     * @param string $id
     * @param bool|\Revenexx\Omitted|null $enabled
     * @param array|\Revenexx\Omitted|null $options
     * @param string|\Revenexx\Omitted|null $schedule
     * @param ?string $sftpAccountId
     * @param ?string $sourcePath
     * @param string|\Revenexx\Omitted|null $targetFolderId
     * @throws RevenexxException
     * @return array
     */
    public function syncRuleUpdate(string $id, bool|\Revenexx\Omitted|null $enabled = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $options = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $schedule = \Revenexx\Omitted::Value, ?string $sftpAccountId = null, ?string $sourcePath = null, string|\Revenexx\Omitted|null $targetFolderId = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/sftp/rules/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($enabled !== \Revenexx\Omitted::Value) {
            $apiParams['enabled'] = $enabled;
        }
        if ($options !== \Revenexx\Omitted::Value) {
            $apiParams['options'] = $options;
        }
        if ($schedule !== \Revenexx\Omitted::Value) {
            $apiParams['schedule'] = $schedule;
        }
        if (!is_null($sftpAccountId)) {
            $apiParams['sftp_account_id'] = $sftpAccountId;
        }
        if (!is_null($sourcePath)) {
            $apiParams['source_path'] = $sourcePath;
        }
        if ($targetFolderId !== \Revenexx\Omitted::Value) {
            $apiParams['target_folder_id'] = $targetFolderId;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Queue a run of this rule straight away, outside its schedule. Answers 202
     * with the rule id as soon as the job is queued — it does not wait for the
     * transfer and it does not hand back a run id, so follow the outcome in
     * `GET /sftp/sync-history`.
     *
     * The rule's own schedule is untouched, and this does not enable a disabled
     * rule: the job is queued but does nothing when it picks a disabled rule
     * up. Requires the elevated (admin) tier.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function syncRuleRun(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/sftp/rules/{id}/run'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * Return the per-file protocol of one run of one sync rule: every entry the
     * run recorded, oldest first, with the remote source path, the asset it
     * produced, the bytes transferred, the duration and the error where one
     * applies — plus a `summary` counting those entries by status (`success`,
     * `skipped`, `failed`, `quarantined`).
     *
     * Use it to find out what one run actually did. It is not paginated, and it
     * does not list a rule's runs: take the `run_id` from
     * `GET /sftp/sync-history`. An unknown `runId` under a rule that does exist
     * is an empty protocol, not a 404.
     *
     * @param string $id
     * @param string $runId
     * @throws RevenexxException
     * @return array
     */
    public function syncRuleRunProtocol(string $id, string $runId): array
    {
        $apiPath = str_replace(
            ['{id}', '{runId}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($runId, false, false))],
            '/v1/storage/sftp/rules/{id}/runs/{runId}'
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
     * Page through this tenant's per-file sync records across every rule,
     * newest first. Each entry names the run it belongs to, the rule, the
     * remote source path, the asset it produced where there is one, the
     * outcome — `success`, `skipped`, `failed` or `quarantined` — the bytes
     * transferred and how long it took. Narrow it with `rule_id` and a
     * `from`/`to` range on when the entry was recorded; one page is returned,
     * 50 entries by default and 200 at most.
     *
     * This is the audit trail of what SFTP sync has brought in: every file
     * taken, skipped and rejected leaves an entry, and a run that matched
     * nothing leaves one too. To read a single run whole instead, group by
     * `run_id` and call `GET /sftp/rules/{id}/runs/{runId}`.
     *
     * @param ?string $ruleId
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function syncRuleHistory(?string $ruleId = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/sftp/sync-history'
        );

        $apiQuery = [];
        if (!is_null($ruleId)) {
            Client::appendQuery($apiQuery, 'rule_id', $ruleId, 'form', true, false);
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
     * Return the settings this tenant's merchants maintain in storage.
     * `external_media_hosts` lists the external hosts the delivery plane may
     * read images from: `/cdn/_ext/<host>/<path>` serves an image from such a
     * host, resized on request, without storing a copy. An empty list allows no
     * host. `updated_at` is null while nothing was ever set.
     *
     * @throws RevenexxException
     * @return array
     */
    public function tenantSettingsShow(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/tenant/settings'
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
     * Replace `external_media_hosts`, the external hosts the delivery plane may
     * read images from. Each entry is a host name (`cdn.example.com`): no
     * scheme, path, port or IP address. Names are stored lower case, without
     * duplicates. The list applies to delivery at once. Requires the elevated
     * (admin) tier.
     *
     * @param array $externalMediaHosts
     * @throws RevenexxException
     * @return array
     */
    public function tenantSettingsUpdate(array $externalMediaHosts): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/tenant/settings'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['external_media_hosts'] = $externalMediaHosts;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Break this tenant's library down by asset kind — `image`, `video`,
     * `audio`, `pdf`, `document`, `archive`, `model3d`, `other` — with a count
     * and a byte total for each kind that has at least one asset, alongside the
     * tenant-wide totals.
     *
     * A dashboard figure, not a listing: no asset is named, and nothing here
     * can be filtered. The tenant-wide byte total is the same running figure
     * `GET /tenant/usage` reports, so soft-deleted assets are counted in it.
     *
     * @throws RevenexxException
     * @return array
     */
    public function tenantStats(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/tenant/stats'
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
     * Report this tenant's storage consumption: the bytes in use, the byte
     * quota in force (null when the tenant is uncapped) and how many assets it
     * holds. This is the figure the quota check on upload compares against — it
     * is maintained as a running total on every upload and permanent delete
     * rather than summed on read.
     *
     * Soft-deleted assets are still counted, because their files are still
     * stored; their bytes come back only once they are permanently deleted. For
     * the breakdown by asset kind, see `GET /tenant/stats`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function tenantUsage(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/tenant/usage'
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
     * Announce a file that is too large for `POST /assets`. The name, the size
     * and the remaining storage quota are checked here, before any byte is
     * sent. The answer says how to cut the file: `part_count` parts of
     * `part_size` bytes, the last one shorter. Send them with
     * `PUT /uploads/{id}/parts/{number}`, part 1 first, then call
     * `POST /uploads/{id}/complete`. An upload that receives nothing until
     * `expires_at` is removed. `folder_id`, `visibility`, `alt_text`,
     * `description`, `display_name` and `tags` are applied to the asset.
     *
     * @param string $fileName
     * @param int $sizeBytes
     * @param string|\Revenexx\Omitted|null $altText
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $displayName
     * @param string|\Revenexx\Omitted|null $folderId
     * @param array|\Revenexx\Omitted|null $tags
     * @param CreateUploadRequestVisibility|\Revenexx\Omitted|null $visibility
     * @throws RevenexxException
     * @return array
     */
    public function uploadStore(string $fileName, int $sizeBytes, string|\Revenexx\Omitted|null $altText = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $displayName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $folderId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $tags = \Revenexx\Omitted::Value, CreateUploadRequestVisibility|\Revenexx\Omitted|null $visibility = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/storage/uploads'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($altText !== \Revenexx\Omitted::Value) {
            $apiParams['alt_text'] = $altText;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($displayName !== \Revenexx\Omitted::Value) {
            $apiParams['display_name'] = $displayName;
        }
        $apiParams['file_name'] = $fileName;
        if ($folderId !== \Revenexx\Omitted::Value) {
            $apiParams['folder_id'] = $folderId;
        }
        $apiParams['size_bytes'] = $sizeBytes;
        if ($tags !== \Revenexx\Omitted::Value) {
            $apiParams['tags'] = $tags;
        }
        if ($visibility !== \Revenexx\Omitted::Value) {
            $apiParams['visibility'] = $visibility;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Give up an upload and remove the parts stored so far. Possible while it
     * is `open` or `failed`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function uploadDestroy(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/uploads/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Report the state of an upload in parts. While it is `open`,
     * `received_parts` lists what is stored, so a client that lost its
     * connection sends only the rest. `scanning` means the file is complete and
     * being checked for viruses. `completed` carries the `asset_id`.
     * `infected` and `failed` carry an `error_code`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function uploadShow(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/uploads/{id}'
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
     * Put the parts together and start the virus scan. The answer comes at
     * once with status `scanning`; a large file takes minutes. Poll
     * `GET /uploads/{id}` until it is `completed`, `infected` or `failed`. The
     * file is in the media library only after it passed the scan. Calling this
     * again is safe, and on a `failed` upload it starts the scan again.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function uploadComplete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/storage/uploads/{id}/complete'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * Store one part of the file. The body is the raw bytes of the part, as
     * `application/octet-stream`, exactly as long as the upload says. The media
     * type of the file is read from part 1, so part 1 goes first; the others
     * may follow in any order and side by side. Sending a part again replaces
     * it.
     *
     * @param string $id
     * @param int $number
     * @throws RevenexxException
     * @return array
     */
    public function uploadPart(string $id, int $number): array
    {
        $apiPath = str_replace(
            ['{id}', '{number}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($number, false, false))],
            '/v1/storage/uploads/{id}/parts/{number}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
}
