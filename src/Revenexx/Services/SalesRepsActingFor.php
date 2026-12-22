<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class SalesRepsActingFor extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * An impersonation entry records that a rep acted for a buyer — which rep,
     * in which organization, as which contact, from when until when, and why. It
     * is the only record anywhere that somebody else was behind a buyer's
     * actions, and it is append-only. This list is the answer to three different
     * questions, each one a filter: `?rep_code=` is what one rep has been doing,
     * `?organization_id=` is what happened inside one customer — the question a
     * buyer asks when an order appears that nobody there remembers placing —
     * and `?contact_id=` is every occasion somebody acted as one person, which is
     * what an erasure request is served by. Sort with `order=started_at.desc` for
     * the most recent first. An entry with no `ended_at` is a session nobody
     * closed, which is a fact rather than a missing value.
     *
     * @param ?string $id
     * @param ?string $repCode
     * @param ?string $organizationId
     * @param ?string $contactId
     * @param ?string $startedAt
     * @param ?string $endedAt
     * @param ?string $reason
     * @param ?string $createdAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $tour
     * @param ?bool $tourCounts
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsImpersonationsList(?string $id = null, ?string $repCode = null, ?string $organizationId = null, ?string $contactId = null, ?string $startedAt = null, ?string $endedAt = null, ?string $reason = null, ?string $createdAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null, ?string $tour = null, ?bool $tourCounts = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/impersonations'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($repCode)) {
            Client::appendQuery($apiQuery, 'rep_code', $repCode, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($startedAt)) {
            Client::appendQuery($apiQuery, 'started_at', $startedAt, 'form', true, false);
        }
        if (!is_null($endedAt)) {
            Client::appendQuery($apiQuery, 'ended_at', $endedAt, 'form', true, false);
        }
        if (!is_null($reason)) {
            Client::appendQuery($apiQuery, 'reason', $reason, 'form', true, false);
        }
        if (!is_null($tour)) {
            Client::appendQuery($apiQuery, 'tour', $tour, 'form', true, false);
        }
        if (!is_null($tourCounts)) {
            Client::appendQuery($apiQuery, 'tour_counts', $tourCounts, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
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
     * An impersonation entry records that a rep acted for a buyer — which rep,
     * in which organization, as which contact, from when until when, and why. It
     * is the only record anywhere that somebody else was behind a buyer's
     * actions, and it is append-only. ⚠ Write this BEFORE the buyer session is
     * minted, not after. The session such a handover creates is a BUYER session,
     * so from the moment it exists every other app sees the contact and not the
     * rep — and an entry written afterwards is an entry that a crash in between
     * loses, leaving an order nobody can attribute. Three fields are owed.
     * `started_at` defaults to the moment of the write and may be sent
     * explicitly, because a system that noticed afterwards has to be able to say
     * when it really began. `ended_at` and `reason` are optional. An entry
     * recorded here with no end can be closed once, by the rep leaving or the
     * shop ending the session; nothing else edits it. A rep's own handover
     * records itself — this route is for a system that noticed one some other
     * way.
     *
     * @param string $contactId
     * @param string $organizationId
     * @param string $repCode
     * @param string|\Revenexx\Omitted|null $endedAt
     * @param string|\Revenexx\Omitted|null $reason
     * @param ?string $startedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsImpersonationsCreate(string $contactId, string $organizationId, string $repCode, string|\Revenexx\Omitted|null $endedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, ?string $startedAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/impersonations'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;
        if ($endedAt !== \Revenexx\Omitted::Value) {
            $apiParams['ended_at'] = $endedAt;
        }
        $apiParams['organization_id'] = $organizationId;
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
        }
        $apiParams['rep_code'] = $repCode;
        if (!is_null($startedAt)) {
            $apiParams['started_at'] = $startedAt;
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
     * An impersonation entry records that a rep acted for a buyer — which rep,
     * in which organization, as which contact, from when until when, and why. It
     * is the only record anywhere that somebody else was behind a buyer's
     * actions, and it is append-only. This route exists for ONE reason and it is
     * not editing: `contact_id` names a person, so an erasure request has to be
     * able to reach these rows. Everything else about the log is append-only —
     * there is no update route, and this is a removal rather than a correction.
     * Deleting an entry destroys the only record that the session happened at
     * all, so an operator reaching for it to tidy a list is reaching for the
     * wrong thing.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsImpersonationsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/impersonations/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_DELETE,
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
     * An impersonation entry records that a rep acted for a buyer — which rep,
     * in which organization, as which contact, from when until when, and why. It
     * is the only record anywhere that somebody else was behind a buyer's
     * actions, and it is append-only. The route that turns an id back into an
     * entry, which is what an audit trail on another record links to. What is NOT
     * here is a route that edits it: the entry says what happened, and a log that
     * could be corrected afterwards is an opinion.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsImpersonationsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/impersonations/{id}'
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
