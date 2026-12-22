<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ClassificationsCustomFeaturesListDataType;
use Revenexx\Enums\ClassificationsCustomFeaturesListOrigin;
use Revenexx\Enums\ClassificationsCustomFeaturesCreateDataType;
use Revenexx\Enums\ClassificationsCustomFeaturesUpdateDataType;

class ClassificationsCustomFeatures extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The features the tenant added to classes. Filter by any column exactly;
     * page with limit and offset.
     *
     * @param ?string $id
     * @param ?string $system
     * @param ?string $classCode
     * @param ?string $code
     * @param ?ClassificationsCustomFeaturesListDataType $dataType
     * @param ?string $unit
     * @param ?string $unitSymbol
     * @param ?ClassificationsCustomFeaturesListOrigin $origin
     * @param ?int $sort
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomFeaturesList(?string $id = null, ?string $system = null, ?string $classCode = null, ?string $code = null, ?ClassificationsCustomFeaturesListDataType $dataType = null, ?string $unit = null, ?string $unitSymbol = null, ?ClassificationsCustomFeaturesListOrigin $origin = null, ?int $sort = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/custom-features'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($system)) {
            Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);
        }
        if (!is_null($classCode)) {
            Client::appendQuery($apiQuery, 'class_code', $classCode, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($dataType)) {
            Client::appendQuery($apiQuery, 'data_type', $dataType, 'form', true, false);
        }
        if (!is_null($unit)) {
            Client::appendQuery($apiQuery, 'unit', $unit, 'form', true, false);
        }
        if (!is_null($unitSymbol)) {
            Client::appendQuery($apiQuery, 'unit_symbol', $unitSymbol, 'form', true, false);
        }
        if (!is_null($origin)) {
            Client::appendQuery($apiQuery, 'origin', $origin, 'form', true, false);
        }
        if (!is_null($sort)) {
            Client::appendQuery($apiQuery, 'sort', $sort, 'form', true, false);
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
     * A feature of the tenant's own on a class of the standard (or an own class):
     * code, labels, data type, unit, and for a select the values it allows. The
     * classification service is asked first: the class must exist. A code the
     * standard does not use is a truly own feature: labels and data type are
     * required, a select needs its values. A feature code of the standard that
     * the class does not list in the release in use is added FROM THE STANDARD
     * (`origin: standard`): its labels, data type, unit and unit symbol are the
     * standard's, and what the request says of them is not used; a select allows
     * the standard values named in `allowed_values` (codes, or `{code}`), each
     * checked and labelled by the standard. Adding the same feature from the
     * standard to the same class again answers 200 with the one there is, taking
     * on value codes it did not have. While the service cannot be reached this is
     * refused with 503.
     *
     * @param string $classCode
     * @param string $code
     * @param string $system
     * @param array|\Revenexx\Omitted|null $allowedValues
     * @param ?ClassificationsCustomFeaturesCreateDataType $dataType
     * @param ?array $labels
     * @param int|\Revenexx\Omitted|null $sort
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomFeaturesCreate(string $classCode, string $code, string $system, array|\Revenexx\Omitted|null $allowedValues = \Revenexx\Omitted::Value, ?ClassificationsCustomFeaturesCreateDataType $dataType = null, ?array $labels = null, int|\Revenexx\Omitted|null $sort = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/custom-features'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($allowedValues !== \Revenexx\Omitted::Value) {
            $apiParams['allowed_values'] = $allowedValues;
        }
        $apiParams['class_code'] = $classCode;
        $apiParams['code'] = $code;
        if (!is_null($dataType)) {
            $apiParams['data_type'] = $dataType;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if ($sort !== \Revenexx\Omitted::Value) {
            $apiParams['sort'] = $sort;
        }
        $apiParams['system'] = $system;
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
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
     * Up to 200 own features in one call — what an import adds to a chunk's
     * classes (E32). Each item is what `POST /classifications/custom-features`
     * takes and gets that route's outcome in `items[]` (in the order sent):
     * `status` 201 with the `row` added, 200 with the `row` of a feature from the
     * standard that was there already (new value codes taken on), or the
     * refusal's status with its `code` and `message` (409 `already_exists`, 400
     * `unknown_class`, …). The classification service is asked once for all
     * items, not per item. While it cannot be reached the whole call is refused
     * with 503 and nothing is added.
     *
     * @param array $items
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomFeaturesBatch(array $items, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/custom-features/batch'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['items'] = $items;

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
     * Remove an own feature from its class. Its lookup table row stays, no longer
     * counted as valid, unless the same code is still an own feature of another
     * class.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomFeaturesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/custom-features/{id}'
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
     * One row of the own features.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomFeaturesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/custom-features/{id}'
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
     * Change labels, data type, unit, allowed values or order. System, class and
     * code are fixed. Of a feature from the standard only the order and the value
     * list (standard value codes, checked) change; a new data type, unit or label
     * is refused (`read_only_field`) — an own label renames it.
     *
     * @param string $id
     * @param array|\Revenexx\Omitted|null $allowedValues
     * @param ?ClassificationsCustomFeaturesUpdateDataType $dataType
     * @param ?array $labels
     * @param int|\Revenexx\Omitted|null $sort
     * @param string|\Revenexx\Omitted|null $unit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsCustomFeaturesUpdate(string $id, array|\Revenexx\Omitted|null $allowedValues = \Revenexx\Omitted::Value, ?ClassificationsCustomFeaturesUpdateDataType $dataType = null, ?array $labels = null, int|\Revenexx\Omitted|null $sort = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $unit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/custom-features/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($allowedValues !== \Revenexx\Omitted::Value) {
            $apiParams['allowed_values'] = $allowedValues;
        }
        if (!is_null($dataType)) {
            $apiParams['data_type'] = $dataType;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if ($sort !== \Revenexx\Omitted::Value) {
            $apiParams['sort'] = $sort;
        }
        if ($unit !== \Revenexx\Omitted::Value) {
            $apiParams['unit'] = $unit;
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
