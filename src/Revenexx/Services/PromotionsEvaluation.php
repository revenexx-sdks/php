<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class PromotionsEvaluation extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A different question from what a cart is owed: a shop that can only answer
     * the second can only tell a buyer about a discount after they have earned
     * it. With a cart, each promotion states how far away it is — "12 euro
     * more" is the sentence that raises an order value. A promotion needing a
     * code is listed as needing one, and no code appears in the answer.
     *
     * @param string $currency
     * @param ?string $channel
     * @param ?string $contactId
     * @param ?int $itemCount
     * @param ?array $lines
     * @param ?string $market
     * @param ?string $organizationId
     * @param ?float $paymentFee
     * @param ?int $precision
     * @param ?string $rounding
     * @param ?float $shipping
     * @param ?float $subtotal
     * @param ?bool $taxIncluded
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEvaluationAvailable(string $currency, ?string $channel = null, ?string $contactId = null, ?int $itemCount = null, ?array $lines = null, ?string $market = null, ?string $organizationId = null, ?float $paymentFee = null, ?int $precision = null, ?string $rounding = null, ?float $shipping = null, ?float $subtotal = null, ?bool $taxIncluded = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/available'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($channel)) {
            $apiParams['channel'] = $channel;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        $apiParams['currency'] = $currency;
        if (!is_null($itemCount)) {
            $apiParams['item_count'] = $itemCount;
        }
        if (!is_null($lines)) {
            $apiParams['lines'] = $lines;
        }
        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($paymentFee)) {
            $apiParams['payment_fee'] = $paymentFee;
        }
        if (!is_null($precision)) {
            $apiParams['precision'] = $precision;
        }
        if (!is_null($rounding)) {
            $apiParams['rounding'] = $rounding;
        }
        if (!is_null($shipping)) {
            $apiParams['shipping'] = $shipping;
        }
        if (!is_null($subtotal)) {
            $apiParams['subtotal'] = $subtotal;
        }
        if (!is_null($taxIncluded)) {
            $apiParams['tax_included'] = $taxIncluded;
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
     * A landing page shows an offer before a buyer has added anything, and should
     * not have to invent a cart to find out whether it is still live. The answer
     * never says WHO a code belongs to — the address is reachable by anyone who
     * can guess a code, and one that answered with a customer name would be a
     * data leak with a search box.
     *
     * @param string $code
     * @param ?string $contactId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEvaluationCheckCode(string $code, ?string $contactId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/codes/check'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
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
     * THE promotion call, and the designated override point. A priced cart goes
     * in; a list of attributed effects comes out, each naming the promotion
     * behind it and the amount it takes off. It writes nothing, so a storefront
     * may call it on every keystroke, and it prices nothing, so a line with no
     * resolved unit price is refused rather than guessed at. Promotions that
     * matched and lost are named with the reason, unless the tenant switched
     * disclosure off. The answer carries the policy it was computed under, so a
     * discount can be re-derived from its own payload.
     *
     * @param string $currency
     * @param ?string $channel
     * @param ?array $codes
     * @param ?string $contactId
     * @param ?int $itemCount
     * @param ?array $lines
     * @param ?string $market
     * @param ?string $organizationId
     * @param ?float $paymentFee
     * @param ?int $precision
     * @param ?array $previewPromotionIds
     * @param ?string $rounding
     * @param ?float $shipping
     * @param ?float $subtotal
     * @param ?bool $taxIncluded
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEvaluationEvaluate(string $currency, ?string $channel = null, ?array $codes = null, ?string $contactId = null, ?int $itemCount = null, ?array $lines = null, ?string $market = null, ?string $organizationId = null, ?float $paymentFee = null, ?int $precision = null, ?array $previewPromotionIds = null, ?string $rounding = null, ?float $shipping = null, ?float $subtotal = null, ?bool $taxIncluded = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/evaluate'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($channel)) {
            $apiParams['channel'] = $channel;
        }
        if (!is_null($codes)) {
            $apiParams['codes'] = $codes;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        $apiParams['currency'] = $currency;
        if (!is_null($itemCount)) {
            $apiParams['item_count'] = $itemCount;
        }
        if (!is_null($lines)) {
            $apiParams['lines'] = $lines;
        }
        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($paymentFee)) {
            $apiParams['payment_fee'] = $paymentFee;
        }
        if (!is_null($precision)) {
            $apiParams['precision'] = $precision;
        }
        if (!is_null($previewPromotionIds)) {
            $apiParams['preview_promotion_ids'] = $previewPromotionIds;
        }
        if (!is_null($rounding)) {
            $apiParams['rounding'] = $rounding;
        }
        if (!is_null($shipping)) {
            $apiParams['shipping'] = $shipping;
        }
        if (!is_null($subtotal)) {
            $apiParams['subtotal'] = $subtotal;
        }
        if (!is_null($taxIncluded)) {
            $apiParams['tax_included'] = $taxIncluded;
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
     * The read a product page, a listing tile and a cart line make: for each SKU
     * or product id, the promotions running now that mark it — by naming it, or
     * through an effect that selects it — with their label, name and end. Only
     * offers every shopper can get are named: a promotion that needs a code,
     * names a channel, segment, role or market, or asks about the buyer is left
     * out, because this answer is cached for the tenant, not the buyer. A "while
     * in stock" promotion leaves out a product inventories reports with nothing
     * available. Writes nothing and prices nothing; whether a promotion actually
     * reduces a price is `POST /promotions/evaluate`. Answered from the gateway
     * cache for up to five minutes.
     *
     * @param ?string $skus
     * @param ?string $productIds
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEvaluationProducts(?string $skus = null, ?string $productIds = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/products'
        );

        $apiQuery = [];
        if (!is_null($skus)) {
            Client::appendQuery($apiQuery, 'skus', $skus, 'form', true, false);
        }
        if (!is_null($productIds)) {
            Client::appendQuery($apiQuery, 'product_ids', $productIds, 'form', true, false);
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
     * The subjects a condition may ask about, the comparisons it may use, the
     * effect kinds and target scopes, the stacking modes, and the closed lists of
     * refusal, skip and release reasons. A caller building a form reads these
     * rather than hardcoding them.
     *
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEvaluationVocabularies(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/vocabularies'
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
     * Returns one closed list with its values in display order, each with a key,
     * a title, a description and a tone. An unknown name answers 404.
     *
     * @param string $name
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEvaluationVocabulary(string $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/promotions/vocabularies/{name}'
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
