<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\EligibilityRequestChannel;
use Revenexx\Enums\Lang;
use Revenexx\Enums\PreferenceLinksRequestChannel;
use Revenexx\Enums\MarketingConsentsChannel;
use Revenexx\Enums\MarketingConsentsSubscriptionsListState;
use Revenexx\Enums\MarketingConsentsLegalBasis;
use Revenexx\Enums\MarketingConsentsSubscriptionsListSource;
use Revenexx\Enums\SubscriptionRequestChannel;
use Revenexx\Enums\SubscriptionRequestSource;

class MarketingConsentsSubscriptions extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The double opt-in click, called by the storefront's confirmation page.
     * Turns the pending subscription confirmed on the consent_doi basis and
     * writes the proof with the person's IP and browser. A second click answers
     * the same without writing anything. An expired link lapses the sign-up.
     *
     * @param string $token
     * @param ?string $ip
     * @param ?string $pageUrl
     * @param ?string $userAgent
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionsConfirm(string $token, ?string $ip = null, ?string $pageUrl = null, ?string $userAgent = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{token}'],
            [\rawurlencode(Client::simpleValue($token, false, false))],
            '/v1/marketing-consents/confirm/{token}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($ip)) {
            $apiParams['ip'] = $ip;
        }
        if (!is_null($pageUrl)) {
            $apiParams['page_url'] = $pageUrl;
        }
        if (!is_null($userAgent)) {
            $apiParams['user_agent'] = $userAgent;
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
     * Every subscription without a contact whose address exactly one customers
     * contact holds gets that contact — the backfill for consents that came in
     * before their contact existed. An address no contact or several contacts
     * hold is left for a person ("Ohne Kontakt"); no contact is ever created.
     * Idempotent; the hourly `sweep-events` schedule runs the same pass.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsContactsLinkRun(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/contacts/link/run'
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
     * The one call `mailings` and `journeys` make before every batch, and the
     * messaging service before every marketing push to a person. Per recipient:
     * allowed or not, with the legal basis or the reason. Only a confirmed
     * subscription allows; `contract` never does; `existing_customer` only on a
     * type that allows it; an erased address answers `erased`. At most 500
     * recipients per call. The sequencer's suppression stays the last refusal at
     * send time. On `channel: push` a recipient is the person `contact:<id>` (or
     * `contact_id`), the type is optional — without one, any active type
     * offered by push whose consent allows answers yes, and the item names it —
     * and while the tenant has marketing by push switched off every recipient is
     * refused for `push_channel_disabled`.
     *
     * @param array $recipients
     * @param ?string $subscriptionType
     * @param ?EligibilityRequestChannel $channel
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsEligibilityCheck(array $recipients, ?string $subscriptionType = null, ?EligibilityRequestChannel $channel = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/eligibility'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($channel)) {
            $apiParams['channel'] = $channel;
        }
        $apiParams['recipients'] = $recipients;
        if (!is_null($subscriptionType)) {
            $apiParams['subscription_type'] = $subscriptionType;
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
     * "Marketing einrichten": the four steps before the first advertising mail
     * — a Verteiler on email, its published consent text, sender and postal
     * address for the mail footer (read from mailings' settings), and consent
     * asked in the shop or a form (done once a sign-up came from there) — each
     * done, open or unknown. With the figures of email subscriptions: how many
     * may receive advertising, new and withdrawn in 30 days, awaiting
     * confirmation, without a contact, and where consents come from (every
     * confirmed email consent counted per source, its share of those who may
     * receive advertising). Labels follow `lang` or Accept-Language (de unless
     * en).
     *
     * @param ?Lang $lang
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSetupOverview(?Lang $lang = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/overview'
        );

        $apiQuery = [];
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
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
     * One stable personal link per address and channel, for the mandatory footer
     * of every marketing message. The same address gets the same token every
     * time. At most 500 per call.
     *
     * @param array $recipients
     * @param ?PreferenceLinksRequestChannel $channel
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsPreferencesLinks(array $recipients, ?PreferenceLinksRequestChannel $channel = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/preferences/links'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($channel)) {
            $apiParams['channel'] = $channel;
        }
        $apiParams['recipients'] = $recipients;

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
     * Behind a personal link: every active type the channel offers, where the
     * address stands on each, and the wording to show. The storefront renders the
     * page.
     *
     * @param string $token
     * @param ?string $locale
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsPreferencesGet(string $token, ?string $locale = null): array
    {
        $apiPath = str_replace(
            ['{token}'],
            [\rawurlencode(Client::simpleValue($token, false, false))],
            '/v1/marketing-consents/preferences/{token}'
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
     * Per type: `subscribed: false` withdraws at once (source preference_centre,
     * pushed to the sequencer); `subscribed: true` signs up — with a
     * confirmation first when the type requires double opt-in. `unsubscribe_all:
     * true` withdraws every type of the channel. Answers the page as it now
     * stands, with what changed.
     *
     * @param string $token
     * @param ?array $choices
     * @param ?string $ip
     * @param ?string $locale
     * @param ?bool $unsubscribeAll
     * @param ?string $userAgent
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsPreferencesUpdate(string $token, ?array $choices = null, ?string $ip = null, ?string $locale = null, ?bool $unsubscribeAll = null, ?string $userAgent = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{token}'],
            [\rawurlencode(Client::simpleValue($token, false, false))],
            '/v1/marketing-consents/preferences/{token}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($choices)) {
            $apiParams['choices'] = $choices;
        }
        if (!is_null($ip)) {
            $apiParams['ip'] = $ip;
        }
        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        if (!is_null($unsubscribeAll)) {
            $apiParams['unsubscribe_all'] = $unsubscribeAll;
        }
        if (!is_null($userAgent)) {
            $apiParams['user_agent'] = $userAgent;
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
     * For the shop's and the app's push toggles: every active type offered by
     * push, where the signed-in buyer stands on each, the wording to show, and
     * whether the tenant has the channel switched on. The buyer is the contact
     * the gateway named; nobody reads another buyer's push consent here.
     *
     * @param ?string $locale
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsPushConsentGet(?string $locale = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/push-consent'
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
     * Per type: `subscribed: true` gives the buyer's consent to marketing by
     * push, confirmed at once on `consent_single` with the proof (source
     * storefront, the wording version, IP and browser when sent); `subscribed:
     * false` withdraws at once. `unsubscribe_all: true` withdraws every push
     * consent. Consent for push is kept apart from e-mail, SMS and WhatsApp.
     * While the tenant has marketing by push switched off, a yes is refused and a
     * no still works: a no in the same request is applied, and the yes is
     * answered as `refused` with reason `push_channel_disabled`.
     *
     * @param ?array $choices
     * @param ?string $ip
     * @param ?string $locale
     * @param ?bool $unsubscribeAll
     * @param ?string $userAgent
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsPushConsentUpdate(?array $choices = null, ?string $ip = null, ?string $locale = null, ?bool $unsubscribeAll = null, ?string $userAgent = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/push-consent'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($choices)) {
            $apiParams['choices'] = $choices;
        }
        if (!is_null($ip)) {
            $apiParams['ip'] = $ip;
        }
        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        if (!is_null($unsubscribeAll)) {
            $apiParams['unsubscribe_all'] = $unsubscribeAll;
        }
        if (!is_null($userAgent)) {
            $apiParams['user_agent'] = $userAgent;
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
     * Every subscription. Filter by `subscription_type_id`, `state`, `channel`,
     * `contact_id`, `address`.
     *
     * @param ?string $id
     * @param ?string $contactId
     * @param ?MarketingConsentsChannel $channel
     * @param ?string $address
     * @param ?string $addressHash
     * @param ?string $subscriptionTypeId
     * @param ?MarketingConsentsSubscriptionsListState $state
     * @param ?MarketingConsentsLegalBasis $legalBasis
     * @param ?string $consentTextId
     * @param ?string $locale
     * @param ?string $market
     * @param ?string $campaignRef
     * @param ?MarketingConsentsSubscriptionsListSource $source
     * @param ?string $sourceRef
     * @param ?string $requestedAt
     * @param ?string $confirmationSentAt
     * @param ?string $confirmedAt
     * @param ?string $withdrawnAt
     * @param ?string $lapseAt
     * @param ?string $erasedAt
     * @param ?string $suppressionWrittenAt
     * @param ?string $suppressionRef
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?bool $registerGranted
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionsList(?string $id = null, ?string $contactId = null, ?MarketingConsentsChannel $channel = null, ?string $address = null, ?string $addressHash = null, ?string $subscriptionTypeId = null, ?MarketingConsentsSubscriptionsListState $state = null, ?MarketingConsentsLegalBasis $legalBasis = null, ?string $consentTextId = null, ?string $locale = null, ?string $market = null, ?string $campaignRef = null, ?MarketingConsentsSubscriptionsListSource $source = null, ?string $sourceRef = null, ?string $requestedAt = null, ?string $confirmationSentAt = null, ?string $confirmedAt = null, ?string $withdrawnAt = null, ?string $lapseAt = null, ?string $erasedAt = null, ?string $suppressionWrittenAt = null, ?string $suppressionRef = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null, ?bool $registerGranted = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/subscriptions'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($channel)) {
            Client::appendQuery($apiQuery, 'channel', $channel, 'form', true, false);
        }
        if (!is_null($address)) {
            Client::appendQuery($apiQuery, 'address', $address, 'form', true, false);
        }
        if (!is_null($addressHash)) {
            Client::appendQuery($apiQuery, 'address_hash', $addressHash, 'form', true, false);
        }
        if (!is_null($subscriptionTypeId)) {
            Client::appendQuery($apiQuery, 'subscription_type_id', $subscriptionTypeId, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($legalBasis)) {
            Client::appendQuery($apiQuery, 'legal_basis', $legalBasis, 'form', true, false);
        }
        if (!is_null($consentTextId)) {
            Client::appendQuery($apiQuery, 'consent_text_id', $consentTextId, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($campaignRef)) {
            Client::appendQuery($apiQuery, 'campaign_ref', $campaignRef, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($sourceRef)) {
            Client::appendQuery($apiQuery, 'source_ref', $sourceRef, 'form', true, false);
        }
        if (!is_null($requestedAt)) {
            Client::appendQuery($apiQuery, 'requested_at', $requestedAt, 'form', true, false);
        }
        if (!is_null($confirmationSentAt)) {
            Client::appendQuery($apiQuery, 'confirmation_sent_at', $confirmationSentAt, 'form', true, false);
        }
        if (!is_null($confirmedAt)) {
            Client::appendQuery($apiQuery, 'confirmed_at', $confirmedAt, 'form', true, false);
        }
        if (!is_null($withdrawnAt)) {
            Client::appendQuery($apiQuery, 'withdrawn_at', $withdrawnAt, 'form', true, false);
        }
        if (!is_null($lapseAt)) {
            Client::appendQuery($apiQuery, 'lapse_at', $lapseAt, 'form', true, false);
        }
        if (!is_null($erasedAt)) {
            Client::appendQuery($apiQuery, 'erased_at', $erasedAt, 'form', true, false);
        }
        if (!is_null($suppressionWrittenAt)) {
            Client::appendQuery($apiQuery, 'suppression_written_at', $suppressionWrittenAt, 'form', true, false);
        }
        if (!is_null($suppressionRef)) {
            Client::appendQuery($apiQuery, 'suppression_ref', $suppressionRef, 'form', true, false);
        }
        if (!is_null($registerGranted)) {
            Client::appendQuery($apiQuery, 'register_granted', $registerGranted, 'form', true, false);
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
     * Used by the forms listener and the storefront. Opens (or reopens) a pending
     * subscription, creates the `customers` contact when the address has none
     * (stage `subscriber`), writes the `requested` proof and asks the sequencer
     * for the advertising-free confirmation. The token is in that message only
     * — never in this answer. A confirmed address is answered as it is; a
     * pending one asked again within ten minutes gets no second mail. A type
     * without double opt-in is confirmed at once on the single-opt-in basis. On
     * `channel: push` only the signed-in buyer signs up, for themselves (the
     * address is `contact:<id>` of the contact the gateway named), confirmed at
     * once on `consent_single`, and only while the tenant has marketing by push
     * switched on.
     *
     * @param string $subscriptionType
     * @param ?string $address
     * @param array|\Revenexx\Omitted|null $attribution
     * @param ?string $campaignRef
     * @param ?SubscriptionRequestChannel $channel
     * @param ?string $consentTextId
     * @param ?string $contactId
     * @param ?string $email
     * @param ?string $firstName
     * @param ?string $ip
     * @param ?string $lastName
     * @param ?string $locale
     * @param ?string $pageUrl
     * @param ?string $phone
     * @param ?SubscriptionRequestSource $source
     * @param ?string $sourceRef
     * @param ?string $userAgent
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionsRequest(string $subscriptionType, ?string $address = null, array|\Revenexx\Omitted|null $attribution = \Revenexx\Omitted::Value, ?string $campaignRef = null, ?SubscriptionRequestChannel $channel = null, ?string $consentTextId = null, ?string $contactId = null, ?string $email = null, ?string $firstName = null, ?string $ip = null, ?string $lastName = null, ?string $locale = null, ?string $pageUrl = null, ?string $phone = null, ?SubscriptionRequestSource $source = null, ?string $sourceRef = null, ?string $userAgent = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/subscriptions/request'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($address)) {
            $apiParams['address'] = $address;
        }
        if ($attribution !== \Revenexx\Omitted::Value) {
            $apiParams['attribution'] = $attribution;
        }
        if (!is_null($campaignRef)) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if (!is_null($channel)) {
            $apiParams['channel'] = $channel;
        }
        if (!is_null($consentTextId)) {
            $apiParams['consent_text_id'] = $consentTextId;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($email)) {
            $apiParams['email'] = $email;
        }
        if (!is_null($firstName)) {
            $apiParams['first_name'] = $firstName;
        }
        if (!is_null($ip)) {
            $apiParams['ip'] = $ip;
        }
        if (!is_null($lastName)) {
            $apiParams['last_name'] = $lastName;
        }
        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        if (!is_null($pageUrl)) {
            $apiParams['page_url'] = $pageUrl;
        }
        if (!is_null($phone)) {
            $apiParams['phone'] = $phone;
        }
        if (!is_null($source)) {
            $apiParams['source'] = $source;
        }
        if (!is_null($sourceRef)) {
            $apiParams['source_ref'] = $sourceRef;
        }
        $apiParams['subscription_type'] = $subscriptionType;
        if (!is_null($userAgent)) {
            $apiParams['user_agent'] = $userAgent;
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
     * One subscription by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscriptions/{id}'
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
     * "Kontakt anlegen": on a person's request in the back office, for an
     * imported or older consent — imports and the linking run never create a
     * contact (a real sign-up creates its own). Creates a customers contact with
     * the subscription's address at lifecycle stage `subscriber` and links every
     * subscription of that address to it. Refused when a contact already holds
     * the address: that one is linked with `link-contact` instead, so an address
     * never gets a second person.
     *
     * @param string $id
     * @param ?string $firstName
     * @param ?string $lastName
     * @param ?string $organizationId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionsCreateContact(string $id, ?string $firstName = null, ?string $lastName = null, ?string $organizationId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscriptions/{id}/create-contact'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($firstName)) {
            $apiParams['first_name'] = $firstName;
        }
        if (!is_null($lastName)) {
            $apiParams['last_name'] = $lastName;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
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
     * "Kontakt zuordnen": the back office names the customers contact an address
     * belongs to. Every subscription of that address and channel without a
     * contact gets it, as do their consent events and preference link without
     * one; a contact already there is never replaced. The proof itself is not
     * touched. Linking the same contact again changes nothing. customers' consent
     * mirror and the audiences follow at their next hourly run.
     *
     * @param string $id
     * @param string $contactId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionsLinkContact(string $id, string $contactId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscriptions/{id}/link-contact'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;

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
     * Ends the subscription at once, writes the `withdrawn` proof (source admin)
     * and pushes the address into the sequencer's suppression for the type.
     * Withdrawing twice changes nothing.
     *
     * @param string $id
     * @param ?string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSubscriptionsWithdraw(string $id, ?string $reason = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/marketing-consents/subscriptions/{id}/withdraw'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($reason)) {
            $apiParams['reason'] = $reason;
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
     * For the Cockpit's marketing start page „Was steht an?“: who may receive
     * advertising by email as a KPI, and confirmed consents that belong to no
     * contact as something that needs attention (audiences cannot count them).
     * Plain strings in the language of `lang` or Accept-Language (de unless en).
     * The `from`/`to` window the start page sends is accepted and has no effect:
     * nothing here is dated.
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function marketingConsentsSetupSummary(?Lang $lang = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/marketing-consents/summary'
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
