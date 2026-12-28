<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class JourneysTemplates extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * List the shipped flows
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $code
     * @param ?string $tier
     * @param ?string $availability
     * @param ?string $triggerKind
     * @param ?string $position
     * @param ?string $active
     * @throws RevenexxException
     * @return array
     */
    public function journeysTemplatesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $tier = null, ?string $availability = null, ?string $triggerKind = null, ?string $position = null, ?string $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/templates'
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
        if (!is_null($tier)) {
            Client::appendQuery($apiQuery, 'tier', $tier, 'form', true, false);
        }
        if (!is_null($availability)) {
            Client::appendQuery($apiQuery, 'availability', $availability, 'form', true, false);
        }
        if (!is_null($triggerKind)) {
            Client::appendQuery($apiQuery, 'trigger_kind', $triggerKind, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Deprecated since 0.4.1: use `POST /journeys/templates/ensure`
     * (`journeys.templates.ensure`). This alias runs the same handler and gives
     * the same answer. Idempotent: writes every shipped template that has no row
     * and corrects one whose flow changed. A template another request wrote in
     * the meantime is answered as existing. Always runs on real time, never
     * backdated.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysTemplatesDefaults(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/templates/defaults'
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
     * Idempotent: writes every shipped template that has no row and corrects one
     * whose flow changed. Installing the app does the same; this is the write for
     * a tenant installed without them. Reading the template list never writes. A
     * template another request wrote in the meantime is answered as existing.
     * Always runs on real time, never backdated.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysTemplatesEnsure(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/templates/ensure'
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
     * Creates a draft journey from a shipped flow, with its trigger, goal and
     * steps as version 1. The journey is named after `name`, or else after the
     * German name of the flow. Nothing is published and nobody is enrolled. An
     * unknown code answers 404, and a `campaign_ref` that is not an id is refused
     * with 400.
     *
     * @param string $code
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param ?string $name
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysTemplatesCopy(string $code, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, ?string $name = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{code}'],
            [\rawurlencode(Client::simpleValue($code, false, false))],
            '/v1/journeys/templates/{code}/copy'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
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
     * Returns one shipped flow with its names and descriptions, its trigger, goal
     * and steps, and its `availability`. To copy it, pass its `code`, not this
     * id, to the copy operation. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function journeysTemplatesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/templates/{id}'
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
