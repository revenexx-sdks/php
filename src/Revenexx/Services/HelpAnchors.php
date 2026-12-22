<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpAnchorsListState;
use Revenexx\Enums\HelpAnchorWriteSurface;
use Revenexx\Enums\AnchorReportSurface;
use Revenexx\Enums\HelpAnchorChangeSurface;

class HelpAnchors extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The merchant's anchors in every state.
     *
     * @param ?HelpSurface $surface
     * @param ?HelpAnchorsListState $state
     * @param ?string $name
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function helpAnchorsList(?HelpSurface $surface = null, ?HelpAnchorsListState $state = null, ?string $name = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/anchors'
        );

        $apiQuery = [];
        if (!is_null($surface)) {
            Client::appendQuery($apiQuery, 'surface', $surface, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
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
     * Added at the end unless a position is given.
     *
     * @param string $name
     * @param ?HelpAnchorWriteSurface $surface
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpAnchorsCreate(string $name, ?HelpAnchorWriteSurface $surface = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/anchors'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['name'] = $name;
        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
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
     * One line per step, with the page it is on.
     *
     * @param ?HelpSurface $surface
     * @throws RevenexxException
     * @return array
     */
    public function helpAnchorsExpected(?HelpSurface $surface = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/anchors/expected'
        );

        $apiQuery = [];
        if (!is_null($surface)) {
            Client::appendQuery($apiQuery, 'surface', $surface, 'form', true, false);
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
     * Marks anchors and the steps that point at them as found or missing.
     *
     * @param ?array $found
     * @param ?array $missing
     * @param ?AnchorReportSurface $surface
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpAnchorsReport(?array $found = null, ?array $missing = null, ?AnchorReportSurface $surface = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/anchors/report'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($found)) {
            $apiParams['found'] = $found;
        }
        if (!is_null($missing)) {
            $apiParams['missing'] = $missing;
        }
        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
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
     * Deleted for good, with what belongs to it. Standard content does not come
     * back.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpAnchorsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/anchors/{id}'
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
     * One anchor as the merchant wrote it, in every language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function helpAnchorsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/anchors/{id}'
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
     * Only what the body names changes; a text is replaced with all its
     * languages.
     *
     * @param string $id
     * @param ?string $name
     * @param ?HelpAnchorChangeSurface $surface
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpAnchorsUpdate(string $id, ?string $name = null, ?HelpAnchorChangeSurface $surface = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/anchors/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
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
