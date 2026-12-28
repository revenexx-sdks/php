<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\OrderStatus;
use Revenexx\Enums\OrderPaymentStatus;
use Revenexx\Enums\OrderFulfillmentStatus;
use Revenexx\Enums\OrderCancellationKind;
use Revenexx\Enums\OrderCheckoutStep;
use Revenexx\Enums\OrderVocabularyTone;
use Revenexx\Enums\OrderReturnStatus;
use Revenexx\Enums\OrderReturnRefundMode;
use Revenexx\Enums\OrdersVocabulariesGetName;
use Revenexx\Enums\OrderCommentVisibility;
use Revenexx\Enums\OrderReturnSettlement;
use Revenexx\Enums\OrderReturnRefusal;

class Orders extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The route behind every order overview: the open orders of one customer,
     * everything on hold, everything a market placed last week, or the one order
     * somebody is quoting a number for (?number=ORD-000123 — the number is not
     * the id, and this is how one becomes the other). The order LIST: the order
     * rows without their positions, shipments, returns or cancellations — read
     * GET /orders/{id} for the aggregate of one. Every parameter below is an
     * exact match on the column it names, and combining them is an AND. Two kinds
     * of key are not offered: one that names NO column is not a filter — the
     * SDK release after app-sdks#30 answers it 400 unknown_filter, and until then
     * a mistyped ?stauts=placed is dropped and answers the whole list (compare
     * the 'filter' echo against what you sent) — and the jsonb columns buyer,
     * billing_address, shipping_address, payment, shipping, user_data and
     * metadata reach the database as a text comparison and answer 400
     * invalid_value for anything that is not a whole JSON document. A SALES USER
     * (a caller the rep portal or the Sales Companion asserts) is answered only
     * the orders of the organizations in the data scope of revenexx.orders.read,
     * as the gateway states it — their own customers, their team's or all: any
     * other order is absent from a list and its total, and a 404 at its address.
     *
     * @param ?string $id
     * @param ?string $number
     * @param ?string $customerOrderNumber
     * @param ?string $externalRef
     * @param ?string $acknowledgedAt
     * @param ?string $cartId
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $channelId
     * @param ?string $currency
     * @param ?OrderStatus $status
     * @param ?OrderPaymentStatus $paymentStatus
     * @param ?OrderFulfillmentStatus $fulfillmentStatus
     * @param ?bool $onHold
     * @param ?string $holdReason
     * @param ?int $itemCount
     * @param ?int $lineCount
     * @param ?float $subtotal
     * @param ?float $discountTotal
     * @param ?float $shippingTotal
     * @param ?float $shippingTaxRate
     * @param ?float $shippingTaxAmount
     * @param ?float $paymentFeeAmount
     * @param ?float $paymentFeeTaxRate
     * @param ?float $paymentFeeTaxAmount
     * @param ?float $taxTotal
     * @param ?float $grandTotal
     * @param ?string $placedAt
     * @param ?string $placedOn
     * @param ?string $completedAt
     * @param ?string $cancelledAt
     * @param ?OrderCancellationKind $cancellationKind
     * @param ?string $cancelledBy
     * @param ?string $cancellationReason
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $requestedDeliveryDate
     * @param ?string $utmCampaign
     * @param ?string $campaignRef
     * @param ?string $placedByRep
     * @param ?string $placedByRepName
     * @param ?string $placedByRepExternalId
     * @param ?string $importedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?float $surchargeTotal
     * @param ?float $surchargeTaxAmount
     * @param ?float $chargeTotal
     * @param ?float $chargeTaxAmount
     * @param ?float $chargeShownTotal
     * @param ?string $checkoutKey
     * @param ?OrderCheckoutStep $checkoutStep
     * @param ?string $checkoutStepAt
     * @throws RevenexxException
     * @return array
     */
    public function ordersList(?string $id = null, ?string $number = null, ?string $customerOrderNumber = null, ?string $externalRef = null, ?string $acknowledgedAt = null, ?string $cartId = null, ?string $contactId = null, ?string $organizationId = null, ?string $channelId = null, ?string $currency = null, ?OrderStatus $status = null, ?OrderPaymentStatus $paymentStatus = null, ?OrderFulfillmentStatus $fulfillmentStatus = null, ?bool $onHold = null, ?string $holdReason = null, ?int $itemCount = null, ?int $lineCount = null, ?float $subtotal = null, ?float $discountTotal = null, ?float $shippingTotal = null, ?float $shippingTaxRate = null, ?float $shippingTaxAmount = null, ?float $paymentFeeAmount = null, ?float $paymentFeeTaxRate = null, ?float $paymentFeeTaxAmount = null, ?float $taxTotal = null, ?float $grandTotal = null, ?string $placedAt = null, ?string $placedOn = null, ?string $completedAt = null, ?string $cancelledAt = null, ?OrderCancellationKind $cancellationKind = null, ?string $cancelledBy = null, ?string $cancellationReason = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $requestedDeliveryDate = null, ?string $utmCampaign = null, ?string $campaignRef = null, ?string $placedByRep = null, ?string $placedByRepName = null, ?string $placedByRepExternalId = null, ?string $importedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null, ?float $surchargeTotal = null, ?float $surchargeTaxAmount = null, ?float $chargeTotal = null, ?float $chargeTaxAmount = null, ?float $chargeShownTotal = null, ?string $checkoutKey = null, ?OrderCheckoutStep $checkoutStep = null, ?string $checkoutStepAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($number)) {
            Client::appendQuery($apiQuery, 'number', $number, 'form', true, false);
        }
        if (!is_null($customerOrderNumber)) {
            Client::appendQuery($apiQuery, 'customer_order_number', $customerOrderNumber, 'form', true, false);
        }
        if (!is_null($externalRef)) {
            Client::appendQuery($apiQuery, 'external_ref', $externalRef, 'form', true, false);
        }
        if (!is_null($acknowledgedAt)) {
            Client::appendQuery($apiQuery, 'acknowledged_at', $acknowledgedAt, 'form', true, false);
        }
        if (!is_null($cartId)) {
            Client::appendQuery($apiQuery, 'cart_id', $cartId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($channelId)) {
            Client::appendQuery($apiQuery, 'channel_id', $channelId, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($paymentStatus)) {
            Client::appendQuery($apiQuery, 'payment_status', $paymentStatus, 'form', true, false);
        }
        if (!is_null($fulfillmentStatus)) {
            Client::appendQuery($apiQuery, 'fulfillment_status', $fulfillmentStatus, 'form', true, false);
        }
        if (!is_null($onHold)) {
            Client::appendQuery($apiQuery, 'on_hold', $onHold, 'form', true, false);
        }
        if (!is_null($holdReason)) {
            Client::appendQuery($apiQuery, 'hold_reason', $holdReason, 'form', true, false);
        }
        if (!is_null($itemCount)) {
            Client::appendQuery($apiQuery, 'item_count', $itemCount, 'form', true, false);
        }
        if (!is_null($lineCount)) {
            Client::appendQuery($apiQuery, 'line_count', $lineCount, 'form', true, false);
        }
        if (!is_null($subtotal)) {
            Client::appendQuery($apiQuery, 'subtotal', $subtotal, 'form', true, false);
        }
        if (!is_null($discountTotal)) {
            Client::appendQuery($apiQuery, 'discount_total', $discountTotal, 'form', true, false);
        }
        if (!is_null($shippingTotal)) {
            Client::appendQuery($apiQuery, 'shipping_total', $shippingTotal, 'form', true, false);
        }
        if (!is_null($shippingTaxRate)) {
            Client::appendQuery($apiQuery, 'shipping_tax_rate', $shippingTaxRate, 'form', true, false);
        }
        if (!is_null($shippingTaxAmount)) {
            Client::appendQuery($apiQuery, 'shipping_tax_amount', $shippingTaxAmount, 'form', true, false);
        }
        if (!is_null($paymentFeeAmount)) {
            Client::appendQuery($apiQuery, 'payment_fee_amount', $paymentFeeAmount, 'form', true, false);
        }
        if (!is_null($paymentFeeTaxRate)) {
            Client::appendQuery($apiQuery, 'payment_fee_tax_rate', $paymentFeeTaxRate, 'form', true, false);
        }
        if (!is_null($paymentFeeTaxAmount)) {
            Client::appendQuery($apiQuery, 'payment_fee_tax_amount', $paymentFeeTaxAmount, 'form', true, false);
        }
        if (!is_null($surchargeTotal)) {
            Client::appendQuery($apiQuery, 'surcharge_total', $surchargeTotal, 'form', true, false);
        }
        if (!is_null($surchargeTaxAmount)) {
            Client::appendQuery($apiQuery, 'surcharge_tax_amount', $surchargeTaxAmount, 'form', true, false);
        }
        if (!is_null($chargeTotal)) {
            Client::appendQuery($apiQuery, 'charge_total', $chargeTotal, 'form', true, false);
        }
        if (!is_null($chargeTaxAmount)) {
            Client::appendQuery($apiQuery, 'charge_tax_amount', $chargeTaxAmount, 'form', true, false);
        }
        if (!is_null($chargeShownTotal)) {
            Client::appendQuery($apiQuery, 'charge_shown_total', $chargeShownTotal, 'form', true, false);
        }
        if (!is_null($taxTotal)) {
            Client::appendQuery($apiQuery, 'tax_total', $taxTotal, 'form', true, false);
        }
        if (!is_null($grandTotal)) {
            Client::appendQuery($apiQuery, 'grand_total', $grandTotal, 'form', true, false);
        }
        if (!is_null($placedAt)) {
            Client::appendQuery($apiQuery, 'placed_at', $placedAt, 'form', true, false);
        }
        if (!is_null($placedOn)) {
            Client::appendQuery($apiQuery, 'placed_on', $placedOn, 'form', true, false);
        }
        if (!is_null($completedAt)) {
            Client::appendQuery($apiQuery, 'completed_at', $completedAt, 'form', true, false);
        }
        if (!is_null($cancelledAt)) {
            Client::appendQuery($apiQuery, 'cancelled_at', $cancelledAt, 'form', true, false);
        }
        if (!is_null($cancellationKind)) {
            Client::appendQuery($apiQuery, 'cancellation_kind', $cancellationKind, 'form', true, false);
        }
        if (!is_null($cancelledBy)) {
            Client::appendQuery($apiQuery, 'cancelled_by', $cancelledBy, 'form', true, false);
        }
        if (!is_null($cancellationReason)) {
            Client::appendQuery($apiQuery, 'cancellation_reason', $cancellationReason, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
        }
        if (!is_null($requestedDeliveryDate)) {
            Client::appendQuery($apiQuery, 'requested_delivery_date', $requestedDeliveryDate, 'form', true, false);
        }
        if (!is_null($utmCampaign)) {
            Client::appendQuery($apiQuery, 'utm_campaign', $utmCampaign, 'form', true, false);
        }
        if (!is_null($campaignRef)) {
            Client::appendQuery($apiQuery, 'campaign_ref', $campaignRef, 'form', true, false);
        }
        if (!is_null($placedByRep)) {
            Client::appendQuery($apiQuery, 'placed_by_rep', $placedByRep, 'form', true, false);
        }
        if (!is_null($placedByRepName)) {
            Client::appendQuery($apiQuery, 'placed_by_rep_name', $placedByRepName, 'form', true, false);
        }
        if (!is_null($placedByRepExternalId)) {
            Client::appendQuery($apiQuery, 'placed_by_rep_external_id', $placedByRepExternalId, 'form', true, false);
        }
        if (!is_null($checkoutKey)) {
            Client::appendQuery($apiQuery, 'checkout_key', $checkoutKey, 'form', true, false);
        }
        if (!is_null($checkoutStep)) {
            Client::appendQuery($apiQuery, 'checkout_step', $checkoutStep, 'form', true, false);
        }
        if (!is_null($checkoutStepAt)) {
            Client::appendQuery($apiQuery, 'checkout_step_at', $checkoutStepAt, 'form', true, false);
        }
        if (!is_null($importedAt)) {
            Client::appendQuery($apiQuery, 'imported_at', $importedAt, 'form', true, false);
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
     * Places the order a calculation was worked out for, and takes no figure from
     * the caller: the body names the calculation and what an order carries that
     * costs nothing. While the calculation holds and nothing in the cart has
     * changed, the order is placed from exactly that calculation. Otherwise the
     * purchase is worked out again. Is it the same goods at the same total, the
     * order goes through; is it another total, nothing is ordered and the answer
     * is 409 'total_changed' with the new calculation in details.calculation, for
     * the buyer to agree to. What the calculation takes off is spent on the order
     * as soon as it exists, whether it is placed or waits for an approval, and
     * given back when it breaks off, is rejected or is cancelled as a whole. The
     * cart or quote is told what it became. Whether the order is placed or waits
     * for an approval follows the rules of POST /orders/place. ONE state of a
     * cart becomes ONE order: the call can be repeated after a lost connection
     * and is answered with the order it made, by 200 instead of 201, and does
     * whatever the first call did not get to (see `unfinished`). In a shop that
     * has its spending approved in procurement (the setting
     * checkout_through_procurement) a buyer's own call is 403 'use_procurement';
     * the shop's own systems can still order from a calculation. All of it
     * happens in the market of the calculation, whichever one the call names.
     *
     * @param string $calculationId
     * @param string|\Revenexx\Omitted|null $costCenter
     * @param string|\Revenexx\Omitted|null $customerOrderNumber
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $placedByRep
     * @param array|\Revenexx\Omitted|null $userData
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersCheckout(string $calculationId, string|\Revenexx\Omitted|null $costCenter = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerOrderNumber = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $placedByRep = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/checkout'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['calculation_id'] = $calculationId;
        if ($costCenter !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center'] = $costCenter;
        }
        if ($customerOrderNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_order_number'] = $customerOrderNumber;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($placedByRep !== \Revenexx\Omitted::Value) {
            $apiParams['placed_by_rep'] = $placedByRep;
        }
        if ($userData !== \Revenexx\Omitted::Value) {
            $apiParams['user_data'] = $userData;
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
     * What an app on a buyer's phone calls before anything is ordered, and again
     * whenever the buyer changes a choice. It names a cart or an accepted quote
     * and what has been chosen so far, and gets the CALCULATION: every position
     * with its price, the ways to ship and to pay with what they cost, what
     * promotions and vouchers take off, what installed apps add, the tax per rate
     * and the total. All of it is looked up by this app from the shop's own apps;
     * nothing in the calculation comes from the caller, and a body that carries
     * an amount is refused. It happens in the market the call names, or in the
     * shop's default one. The cart on its own is enough to begin with: what is
     * missing is listed under `open`, and what keeps the shop from taking the
     * purchase under `blocks`. The calculation is kept here until `valid_until`
     * (the setting checkout_calculation_minutes) and POST /orders/checkout orders
     * from it. The same cart with the same choices is answered with the same
     * calculation while it holds. Nothing is ordered, reserved or spent by this
     * call. An accepted quote keeps the prices, the freight and the addresses
     * that were agreed; only the payment method is still chosen.
     *
     * @param array|\Revenexx\Omitted|null $billingAddress
     * @param string|\Revenexx\Omitted|null $calculationId
     * @param string|\Revenexx\Omitted|null $cartId
     * @param array|\Revenexx\Omitted|null $payment
     * @param string|\Revenexx\Omitted|null $quoteId
     * @param string|\Revenexx\Omitted|null $requestedDeliveryDate
     * @param array|\Revenexx\Omitted|null $shipping
     * @param array|\Revenexx\Omitted|null $shippingAddress
     * @param array|\Revenexx\Omitted|null $voucherCodes
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersCheckoutCalculate(array|\Revenexx\Omitted|null $billingAddress = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $calculationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $cartId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $payment = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $quoteId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $requestedDeliveryDate = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shipping = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shippingAddress = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $voucherCodes = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/checkout/calculate'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($billingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['billing_address'] = $billingAddress;
        }
        if ($calculationId !== \Revenexx\Omitted::Value) {
            $apiParams['calculation_id'] = $calculationId;
        }
        if ($cartId !== \Revenexx\Omitted::Value) {
            $apiParams['cart_id'] = $cartId;
        }
        if ($payment !== \Revenexx\Omitted::Value) {
            $apiParams['payment'] = $payment;
        }
        if ($quoteId !== \Revenexx\Omitted::Value) {
            $apiParams['quote_id'] = $quoteId;
        }
        if ($requestedDeliveryDate !== \Revenexx\Omitted::Value) {
            $apiParams['requested_delivery_date'] = $requestedDeliveryDate;
        }
        if ($shipping !== \Revenexx\Omitted::Value) {
            $apiParams['shipping'] = $shipping;
        }
        if ($shippingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_address'] = $shippingAddress;
        }
        if ($voucherCodes !== \Revenexx\Omitted::Value) {
            $apiParams['voucher_codes'] = $voucherCodes;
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
     * A calculation as it was worked out, for a client that has lost it and for
     * the app a shop has its spending approved in, which reads the figures here
     * instead of believing whoever hands them on. The figures are the stored ones
     * and are not looked up again, so a calculation reads the same after it has
     * run out: `valid_until` says whether it still holds, and `order_id` whether
     * an order was placed from it. What depends on who asks is worked out for
     * this call: whether the order would wait for an approval, whether this
     * account may order, and which app takes the order. A calculation is gone
     * about a day after it ran out.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function ordersCheckoutCalculationsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/checkout/calculations/{id}'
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
     * What the app a shop has its spending approved in calls before it asks
     * anybody: it names a calculation like POST /orders/checkout does, and gets
     * the calculation and the order it would become, to the last figure, without
     * ordering it. That app decides by the calculation, keeps the order for as
     * long as the approval takes, and hands it to POST /orders/place unchanged
     * once it is given. The calculation may be long gone by then: the order has
     * the positions, line totals, discounts and total it was prepared with, and
     * nothing is looked up again except whether a voucher or a promotion it takes
     * off was used up meanwhile. Whatever would keep the purchase from being
     * ordered now keeps it from being prepared, with the same answers, so nobody
     * is asked to approve what cannot be ordered. The setting
     * checkout_through_procurement is no reason: this call is what that road is
     * made of. An app that names the buyer it acts for is answered what that
     * buyer may see and do. Nothing is ordered, reserved, spent or closed.
     *
     * @param string $calculationId
     * @param string|\Revenexx\Omitted|null $costCenter
     * @param string|\Revenexx\Omitted|null $customerOrderNumber
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $placedByRep
     * @param array|\Revenexx\Omitted|null $userData
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersCheckoutPrepare(string $calculationId, string|\Revenexx\Omitted|null $costCenter = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerOrderNumber = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $placedByRep = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/checkout/prepare'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['calculation_id'] = $calculationId;
        if ($costCenter !== \Revenexx\Omitted::Value) {
            $apiParams['cost_center'] = $costCenter;
        }
        if ($customerOrderNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_order_number'] = $customerOrderNumber;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($placedByRep !== \Revenexx\Omitted::Value) {
            $apiParams['placed_by_rep'] = $placedByRep;
        }
        if ($userData !== \Revenexx\Omitted::Value) {
            $apiParams['user_data'] = $userData;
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
     * Take over orders that already happened in another system — an ERP's order
     * history, typically — with their own numbers, statuses, positions, booked
     * quantities, totals and placement times, taken as sent. It is not a
     * placement: no number is drawn from the tenant's range, no total is
     * computed, and the only event is order.imported, marked imported: true —
     * never order.placed, so nothing that reacts to a new order (stock, payment,
     * mails, loyalty) reacts to history. placed_at is the source's and the day
     * the order counts on follows it; created_at is when the record first arrived
     * here, and imported_at when an import last wrote it. Repeatable by the
     * source key: a row whose external_id an imported order carries corrects that
     * order (positions matched by their number), a row whose source_synced_at is
     * not newer is answered unchanged, an order placed here or moved here since
     * its import is skipped and left alone. Each row is answered on its own, and
     * a broken one fails alone with a code and the field; the batch frame (no
     * rows, more than 100, a non-boolean dry_run) is the only 400. A call that
     * runs out of time hands the rows it did not reach back as not_processed.
     * dry_run: true judges and looks up every row exactly as a real run would and
     * writes nothing. The platform's order.created row event still fires for an
     * order an import founds; the row carries imported_at.
     *
     * @param array $rows
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersImport(array $rows, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/import'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        $apiParams['rows'] = $rows;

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
     * A MIGRATION rather than a feature: an order counts its lines of goods in
     * `line_count` since 3.26.0, beside `item_count`, which counts units. The
     * orders stored before carry no count. This counts the order lines of every
     * order still without one (a discount position is not counted) and writes the
     * number. Only an order with no count is read and written, so a second call
     * writes nothing (`filled` 0); the platform stamps `updated_at` on every
     * order it counts. A count is written only from a read of ALL the order's
     * lines, which is paged, so an order with many lines is never counted short.
     * The scan stops itself before the gateway's timeout and hands back a
     * `cursor`; send it back unchanged until `done` is true. A failure half way
     * answers 500 with code `backfill_failed` and `scanned`, `filled` and
     * `cursor` in its details: what was counted stays counted, an order whose
     * lines were not read keeps no count, and the cursor resumes after the last
     * order written.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param int|\Revenexx\Omitted|null $limit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersMigrationsLineCount(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $limit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/migrations/line-count'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($cursor !== \Revenexx\Omitted::Value) {
            $apiParams['cursor'] = $cursor;
        }
        if ($limit !== \Revenexx\Omitted::Value) {
            $apiParams['limit'] = $limit;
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
     * A one-off per tenant, and a MIGRATION rather than a feature: the day a
     * buyer asked to be delivered on was collected long before it had a field of
     * its own, in `user_data.requested_date` — a free-form blob, so the date
     * was present and neither filterable, sortable nor visible to any ERP
     * mapping. This copies what is already there into `requested_delivery_date`
     * on every order that carries no date yet, and it is safe to run again: a
     * second call finds nothing to fill and says so. It reads only the orders
     * with no date, so it is cheap; `filled` is what it changed and `scanned`
     * what it had to look at, and `scanned` never falls to zero, because an order
     * that genuinely asked for no day is read by every later run. THE JSONB KEY
     * IS LEFT WHERE IT IS: `user_data` belongs to the caller and is handed back
     * untouched, so the key stays as a deprecated echo of the column — the
     * column is what is compared, sorted and mapped from here on. Only an order
     * that receives a day is written, and the platform stamps its `updated_at`
     * — a delta reader sees each filled order once as changed; an order with
     * nothing to lift is not written at all. A value in the key that is not a
     * calendar day is counted under `skipped` and left alone rather than refusing
     * the run. The scan stops itself before the gateway's timeout and hands back
     * a `cursor`; send it back unchanged until `done` is true.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param int|\Revenexx\Omitted|null $limit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersMigrationsRequestedDeliveryDate(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $limit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/migrations/requested-delivery-date'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($cursor !== \Revenexx\Omitted::Value) {
            $apiParams['cursor'] = $cursor;
        }
        if ($limit !== \Revenexx\Omitted::Value) {
            $apiParams['limit'] = $limit;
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
     * A MIGRATION rather than a feature: a return position carries the SKU and
     * name of its order line since 3.18.0, and the returns registered before
     * carry only the line's id. This copies the SKU and name from the order line
     * onto every position still missing them. Only an EMPTY field is filled and
     * only from a non-empty value of its own order line, so a name a source sent
     * is kept, and a position whose line has no SKU (or no longer exists) is left
     * exactly as it is — a return nothing can improve is not written at all.
     * The platform stamps `updated_at` on every return it writes. Safe to run
     * again: a second call writes nothing (`filled` 0). The scan stops itself
     * before the gateway's timeout and hands back a `cursor`; send it back
     * unchanged until `done` is true. A failure half way answers 500 with code
     * `backfill_failed` and `scanned`, `filled` and `cursor` in its details: what
     * was named stays named, and the cursor resumes after the last return
     * finished. Placing an order never runs it.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param int|\Revenexx\Omitted|null $limit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersMigrationsReturnPositions(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $limit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/migrations/return-positions'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($cursor !== \Revenexx\Omitted::Value) {
            $apiParams['cursor'] = $cursor;
        }
        if ($limit !== \Revenexx\Omitted::Value) {
            $apiParams['limit'] = $limit;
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
     * The counters this tenant numbers its orders, delivery notes and returns
     * from — what an operator sees on the Number ranges settings page, and what
     * a migration reads to check the prefixes and the padding before it imports
     * anything. Every parameter below is an exact-match filter on the column it
     * names (?code=order finds the order counter). Two things are not: a key that
     * names NO column is not a filter — the SDK release after app-sdks#30
     * answers it 400 unknown_filter, and until then it is dropped and absent from
     * the 'filter' echo, so compare that echo against what you sent — and the
     * jsonb column 'metadata' is honoured by the router but refused by the
     * database (400 invalid_value) unless the value is a whole JSON document,
     * which is why it is not offered here. It does not draw a number: `counter`
     * is the last number DRAWN, and only placing an order, a shipment or a return
     * moves it.
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?string $prefix
     * @param ?string $suffix
     * @param ?int $padding
     * @param ?int $counter
     * @param ?int $step
     * @param ?int $positionStep
     * @param ?string $title
     * @param ?bool $active
     * @param ?string $channelId
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function ordersNumberRangesList(?string $id = null, ?string $code = null, ?string $prefix = null, ?string $suffix = null, ?int $padding = null, ?int $counter = null, ?int $step = null, ?int $positionStep = null, ?string $title = null, ?bool $active = null, ?string $channelId = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/number-ranges'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($prefix)) {
            Client::appendQuery($apiQuery, 'prefix', $prefix, 'form', true, false);
        }
        if (!is_null($suffix)) {
            Client::appendQuery($apiQuery, 'suffix', $suffix, 'form', true, false);
        }
        if (!is_null($padding)) {
            Client::appendQuery($apiQuery, 'padding', $padding, 'form', true, false);
        }
        if (!is_null($counter)) {
            Client::appendQuery($apiQuery, 'counter', $counter, 'form', true, false);
        }
        if (!is_null($step)) {
            Client::appendQuery($apiQuery, 'step', $step, 'form', true, false);
        }
        if (!is_null($positionStep)) {
            Client::appendQuery($apiQuery, 'position_step', $positionStep, 'form', true, false);
        }
        if (!is_null($title)) {
            Client::appendQuery($apiQuery, 'title', $title, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($channelId)) {
            Client::appendQuery($apiQuery, 'channel_id', $channelId, 'form', true, false);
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
     * Add a counter beyond the three a tenant is seeded with, and give it the
     * shape a merchant's numbers actually have: {prefix}{counter padded to
     * `padding`}{suffix}, moving by `step` per draw. A new range is what the
     * order_number_range_code / delivery_number_range_code /
     * return_number_range_code settings can then be pointed at — the code is
     * the name those settings use, and a setting naming a code no range carries
     * makes placing an order answer 422. `code` is unique per tenant, so this is
     * a 409 for one that is taken rather than a second counter under the same
     * name. It does not renumber anything that already exists, and setting
     * `counter` to a value already issued re-issues those numbers, which the
     * unique index on the order number then refuses. created_at and updated_at
     * are the server's: a body carrying either is 400 server_owned_field.
     *
     * @param string $code
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $channelId
     * @param ?int $counter
     * @param array|\Revenexx\Omitted|null $labels
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?int $padding
     * @param ?int $positionStep
     * @param ?string $prefix
     * @param ?int $step
     * @param ?string $suffix
     * @param string|\Revenexx\Omitted|null $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersNumberRangesCreate(string $code, ?bool $active = null, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, ?int $counter = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?int $padding = null, ?int $positionStep = null, ?string $prefix = null, ?int $step = null, ?string $suffix = null, string|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/number-ranges'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        $apiParams['code'] = $code;
        if (!is_null($counter)) {
            $apiParams['counter'] = $counter;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($padding)) {
            $apiParams['padding'] = $padding;
        }
        if (!is_null($positionStep)) {
            $apiParams['position_step'] = $positionStep;
        }
        if (!is_null($prefix)) {
            $apiParams['prefix'] = $prefix;
        }
        if (!is_null($step)) {
            $apiParams['step'] = $step;
        }
        if (!is_null($suffix)) {
            $apiParams['suffix'] = $suffix;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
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
     * Make sure the three codes this app draws from exist: 'order' (ORD-),
     * 'delivery' (DEL-) and 'return' (RET-), each padded to six digits and
     * stepping by one. The app runs it for you on install, so a fresh tenant
     * needs nothing; call it by hand after a range was deleted, or to check what
     * a tenant has. Idempotent: a code that already exists comes back under
     * 'existing' and is left EXACTLY as it is, counter included, so a merchant
     * who changed the prefix keeps their change. Answers 200, never 201 — it is
     * a reconcile, not a create — and it never repairs or renames a range that
     * is already there. It also runs one bounded pass of the return-position
     * backfill (see return_positions); a pass that did not finish is continued
     * with POST /orders/migrations/return-positions, and a failure of the
     * backfill is reported there rather than failing the seed. Placing an order
     * never runs the backfill.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersNumberRangesDefaults(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/number-ranges/defaults'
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
     * Remove a counter a tenant no longer numbers anything from. It touches
     * nothing that was numbered out of it: existing orders, delivery notes and
     * returns keep the numbers they were given, because a number is copied onto
     * the row at place-time and is not a reference to this table. Only a range
     * that has never drawn a number can be removed: one whose counter is above 0
     * answers 409 range_in_use, because a standard code would come back at 0 on
     * the next draw and hand out numbers that already exist.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersNumberRangesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/number-ranges/{id}'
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
     * One counter with its whole configuration: the prefix and suffix around the
     * number, how wide it is padded, how far each draw moves it, where it
     * currently stands, and the position_step new order lines are numbered in.
     * Reach for it when you hold the id — from the list, or from what a create
     * answered — and want the row as it stands now. Reading does not draw a
     * number and does not move `counter`; the id is the range's uuid, not its
     * `code`, and a code is turned into a range through GET
     * /orders/number-ranges?code=order.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function ordersNumberRangesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/number-ranges/{id}'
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
     * Change the format or the state of an existing counter: a new prefix or
     * suffix, a wider padding, a different step, a different position_step for
     * new order lines — or `counter` itself, which is state rather than
     * configuration. Everything takes effect on the NEXT draw only: nothing that
     * was already numbered is renumbered, so widening the padding leaves
     * ORD-000123 and starts writing ORD-0000124. Moving `counter` forward skips
     * numbers; moving it BACK is refused (422 counter_rewind), because it would
     * hand out numbers orders already carry — resending the counter the range
     * already has is fine, only a change is checked. Renaming `code` to one
     * another range of this tenant already holds is a 409. updated_at is stamped
     * by the server: any updated_at in the body is dropped, an older one from an
     * edit form included, so the edit is saved. A created_at other than the
     * stored one is 400 server_owned_field; one repeated as stored is dropped.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $channelId
     * @param ?string $code
     * @param ?int $counter
     * @param array|\Revenexx\Omitted|null $labels
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?int $padding
     * @param ?int $positionStep
     * @param ?string $prefix
     * @param ?int $step
     * @param ?string $suffix
     * @param string|\Revenexx\Omitted|null $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersNumberRangesUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, ?string $code = null, ?int $counter = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?int $padding = null, ?int $positionStep = null, ?string $prefix = null, ?int $step = null, ?string $suffix = null, string|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/number-ranges/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($counter)) {
            $apiParams['counter'] = $counter;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($padding)) {
            $apiParams['padding'] = $padding;
        }
        if (!is_null($positionStep)) {
            $apiParams['position_step'] = $positionStep;
        }
        if (!is_null($prefix)) {
            $apiParams['prefix'] = $prefix;
        }
        if (!is_null($step)) {
            $apiParams['step'] = $step;
        }
        if (!is_null($suffix)) {
            $apiParams['suffix'] = $suffix;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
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
     * The way an order comes into existence — the call a checkout, a punch-out
     * or an ERP import makes once the basket is final. The body is a SNAPSHOT:
     * items with their product copies, plus the buyer, the addresses and the
     * payment and shipping choices frozen as they were at this moment, so the
     * order stays readable when the catalogue or the customer changes underneath
     * it. The app draws the order number from the tenant's order range, numbers
     * the positions, computes subtotal, tax and grand_total from the lines, and
     * writes the order.placed event that carries the order onto the bus. It does
     * not reserve stock, take payment or talk to an ERP: those are separate
     * capabilities, and this route's job ends when the event is on the bus. Two
     * things can turn a placement into a REQUEST awaiting approval, and both
     * still answer 201 — with status='pending' and no placed_at: a principal
     * holding only revenexx.orders.request, and an order worth more than the
     * tenant's require_approval_above_value (a principal holding
     * revenexx.orders.approve is exempt from the threshold). The order.requested
     * event says which, in 'approval_reason'. The currency defaults to the
     * market's default_currency setting and the position cap is the tenant's
     * max_items_per_order. PRICES ARE THE CALLER'S: this app reads no price list,
     * so the unit price, the tax rate, the shipping charge and the promotions a
     * caller evaluated are taken as sent — refused only when they cannot be
     * money (a negative price or shipping charge, a tax rate outside 0–100).
     * Totals, tax amounts and the discount split are computed here.
     *
     * @param array $items
     * @param array|\Revenexx\Omitted|null $attribution
     * @param array|\Revenexx\Omitted|null $billingAddress
     * @param array|\Revenexx\Omitted|null $buyer
     * @param string|\Revenexx\Omitted|null $cartId
     * @param string|\Revenexx\Omitted|null $channelId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $customerOrderNumber
     * @param array|\Revenexx\Omitted|null $discounts
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param float|\Revenexx\Omitted|null $grandTotal
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param array|\Revenexx\Omitted|null $payment
     * @param string|\Revenexx\Omitted|null $placedByRep
     * @param string|\Revenexx\Omitted|null $requestedDeliveryDate
     * @param string|\Revenexx\Omitted|null $senderCountry
     * @param array|\Revenexx\Omitted|null $shipping
     * @param array|\Revenexx\Omitted|null $shippingAddress
     * @param float|\Revenexx\Omitted|null $shippingTotal
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param array|\Revenexx\Omitted|null $userData
     * @param array|\Revenexx\Omitted|null $surcharges
     * @param ?string $idempotencyKey
     * @param array|\Revenexx\Omitted|null $charges
     * @param array|\Revenexx\Omitted|null $checkout
     * @throws RevenexxException
     * @return array
     */
    public function ordersPlace(array $items, array|\Revenexx\Omitted|null $attribution = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $billingAddress = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $buyer = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $cartId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerOrderNumber = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $discounts = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $grandTotal = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $payment = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $placedByRep = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $requestedDeliveryDate = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $senderCountry = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shipping = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shippingAddress = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $shippingTotal = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $surcharges = \Revenexx\Omitted::Value, ?string $idempotencyKey = null, array|\Revenexx\Omitted|null $charges = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $checkout = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/place'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($attribution !== \Revenexx\Omitted::Value) {
            $apiParams['attribution'] = $attribution;
        }
        if ($billingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['billing_address'] = $billingAddress;
        }
        if ($buyer !== \Revenexx\Omitted::Value) {
            $apiParams['buyer'] = $buyer;
        }
        if ($cartId !== \Revenexx\Omitted::Value) {
            $apiParams['cart_id'] = $cartId;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if ($charges !== \Revenexx\Omitted::Value) {
            $apiParams['charges'] = $charges;
        }
        if ($checkout !== \Revenexx\Omitted::Value) {
            $apiParams['checkout'] = $checkout;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($customerOrderNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_order_number'] = $customerOrderNumber;
        }
        if ($discounts !== \Revenexx\Omitted::Value) {
            $apiParams['discounts'] = $discounts;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($grandTotal !== \Revenexx\Omitted::Value) {
            $apiParams['grand_total'] = $grandTotal;
        }
        $apiParams['items'] = $items;
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($payment !== \Revenexx\Omitted::Value) {
            $apiParams['payment'] = $payment;
        }
        if ($placedByRep !== \Revenexx\Omitted::Value) {
            $apiParams['placed_by_rep'] = $placedByRep;
        }
        if ($requestedDeliveryDate !== \Revenexx\Omitted::Value) {
            $apiParams['requested_delivery_date'] = $requestedDeliveryDate;
        }
        if ($senderCountry !== \Revenexx\Omitted::Value) {
            $apiParams['sender_country'] = $senderCountry;
        }
        if ($shipping !== \Revenexx\Omitted::Value) {
            $apiParams['shipping'] = $shipping;
        }
        if ($shippingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_address'] = $shippingAddress;
        }
        if ($shippingTotal !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_total'] = $shippingTotal;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($surcharges !== \Revenexx\Omitted::Value) {
            $apiParams['surcharges'] = $surcharges;
        }
        if ($userData !== \Revenexx\Omitted::Value) {
            $apiParams['user_data'] = $userData;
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
     * What each company has bought, as numbers another app can keep: order count,
     * lifetime revenue, first and last order date, and the same count and revenue
     * over the last 30, 90 and 365 days. This is what a customer segment like
     * "bought for more than 100k last year" is built on, and the customers app
     * materialises it into a local projection its segment rules query. It answers
     * about ORGANIZATIONS — a private or guest order carries none and is
     * counted in orders_without_organization rather than attributed to anybody
     * — unless the caller names contact_ids, which answers the same figures per
     * private buyer over their orders without an organization (a guest order
     * without a contact stays unattributed). It converts nothing, so an
     * organization that ordered in two currencies gets both listed and one summed
     * number to read with care. Revenue lives in orders, customer segments live
     * in the customers app, and the two may not join (ADR-0055: no cross-app FK,
     * grant or view). This capability is the hand-over. Every number is additive
     * (count/sum/min/max) so partial answers merge; the average order value is
     * deliberately not returned — it is revenue_total / order_count over the
     * merged parts. Windows are anchored at as_of, which is echoed back so a loop
     * measures one consistent picture.
     *
     * @param string|\Revenexx\Omitted|null $asOf
     * @param array|\Revenexx\Omitted|null $contactIds
     * @param string|\Revenexx\Omitted|null $cursor
     * @param array|\Revenexx\Omitted|null $organizationIds
     * @param array|\Revenexx\Omitted|null $statuses
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersReportsCustomerRollup(string|\Revenexx\Omitted|null $asOf = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $contactIds = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $organizationIds = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $statuses = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/reports/customer-rollup'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($asOf !== \Revenexx\Omitted::Value) {
            $apiParams['as_of'] = $asOf;
        }
        if ($contactIds !== \Revenexx\Omitted::Value) {
            $apiParams['contact_ids'] = $contactIds;
        }
        if ($cursor !== \Revenexx\Omitted::Value) {
            $apiParams['cursor'] = $cursor;
        }
        if ($organizationIds !== \Revenexx\Omitted::Value) {
            $apiParams['organization_ids'] = $organizationIds;
        }
        if ($statuses !== \Revenexx\Omitted::Value) {
            $apiParams['statuses'] = $statuses;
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
     * The reasons a merchant takes goods back under, in their own words and in
     * the order a picker should offer them — what a returns dialog fills its
     * reason select from, and what turns the `reason_code` on a return into a
     * title somebody can read. It is the one vocabulary of this app the MERCHANT
     * keeps rather than the database: why a customer sent something back differs
     * per trade, so it is a table and a merchant gets their own without a release
     * of this app. The set is served whole and seeds itself: a tenant that has
     * never read it is given the nine standard reasons on the way, so this route
     * never answers an empty select. Exactly one row carries `is_default` — the
     * reason a picker preselects, repaired on read if nothing holds it — and it
     * is deliberately 'other' rather than a real reason, because
     * `order_returns.reason_code` is nullable and nothing here falls back to the
     * flag. Every parameter below is an exact match on the column it names, and a
     * key that names no column is 400 unknown_filter; limit, offset and order
     * ('column.asc' | 'column.desc') page and sort it. The jsonb columns `labels`
     * and `descriptions` are not offered, because the data plane answers 400 for
     * anything that is not a whole JSON document. Adding, renaming and retiring a
     * reason has no address here yet.
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?string $title
     * @param ?string $description
     * @param ?bool $isDefault
     * @param ?OrderVocabularyTone $tone
     * @param ?int $position
     * @param ?bool $isSystem
     * @param ?bool $active
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function ordersReturnReasonsList(?string $id = null, ?string $code = null, ?string $title = null, ?string $description = null, ?bool $isDefault = null, ?OrderVocabularyTone $tone = null, ?int $position = null, ?bool $isSystem = null, ?bool $active = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/return-reasons'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($title)) {
            Client::appendQuery($apiQuery, 'title', $title, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
        }
        if (!is_null($tone)) {
            Client::appendQuery($apiQuery, 'tone', $tone, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($isSystem)) {
            Client::appendQuery($apiQuery, 'is_system', $isSystem, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * One reason with its code, its title, the labels and descriptions per locale
     * and the badge tone a client renders it in. Reach for it when you hold the
     * id — from the list, or off a Cockpit row. Addressed by uuid and not by
     * code: a `reason_code` read off a return becomes a row through GET
     * /orders/return-reasons?code=… . Unlike the list this route does NOT seed,
     * because an id can only have come from a set that was already read.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function ordersReturnReasonsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/return-reasons/{id}'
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
     * Every return of this tenant, whichever order it belongs to, oldest first
     * — in every state, settled and rejected ones included. The read a nightly
     * sweep makes: settling a return writes the return and the order's positions
     * but never the order row, so an order's `updated_at` does not move and a
     * sweep over orders cannot see it. Ask
     * `?status=completed&completed_at=gte.<last run>&order=completed_at.asc`
     * instead, and each row names its `order_id`, the `positions` that came back,
     * the `resolution`, the `refund_mode` and the `refund_total`. Every timestamp
     * column takes one bound (gt., gte., lt., lte.); every other parameter is an
     * exact match on the column it names, and a key that names no column is 400
     * unknown_filter. The jsonb columns are not offered: the data plane answers
     * 400 for anything that is not a whole JSON document. A sweep should start
     * its next window a little before its last one ended: `completed_at` is the
     * app's clock at the completion, taken just before the row is written, so a
     * completion can land a moment after a read that already covered its time.
     * Read-only — a return is registered and moved under its own order.
     *
     * @param ?string $id
     * @param ?string $orderId
     * @param ?string $number
     * @param ?OrderReturnStatus $status
     * @param ?string $reasonCode
     * @param ?string $reason
     * @param ?string $registeredAt
     * @param ?string $receivedAt
     * @param ?string $completedAt
     * @param ?string $rejectedAt
     * @param ?string $resolution
     * @param ?OrderReturnRefundMode $refundMode
     * @param ?float $refundTotal
     * @param ?float $discountReturned
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?string $organizationId
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function ordersReturnsList(?string $id = null, ?string $orderId = null, ?string $number = null, ?OrderReturnStatus $status = null, ?string $reasonCode = null, ?string $reason = null, ?string $registeredAt = null, ?string $receivedAt = null, ?string $completedAt = null, ?string $rejectedAt = null, ?string $resolution = null, ?OrderReturnRefundMode $refundMode = null, ?float $refundTotal = null, ?float $discountReturned = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $organizationId = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/returns'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($orderId)) {
            Client::appendQuery($apiQuery, 'order_id', $orderId, 'form', true, false);
        }
        if (!is_null($number)) {
            Client::appendQuery($apiQuery, 'number', $number, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($reasonCode)) {
            Client::appendQuery($apiQuery, 'reason_code', $reasonCode, 'form', true, false);
        }
        if (!is_null($reason)) {
            Client::appendQuery($apiQuery, 'reason', $reason, 'form', true, false);
        }
        if (!is_null($registeredAt)) {
            Client::appendQuery($apiQuery, 'registered_at', $registeredAt, 'form', true, false);
        }
        if (!is_null($receivedAt)) {
            Client::appendQuery($apiQuery, 'received_at', $receivedAt, 'form', true, false);
        }
        if (!is_null($completedAt)) {
            Client::appendQuery($apiQuery, 'completed_at', $completedAt, 'form', true, false);
        }
        if (!is_null($rejectedAt)) {
            Client::appendQuery($apiQuery, 'rejected_at', $rejectedAt, 'form', true, false);
        }
        if (!is_null($resolution)) {
            Client::appendQuery($apiQuery, 'resolution', $resolution, 'form', true, false);
        }
        if (!is_null($refundMode)) {
            Client::appendQuery($apiQuery, 'refund_mode', $refundMode, 'form', true, false);
        }
        if (!is_null($refundTotal)) {
            Client::appendQuery($apiQuery, 'refund_total', $refundTotal, 'form', true, false);
        }
        if (!is_null($discountReturned)) {
            Client::appendQuery($apiQuery, 'discount_returned', $discountReturned, 'form', true, false);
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
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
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
     * What a company or a person saved with promotions over a period — the
     * figure a customer account dashboard shows as "Gespart mit Aktionen". Two
     * parts, both frozen on the order when it was placed and never recomputed:
     * the compare price on each position (compare_unit_price − unit_price, per
     * piece the buyer kept, so a returned or cancelled piece saves nothing), and
     * what the promotions engine took off the order (its discount_total, less the
     * line discounts of cancelled quantities and the discount every completed
     * return gave back). `saved` adds the compare savings of the reasons in
     * `reasons` — 'promotion' unless the call names others — to the engine's;
     * every reason is answered on its own in compare_saved either way. Counted
     * are placed, in_fulfillment and completed orders, dated by placed_at
     * (created_at where there is none) and inside the period when from ≤ that
     * moment < to. Nothing is converted: one row per currency. organization_id,
     * contact_id or both name whose orders count. On a buyer's own call the reach
     * is the order list's: a buyer reads the savings on their own orders, an
     * approver (revenexx.orders.approve) the organization's or a colleague's; a
     * contact_id or organization_id that names somebody else is 400
     * buyer_mismatch. `complete` is false when the scan stopped at its time
     * budget — the figures are then a lower bound.
     *
     * @param ?string $organizationId
     * @param ?string $contactId
     * @param ?string $from
     * @param ?string $to
     * @param ?string $reasons
     * @throws RevenexxException
     * @return array
     */
    public function ordersSavings(?string $organizationId = null, ?string $contactId = null, ?string $from = null, ?string $to = null, ?string $reasons = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/savings'
        );

        $apiQuery = [];
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
        }
        if (!is_null($reasons)) {
            Client::appendQuery($apiQuery, 'reasons', $reasons, 'form', true, false);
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
     * Where no carrier interface reports delivery, the back office records it:
     * delivery_status becomes 'delivered', delivered_at is the given time or now,
     * delivery_source is 'manual' and the optional note is kept. It books nothing
     * — quantities moved when the shipment was created — and fires no topic;
     * the order's trail records an order.shipment.delivered entry. A shipment
     * already marked delivered answers 422.
     *
     * @param string $id
     * @param ?string $deliveredAt
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersShipmentsMarkDelivered(string $id, ?string $deliveredAt = null, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/shipments/{id}/mark-delivered'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($deliveredAt)) {
            $apiParams['delivered_at'] = $deliveredAt;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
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
     * Which value sets this app will describe for you, by name — order
     * statuses, payment statuses, fulfillment statuses, item types, return
     * statuses, return resolutions and the names an order's history is written
     * under, among others — so a client can discover them instead of shipping
     * its own copy of five statuses that goes stale one release later. The values
     * themselves are deliberately NOT here: this is the index, and each set is
     * fetched on its own. Most sets are read from a column's CHECK constraint;
     * two have no constraint behind them and are enforced by the routes instead
     * — 'return-resolutions' and 'event-names' — and the set itself says
     * which ('source'). Discovery for the vocabulary routes. Names:
     * cancellation-kinds, cancellation-scopes, checkout-steps,
     * comment-visibilities, compare-reasons, delivery-sources, delivery-statuses,
     * discount-applies-to, discount-effect-kinds, discount-placements,
     * discount-sources, discount-value-types, event-names, fulfillment-statuses,
     * item-types, order-cancellation-kinds, payment-statuses, refund-modes,
     * return-reason-tones, return-resolutions, return-statuses, statuses. Fetch
     * one with GET /orders/vocabularies/{name}; a client holding the qualified
     * pair 'orders.<name>' builds that URL from the pair alone. 'title' and
     * 'description' are locale maps wherever somebody wrote the copy and plain
     * strings where the fallback did — read both forms.
     *
     * @throws RevenexxException
     * @return array
     */
    public function ordersVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/orders/vocabularies'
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
     * Everything a UI needs to render one of this app's value sets without
     * knowing it: every permitted value, in order, each with a title and
     * description in the locales somebody wrote and a badge tone to colour it.
     * Fetch it once and a status filter, a status badge and a resolution picker
     * all stay correct through a lifecycle change, because the set served IS the
     * set enforced. It answers about values, not about rows — nothing here says
     * how many orders are in a status. The values are read out of the column's
     * CHECK constraint, so the served set IS the enforced set and the two cannot
     * drift — a value added to the constraint appears here even before anyone
     * labels it, titled from its own key. Values come back in constraint order,
     * which is lifecycle order for a status, and 'final' marks the values that
     * END the lifecycle (completed, cancelled) so a client can ask "is this order
     * still open?" instead of matching names it guessed. Every set is exhaustive
     * ('closed' is always true); 'source' says who enforces it — 'schema' for a
     * CHECK constraint, 'app' for 'return-resolutions' and 'event-names', whose
     * columns carry none and whose words the routes enforce instead. The values
     * of 'return-resolutions' additionally carry 'stage' (complete | reject): the
     * transition that accepts them. 'title' and 'description' are locale maps
     * where the copy was written and plain strings where the key-derived fallback
     * answered, on the vocabulary and on every value alike. Names:
     * cancellation-kinds, cancellation-scopes, checkout-steps,
     * comment-visibilities, compare-reasons, delivery-sources, delivery-statuses,
     * discount-applies-to, discount-effect-kinds, discount-placements,
     * discount-sources, discount-value-types, event-names, fulfillment-statuses,
     * item-types, order-cancellation-kinds, payment-statuses, refund-modes,
     * return-reason-tones, return-resolutions, return-statuses, statuses.
     *
     * @param OrdersVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function ordersVocabulariesGet(OrdersVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/orders/vocabularies/{name}'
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
     * The single source of order information, and what an order detail screen is
     * built from: the order row plus its positions, its shipments with the
     * shipment_items each one booked, its returns and its cancellations — one
     * call, no assembling five lists. A cancellation's and a return's 'positions'
     * are ARRAYS of {order_item_id, quantity}; a return's entries additionally
     * carry 'restock'. Two things it does not carry: the comments and the event
     * trail, which are their own paginated routes because both grow without
     * bound. Addressed by uuid — an order number goes through GET
     * /orders?number=… first. The fields currency, grand_total, contact_id and
     * status and the five statuses are read by other apps (payments checks a
     * payment against them) and are stable from 1.0. A SALES USER (a caller the
     * rep portal or the Sales Companion asserts) is answered only the orders of
     * the organizations in the data scope of revenexx.orders.read, as the gateway
     * states it — their own customers, their team's or all: any other order is
     * absent from a list and its total, and a 404 at its address.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function ordersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}'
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
     * The narrow correction window a service desk needs: the customer gave the
     * wrong delivery address, the buyer's name is misspelled, their
     * purchase-order number was missing. Ten columns and no others —
     * customer_order_number, buyer, billing_address, shipping_address, user_data,
     * metadata, and the four that say where the order came from (external_id,
     * external_refs, source_synced_at, source_data) — and each is REPLACED
     * whole, not merged, so send the entire address rather than the one line that
     * changed. The last four are the only ones a delta run needs, and this is the
     * only address that refreshes them without moving the order: a new ETag and a
     * new confirmation time arrive here. It moves nothing: status,
     * payment_status, fulfillment_status and the quantities belong to the action
     * routes, and a body carrying them is accepted with those keys quietly
     * dropped — except created_at, which is the server's and answers 400
     * server_owned_field when it differs from the stored one. Any updated_at is
     * dropped: the server stamps it. The window closes when the fulfilling system
     * acknowledges the order, because from then on the ERP holds the copy that
     * ships — unless the tenant set allow_modification_after_acknowledge. Every
     * accepted change writes an order.updated event naming the columns it
     * touched.
     *
     * @param string $id
     * @param array|\Revenexx\Omitted|null $billingAddress
     * @param array|\Revenexx\Omitted|null $buyer
     * @param string|\Revenexx\Omitted|null $customerOrderNumber
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $requestedDeliveryDate
     * @param string|\Revenexx\Omitted|null $senderCountry
     * @param array|\Revenexx\Omitted|null $shippingAddress
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param array|\Revenexx\Omitted|null $userData
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersUpdate(string $id, array|\Revenexx\Omitted|null $billingAddress = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $buyer = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerOrderNumber = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $requestedDeliveryDate = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $senderCountry = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $shippingAddress = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $userData = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($billingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['billing_address'] = $billingAddress;
        }
        if ($buyer !== \Revenexx\Omitted::Value) {
            $apiParams['buyer'] = $buyer;
        }
        if ($customerOrderNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_order_number'] = $customerOrderNumber;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($requestedDeliveryDate !== \Revenexx\Omitted::Value) {
            $apiParams['requested_delivery_date'] = $requestedDeliveryDate;
        }
        if ($senderCountry !== \Revenexx\Omitted::Value) {
            $apiParams['sender_country'] = $senderCountry;
        }
        if ($shippingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_address'] = $shippingAddress;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($userData !== \Revenexx\Omitted::Value) {
            $apiParams['user_data'] = $userData;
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
     * The return channel for whatever fulfils the order. An Integration Studio
     * workflow picks up order.placed, books the order into the ERP, and calls
     * this with what the ERP gave it — the readable order number in
     * external_ref, the ERP's own key in external_id, and the token a later
     * write-back has to hand back in source_data. That is what makes the two
     * systems mutually findable, and an external_id another order of this tenant
     * already holds is a 409 rather than a silent second claim on the same ERP
     * record. It stamps acknowledged_at from the server's clock, and that
     * timestamp is what closes the correction window: PUT /orders/{id} refuses
     * afterwards, because the copy that ships now lives elsewhere. It is a
     * handshake and nothing more — it does not change status, payment_status or
     * fulfillment_status, and it does not ship anything. Once only: a second call
     * is a 422 rather than a silent overwrite of the first system's reference.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?string $externalRef
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersAcknowledge(string $id, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, ?string $externalRef = null, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/acknowledge'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRef)) {
            $apiParams['external_ref'] = $externalRef;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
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
     * The way out of the approval queue: a pending order becomes 'placed',
     * placed_at is stamped now, and order.placed goes onto the bus carrying
     * exactly what a direct placement carries, plus approved_by and the
     * approval_reason (and threshold) the order.requested event named.
     * approved_by is who the platform says is acting — the buyer's contact, or
     * the operator the gateway names — and null for a system calling as itself;
     * there is no body, and one sent is not read. Downstream sees one
     * order.placed per order either way. A retry is safe: when an approval died
     * after placing the order but before it was announced, the retry announces it
     * and answers 200 rather than 422 — the event id is derived from the order,
     * so a second publish is absorbed. Rejecting is POST /orders/{id}/reject. A
     * hold survives approval: it stops fulfilment, not placement. The back office
     * approves any pending order. A buyer's own call needs
     * revenexx.orders.approve, reaches only orders of the buyer's own
     * organization, and never the buyer's own order. There is no amount limit per
     * approver — tiered sign-off is procurement's.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersApprove(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/approve'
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
     * Call the whole order off: every position's full quantity is booked as
     * cancelled, the order moves to 'cancelled', a cancellation record is written
     * with the reason and who gave it, and an order.cancelled event goes onto the
     * bus. Only while NOTHING has shipped — once a single position has gone out
     * the order is partly real and this answers 422; take the remaining
     * quantities off with POST /orders/{id}/items/cancel instead, and handle what
     * already shipped as a return. It refunds nothing and returns nothing to
     * stock: payment travels through /payment-status and restocking is an
     * explicit inventories call by the orchestrator. The answer names what it
     * took off (cancellation). With dry_run true it writes and sends nothing and
     * answers what it would do, without cancelled_at and updated_at. A tenant may
     * require a reason (cancel_requires_reason), and a hold may block it
     * (on_hold_blocks = 'shipping_and_cancel'). A pending order may be cancelled.
     * A BUYER's own call reaches further back only: the buyer cancels while the
     * order is pending or placed, not acknowledged by a fulfilling system and
     * with nothing shipped — otherwise 422 order_not_cancellable, and the
     * merchant decides.
     *
     * @param string $id
     * @param ?string $cancelledBy
     * @param string|\Revenexx\Omitted|null $cancelledByOther
     * @param ?string $reason
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersCancel(string $id, ?string $cancelledBy = null, string|\Revenexx\Omitted|null $cancelledByOther = \Revenexx\Omitted::Value, ?string $reason = null, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/cancel'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($cancelledBy)) {
            $apiParams['cancelled_by'] = $cancelledBy;
        }
        if ($cancelledByOther !== \Revenexx\Omitted::Value) {
            $apiParams['cancelled_by_other'] = $cancelledByOther;
        }
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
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
     * What people have written about this order, oldest first: the service desk's
     * own notes and the messages meant for the customer, in one list. Filter by
     * ?visibility=customer to build the version a customer may see, and by
     * ?visibility=internal for the desk's own — on a back-office call the route
     * does NOT decide that for you; on a buyer's own call it does, and only the
     * customer-visible ones exist (asking for ?visibility=internal is 403
     * buyer_not_permitted). Comments are prose about the order and never move it;
     * the lifecycle lives in the event trail. Every parameter below is an exact
     * match on the column it names. `order_id` is deliberately absent: the route
     * fixes it from the path AFTER the query filter is read, so sending one is
     * accepted and then overwritten — it filters nothing.
     *
     * @param string $id
     * @param ?string $idQuery
     * @param ?string $body
     * @param ?OrderCommentVisibility $visibility
     * @param ?string $author
     * @param ?string $createdAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function ordersCommentsList(string $id, ?string $idQuery = null, ?string $body = null, ?OrderCommentVisibility $visibility = null, ?string $author = null, ?string $createdAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/comments'
        );

        $apiQuery = [];
        if (!is_null($idQuery)) {
            Client::appendQuery($apiQuery, 'id', $idQuery, 'form', true, false);
        }
        if (!is_null($body)) {
            Client::appendQuery($apiQuery, 'body', $body, 'form', true, false);
        }
        if (!is_null($visibility)) {
            Client::appendQuery($apiQuery, 'visibility', $visibility, 'form', true, false);
        }
        if (!is_null($author)) {
            Client::appendQuery($apiQuery, 'author', $author, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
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
     * Write down what happened that the state machine cannot record: what the
     * customer said on the phone, why an exception was made, what the warehouse
     * found in the box. `visibility` decides who the note is for — 'internal'
     * for the service desk, 'customer' for text meant to be shown to the buyer
     * — and it defaults to the tenant's default_comment_visibility, which is
     * 'internal' out of the box, so a note is never accidentally customer-facing.
     * Adding one writes an order.comment.added event, so the trail shows that a
     * note was made and its visibility, without copying the text onto the bus. It
     * changes nothing about the order, and it sends nothing to anybody: this
     * stores a comment, it does not email the customer. On a buyer's own call the
     * note is always 'customer' — a buyer writes to the merchant, not into the
     * desk's internal notes, and asking for 'internal' is 403
     * buyer_not_permitted. A SALES USER (a caller the rep portal or the Sales
     * Companion asserts) may write a comment when they hold
     * revenexx.orders.comments.create, and only on an order of a customer in the
     * data scope of that key, as the gateway states it: any other order is a 404,
     * as an unknown one is. The note is the merchant's side, so either visibility
     * may be chosen. The author is recorded as rep:<code> — the platform's word
     * — and an `author` in the body that names anybody else is 400
     * server_owned_field. The order.comment.added history row names the same
     * reference as its actor.
     *
     * @param string $id
     * @param string $body
     * @param ?string $author
     * @param ?OrderCommentVisibility $visibility
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersCommentsCreate(string $id, string $body, ?string $author = null, ?OrderCommentVisibility $visibility = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/comments'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($author)) {
            $apiParams['author'] = $author;
        }
        $apiParams['body'] = $body;
        if (!is_null($visibility)) {
            $apiParams['visibility'] = $visibility;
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
     * Declare the order finished, whatever the quantities say — the service was
     * delivered, the download was fetched, or an operator has decided the rest is
     * not coming. status moves to 'completed' and completed_at is stamped from
     * the server's clock. It does NOT ship anything or change the quantities, so
     * fulfillment_status stays whatever the positions make it, and an order
     * completed with lines still open shows exactly that. A completed order is
     * final: modification, shipping and cancellation all refuse afterwards, and
     * only a return may still be registered against it. The counterpart of
     * auto_complete_on = 'payment' | 'manual': something has to close an order
     * that shipping no longer closes by itself, and it is also the honest end for
     * a service or digital order that never ships. Writes an order_events row
     * 'order.completed' with via='manual'.
     *
     * @param string $id
     * @param ?bool $checkOpen
     * @param ?string $completedBy
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersComplete(string $id, ?bool $checkOpen = null, ?string $completedBy = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/complete'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($checkOpen)) {
            $apiParams['check_open'] = $checkOpen;
        }
        if (!is_null($completedBy)) {
            $apiParams['completed_by'] = $completedBy;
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
     * Everything that has ever happened to this order, oldest first: placed or
     * requested, updated, acknowledged, shipped, held, paid, returned, completed,
     * cancelled — each with the payload the action carried. This is the audit
     * trail an operator reads to answer "why is this order in this state", and it
     * is the same row the platform publishes as a domain event, so what a
     * workflow reacted to and what a person sees here cannot diverge. It is
     * append-only and this route is read-only: rows are written by the action
     * routes and there is no way to add, edit or remove one. An order's trail
     * grows for as long as the order lives, so it is paginated like every other
     * list — 'page.hasMore' says whether more of it exists. Every parameter
     * below is an exact match on the column it names; `order_id` is deliberately
     * absent, because the route fixes it from the path after the query filter is
     * read and a value sent for it is overwritten rather than honoured. The jsonb
     * column 'payload' is not offered for the same reason it is not offered on
     * the order list: the data plane answers 400 for anything that is not a whole
     * JSON document.
     *
     * @param string $id
     * @param ?string $idQuery
     * @param ?string $name
     * @param ?string $actor
     * @param ?string $idempotencyKey
     * @param ?string $createdAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function ordersEventsList(string $id, ?string $idQuery = null, ?string $name = null, ?string $actor = null, ?string $idempotencyKey = null, ?string $createdAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/events'
        );

        $apiQuery = [];
        if (!is_null($idQuery)) {
            Client::appendQuery($apiQuery, 'id', $idQuery, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($actor)) {
            Client::appendQuery($apiQuery, 'actor', $actor, 'form', true, false);
        }
        if (!is_null($idempotencyKey)) {
            Client::appendQuery($apiQuery, 'idempotency_key', $idempotencyKey, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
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
     * Stop an order from moving while a human sorts something out — a credit
     * check, a suspected fraud, an address nobody can deliver to. It sets a flag
     * with the reason attached, and the flag is deliberately ORTHOGONAL to the
     * lifecycle: the order keeps its status, its payment status and its
     * quantities, and appears on a worklist as 'held' rather than being pushed
     * into a state it will have to come back out of. How far the hold reaches is
     * the tenant's setting on_hold_blocks: shipping only, shipping and
     * cancellation (the credit-check case, where the order must move in neither
     * direction), or nothing at all, which leaves the flag advisory. Holding an
     * order twice is allowed and simply replaces the reason; releasing it is POST
     * /orders/{id}/unhold.
     *
     * @param string $id
     * @param ?string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersHold(string $id, ?string $reason = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/hold'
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
     * Take quantities off an order that is otherwise going ahead — three of the
     * ten are discontinued, one line is out of stock and the customer would
     * rather not wait. Each named quantity is booked onto its position as
     * cancelled and guarded against the OPEN quantity (ordered − shipped −
     * cancelled), so nothing already shipped can be cancelled away underneath a
     * shipment. The order's fulfillment_status is re-derived afterwards, and when
     * every position ends up fully cancelled the order itself moves to
     * 'cancelled' — which is how this becomes a full cancel by arithmetic
     * rather than by a second call. Positions are REQUIRED here, unlike on /ship
     * and /return: cancelling an entire order by omitting a field is not
     * something anybody should be able to do by accident; that is what POST
     * /orders/{id}/cancel is for. Read GET /orders/{id}/shippable for the open
     * quantity per position before calling.
     *
     * @param string $id
     * @param array $positions
     * @param ?string $cancelledBy
     * @param string|\Revenexx\Omitted|null $cancelledByOther
     * @param ?string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersItemsCancel(string $id, array $positions, ?string $cancelledBy = null, string|\Revenexx\Omitted|null $cancelledByOther = \Revenexx\Omitted::Value, ?string $reason = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/items/cancel'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($cancelledBy)) {
            $apiParams['cancelled_by'] = $cancelledBy;
        }
        if ($cancelledByOther !== \Revenexx\Omitted::Value) {
            $apiParams['cancelled_by_other'] = $cancelledByOther;
        }
        $apiParams['positions'] = $positions;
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
     * Payment is the one status dimension this app does not decide for itself: it
     * is FED IN from whatever took the money — the payments app, a PSP webhook
     * relayed by a workflow, or a finance clerk marking an invoice settled. This
     * route writes that word onto the order and records the change as an
     * order.payment_status.changed event carrying the previous value, so the
     * trail shows the sequence and not just the current state. Optionally attach
     * the provider's reference for the transaction it came from as
     * transaction_reference (payment_id, the older name, is still accepted). It
     * takes no money, refunds none and validates nothing about the amount — it
     * records a fact somebody else established, and any of the seven words may
     * follow any other. The other half of auto_complete_on = 'payment': an order
     * that has shipped in full is completed by this call when the status becomes
     * 'paid'.
     *
     * @param string $id
     * @param OrderPaymentStatus $status
     * @param ?string $paymentId
     * @param ?string $transactionReference
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersPaymentStatusUpdate(string $id, OrderPaymentStatus $status, ?string $paymentId = null, ?string $transactionReference = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/payment-status'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($paymentId)) {
            $apiParams['payment_id'] = $paymentId;
        }
        $apiParams['status'] = $status;
        if (!is_null($transactionReference)) {
            $apiParams['transaction_reference'] = $transactionReference;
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
     * The other way out of the approval queue, and not a cancellation by another
     * name: /cancel is a buyer or the merchant withdrawing an order, this is an
     * approver saying no to one that waited. A pending order becomes 'cancelled'
     * with every position cancelled in full, a cancellation record of kind
     * 'rejection' is written with the reason and the rejecting person, and
     * order.cancelled goes onto the bus with rejected_by and rejection_reason
     * added. The reason is required. Who rejected is the platform's to state —
     * the buyer's contact, or the operator the gateway names, or null for a
     * system calling as itself — and is never read from the body. The same
     * people may reject as may approve: the back office any pending order; a
     * buyer's own call needs revenexx.orders.approve, reaches only orders of the
     * buyer's own organization, and never the buyer's own order (that one they
     * cancel). A hold does not stop it, and it freezes the addresses as an
     * approval does. A retry is safe: one that died after the order was cancelled
     * but before it was announced finishes the announcement and answers 200,
     * naming whoever rejected it; any caller allowed to reject finishes such an
     * order from what it says, and only its rejecter is then answered 200 —
     * anybody else gets 422 order_not_pending. A second click by the same
     * rejecter while the first is still finishing is answered 200; once finished,
     * rejecting again is 422 order_not_pending. Only an order this route
     * cancelled is finished that way — the order's cancellation_kind says so,
     * written in the same step as the status — and one withdrawn through
     * /cancel or cut down position by position is 422 order_not_pending.
     *
     * @param string $id
     * @param string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersReject(string $id, string $reason, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/reject'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['reason'] = $reason;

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
     * Open a return case: the customer has announced goods are coming back, and
     * this is where that becomes a tracked thing with a return number of its own,
     * drawn from the tenant's return range. Positions are guarded against what
     * actually SHIPPED and is neither back nor already claimed by another open
     * return, so two returns cannot claim the same pieces. Each position carries
     * a `restock` flag saying whether the item is expected to be sellable again
     * — recorded now, acted on only when the return completes. Omitting
     * `positions` registers everything still returnable, the 'the customer sent
     * the whole delivery back' case. Nothing is booked yet: quantity_returned
     * stays where it is and the order does not move — the return starts as
     * 'registered' and travels through receive and complete or reject. Allowed on
     * a completed order, refused on a cancelled one.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param ?array $metadata
     * @param ?array $positions
     * @param ?string $reason
     * @param string|\Revenexx\Omitted|null $reasonCode
     * @param ?bool $restock
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersReturn(string $id, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, ?array $metadata = null, ?array $positions = null, ?string $reason = null, string|\Revenexx\Omitted|null $reasonCode = \Revenexx\Omitted::Value, ?bool $restock = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/return'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($positions)) {
            $apiParams['positions'] = $positions;
        }
        if (!is_null($reason)) {
            $apiParams['reason'] = $reason;
        }
        if ($reasonCode !== \Revenexx\Omitted::Value) {
            $apiParams['reason_code'] = $reasonCode;
        }
        if (!is_null($restock)) {
            $apiParams['restock'] = $restock;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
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
     * What a return dialog needs before it can offer anything: per position, what
     * shipped, what came back, what open returns already claim and what is left
     * to take back, plus one boolean saying whether a return would be accepted at
     * all. Reach for it to offer a line and quantity selection for a partial
     * return instead of subtracting the quantities client-side. It changes
     * nothing and books nothing — it is the question POST /orders/{id}/return
     * answers with an action. The read half of orders.return: the budget per
     * position (shipped − returned − claimed by registered or received
     * returns) and the two guards (cancelled order, pending approval) are the
     * SAME code the return route runs, so what this answers and what that accepts
     * cannot drift. A completed order still answers positions, because goods come
     * back after the sale is over. A discount placed as a position of its own is
     * money, not goods, and is not listed.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function ordersReturnable(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/returnable'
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
     * Accept the return and close the case: the goods are taken back on the
     * order's books and the settlement is recorded as one of the published words
     * — refunded, credited, replaced and so on. This is the step a refund or a
     * credit note hangs off, and the only step that moves quantity_returned. It
     * does not refund money and does not put stock back itself: the answer's
     * 'restock' array names what the orchestrator should hand to
     * inventories.restock, and payment travels through /payment-status. Once
     * completed the return is final — receive, complete and reject all refuse
     * afterwards. The goods accounting moves here and nowhere else:
     * quantity_returned is booked onto each position, completed_at is stamped by
     * the SERVER, and positions flagged restock are reported back in the answer's
     * 'restock' array for the orchestrator's inventories.restock call.
     * 'resolution' is validated against the settlement words this app publishes
     * (refund, partial_refund, replacement, repair, store_credit — see GET
     * /orders/vocabularies/return-resolutions); anything else is refused rather
     * than stored as a word no reader knows. It is checked before the positions
     * are booked, so a rejected value leaves nothing behind. The refunds of all
     * completed returns of one order together never exceed its grand_total: a
     * refund_total that would cross it is 422 refund_exceeds_order, checked
     * before anything is booked.
     *
     * @param string $id
     * @param string $rid
     * @param OrderReturnSettlement|\Revenexx\Omitted|null $resolution
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersReturnsComplete(string $id, string $rid, OrderReturnSettlement|\Revenexx\Omitted|null $resolution = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{rid}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($rid, false, false))],
            '/v1/orders/{id}/returns/{rid}/complete'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($resolution !== \Revenexx\Omitted::Value) {
            $apiParams['resolution'] = $resolution;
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
     * The goods-in scan: the parcel is physically back, warehouse staff have it
     * in their hands, and nobody has decided yet whether the customer gets their
     * money. It moves the return from 'registered' to 'received' and stamps
     * received_at, which is what separates 'announced' from 'here' on a returns
     * worklist. It books nothing — quantity_returned is written by the complete
     * step and by nothing else — so a return that arrives damaged can still be
     * rejected afterwards. Only a registered return can be received; a second
     * call, or one against a settled return, is a 422. This step is skippable: a
     * return may be completed straight from 'registered' where a merchant does
     * not scan goods in.
     *
     * @param string $id
     * @param string $rid
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersReturnsReceive(string $id, string $rid, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{rid}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($rid, false, false))],
            '/v1/orders/{id}/returns/{rid}/receive'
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
     * Close the case against the customer: the goods came back used, outside the
     * window, or were never covered in the first place. The return moves to
     * 'rejected', rejected_at is stamped, and the refusal is recorded either as
     * one of the published refusal words or as a sentence somebody wrote about
     * this one return. The order is untouched — the quantities still count as
     * shipped and not returned, which is the point: a rejected return must leave
     * the books exactly as they were. Rejection is final, and it says nothing
     * about where the physical goods go. Nothing is booked onto the positions.
     * 'resolution' is validated against the refusal words (wear_and_tear,
     * not_returnable); 'reason' stays free text — a sentence about this one
     * return rather than a value out of a set — and is what is stored when no
     * resolution is named.
     *
     * @param string $id
     * @param string $rid
     * @param ?string $reason
     * @param OrderReturnRefusal|\Revenexx\Omitted|null $resolution
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersReturnsReject(string $id, string $rid, ?string $reason = null, OrderReturnRefusal|\Revenexx\Omitted|null $resolution = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{rid}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($rid, false, false))],
            '/v1/orders/{id}/returns/{rid}/reject'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($reason)) {
            $apiParams['reason'] = $reason;
        }
        if ($resolution !== \Revenexx\Omitted::Value) {
            $apiParams['resolution'] = $resolution;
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
     * Book goods out: which positions and how much of each, with the carrier and
     * the tracking code that go to the customer. It draws a delivery-note number
     * from the tenant's delivery range, books quantity_shipped onto every named
     * position, re-derives the order's fulfillment_status from the arithmetic
     * (unfulfilled → partial → fulfilled) and emits order.shipment.created.
     * Omitting `positions` means everything still open, in full, which is the
     * ordinary 'send the rest' case and the only one a UI without a line editor
     * can express; the answer always names the quantities that actually went out.
     * It does not print a label, buy postage or notify anybody — a shipping
     * workflow reacts to the event. Whether a full shipment CLOSES the order is
     * the tenant's call (setting auto_complete_on): 'shipment' completes it here,
     * 'payment' leaves it in_fulfillment until payment_status becomes paid,
     * 'manual' waits for orders.complete. The order.completed event follows the
     * order, so it is only emitted when the order actually completed.
     *
     * @param string $id
     * @param ?string $carrier
     * @param ?string $carrierCode
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param ?array $metadata
     * @param ?string $number
     * @param ?array $positions
     * @param ?string $shippedAt
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?string $trackingCode
     * @param ?string $trackingUrl
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersShip(string $id, ?string $carrier = null, ?string $carrierCode = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, ?array $metadata = null, ?string $number = null, ?array $positions = null, ?string $shippedAt = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?string $trackingCode = null, ?string $trackingUrl = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/ship'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($carrier)) {
            $apiParams['carrier'] = $carrier;
        }
        if (!is_null($carrierCode)) {
            $apiParams['carrier_code'] = $carrierCode;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($number)) {
            $apiParams['number'] = $number;
        }
        if (!is_null($positions)) {
            $apiParams['positions'] = $positions;
        }
        if (!is_null($shippedAt)) {
            $apiParams['shipped_at'] = $shippedAt;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($trackingCode)) {
            $apiParams['tracking_code'] = $trackingCode;
        }
        if (!is_null($trackingUrl)) {
            $apiParams['tracking_url'] = $trackingUrl;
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
     * What a shipment dialog needs before it can offer anything: the open
     * quantity per position, and one boolean saying whether a shipment would be
     * accepted at all. Reach for it to fill a picking screen or to decide whether
     * a 'create shipment' button is enabled, instead of subtracting the
     * quantities client-side. It changes nothing and books nothing — it is the
     * question POST /orders/{id}/ship answers with an action. The read half of
     * orders.ship. The open quantity per position and the two guards
     * (cancelled/completed order, hold) are the SAME code the ship route runs, so
     * what this answers and what that accepts cannot drift — a client
     * subtracting the quantities itself eventually offers a shipment the server
     * refuses, or one it should have refused. 'shippable' is false with a
     * 'blocked_reason' when the order is held, cancelled, completed, still
     * pending approval or has nothing open. A discount placed as a position of
     * its own is money, not goods, and is not listed.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function ordersShippable(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/shippable'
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
     * The whole of the release: the flag comes off, the reason is cleared, and an
     * order.unheld event says the order may move again. Whatever the hold was
     * blocking — shipping, and cancellation on tenants configured that way —
     * is accepted from this call on. It restores nothing else and skips nothing:
     * the order continues from exactly the status and quantities it had when it
     * was held, and any shipping that was due meanwhile still has to be done by
     * hand. An order that is not on hold answers 422 rather than pretending to
     * release one, so this is safe to give to a worklist and not to a loop that
     * calls it blindly.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function ordersUnhold(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/orders/{id}/unhold'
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
