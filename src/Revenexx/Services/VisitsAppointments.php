<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\VisitsAppointmentsListOrder;
use Revenexx\Enums\VisitsAppointmentsListState;
use Revenexx\Enums\VisitsAppointmentsListKind;
use Revenexx\Enums\VisitsAppointmentsUpdateState;

class VisitsAppointments extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The appointments the caller reaches: a sales user their own and those of
     * the customers and people in the scope of their right to read appointments;
     * a Cockpit user all. `reassign=true` is the queue of appointments to
     * re-assign.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?VisitsAppointmentsListOrder $order
     * @param ?string $owner
     * @param ?string $organizationId
     * @param ?VisitsAppointmentsListState $state
     * @param ?VisitsAppointmentsListKind $kind
     * @param ?bool $reassign
     * @param ?string $visitId
     * @param ?string $calendarState
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function visitsAppointmentsList(?int $limit = null, ?int $offset = null, ?VisitsAppointmentsListOrder $order = null, ?string $owner = null, ?string $organizationId = null, ?VisitsAppointmentsListState $state = null, ?VisitsAppointmentsListKind $kind = null, ?bool $reassign = null, ?string $visitId = null, ?string $calendarState = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/appointments'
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
        if (!is_null($owner)) {
            Client::appendQuery($apiQuery, 'owner', $owner, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($reassign)) {
            Client::appendQuery($apiQuery, 'reassign', $reassign, 'form', true, false);
        }
        if (!is_null($visitId)) {
            Client::appendQuery($apiQuery, 'visit_id', $visitId, 'form', true, false);
        }
        if (!is_null($calendarState)) {
            Client::appendQuery($apiQuery, 'calendar_state', $calendarState, 'form', true, false);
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
     * Plans a slot with a customer in the caller's scope. A sales user owns it; a
     * Cockpit user owns it or names an owner, and planning for a sales user needs
     * the setting operators_plan_for_sales_users. The owner is told when somebody
     * else planned it. With client_id, a repeat answers the existing appointment
     * with 200.
     *
     * @param string $organizationId
     * @param string $startsAt
     * @param ?string $city
     * @param ?string $clientId
     * @param ?string $contactId
     * @param ?string $contactName
     * @param ?string $endsAt
     * @param ?VisitsAppointmentsListKind $kind
     * @param ?string $note
     * @param ?string $owner
     * @param ?float $placeLatitude
     * @param ?float $placeLongitude
     * @param ?string $street
     * @param ?string $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsAppointmentsCreate(string $organizationId, string $startsAt, ?string $city = null, ?string $clientId = null, ?string $contactId = null, ?string $contactName = null, ?string $endsAt = null, ?VisitsAppointmentsListKind $kind = null, ?string $note = null, ?string $owner = null, ?float $placeLatitude = null, ?float $placeLongitude = null, ?string $street = null, ?string $title = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/appointments'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['city'] = $city;
        $apiParams['client_id'] = $clientId;
        $apiParams['contact_id'] = $contactId;
        $apiParams['contact_name'] = $contactName;
        $apiParams['ends_at'] = $endsAt;

        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        $apiParams['note'] = $note;
        $apiParams['organization_id'] = $organizationId;
        $apiParams['owner'] = $owner;
        $apiParams['place_latitude'] = $placeLatitude;
        $apiParams['place_longitude'] = $placeLongitude;
        $apiParams['starts_at'] = $startsAt;
        $apiParams['street'] = $street;
        $apiParams['title'] = $title;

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
     * One appointment in reach; outside the scope it does not exist (404).
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function visitsAppointmentsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/appointments/{id}'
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
     * Changes an open appointment, based on the version it was read at. `state`
     * may be set to confirmed or missed (only a person sets missed). A new owner
     * takes it out of the queue to re-assign. The owner is told when somebody
     * else changed it.
     *
     * @param string $id
     * @param ?string $city
     * @param ?string $clientId
     * @param ?string $contactId
     * @param ?string $contactName
     * @param ?string $endsAt
     * @param ?VisitsAppointmentsListKind $kind
     * @param ?string $note
     * @param ?string $organizationId
     * @param ?string $owner
     * @param ?float $placeLatitude
     * @param ?float $placeLongitude
     * @param ?string $startsAt
     * @param ?VisitsAppointmentsUpdateState $state
     * @param ?string $street
     * @param ?string $title
     * @param ?int $version
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsAppointmentsUpdate(string $id, ?string $city = null, ?string $clientId = null, ?string $contactId = null, ?string $contactName = null, ?string $endsAt = null, ?VisitsAppointmentsListKind $kind = null, ?string $note = null, ?string $organizationId = null, ?string $owner = null, ?float $placeLatitude = null, ?float $placeLongitude = null, ?string $startsAt = null, ?VisitsAppointmentsUpdateState $state = null, ?string $street = null, ?string $title = null, ?int $version = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/appointments/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['city'] = $city;
        $apiParams['client_id'] = $clientId;
        $apiParams['contact_id'] = $contactId;
        $apiParams['contact_name'] = $contactName;
        $apiParams['ends_at'] = $endsAt;

        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        $apiParams['note'] = $note;

        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        $apiParams['owner'] = $owner;
        $apiParams['place_latitude'] = $placeLatitude;
        $apiParams['place_longitude'] = $placeLongitude;

        if (!is_null($startsAt)) {
            $apiParams['starts_at'] = $startsAt;
        }

        if (!is_null($state)) {
            $apiParams['state'] = $state;
        }
        $apiParams['street'] = $street;
        $apiParams['title'] = $title;

        if (!is_null($version)) {
            $apiParams['version'] = $version;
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

    /**
     * Cancels an open appointment with an optional reason; it stays readable.
     * Cancelling twice answers it unchanged; the calendar event is removed.
     *
     * @param string $id
     * @param ?string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsAppointmentsCancel(string $id, ?string $reason = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/appointments/{id}/cancel'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['reason'] = $reason;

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
     * Dated items between two dates (to inclusive, at most 62 days):
     * appointments, due tasks and the owner's busy times (start and end only).
     * The shape the Cockpit calendar view reads.
     *
     * @param ?string $from
     * @param ?string $to
     * @param ?string $owner
     * @throws RevenexxException
     * @return array
     */
    public function visitsPlannerRange(?string $from = null, ?string $to = null, ?string $owner = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/planner'
        );

        $apiQuery = [];
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
        }
        if (!is_null($owner)) {
            Client::appendQuery($apiQuery, 'owner', $owner, 'form', true, false);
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
}
