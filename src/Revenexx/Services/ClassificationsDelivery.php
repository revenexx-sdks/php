<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class ClassificationsDelivery extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Up to 200 products into one target (`target: null` = the tenant's default,
     * the settings `delivery_system` and `delivery_release`). Per product, in the
     * order asked: rule 1 `exact` — it carries a class in exactly that system
     * and release; rules 2 and 3 `derived` — a class of the same system in
     * another release, or of another system, translated (`via: own_mapping`, the
     * tenant's own mappings, which come first; `via: official`, the standard's
     * mapping table between the two releases, read from the classification
     * service); rule 4 `gap` — nothing translates, `class` is null. A code that
     * maps to several is delivered only where the standard marks its primary
     * successor, or the tenant's own mappings leave one target (one, or one
     * `exact` among several); nothing is guessed. `from` names the classification
     * it was derived from. With `features: true`, the product's values of the
     * classification attributes of the source system: `value` is the select code
     * (a list for several), the amount, `{min,max}`, true/false or the text;
     * `unit` the unit code; each feature and select value translated where a
     * mapping gives it, else that feature is a `gap` with no value. A value the
     * products app kept as free text or of the wrong kind is a gap. `name` and
     * `value_name` are in the language of `locale`. With no target and no
     * default, every product is a gap and `target` is null. Reads only, as the
     * caller.
     *
     * @param array $productIds
     * @param ?bool $features
     * @param string|\Revenexx\Omitted|null $locale
     * @param array|\Revenexx\Omitted|null $target
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsDeliveryDeliver(array $productIds, ?bool $features = null, string|\Revenexx\Omitted|null $locale = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $target = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/deliver'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($features)) {
            $apiParams['features'] = $features;
        }
        if ($locale !== \Revenexx\Omitted::Value) {
            $apiParams['locale'] = $locale;
        }
        $apiParams['product_ids'] = $productIds;
        if ($target !== \Revenexx\Omitted::Value) {
            $apiParams['target'] = $target;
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
     * The system and release products are delivered in when a receiver names none
     * (decision E42): the settings `delivery_system` and `delivery_release` of
     * this app, null until both are set.
     *
     * @throws RevenexxException
     * @return array
     */
    public function classificationsDeliveryDefault(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/delivery-default'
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
