<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ProductsTrashed;
use Revenexx\Enums\ProductsAssetsListSource;
use Revenexx\Enums\ProductsAssetsListLicense;
use Revenexx\Enums\AssetsLicense;
use Revenexx\Enums\AssetsSource;

class ProductsAssets extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * One piece of media in the decoupled asset domain. The bytes live either in
     * this platform's object store (`source: "storage"` with a `storage_asset_id`
     * that survives a rename) or on somebody else's host (`source: "external"`
     * with an `external_url`), and the database enforces the pair so neither half
     * can be stored alone. A product points at an asset by its code through a
     * media attribute; there is no product-to-asset link table in this app.
     *
     * Every column of `assets` is an exact-match query parameter, `order` sorts
     * by one column, and `limit`/`offset` page through `page.total`. A query key
     * that is NOT a column is dropped rather than refused, and the `filter`
     * object echoes the ones that were understood — that echo is the only way
     * to tell an unfiltered answer from an empty one. It reads rows exactly as
     * they are stored: no join is resolved, no jsonb value is unpacked.
     *
     * Records in the trash are left out: `trashed=only` reads the trash itself,
     * `trashed=include` both. Any other value of `trashed` is refused with 400.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?ProductsTrashed $trashed
     * @param ?string $id
     * @param ?string $assetFamilyId
     * @param ?string $code
     * @param ?ProductsAssetsListSource $source
     * @param ?string $storageAssetId
     * @param ?string $deliveryPath
     * @param ?string $externalUrl
     * @param ?string $fileName
     * @param ?string $fileFormat
     * @param ?int $fileSize
     * @param ?string $fileSizeLabel
     * @param ?string $rightsHolder
     * @param ?ProductsAssetsListLicense $license
     * @param ?string $usageRights
     * @param ?string $licenseValidFrom
     * @param ?string $licenseValidUntil
     * @param ?string $copyrightNotice
     * @param ?string $rightsOrigin
     * @param ?string $attributeValues
     * @param ?string $externalId
     * @param ?string $externalRefs
     * @param ?string $sourceSyncedAt
     * @param ?string $sourceData
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?string $deletedAt
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeAt
     * @param ?string $purgeBlockedReason
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?ProductsTrashed $trashed = null, ?string $id = null, ?string $assetFamilyId = null, ?string $code = null, ?ProductsAssetsListSource $source = null, ?string $storageAssetId = null, ?string $deliveryPath = null, ?string $externalUrl = null, ?string $fileName = null, ?string $fileFormat = null, ?int $fileSize = null, ?string $fileSizeLabel = null, ?string $rightsHolder = null, ?ProductsAssetsListLicense $license = null, ?string $usageRights = null, ?string $licenseValidFrom = null, ?string $licenseValidUntil = null, ?string $copyrightNotice = null, ?string $rightsOrigin = null, ?string $attributeValues = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/assets'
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
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($assetFamilyId)) {
            Client::appendQuery($apiQuery, 'asset_family_id', $assetFamilyId, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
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
        if (!is_null($fileName)) {
            Client::appendQuery($apiQuery, 'file_name', $fileName, 'form', true, false);
        }
        if (!is_null($fileFormat)) {
            Client::appendQuery($apiQuery, 'file_format', $fileFormat, 'form', true, false);
        }
        if (!is_null($fileSize)) {
            Client::appendQuery($apiQuery, 'file_size', $fileSize, 'form', true, false);
        }
        if (!is_null($fileSizeLabel)) {
            Client::appendQuery($apiQuery, 'file_size_label', $fileSizeLabel, 'form', true, false);
        }
        if (!is_null($rightsHolder)) {
            Client::appendQuery($apiQuery, 'rights_holder', $rightsHolder, 'form', true, false);
        }
        if (!is_null($license)) {
            Client::appendQuery($apiQuery, 'license', $license, 'form', true, false);
        }
        if (!is_null($usageRights)) {
            Client::appendQuery($apiQuery, 'usage_rights', $usageRights, 'form', true, false);
        }
        if (!is_null($licenseValidFrom)) {
            Client::appendQuery($apiQuery, 'license_valid_from', $licenseValidFrom, 'form', true, false);
        }
        if (!is_null($licenseValidUntil)) {
            Client::appendQuery($apiQuery, 'license_valid_until', $licenseValidUntil, 'form', true, false);
        }
        if (!is_null($copyrightNotice)) {
            Client::appendQuery($apiQuery, 'copyright_notice', $copyrightNotice, 'form', true, false);
        }
        if (!is_null($rightsOrigin)) {
            Client::appendQuery($apiQuery, 'rights_origin', $rightsOrigin, 'form', true, false);
        }
        if (!is_null($attributeValues)) {
            Client::appendQuery($apiQuery, 'attribute_values', $attributeValues, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($externalRefs)) {
            Client::appendQuery($apiQuery, 'external_refs', $externalRefs, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
        }
        if (!is_null($sourceData)) {
            Client::appendQuery($apiQuery, 'source_data', $sourceData, 'form', true, false);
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
     * Creates one asset and answers 201 with the stored row, including the id and
     * the timestamps the database filled in — a client never sends an id, it
     * reads one back and uses it in the path of every later call.
     *
     * One piece of media in the decoupled asset domain. The bytes live either in
     * this platform's object store (`source: "storage"` with a `storage_asset_id`
     * that survives a rename) or on somebody else's host (`source: "external"`
     * with an `external_url`), and the database enforces the pair so neither half
     * can be stored alone. A product points at an asset by its code through a
     * media attribute; there is no product-to-asset link table in this app.
     *
     * `asset_family_id` and `code` are the only columns the database refuses the
     * row without; everything else has a default or is nullable. A second row
     * with the same `asset_family_id` and `code` answers 409. This app owns the
     * create, because it is the only place an external URL can enter the catalog:
     * an asset with no family falls back to the `default_asset_family` setting,
     * and an `external` one is refused unless the tenant allows external media
     * and the URL's host is on its allow-list.
     *
     * @param string $assetFamilyId
     * @param string $code
     * @param ?mixed $attributeValues
     * @param string|\Revenexx\Omitted|null $copyrightNotice
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param string|\Revenexx\Omitted|null $deliveryPath
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $externalUrl
     * @param string|\Revenexx\Omitted|null $fileFormat
     * @param string|\Revenexx\Omitted|null $fileName
     * @param int|\Revenexx\Omitted|null $fileSize
     * @param AssetsLicense|\Revenexx\Omitted|null $license
     * @param string|\Revenexx\Omitted|null $licenseValidFrom
     * @param string|\Revenexx\Omitted|null $licenseValidUntil
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param string|\Revenexx\Omitted|null $rightsHolder
     * @param string|\Revenexx\Omitted|null $rightsOrigin
     * @param ?AssetsSource $source
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $storageAssetId
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param string|\Revenexx\Omitted|null $usageRights
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetsCreate(string $assetFamilyId, string $code, mixed $attributeValues = null, string|\Revenexx\Omitted|null $copyrightNotice = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deliveryPath = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $fileFormat = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $fileName = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $fileSize = \Revenexx\Omitted::Value, AssetsLicense|\Revenexx\Omitted|null $license = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $licenseValidFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $licenseValidUntil = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $rightsHolder = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $rightsOrigin = \Revenexx\Omitted::Value, ?AssetsSource $source = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $storageAssetId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $usageRights = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/assets'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['asset_family_id'] = $assetFamilyId;
        if (!is_null($attributeValues)) {
            $apiParams['attribute_values'] = $attributeValues;
        }
        $apiParams['code'] = $code;
        if ($copyrightNotice !== \Revenexx\Omitted::Value) {
            $apiParams['copyright_notice'] = $copyrightNotice;
        }
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($deletedBy !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by'] = $deletedBy;
        }
        if ($deletedById !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by_id'] = $deletedById;
        }
        if ($deliveryPath !== \Revenexx\Omitted::Value) {
            $apiParams['delivery_path'] = $deliveryPath;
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
        if ($fileFormat !== \Revenexx\Omitted::Value) {
            $apiParams['file_format'] = $fileFormat;
        }
        if ($fileName !== \Revenexx\Omitted::Value) {
            $apiParams['file_name'] = $fileName;
        }
        if ($fileSize !== \Revenexx\Omitted::Value) {
            $apiParams['file_size'] = $fileSize;
        }
        if ($license !== \Revenexx\Omitted::Value) {
            $apiParams['license'] = $license;
        }
        if ($licenseValidFrom !== \Revenexx\Omitted::Value) {
            $apiParams['license_valid_from'] = $licenseValidFrom;
        }
        if ($licenseValidUntil !== \Revenexx\Omitted::Value) {
            $apiParams['license_valid_until'] = $licenseValidUntil;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($rightsHolder !== \Revenexx\Omitted::Value) {
            $apiParams['rights_holder'] = $rightsHolder;
        }
        if ($rightsOrigin !== \Revenexx\Omitted::Value) {
            $apiParams['rights_origin'] = $rightsOrigin;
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
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
        }
        if ($usageRights !== \Revenexx\Omitted::Value) {
            $apiParams['usage_rights'] = $usageRights;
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
     * Deletes the assets in the trash for good, oldest first, up to 200 per call,
     * each through the same checks as a second `DELETE`. One that is held is
     * reported with its reason and the rest go on; `more` says another call has
     * work left. Refused with 403 for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetsEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/assets/trash/empty'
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
     * Moves one asset to the trash — or, called on one that is already there,
     * deletes it for good.
     *
     * The first call stamps the asset, and nothing goes with it; all of them
     * share one `trash_batch` and come back together on `POST …/{id}/restore`.
     * Nothing that points at it changes: its assignments stay and stop acting,
     * and the answer lists them as warnings with a count. Its code (within its
     * asset family) stays reserved while it is in the trash.
     *
     * The second call deletes it for good, with the rows of its group, and only
     * then do the cascades and `*.deleted` happen. It is refused with 409 while a
     * blocker holds: nothing in the catalog holds an asset — products,
     * categories and manufacturers that name it keep their reference and are
     * counted as warnings. Its stored file is removed through the storage service
     * first (`DELETE /v1/storage/assets/{id}`), unless another asset row uses the
     * same file; a storage that does not answer holds the delete
     * (`storage_unreachable`). A blocker that could not be checked counts as one.
     * It is refused with 403 for a storefront contact — deleting for good is
     * back-office work.
     *
     * An id no asset of this tenant carries answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/assets/{id}'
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
     * Reads one asset by its id — the whole row, every column, as it is stored.
     *
     * One piece of media in the decoupled asset domain. The bytes live either in
     * this platform's object store (`source: "storage"` with a `storage_asset_id`
     * that survives a rename) or on somebody else's host (`source: "external"`
     * with an `external_url`), and the database enforces the pair so neither half
     * can be stored alone. A product points at an asset by its code through a
     * media attribute; there is no product-to-asset link table in this app.
     *
     * An id no asset of this tenant carries answers 404, and so does one
     * belonging to another tenant: row-level security makes that row invisible
     * rather than forbidden. A malformed id answers 400 before the route is
     * reached.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/assets/{id}'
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
     * Updates one asset by id. A partial patch: the body names only the columns
     * to change and every column it leaves out keeps its current value, so there
     * is no read-modify-write and no way to blank a field by forgetting it.
     *
     * One piece of media in the decoupled asset domain. The bytes live either in
     * this platform's object store (`source: "storage"` with a `storage_asset_id`
     * that survives a rename) or on somebody else's host (`source: "external"`
     * with an `external_url`), and the database enforces the pair so neither half
     * can be stored alone. A product points at an asset by its code through a
     * media attribute; there is no product-to-asset link table in this app.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `asset_family_id` and `code` answers 409.
     *
     * @param string $id
     * @param ?string $assetFamilyId
     * @param ?mixed $attributeValues
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $copyrightNotice
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param string|\Revenexx\Omitted|null $deliveryPath
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $externalUrl
     * @param string|\Revenexx\Omitted|null $fileFormat
     * @param string|\Revenexx\Omitted|null $fileName
     * @param int|\Revenexx\Omitted|null $fileSize
     * @param AssetsLicense|\Revenexx\Omitted|null $license
     * @param string|\Revenexx\Omitted|null $licenseValidFrom
     * @param string|\Revenexx\Omitted|null $licenseValidUntil
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param string|\Revenexx\Omitted|null $rightsHolder
     * @param string|\Revenexx\Omitted|null $rightsOrigin
     * @param ?AssetsSource $source
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $storageAssetId
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param string|\Revenexx\Omitted|null $usageRights
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetsUpdate(string $id, ?string $assetFamilyId = null, mixed $attributeValues = null, ?string $code = null, string|\Revenexx\Omitted|null $copyrightNotice = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deliveryPath = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $fileFormat = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $fileName = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $fileSize = \Revenexx\Omitted::Value, AssetsLicense|\Revenexx\Omitted|null $license = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $licenseValidFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $licenseValidUntil = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $rightsHolder = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $rightsOrigin = \Revenexx\Omitted::Value, ?AssetsSource $source = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $storageAssetId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $usageRights = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/assets/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($assetFamilyId)) {
            $apiParams['asset_family_id'] = $assetFamilyId;
        }
        if (!is_null($attributeValues)) {
            $apiParams['attribute_values'] = $attributeValues;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($copyrightNotice !== \Revenexx\Omitted::Value) {
            $apiParams['copyright_notice'] = $copyrightNotice;
        }
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($deletedBy !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by'] = $deletedBy;
        }
        if ($deletedById !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by_id'] = $deletedById;
        }
        if ($deliveryPath !== \Revenexx\Omitted::Value) {
            $apiParams['delivery_path'] = $deliveryPath;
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
        if ($fileFormat !== \Revenexx\Omitted::Value) {
            $apiParams['file_format'] = $fileFormat;
        }
        if ($fileName !== \Revenexx\Omitted::Value) {
            $apiParams['file_name'] = $fileName;
        }
        if ($fileSize !== \Revenexx\Omitted::Value) {
            $apiParams['file_size'] = $fileSize;
        }
        if ($license !== \Revenexx\Omitted::Value) {
            $apiParams['license'] = $license;
        }
        if ($licenseValidFrom !== \Revenexx\Omitted::Value) {
            $apiParams['license_valid_from'] = $licenseValidFrom;
        }
        if ($licenseValidUntil !== \Revenexx\Omitted::Value) {
            $apiParams['license_valid_until'] = $licenseValidUntil;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($rightsHolder !== \Revenexx\Omitted::Value) {
            $apiParams['rights_holder'] = $rightsHolder;
        }
        if ($rightsOrigin !== \Revenexx\Omitted::Value) {
            $apiParams['rights_origin'] = $rightsOrigin;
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
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
        }
        if ($usageRights !== \Revenexx\Omitted::Value) {
            $apiParams['usage_rights'] = $usageRights;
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
     * Brings a asset back from the trash, together with every record that went
     * with it (its `trash_batch`). A record trashed on its own before stays in
     * the trash. Everything that pointed at it acts again as it did, because
     * nothing was changed when it went.
     *
     * Restoring needs the same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/assets/{id}/restore'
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
     * How many products name this asset — by its code or its delivery path —
     * in a media attribute of their common values (RAD-376). Counted on request,
     * never stored, so it cannot go stale; it is the same count a trash of the
     * asset warns with. Products in the trash are not counted.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetsUsage(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/assets/{id}/usage'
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
