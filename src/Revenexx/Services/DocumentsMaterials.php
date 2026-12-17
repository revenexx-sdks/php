<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Tone;
use Revenexx\Enums\MaterialCategoryTone;
use Revenexx\Enums\MaterialTrashedMode;
use Revenexx\Enums\MaterialSource;

class DocumentsMaterials extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A material category is a value the MERCHANT keeps — the heading a sales
     * user browses sales material by. Seven arrive with the app (price lists,
     * product sheets, promotions, presentations, references, catalogues,
     * training); a merchant renames, retires and adds their own without a
     * release. Built exactly like the document kinds. SEEDS on read when the
     * table is empty, and repairs the default flag, exactly as the kinds list
     * does. A SALES USER reads these with revenexx.documents.materials.read: the
     * list they browse names a category by its code, and this is where its words
     * are.
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?string $title
     * @param ?string $description
     * @param ?bool $isDefault
     * @param ?bool $active
     * @param ?Tone $tone
     * @param ?int $position
     * @param ?bool $isSystem
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialCategoriesList(?string $id = null, ?string $code = null, ?string $title = null, ?string $description = null, ?bool $isDefault = null, ?bool $active = null, ?Tone $tone = null, ?int $position = null, ?bool $isSystem = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/material-categories'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($title)) {
            Client::appendQuery($apiQuery, 'title', $title, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($tone)) {
            Client::appendQuery($apiQuery, 'tone', $tone, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * A material category is a value the MERCHANT keeps — the heading a sales
     * user browses sales material by. Seven arrive with the app (price lists,
     * product sheets, promotions, presentations, references, catalogues,
     * training); a merchant renames, retires and adds their own without a
     * release. Built exactly like the document kinds. `code` is fixed from here
     * on; `title` is what a merchant renames.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param ?string $description
     * @param ?array $descriptions
     * @param ?bool $isDefault
     * @param ?array $labels
     * @param ?int $position
     * @param ?MaterialCategoryTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialCategoriesCreate(string $code, string $title, ?bool $active = null, ?string $description = null, ?array $descriptions = null, ?bool $isDefault = null, ?array $labels = null, ?int $position = null, ?MaterialCategoryTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/material-categories'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['active'] = $active;
        $apiParams['code'] = $code;
        $apiParams['description'] = $description;
        $apiParams['descriptions'] = $descriptions;
        $apiParams['is_default'] = $isDefault;
        $apiParams['labels'] = $labels;

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;

        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * A material category is a value the MERCHANT keeps — the heading a sales
     * user browses sales material by. Seven arrive with the app (price lists,
     * product sheets, promotions, presentations, references, catalogues,
     * training); a merchant renames, retires and adds their own without a
     * release. Built exactly like the document kinds. A category at least one
     * item carries is a 409, and so is the last one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialCategoriesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/material-categories/{id}'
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
     * A material category is a value the MERCHANT keeps — the heading a sales
     * user browses sales material by. Seven arrive with the app (price lists,
     * product sheets, promotions, presentations, references, catalogues,
     * training); a merchant renames, retires and adds their own without a
     * release. Built exactly like the document kinds. A SALES USER reads these
     * with revenexx.documents.materials.read: the list they browse names a
     * category by its code, and this is where its words are.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialCategoriesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/material-categories/{id}'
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
     * A material category is a value the MERCHANT keeps — the heading a sales
     * user browses sales material by. Seven arrive with the app (price lists,
     * product sheets, promotions, presentations, references, catalogues,
     * training); a merchant renames, retires and adds their own without a
     * release. Built exactly like the document kinds. The words, the tone, the
     * position and whether it is offered are edited here; the `code` is fixed.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?string $description
     * @param ?array $descriptions
     * @param ?bool $isDefault
     * @param ?array $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?MaterialCategoryTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialCategoriesUpdate(string $id, ?bool $active = null, ?string $code = null, ?string $description = null, ?array $descriptions = null, ?bool $isDefault = null, ?array $labels = null, ?int $position = null, ?string $title = null, ?MaterialCategoryTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/material-categories/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['active'] = $active;

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        $apiParams['description'] = $description;
        $apiParams['descriptions'] = $descriptions;
        $apiParams['is_default'] = $isDefault;
        $apiParams['labels'] = $labels;

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }

        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }

        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * A material category is a value the MERCHANT keeps — the heading a sales
     * user browses sales material by. Seven arrive with the app (price lists,
     * product sheets, promotions, presentations, references, catalogues,
     * training); a merchant renames, retires and adds their own without a
     * release. Built exactly like the document kinds. Promotes this row and
     * demotes whichever held the flag, in one call.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialCategoriesMakeDefault(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/material-categories/{id}/make-default'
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. The shares sent,
     * newest first, each with its `status`, how often it was opened and the
     * material's title. A SALES USER (with revenexx.documents.materials.share)
     * sees only the shares they created; an operator sees every one. No token is
     * ever answered here.
     *
     * @param ?string $materialId
     * @param ?string $organizationId
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialSharesList(?string $materialId = null, ?string $organizationId = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/material-shares'
        );

        $apiQuery = [];
        if (!is_null($materialId)) {
            Client::appendQuery($apiQuery, 'material_id', $materialId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. For the tenant's OWN
     * server — the Sales Portal server answering the customer who clicked the
     * link. The customer is anonymous and asserts nobody, so the server is the
     * caller and this is an operator capability only. The token is looked up by
     * its hash; the answer is the bytes of the CURRENT version of the material (a
     * signed link for 300 seconds, or the external address), its title and file
     * name, and the open is counted. An unknown token is 404 `share_not_found`; a
     * share that expired or was withdrawn, or whose material was removed, made
     * internal or is out of its validity, is 410 `share_gone`.
     *
     * @param string $token
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialSharesOpen(string $token, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/material-shares/open'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['token'] = $token;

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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. From now on the
     * share's link answers 410 `share_gone`. A sales user withdraws only their
     * own shares — another's is a 404 to them; an operator withdraws any.
     * Withdrawing a withdrawn share changes nothing and answers it as it stands.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialSharesRevoke(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/material-shares/{id}/revoke'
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. The list a sales user
     * browses and searches: `?q=` matches the title, the description, the tags
     * and the file name (case ignored, any part of a word), `?category=` and
     * `?language=` are exact, `?tag=` matches one tag exactly, and
     * `?changed_since=` answers what was written since then — what an app with
     * an offline copy asks to catch up. An operator sees every row, replaced
     * versions and expired items included, and the trash with `?trashed=`.
     * Ordered by `title` unless `order` says otherwise. A SALES USER (a caller
     * the Sales Portal or the Sales Companion asserts) needs
     * revenexx.documents.materials.read and sees only what is CURRENT: not
     * replaced by a newer version, inside `valid_from`/`valid_until` (both days
     * included), not in the trash. Anything else is absent from their list and a
     * 404 at its address. Material has no customer, so no data scope narrows it.
     *
     * @param ?string $q
     * @param ?string $category
     * @param ?string $tag
     * @param ?string $language
     * @param ?string $changedSince
     * @param ?MaterialTrashedMode $trashed
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsList(?string $q = null, ?string $category = null, ?string $tag = null, ?string $language = null, ?string $changedSince = null, ?MaterialTrashedMode $trashed = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/materials'
        );

        $apiQuery = [];
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($category)) {
            Client::appendQuery($apiQuery, 'category', $category, 'form', true, false);
        }
        if (!is_null($tag)) {
            Client::appendQuery($apiQuery, 'tag', $tag, 'form', true, false);
        }
        if (!is_null($language)) {
            Client::appendQuery($apiQuery, 'language', $language, 'form', true, false);
        }
        if (!is_null($changedSince)) {
            Client::appendQuery($apiQuery, 'changed_since', $changedSince, 'form', true, false);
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. Upload the file to
     * POST /v1/storage/assets first and record the `ast_…` id here — this app
     * has no upload route. `title`, `category` and `filename` are owed, and the
     * byte binding: `source: 'storage'` with `storage_asset_id`, or `source:
     * 'external'` with `external_url`. A body carrying an `external_id` this
     * tenant already holds UPDATES that item and answers 200, so a sync that
     * re-runs files nothing twice. To change the FILE of an item, replace it
     * instead (POST /documents/materials/{id}/replace) — that makes a new
     * version.
     *
     * @param string $category
     * @param string $filename
     * @param string $title
     * @param ?int $byteSize
     * @param ?string $contentType
     * @param ?string $description
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?string $externalUrl
     * @param ?string $language
     * @param ?array $metadata
     * @param ?int $pageCount
     * @param ?bool $pinnedDefault
     * @param ?array $productRefs
     * @param ?bool $shareable
     * @param ?MaterialSource $source
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $storageAssetId
     * @param ?array $tags
     * @param ?string $validFrom
     * @param ?string $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsCreate(string $category, string $filename, string $title, ?int $byteSize = null, ?string $contentType = null, ?string $description = null, ?string $externalId = null, ?array $externalRefs = null, ?string $externalUrl = null, ?string $language = null, ?array $metadata = null, ?int $pageCount = null, ?bool $pinnedDefault = null, ?array $productRefs = null, ?bool $shareable = null, ?MaterialSource $source = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $storageAssetId = null, ?array $tags = null, ?string $validFrom = null, ?string $validUntil = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/materials'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['byte_size'] = $byteSize;
        $apiParams['category'] = $category;
        $apiParams['content_type'] = $contentType;
        $apiParams['description'] = $description;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;
        $apiParams['external_url'] = $externalUrl;
        $apiParams['filename'] = $filename;
        $apiParams['language'] = $language;
        $apiParams['metadata'] = $metadata;
        $apiParams['page_count'] = $pageCount;

        if (!is_null($pinnedDefault)) {
            $apiParams['pinned_default'] = $pinnedDefault;
        }
        $apiParams['product_refs'] = $productRefs;

        if (!is_null($shareable)) {
            $apiParams['shareable'] = $shareable;
        }

        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;
        $apiParams['storage_asset_id'] = $storageAssetId;
        $apiParams['tags'] = $tags;
        $apiParams['title'] = $title;
        $apiParams['valid_from'] = $validFrom;
        $apiParams['valid_until'] = $validUntil;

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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. Removes every item in
     * the trash for good, oldest first, up to 1000 per call. The files are not
     * touched.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsEmptyTrash(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/materials/trash/empty'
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. The purge the nightly
     * schedule runs for sales material, callable by hand — the same rule as the
     * register's.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsPurge(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/materials/trash/purge'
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. The register's trash,
     * for sales material: a live item goes into the trash — absent for a sales
     * user, no link, no share opens — and restore brings it back; a DELETE on a
     * trashed item, emptying the trash or the nightly purge removes it for good.
     * The file is not touched.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/materials/{id}'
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. An operator reads any
     * row at its id — a replaced version or one in the trash included. A SALES
     * USER (a caller the Sales Portal or the Sales Companion asserts) needs
     * revenexx.documents.materials.read and sees only what is CURRENT: not
     * replaced by a newer version, inside `valid_from`/`valid_until` (both days
     * included), not in the trash. Anything else is absent from their list and a
     * 404 at its address. Material has no customer, so no data scope narrows it.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/materials/{id}'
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. A partial update of
     * the current version: omitted fields keep their value. Correcting the words,
     * the category, the tags, the validity or whether it may be shared is an
     * edit; a new FILE is a replacement (POST /documents/materials/{id}/replace),
     * so a sales user's offline copy can tell it is stale. Turning `shareable`
     * off stops every share already sent.
     *
     * @param string $id
     * @param ?int $byteSize
     * @param ?string $category
     * @param ?string $contentType
     * @param ?string $description
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?string $externalUrl
     * @param ?string $filename
     * @param ?string $language
     * @param ?array $metadata
     * @param ?int $pageCount
     * @param ?bool $pinnedDefault
     * @param ?array $productRefs
     * @param ?bool $shareable
     * @param ?MaterialSource $source
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $storageAssetId
     * @param ?array $tags
     * @param ?string $title
     * @param ?string $validFrom
     * @param ?string $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsUpdate(string $id, ?int $byteSize = null, ?string $category = null, ?string $contentType = null, ?string $description = null, ?string $externalId = null, ?array $externalRefs = null, ?string $externalUrl = null, ?string $filename = null, ?string $language = null, ?array $metadata = null, ?int $pageCount = null, ?bool $pinnedDefault = null, ?array $productRefs = null, ?bool $shareable = null, ?MaterialSource $source = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $storageAssetId = null, ?array $tags = null, ?string $title = null, ?string $validFrom = null, ?string $validUntil = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/materials/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['byte_size'] = $byteSize;

        if (!is_null($category)) {
            $apiParams['category'] = $category;
        }
        $apiParams['content_type'] = $contentType;
        $apiParams['description'] = $description;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;
        $apiParams['external_url'] = $externalUrl;

        if (!is_null($filename)) {
            $apiParams['filename'] = $filename;
        }
        $apiParams['language'] = $language;
        $apiParams['metadata'] = $metadata;
        $apiParams['page_count'] = $pageCount;

        if (!is_null($pinnedDefault)) {
            $apiParams['pinned_default'] = $pinnedDefault;
        }
        $apiParams['product_refs'] = $productRefs;

        if (!is_null($shareable)) {
            $apiParams['shareable'] = $shareable;
        }

        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;
        $apiParams['storage_asset_id'] = $storageAssetId;
        $apiParams['tags'] = $tags;

        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        $apiParams['valid_from'] = $validFrom;
        $apiParams['valid_until'] = $validUntil;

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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. A stored file is
     * answered as a signed link that works for 300 seconds, minted the way the
     * register mints one; an external file as its own address. A POST because
     * each call mints a new link, which must not be cached. A SALES USER (a
     * caller the Sales Portal or the Sales Companion asserts) needs
     * revenexx.documents.materials.read and sees only what is CURRENT: not
     * replaced by a newer version, inside `valid_from`/`valid_until` (both days
     * included), not in the trash. Anything else is absent from their list and a
     * 404 at its address. Material has no customer, so no data scope narrows it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsLink(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/materials/{id}/link'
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. Replacing a file makes
     * a NEW row: `version` one higher, `supersedes_id` naming the old row,
     * everything but the file carried over from it unless the body says
     * otherwise. The old row is kept, gets `superseded_by_id` and leaves the
     * sales user's list; an operator still reads it at its id. The source key
     * (`external_id`) moves to the new row, so a sync updates the current
     * version, and a share sent for the old row opens the new one.
     *
     * @param string $id
     * @param string $filename
     * @param ?int $byteSize
     * @param ?string $category
     * @param ?string $contentType
     * @param ?string $description
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?string $externalUrl
     * @param ?string $language
     * @param ?array $metadata
     * @param ?int $pageCount
     * @param ?bool $pinnedDefault
     * @param ?array $productRefs
     * @param ?bool $shareable
     * @param ?MaterialSource $source
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $storageAssetId
     * @param ?array $tags
     * @param ?string $title
     * @param ?string $validFrom
     * @param ?string $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsReplace(string $id, string $filename, ?int $byteSize = null, ?string $category = null, ?string $contentType = null, ?string $description = null, ?string $externalId = null, ?array $externalRefs = null, ?string $externalUrl = null, ?string $language = null, ?array $metadata = null, ?int $pageCount = null, ?bool $pinnedDefault = null, ?array $productRefs = null, ?bool $shareable = null, ?MaterialSource $source = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $storageAssetId = null, ?array $tags = null, ?string $title = null, ?string $validFrom = null, ?string $validUntil = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/materials/{id}/replace'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['byte_size'] = $byteSize;

        if (!is_null($category)) {
            $apiParams['category'] = $category;
        }
        $apiParams['content_type'] = $contentType;
        $apiParams['description'] = $description;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;
        $apiParams['external_url'] = $externalUrl;
        $apiParams['filename'] = $filename;
        $apiParams['language'] = $language;
        $apiParams['metadata'] = $metadata;
        $apiParams['page_count'] = $pageCount;

        if (!is_null($pinnedDefault)) {
            $apiParams['pinned_default'] = $pinnedDefault;
        }
        $apiParams['product_refs'] = $productRefs;

        if (!is_null($shareable)) {
            $apiParams['shareable'] = $shareable;
        }

        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;
        $apiParams['storage_asset_id'] = $storageAssetId;
        $apiParams['tags'] = $tags;

        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        $apiParams['valid_from'] = $validFrom;
        $apiParams['valid_until'] = $validUntil;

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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. Restoring clears the
     * trash columns and nothing else.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/materials/{id}/restore'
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
     * Sales material is what a merchant curates for the sales force — a price
     * list, a product sheet, a presentation, a catalogue. An item belongs to no
     * transaction and no customer; it points at its bytes the way a document does
     * and is handed over as a link that works for minutes. Creates a share: a
     * random token whose link the customer follows, stored only as its SHA-256.
     * The plain `token` is in THIS answer and nowhere else — build the
     * customer's link from it now. The share works until `expires_at`: now plus
     * the tenant's Days a shared material link works (14 unless set otherwise).
     * The item has to be current for the caller and `shareable`. A SALES USER
     * needs revenexx.documents.materials.share, and may share only to an
     * organization inside that permission's data scope.
     *
     * @param string $id
     * @param string $organizationId
     * @param ?string $contactId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsMaterialSharesCreate(string $id, string $organizationId, ?string $contactId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/materials/{id}/shares'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;
        $apiParams['organization_id'] = $organizationId;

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
