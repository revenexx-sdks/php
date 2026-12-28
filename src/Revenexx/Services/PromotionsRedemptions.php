<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PromotionReleaseRequestReason;

class PromotionsRedemptions extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The order is what survives the cart, so this is where a redemption stops
     * pointing at something temporary. Idempotent on the order: a checkout
     * retries a call it did not see answered, and a second commitment would count
     * the budget twice for one sale. A caller with no prior hold may commit
     * directly, which is what a back-office or an imported order needs.
     *
     * @param string $orderId
     * @param ?string $cartId
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?string $market
     * @param ?string $orderNumber
     * @param ?float $orderValue
     * @param ?string $organizationId
     * @param ?array $promotions
     * @param ?string $redeemedBy
     * @param ?array $terms
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsRedemptionsCommit(string $orderId, ?string $cartId = null, ?string $contactId = null, ?string $currency = null, ?string $market = null, ?string $orderNumber = null, ?float $orderValue = null, ?string $organizationId = null, ?array $promotions = null, ?string $redeemedBy = null, ?array $terms = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/commit'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($cartId)) {
            $apiParams['cart_id'] = $cartId;
        }
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }
        $apiParams['order_id'] = $orderId;
        if (!is_null($orderNumber)) {
            $apiParams['order_number'] = $orderNumber;
        }
        if (!is_null($orderValue)) {
            $apiParams['order_value'] = $orderValue;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($promotions)) {
            $apiParams['promotions'] = $promotions;
        }
        if (!is_null($redeemedBy)) {
            $apiParams['redeemed_by'] = $redeemedBy;
        }
        if (!is_null($terms)) {
            $apiParams['terms'] = $terms;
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
     * Housekeeping, and nothing depends on it: an expired hold stops counting
     * when the promotion is next looked at, whether or not this ever runs. It
     * publishes nothing, because an expiry is not a fact anybody wants mailed.
     * Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsRedemptionsSweep(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/holds/sweep'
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
     * The ledger. Every row is the outcome of a hold, a commitment, a release or
     * a return — a hand-written one would be a discount nobody gave, so this is
     * read-only. It is the row that answers why a past order was cheaper, for
     * support, for the margin report and for the export to a buying organisation.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $promotionId
     * @param ?string $voucherId
     * @param ?string $voucherCode
     * @param ?string $batchId
     * @param ?string $cartId
     * @param ?string $orderId
     * @param ?string $orderNumber
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $redeemedBy
     * @param ?string $state
     * @throws RevenexxException
     * @return array
     */
    public function promotionsRedemptionsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $promotionId = null, ?string $voucherId = null, ?string $voucherCode = null, ?string $batchId = null, ?string $cartId = null, ?string $orderId = null, ?string $orderNumber = null, ?string $contactId = null, ?string $organizationId = null, ?string $redeemedBy = null, ?string $state = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/redemptions'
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
        if (!is_null($promotionId)) {
            Client::appendQuery($apiQuery, 'promotion_id', $promotionId, 'form', true, false);
        }
        if (!is_null($voucherId)) {
            Client::appendQuery($apiQuery, 'voucher_id', $voucherId, 'form', true, false);
        }
        if (!is_null($voucherCode)) {
            Client::appendQuery($apiQuery, 'voucher_code', $voucherCode, 'form', true, false);
        }
        if (!is_null($batchId)) {
            Client::appendQuery($apiQuery, 'batch_id', $batchId, 'form', true, false);
        }
        if (!is_null($cartId)) {
            Client::appendQuery($apiQuery, 'cart_id', $cartId, 'form', true, false);
        }
        if (!is_null($orderId)) {
            Client::appendQuery($apiQuery, 'order_id', $orderId, 'form', true, false);
        }
        if (!is_null($orderNumber)) {
            Client::appendQuery($apiQuery, 'order_number', $orderNumber, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($redeemedBy)) {
            Client::appendQuery($apiQuery, 'redeemed_by', $redeemedBy, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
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
     * Returns one ledger entry: what a promotion gave on a cart or an order, and
     * its state. A hold past `expires_at` no longer counts, though it can still
     * read `reserved` until the sweep releases it. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsRedemptionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/redemptions/{id}'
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
     * Abandoned carts are the majority of carts, and a hold that never came back
     * would exhaust every campaign within a day. Releasing is not terminal: a
     * buyer returning to a recovered cart may hold again, which is the journey
     * every recovery mail is sent for.
     *
     * @param ?string $cartId
     * @param ?string $orderId
     * @param ?PromotionReleaseRequestReason $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsRedemptionsRelease(?string $cartId = null, ?string $orderId = null, ?PromotionReleaseRequestReason $reason = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/release'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($cartId)) {
            $apiParams['cart_id'] = $cartId;
        }
        if (!is_null($orderId)) {
            $apiParams['order_id'] = $orderId;
        }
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
     * A budget nobody holds is a budget every concurrent checkout is promised,
     * and the merchant pays the difference. The whole set is replaced rather than
     * added to, because a buyer edits a cart until the last moment. Naming
     * `from_cart_id` moves a hold instead of duplicating it, which is what a
     * merging cart needs.
     *
     * @param string $cartId
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?string $fromCartId
     * @param ?string $organizationId
     * @param ?array $promotions
     * @param ?string $redeemedBy
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsRedemptionsReserve(string $cartId, ?string $contactId = null, ?string $currency = null, ?string $fromCartId = null, ?string $organizationId = null, ?array $promotions = null, ?string $redeemedBy = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/reserve'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['cart_id'] = $cartId;
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($fromCartId)) {
            $apiParams['from_cart_id'] = $fromCartId;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($promotions)) {
            $apiParams['promotions'] = $promotions;
        }
        if (!is_null($redeemedBy)) {
            $apiParams['redeemed_by'] = $redeemedBy;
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
     * A returned line gives back the discount recorded against it, and nothing
     * else moves — unless the promotion re-decides, which is a merchant choice
     * and not an algorithm. Idempotent on the return reference: order management
     * retries, and a return credited twice hands a budget back money it never
     * spent.
     *
     * @param string $orderId
     * @param ?bool $all
     * @param ?array $lines
     * @param ?array $remainingAmounts
     * @param ?array $remainingLines
     * @param ?string $returnRef
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsRedemptionsReturns(string $orderId, ?bool $all = null, ?array $lines = null, ?array $remainingAmounts = null, ?array $remainingLines = null, ?string $returnRef = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/returns'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($all)) {
            $apiParams['all'] = $all;
        }
        if (!is_null($lines)) {
            $apiParams['lines'] = $lines;
        }
        $apiParams['order_id'] = $orderId;
        if (!is_null($remainingAmounts)) {
            $apiParams['remaining_amounts'] = $remainingAmounts;
        }
        if (!is_null($remainingLines)) {
            $apiParams['remaining_lines'] = $remainingLines;
        }
        if (!is_null($returnRef)) {
            $apiParams['return_ref'] = $returnRef;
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
     * The goods value (`order_value`) of the orders at least one promotion was
     * redeemed in, each order counted ONCE however many promotions it had —
     * unlike `consumed_revenue`, which counts an order with two promotions for
     * each. Read from the redemptions that stand: an order cancelled, or returned
     * in full for every promotion it had, no longer counts; an order committed
     * without a value adds nothing. Per currency, because two markets' orders do
     * not add up; `revenue` and `currency` are the currency with the most
     * revenue. The Cockpit tile on the promotion list sums the same figure
     * (`order_revenue` on the redemptions).
     *
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function promotionsRedemptionsRevenue(?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/revenue'
        );

        $apiQuery = [];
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
