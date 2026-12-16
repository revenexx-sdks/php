<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class QuotesReleases extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A sales user whose quote on the desk (`requested`, `in_review`) has a
     * position discounted above their own limit, within the central one, and who
     * does not hold `revenexx.quotes.release`, asks for it to be released. The
     * request is recorded with the quote's revision and a fingerprint of its
     * prices and positions, the quote shows `release_status: requested`, and
     * everyone who holds `revenexx.quotes.release` with a scope covering the
     * quote's customer is told by push and in their inbox (occasion
     * `quotes.release_requested`), the requester left out. The request stands
     * whether or not anyone could be told; `notified` says how many were,
     * `approvers` how many there are (null when they could not be asked). Asked
     * again for the same positions, the open request is answered (200, `repeated:
     * true`) and nobody is told twice; asked for changed positions, the earlier
     * request lapses and a new one is made. Only a sales user asks; the back
     * office sends within the central limit itself. A SALES USER needs
     * `revenexx.quotes.price` (403 `permission_missing` without it) and reaches
     * only the quotes of the organizations in the data scope the gateway states
     * for that key; any other quote is a 404.
     *
     * @param string $id
     * @param ?string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesReleasesRequest(string $id, ?string $note = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/quotes/{id}/release-request'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($note)) {
            $apiParams['note'] = $note;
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
     * The release requests, newest first. `status=requested` is an approver's
     * worklist. A buyer is refused (403 `caller_not_accepted`). A SALES USER
     * needs `revenexx.quotes.read` (403 `permission_missing` without it) and
     * reads only the releases of the organizations in the data scope the gateway
     * states for that key.
     *
     * @param ?string $status
     * @param ?string $quoteId
     * @param ?string $organizationId
     * @param ?string $requestedBy
     * @param ?string $decidedBy
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function quotesReleasesList(?string $status = null, ?string $quoteId = null, ?string $organizationId = null, ?string $requestedBy = null, ?string $decidedBy = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/quotes/releases'
        );

        $apiQuery = [];
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($quoteId)) {
            Client::appendQuery($apiQuery, 'quote_id', $quoteId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($requestedBy)) {
            Client::appendQuery($apiQuery, 'requested_by', $requestedBy, 'form', true, false);
        }
        if (!is_null($decidedBy)) {
            Client::appendQuery($apiQuery, 'decided_by', $decidedBy, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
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
     * One release request, as it stands. A buyer is refused (403
     * `caller_not_accepted`). A SALES USER needs `revenexx.quotes.read` (403
     * `permission_missing` without it) and reads only the releases of the
     * organizations in the data scope the gateway states for that key.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function quotesReleasesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/releases/{id}'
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
     * Someone who may release discounts declines a request, with a reason the
     * requester reads. The quote shows `release_status: declined` and stays on
     * the desk; the sales user prices it within their limit, or asks again. They
     * are told (occasion `quotes.release_declined`; the reason is in the inbox
     * entry, not in the push). Nobody declines their own request. A SALES USER
     * needs `revenexx.quotes.release` (403 `permission_missing` without it) and
     * reaches only the releases of the organizations in the data scope the
     * gateway states for that key; any other is a 404.
     *
     * @param string $id
     * @param string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesReleasesDecline(string $id, string $reason, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/releases/{id}/decline'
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
     * Someone who may release discounts releases a request: a sales user holding
     * `revenexx.quotes.release` for the quote's customer, or the back office. The
     * release holds for exactly the positions it was asked for: when a price or a
     * position changed meanwhile, or the quote left the desk, it lapses instead
     * (409 `release_lapsed`) and the sales user asks again. No release lifts the
     * central limit (422). Nobody releases their own request. The quote shows
     * `release_status: released`, the sales user may send it, and they are told
     * (occasion `quotes.release_granted`); `requester_told` says whether the
     * message was taken. A SALES USER needs `revenexx.quotes.release` (403
     * `permission_missing` without it) and reaches only the releases of the
     * organizations in the data scope the gateway states for that key; any other
     * is a 404.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesReleasesRelease(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/releases/{id}/release'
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
