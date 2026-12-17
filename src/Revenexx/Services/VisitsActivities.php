<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\VisitsActivitiesListOrder;
use Revenexx\Enums\VisitsActivitiesListKind;

class VisitsActivities extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Notes and calls, newest first: a sales user's own and those of the
     * customers in the scope of their right to read activities; a Cockpit user
     * all. `organization_id` gives one customer's activities for the timeline;
     * `owner` one person's.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?VisitsActivitiesListOrder $order
     * @param ?string $organizationId
     * @param ?string $contactId
     * @param ?string $owner
     * @param ?VisitsActivitiesListKind $kind
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function visitsActivitiesList(?int $limit = null, ?int $offset = null, ?VisitsActivitiesListOrder $order = null, ?string $organizationId = null, ?string $contactId = null, ?string $owner = null, ?VisitsActivitiesListKind $kind = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/activities'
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
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($owner)) {
            Client::appendQuery($apiQuery, 'owner', $owner, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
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
     * Logs a note or a call without an appointment, owned by the caller (a
     * Cockpit user may name another owner). Files one line of kind note or call
     * in the customer timeline, and with `follow_up` one task. Safe to send twice
     * with the same client_id: the repeat answers the activity with 200 and files
     * what the first could not.
     *
     * @param VisitsActivitiesListKind $kind
     * @param string $organizationId
     * @param string $text
     * @param ?string $clientId
     * @param ?string $contactId
     * @param ?string $contactName
     * @param ?array $followUp
     * @param ?string $occurredAt
     * @param ?string $owner
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsActivitiesCreate(VisitsActivitiesListKind $kind, string $organizationId, string $text, ?string $clientId = null, ?string $contactId = null, ?string $contactName = null, ?array $followUp = null, ?string $occurredAt = null, ?string $owner = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/activities'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['client_id'] = $clientId;
        $apiParams['contact_id'] = $contactId;
        $apiParams['contact_name'] = $contactName;
        $apiParams['follow_up'] = $followUp;
        $apiParams['kind'] = $kind;
        $apiParams['occurred_at'] = $occurredAt;
        $apiParams['organization_id'] = $organizationId;
        $apiParams['owner'] = $owner;
        $apiParams['text'] = $text;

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
     * One activity in reach; outside the scope it does not exist (404).
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function visitsActivitiesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/activities/{id}'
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
