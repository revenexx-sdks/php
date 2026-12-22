<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ProductsAttributeSchemaEntityType;
use Revenexx\Enums\ProductsKind;

class ProductsDataModel extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A class of media with one shared shape — packshots, datasheets, line
     * drawings. The family decides which attributes an asset of it carries (alt
     * text, copyright, an expiry date) and, through `naming_convention`, how a
     * file of it is named — which is what lets an import bind a file to a
     * product with no mapping table.
     *
     * Every column of `asset_families` is an exact-match query parameter, `order`
     * sorts by one column, and `limit`/`offset` page through `page.total`. A
     * query key that is NOT a column is dropped rather than refused, and the
     * `filter` object echoes the ones that were understood — that echo is the
     * only way to tell an unfiltered answer from an empty one. It reads rows
     * exactly as they are stored: no join is resolved, no jsonb value is
     * unpacked.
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
     * @param ?string $namingConvention
     * @param ?bool $active
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetFamiliesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $labels = null, ?string $namingConvention = null, ?bool $active = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/asset_families'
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
        if (!is_null($namingConvention)) {
            Client::appendQuery($apiQuery, 'naming_convention', $namingConvention, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Creates one asset family and answers 201 with the stored row, including the
     * id and the timestamps the database filled in — a client never sends an
     * id, it reads one back and uses it in the path of every later call.
     *
     * A class of media with one shared shape — packshots, datasheets, line
     * drawings. The family decides which attributes an asset of it carries (alt
     * text, copyright, an expiry date) and, through `naming_convention`, how a
     * file of it is named — which is what lets an import bind a file to a
     * product with no mapping table.
     *
     * `code` is the only column the database refuses the row without; everything
     * else has a default or is nullable. A second row with the same `code`
     * answers 409.
     *
     * @param string $code
     * @param ?bool $active
     * @param ?mixed $labels
     * @param ?mixed $namingConvention
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetFamiliesCreate(string $code, ?bool $active = null, mixed $labels = \Revenexx\Omitted::Value, mixed $namingConvention = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/asset_families'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($namingConvention !== \Revenexx\Omitted::Value) {
            $apiParams['naming_convention'] = $namingConvention;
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
     * Deletes one asset family by id. It is a hard delete — the row is gone,
     * and the answer is a confirmation rather than a result to branch on.
     *
     * It takes what hangs off it: assets (`asset_family_id`) are deleted with it.
     *
     * An id no asset family of this tenant carries answers 404; there is no 409,
     * because every foreign key pointing at this entity resolves itself on delete
     * rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetFamiliesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/asset_families/{id}'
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
     * Reads one asset family by its id — the whole row, every column, as it is
     * stored.
     *
     * A class of media with one shared shape — packshots, datasheets, line
     * drawings. The family decides which attributes an asset of it carries (alt
     * text, copyright, an expiry date) and, through `naming_convention`, how a
     * file of it is named — which is what lets an import bind a file to a
     * product with no mapping table.
     *
     * An id no asset family of this tenant carries answers 404, and so does one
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
    public function productsAssetFamiliesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/asset_families/{id}'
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
     * Updates one asset family by id. A partial patch: the body names only the
     * columns to change and every column it leaves out keeps its current value,
     * so there is no read-modify-write and no way to blank a field by forgetting
     * it.
     *
     * A class of media with one shared shape — packshots, datasheets, line
     * drawings. The family decides which attributes an asset of it carries (alt
     * text, copyright, an expiry date) and, through `naming_convention`, how a
     * file of it is named — which is what lets an import bind a file to a
     * product with no mapping table.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?mixed $labels
     * @param ?mixed $namingConvention
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssetFamiliesUpdate(string $id, ?bool $active = null, ?string $code = null, mixed $labels = \Revenexx\Omitted::Value, mixed $namingConvention = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/asset_families/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($namingConvention !== \Revenexx\Omitted::Value) {
            $apiParams['naming_convention'] = $namingConvention;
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
     * The KIND of relation two products can have — cross-sell, accessory, spare
     * part, bill of materials. `is_two_way` declares the relation symmetric and
     * `is_quantified` declares that it carries a quantity; both are declarations
     * a client READS rather than behaviour this app performs — it stores one
     * row per direction and never creates the mirror for you.
     *
     * Every column of `association_types` is an exact-match query parameter,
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
     * @param ?bool $isTwoWay
     * @param ?bool $isQuantified
     * @param ?string $labels
     * @param ?bool $active
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsAssociationTypesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?bool $isTwoWay = null, ?bool $isQuantified = null, ?string $labels = null, ?bool $active = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/association_types'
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
        if (!is_null($isTwoWay)) {
            Client::appendQuery($apiQuery, 'is_two_way', $isTwoWay, 'form', true, false);
        }
        if (!is_null($isQuantified)) {
            Client::appendQuery($apiQuery, 'is_quantified', $isQuantified, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Creates one association type and answers 201 with the stored row, including
     * the id and the timestamps the database filled in — a client never sends
     * an id, it reads one back and uses it in the path of every later call.
     *
     * The KIND of relation two products can have — cross-sell, accessory, spare
     * part, bill of materials. `is_two_way` declares the relation symmetric and
     * `is_quantified` declares that it carries a quantity; both are declarations
     * a client READS rather than behaviour this app performs — it stores one
     * row per direction and never creates the mirror for you.
     *
     * `code` is the only column the database refuses the row without; everything
     * else has a default or is nullable. A second row with the same `code`
     * answers 409.
     *
     * @param string $code
     * @param ?bool $active
     * @param ?bool $isQuantified
     * @param ?bool $isTwoWay
     * @param ?mixed $labels
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssociationTypesCreate(string $code, ?bool $active = null, ?bool $isQuantified = null, ?bool $isTwoWay = null, mixed $labels = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/association_types'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if (!is_null($isQuantified)) {
            $apiParams['is_quantified'] = $isQuantified;
        }
        if (!is_null($isTwoWay)) {
            $apiParams['is_two_way'] = $isTwoWay;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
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
     * Deletes one association type by id. It is a hard delete — the row is
     * gone, and the answer is a confirmation rather than a result to branch on.
     *
     * It takes what hangs off it: product associations (`association_type_id`)
     * are deleted with it.
     *
     * An id no association type of this tenant carries answers 404; there is no
     * 409, because every foreign key pointing at this entity resolves itself on
     * delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssociationTypesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/association_types/{id}'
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
     * Reads one association type by its id — the whole row, every column, as it
     * is stored.
     *
     * The KIND of relation two products can have — cross-sell, accessory, spare
     * part, bill of materials. `is_two_way` declares the relation symmetric and
     * `is_quantified` declares that it carries a quantity; both are declarations
     * a client READS rather than behaviour this app performs — it stores one
     * row per direction and never creates the mirror for you.
     *
     * An id no association type of this tenant carries answers 404, and so does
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
    public function productsAssociationTypesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/association_types/{id}'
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
     * Updates one association type by id. A partial patch: the body names only
     * the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * The KIND of relation two products can have — cross-sell, accessory, spare
     * part, bill of materials. `is_two_way` declares the relation symmetric and
     * `is_quantified` declares that it carries a quantity; both are declarations
     * a client READS rather than behaviour this app performs — it stores one
     * row per direction and never creates the mirror for you.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?bool $isQuantified
     * @param ?bool $isTwoWay
     * @param ?mixed $labels
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAssociationTypesUpdate(string $id, ?bool $active = null, ?string $code = null, ?bool $isQuantified = null, ?bool $isTwoWay = null, mixed $labels = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/association_types/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($isQuantified)) {
            $apiParams['is_quantified'] = $isQuantified;
        }
        if (!is_null($isTwoWay)) {
            $apiParams['is_two_way'] = $isTwoWay;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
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
     * Which fields does this family have — one ready-to-render list, not six
     * joined tables. The catalog's SHAPE is tenant data: a product's properties
     * are rows in `attributes`, grouped by `attribute_groups`, selected per
     * family by `family_attributes`, with their permitted values in
     * `attribute_options` and their variant axes in `family_variants`. Reading
     * that shape used to mean five reads, a join, and a private `attributes.type`
     * → input mapping in every client — and that mapping is the part that
     * must live here, because the type list carries no CHECK by design and an
     * integrator extends it. Answers one field list instead, ordered by group
     * then by the family's own ordering. Without a family it answers every
     * attribute declared for `entity_type`/`entity_ref` — the shape of a
     * reference entity's records or an asset family, which have attributes but no
     * family. Writes nothing.
     *
     * @param ?string $familyId
     * @param ?string $familyCode
     * @param ?ProductsAttributeSchemaEntityType $entityType
     * @param ?string $entityRef
     * @param ?string $locale
     * @param ?string $channel
     * @param ?ProductsKind $kind
     * @param ?string $system
     * @param ?string $classCode
     * @param ?string $release
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributeSchema(?string $familyId = null, ?string $familyCode = null, ?ProductsAttributeSchemaEntityType $entityType = null, ?string $entityRef = null, ?string $locale = null, ?string $channel = null, ?ProductsKind $kind = null, ?string $system = null, ?string $classCode = null, ?string $release = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/attribute-schema'
        );

        $apiQuery = [];
        if (!is_null($familyId)) {
            Client::appendQuery($apiQuery, 'family_id', $familyId, 'form', true, false);
        }
        if (!is_null($familyCode)) {
            Client::appendQuery($apiQuery, 'family_code', $familyCode, 'form', true, false);
        }
        if (!is_null($entityType)) {
            Client::appendQuery($apiQuery, 'entity_type', $entityType, 'form', true, false);
        }
        if (!is_null($entityRef)) {
            Client::appendQuery($apiQuery, 'entity_ref', $entityRef, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($channel)) {
            Client::appendQuery($apiQuery, 'channel', $channel, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($system)) {
            Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);
        }
        if (!is_null($classCode)) {
            Client::appendQuery($apiQuery, 'class_code', $classCode, 'form', true, false);
        }
        if (!is_null($release)) {
            Client::appendQuery($apiQuery, 'release', $release, 'form', true, false);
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
     * The attribute types a merchant may choose for a new attribute, with their
     * names: the types the Cockpit offers, and `classification` beside them while
     * the classifications app is installed for the tenant and answers. Without
     * that app the type is not offered, and every other type is.
     *
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributeTypesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/attribute-types'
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
     * An attribute group is a SECTION of a product form — "Technical
     * attributes", "Logistics" — and the thing every attribute is filed under.
     * It carries a `position`, which is the order the sections appear in, and
     * per-language `labels`, which is what an operator reads; the `code` is what
     * an attribute joins on and is never shown. `GET /products/attribute-schema`
     * already resolves a group's heading onto every field it returns, so these
     * routes are for MANAGING the sections, not for rendering a form.
     *
     * Every column of `attribute_groups` is an exact-match query parameter,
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
     * @param ?int $position
     * @param ?string $labels
     * @param ?bool $active
     * @param ?bool $storefrontVisible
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
    public function productsAttributeGroupsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?int $position = null, ?string $labels = null, ?bool $active = null, ?bool $storefrontVisible = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $metadata = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/attribute_groups'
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
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($storefrontVisible)) {
            Client::appendQuery($apiQuery, 'storefront_visible', $storefrontVisible, 'form', true, false);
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
     * Creates one attribute group and answers 201 with the stored row, including
     * the id and the timestamps the database filled in — a client never sends
     * an id, it reads one back and uses it in the path of every later call.
     *
     * An attribute group is a SECTION of a product form — "Technical
     * attributes", "Logistics" — and the thing every attribute is filed under.
     * It carries a `position`, which is the order the sections appear in, and
     * per-language `labels`, which is what an operator reads; the `code` is what
     * an attribute joins on and is never shown. `GET /products/attribute-schema`
     * already resolves a group's heading onto every field it returns, so these
     * routes are for MANAGING the sections, not for rendering a form.
     *
     * `code` is the only column the database refuses the row without; everything
     * else has a default or is nullable. A second row with the same `code`
     * answers 409.
     *
     * @param string $code
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?int $position
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?bool $storefrontVisible
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributeGroupsCreate(string $code, ?bool $active = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, ?int $position = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?bool $storefrontVisible = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/attribute_groups'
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
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($storefrontVisible)) {
            $apiParams['storefront_visible'] = $storefrontVisible;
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
     * Deletes one attribute group by id. It is a hard delete — the row is gone,
     * and the answer is a confirmation rather than a result to branch on.
     *
     * `attributes.group_id` and `family_attributes.group_id` are set to null
     * instead, so the rows that pointed at it survive the delete rather than
     * going with it.
     *
     * An id no attribute group of this tenant carries answers 404; there is no
     * 409, because every foreign key pointing at this entity resolves itself on
     * delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributeGroupsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/attribute_groups/{id}'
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
     * Reads one attribute group by its id — the whole row, every column, as it
     * is stored.
     *
     * An attribute group is a SECTION of a product form — "Technical
     * attributes", "Logistics" — and the thing every attribute is filed under.
     * It carries a `position`, which is the order the sections appear in, and
     * per-language `labels`, which is what an operator reads; the `code` is what
     * an attribute joins on and is never shown. `GET /products/attribute-schema`
     * already resolves a group's heading onto every field it returns, so these
     * routes are for MANAGING the sections, not for rendering a form.
     *
     * An id no attribute group of this tenant carries answers 404, and so does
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
    public function productsAttributeGroupsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/attribute_groups/{id}'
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
     * Updates one attribute group by id. A partial patch: the body names only the
     * columns to change and every column it leaves out keeps its current value,
     * so there is no read-modify-write and no way to blank a field by forgetting
     * it.
     *
     * An attribute group is a SECTION of a product form — "Technical
     * attributes", "Logistics" — and the thing every attribute is filed under.
     * It carries a `position`, which is the order the sections appear in, and
     * per-language `labels`, which is what an operator reads; the `code` is what
     * an attribute joins on and is never shown. `GET /products/attribute-schema`
     * already resolves a group's heading onto every field it returns, so these
     * routes are for MANAGING the sections, not for rendering a form.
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
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?int $position
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?bool $storefrontVisible
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributeGroupsUpdate(string $id, ?bool $active = null, ?string $code = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, ?int $position = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?bool $storefrontVisible = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/attribute_groups/{id}'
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
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($storefrontVisible)) {
            $apiParams['storefront_visible'] = $storefrontVisible;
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
     * The permitted values of one select or multi-select attribute. A record
     * stores the option's CODE and never its label, so renaming an option in
     * every language leaves every product that picked it untouched, and
     * `position` is the order it appears in the dropdown. `GET
     * /products/attribute-schema` republishes these as a field's `options`,
     * already resolved for a locale.
     *
     * Every column of `attribute_options` is an exact-match query parameter,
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
     * @param ?string $attributeId
     * @param ?string $code
     * @param ?int $position
     * @param ?string $swatch
     * @param ?string $labels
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
    public function productsAttributeOptionsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $attributeId = null, ?string $code = null, ?int $position = null, ?string $swatch = null, ?string $labels = null, ?bool $active = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $metadata = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/attribute_options'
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
        if (!is_null($attributeId)) {
            Client::appendQuery($apiQuery, 'attribute_id', $attributeId, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($swatch)) {
            Client::appendQuery($apiQuery, 'swatch', $swatch, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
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
     * Creates one attribute option and answers 201 with the stored row, including
     * the id and the timestamps the database filled in — a client never sends
     * an id, it reads one back and uses it in the path of every later call.
     *
     * The permitted values of one select or multi-select attribute. A record
     * stores the option's CODE and never its label, so renaming an option in
     * every language leaves every product that picked it untouched, and
     * `position` is the order it appears in the dropdown. `GET
     * /products/attribute-schema` republishes these as a field's `options`,
     * already resolved for a locale.
     *
     * `attribute_id` and `code` are the only columns the database refuses the row
     * without; everything else has a default or is nullable. A second row with
     * the same `attribute_id` and `code` answers 409.
     *
     * @param string $attributeId
     * @param string $code
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?int $position
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?mixed $swatch
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributeOptionsCreate(string $attributeId, string $code, ?bool $active = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, ?int $position = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, mixed $swatch = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/attribute_options'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['attribute_id'] = $attributeId;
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
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($swatch !== \Revenexx\Omitted::Value) {
            $apiParams['swatch'] = $swatch;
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
     * Deletes one attribute option by id. It is a hard delete — the row is
     * gone, and the answer is a confirmation rather than a result to branch on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no attribute option of this tenant carries answers 404; there is no
     * 409, because every foreign key pointing at this entity resolves itself on
     * delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributeOptionsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/attribute_options/{id}'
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
     * Reads one attribute option by its id — the whole row, every column, as it
     * is stored.
     *
     * The permitted values of one select or multi-select attribute. A record
     * stores the option's CODE and never its label, so renaming an option in
     * every language leaves every product that picked it untouched, and
     * `position` is the order it appears in the dropdown. `GET
     * /products/attribute-schema` republishes these as a field's `options`,
     * already resolved for a locale.
     *
     * An id no attribute option of this tenant carries answers 404, and so does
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
    public function productsAttributeOptionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/attribute_options/{id}'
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
     * Updates one attribute option by id. A partial patch: the body names only
     * the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * The permitted values of one select or multi-select attribute. A record
     * stores the option's CODE and never its label, so renaming an option in
     * every language leaves every product that picked it untouched, and
     * `position` is the order it appears in the dropdown. `GET
     * /products/attribute-schema` republishes these as a field's `options`,
     * already resolved for a locale.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `attribute_id` and `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $attributeId
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?int $position
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?mixed $swatch
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributeOptionsUpdate(string $id, ?bool $active = null, ?string $attributeId = null, ?string $code = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, ?int $position = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, mixed $swatch = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/attribute_options/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($attributeId)) {
            $apiParams['attribute_id'] = $attributeId;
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
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($swatch !== \Revenexx\Omitted::Value) {
            $apiParams['swatch'] = $swatch;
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
     * An attribute is one property a record can carry, and in an attribute-driven
     * PIM it is a ROW rather than a column: giving the catalog a "net weight" is
     * a create here, not a migration. Its own flags decide everything downstream
     * — `localizable` and `scopable` pick which of the four `attribute_values`
     * buckets its values are written to, `type` picks the editor that renders it,
     * `usable_in_grid` and `is_filterable` are what the product grid reads.
     * `entity_type`/`entity_ref` say which kind of record carries it: a product,
     * one reference entity's records, one asset family, or a category.
     *
     * Every column of `attributes` is an exact-match query parameter, `order`
     * sorts by one column, and `limit`/`offset` page through `page.total`. A
     * query key that is NOT a column is dropped rather than refused, and the
     * `filter` object echoes the ones that were understood — that echo is the
     * only way to tell an unfiltered answer from an empty one. It reads rows
     * exactly as they are stored: no join is resolved, no jsonb value is
     * unpacked.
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
     * @param ?string $entityType
     * @param ?string $entityRef
     * @param ?string $type
     * @param ?string $groupId
     * @param ?bool $localizable
     * @param ?bool $scopable
     * @param ?bool $isUnique
     * @param ?bool $isRequired
     * @param ?bool $isFilterable
     * @param ?bool $usableInGrid
     * @param ?string $validation
     * @param ?string $config
     * @param ?string $labels
     * @param ?int $position
     * @param ?bool $active
     * @param ?bool $storefrontVisible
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
    public function productsAttributesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $entityType = null, ?string $entityRef = null, ?string $type = null, ?string $groupId = null, ?bool $localizable = null, ?bool $scopable = null, ?bool $isUnique = null, ?bool $isRequired = null, ?bool $isFilterable = null, ?bool $usableInGrid = null, ?string $validation = null, ?string $config = null, ?string $labels = null, ?int $position = null, ?bool $active = null, ?bool $storefrontVisible = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $metadata = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/attributes'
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
        if (!is_null($entityType)) {
            Client::appendQuery($apiQuery, 'entity_type', $entityType, 'form', true, false);
        }
        if (!is_null($entityRef)) {
            Client::appendQuery($apiQuery, 'entity_ref', $entityRef, 'form', true, false);
        }
        if (!is_null($type)) {
            Client::appendQuery($apiQuery, 'type', $type, 'form', true, false);
        }
        if (!is_null($groupId)) {
            Client::appendQuery($apiQuery, 'group_id', $groupId, 'form', true, false);
        }
        if (!is_null($localizable)) {
            Client::appendQuery($apiQuery, 'localizable', $localizable, 'form', true, false);
        }
        if (!is_null($scopable)) {
            Client::appendQuery($apiQuery, 'scopable', $scopable, 'form', true, false);
        }
        if (!is_null($isUnique)) {
            Client::appendQuery($apiQuery, 'is_unique', $isUnique, 'form', true, false);
        }
        if (!is_null($isRequired)) {
            Client::appendQuery($apiQuery, 'is_required', $isRequired, 'form', true, false);
        }
        if (!is_null($isFilterable)) {
            Client::appendQuery($apiQuery, 'is_filterable', $isFilterable, 'form', true, false);
        }
        if (!is_null($usableInGrid)) {
            Client::appendQuery($apiQuery, 'usable_in_grid', $usableInGrid, 'form', true, false);
        }
        if (!is_null($validation)) {
            Client::appendQuery($apiQuery, 'validation', $validation, 'form', true, false);
        }
        if (!is_null($config)) {
            Client::appendQuery($apiQuery, 'config', $config, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($storefrontVisible)) {
            Client::appendQuery($apiQuery, 'storefront_visible', $storefrontVisible, 'form', true, false);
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
     * Creates one attribute and answers 201 with the stored row, including the id
     * and the timestamps the database filled in — a client never sends an id,
     * it reads one back and uses it in the path of every later call.
     *
     * An attribute is one property a record can carry, and in an attribute-driven
     * PIM it is a ROW rather than a column: giving the catalog a "net weight" is
     * a create here, not a migration. Its own flags decide everything downstream
     * — `localizable` and `scopable` pick which of the four `attribute_values`
     * buckets its values are written to, `type` picks the editor that renders it,
     * `usable_in_grid` and `is_filterable` are what the product grid reads.
     * `entity_type`/`entity_ref` say which kind of record carries it: a product,
     * one reference entity's records, one asset family, or a category.
     *
     * `code` and `type` are the only columns the database refuses the row
     * without; everything else has a default or is nullable. A second row with
     * the same `entity_type`, `entity_ref`, `code` answers 409.
     *
     * @param string $code
     * @param string $type
     * @param ?bool $active
     * @param ?mixed $config
     * @param string|\Revenexx\Omitted|null $entityRef
     * @param ?string $entityType
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $groupId
     * @param ?bool $isFilterable
     * @param ?bool $isRequired
     * @param ?bool $isUnique
     * @param ?mixed $labels
     * @param ?bool $localizable
     * @param ?mixed $metadata
     * @param ?int $position
     * @param ?bool $scopable
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?bool $storefrontVisible
     * @param ?bool $usableInGrid
     * @param ?mixed $validation
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributesCreate(string $code, string $type, ?bool $active = null, mixed $config = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $entityRef = \Revenexx\Omitted::Value, ?string $entityType = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $groupId = \Revenexx\Omitted::Value, ?bool $isFilterable = null, ?bool $isRequired = null, ?bool $isUnique = null, mixed $labels = \Revenexx\Omitted::Value, ?bool $localizable = null, mixed $metadata = \Revenexx\Omitted::Value, ?int $position = null, ?bool $scopable = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?bool $storefrontVisible = null, ?bool $usableInGrid = null, mixed $validation = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/attributes'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($config !== \Revenexx\Omitted::Value) {
            $apiParams['config'] = $config;
        }
        if ($entityRef !== \Revenexx\Omitted::Value) {
            $apiParams['entity_ref'] = $entityRef;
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
        if ($groupId !== \Revenexx\Omitted::Value) {
            $apiParams['group_id'] = $groupId;
        }
        if (!is_null($isFilterable)) {
            $apiParams['is_filterable'] = $isFilterable;
        }
        if (!is_null($isRequired)) {
            $apiParams['is_required'] = $isRequired;
        }
        if (!is_null($isUnique)) {
            $apiParams['is_unique'] = $isUnique;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($localizable)) {
            $apiParams['localizable'] = $localizable;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($scopable)) {
            $apiParams['scopable'] = $scopable;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($storefrontVisible)) {
            $apiParams['storefront_visible'] = $storefrontVisible;
        }
        $apiParams['type'] = $type;
        if (!is_null($usableInGrid)) {
            $apiParams['usable_in_grid'] = $usableInGrid;
        }
        if ($validation !== \Revenexx\Omitted::Value) {
            $apiParams['validation'] = $validation;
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
     * Every attribute of one entity type, with only what a storefront needs to
     * render technical data: code, labels per language, type, unit, group, the
     * storefront flags of the attribute and of its group, position, whether it
     * filters, and the option labels. One answer instead of paging `attributes`,
     * `attribute_groups` and `attribute_options` with the list ceiling of 200
     * rows, each row the whole record. Ordered by position, then code, and free
     * of timestamps, so the same data always gives the same answer and the same
     * `etag`. Send the tag back in `If-None-Match` and an unchanged dictionary
     * answers 304 with no body. The tag is also in the body, for a client whose
     * transport drops the header. Writes nothing.
     *
     * @param ?string $entityType
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributesDictionary(?string $entityType = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/attributes/dictionary'
        );

        $apiQuery = [];
        if (!is_null($entityType)) {
            Client::appendQuery($apiQuery, 'entity_type', $entityType, 'form', true, false);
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
     * Deletes one attribute by id. It is a hard delete — the row is gone, and
     * the answer is a confirmation rather than a result to branch on.
     *
     * It takes what hangs off it: attribute options (`attribute_id`), family
     * attributes (`attribute_id`) are deleted with it.
     *
     * An id no attribute of this tenant carries answers 404; there is no 409,
     * because every foreign key pointing at this entity resolves itself on delete
     * rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/attributes/{id}'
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
     * Reads one attribute by its id — the whole row, every column, as it is
     * stored.
     *
     * An attribute is one property a record can carry, and in an attribute-driven
     * PIM it is a ROW rather than a column: giving the catalog a "net weight" is
     * a create here, not a migration. Its own flags decide everything downstream
     * — `localizable` and `scopable` pick which of the four `attribute_values`
     * buckets its values are written to, `type` picks the editor that renders it,
     * `usable_in_grid` and `is_filterable` are what the product grid reads.
     * `entity_type`/`entity_ref` say which kind of record carries it: a product,
     * one reference entity's records, one asset family, or a category.
     *
     * An id no attribute of this tenant carries answers 404, and so does one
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
    public function productsAttributesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/attributes/{id}'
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
     * Updates one attribute by id. A partial patch: the body names only the
     * columns to change and every column it leaves out keeps its current value,
     * so there is no read-modify-write and no way to blank a field by forgetting
     * it.
     *
     * An attribute is one property a record can carry, and in an attribute-driven
     * PIM it is a ROW rather than a column: giving the catalog a "net weight" is
     * a create here, not a migration. Its own flags decide everything downstream
     * — `localizable` and `scopable` pick which of the four `attribute_values`
     * buckets its values are written to, `type` picks the editor that renders it,
     * `usable_in_grid` and `is_filterable` are what the product grid reads.
     * `entity_type`/`entity_ref` say which kind of record carries it: a product,
     * one reference entity's records, one asset family, or a category.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `entity_type`, `entity_ref`, `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?mixed $config
     * @param string|\Revenexx\Omitted|null $entityRef
     * @param ?string $entityType
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $groupId
     * @param ?bool $isFilterable
     * @param ?bool $isRequired
     * @param ?bool $isUnique
     * @param ?mixed $labels
     * @param ?bool $localizable
     * @param ?mixed $metadata
     * @param ?int $position
     * @param ?bool $scopable
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?bool $storefrontVisible
     * @param ?string $type
     * @param ?bool $usableInGrid
     * @param ?mixed $validation
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsAttributesUpdate(string $id, ?bool $active = null, ?string $code = null, mixed $config = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $entityRef = \Revenexx\Omitted::Value, ?string $entityType = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $groupId = \Revenexx\Omitted::Value, ?bool $isFilterable = null, ?bool $isRequired = null, ?bool $isUnique = null, mixed $labels = \Revenexx\Omitted::Value, ?bool $localizable = null, mixed $metadata = \Revenexx\Omitted::Value, ?int $position = null, ?bool $scopable = null, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?bool $storefrontVisible = null, ?string $type = null, ?bool $usableInGrid = null, mixed $validation = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/attributes/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($config !== \Revenexx\Omitted::Value) {
            $apiParams['config'] = $config;
        }
        if ($entityRef !== \Revenexx\Omitted::Value) {
            $apiParams['entity_ref'] = $entityRef;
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
        if ($groupId !== \Revenexx\Omitted::Value) {
            $apiParams['group_id'] = $groupId;
        }
        if (!is_null($isFilterable)) {
            $apiParams['is_filterable'] = $isFilterable;
        }
        if (!is_null($isRequired)) {
            $apiParams['is_required'] = $isRequired;
        }
        if (!is_null($isUnique)) {
            $apiParams['is_unique'] = $isUnique;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($localizable)) {
            $apiParams['localizable'] = $localizable;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($scopable)) {
            $apiParams['scopable'] = $scopable;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($storefrontVisible)) {
            $apiParams['storefront_visible'] = $storefrontVisible;
        }
        if (!is_null($type)) {
            $apiParams['type'] = $type;
        }
        if (!is_null($usableInGrid)) {
            $apiParams['usable_in_grid'] = $usableInGrid;
        }
        if ($validation !== \Revenexx\Omitted::Value) {
            $apiParams['validation'] = $validation;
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
     * A catalogue rule: a product without a family that is given this class gets
     * this family (decision E3 — class and family are separate, and a family
     * MAY follow from a class). It applies on every door a class comes in by: a
     * product classification written, which is also what an import writes, and
     * the class change of the editor and the bulk action. A product that has a
     * family keeps it; without a rule nothing happens. While the source system
     * leads the identity, a person's class change leaves the family to the
     * import.
     *
     * Every column of `class_family_rules` is an exact-match query parameter,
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
     * @param ?string $system
     * @param ?string $classCode
     * @param ?string $classLabel
     * @param ?string $familyId
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsClassFamilyRulesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $system = null, ?string $classCode = null, ?string $classLabel = null, ?string $familyId = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/class_family_rules'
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
        if (!is_null($system)) {
            Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);
        }
        if (!is_null($classCode)) {
            Client::appendQuery($apiQuery, 'class_code', $classCode, 'form', true, false);
        }
        if (!is_null($classLabel)) {
            Client::appendQuery($apiQuery, 'class_label', $classLabel, 'form', true, false);
        }
        if (!is_null($familyId)) {
            Client::appendQuery($apiQuery, 'family_id', $familyId, 'form', true, false);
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
     * Creates one class family rule and answers 201 with the stored row,
     * including the id and the timestamps the database filled in — a client
     * never sends an id, it reads one back and uses it in the path of every later
     * call.
     *
     * A catalogue rule: a product without a family that is given this class gets
     * this family (decision E3 — class and family are separate, and a family
     * MAY follow from a class). It applies on every door a class comes in by: a
     * product classification written, which is also what an import writes, and
     * the class change of the editor and the bulk action. A product that has a
     * family keeps it; without a rule nothing happens. While the source system
     * leads the identity, a person's class change leaves the family to the
     * import.
     *
     * `system`, `class_code`, `family_id` are the only columns the database
     * refuses the row without; everything else has a default or is nullable. A
     * second row with the same `system` and `class_code` answers 409.
     *
     * @param string $classCode
     * @param string $familyId
     * @param string $system
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsClassFamilyRulesCreate(string $classCode, string $familyId, string $system, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/class_family_rules'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['class_code'] = $classCode;
        $apiParams['family_id'] = $familyId;
        $apiParams['system'] = $system;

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
     * Deletes one class family rule by id. It is a hard delete — the row is
     * gone, and the answer is a confirmation rather than a result to branch on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no class family rule of this tenant carries answers 404; there is no
     * 409, because every foreign key pointing at this entity resolves itself on
     * delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsClassFamilyRulesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/class_family_rules/{id}'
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
     * Reads one class family rule by its id — the whole row, every column, as
     * it is stored.
     *
     * A catalogue rule: a product without a family that is given this class gets
     * this family (decision E3 — class and family are separate, and a family
     * MAY follow from a class). It applies on every door a class comes in by: a
     * product classification written, which is also what an import writes, and
     * the class change of the editor and the bulk action. A product that has a
     * family keeps it; without a rule nothing happens. While the source system
     * leads the identity, a person's class change leaves the family to the
     * import.
     *
     * An id no class family rule of this tenant carries answers 404, and so does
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
    public function productsClassFamilyRulesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/class_family_rules/{id}'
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
     * Updates one class family rule by id. A partial patch: the body names only
     * the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * A catalogue rule: a product without a family that is given this class gets
     * this family (decision E3 — class and family are separate, and a family
     * MAY follow from a class). It applies on every door a class comes in by: a
     * product classification written, which is also what an import writes, and
     * the class change of the editor and the bulk action. A product that has a
     * family keeps it; without a rule nothing happens. While the source system
     * leads the identity, a person's class change leaves the family to the
     * import.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `system` and `class_code` answers 409.
     *
     * @param string $id
     * @param ?string $classCode
     * @param ?string $familyId
     * @param ?string $system
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsClassFamilyRulesUpdate(string $id, ?string $classCode = null, ?string $familyId = null, ?string $system = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/class_family_rules/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($classCode)) {
            $apiParams['class_code'] = $classCode;
        }
        if (!is_null($familyId)) {
            $apiParams['family_id'] = $familyId;
        }
        if (!is_null($system)) {
            $apiParams['system'] = $system;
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
     * Creates the smallest catalog model a tenant can work with, for a tenant
     * that has none: the product attributes `name` (text, localizable),
     * `description` (textarea, localizable) and `images` (asset_collection), and
     * the family `standard` („Standard“) carrying the three, with `name` as
     * its label attribute and required, and `images` as its image attribute. It
     * writes only into a tenant without any attribute or family — the rows an
     * earlier run of this call wrote excepted, so a run that stopped half-way is
     * finished by the next. A tenant with one attribute or family of its own is
     * answered `seeded: false` with `reason: not_empty` and nothing is written.
     * Idempotent: a second run writes nothing. The model is founded without a
     * market. The install announcement runs the same seeding, but it is not
     * reliably delivered, so support can call this for an existing empty tenant.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsDefaultsRun(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/defaults'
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
     * A family decides WHICH attributes a product has — the set is
     * `family_attributes`, and every family-driven surface follows from it. It
     * also names which attribute carries the display name (`label_attribute`) and
     * which carries the main image. A product with no family has no required
     * attributes at all, so its completeness cannot be measured and its name
     * never resolves past the SKU; `POST /products/{id}/family` is the call that
     * ends that state.
     *
     * Every column of `families` is an exact-match query parameter, `order` sorts
     * by one column, and `limit`/`offset` page through `page.total`. A query key
     * that is NOT a column is dropped rather than refused, and the `filter`
     * object echoes the ones that were understood — that echo is the only way
     * to tell an unfiltered answer from an empty one. It reads rows exactly as
     * they are stored: no join is resolved, no jsonb value is unpacked.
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
     * @param ?string $labelAttribute
     * @param ?string $imageAttribute
     * @param ?string $labels
     * @param ?string $highlightAttributes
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
    public function productsFamiliesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $labelAttribute = null, ?string $imageAttribute = null, ?string $labels = null, ?string $highlightAttributes = null, ?bool $active = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $metadata = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/families'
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
        if (!is_null($labelAttribute)) {
            Client::appendQuery($apiQuery, 'label_attribute', $labelAttribute, 'form', true, false);
        }
        if (!is_null($imageAttribute)) {
            Client::appendQuery($apiQuery, 'image_attribute', $imageAttribute, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($highlightAttributes)) {
            Client::appendQuery($apiQuery, 'highlight_attributes', $highlightAttributes, 'form', true, false);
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
     * Creates one family and answers 201 with the stored row, including the id
     * and the timestamps the database filled in — a client never sends an id,
     * it reads one back and uses it in the path of every later call.
     *
     * A family decides WHICH attributes a product has — the set is
     * `family_attributes`, and every family-driven surface follows from it. It
     * also names which attribute carries the display name (`label_attribute`) and
     * which carries the main image. A product with no family has no required
     * attributes at all, so its completeness cannot be measured and its name
     * never resolves past the SKU; `POST /products/{id}/family` is the call that
     * ends that state.
     *
     * `code` is the only column the database refuses the row without; everything
     * else has a default or is nullable. A second row with the same `code`
     * answers 409.
     *
     * @param string $code
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?mixed $highlightAttributes
     * @param string|\Revenexx\Omitted|null $imageAttribute
     * @param string|\Revenexx\Omitted|null $labelAttribute
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamiliesCreate(string $code, ?bool $active = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $highlightAttributes = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $imageAttribute = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $labelAttribute = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/families'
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
        if ($highlightAttributes !== \Revenexx\Omitted::Value) {
            $apiParams['highlight_attributes'] = $highlightAttributes;
        }
        if ($imageAttribute !== \Revenexx\Omitted::Value) {
            $apiParams['image_attribute'] = $imageAttribute;
        }
        if ($labelAttribute !== \Revenexx\Omitted::Value) {
            $apiParams['label_attribute'] = $labelAttribute;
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
     * Deletes one family by id. It is a hard delete — the row is gone, and the
     * answer is a confirmation rather than a result to branch on.
     *
     * It takes what hangs off it: family attributes (`family_id`), family
     * variants (`family_id`), class family rules (`family_id`) are deleted with
     * it. `products.family_id` is set to null instead, so the rows that pointed
     * at it survive the delete rather than going with it.
     *
     * An id no family of this tenant carries answers 404; there is no 409,
     * because every foreign key pointing at this entity resolves itself on delete
     * rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamiliesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/families/{id}'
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
     * Reads one family by its id — the whole row, every column, as it is
     * stored.
     *
     * A family decides WHICH attributes a product has — the set is
     * `family_attributes`, and every family-driven surface follows from it. It
     * also names which attribute carries the display name (`label_attribute`) and
     * which carries the main image. A product with no family has no required
     * attributes at all, so its completeness cannot be measured and its name
     * never resolves past the SKU; `POST /products/{id}/family` is the call that
     * ends that state.
     *
     * An id no family of this tenant carries answers 404, and so does one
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
    public function productsFamiliesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/families/{id}'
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
     * Updates one family by id. A partial patch: the body names only the columns
     * to change and every column it leaves out keeps its current value, so there
     * is no read-modify-write and no way to blank a field by forgetting it.
     *
     * A family decides WHICH attributes a product has — the set is
     * `family_attributes`, and every family-driven surface follows from it. It
     * also names which attribute carries the display name (`label_attribute`) and
     * which carries the main image. A product with no family has no required
     * attributes at all, so its completeness cannot be measured and its name
     * never resolves past the SKU; `POST /products/{id}/family` is the call that
     * ends that state.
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
     * @param ?mixed $highlightAttributes
     * @param string|\Revenexx\Omitted|null $imageAttribute
     * @param string|\Revenexx\Omitted|null $labelAttribute
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamiliesUpdate(string $id, ?bool $active = null, ?string $code = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $highlightAttributes = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $imageAttribute = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $labelAttribute = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/families/{id}'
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
        if ($highlightAttributes !== \Revenexx\Omitted::Value) {
            $apiParams['highlight_attributes'] = $highlightAttributes;
        }
        if ($imageAttribute !== \Revenexx\Omitted::Value) {
            $apiParams['image_attribute'] = $imageAttribute;
        }
        if ($labelAttribute !== \Revenexx\Omitted::Value) {
            $apiParams['label_attribute'] = $labelAttribute;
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
     * Measures again every product of this family whose stored completeness was
     * taken against requirements other than the family's current ones (RAD-375).
     * A change to a family's required attributes measures what fits its own call
     * and leaves the rest to this route and to the nightly `measure-completeness`
     * schedule. Only a measurement that changed is written, and
     * `product.completeness_changed` is published only for a score that moved.
     *
     * A large family does NOT finish in one call: the run stops when its
     * wall-clock budget is spent and answers `done: false` with the `cursor` to
     * send back, so drive it in a loop until `done` is true.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamiliesCompleteness(string $id, string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/families/{id}/completeness'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($cursor !== \Revenexx\Omitted::Value) {
            $apiParams['cursor'] = $cursor;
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
     * For every classification feature the family lists without a group of its
     * own, the display group it most likely belongs in — by its unit (V, A, W:
     * „Elektrische Daten“; mm, kg: „Abmessungen“; lm, lx:
     * „Lichttechnik“; °C: „Umgebungsbedingungen“; N, Nm, bar:
     * „Mechanische Daten“), else by a word of its name. Each suggestion says
     * why in its label. A yes/no feature is suggested only by a word of its name.
     * The table is the app's data, read top to bottom: the first group listing
     * the unit wins. A group is the tenant's when it has one with that code or
     * label; a retired one is not suggested, and neither is the group the feature
     * already shows in. Writes nothing: `POST
     * /products/families/{id}/group-suggestions/apply` files what the merchant
     * accepts.
     *
     * @param string $id
     * @param ?string $locale
     * @throws RevenexxException
     * @return array
     */
    public function productsFamiliesGroupSuggestions(string $id, ?string $locale = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/families/{id}/group-suggestions'
        );

        $apiQuery = [];
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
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
     * Files the suggestions the merchant accepted: each named family attribute
     * that is still suggested gets the suggested group as its family group. A
     * group the tenant does not have is created first, once, after its last
     * group, with the table's code and German and English labels. A family
     * attribute no longer suggested (filed meanwhile) is answered in
     * `not_suggested` and left alone. Both writes are the record writes, so a
     * data model the source leads refuses a person with 403.
     *
     * @param string $id
     * @param ?array $familyAttributes
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamiliesGroupSuggestionsApply(string $id, ?array $familyAttributes = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/families/{id}/group-suggestions/apply'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($familyAttributes)) {
            $apiParams['family_attributes'] = $familyAttributes;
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
     * The classification features the family lists, in the family's order, then
     * what its stored highlight list names besides — the picker of a family's
     * highlights. Writes nothing; the list itself is `highlight_attributes` on
     * the family.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsFamiliesHighlightOptions(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/families/{id}/highlight-options'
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
     * One link between a family and an attribute — the row that puts an
     * attribute INTO a family's form. It carries the family's own ordering of
     * that attribute, which overrides the attribute's default position, and
     * `is_required`, which is the flag `POST /products/{id}/completeness`
     * measures and nothing else reads. `required_channels` narrows "required" to
     * named channels; null or empty means required EVERYWHERE, not nowhere.
     *
     * Every column of `family_attributes` is an exact-match query parameter,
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
     * @param ?string $familyId
     * @param ?string $attributeId
     * @param ?int $position
     * @param ?bool $isRequired
     * @param ?string $requiredChannels
     * @param ?string $groupId
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsFamilyAttributesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $familyId = null, ?string $attributeId = null, ?int $position = null, ?bool $isRequired = null, ?string $requiredChannels = null, ?string $groupId = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/family_attributes'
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
        if (!is_null($familyId)) {
            Client::appendQuery($apiQuery, 'family_id', $familyId, 'form', true, false);
        }
        if (!is_null($attributeId)) {
            Client::appendQuery($apiQuery, 'attribute_id', $attributeId, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($isRequired)) {
            Client::appendQuery($apiQuery, 'is_required', $isRequired, 'form', true, false);
        }
        if (!is_null($requiredChannels)) {
            Client::appendQuery($apiQuery, 'required_channels', $requiredChannels, 'form', true, false);
        }
        if (!is_null($groupId)) {
            Client::appendQuery($apiQuery, 'group_id', $groupId, 'form', true, false);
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
     * Creates one family attribute and answers 201 with the stored row, including
     * the id and the timestamps the database filled in — a client never sends
     * an id, it reads one back and uses it in the path of every later call.
     *
     * One link between a family and an attribute — the row that puts an
     * attribute INTO a family's form. It carries the family's own ordering of
     * that attribute, which overrides the attribute's default position, and
     * `is_required`, which is the flag `POST /products/{id}/completeness`
     * measures and nothing else reads. `required_channels` narrows "required" to
     * named channels; null or empty means required EVERYWHERE, not nowhere.
     *
     * `family_id` and `attribute_id` are the only columns the database refuses
     * the row without; everything else has a default or is nullable. A second row
     * with the same `family_id` and `attribute_id` answers 409.
     *
     * @param string $attributeId
     * @param string $familyId
     * @param string|\Revenexx\Omitted|null $groupId
     * @param ?bool $isRequired
     * @param ?int $position
     * @param ?mixed $requiredChannels
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamilyAttributesCreate(string $attributeId, string $familyId, string|\Revenexx\Omitted|null $groupId = \Revenexx\Omitted::Value, ?bool $isRequired = null, ?int $position = null, mixed $requiredChannels = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/family_attributes'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['attribute_id'] = $attributeId;
        $apiParams['family_id'] = $familyId;
        if ($groupId !== \Revenexx\Omitted::Value) {
            $apiParams['group_id'] = $groupId;
        }
        if (!is_null($isRequired)) {
            $apiParams['is_required'] = $isRequired;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($requiredChannels !== \Revenexx\Omitted::Value) {
            $apiParams['required_channels'] = $requiredChannels;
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
     * Deletes one family attribute by id. It is a hard delete — the row is
     * gone, and the answer is a confirmation rather than a result to branch on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no family attribute of this tenant carries answers 404; there is no
     * 409, because every foreign key pointing at this entity resolves itself on
     * delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamilyAttributesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/family_attributes/{id}'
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
     * Reads one family attribute by its id — the whole row, every column, as it
     * is stored.
     *
     * One link between a family and an attribute — the row that puts an
     * attribute INTO a family's form. It carries the family's own ordering of
     * that attribute, which overrides the attribute's default position, and
     * `is_required`, which is the flag `POST /products/{id}/completeness`
     * measures and nothing else reads. `required_channels` narrows "required" to
     * named channels; null or empty means required EVERYWHERE, not nowhere.
     *
     * An id no family attribute of this tenant carries answers 404, and so does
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
    public function productsFamilyAttributesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/family_attributes/{id}'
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
     * Updates one family attribute by id. A partial patch: the body names only
     * the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * One link between a family and an attribute — the row that puts an
     * attribute INTO a family's form. It carries the family's own ordering of
     * that attribute, which overrides the attribute's default position, and
     * `is_required`, which is the flag `POST /products/{id}/completeness`
     * measures and nothing else reads. `required_channels` narrows "required" to
     * named channels; null or empty means required EVERYWHERE, not nowhere.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `family_id` and `attribute_id` answers 409.
     *
     * @param string $id
     * @param ?string $attributeId
     * @param ?string $familyId
     * @param string|\Revenexx\Omitted|null $groupId
     * @param ?bool $isRequired
     * @param ?int $position
     * @param ?mixed $requiredChannels
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamilyAttributesUpdate(string $id, ?string $attributeId = null, ?string $familyId = null, string|\Revenexx\Omitted|null $groupId = \Revenexx\Omitted::Value, ?bool $isRequired = null, ?int $position = null, mixed $requiredChannels = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/family_attributes/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($attributeId)) {
            $apiParams['attribute_id'] = $attributeId;
        }
        if (!is_null($familyId)) {
            $apiParams['family_id'] = $familyId;
        }
        if ($groupId !== \Revenexx\Omitted::Value) {
            $apiParams['group_id'] = $groupId;
        }
        if (!is_null($isRequired)) {
            $apiParams['is_required'] = $isRequired;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($requiredChannels !== \Revenexx\Omitted::Value) {
            $apiParams['required_channels'] = $requiredChannels;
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
     * A variant structure of a family: the attribute axes a product model splits
     * its variants on — colour, then size. A product follows one through
     * `family_variant_id`, and an attribute named as an axis becomes read-only on
     * the model and is set on each variant instead, which is what `GET
     * /products/attribute-schema` reports as `readonly_reason`. Two axis shapes
     * are in the wild and both are read: a bare list of codes, or one entry per
     * level.
     *
     * Every column of `family_variants` is an exact-match query parameter,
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
     * @param ?string $familyId
     * @param ?string $code
     * @param ?string $labels
     * @param ?string $axes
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
    public function productsFamilyVariantsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $familyId = null, ?string $code = null, ?string $labels = null, ?string $axes = null, ?bool $active = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $metadata = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/family_variants'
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
        if (!is_null($familyId)) {
            Client::appendQuery($apiQuery, 'family_id', $familyId, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($axes)) {
            Client::appendQuery($apiQuery, 'axes', $axes, 'form', true, false);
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
     * Creates one family variant and answers 201 with the stored row, including
     * the id and the timestamps the database filled in — a client never sends
     * an id, it reads one back and uses it in the path of every later call.
     *
     * A variant structure of a family: the attribute axes a product model splits
     * its variants on — colour, then size. A product follows one through
     * `family_variant_id`, and an attribute named as an axis becomes read-only on
     * the model and is set on each variant instead, which is what `GET
     * /products/attribute-schema` reports as `readonly_reason`. Two axis shapes
     * are in the wild and both are read: a bare list of codes, or one entry per
     * level.
     *
     * `family_id` and `code` are the only columns the database refuses the row
     * without; everything else has a default or is nullable. A second row with
     * the same `code` answers 409.
     *
     * @param string $code
     * @param string $familyId
     * @param ?bool $active
     * @param ?mixed $axes
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamilyVariantsCreate(string $code, string $familyId, ?bool $active = null, mixed $axes = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/family_variants'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($axes !== \Revenexx\Omitted::Value) {
            $apiParams['axes'] = $axes;
        }
        $apiParams['code'] = $code;
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        $apiParams['family_id'] = $familyId;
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
     * Deletes one family variant by id. It is a hard delete — the row is gone,
     * and the answer is a confirmation rather than a result to branch on.
     *
     * `products.family_variant_id` is set to null instead, so the rows that
     * pointed at it survive the delete rather than going with it.
     *
     * An id no family variant of this tenant carries answers 404; there is no
     * 409, because every foreign key pointing at this entity resolves itself on
     * delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamilyVariantsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/family_variants/{id}'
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
     * Reads one family variant by its id — the whole row, every column, as it
     * is stored.
     *
     * A variant structure of a family: the attribute axes a product model splits
     * its variants on — colour, then size. A product follows one through
     * `family_variant_id`, and an attribute named as an axis becomes read-only on
     * the model and is set on each variant instead, which is what `GET
     * /products/attribute-schema` reports as `readonly_reason`. Two axis shapes
     * are in the wild and both are read: a bare list of codes, or one entry per
     * level.
     *
     * An id no family variant of this tenant carries answers 404, and so does one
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
    public function productsFamilyVariantsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/family_variants/{id}'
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
     * Updates one family variant by id. A partial patch: the body names only the
     * columns to change and every column it leaves out keeps its current value,
     * so there is no read-modify-write and no way to blank a field by forgetting
     * it.
     *
     * A variant structure of a family: the attribute axes a product model splits
     * its variants on — colour, then size. A product follows one through
     * `family_variant_id`, and an attribute named as an axis becomes read-only on
     * the model and is set on each variant instead, which is what `GET
     * /products/attribute-schema` reports as `readonly_reason`. Two axis shapes
     * are in the wild and both are read: a bare list of codes, or one entry per
     * level.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?mixed $axes
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param ?string $familyId
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsFamilyVariantsUpdate(string $id, ?bool $active = null, mixed $axes = \Revenexx\Omitted::Value, ?string $code = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, ?string $familyId = null, mixed $labels = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/family_variants/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($axes !== \Revenexx\Omitted::Value) {
            $apiParams['axes'] = $axes;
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
        if (!is_null($familyId)) {
            $apiParams['family_id'] = $familyId;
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
     * A family of units and the standard one they all convert to — weight in
     * kilograms, length in metres. A `measure` attribute names one and then
     * offers exactly that family's units, and each unit's `convert_factor` is
     * what makes two values recorded in different units comparable at all.
     *
     * Every column of `measurement_families` is an exact-match query parameter,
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
     * @param ?string $standardUnit
     * @param ?string $units
     * @param ?string $labels
     * @param ?bool $active
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function productsMeasurementFamiliesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $standardUnit = null, ?string $units = null, ?string $labels = null, ?bool $active = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/measurement_families'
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
        if (!is_null($standardUnit)) {
            Client::appendQuery($apiQuery, 'standard_unit', $standardUnit, 'form', true, false);
        }
        if (!is_null($units)) {
            Client::appendQuery($apiQuery, 'units', $units, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Creates one measurement family and answers 201 with the stored row,
     * including the id and the timestamps the database filled in — a client
     * never sends an id, it reads one back and uses it in the path of every later
     * call.
     *
     * A family of units and the standard one they all convert to — weight in
     * kilograms, length in metres. A `measure` attribute names one and then
     * offers exactly that family's units, and each unit's `convert_factor` is
     * what makes two values recorded in different units comparable at all.
     *
     * `code` and `standard_unit` are the only columns the database refuses the
     * row without; everything else has a default or is nullable. A second row
     * with the same `code` answers 409.
     *
     * @param string $code
     * @param string $standardUnit
     * @param ?bool $active
     * @param ?mixed $labels
     * @param ?mixed $units
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsMeasurementFamiliesCreate(string $code, string $standardUnit, ?bool $active = null, mixed $labels = \Revenexx\Omitted::Value, mixed $units = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/measurement_families'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        $apiParams['standard_unit'] = $standardUnit;
        if ($units !== \Revenexx\Omitted::Value) {
            $apiParams['units'] = $units;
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
     * Deletes one measurement family by id. It is a hard delete — the row is
     * gone, and the answer is a confirmation rather than a result to branch on.
     *
     * Nothing in this schema references it, so nothing else changes.
     *
     * An id no measurement family of this tenant carries answers 404; there is no
     * 409, because every foreign key pointing at this entity resolves itself on
     * delete rather than blocking one.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsMeasurementFamiliesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/measurement_families/{id}'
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
     * Reads one measurement family by its id — the whole row, every column, as
     * it is stored.
     *
     * A family of units and the standard one they all convert to — weight in
     * kilograms, length in metres. A `measure` attribute names one and then
     * offers exactly that family's units, and each unit's `convert_factor` is
     * what makes two values recorded in different units comparable at all.
     *
     * An id no measurement family of this tenant carries answers 404, and so does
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
    public function productsMeasurementFamiliesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/measurement_families/{id}'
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
     * Updates one measurement family by id. A partial patch: the body names only
     * the columns to change and every column it leaves out keeps its current
     * value, so there is no read-modify-write and no way to blank a field by
     * forgetting it.
     *
     * A family of units and the standard one they all convert to — weight in
     * kilograms, length in metres. A `measure` attribute names one and then
     * offers exactly that family's units, and each unit's `convert_factor` is
     * what makes two values recorded in different units comparable at all.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?mixed $labels
     * @param ?string $standardUnit
     * @param ?mixed $units
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsMeasurementFamiliesUpdate(string $id, ?bool $active = null, ?string $code = null, mixed $labels = \Revenexx\Omitted::Value, ?string $standardUnit = null, mixed $units = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/measurement_families/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($standardUnit)) {
            $apiParams['standard_unit'] = $standardUnit;
        }
        if ($units !== \Revenexx\Omitted::Value) {
            $apiParams['units'] = $units;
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
