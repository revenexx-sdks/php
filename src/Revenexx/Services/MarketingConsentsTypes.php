<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\MarketingConsentsConsentTextsSuggestionLocale;
use Revenexx\Enums\SetupConsentTextsRequestLocales;
use Revenexx\Enums\SubscriptionTypeCreateRequestChannels;
use Revenexx\Enums\SubscriptionTypeUpdateRequestChannels;
use Revenexx\Enums\MarketingConsentsVocabulariesGetName;

class MarketingConsentsTypes extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every version of every wording, drafts included. Filter by
     * `subscription_type_id` and `locale`.
     *
     * @param ?string $id
     * @param ?string $subscriptionTypeId
     * @param ?int $version
     * @param ?string $locale
     * @param ?string $wording
     * @param ?string $publishedAt
     * @param ?string $publishedBy
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?string $deletedAt
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeAt
     * @param ?string $purgeBlockedReason
     * @param ?Trashed $trashed
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsList(?string $id = null, ?string $subscriptionTypeId = null, ?int $version = null, ?string $locale = null, ?string $wording = null, ?string $publishedAt = null, ?string $publishedBy = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null, ?Trashed $trashed = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/consent-texts'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($subscriptionTypeId)) {
            Client::appendQuery($apiQuery, 'subscription_type_id', $subscriptionTypeId, 'form', true, false);
        }
        if (!is_null($version)) {
            Client::appendQuery($apiQuery, 'version', $version, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($wording)) {
            Client::appendQuery($apiQuery, 'wording', $wording, 'form', true, false);
        }
        if (!is_null($publishedAt)) {
            Client::appendQuery($apiQuery, 'published_at', $publishedAt, 'form', true, false);
        }
        if (!is_null($publishedBy)) {
            Client::appendQuery($apiQuery, 'published_by', $publishedBy, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($deletedAt)) {
            Client::appendQuery($apiQuery, 'deleted_at', $deletedAt, 'form', true, false);
        }
        if (!is_null($deletedBy)) {
            Client::appendQuery($apiQuery, 'deleted_by', $deletedBy, 'form', true, false);
        }
        if (!is_null($deletedById)) {
            Client::appendQuery($apiQuery, 'deleted_by_id', $deletedById, 'form', true, false);
        }
        if (!is_null($trashBatch)) {
            Client::appendQuery($apiQuery, 'trash_batch', $trashBatch, 'form', true, false);
        }
        if (!is_null($purgeAt)) {
            Client::appendQuery($apiQuery, 'purge_at', $purgeAt, 'form', true, false);
        }
        if (!is_null($purgeBlockedReason)) {
            Client::appendQuery($apiQuery, 'purge_blocked_reason', $purgeBlockedReason, 'form', true, false);
        }
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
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
     * A new draft for one type and language. The version is the next number for
     * that pair; nobody can agree to it until it is published.
     *
     * @param string $locale
     * @param string $subscriptionTypeId
     * @param string $wording
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsCreate(string $locale, string $subscriptionTypeId, string $wording, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/consent-texts'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['locale'] = $locale;
        $apiParams['subscription_type_id'] = $subscriptionTypeId;
        $apiParams['wording'] = $wording;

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
     * A short, plain B2B consent text — what the person agrees to, that a
     * confirmation mail follows (double opt-in) and that they can withdraw at any
     * time — plus the objection notice the checkout shows for the
     * existing-customer basis (§ 7 Abs. 3 UWG), which is not consent. Names the
     * mail sender's name from mailings as the company, or a placeholder to fill
     * in. Always "Vorschlag, vor Verwendung rechtlich prüfen" / "Suggestion —
     * have it checked legally before use": the wording is a starting point to
     * edit and have checked, never legal advice.
     *
     * @param ?MarketingConsentsConsentTextsSuggestionLocale $locale
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsSuggestion(?MarketingConsentsConsentTextsSuggestionLocale $locale = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/consent-texts/suggestion'
        );

        $apiQuery = [];
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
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
     * Every consent text in the trash is deleted for good on its own terms. One
     * that something still blocks stays in the trash and is named with its
     * reason, so a partial success says exactly what remained. Not for a
     * storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/consent-texts/trash/empty'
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
     * What the nightly purge does, callable by hand: every consent text in the
     * trash for longer than the tenant trash retention (90 days unless the tenant
     * set another) is deleted for good through the same rules as a second delete.
     * A blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/consent-texts/trash/purge'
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
     * The first DELETE moves the consent text into the trash: it stays, with
     * everything hanging off it, and counts nowhere until it is restored. Only a
     * draft goes in; a published version is proof and is refused
     * (`trash_blocked`, blocker `text_published`). A draft whose type is in the
     * trash comes back only after the type (`parent_in_trash`). A DELETE on a
     * consent text already in the trash deletes it for good — refused while
     * something still needs it, and not for a storefront contact.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/consent-texts/{id}'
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
     * One version of a wording by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/consent-texts/{id}'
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
     * Changes the wording of a draft. A published version never changes —
     * people agreed to exactly that text.
     *
     * @param string $id
     * @param string $wording
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsUpdate(string $id, string $wording, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/consent-texts/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['wording'] = $wording;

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
     * Freezes the draft. From now on sign-ups can agree to it, and the newest
     * published version per language is what a sign-up without a named text
     * records.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsPublish(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/consent-texts/{id}/publish'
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
     * Clears the trash marks on the consent text. Its parts were never touched,
     * so they come back with it, in the state it was in. The same right as
     * deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsConsentTextsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/consent-texts/{id}/restore'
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
     * Writes the suggestion as a DRAFT consent text per language for the named
     * Verteiler (or the first one on email), where that language has no text yet.
     * Never publishes: a person edits it, has it checked and publishes it. Always
     * "Vorschlag, vor Verwendung rechtlich prüfen" / "Suggestion — have it
     * checked legally before use": the wording is a starting point to edit and
     * have checked, never legal advice.
     *
     * @param ?array $locales
     * @param ?string $subscriptionTypeId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSetupConsentTexts(?array $locales = null, ?string $subscriptionTypeId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/setup/consent-texts'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($locales)) {
            $apiParams['locales'] = $locales;
        }
        if (!is_null($subscriptionTypeId)) {
            $apiParams['subscription_type_id'] = $subscriptionTypeId;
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
     * Every subscription type of this tenant visible in the market of the call,
     * archived ones included (filter on `archived_at`).
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?bool $requiresDoi
     * @param ?bool $allowsExistingCustomer
     * @param ?int $position
     * @param ?string $archivedAt
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?string $deletedAt
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeAt
     * @param ?string $purgeBlockedReason
     * @param ?Trashed $trashed
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesList(?string $id = null, ?string $code = null, ?bool $requiresDoi = null, ?bool $allowsExistingCustomer = null, ?int $position = null, ?string $archivedAt = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null, ?Trashed $trashed = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/subscription-types'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($requiresDoi)) {
            Client::appendQuery($apiQuery, 'requires_doi', $requiresDoi, 'form', true, false);
        }
        if (!is_null($allowsExistingCustomer)) {
            Client::appendQuery($apiQuery, 'allows_existing_customer', $allowsExistingCustomer, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($archivedAt)) {
            Client::appendQuery($apiQuery, 'archived_at', $archivedAt, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($deletedAt)) {
            Client::appendQuery($apiQuery, 'deleted_at', $deletedAt, 'form', true, false);
        }
        if (!is_null($deletedBy)) {
            Client::appendQuery($apiQuery, 'deleted_by', $deletedBy, 'form', true, false);
        }
        if (!is_null($deletedById)) {
            Client::appendQuery($apiQuery, 'deleted_by_id', $deletedById, 'form', true, false);
        }
        if (!is_null($trashBatch)) {
            Client::appendQuery($apiQuery, 'trash_batch', $trashBatch, 'form', true, false);
        }
        if (!is_null($purgeAt)) {
            Client::appendQuery($apiQuery, 'purge_at', $purgeAt, 'form', true, false);
        }
        if (!is_null($purgeBlockedReason)) {
            Client::appendQuery($apiQuery, 'purge_blocked_reason', $purgeBlockedReason, 'form', true, false);
        }
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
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
     * A new purpose to write about. `code` and `labels` are owed; it needs a
     * published consent text before anybody can sign up.
     *
     * @param string $code
     * @param ?array $labels
     * @param ?bool $allowsExistingCustomer
     * @param ?array $channels
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?int $position
     * @param ?bool $requiresDoi
     * @param array|\Revenexx\Omitted|null $similarGoodsNote
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesCreate(string $code, ?array $labels, ?bool $allowsExistingCustomer = null, ?array $channels = null, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?int $position = null, ?bool $requiresDoi = null, array|\Revenexx\Omitted|null $similarGoodsNote = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/subscription-types'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($allowsExistingCustomer)) {
            $apiParams['allows_existing_customer'] = $allowsExistingCustomer;
        }
        if (!is_null($channels)) {
            $apiParams['channels'] = $channels;
        }
        $apiParams['code'] = $code;
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        $apiParams['labels'] = $labels;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($requiresDoi)) {
            $apiParams['requires_doi'] = $requiresDoi;
        }
        if ($similarGoodsNote !== \Revenexx\Omitted::Value) {
            $apiParams['similar_goods_note'] = $similarGoodsNote;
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
     * Every subscription type in the trash is deleted for good on its own terms.
     * One that something still blocks stays in the trash and is named with its
     * reason, so a partial success says exactly what remained. Not for a
     * storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/subscription-types/trash/empty'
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
     * What the nightly purge does, callable by hand: every subscription type in
     * the trash for longer than the tenant trash retention (90 days unless the
     * tenant set another) is deleted for good through the same rules as a second
     * delete. A blocked one stays and carries its reason. When the retention
     * cannot be read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/subscription-types/trash/purge'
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
     * The first DELETE moves the subscription type into the trash: it stays, with
     * everything hanging off it, and counts nowhere until it is restored. Only a
     * type with neither subscriptions nor published consent texts goes in, and
     * its drafts stay with it; one with proof is refused (`trash_blocked`,
     * blocker `type_in_use`) — archive it instead. In the trash it takes no
     * sign-ups, answers no eligibility and keeps its code reserved. Its drafts go
     * with the final delete. A DELETE on a subscription type already in the trash
     * deletes it for good — refused while something still needs it, and not for
     * a storefront contact.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscription-types/{id}'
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
     * One subscription type by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscription-types/{id}'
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
     * Partial update. The code may only be repeated unchanged. A channel can only
     * be removed while no pending or confirmed subscription holds it.
     *
     * @param string $id
     * @param ?bool $allowsExistingCustomer
     * @param ?array $channels
     * @param ?string $code
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?bool $requiresDoi
     * @param array|\Revenexx\Omitted|null $similarGoodsNote
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesUpdate(string $id, ?bool $allowsExistingCustomer = null, ?array $channels = null, ?string $code = null, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?bool $requiresDoi = null, array|\Revenexx\Omitted|null $similarGoodsNote = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscription-types/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($allowsExistingCustomer)) {
            $apiParams['allows_existing_customer'] = $allowsExistingCustomer;
        }
        if (!is_null($channels)) {
            $apiParams['channels'] = $channels;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($requiresDoi)) {
            $apiParams['requires_doi'] = $requiresDoi;
        }
        if ($similarGoodsNote !== \Revenexx\Omitted::Value) {
            $apiParams['similar_goods_note'] = $similarGoodsNote;
        }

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
     * An archived type takes no sign-ups and answers no eligibility (422
     * `subscription_type_archived`); its subscriptions and proof stay. Archiving
     * twice changes nothing.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesArchive(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscription-types/{id}/archive'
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
     * Clears the trash marks on the subscription type. Its parts were never
     * touched, so they come back with it, in the state it was in. The same right
     * as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscription-types/{id}/restore'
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
     * Takes sign-ups and answers eligibility again. Subscriptions keep the state
     * they had.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionTypesUnarchive(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscription-types/{id}/unarchive'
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
     * The closed value sets behind this app's columns, with their words:
     * channels, subscription-states, legal-bases, consent-event-kinds,
     * consent-sources, eligibility-reasons, import-states.
     *
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/vocabularies'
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
     * One closed value set: every value with its label per language and a tone
     * for a badge.
     *
     * @param MarketingConsentsVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsVocabulariesGet(MarketingConsentsVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/marketing-consents/vocabularies/{name}'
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
