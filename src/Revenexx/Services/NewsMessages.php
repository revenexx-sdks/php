<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Priority;
use Revenexx\Enums\Purpose;

class NewsMessages extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * One contact or one company (a Cockpit user also one sales user), published
     * at once without a release. A sales user needs revenexx.news.messages.send
     * and a recipient in its scope. A message to a contact is noted in their
     * timeline in the customers app; `outcome.timeline` says whether it was.
     *
     * @param array $audience
     * @param string $title
     * @param ?array $attachments
     * @param ?string $body
     * @param ?string $imageUrl
     * @param ?string $locale
     * @param ?bool $notifyEmail
     * @param ?bool $notifyPush
     * @param ?string $pinnedUntil
     * @param ?Priority $priority
     * @param ?array $productIds
     * @param ?string $publishAt
     * @param ?Purpose $purpose
     * @param ?bool $requiresAck
     * @param ?array $translations
     * @param ?string $validFrom
     * @param ?string $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function newsMessagesSend(array $audience, string $title, ?array $attachments = null, ?string $body = null, ?string $imageUrl = null, ?string $locale = null, ?bool $notifyEmail = null, ?bool $notifyPush = null, ?string $pinnedUntil = null, ?Priority $priority = null, ?array $productIds = null, ?string $publishAt = null, ?Purpose $purpose = null, ?bool $requiresAck = null, ?array $translations = null, ?string $validFrom = null, ?string $validUntil = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/news/messages'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($attachments)) {
            $apiParams['attachments'] = $attachments;
        }
        $apiParams['audience'] = $audience;
        $apiParams['body'] = $body;
        $apiParams['image_url'] = $imageUrl;
        $apiParams['locale'] = $locale;

        if (!is_null($notifyEmail)) {
            $apiParams['notify_email'] = $notifyEmail;
        }

        if (!is_null($notifyPush)) {
            $apiParams['notify_push'] = $notifyPush;
        }
        $apiParams['pinned_until'] = $pinnedUntil;

        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }

        if (!is_null($productIds)) {
            $apiParams['product_ids'] = $productIds;
        }
        $apiParams['publish_at'] = $publishAt;

        if (!is_null($purpose)) {
            $apiParams['purpose'] = $purpose;
        }

        if (!is_null($requiresAck)) {
            $apiParams['requires_ack'] = $requiresAck;
        }
        $apiParams['title'] = $title;
        $apiParams['translations'] = $translations;
        $apiParams['valid_from'] = $validFrom;
        $apiParams['valid_until'] = $validUntil;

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
