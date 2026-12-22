<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class ClassificationsCustomClasses extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The classes the tenant added inside the standards. Filter by any column
     * exactly; page with limit and offset.
     *
     * @param ?string $id
     * @param ?string $system
     * @param ?string $code
     * @param ?string $parentCode
     * @param ?string $kind
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomClassesList(?string $id = null, ?string $system = null, ?string $code = null, ?string $parentCode = null, ?string $kind = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/custom-classes'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($system)) {
            Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($parentCode)) {
            Client::appendQuery($apiQuery, 'parent_code', $parentCode, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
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
     * A class of the tenant's own inside a standard, under one of its groups or
     * classes or under another own class. The classification service is asked
     * first: the code must be one the standard does not use, and the parent must
     * exist. While the service cannot be reached this is refused with 503 rather
     * than written unchecked.
     *
     * @param string $code
     * @param array $labels
     * @param string $parentCode
     * @param string $system
     * @param array|\Revenexx\Omitted|null $definitions
     * @param string|\Revenexx\Omitted|null $kind
     * @param array|\Revenexx\Omitted|null $synonyms
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomClassesCreate(string $code, array $labels, string $parentCode, string $system, array|\Revenexx\Omitted|null $definitions = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $kind = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $synonyms = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/custom-classes'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if ($definitions !== \Revenexx\Omitted::Value) {
            $apiParams['definitions'] = $definitions;
        }
        if ($kind !== \Revenexx\Omitted::Value) {
            $apiParams['kind'] = $kind;
        }
        $apiParams['labels'] = $labels;
        $apiParams['parent_code'] = $parentCode;
        if ($synonyms !== \Revenexx\Omitted::Value) {
            $apiParams['synonyms'] = $synonyms;
        }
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
     * Remove an own class. Refused while own features or own classes hang off it.
     * Its lookup table row stays, no longer counted as valid.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomClassesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/custom-classes/{id}'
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
     * One row of the own classes.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomClassesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/custom-classes/{id}'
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
     * Change labels, definitions, synonyms, kind, or move it under another parent
     * (checked like a create). System and code are fixed.
     *
     * @param string $id
     * @param array|\Revenexx\Omitted|null $definitions
     * @param ?string $kind
     * @param ?array $labels
     * @param ?string $parentCode
     * @param array|\Revenexx\Omitted|null $synonyms
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomClassesUpdate(string $id, array|\Revenexx\Omitted|null $definitions = \Revenexx\Omitted::Value, ?string $kind = null, ?array $labels = null, ?string $parentCode = null, array|\Revenexx\Omitted|null $synonyms = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/custom-classes/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($definitions !== \Revenexx\Omitted::Value) {
            $apiParams['definitions'] = $definitions;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($parentCode)) {
            $apiParams['parent_code'] = $parentCode;
        }
        if ($synonyms !== \Revenexx\Omitted::Value) {
            $apiParams['synonyms'] = $synonyms;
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
