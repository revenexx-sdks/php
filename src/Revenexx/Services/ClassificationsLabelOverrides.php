<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ClassificationsLabelOverridesListKind;
use Revenexx\Enums\ClassificationsLabelOverridesCreateKind;

class ClassificationsLabelOverrides extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The tenant's own labels for classes, features and values of the standards.
     * Filter by any column exactly; page with limit and offset.
     *
     * @param ?string $id
     * @param ?string $system
     * @param ?ClassificationsLabelOverridesListKind $kind
     * @param ?string $code
     * @param ?string $note
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function classificationsLabelOverridesList(?string $id = null, ?string $system = null, ?ClassificationsLabelOverridesListKind $kind = null, ?string $code = null, ?string $note = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/label-overrides'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($system)) {
            Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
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
     * An own label per language for one class, feature or value. It wins in its
     * languages over the standard's label in every adapted read, and the lookup
     * table row of the code takes it at once. It is not checked against the
     * standard: a label for a code the release does not hold changes no answer.
     *
     * @param string $code
     * @param ClassificationsLabelOverridesCreateKind $kind
     * @param array $labels
     * @param string $system
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsLabelOverridesCreate(string $code, ClassificationsLabelOverridesCreateKind $kind, array $labels, string $system, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/label-overrides'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        $apiParams['kind'] = $kind;
        $apiParams['labels'] = $labels;
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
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
     * Remove the own label: the standard's label answers again, and the lookup
     * table row of the code says so at once.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsLabelOverridesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/label-overrides/{id}'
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
     * One row of the own labels.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function classificationsLabelOverridesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/label-overrides/{id}'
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
     * Change the labels or the note. The system, kind and code are fixed: a label
     * for another code is another row.
     *
     * @param string $id
     * @param ?array $labels
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsLabelOverridesUpdate(string $id, ?array $labels = null, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/label-overrides/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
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
