<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\VisitsReportsListOrder;
use Revenexx\Enums\VisitsReportsListState;

class VisitsReports extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Reports in reach. A colleague reaching a report only through a shared
     * customer reads submitted reports, while the tenant lets colleagues read
     * them. A draft past the tenant's deadline is marked overdue.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?VisitsReportsListOrder $order
     * @param ?string $visitId
     * @param ?VisitsReportsListState $state
     * @param ?string $owner
     * @param ?string $organizationId
     * @param ?string $templateCode
     * @param ?bool $overdue
     * @throws RevenexxException
     * @return array
     */
    public function visitsReportsList(?int $limit = null, ?int $offset = null, ?VisitsReportsListOrder $order = null, ?string $visitId = null, ?VisitsReportsListState $state = null, ?string $owner = null, ?string $organizationId = null, ?string $templateCode = null, ?bool $overdue = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/reports'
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
        if (!is_null($visitId)) {
            Client::appendQuery($apiQuery, 'visit_id', $visitId, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($owner)) {
            Client::appendQuery($apiQuery, 'owner', $owner, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($templateCode)) {
            Client::appendQuery($apiQuery, 'template_code', $templateCode, 'form', true, false);
        }
        if (!is_null($overdue)) {
            Client::appendQuery($apiQuery, 'overdue', $overdue, 'form', true, false);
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
     * The latest version, or the one named by `version`.
     *
     * @param string $id
     * @param ?int $version
     * @throws RevenexxException
     * @return array
     */
    public function visitsReportsGet(string $id, ?int $version = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/report'
        );

        $apiQuery = [];
        if (!is_null($version)) {
            Client::appendQuery($apiQuery, 'version', $version, 'form', true, false);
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
     * Writes the draft: answers keyed by the template's fields, a summary, photo
     * ids. Refused once submitted (409 report_submitted); a correction is amend.
     *
     * @param string $id
     * @param ?array $answers
     * @param string|\Revenexx\Omitted|null $clientId
     * @param ?array $photos
     * @param string|\Revenexx\Omitted|null $summary
     * @param string|\Revenexx\Omitted|null $templateId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsReportsSave(string $id, ?array $answers = null, string|\Revenexx\Omitted|null $clientId = \Revenexx\Omitted::Value, ?array $photos = null, string|\Revenexx\Omitted|null $summary = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $templateId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/report'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($answers)) {
            $apiParams['answers'] = $answers;
        }
        if ($clientId !== \Revenexx\Omitted::Value) {
            $apiParams['client_id'] = $clientId;
        }
        if (!is_null($photos)) {
            $apiParams['photos'] = $photos;
        }
        if ($summary !== \Revenexx\Omitted::Value) {
            $apiParams['summary'] = $summary;
        }
        if ($templateId !== \Revenexx\Omitted::Value) {
            $apiParams['template_id'] = $templateId;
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
     * Creates the next version as a draft that names the version it replaces.
     * Submitting it marks the earlier one superseded; the earlier version stays
     * readable.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsReportsAmend(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/report/amend'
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
     * Freezes the draft after checking the template's required fields (422
     * report_incomplete names them), files the one timeline line of the visit in
     * the customers app (first submit only), and publishes
     * visit_report.submitted. A repeat answers the submitted report.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsReportsSubmit(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/visits/{id}/report/submit'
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
}
