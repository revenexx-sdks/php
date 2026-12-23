<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\DocumentsListSource;
use Revenexx\Enums\DocumentsListVisibility;
use Revenexx\Enums\DocumentTrashedMode;
use Revenexx\Enums\DocumentSource;
use Revenexx\Enums\DocumentVisibility;

class DocumentsRegister extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A document is one record a merchant issued and filed against a transaction
     * — an invoice, a delivery note, a credit note, a return receipt. The row
     * is the REGISTER entry: it says which transaction the document belongs to,
     * what kind of record it is, the number a customer quotes, who may read it
     * and where its bytes live. It never holds the bytes, and this app never
     * produces a document. This is the list an account area reads: filter
     * `?entity_type=order&entity_id=…` for one transaction's papers,
     * `?kind=invoice` for one sort of record, `?number=` for the one a customer
     * quoted. Read `visibility` before trusting the answer to be complete — a
     * STOREFRONT caller (one acting for a buyer, or one asking with
     * `?audience=customer`) is confined to the customer documents in the query
     * itself, so an internal one is absent from `items` AND from `page.total`,
     * which is what stops the count telling a buyer how many documents it is not
     * being shown. The narrowing only ever narrows: `?visibility=internal` from
     * such a caller answers the customer ones, not a 403. A document in the trash
     * is left out unless an operator asks with `?trashed=only` or
     * `?trashed=include`, and a storefront caller never sees one. A BUYER is
     * answered only the documents of their own organization; one filed without an
     * `organization_id` is found through its `entity_id`, never in a plain list.
     * A SALES USER (a caller the rep portal or the Sales Companion asserts) needs
     * revenexx.documents.read, and is answered like a storefront caller —
     * customer documents only, every kind — and on top of that only the
     * documents of the organizations in that permission's data scope, as the
     * gateway states it: their own customers, their team's or all. A document
     * outside the scope is absent from a list and a 404 at its address.
     *
     * @param ?string $id
     * @param ?string $entityType
     * @param ?string $entityId
     * @param ?string $organizationId
     * @param ?string $kind
     * @param ?string $number
     * @param ?DocumentsListSource $source
     * @param ?string $storageAssetId
     * @param ?string $deliveryPath
     * @param ?string $externalUrl
     * @param ?string $filename
     * @param ?string $contentType
     * @param ?int $byteSize
     * @param ?string $issuedAt
     * @param ?string $dueDate
     * @param ?float $totalAmount
     * @param ?string $currency
     * @param ?DocumentsListVisibility $visibility
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?string $deletedAt
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeAt
     * @param ?string $purgeBlockedReason
     * @param ?DocumentTrashedMode $trashed
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function documentsList(?string $id = null, ?string $entityType = null, ?string $entityId = null, ?string $organizationId = null, ?string $kind = null, ?string $number = null, ?DocumentsListSource $source = null, ?string $storageAssetId = null, ?string $deliveryPath = null, ?string $externalUrl = null, ?string $filename = null, ?string $contentType = null, ?int $byteSize = null, ?string $issuedAt = null, ?string $dueDate = null, ?float $totalAmount = null, ?string $currency = null, ?DocumentsListVisibility $visibility = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null, ?DocumentTrashedMode $trashed = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/documents'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($entityType)) {
            Client::appendQuery($apiQuery, 'entity_type', $entityType, 'form', true, false);
        }
        if (!is_null($entityId)) {
            Client::appendQuery($apiQuery, 'entity_id', $entityId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($number)) {
            Client::appendQuery($apiQuery, 'number', $number, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($storageAssetId)) {
            Client::appendQuery($apiQuery, 'storage_asset_id', $storageAssetId, 'form', true, false);
        }
        if (!is_null($deliveryPath)) {
            Client::appendQuery($apiQuery, 'delivery_path', $deliveryPath, 'form', true, false);
        }
        if (!is_null($externalUrl)) {
            Client::appendQuery($apiQuery, 'external_url', $externalUrl, 'form', true, false);
        }
        if (!is_null($filename)) {
            Client::appendQuery($apiQuery, 'filename', $filename, 'form', true, false);
        }
        if (!is_null($contentType)) {
            Client::appendQuery($apiQuery, 'content_type', $contentType, 'form', true, false);
        }
        if (!is_null($byteSize)) {
            Client::appendQuery($apiQuery, 'byte_size', $byteSize, 'form', true, false);
        }
        if (!is_null($issuedAt)) {
            Client::appendQuery($apiQuery, 'issued_at', $issuedAt, 'form', true, false);
        }
        if (!is_null($dueDate)) {
            Client::appendQuery($apiQuery, 'due_date', $dueDate, 'form', true, false);
        }
        if (!is_null($totalAmount)) {
            Client::appendQuery($apiQuery, 'total_amount', $totalAmount, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($visibility)) {
            Client::appendQuery($apiQuery, 'visibility', $visibility, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($deletedAt)) {
            Client::appendQuery($apiQuery, 'deleted_at', $deletedAt, 'form', true, false);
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
        if (!is_null($purgeAt)) {
            Client::appendQuery($apiQuery, 'purge_at', $purgeAt, 'form', true, false);
        }
        if (!is_null($purgeBlockedReason)) {
            Client::appendQuery($apiQuery, 'purge_blocked_reason', $purgeBlockedReason, 'form', true, false);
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
     * A document is one record a merchant issued and filed against a transaction
     * — an invoice, a delivery note, a credit note, a return receipt. The row
     * is the REGISTER entry: it says which transaction the document belongs to,
     * what kind of record it is, the number a customer quotes, who may read it
     * and where its bytes live. It never holds the bytes, and this app never
     * produces a document. This route is written for a FEED, because a feed
     * re-runs: a body carrying an `external_id` this tenant already holds UPDATES
     * that document and answers 200, and a body with none is a plain create and
     * answers 201. That is what stops a retry, a restart or a full re-sync
     * showing a buyer one invoice three times; the unique index behind
     * `external_id` is the net under it rather than the mechanism. Four fields
     * are owed — `entity_type`, `entity_id`, `kind` and `filename` — and two
     * are decided for you: `source` defaults to 'storage' and `visibility` to
     * 'customer', because a document a finance system issues to a customer is the
     * normal case. Three refusals are worth knowing before the first call:
     * `entity_type` accepts `order` and nothing else yet and its refusal NAMES
     * what it accepts, `kind` has to be one this tenant keeps (GET
     * /documents/kinds) and its refusal lists them, and the byte binding is the
     * database's — `source: 'storage'` needs a `storage_asset_id`, `source:
     * 'external'` an `external_url`.
     *
     * @param string $entityId
     * @param string $entityType
     * @param string $filename
     * @param string $kind
     * @param int|\Revenexx\Omitted|null $byteSize
     * @param string|\Revenexx\Omitted|null $contentType
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $deliveryPath
     * @param string|\Revenexx\Omitted|null $dueDate
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param string|\Revenexx\Omitted|null $externalUrl
     * @param string|\Revenexx\Omitted|null $issuedAt
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $number
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?DocumentSource $source
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $storageAssetId
     * @param float|\Revenexx\Omitted|null $totalAmount
     * @param ?DocumentVisibility $visibility
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsCreate(string $entityId, string $entityType, string $filename, string $kind, int|\Revenexx\Omitted|null $byteSize = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contentType = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deliveryPath = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dueDate = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $issuedAt = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $number = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?DocumentSource $source = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $storageAssetId = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $totalAmount = \Revenexx\Omitted::Value, ?DocumentVisibility $visibility = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/documents'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($byteSize !== \Revenexx\Omitted::Value) {
            $apiParams['byte_size'] = $byteSize;
        }
        if ($contentType !== \Revenexx\Omitted::Value) {
            $apiParams['content_type'] = $contentType;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($deliveryPath !== \Revenexx\Omitted::Value) {
            $apiParams['delivery_path'] = $deliveryPath;
        }
        if ($dueDate !== \Revenexx\Omitted::Value) {
            $apiParams['due_date'] = $dueDate;
        }
        $apiParams['entity_id'] = $entityId;
        $apiParams['entity_type'] = $entityType;
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($externalUrl !== \Revenexx\Omitted::Value) {
            $apiParams['external_url'] = $externalUrl;
        }
        $apiParams['filename'] = $filename;
        if ($issuedAt !== \Revenexx\Omitted::Value) {
            $apiParams['issued_at'] = $issuedAt;
        }
        $apiParams['kind'] = $kind;
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($number !== \Revenexx\Omitted::Value) {
            $apiParams['number'] = $number;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($storageAssetId !== \Revenexx\Omitted::Value) {
            $apiParams['storage_asset_id'] = $storageAssetId;
        }
        if ($totalAmount !== \Revenexx\Omitted::Value) {
            $apiParams['total_amount'] = $totalAmount;
        }
        if (!is_null($visibility)) {
            $apiParams['visibility'] = $visibility;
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
     * A document is one record a merchant issued and filed against a transaction
     * — an invoice, a delivery note, a credit note, a return receipt. The row
     * is the REGISTER entry: it says which transaction the document belongs to,
     * what kind of record it is, the number a customer quotes, who may read it
     * and where its bytes live. It never holds the bytes, and this app never
     * produces a document. Removes every register entry in the trash for good,
     * oldest first, up to 1000 per call — the Cockpit's "empty the trash". What
     * could not be deleted stays in the trash and is listed under `blocked` with
     * the reason. The files are not touched.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsEmptyTrash(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/documents/trash/empty'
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
     * A document is one record a merchant issued and filed against a transaction
     * — an invoice, a delivery note, a credit note, a return receipt. The row
     * is the REGISTER entry: it says which transaction the document belongs to,
     * what kind of record it is, the number a customer quotes, who may read it
     * and where its bytes live. It never holds the bytes, and this app never
     * produces a document. The purge the nightly schedule runs, callable by hand:
     * every document that went into the trash longer ago than the tenant's trash
     * retention is deleted for good, and `purge_at` of the rest is brought in
     * line with that retention. When the retention cannot be read the run does
     * nothing and says so (`skipped: true`) — guessing would be the dangerous
     * direction.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsPurge(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/documents/documents/trash/purge'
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
     * A document is one record a merchant issued and filed against a transaction
     * — an invoice, a delivery note, a credit note, a return receipt. The row
     * is the REGISTER entry: it says which transaction the document belongs to,
     * what kind of record it is, the number a customer quotes, who may read it
     * and where its bytes live. It never holds the bytes, and this app never
     * produces a document. Deleting is two steps. A live document goes into the
     * TRASH: it stays where it is with `deleted_at` set, is left out of every
     * list and every storefront answer, hands out no link and refuses edits —
     * and POST /documents/documents/{id}/restore brings it back exactly as it
     * was. A DELETE on a document that is already in the trash removes the
     * register entry for good, and so do emptying the trash and the nightly purge
     * once the tenant's trash retention (90 days unless the tenant set another)
     * has passed. Neither step deletes the file: the bytes live in the platform's
     * asset storage or on the tenant's own host, and this app has never held
     * them. A feed re-sending a trashed document by its `external_id` is refused
     * with 409 `in_trash` rather than reviving it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/documents/{id}'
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
     * A document is one record a merchant issued and filed against a transaction
     * — an invoice, a delivery note, a credit note, a return receipt. The row
     * is the REGISTER entry: it says which transaction the document belongs to,
     * what kind of record it is, the number a customer quotes, who may read it
     * and where its bytes live. It never holds the bytes, and this app never
     * produces a document. This is the route that turns an id back into a
     * document, and the one place the visibility promise is easiest to get wrong:
     * an `internal` document answers 404 to a storefront caller rather than 403,
     * because a refusal that admitted the document exists would confirm what a
     * guessed address was fishing for. An operator reads the same row at the same
     * address, a trashed one included; to a storefront caller a document in the
     * trash is a 404 like an internal one. A BUYER is answered only the documents
     * of their own organization; one filed without an `organization_id` is found
     * through its `entity_id`, never in a plain list. A SALES USER (a caller the
     * rep portal or the Sales Companion asserts) needs revenexx.documents.read,
     * and is answered like a storefront caller — customer documents only, every
     * kind — and on top of that only the documents of the organizations in that
     * permission's data scope, as the gateway states it: their own customers,
     * their team's or all. A document outside the scope is absent from a list and
     * a 404 at its address.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function documentsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/documents/{id}'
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
     * A document is one record a merchant issued and filed against a transaction
     * — an invoice, a delivery note, a credit note, a return receipt. The row
     * is the REGISTER entry: it says which transaction the document belongs to,
     * what kind of record it is, the number a customer quotes, who may read it
     * and where its bytes live. It never holds the bytes, and this app never
     * produces a document. A partial update: omitted fields keep their value, and
     * a body carrying no field at all is refused rather than answered as a no-op.
     * The provenance columns are the ones to leave alone — `source_data` holds
     * the ETag a write-back to the issuing system has to return, and an edit here
     * does not touch it, so what the source said survives being re-filed as
     * internal. The same guards as the create apply to `entity_type`, `kind` and
     * the byte binding, and an internal document is a 404 to a storefront caller
     * here too.
     *
     * @param string $id
     * @param int|\Revenexx\Omitted|null $byteSize
     * @param string|\Revenexx\Omitted|null $contentType
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $deliveryPath
     * @param string|\Revenexx\Omitted|null $dueDate
     * @param ?string $entityId
     * @param ?string $entityType
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param string|\Revenexx\Omitted|null $externalUrl
     * @param ?string $filename
     * @param string|\Revenexx\Omitted|null $issuedAt
     * @param ?string $kind
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $number
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?DocumentSource $source
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $storageAssetId
     * @param float|\Revenexx\Omitted|null $totalAmount
     * @param ?DocumentVisibility $visibility
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsUpdate(string $id, int|\Revenexx\Omitted|null $byteSize = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contentType = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deliveryPath = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dueDate = \Revenexx\Omitted::Value, ?string $entityId = null, ?string $entityType = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalUrl = \Revenexx\Omitted::Value, ?string $filename = null, string|\Revenexx\Omitted|null $issuedAt = \Revenexx\Omitted::Value, ?string $kind = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $number = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?DocumentSource $source = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $storageAssetId = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $totalAmount = \Revenexx\Omitted::Value, ?DocumentVisibility $visibility = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/documents/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($byteSize !== \Revenexx\Omitted::Value) {
            $apiParams['byte_size'] = $byteSize;
        }
        if ($contentType !== \Revenexx\Omitted::Value) {
            $apiParams['content_type'] = $contentType;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($deliveryPath !== \Revenexx\Omitted::Value) {
            $apiParams['delivery_path'] = $deliveryPath;
        }
        if ($dueDate !== \Revenexx\Omitted::Value) {
            $apiParams['due_date'] = $dueDate;
        }
        if (!is_null($entityId)) {
            $apiParams['entity_id'] = $entityId;
        }
        if (!is_null($entityType)) {
            $apiParams['entity_type'] = $entityType;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($externalUrl !== \Revenexx\Omitted::Value) {
            $apiParams['external_url'] = $externalUrl;
        }
        if (!is_null($filename)) {
            $apiParams['filename'] = $filename;
        }
        if ($issuedAt !== \Revenexx\Omitted::Value) {
            $apiParams['issued_at'] = $issuedAt;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($number !== \Revenexx\Omitted::Value) {
            $apiParams['number'] = $number;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($storageAssetId !== \Revenexx\Omitted::Value) {
            $apiParams['storage_asset_id'] = $storageAssetId;
        }
        if ($totalAmount !== \Revenexx\Omitted::Value) {
            $apiParams['total_amount'] = $totalAmount;
        }
        if (!is_null($visibility)) {
            $apiParams['visibility'] = $visibility;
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
     * A document is one record a merchant issued and filed against a transaction
     * — an invoice, a delivery note, a credit note, a return receipt. The row
     * is the REGISTER entry: it says which transaction the document belongs to,
     * what kind of record it is, the number a customer quotes, who may read it
     * and where its bytes live. It never holds the bytes, and this app never
     * produces a document. This is how the bytes are handed over, and the ONLY
     * way: the storage bucket is private, so the answer is a signed URL valid for
     * minutes, which the caller then fetches directly. Nothing streams through
     * this app — a 40 MB invoice through a function with a 15-second timeout is
     * a bad trade, and the signature is the authorisation, so proxying it would
     * add a second copy of a check that is already in the URL. There is no upload
     * route for the same reason in reverse: whoever ISSUES the document uploads
     * it to POST /v1/storage/assets itself, takes the `ast_…` id back and
     * records it here. It is a POST because each call mints a new signature with
     * a new expiry, so the answer must not be cached. ⚠ The AUDIENCE RULE
     * applies here exactly as it does at the document's own address: a storefront
     * caller asking for a link to an `internal` document is answered 404 — not
     * 403 — because a link is the one thing that would turn a guessed id into
     * another buyer's invoice. An `external` document has no asset of ours to
     * sign and is refused with its `external_url` instead. A BUYER is answered
     * only the documents of their own organization; one filed without an
     * `organization_id` is found through its `entity_id`, never in a plain list.
     * A SALES USER (a caller the rep portal or the Sales Companion asserts) needs
     * revenexx.documents.read, and is answered like a storefront caller —
     * customer documents only, every kind — and on top of that only the
     * documents of the organizations in that permission's data scope, as the
     * gateway states it: their own customers, their team's or all. A document
     * outside the scope is absent from a list and a 404 at its address.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsLink(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/documents/{id}/link'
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
     * A document is one record a merchant issued and filed against a transaction
     * — an invoice, a delivery note, a credit note, a return receipt. The row
     * is the REGISTER entry: it says which transaction the document belongs to,
     * what kind of record it is, the number a customer quotes, who may read it
     * and where its bytes live. It never holds the bytes, and this app never
     * produces a document. Restoring clears the trash columns and nothing else:
     * the document is back in the lists, in the storefront's answers and at its
     * link exactly as it was before it was deleted.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function documentsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/documents/documents/{id}/restore'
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
