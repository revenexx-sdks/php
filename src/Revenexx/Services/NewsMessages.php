<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\MessageWritePriority;
use Revenexx\Enums\MessageWritePurpose;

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
     * @param string|\Revenexx\Omitted|null $body
     * @param string|\Revenexx\Omitted|null $imageUrl
     * @param string|\Revenexx\Omitted|null $locale
     * @param ?bool $notifyEmail
     * @param ?bool $notifyPush
     * @param string|\Revenexx\Omitted|null $pinnedUntil
     * @param ?MessageWritePriority $priority
     * @param ?array $productIds
     * @param string|\Revenexx\Omitted|null $publishAt
     * @param ?MessageWritePurpose $purpose
     * @param ?bool $requiresAck
     * @param array|\Revenexx\Omitted|null $translations
     * @param string|\Revenexx\Omitted|null $validFrom
     * @param string|\Revenexx\Omitted|null $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function newsMessagesSend(array $audience, string $title, ?array $attachments = null, string|\Revenexx\Omitted|null $body = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $imageUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $locale = \Revenexx\Omitted::Value, ?bool $notifyEmail = null, ?bool $notifyPush = null, string|\Revenexx\Omitted|null $pinnedUntil = \Revenexx\Omitted::Value, ?MessageWritePriority $priority = null, ?array $productIds = null, string|\Revenexx\Omitted|null $publishAt = \Revenexx\Omitted::Value, ?MessageWritePurpose $purpose = null, ?bool $requiresAck = null, array|\Revenexx\Omitted|null $translations = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validFrom = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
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
        if ($body !== \Revenexx\Omitted::Value) {
            $apiParams['body'] = $body;
        }
        if ($imageUrl !== \Revenexx\Omitted::Value) {
            $apiParams['image_url'] = $imageUrl;
        }
        if ($locale !== \Revenexx\Omitted::Value) {
            $apiParams['locale'] = $locale;
        }
        if (!is_null($notifyEmail)) {
            $apiParams['notify_email'] = $notifyEmail;
        }
        if (!is_null($notifyPush)) {
            $apiParams['notify_push'] = $notifyPush;
        }
        if ($pinnedUntil !== \Revenexx\Omitted::Value) {
            $apiParams['pinned_until'] = $pinnedUntil;
        }
        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }
        if (!is_null($productIds)) {
            $apiParams['product_ids'] = $productIds;
        }
        if ($publishAt !== \Revenexx\Omitted::Value) {
            $apiParams['publish_at'] = $publishAt;
        }
        if (!is_null($purpose)) {
            $apiParams['purpose'] = $purpose;
        }
        if (!is_null($requiresAck)) {
            $apiParams['requires_ack'] = $requiresAck;
        }
        $apiParams['title'] = $title;
        if ($translations !== \Revenexx\Omitted::Value) {
            $apiParams['translations'] = $translations;
        }
        if ($validFrom !== \Revenexx\Omitted::Value) {
            $apiParams['valid_from'] = $validFrom;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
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
