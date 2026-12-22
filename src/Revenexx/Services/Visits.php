<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\VisitsListOrder;
use Revenexx\Enums\VisitsListState;
use Revenexx\Enums\VisitsListReportState;
use Revenexx\Enums\VisitsCheckInKind;

class Visits extends Service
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
     * @param ?VisitsListOrder $order
     * @param ?string $owner
     * @param ?string $organizationId
     * @param ?VisitsListState $state
     * @param ?string $purpose
     * @param ?string $outcome
     * @param ?string $appointmentId
     * @param ?VisitsListReportState $reportState
     * @param ?string $visitDate
     * @throws RevenexxException
     * @return array
     */
    public function visitsList(?int $limit = null, ?int $offset = null, ?VisitsListOrder $order = null, ?string $owner = null, ?string $organizationId = null, ?VisitsListState $state = null, ?string $purpose = null, ?string $outcome = null, ?string $appointmentId = null, ?VisitsListReportState $reportState = null, ?string $visitDate = null): array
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
     * @param string|\Revenexx\Omitted|null $appointmentId
     * @param string|\Revenexx\Omitted|null $clientId
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $owner
     * @param float|\Revenexx\Omitted|null $placeLatitude
     * @param float|\Revenexx\Omitted|null $placeLongitude
     * @param string|\Revenexx\Omitted|null $startedAt
     * @param string|\Revenexx\Omitted|null $visitDate
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsStart(array $contacts, string $purpose, string|\Revenexx\Omitted|null $appointmentId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $clientId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $owner = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $placeLatitude = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $placeLongitude = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $startedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $visitDate = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/visits'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($appointmentId !== \Revenexx\Omitted::Value) {
            $apiParams['appointment_id'] = $appointmentId;
        }
        if ($clientId !== \Revenexx\Omitted::Value) {
            $apiParams['client_id'] = $clientId;
        }
        $apiParams['contacts'] = $contacts;
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($owner !== \Revenexx\Omitted::Value) {
            $apiParams['owner'] = $owner;
        }
        if ($placeLatitude !== \Revenexx\Omitted::Value) {
            $apiParams['place_latitude'] = $placeLatitude;
        }
        if ($placeLongitude !== \Revenexx\Omitted::Value) {
            $apiParams['place_longitude'] = $placeLongitude;
        }
        $apiParams['purpose'] = $purpose;
        if ($startedAt !== \Revenexx\Omitted::Value) {
            $apiParams['started_at'] = $startedAt;
        }
        if ($visitDate !== \Revenexx\Omitted::Value) {
            $apiParams['visit_date'] = $visitDate;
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
     * One visit in reach.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function visitsGet(string $id): array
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
     * @param string|\Revenexx\Omitted|null $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsCancel(string $id, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/cancel'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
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
     * @param VisitsCheckInKind $kind
     * @param float|\Revenexx\Omitted|null $accuracyM
     * @param string|\Revenexx\Omitted|null $at
     * @param string|\Revenexx\Omitted|null $clientId
     * @param float|\Revenexx\Omitted|null $latitude
     * @param float|\Revenexx\Omitted|null $longitude
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsCheckIn(string $id, VisitsCheckInKind $kind, float|\Revenexx\Omitted|null $accuracyM = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $at = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $clientId = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $latitude = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $longitude = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/check-ins'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($accuracyM !== \Revenexx\Omitted::Value) {
            $apiParams['accuracy_m'] = $accuracyM;
        }
        if ($at !== \Revenexx\Omitted::Value) {
            $apiParams['at'] = $at;
        }
        if ($clientId !== \Revenexx\Omitted::Value) {
            $apiParams['client_id'] = $clientId;
        }
        $apiParams['kind'] = $kind;
        if ($latitude !== \Revenexx\Omitted::Value) {
            $apiParams['latitude'] = $latitude;
        }
        if ($longitude !== \Revenexx\Omitted::Value) {
            $apiParams['longitude'] = $longitude;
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
     * Completes an open visit with an outcome; marks its appointment done;
     * publishes visit.completed without times or places. Refused with 409
     * report_required while the tenant requires a submitted report.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $endedAt
     * @param string|\Revenexx\Omitted|null $outcome
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsComplete(string $id, string|\Revenexx\Omitted|null $endedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $outcome = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/complete'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($endedAt !== \Revenexx\Omitted::Value) {
            $apiParams['ended_at'] = $endedAt;
        }
        if ($outcome !== \Revenexx\Omitted::Value) {
            $apiParams['outcome'] = $outcome;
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
}
