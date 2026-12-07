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
     * @throws RevenexxException
     * @return array
     */
    public function reviewsModerationPublishPending(int $rating): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/reviews/reviews/publish-pending'
        );

        $apiParams = [];
        $apiParams['rating'] = $rating;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Shows it in the shop and recomputes the product figures. Publishing a
     * published review answers it unchanged.
     *
     * @param string $id
     * @param array $data
     * @throws RevenexxException
     * @return array
     */
    public function reviewsModerationPublish(string $id, array $data): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/reviews/reviews/{id}/publish'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams = \array_merge($apiParams, $data);

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $id
     * @param string $reason
     * @throws RevenexxException
     * @return array
     */
    public function reviewsModerationReject(string $id, string $reason): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/reviews/reviews/{id}/reject'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['reason'] = $reason;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $id
     * @param ?string $reply
     * @throws RevenexxException
     * @return array
     */
    public function reviewsModerationReply(string $id, ?string $reply = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/reviews/reviews/{id}/reply'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['reply'] = $reply;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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

        $apiParams = [];

        if (!is_null($lang)) {
            $apiParams['lang'] = $lang;
        }

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($to)) {
            $apiParams['to'] = $to;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
