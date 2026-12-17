<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ClassificationsSystemsOptionsKind;
use Revenexx\Enums\ClassificationsUsedValuesListOrigin;

class ClassificationsUsedValues extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The lookup table — the read a search index builds from. Filter by system,
     * kind, code, verified, missing or origin exactly; page with limit and
     * offset; `order=updated_at.asc` with the last `updated_at` seen reads only
     * what changed.
     *
     * @param ?string $id
     * @param ?string $system
     * @param ?ClassificationsSystemsOptionsKind $kind
     * @param ?string $code
     * @param ?ClassificationsUsedValuesListOrigin $origin
     * @param ?string $dataType
     * @param ?string $symbol
     * @param ?string $release
     * @param ?bool $verified
     * @param ?bool $missing
     * @param ?string $checkedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function classificationsUsedValuesList(?string $id = null, ?string $system = null, ?ClassificationsSystemsOptionsKind $kind = null, ?string $code = null, ?ClassificationsUsedValuesListOrigin $origin = null, ?string $dataType = null, ?string $symbol = null, ?string $release = null, ?bool $verified = null, ?bool $missing = null, ?string $checkedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/used-values'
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
        if (!is_null($origin)) {
            Client::appendQuery($apiQuery, 'origin', $origin, 'form', true, false);
        }
        if (!is_null($dataType)) {
            Client::appendQuery($apiQuery, 'data_type', $dataType, 'form', true, false);
        }
        if (!is_null($symbol)) {
            Client::appendQuery($apiQuery, 'symbol', $symbol, 'form', true, false);
        }
        if (!is_null($release)) {
            Client::appendQuery($apiQuery, 'release', $release, 'form', true, false);
        }
        if (!is_null($verified)) {
            Client::appendQuery($apiQuery, 'verified', $verified, 'form', true, false);
        }
        if (!is_null($missing)) {
            Client::appendQuery($apiQuery, 'missing', $missing, 'form', true, false);
        }
        if (!is_null($checkedAt)) {
            Client::appendQuery($apiQuery, 'checked_at', $checkedAt, 'form', true, false);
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
     * Ask the classification service again about the codes the lookup table holds
     * as not verified, oldest first: a code the release holds gets its labels and
     * `verified: true`, one it does not gets `missing: true`. A standard the
     * service refuses for (a lapsed licence, a standard no longer offered) is
     * skipped and reported. The same work runs every night. Own entries never
     * wait for the service and are not part of it.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsUsedValuesVerify(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/used-values/verify'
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
     * For an administrator, after the Cockpit's confirmation. What can be checked
     * is checked first, through the products app as the caller: a class no
     * product classification may carry, a feature no attribute of type
     * `classification` may stand for; a row still in use is refused with 409
     * `in_use` and the count. A value or a unit cannot be looked up in the
     * products' values, so the confirmation is the check; a code still in use is
     * recorded again the next time a resolve meets it. When the products app
     * cannot answer, nothing is removed (503). Answers what was removed and
     * whether it was checked.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsUsedValuesRemove(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/used-values/{id}'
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
     * One row of the lookup table.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function classificationsUsedValuesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/used-values/{id}'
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
