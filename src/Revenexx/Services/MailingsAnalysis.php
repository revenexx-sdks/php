<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class MailingsAnalysis extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * List clicked links of mailings
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $mailingId
     * @param ?string $url
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisListClicks(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $mailingId = null, ?string $url = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/clicks'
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
        if (!is_null($mailingId)) {
            Client::appendQuery($apiQuery, 'mailing_id', $mailingId, 'form', true, false);
        }
        if (!is_null($url)) {
            Client::appendQuery($apiQuery, 'url', $url, 'form', true, false);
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
     * Returns one clicked link of one mailing with its clicks, unique clickers
     * and the first and latest click. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisGetClick(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/clicks/{id}'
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
     * The ledger of sequencer announcements, one row per announcement. Read-only.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $mailingId
     * @param ?string $kind
     * @param ?string $email
     * @param ?string $contactId
     * @param ?string $messageId
     * @param ?string $isMachine
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisListEngagements(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $mailingId = null, ?string $kind = null, ?string $email = null, ?string $contactId = null, ?string $messageId = null, ?string $isMachine = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/engagements'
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
        if (!is_null($mailingId)) {
            Client::appendQuery($apiQuery, 'mailing_id', $mailingId, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($email)) {
            Client::appendQuery($apiQuery, 'email', $email, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($messageId)) {
            Client::appendQuery($apiQuery, 'message_id', $messageId, 'form', true, false);
        }
        if (!is_null($isMachine)) {
            Client::appendQuery($apiQuery, 'is_machine', $isMachine, 'form', true, false);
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
     * Returns one recorded reaction to a mailing, such as a delivery, an open or
     * a click, with the address and the time. An open by a machine has
     * `is_machine` set. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisGetEngagement(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/engagements/{id}'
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
     * Every clicked link with clicks, unique clickers and its share of all
     * clicks, the most clicked first. `top` carries the most clicked links as
     * rows of label and value, worded in the caller language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisClicks(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/clicks'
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
     * Recipient outcomes, deliveries, bounces, opens by people and by machines
     * apart, clicks, click rate, click-to-open, unsubscribes, complaints and
     * revenue. Rates are computed from unique clicks and human opens only.
     * `funnel`, `attention` and `outcomes` carry the same figures as rows of
     * label and value, worded in the caller language. A mailing with A/B variants
     * also answers `ab` (rule, state, winner, how and when it was decided) and
     * `variants` with the figures of each.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisStats(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/stats'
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
     * Human opens and clicks per day in the tenant time zone, from the first
     * reaction to the last with every day between, at most the latest 60 days.
     * Machine opens are left out.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisTimeline(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/timeline'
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
     * List the figures of mailings
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $mailingId
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisListStats(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $mailingId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/stats'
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
        if (!is_null($mailingId)) {
            Client::appendQuery($apiQuery, 'mailing_id', $mailingId, 'form', true, false);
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
     * The hourly schedule, callable by hand: recomputes revenue from the
     * campaigns ledger and lifts delivered and clicked figures to what the
     * sequencer messages say.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisSweep(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/stats/sweep'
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
     * Returns one figures row, the stored counters of a mailing: delivered,
     * bounced, opened, clicked, unsubscribed, complained and revenue. The id is
     * that of the row, not of the mailing. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAnalysisGetStats(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/stats/{id}'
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
