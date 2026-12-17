<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ClassificationsHiddenListKind;
use Revenexx\Enums\Relation;

class ClassificationsMappings extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The tenant's own mappings between systems. Filter by any column exactly;
     * page with limit and offset.
     *
     * @param ?string $id
     * @param ?ClassificationsHiddenListKind $kind
     * @param ?string $fromSystem
     * @param ?string $fromCode
     * @param ?string $toSystem
     * @param ?string $toCode
     * @param ?Relation $relation
     * @param ?string $note
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function classificationsMappingsList(?string $id = null, ?ClassificationsHiddenListKind $kind = null, ?string $fromSystem = null, ?string $fromCode = null, ?string $toSystem = null, ?string $toCode = null, ?Relation $relation = null, ?string $note = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/mappings'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($fromSystem)) {
            Client::appendQuery($apiQuery, 'from_system', $fromSystem, 'form', true, false);
        }
        if (!is_null($fromCode)) {
            Client::appendQuery($apiQuery, 'from_code', $fromCode, 'form', true, false);
        }
        if (!is_null($toSystem)) {
            Client::appendQuery($apiQuery, 'to_system', $toSystem, 'form', true, false);
        }
        if (!is_null($toCode)) {
            Client::appendQuery($apiQuery, 'to_code', $toCode, 'form', true, false);
        }
        if (!is_null($relation)) {
            Client::appendQuery($apiQuery, 'relation', $relation, 'form', true, false);
        }
        if (!is_null($note)) {
            Client::appendQuery($apiQuery, 'note', $note, 'form', true, false);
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
     * An own mapping from a code in one system to a code in another (or another
     * release), with how they relate. Not checked against the standards: either
     * side may be a system this tenant does not read.
     *
     * @param string $fromCode
     * @param string $fromSystem
     * @param string $toCode
     * @param string $toSystem
     * @param ?ClassificationsHiddenListKind $kind
     * @param ?string $note
     * @param ?Relation $relation
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsMappingsCreate(string $fromCode, string $fromSystem, string $toCode, string $toSystem, ?ClassificationsHiddenListKind $kind = null, ?string $note = null, ?Relation $relation = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/mappings'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['from_code'] = $fromCode;
        $apiParams['from_system'] = $fromSystem;

        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        $apiParams['note'] = $note;

        if (!is_null($relation)) {
            $apiParams['relation'] = $relation;
        }
        $apiParams['to_code'] = $toCode;
        $apiParams['to_system'] = $toSystem;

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
     * Remove the row. The standard answers as it would without it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsMappingsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/mappings/{id}'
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
     * One row of the own mappings.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function classificationsMappingsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/mappings/{id}'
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
     * Change the relation or the note. Both ends are fixed.
     *
     * @param string $id
     * @param ?string $note
     * @param ?Relation $relation
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsMappingsUpdate(string $id, ?string $note = null, ?Relation $relation = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/mappings/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['note'] = $note;

        if (!is_null($relation)) {
            $apiParams['relation'] = $relation;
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
