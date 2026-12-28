<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class JourneysEnrollments extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?journey_id=`, `?state=`, `?contact_id=`, `?current_step=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $journeyId
     * @param ?string $version
     * @param ?string $journeyVersionId
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $email
     * @param ?string $phone
     * @param ?string $locale
     * @param ?string $market
     * @param ?string $currentStep
     * @param ?string $state
     * @param ?string $exitReason
     * @param ?string $triggerEventId
     * @throws RevenexxException
     * @return array
     */
    public function journeysEnrollmentsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $journeyId = null, ?string $version = null, ?string $journeyVersionId = null, ?string $contactId = null, ?string $organizationId = null, ?string $email = null, ?string $phone = null, ?string $locale = null, ?string $market = null, ?string $currentStep = null, ?string $state = null, ?string $exitReason = null, ?string $triggerEventId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/enrollments'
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
        if (!is_null($journeyId)) {
            Client::appendQuery($apiQuery, 'journey_id', $journeyId, 'form', true, false);
        }
        if (!is_null($version)) {
            Client::appendQuery($apiQuery, 'version', $version, 'form', true, false);
        }
        if (!is_null($journeyVersionId)) {
            Client::appendQuery($apiQuery, 'journey_version_id', $journeyVersionId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($email)) {
            Client::appendQuery($apiQuery, 'email', $email, 'form', true, false);
        }
        if (!is_null($phone)) {
            Client::appendQuery($apiQuery, 'phone', $phone, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($currentStep)) {
            Client::appendQuery($apiQuery, 'current_step', $currentStep, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($exitReason)) {
            Client::appendQuery($apiQuery, 'exit_reason', $exitReason, 'form', true, false);
        }
        if (!is_null($triggerEventId)) {
            Client::appendQuery($apiQuery, 'trigger_event_id', $triggerEventId, 'form', true, false);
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
     * Returns one enrollment, the passage of one person through a journey: the
     * version they are on, their current step, their `state` and, once it has
     * ended, when and why. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function journeysEnrollmentsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/enrollments/{id}'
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
     * Ends an `active` or `waiting` enrollment with state `exited` and exit
     * reason `removed`. The person gets no further steps of this run, and the
     * counts of the journey are updated. An enrollment that has ended is refused
     * with 409 `enrollment_ended`. If the step job moves it at the same moment,
     * the call is refused with 409 `enrollment_moved` and can be repeated.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysEnrollmentsExit(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/enrollments/{id}/exit'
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
}
