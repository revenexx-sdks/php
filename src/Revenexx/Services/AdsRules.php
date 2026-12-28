<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ConversionRuleWriteEvent;
use Revenexx\Enums\ConversionRuleWriteValueSource;
use Revenexx\Enums\ConversionRulePatchEvent;
use Revenexx\Enums\ConversionRulePatchValueSource;

class AdsRules extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?ad_account_id=`, `?event=`, `?active=true`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $adAccountId
     * @param ?string $name
     * @param ?string $event
     * @param ?string $valueSource
     * @param ?string $externalConversionRef
     * @param ?string $consentPurpose
     * @param ?string $active
     * @throws RevenexxException
     * @return array
     */
    public function adsRulesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $adAccountId = null, ?string $name = null, ?string $event = null, ?string $valueSource = null, ?string $externalConversionRef = null, ?string $consentPurpose = null, ?string $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/conversion-rules'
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
        if (!is_null($adAccountId)) {
            Client::appendQuery($apiQuery, 'ad_account_id', $adAccountId, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($event)) {
            Client::appendQuery($apiQuery, 'event', $event, 'form', true, false);
        }
        if (!is_null($valueSource)) {
            Client::appendQuery($apiQuery, 'value_source', $valueSource, 'form', true, false);
        }
        if (!is_null($externalConversionRef)) {
            Client::appendQuery($apiQuery, 'external_conversion_ref', $externalConversionRef, 'form', true, false);
        }
        if (!is_null($consentPurpose)) {
            Client::appendQuery($apiQuery, 'consent_purpose', $consentPurpose, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Adds a rule that reports one kind of event to one ad account.
     * `ad_account_id`, `name` and `event` are required. `value_source` defaults
     * to `order_net`, `consent_purpose` to the tenant setting, and the rule
     * starts active. A `fixed` value needs a `fixed_value` above 0 (400), and an
     * account in the trash is refused with 409 `in_trash`.
     *
     * @param string $adAccountId
     * @param ConversionRuleWriteEvent $event
     * @param string $name
     * @param ?bool $active
     * @param ?string $consentPurpose
     * @param string|\Revenexx\Omitted|null $externalConversionRef
     * @param float|\Revenexx\Omitted|null $fixedValue
     * @param ?mixed $metadata
     * @param ?ConversionRuleWriteValueSource $valueSource
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsRulesCreate(string $adAccountId, ConversionRuleWriteEvent $event, string $name, ?bool $active = null, ?string $consentPurpose = null, string|\Revenexx\Omitted|null $externalConversionRef = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $fixedValue = \Revenexx\Omitted::Value, mixed $metadata = null, ?ConversionRuleWriteValueSource $valueSource = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/conversion-rules'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['ad_account_id'] = $adAccountId;
        if (!is_null($consentPurpose)) {
            $apiParams['consent_purpose'] = $consentPurpose;
        }
        $apiParams['event'] = $event;
        if ($externalConversionRef !== \Revenexx\Omitted::Value) {
            $apiParams['external_conversion_ref'] = $externalConversionRef;
        }
        if ($fixedValue !== \Revenexx\Omitted::Value) {
            $apiParams['fixed_value'] = $fixedValue;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($valueSource)) {
            $apiParams['value_source'] = $valueSource;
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
     * Removes a rule for good. A rule that has recorded a conversion, sent or
     * not, is refused with 409 `rule_in_use`; set `active: false` to switch it
     * off instead.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsRulesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/conversion-rules/{id}'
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
     * Returns one conversion rule. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function adsRulesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/conversion-rules/{id}'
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
     * Changes the fields the body names; the resulting rule is checked like a new
     * one. Another `ad_account_id` is refused with 400 `rule_fixed`, and an empty
     * `consent_purpose` with 400. Conversions already recorded keep their value
     * and state. A rule of an account in the trash is refused with 409
     * `in_trash`.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $adAccountId
     * @param ?string $consentPurpose
     * @param ?ConversionRulePatchEvent $event
     * @param string|\Revenexx\Omitted|null $externalConversionRef
     * @param float|\Revenexx\Omitted|null $fixedValue
     * @param ?mixed $metadata
     * @param ?string $name
     * @param ?ConversionRulePatchValueSource $valueSource
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsRulesUpdate(string $id, ?bool $active = null, ?string $adAccountId = null, ?string $consentPurpose = null, ?ConversionRulePatchEvent $event = null, string|\Revenexx\Omitted|null $externalConversionRef = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $fixedValue = \Revenexx\Omitted::Value, mixed $metadata = null, ?string $name = null, ?ConversionRulePatchValueSource $valueSource = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/conversion-rules/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($adAccountId)) {
            $apiParams['ad_account_id'] = $adAccountId;
        }
        if (!is_null($consentPurpose)) {
            $apiParams['consent_purpose'] = $consentPurpose;
        }
        if (!is_null($event)) {
            $apiParams['event'] = $event;
        }
        if ($externalConversionRef !== \Revenexx\Omitted::Value) {
            $apiParams['external_conversion_ref'] = $externalConversionRef;
        }
        if ($fixedValue !== \Revenexx\Omitted::Value) {
            $apiParams['fixed_value'] = $fixedValue;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($valueSource)) {
            $apiParams['value_source'] = $valueSource;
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
}
