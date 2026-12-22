<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ClassificationsHiddenListKind;
use Revenexx\Enums\ClassificationsHiddenCreateKind;

class ClassificationsHidden extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The classes, features and values the tenant hid. Filter by any column
     * exactly; page with limit and offset.
     *
     * @param ?string $id
     * @param ?string $system
     * @param ?ClassificationsHiddenListKind $kind
     * @param ?string $code
     * @param ?string $classCode
     * @param ?string $featureCode
     * @param ?string $note
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function classificationsHiddenList(?string $id = null, ?string $system = null, ?ClassificationsHiddenListKind $kind = null, ?string $code = null, ?string $classCode = null, ?string $featureCode = null, ?string $note = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/hidden'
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
        if (!is_null($classCode)) {
            Client::appendQuery($apiQuery, 'class_code', $classCode, 'form', true, false);
        }
        if (!is_null($featureCode)) {
            Client::appendQuery($apiQuery, 'feature_code', $featureCode, 'form', true, false);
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
     * Stop offering a class (everywhere), a feature (everywhere or in one class)
     * or a value (everywhere, in one class, or under one feature of one class).
     * Lists and class forms leave it out; a direct read of a hidden class still
     * answers it, marked. Not checked against the standard.
     *
     * @param string $code
     * @param ClassificationsHiddenCreateKind $kind
     * @param string $system
     * @param string|\Revenexx\Omitted|null $classCode
     * @param string|\Revenexx\Omitted|null $featureCode
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsHiddenCreate(string $code, ClassificationsHiddenCreateKind $kind, string $system, string|\Revenexx\Omitted|null $classCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $featureCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/hidden'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($classCode !== \Revenexx\Omitted::Value) {
            $apiParams['class_code'] = $classCode;
        }
        $apiParams['code'] = $code;
        if ($featureCode !== \Revenexx\Omitted::Value) {
            $apiParams['feature_code'] = $featureCode;
        }
        $apiParams['kind'] = $kind;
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
     * Offer the entry again.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsHiddenDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/hidden/{id}'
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
     * One row of the hidden entries.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function classificationsHiddenGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/hidden/{id}'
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
