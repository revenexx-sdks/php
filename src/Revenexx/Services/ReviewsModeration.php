<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Lang;

class ReviewsModeration extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The batch approval of the review inbox ("Alle 5-Sterne freigeben"):
     * publishes the reviews that wait for approval with exactly this rating,
     * oldest first, at most 200 per call, leaving reviews in the trash alone.
     * Each product's figures are recomputed once, also when the batch breaks off.
     * A review rejected or trashed after it was read is skipped. `remaining` is
     * true when more wait, `waiting` says how many; call again.
     *
     * @param int $rating
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsModerationPublishPending(int $rating, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews/publish-pending'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['rating'] = $rating;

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
     * Shows it in the shop and recomputes the product figures. Publishing a
     * published review answers it unchanged.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsModerationPublish(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/reviews/reviews/{id}/publish'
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
     * Rejects a review and keeps the reason. A published review leaves the shop
     * and its product figures are recomputed. A review that is already rejected
     * is returned unchanged, with its first reason. A missing `reason` is refused
     * with 400 `reason_required`, and a review in the trash with 409 `in_trash`.
     *
     * @param string $id
     * @param string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsModerationReject(string $id, string $reason, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/reviews/reviews/{id}/reject'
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
     * Sets the public answer of the merchant on a review, replacing any earlier
     * one. An empty or missing `reply` removes the answer. The state of the
     * review stays as it is. A rejected review is refused with 409
     * `review_rejected`, one in the trash with 409 `in_trash`, and a reply over
     * 5000 characters with 400 `too_long`.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $reply
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function reviewsModerationReply(string $id, string|\Revenexx\Omitted|null $reply = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/reviews/reviews/{id}/reply'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($reply !== \Revenexx\Omitted::Value) {
            $apiParams['reply'] = $reply;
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
     * For the Cockpit's marketing start page „Was steht an?“: reviews waiting
     * for moderation (outside the trash, with how long the oldest waits) and the
     * average stars over every published review of every market as KPIs; waiting
     * reviews (a warning once the oldest waits over seven days) and published
     * one- and two-star reviews of the last 30 days without an answer as
     * something that needs attention. Reads only; not cut by market. Plain
     * strings in the language of `lang` or Accept-Language (de unless en).
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function reviewsModerationSummary(?Lang $lang = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/summary'
        );

        $apiQuery = [];
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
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
}
