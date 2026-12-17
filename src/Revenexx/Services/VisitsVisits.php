<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\VisitsVisitsListOrder;
use Revenexx\Enums\VisitsVisitsListState;
use Revenexx\Enums\ReportState;
use Revenexx\Enums\VisitsVisitsCheckInKind;

class VisitsVisits extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The visits the caller reaches, newest first.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?VisitsVisitsListOrder $order
     * @param ?string $owner
     * @param ?string $organizationId
     * @param ?VisitsVisitsListState $state
     * @param ?string $purpose
     * @param ?string $outcome
     * @param ?string $appointmentId
     * @param ?ReportState $reportState
     * @param ?string $visitDate
     * @throws RevenexxException
     * @return array
     */
    public function visitsVisitsList(?int $limit = null, ?int $offset = null, ?VisitsVisitsListOrder $order = null, ?string $owner = null, ?string $organizationId = null, ?VisitsVisitsListState $state = null, ?string $purpose = null, ?string $outcome = null, ?string $appointmentId = null, ?ReportState $reportState = null, ?string $visitDate = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/visits'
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
        if (!is_null($purpose)) {
            Client::appendQuery($apiQuery, 'purpose', $purpose, 'form', true, false);
        }
        if (!is_null($outcome)) {
            Client::appendQuery($apiQuery, 'outcome', $outcome, 'form', true, false);
        }
        if (!is_null($appointmentId)) {
            Client::appendQuery($apiQuery, 'appointment_id', $appointmentId, 'form', true, false);
        }
        if (!is_null($reportState)) {
            Client::appendQuery($apiQuery, 'report_state', $reportState, 'form', true, false);
        }
        if (!is_null($visitDate)) {
            Client::appendQuery($apiQuery, 'visit_date', $visitDate, 'form', true, false);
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
     * Records a visit at a customer in scope, from an appointment or unplanned,
     * with a purpose from the tenant's list and at least one contact. The start
     * time is stored only while the tenant records visit times.
     *
     * @param array $contacts
     * @param string $purpose
     * @param ?string $appointmentId
     * @param ?string $clientId
     * @param ?string $organizationId
     * @param ?string $owner
     * @param ?float $placeLatitude
     * @param ?float $placeLongitude
     * @param ?string $startedAt
     * @param ?string $visitDate
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsVisitsStart(array $contacts, string $purpose, ?string $appointmentId = null, ?string $clientId = null, ?string $organizationId = null, ?string $owner = null, ?float $placeLatitude = null, ?float $placeLongitude = null, ?string $startedAt = null, ?string $visitDate = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/visits'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['appointment_id'] = $appointmentId;
        $apiParams['client_id'] = $clientId;
        $apiParams['contacts'] = $contacts;
        $apiParams['organization_id'] = $organizationId;
        $apiParams['owner'] = $owner;
        $apiParams['place_latitude'] = $placeLatitude;
        $apiParams['place_longitude'] = $placeLongitude;
        $apiParams['purpose'] = $purpose;
        $apiParams['started_at'] = $startedAt;
        $apiParams['visit_date'] = $visitDate;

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
     * One visit in reach.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function visitsVisitsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}'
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
     * Cancels a visit opened by mistake; refused once its report is submitted.
     *
     * @param string $id
     * @param ?string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsVisitsCancel(string $id, ?string $reason = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/cancel'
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
     * Visible to the person, a manager whose team scope covers them, and Cockpit
     * users; anybody else reads 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function visitsCheckInsList(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/check-ins'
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
     * One tap on arrival or on leaving, by the visit's owner, with at most one
     * location. What is stored follows the recording policy: nothing while
     * check-in is off (409), the time only, or one location — as coordinates,
     * or only whether the person was near the customer. Publishes no event.
     *
     * @param string $id
     * @param VisitsVisitsCheckInKind $kind
     * @param ?float $accuracyM
     * @param ?string $at
     * @param ?string $clientId
     * @param ?float $latitude
     * @param ?float $longitude
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsVisitsCheckIn(string $id, VisitsVisitsCheckInKind $kind, ?float $accuracyM = null, ?string $at = null, ?string $clientId = null, ?float $latitude = null, ?float $longitude = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/check-ins'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['accuracy_m'] = $accuracyM;
        $apiParams['at'] = $at;
        $apiParams['client_id'] = $clientId;
        $apiParams['kind'] = $kind;
        $apiParams['latitude'] = $latitude;
        $apiParams['longitude'] = $longitude;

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
     * Completes an open visit with an outcome; marks its appointment done;
     * publishes visit.completed without times or places. Refused with 409
     * report_required while the tenant requires a submitted report.
     *
     * @param string $id
     * @param ?string $endedAt
     * @param ?string $outcome
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsVisitsComplete(string $id, ?string $endedAt = null, ?string $outcome = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/complete'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['ended_at'] = $endedAt;
        $apiParams['outcome'] = $outcome;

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
}
