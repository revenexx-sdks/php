<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\NewsAnnouncementsListState;
use Revenexx\Enums\NewsAnnouncementsListKind;
use Revenexx\Enums\Purpose;
use Revenexx\Enums\Priority;

class NewsAnnouncements extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A Cockpit user lists every announcement and message; a sales user their
     * own, and those waiting for a release they may give. Filter by `state`,
     * `kind`, `purpose`; a Cockpit user also by `author`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?NewsAnnouncementsListState $state
     * @param ?NewsAnnouncementsListKind $kind
     * @param ?Purpose $purpose
     * @param ?string $author
     * @throws RevenexxException
     * @return array
     */
    public function newsAnnouncementsList(?int $limit = null, ?int $offset = null, ?NewsAnnouncementsListState $state = null, ?NewsAnnouncementsListKind $kind = null, ?Purpose $purpose = null, ?string $author = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/news/announcements'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($purpose)) {
            Client::appendQuery($apiQuery, 'purpose', $purpose, 'form', true, false);
        }
        if (!is_null($author)) {
            Client::appendQuery($apiQuery, 'author', $author, 'form', true, false);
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
     * A draft nobody else sees. A sales user names their own customers only and
     * needs revenexx.news.announcements.manage; push or e-mail needs
     * revenexx.news.announcements.notify; marketing is for Cockpit users. The
     * author is recorded as `rep:<code>` or `operator:<subject>`.
     *
     * @param string $title
     * @param ?array $attachments
     * @param ?array $audience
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
    public function newsAnnouncementsCreate(string $title, ?array $attachments = null, ?array $audience = null, ?string $body = null, ?string $imageUrl = null, ?string $locale = null, ?bool $notifyEmail = null, ?bool $notifyPush = null, ?string $pinnedUntil = null, ?Priority $priority = null, ?array $productIds = null, ?string $publishAt = null, ?Purpose $purpose = null, ?bool $requiresAck = null, ?array $translations = null, ?string $validFrom = null, ?string $validUntil = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/news/announcements'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($attachments)) {
            $apiParams['attachments'] = $attachments;
        }

        if (!is_null($audience)) {
            $apiParams['audience'] = $audience;
        }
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

    /**
     * With its audience as written and its targets as fixed at publication. A
     * sales user reads their own, and those waiting for their release.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function newsAnnouncementsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/news/announcements/{id}'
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
     * Only what the body names changes. A published announcement keeps its
     * audience, purpose and notifications and changes its words and display only;
     * the log keeps the earlier text. A change to one that waits for a release or
     * is scheduled takes it back to a draft.
     *
     * @param string $id
     * @param ?array $attachments
     * @param ?array $audience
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
     * @param ?string $title
     * @param ?array $translations
     * @param ?string $validFrom
     * @param ?string $validUntil
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function newsAnnouncementsUpdate(string $id, ?array $attachments = null, ?array $audience = null, ?string $body = null, ?string $imageUrl = null, ?string $locale = null, ?bool $notifyEmail = null, ?bool $notifyPush = null, ?string $pinnedUntil = null, ?Priority $priority = null, ?array $productIds = null, ?string $publishAt = null, ?Purpose $purpose = null, ?bool $requiresAck = null, ?string $title = null, ?array $translations = null, ?string $validFrom = null, ?string $validUntil = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/news/announcements/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($attachments)) {
            $apiParams['attachments'] = $attachments;
        }

        if (!is_null($audience)) {
            $apiParams['audience'] = $audience;
        }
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

        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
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
     * Every creation, change, submission, scheduling, publication, release and
     * withdrawal, with the person, the time and the text as it was.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function newsAnnouncementsLog(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/news/announcements/{id}/log'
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
     * Fixes the audience (a sales user's "my customers" as the list of their
     * customers now) and publishes at once, or at `publish_at`. A sales user's
     * text reaching more than one customer waits for a release instead. Push and
     * e-mail, when ticked, are handed to the messaging service in batches. A
     * sales user publishes at most the daily limit (429 `daily_limit_reached`).
     *
     * @param string $id
     * @param ?string $publishAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function newsAnnouncementsPublish(string $id, ?string $publishAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/news/announcements/{id}/publish'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['publish_at'] = $publishAt;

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
     * For its author and Cockpit users only; anybody else gets 404. With named
     * receipts on at publication: who opened and who acknowledged, by name and
     * time. Off: counts only. Whether a reader archived it is never said.
     *
     * @param string $id
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function newsAnnouncementsReceipts(string $id, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/news/announcements/{id}/receipts'
        );

        $apiQuery = [];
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
     * Publishes a sales user's text that reaches more than one customer. A
     * Cockpit user releases any; a sales user needs
     * revenexx.news.announcements.release with a scope that holds every customer
     * it reaches.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function newsAnnouncementsRelease(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/news/announcements/{id}/release'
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
     * Takes it out of every inbox and every count at once, and stops a handover
     * still running.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function newsAnnouncementsWithdraw(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/news/announcements/{id}/withdraw'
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
