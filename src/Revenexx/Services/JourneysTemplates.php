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

        $apiParams = [];

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
        }

        if (!is_null($order)) {
            $apiParams['order'] = $order;
        }

        if (!is_null($id)) {
            $apiParams['id'] = $id;
        }

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }

        if (!is_null($tier)) {
            $apiParams['tier'] = $tier;
        }

        if (!is_null($availability)) {
            $apiParams['availability'] = $availability;
        }

        if (!is_null($triggerKind)) {
            $apiParams['trigger_kind'] = $triggerKind;
        }

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function journeysTemplatesDefaults(array $data): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/templates/defaults'
        );

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Idempotent: writes every shipped template that has no row and corrects one
     * whose flow changed. Installing the app does the same; this is the write for
     * a tenant installed without them. Reading the template list never writes. A
     * template another request wrote in the meantime is answered as existing.
     * Always runs on real time, never backdated.
     *
     * @param array $data
     * @throws RevenexxException
     * @return array
     */
    public function journeysTemplatesEnsure(array $data): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/templates/ensure'
        );

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $code
     * @param ?string $campaignRef
     * @param ?string $name
     * @throws RevenexxException
     * @return array
     */
    public function journeysTemplatesCopy(string $code, ?string $campaignRef = null, ?string $name = null): array
    {
        $apiPath = str_replace(
            ['{code}'],
            [(string) $code],
            '/v1/journeys/templates/{code}/copy'
        );

        $apiParams = [];
        $apiParams['code'] = $code;
        $apiParams['campaign_ref'] = $campaignRef;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function journeysTemplatesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/journeys/templates/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
