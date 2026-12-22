<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class VisitsCalendar extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The tenant's account: the Connect connection id (null until one is named),
     * the group, and whether the restriction is proven. No credential.
     *
     * @throws RevenexxException
     * @return array
     */
    public function visitsCalendarAccounts(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/calendar/accounts'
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
     * Names the mailbox group, a mailbox inside it and one outside it, and
     * optionally the Connect connection. With a connection it verifies: sync
     * starts only when the inside mailbox is reached and the outside one refused.
     * Without one the account stays unverified (`no_connection`) and appointments
     * are kept without calendar sync. While the app declares no calendar
     * connection, nothing is verified and the account stays unverified
     * (`calendar_unavailable`).
     *
     * @param string $groupId
     * @param string $insideMailbox
     * @param string $outsideMailbox
     * @param string|\Revenexx\Omitted|null $connectionId
     * @param string|\Revenexx\Omitted|null $groupName
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsCalendarConnect(string $groupId, string $insideMailbox, string $outsideMailbox, string|\Revenexx\Omitted|null $connectionId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $groupName = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/calendar/accounts/connect'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($connectionId !== \Revenexx\Omitted::Value) {
            $apiParams['connection_id'] = $connectionId;
        }
        $apiParams['group_id'] = $groupId;
        if ($groupName !== \Revenexx\Omitted::Value) {
            $apiParams['group_name'] = $groupName;
        }
        $apiParams['inside_mailbox'] = $insideMailbox;
        $apiParams['outside_mailbox'] = $outsideMailbox;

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
     * Sync stops; appointments stay.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsCalendarDisconnect(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/calendar/accounts/{id}/disconnect'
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
     * Re-runs the proof.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsCalendarVerify(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/calendar/accounts/{id}/verify'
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
     * Start and end of the caller's other mailbox events; never a title or text.
     *
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function visitsCalendarBusy(?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/calendar/busy'
        );

        $apiQuery = [];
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
}
