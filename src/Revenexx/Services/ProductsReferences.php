<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class ProductsReferences extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A domain of records the catalog POINTS AT instead of duplicating —
     * brands, manufacturers, care instructions. Declaring one is how a brand
     * comes to be edited in one place rather than on nine thousand products. A
     * reference entity has attributes of its own (`attributes` rows with
     * `entity_type: "reference_entity"` and this entity's code as `entity_ref`),
     * which is what makes its records more than a label.
     *
     * Every column of `reference_entities` is an exact-match query parameter,
     * `order` sorts by one column, and `limit`/`offset` page through
     * `page.total`. A query key that is NOT a column is dropped rather than
     * refused, and the `filter` object echoes the ones that were understood —
     * that echo is the only way to tell an unfiltered answer from an empty one.
     * It reads rows exactly as they are stored: no join is resolved, no jsonb
     * value is unpacked.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $code
     * @param ?string $labels
     * @param ?string $image
     * @param ?bool $active
     * @param ?string $externalId
     * @param ?string $externalRefs
     * @param ?string $sourceSyncedAt
     * @param ?string $sourceData
     * @param ?string $metadata
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntitiesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $labels = null, ?string $image = null, ?bool $active = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $metadata = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/reference_entities'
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
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($image)) {
            Client::appendQuery($apiQuery, 'image', $image, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
        if (!is_null($metadata)) {
            Client::appendQuery($apiQuery, 'metadata', $metadata, 'form', true, false);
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
     * Creates one reference entity and answers 201 with the stored row, including
     * the id and the timestamps the database filled in — a client never sends
     * an id, it reads one back and uses it in the path of every later call.
     *
     * A domain of records the catalog POINTS AT instead of duplicating —
     * brands, manufacturers, care instructions. Declaring one is how a brand
     * comes to be edited in one place rather than on nine thousand products. A
     * reference entity has attributes of its own (`attributes` rows with
     * `entity_type: "reference_entity"` and this entity's code as `entity_ref`),
     * which is what makes its records more than a label.
     *
     * `code` is the only column the database refuses the row without; everything
     * else has a default or is nullable. A second row with the same `code`
     * answers 409.
     *
     * @param string $code
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $image
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntitiesCreate(string $code, ?bool $active = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $image = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/reference_entities'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($image !== \Revenexx\Omitted::Value) {
            $apiParams['image'] = $image;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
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
     * Deletes one reference entity by id. It is a hard delete — the row is
     * gone, and the answer is a confirmation rather than a result to branch on.
     *
     * It takes what hangs off it: reference entity records
     * (`reference_entity_id`) are deleted with it.
     *
     * An id no reference entity of this tenant carries answers 404; there is no
     * 409, because every foreign key pointing at this entity resolves itself on
     * delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntitiesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/reference_entities/{id}'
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
     * Reads one reference entity by its id — the whole row, every column, as it
     * is stored.
     *
     * A domain of records the catalog POINTS AT instead of duplicating —
     * brands, manufacturers, care instructions. Declaring one is how a brand
     * comes to be edited in one place rather than on nine thousand products. A
     * reference entity has attributes of its own (`attributes` rows with
     * `entity_type: "reference_entity"` and this entity's code as `entity_ref`),
     * which is what makes its records more than a label.
     *
     * An id no reference entity of this tenant carries answers 404, and so does
     * one belonging to another tenant: row-level security makes that row
     * invisible rather than forbidden. A malformed id answers 400 before the
     * route is reached.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntitiesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/reference_entities/{id}'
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
     * Updates one reference entity by id. A partial patch: the body names only
     * the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * A domain of records the catalog POINTS AT instead of duplicating —
     * brands, manufacturers, care instructions. Declaring one is how a brand
     * comes to be edited in one place rather than on nine thousand products. A
     * reference entity has attributes of its own (`attributes` rows with
     * `entity_type: "reference_entity"` and this entity's code as `entity_ref`),
     * which is what makes its records more than a label.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $image
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntitiesUpdate(string $id, ?bool $active = null, ?string $code = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $image = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/reference_entities/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($image !== \Revenexx\Omitted::Value) {
            $apiParams['image'] = $image;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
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
     * One record of a reference entity — one brand, one manufacturer. A product
     * that points at it stores this record's CODE, exactly the way a select
     * stores an option code, and the record's own properties live in its scoped
     * `attribute_values` document. `GET /products/attribute-schema` offers these
     * records as the `options` of any attribute that points at their entity, so a
     * picker needs no second call.
     *
     * Every column of `reference_entity_records` is an exact-match query
     * parameter, `order` sorts by one column, and `limit`/`offset` page through
     * `page.total`. A query key that is NOT a column is dropped rather than
     * refused, and the `filter` object echoes the ones that were understood —
     * that echo is the only way to tell an unfiltered answer from an empty one.
     * It reads rows exactly as they are stored: no join is resolved, no jsonb
     * value is unpacked.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $referenceEntityId
     * @param ?string $code
     * @param ?string $labels
     * @param ?string $attributeValues
     * @param ?bool $active
     * @param ?string $externalId
     * @param ?string $externalRefs
     * @param ?string $sourceSyncedAt
     * @param ?string $sourceData
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntityRecordsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $referenceEntityId = null, ?string $code = null, ?string $labels = null, ?string $attributeValues = null, ?bool $active = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/reference_entity_records'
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
        if (!is_null($referenceEntityId)) {
            Client::appendQuery($apiQuery, 'reference_entity_id', $referenceEntityId, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($attributeValues)) {
            Client::appendQuery($apiQuery, 'attribute_values', $attributeValues, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Creates one reference entity record and answers 201 with the stored row,
     * including the id and the timestamps the database filled in — a client
     * never sends an id, it reads one back and uses it in the path of every later
     * call.
     *
     * One record of a reference entity — one brand, one manufacturer. A product
     * that points at it stores this record's CODE, exactly the way a select
     * stores an option code, and the record's own properties live in its scoped
     * `attribute_values` document. `GET /products/attribute-schema` offers these
     * records as the `options` of any attribute that points at their entity, so a
     * picker needs no second call.
     *
     * `reference_entity_id` and `code` are the only columns the database refuses
     * the row without; everything else has a default or is nullable. A second row
     * with the same `reference_entity_id` and `code` answers 409.
     *
     * @param string $code
     * @param string $referenceEntityId
     * @param ?bool $active
     * @param ?mixed $attributeValues
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?mixed $labels
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntityRecordsCreate(string $code, string $referenceEntityId, ?bool $active = null, mixed $attributeValues = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/reference_entity_records'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($attributeValues)) {
            $apiParams['attribute_values'] = $attributeValues;
        }
        $apiParams['code'] = $code;
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        $apiParams['reference_entity_id'] = $referenceEntityId;
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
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
     * Deletes one reference entity record by id. It is a hard delete — the row
     * is gone, and the answer is a confirmation rather than a result to branch
     * on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no reference entity record of this tenant carries answers 404; there
     * is no 409, because every foreign key pointing at this entity resolves
     * itself on delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntityRecordsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/reference_entity_records/{id}'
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
     * Reads one reference entity record by its id — the whole row, every
     * column, as it is stored.
     *
     * One record of a reference entity — one brand, one manufacturer. A product
     * that points at it stores this record's CODE, exactly the way a select
     * stores an option code, and the record's own properties live in its scoped
     * `attribute_values` document. `GET /products/attribute-schema` offers these
     * records as the `options` of any attribute that points at their entity, so a
     * picker needs no second call.
     *
     * An id no reference entity record of this tenant carries answers 404, and so
     * does one belonging to another tenant: row-level security makes that row
     * invisible rather than forbidden. A malformed id answers 400 before the
     * route is reached.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntityRecordsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/reference_entity_records/{id}'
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
     * Updates one reference entity record by id. A partial patch: the body names
     * only the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * One record of a reference entity — one brand, one manufacturer. A product
     * that points at it stores this record's CODE, exactly the way a select
     * stores an option code, and the record's own properties live in its scoped
     * `attribute_values` document. `GET /products/attribute-schema` offers these
     * records as the `options` of any attribute that points at their entity, so a
     * picker needs no second call.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `reference_entity_id` and `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?mixed $attributeValues
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?mixed $labels
     * @param ?string $referenceEntityId
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsReferenceEntityRecordsUpdate(string $id, ?bool $active = null, mixed $attributeValues = null, ?string $code = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, ?string $referenceEntityId = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/reference_entity_records/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($attributeValues)) {
            $apiParams['attribute_values'] = $attributeValues;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($referenceEntityId)) {
            $apiParams['reference_entity_id'] = $referenceEntityId;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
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
}
