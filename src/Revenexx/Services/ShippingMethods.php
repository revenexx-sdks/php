<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PricingType;
use Revenexx\Enums\ShippingMethodMatrixBasis;
use Revenexx\Enums\ShippingMethodPricingType;

class ShippingMethods extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filterable by exact column value — `?code=`, `?enabled=`,
     * `?pricing_type=`, `?carrier_id=`, `?carrier=` and `?tax_class=` are applied
     * as equalities and echoed back in `filter`. `?carrier_id=` and `?carrier=`
     * are the two halves of one question: the first finds the methods holding a
     * reference, the second the ones still resolving through the legacy code
     * text. A query key that names no column of this entity is SILENTLY IGNORED
     * — `?status=` on this route is the trap, since carriers have a status and
     * methods do not: the page comes back unfiltered, 200, with an empty
     * `filter`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $code
     * @param ?bool $enabled
     * @param ?PricingType $pricingType
     * @param ?string $carrierId
     * @param ?string $carrier
     * @param ?string $externalId
     * @param ?string $taxClass
     * @throws RevenexxException
     * @return array
     */
    public function shippingMethodsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $code = null, ?bool $enabled = null, ?PricingType $pricingType = null, ?string $carrierId = null, ?string $carrier = null, ?string $externalId = null, ?string $taxClass = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/shipping/methods'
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
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($enabled)) {
            Client::appendQuery($apiQuery, 'enabled', $enabled, 'form', true, false);
        }
        if (!is_null($pricingType)) {
            Client::appendQuery($apiQuery, 'pricing_type', $pricingType, 'form', true, false);
        }
        if (!is_null($carrierId)) {
            Client::appendQuery($apiQuery, 'carrier_id', $carrierId, 'form', true, false);
        }
        if (!is_null($carrier)) {
            Client::appendQuery($apiQuery, 'carrier', $carrier, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($taxClass)) {
            Client::appendQuery($apiQuery, 'tax_class', $taxClass, 'form', true, false);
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
     * A shipping method is the line a buyer picks in the checkout: a pricing
     * model ('fixed', 'free' or 'matrix'), the countries it may be offered into,
     * a free-above threshold, and the carrier it ships with. The method owns the
     * PRICE; the delivery promise — tracking template, cut-off, handling and
     * transit days — is inherited from the carrier wherever the method states
     * none of its own. A create cannot omit `code` and `name`; every other column
     * is optional or defaulted by the database. Two rows of this tenant may not
     * share `code` or `external_id` — that is the 409. The new method is quoted
     * by nobody until two further things are true: `enabled` defaults to FALSE,
     * and a 'matrix' method has no tiers yet — until POST or PUT …/tiers
     * gives it some it appears in `excluded` with 'matrix has no rate tiers
     * configured' rather than in the rates. `carrier_id` and the legacy `carrier`
     * code are both accepted and neither is verified against the carrier table
     * here: an unmatched code is a plain carrier name on the rate, not an error.
     *
     * @param string $code
     * @param string $name
     * @param ?string $carrier
     * @param ?string $carrierId
     * @param ?array $checkoutNotes
     * @param ?array $countries
     * @param ?string $currency
     * @param ?string $description
     * @param ?bool $enabled
     * @param ?int $etaDaysMax
     * @param ?int $etaDaysMin
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?float $freeAbove
     * @param ?array $labels
     * @param ?string $matrixAttribute
     * @param ?ShippingMethodMatrixBasis $matrixBasis
     * @param ?array $metadata
     * @param ?int $position
     * @param ?float $price
     * @param ?ShippingMethodPricingType $pricingType
     * @param ?float $quoteAbove
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $taxClass
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingMethodsCreate(string $code, string $name, ?string $carrier = null, ?string $carrierId = null, ?array $checkoutNotes = null, ?array $countries = null, ?string $currency = null, ?string $description = null, ?bool $enabled = null, ?int $etaDaysMax = null, ?int $etaDaysMin = null, ?string $externalId = null, ?array $externalRefs = null, ?float $freeAbove = null, ?array $labels = null, ?string $matrixAttribute = null, ?ShippingMethodMatrixBasis $matrixBasis = null, ?array $metadata = null, ?int $position = null, ?float $price = null, ?ShippingMethodPricingType $pricingType = null, ?float $quoteAbove = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $taxClass = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/shipping/methods'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['carrier'] = $carrier;
        $apiParams['carrier_id'] = $carrierId;
        $apiParams['checkout_notes'] = $checkoutNotes;
        $apiParams['code'] = $code;
        $apiParams['countries'] = $countries;

        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        $apiParams['description'] = $description;

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        $apiParams['eta_days_max'] = $etaDaysMax;
        $apiParams['eta_days_min'] = $etaDaysMin;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;
        $apiParams['free_above'] = $freeAbove;
        $apiParams['labels'] = $labels;
        $apiParams['matrix_attribute'] = $matrixAttribute;
        $apiParams['matrix_basis'] = $matrixBasis;
        $apiParams['metadata'] = $metadata;
        $apiParams['name'] = $name;

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }

        if (!is_null($price)) {
            $apiParams['price'] = $price;
        }

        if (!is_null($pricingType)) {
            $apiParams['pricing_type'] = $pricingType;
        }
        $apiParams['quote_above'] = $quoteAbove;
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;
        $apiParams['tax_class'] = $taxClass;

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
     * Runs the carrier seed first, then creates any missing method: the three
     * lines a shop is expected to offer — standard, express and pickup. The app
     * runs this itself on `app.installed`, so a fresh install already has them;
     * calling it by hand afterwards is how a tenant that deleted one gets it
     * back, and calling it twice costs nothing, because it reconciles rather than
     * seeds. The seeded methods deliberately name no carrier: which carrier
     * carries the standard method is a contract, not a default, and a method that
     * says 'dhl' resolves to the seeded DHL row anyway.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingMethodsDefaults(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/shipping/methods/defaults'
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
     * Deleting one takes every `shipping_rate_tiers` row that points at it with
     * it — the foreign keys decide that, not this route. So the whole rate
     * matrix goes with the method, which is also why this never answers a
     * conflict and why there is no way to recover the table afterwards — for a
     * method a checkout may still be holding in a session, `enabled: false` is
     * the safer edit.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingMethodsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/shipping/methods/{id}'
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
     * A shipping method is the line a buyer picks in the checkout: a pricing
     * model ('fixed', 'free' or 'matrix'), the countries it may be offered into,
     * a free-above threshold, and the carrier it ships with. The method owns the
     * PRICE; the delivery promise — tracking template, cut-off, handling and
     * transit days — is inherited from the carrier wherever the method states
     * none of its own. This is the CONFIGURATION of one, by row id — not what a
     * buyer would be charged. A matrix method's prices are not in here at all:
     * they are its rate tiers, GET /shipping/methods/{method_id}/tiers, and the
     * price for a given basket is POST /shipping/rates, which is the only place
     * free-above thresholds, country restrictions, the carrier's reach and tax
     * are applied. A checkout that reads `price` off this row prices a matrix
     * method at 0.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function shippingMethodsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/shipping/methods/{id}'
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
     * A shipping method is the line a buyer picks in the checkout: a pricing
     * model ('fixed', 'free' or 'matrix'), the countries it may be offered into,
     * a free-above threshold, and the carrier it ships with. The method owns the
     * PRICE; the delivery promise — tracking template, cut-off, handling and
     * transit days — is inherited from the carrier wherever the method states
     * none of its own. A partial update — send only what changes, whether that
     * is taking the method in or out of the checkout, its pricing, the countries
     * it is restricted to or the delivery estimate it states of its own; a
     * payload carrying no column at all is refused rather than answering a row it
     * did not touch. Flipping `enabled` is what puts the method in front of a
     * buyer or takes it away, and a disabled method is reported in the rate
     * answer's `excluded` rather than hidden. Changing `pricing_type` away from
     * 'matrix' does NOT delete the tier table — it stops being read, and
     * changing back reinstates the old prices, so a method switched to 'fixed'
     * and back quotes what it quoted before. Two rows of this tenant may not
     * share `code` or `external_id` — that is the 409.
     *
     * @param string $id
     * @param ?string $carrier
     * @param ?string $carrierId
     * @param ?array $checkoutNotes
     * @param ?string $code
     * @param ?array $countries
     * @param ?string $currency
     * @param ?string $description
     * @param ?bool $enabled
     * @param ?int $etaDaysMax
     * @param ?int $etaDaysMin
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?float $freeAbove
     * @param ?array $labels
     * @param ?string $matrixAttribute
     * @param ?ShippingMethodMatrixBasis $matrixBasis
     * @param ?array $metadata
     * @param ?string $name
     * @param ?int $position
     * @param ?float $price
     * @param ?ShippingMethodPricingType $pricingType
     * @param ?float $quoteAbove
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $taxClass
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingMethodsUpdate(string $id, ?string $carrier = null, ?string $carrierId = null, ?array $checkoutNotes = null, ?string $code = null, ?array $countries = null, ?string $currency = null, ?string $description = null, ?bool $enabled = null, ?int $etaDaysMax = null, ?int $etaDaysMin = null, ?string $externalId = null, ?array $externalRefs = null, ?float $freeAbove = null, ?array $labels = null, ?string $matrixAttribute = null, ?ShippingMethodMatrixBasis $matrixBasis = null, ?array $metadata = null, ?string $name = null, ?int $position = null, ?float $price = null, ?ShippingMethodPricingType $pricingType = null, ?float $quoteAbove = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $taxClass = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/shipping/methods/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['carrier'] = $carrier;
        $apiParams['carrier_id'] = $carrierId;
        $apiParams['checkout_notes'] = $checkoutNotes;

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        $apiParams['countries'] = $countries;

        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        $apiParams['description'] = $description;

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        $apiParams['eta_days_max'] = $etaDaysMax;
        $apiParams['eta_days_min'] = $etaDaysMin;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;
        $apiParams['free_above'] = $freeAbove;
        $apiParams['labels'] = $labels;
        $apiParams['matrix_attribute'] = $matrixAttribute;
        $apiParams['matrix_basis'] = $matrixBasis;
        $apiParams['metadata'] = $metadata;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }

        if (!is_null($price)) {
            $apiParams['price'] = $price;
        }

        if (!is_null($pricingType)) {
            $apiParams['pricing_type'] = $pricingType;
        }
        $apiParams['quote_above'] = $quoteAbove;
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;
        $apiParams['tax_class'] = $taxClass;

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
     * The rate matrix of one method — every `from_value` threshold with the
     * price charged at or above it. Like every list here it is sorted only when
     * asked: send `order=from_value.asc` for the lowest threshold first; without
     * `order` the rows come in no promised order. Filterable by `?from_value=`
     * — the unique index is (tenant_id, method_id, from_value), so that
     * addresses one row of the matrix by the threshold it prices rather than by
     * an id a bulk replace has already discarded. The applied filters are echoed
     * in `filter`, which always carries the `method_id` taken from the path.
     *
     * @param string $methodId
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?float $fromValue
     * @throws RevenexxException
     * @return array
     */
    public function shippingTiersList(string $methodId, ?int $limit = null, ?int $offset = null, ?string $order = null, ?float $fromValue = null): array
    {
        $apiPath = str_replace(
            ['{method_id}'],
            [\rawurlencode(Client::simpleValue($methodId, false, false))],
            '/v1/shipping/methods/{method_id}/tiers'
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
        if (!is_null($fromValue)) {
            Client::appendQuery($apiQuery, 'from_value', $fromValue, 'form', true, false);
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
     * A rate tier is one row of a matrix method's price table: a `from_value`
     * threshold and the price charged at or above it. The bound is INCLUSIVE and
     * the winning tier is the one with the highest `from_value` at or below the
     * measured value, so a measure of exactly 10 is priced by the tier at 10.
     * What the number measures is the method's `matrix_basis` — kilograms in
     * the market's own weight unit, items, money in the method's currency, or a
     * named attribute — and the last tier has no upper bound. This adds ONE row
     * to the table of the method in the path, leaving the rest alone — the edit
     * for a merchant who has added a heavier bracket. To lay a whole table down
     * at once use PUT …/tiers (set semantics) or POST …/tiers/ladder (evenly
     * stepped), and note that both of those DISCARD the ids of the rows they
     * replace. Two rows of this tenant may not share the combination of
     * `method_id` + `from_value` — that is the 409. `method_id` is taken from
     * the path on every write, so a body naming a different method is ignored
     * rather than obeyed.
     *
     * @param string $methodId
     * @param ?float $fromValue
     * @param ?int $position
     * @param ?float $price
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingTiersCreate(string $methodId, ?float $fromValue = null, ?int $position = null, ?float $price = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{method_id}'],
            [\rawurlencode(Client::simpleValue($methodId, false, false))],
            '/v1/shipping/methods/{method_id}/tiers'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($fromValue)) {
            $apiParams['from_value'] = $fromValue;
        }

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }

        if (!is_null($price)) {
            $apiParams['price'] = $price;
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
     * The write behind a table editor: a merchant edits the whole matrix on
     * screen and saves it in one call, rather than diffing it into a row added
     * here and a row deleted there. Set semantics, and it replaces EVERY tier the
     * method had: the tiers this method has afterwards are exactly the ones
     * handed in, positions derived from the array order. An empty `tiers` array
     * clears the table — and a matrix method with no tiers quotes nothing, with
     * a reason.
     *
     * @param string $methodId
     * @param array $tiers
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingTiersReplace(string $methodId, array $tiers, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{method_id}'],
            [\rawurlencode(Client::simpleValue($methodId, false, false))],
            '/v1/shipping/methods/{method_id}/tiers'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['tiers'] = $tiers;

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
     * The tier table a merchant describes in words — "0 to 30 kg, every 5 kg,
     * €4.90 plus €2 a step" — without typing every row. Replaces the
     * method's tiers by default (set replace=false to append).
     *
     * @param string $methodId
     * @param float $basePrice
     * @param float $step
     * @param float $toValue
     * @param ?float $fromValue
     * @param ?bool $replace
     * @param ?float $stepPrice
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingTiersLadder(string $methodId, float $basePrice, float $step, float $toValue, ?float $fromValue = null, ?bool $replace = null, ?float $stepPrice = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{method_id}'],
            [\rawurlencode(Client::simpleValue($methodId, false, false))],
            '/v1/shipping/methods/{method_id}/tiers/ladder'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['base_price'] = $basePrice;
        $apiParams['from_value'] = $fromValue;
        $apiParams['replace'] = $replace;
        $apiParams['step'] = $step;
        $apiParams['step_price'] = $stepPrice;
        $apiParams['to_value'] = $toValue;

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
     * A rate tier is one row of a matrix method's price table: a `from_value`
     * threshold and the price charged at or above it. The bound is INCLUSIVE and
     * the winning tier is the one with the highest `from_value` at or below the
     * measured value, so a measure of exactly 10 is priced by the tier at 10.
     * What the number measures is the method's `matrix_basis` — kilograms in
     * the market's own weight unit, items, money in the method's currency, or a
     * named attribute — and the last tier has no upper bound. Removing a tier
     * in the MIDDLE of a table is harmless — the measures it used to cover fall
     * to the highest remaining threshold below them. Removing the LOWEST one is
     * not: a measure under the new lowest threshold matches no tier at all, and
     * the method is then left out of POST /shipping/rates with 'no tier covers
     * measure …' instead of being quoted at 0, so an entire band of baskets
     * silently stops being offered this method. Deleting the last tier takes the
     * method out of the checkout altogether. Rebuilding the table wholesale is
     * PUT …/tiers or POST …/tiers/ladder; deleting the method deletes its
     * tiers on its own.
     *
     * @param string $methodId
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingTiersDelete(string $methodId, string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{method_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($methodId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/shipping/methods/{method_id}/tiers/{id}'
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
     * A rate tier is one row of a matrix method's price table: a `from_value`
     * threshold and the price charged at or above it. The bound is INCLUSIVE and
     * the winning tier is the one with the highest `from_value` at or below the
     * measured value, so a measure of exactly 10 is priced by the tier at 10.
     * What the number measures is the method's `matrix_basis` — kilograms in
     * the market's own weight unit, items, money in the method's currency, or a
     * named attribute — and the last tier has no upper bound. This reads one
     * row of that table by id, under the method that owns it; a tier id belonging
     * to another method is a 404 rather than somebody else's price. A tier id is
     * not durable: PUT …/tiers and POST …/tiers/ladder replace the table by
     * deleting and recreating it, so an id read before either of them names
     * nothing afterwards. Where a caller wants a stable handle, address the row
     * by what it MEANS — GET …/tiers?from_value=… — since (method_id,
     * from_value) is unique.
     *
     * @param string $methodId
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function shippingTiersGet(string $methodId, string $id): array
    {
        $apiPath = str_replace(
            ['{method_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($methodId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/shipping/methods/{method_id}/tiers/{id}'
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
     * A tier id is not stable across a bulk edit: `PUT …/tiers` and `POST
     * …/tiers/ladder` replace the table by deleting and recreating it, so an id
     * read before either of them is gone afterwards.
     *
     * @param string $methodId
     * @param string $id
     * @param ?float $fromValue
     * @param ?int $position
     * @param ?float $price
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingTiersUpdate(string $methodId, string $id, ?float $fromValue = null, ?int $position = null, ?float $price = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{method_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($methodId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/shipping/methods/{method_id}/tiers/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($fromValue)) {
            $apiParams['from_value'] = $fromValue;
        }

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }

        if (!is_null($price)) {
            $apiParams['price'] = $price;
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
     * The question a checkout asks, and the only route that answers a PRICE. Hand
     * in the buyer context — the destination country, the order value, and
     * whatever the matrix methods measure: a weight, a quantity or a named
     * product attribute — and this comes back with the methods that may be
     * offered and what each of them costs, free-above thresholds, country
     * restrictions, the carrier's delivery promise and tax already applied. A
     * method that does not apply is never an error: it moves to `excluded` with a
     * reason. So is a tax rate that cannot be resolved — `tax.resolved: false`
     * means the rates are UNKNOWN, not untaxed.
     *
     * @param ?string $at
     * @param ?array $attributes
     * @param ?string $country
     * @param ?string $currency
     * @param ?string $marketId
     * @param ?float $orderValue
     * @param ?float $orderValueGross
     * @param ?float $orderValueNet
     * @param ?float $quantity
     * @param ?float $weight
     * @param ?string $weightUnit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingRates(?string $at = null, ?array $attributes = null, ?string $country = null, ?string $currency = null, ?string $marketId = null, ?float $orderValue = null, ?float $orderValueGross = null, ?float $orderValueNet = null, ?float $quantity = null, ?float $weight = null, ?string $weightUnit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/shipping/rates'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['at'] = $at;
        $apiParams['attributes'] = $attributes;
        $apiParams['country'] = $country;
        $apiParams['currency'] = $currency;
        $apiParams['market_id'] = $marketId;
        $apiParams['order_value'] = $orderValue;
        $apiParams['order_value_gross'] = $orderValueGross;
        $apiParams['order_value_net'] = $orderValueNet;
        $apiParams['quantity'] = $quantity;
        $apiParams['weight'] = $weight;
        $apiParams['weight_unit'] = $weightUnit;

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
     * markets.tax_classes is the source of record for the rate and this app
     * points at it by CODE from two places: a method's own tax_class and the
     * tenant's shipping_tax_class fallback. Neither is a foreign key and neither
     * could be — a cross-app FK is what ADR-0055 forbids — so integrity is a
     * question one app asks the other, and this is the answering half. It is
     * asked before a destructive edit: markets calls it when an operator tries to
     * delete a tax class, and a count above zero is what stops the delete rather
     * than leaving these methods pointing at a code nobody serves. A tax class is
     * unique per market, so 'reduced' may exist in several: the caller names the
     * class's market in `x-revenexx-market`, and only the methods visible in that
     * market count — the ones assigned to it plus the unassigned ones, which
     * are offered in every market and so price through its class too. Without the
     * header every method of the tenant counts. Reports at most 500 methods and
     * names the first 20. Every code answers, used or not — a code nobody
     * points at is `in_use: false`, never a 404.
     *
     * @param string $code
     * @throws RevenexxException
     * @return array
     */
    public function shippingTaxClassesUsage(string $code): array
    {
        $apiPath = str_replace(
            ['{code}'],
            [\rawurlencode(Client::simpleValue($code, false, false))],
            '/v1/shipping/tax-classes/{code}/usage'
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
