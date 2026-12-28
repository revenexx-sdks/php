<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class AdsConversions extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The workflow reads `?state=ready`; filter also `?order_id=`, `?rule_id=`,
     * `?platform=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $ruleId
     * @param ?string $adAccountId
     * @param ?string $eventKey
     * @param ?string $event
     * @param ?string $platform
     * @param ?string $sourceRef
     * @param ?string $orderId
     * @param ?string $clickId
     * @param ?string $clickIdKind
     * @param ?string $hashedEmail
     * @param ?string $currency
     * @param ?string $state
     * @param ?string $attempts
     * @param ?string $externalRef
     * @param ?string $lastError
     * @param ?string $pageUrl
     * @param ?string $clientUserAgent
     * @throws RevenexxException
     * @return array
     */
    public function adsConversionsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $ruleId = null, ?string $adAccountId = null, ?string $eventKey = null, ?string $event = null, ?string $platform = null, ?string $sourceRef = null, ?string $orderId = null, ?string $clickId = null, ?string $clickIdKind = null, ?string $hashedEmail = null, ?string $currency = null, ?string $state = null, ?string $attempts = null, ?string $externalRef = null, ?string $lastError = null, ?string $pageUrl = null, ?string $clientUserAgent = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/conversions'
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
        if (!is_null($ruleId)) {
            Client::appendQuery($apiQuery, 'rule_id', $ruleId, 'form', true, false);
        }
        if (!is_null($adAccountId)) {
            Client::appendQuery($apiQuery, 'ad_account_id', $adAccountId, 'form', true, false);
        }
        if (!is_null($eventKey)) {
            Client::appendQuery($apiQuery, 'event_key', $eventKey, 'form', true, false);
        }
        if (!is_null($event)) {
            Client::appendQuery($apiQuery, 'event', $event, 'form', true, false);
        }
        if (!is_null($platform)) {
            Client::appendQuery($apiQuery, 'platform', $platform, 'form', true, false);
        }
        if (!is_null($sourceRef)) {
            Client::appendQuery($apiQuery, 'source_ref', $sourceRef, 'form', true, false);
        }
        if (!is_null($orderId)) {
            Client::appendQuery($apiQuery, 'order_id', $orderId, 'form', true, false);
        }
        if (!is_null($clickId)) {
            Client::appendQuery($apiQuery, 'click_id', $clickId, 'form', true, false);
        }
        if (!is_null($clickIdKind)) {
            Client::appendQuery($apiQuery, 'click_id_kind', $clickIdKind, 'form', true, false);
        }
        if (!is_null($hashedEmail)) {
            Client::appendQuery($apiQuery, 'hashed_email', $hashedEmail, 'form', true, false);
        }
        if (!is_null($pageUrl)) {
            Client::appendQuery($apiQuery, 'page_url', $pageUrl, 'form', true, false);
        }
        if (!is_null($clientUserAgent)) {
            Client::appendQuery($apiQuery, 'client_user_agent', $clientUserAgent, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($attempts)) {
            Client::appendQuery($apiQuery, 'attempts', $attempts, 'form', true, false);
        }
        if (!is_null($externalRef)) {
            Client::appendQuery($apiQuery, 'external_ref', $externalRef, 'form', true, false);
        }
        if (!is_null($lastError)) {
            Client::appendQuery($apiQuery, 'last_error', $lastError, 'form', true, false);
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
     * Returns one recorded conversion with its state, value and send attempts.
     * The click id and the hashed e-mail address are kept only when the visitor
     * consented. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function adsConversionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/conversions/{id}'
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
     * Records the outcome of a send, as reported by the connector workflow. With
     * `ok: false` or an `error` the conversion becomes `failed`, otherwise
     * `sent`; both count as an attempt. A conversion already `sent` is answered
     * unchanged. One recorded without consent is refused with 409 `not_sendable`.
     *
     * @param string $id
     * @param ?string $error
     * @param ?string $externalRef
     * @param ?bool $ok
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsConversionsResult(string $id, ?string $error = null, ?string $externalRef = null, ?bool $ok = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/conversions/{id}/result'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($error)) {
            $apiParams['error'] = $error;
        }
        if (!is_null($externalRef)) {
            $apiParams['external_ref'] = $externalRef;
        }
        if (!is_null($ok)) {
            $apiParams['ok'] = $ok;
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
     * Sets a `failed` conversion back to `ready` and announces it again for the
     * connector workflow. Nothing is announced while the ad account is in the
     * trash. A conversion in any other state is refused with 409 `not_failed`.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsConversionsRetry(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/conversions/{id}/retry'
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
