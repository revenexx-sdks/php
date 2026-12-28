<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\CartStatus;
use Revenexx\Enums\CartMergeStrategy;
use Revenexx\Enums\CartOrderingChannel;
use Revenexx\Enums\CartsVocabulariesGetName;

class Carts extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The cart index, and the route a storefront resumes a session with:
     * `?contact_id=…` for a customer's carts, `?session_key=…` for a guest's,
     * and `?is_current=true` alongside one of those two for the single cart
     * carts.activate last marked — this list is the ONLY place that flag can be
     * read back, and on its own the filter selects every current cart in the
     * tenant. Filters are exact equality and never a search, unknown keys are
     * dropped rather than refused, and `filter` echoes what was understood. Each
     * row carries its own stored totals — `item_count` is the sum of the line
     * QUANTITIES, not the number of lines — but never its lines: those are one
     * call per cart. With no filter at all this is every cart the tenant holds,
     * paged, which is a report rather than a session lookup.
     *
     * @param ?string $id
     * @param ?string $name
     * @param ?CartStatus $status
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $sessionKey
     * @param ?bool $isGuest
     * @param ?string $channelId
     * @param ?string $currency
     * @param ?bool $isCurrent
     * @param ?int $itemCount
     * @param ?float $subtotal
     * @param ?float $discountTotal
     * @param ?float $shippingTotal
     * @param ?float $taxTotal
     * @param ?float $grandTotal
     * @param ?string $shippingMethod
     * @param ?string $totalsComputedAt
     * @param ?string $abandonedAt
     * @param ?string $orderedAt
     * @param ?string $orderRef
     * @param ?string $mergedIntoCartId
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?float $chargeTotal
     * @param ?float $chargeShownTotal
     * @throws RevenexxException
     * @return array
     */
    public function cartsList(?string $id = null, ?string $name = null, ?CartStatus $status = null, ?string $contactId = null, ?string $organizationId = null, ?string $sessionKey = null, ?bool $isGuest = null, ?string $channelId = null, ?string $currency = null, ?bool $isCurrent = null, ?int $itemCount = null, ?float $subtotal = null, ?float $discountTotal = null, ?float $shippingTotal = null, ?float $taxTotal = null, ?float $grandTotal = null, ?string $shippingMethod = null, ?string $totalsComputedAt = null, ?string $abandonedAt = null, ?string $orderedAt = null, ?string $orderRef = null, ?string $mergedIntoCartId = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null, ?float $chargeTotal = null, ?float $chargeShownTotal = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/carts'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }
        if (!is_null($isGuest)) {
            Client::appendQuery($apiQuery, 'is_guest', $isGuest, 'form', true, false);
        }
        if (!is_null($channelId)) {
            Client::appendQuery($apiQuery, 'channel_id', $channelId, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($isCurrent)) {
            Client::appendQuery($apiQuery, 'is_current', $isCurrent, 'form', true, false);
        }
        if (!is_null($itemCount)) {
            Client::appendQuery($apiQuery, 'item_count', $itemCount, 'form', true, false);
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
        if (!is_null($taxTotal)) {
            Client::appendQuery($apiQuery, 'tax_total', $taxTotal, 'form', true, false);
        }
        if (!is_null($grandTotal)) {
            Client::appendQuery($apiQuery, 'grand_total', $grandTotal, 'form', true, false);
        }
        if (!is_null($chargeTotal)) {
            Client::appendQuery($apiQuery, 'charge_total', $chargeTotal, 'form', true, false);
        }
        if (!is_null($chargeShownTotal)) {
            Client::appendQuery($apiQuery, 'charge_shown_total', $chargeShownTotal, 'form', true, false);
        }
        if (!is_null($shippingMethod)) {
            Client::appendQuery($apiQuery, 'shipping_method', $shippingMethod, 'form', true, false);
        }
        if (!is_null($totalsComputedAt)) {
            Client::appendQuery($apiQuery, 'totals_computed_at', $totalsComputedAt, 'form', true, false);
        }
        if (!is_null($abandonedAt)) {
            Client::appendQuery($apiQuery, 'abandoned_at', $abandonedAt, 'form', true, false);
        }
        if (!is_null($orderedAt)) {
            Client::appendQuery($apiQuery, 'ordered_at', $orderedAt, 'form', true, false);
        }
        if (!is_null($orderRef)) {
            Client::appendQuery($apiQuery, 'order_ref', $orderRef, 'form', true, false);
        }
        if (!is_null($mergedIntoCartId)) {
            Client::appendQuery($apiQuery, 'merged_into_cart_id', $mergedIntoCartId, 'form', true, false);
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
     * Opens an empty cart. The one thing it requires is an OWNER — `contact_id`
     * for a signed-in customer or `session_key` for a guest, never neither: that
     * is a database check on the table, and this route refuses it first with a
     * 400 so the caller gets a sentence rather than a constraint name. Everything
     * else is defaulted: the name 'Cart', status 'active', both totals 0, and the
     * currency from the market's `default_currency` setting — resolved once and
     * WRITTEN to the cart, so every amount the cart ever holds is read in the
     * code it was opened in. The market: a cart opened with `X-Revenexx-Market`
     * belongs to that market — the platform's scope assignment, read back
     * through `?select=*,scopes`, and what decides which market's settings,
     * retention included, the cart runs on. Without the header the cart belongs
     * to no market and is global. The code is trimmed and lowercased; a header
     * that is no market code leaves the cart global. Whether the tenant has that
     * market is not checked. No column of a cart is unique, so one owner may hold
     * as many carts as they like — unless the tenant's `multi_cart_enabled` is
     * off, in which case a second ACTIVE cart for the same owner answers 409
     * naming the cart that already exists, because a storefront that hit that
     * wants to fill THAT cart. Send `is_current: true` to have the new cart made
     * current in the same call, which clears the flag on every sibling of the
     * same owner. Lines are added afterwards, one call each or one bulk replace.
     *
     * @param array|\Revenexx\Omitted|null $attribution
     * @param string|\Revenexx\Omitted|null $channelId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $currency
     * @param bool|\Revenexx\Omitted|null $isCurrent
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $name
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $sessionKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsCreate(array|\Revenexx\Omitted|null $attribution = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $isCurrent = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sessionKey = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/carts'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($attribution !== \Revenexx\Omitted::Value) {
            $apiParams['attribution'] = $attribution;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($isCurrent !== \Revenexx\Omitted::Value) {
            $apiParams['is_current'] = $isCurrent;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($sessionKey !== \Revenexx\Omitted::Value) {
            $apiParams['session_key'] = $sessionKey;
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
     * The login call, and the one route that turns a guest into a customer: every
     * ACTIVE cart of one session_key is handed to a contact_id, which is what a
     * storefront fires the moment somebody signs in with a basket already filled.
     * There are two ways it can land, and the body picks between them. Without a
     * target_cart_id the session carts are ADOPTED as they stand — same carts,
     * same lines, contact_id set and session_key cleared, nothing copied and
     * nothing closed. With a target_cart_id they are instead folded into that
     * cart, which survives while each session cart is closed as status merged;
     * 'adopted' and 'merged' in the answer say which of the two happened to each
     * one. With a target cart, cart_merge_strategy decides what happens to the
     * target's OWN lines: 'merge' keeps them and folds the session lines in,
     * 'replace' clears them first. 'strategy' overrides it for one call (merge |
     * replace); the answer always echoes which one ran and how many lines a
     * replace removed.
     *
     * @param string $contactId
     * @param string $sessionKey
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param CartMergeStrategy|\Revenexx\Omitted|null $strategy
     * @param string|\Revenexx\Omitted|null $targetCartId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsClaim(string $contactId, string $sessionKey, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, CartMergeStrategy|\Revenexx\Omitted|null $strategy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $targetCartId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/carts/claim'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        $apiParams['session_key'] = $sessionKey;
        if ($strategy !== \Revenexx\Omitted::Value) {
            $apiParams['strategy'] = $strategy;
        }
        if ($targetCartId !== \Revenexx\Omitted::Value) {
            $apiParams['target_cart_id'] = $targetCartId;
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
     * The open carts of one customer (`organization_id`), last changed first, for
     * a customer's page in the Sales Portal and the Sales Companion (RAD-709):
     * which buyer holds each, how many pieces, what it comes to, and when it was
     * last changed. A summary, never the cart: no lines, no voucher codes, no
     * session key, no attribution, no metadata. `status` is `active` (default),
     * `abandoned`, or both. `item_count` is the sum of the line QUANTITIES.
     * Amounts are in the cart's `currency`: `subtotal`, `discount_total` and
     * `shipping_total` are net, `grand_total` is the total with tax, and
     * `net_total` is `grand_total` less `tax_total`; a total the cart never
     * computed is null. `contact_name` is the buyer's name as the customers app
     * holds it, read on every call; null when the cart has no contact or the name
     * could not be had, and the cart is listed either way. A SALES USER (holding
     * revenexx.carts.read) reads only the customers in that key's data scope: a
     * customer outside it answers an empty list. A buyer is refused: this read
     * crosses buyers.
     *
     * @param string $organizationId
     * @param ?string $status
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function cartsForOrganization(string $organizationId, ?string $status = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/carts/for-organization'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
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
     * Which promotion and voucher codes the buyers' open carts still hold, and
     * how many carts hold each. Promotions asks this before it deletes a
     * promotion for good (RAD-247): a code typed into a cart that can still
     * become an order would point at nothing once the promotion is gone. Open
     * means `active` or `abandoned` (abandoned is reversible) unless `status`
     * says otherwise. A code is matched trimmed and case-insensitively and
     * reported in that form, upper-cased — a tenant whose codes are
     * case-sensitive gets a count that is at worst too high. `code` narrows the
     * answer to the codes asked about; without it every held code is listed.
     * `carts` counts the distinct carts behind the listed codes across all pages.
     * Codes come sorted, paged like every list here. A read for the back office
     * and for other apps: the answer names no cart and no owner.
     *
     * @param ?string $code
     * @param ?string $status
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function cartsHeldCodes(?string $code = null, ?string $status = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/carts/held-codes'
        );

        $apiQuery = [];
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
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
     * Two sweeps in one pass. abandon_after_minutes marks active carts that have
     * sat untouched past the window as abandoned (stamping abandoned_at, which
     * nothing else in the platform ever sets — without this the abandonment
     * funnel is empty by construction, not empty because nobody abandons carts).
     * cart_ttl_days / guest_cart_ttl_days then DELETE carts past their retention
     * window, line items included; both default to 0 (never), and an 'ordered'
     * cart is never touched at any setting because it is the source record of a
     * sale. Send dry_run to get the same counts and cart ids while writing
     * nothing. The platform runs this per installed tenant on the schedule; it is
     * idempotent, so calling it by hand between ticks is safe.
     *
     * @param bool|\Revenexx\Omitted|null $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsMaintenanceRun(bool|\Revenexx\Omitted|null $dryRun = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/carts/maintenance/run'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($dryRun !== \Revenexx\Omitted::Value) {
            $apiParams['dry_run'] = $dryRun;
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
     * Which of the two carts survives is the whole question, and the answer is
     * the TARGET: the source's lines are COPIED into the target, the target keeps
     * every line it already had, its totals are recomputed, and it is the cart
     * the caller goes on using. Nothing is replaced and nothing is moved — the
     * source keeps its own line rows and is closed with status 'merged' and
     * `merged_into_cart_id` pointing at the target, so a merged cart stays
     * readable as the record of what went where. On the way in, a plain product
     * line with the same product/sku AND the same `unit_price` as a line already
     * in the target adds its quantity to that line; configured and custom lines
     * always land as new ones. Both carts must be active, must differ and must be
     * priced in the same currency — the lines carry their amounts across and
     * nothing converts them (409) — and the tenant's line limits are enforced
     * on the target as the copies land (422). Reach for carts.merge_into where
     * the caller holds one cart id and not two.
     *
     * @param string $sourceCartId
     * @param string $targetCartId
     * @param ?string $sessionKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsMerge(string $sourceCartId, string $targetCartId, ?string $sessionKey = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/carts/merge'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

        $apiParams = [];
        $apiParams['source_cart_id'] = $sourceCartId;
        $apiParams['target_cart_id'] = $targetCartId;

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
     * The operator's create: an order taken by phone, fax, mail or in the field
     * starts here. It opens an ordinary active cart OWNED BY THE CONTACT, booked
     * to the organization, with how the order arrived and the operator's note in
     * `metadata` (`on_behalf`, `ordering_channel`, `note`, `opened_at`). Every
     * rule of carts.create applies unchanged — the currency resolved once and
     * written, the market taken from `X-Revenexx-Market`, and a second active
     * cart refused with 409 while `multi_cart_enabled` is off. The cart is never
     * made current, so the buyer's own basket stays where it was. Lines follow
     * through carts.items.priced, which prices them for this customer as the shop
     * would; the checkout is the one every stored cart takes, procurement's
     * submit-cart, which applies the customer's approval rules and budgets and
     * places the order. A request acting FOR a contact is refused with 403: a
     * buyer opens their own carts through carts.create.
     *
     * @param string $contactId
     * @param ?CartOrderingChannel $channel
     * @param string|\Revenexx\Omitted|null $channelId
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $name
     * @param string|\Revenexx\Omitted|null $note
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsOnBehalf(string $contactId, ?CartOrderingChannel $channel = null, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/carts/on-behalf'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($channel)) {
            $apiParams['channel'] = $channel;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        $apiParams['contact_id'] = $contactId;
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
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
     * Discovery for the vocabulary routes: every enum this app publishes, each as
     * its name, its title and its description and nothing else. The VALUES are
     * deliberately not here — this is the index a client builds a menu from,
     * and one call per vocabulary fills it. Names: io-apply-modes, io-directions,
     * io-entities, io-formats, item-types, statuses. Fetch one with GET
     * /carts/vocabularies/{name}; a client holding the qualified pair
     * 'carts.<name>' builds that URL from the pair alone.
     *
     * @throws RevenexxException
     * @return array
     */
    public function cartsVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/carts/vocabularies'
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
     * One vocabulary with its values filled in — every value permitted by the
     * column behind it, each carrying the key the database stores, a human title,
     * a description where one was written and the badge tone a UI should render
     * it in, which is everything a select or a status chip needs from one call.
     * The values are read out of the column's CHECK constraint, so the served set
     * IS the enforced set and the two cannot drift — a value added to the
     * constraint appears here even before anyone labels it, titled from its own
     * key. Values come back in constraint order, which is the order a select
     * should offer. 'closed' says the set is exhaustive, so a value outside it is
     * stale data rather than a missing label. Names: io-apply-modes,
     * io-directions, io-entities, io-formats, item-types, statuses.
     *
     * @param CartsVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function cartsVocabulariesGet(CartsVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/carts/vocabularies/{name}'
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
     * Removes the cart row and, through the `on delete cascade` on
     * `cart_items.cart_id`, every line in it. There is no soft delete and no
     * undo. One status is protected and it is protected permanently: an 'ordered'
     * cart is the source record of a sale — the order carries its id in
     * `cart_id` and the order.placed event records it — so this route refuses
     * it with 400 and there is no flag, no force and no lifecycle route that
     * makes it deletable. Do not go looking for one. 'active', 'abandoned' and
     * 'merged' are all deletable, which is deliberate and is the same set the
     * cart-maintenance sweep removes on a retention window: clearing out
     * abandoned guest carts is the main thing anyone deletes a cart for, and a
     * merged cart's lines were COPIED into the target, which still holds them.
     * Deleting a cart that other carts were merged INTO is not refused either:
     * `merged_into_cart_id` is a foreign key with ON DELETE SET NULL, so those
     * carts stay 'merged' and their pointer is cleared to null — the retention
     * sweep does the same, so this is a property of the column and not of this
     * route. Each of them is an update of its row, so each publishes a
     * `cart.updated` that no caller wrote. For a cart a buyer simply walked away
     * from, carts.abandon keeps the row and the funnel; for deleting on a
     * retention window, the cart-maintenance sweep does it per market and can be
     * asked first with `dry_run`.
     *
     * @param string $id
     * @param ?string $sessionKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsDelete(string $id, ?string $sessionKey = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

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
     * One cart with its owner, its totals and its lifecycle stamps — and none
     * of its lines: those are a separate call (`GET /carts/{cart_id}/items`),
     * because a cart row is small and a filled cart is not. The two totals are
     * derived and stored, never taken from a caller: `item_count` is the sum of
     * the line QUANTITIES rather than the number of lines (two lines of five
     * pieces answer 10, not 2) and `subtotal` the sum of the line totals, net of
     * shipping and tax; both are recomputed after every line write. `status` says
     * what may still be done — only an 'active' cart accepts a write of any
     * kind, 'abandoned' is the one reversible ending, and a 'merged' cart carries
     * `merged_into_cart_id`, which is the trail to the cart its lines were copied
     * into.
     *
     * @param string $id
     * @param ?string $sessionKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsGet(string $id, ?string $sessionKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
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
     * The columns a cart's own editing screen owns — `name`, `currency`,
     * `channel_id`, `metadata` and `voucher_codes` — and the pricing the
     * storefront hands in after asking promotions and shipping: `discount_lines`,
     * `shipping_total`, `shipping_method`. A change to the vouchers or the
     * pricing recomputes `discount_total`, `tax_total`, `grand_total` and
     * `totals_computed_at`; those four are the cart's own and a payload naming
     * one answers 400 `server_owned_field`. Everything else about a cart is
     * either derived or a lifecycle move, and both are deliberately out of reach
     * here — `item_count` and `subtotal` are recomputed from the lines,
     * `status` travels through the action routes (activate, abandon, reopen,
     * order, merge) so that every transition is guarded, and a cart's market is
     * the platform's scope assignment, set when the cart is opened, rather than a
     * field of the row. A payload carrying none of the four answers 400 rather
     * than storing nothing quietly, so a caller never believes an ignored field
     * was saved. The owner is not updatable either: a guest cart becomes a
     * customer's through carts.claim. One of the four has a guard behind it:
     * `currency` re-denominates every amount in the cart, lines included, so it
     * is accepted only while the cart holds no money and answers 409 once it
     * does.
     *
     * @param string $id
     * @param ?string $sessionKey
     * @param array|\Revenexx\Omitted|null $attribution
     * @param string|\Revenexx\Omitted|null $channelId
     * @param ?string $currency
     * @param array|\Revenexx\Omitted|null $discountLines
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $shippingMethod
     * @param ?float $shippingTotal
     * @param array|\Revenexx\Omitted|null $voucherCodes
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsUpdate(string $id, ?string $sessionKey = null, array|\Revenexx\Omitted|null $attribution = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, ?string $currency = null, array|\Revenexx\Omitted|null $discountLines = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $shippingMethod = \Revenexx\Omitted::Value, ?float $shippingTotal = null, array|\Revenexx\Omitted|null $voucherCodes = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

        $apiParams = [];
        if ($attribution !== \Revenexx\Omitted::Value) {
            $apiParams['attribution'] = $attribution;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($discountLines !== \Revenexx\Omitted::Value) {
            $apiParams['discount_lines'] = $discountLines;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($shippingMethod !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_method'] = $shippingMethod;
        }
        if (!is_null($shippingTotal)) {
            $apiParams['shipping_total'] = $shippingTotal;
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
     * The by-hand half of the abandonment funnel: an active cart becomes
     * 'abandoned', `abandoned_at` is stamped, and `is_current` is cleared — so
     * its owner is left with no current cart until another one is activated.
     * Nothing else in the platform writes `abandoned_at`; the only other writer
     * is the cart-maintenance sweep, which does exactly this once a cart has sat
     * untouched past the market's `abandon_after_minutes`. This is the one
     * reversible ending: the lines are untouched throughout and carts.reopen
     * takes the cart back. Only an active cart can be abandoned — an ordered or
     * merged cart is already finished and answers 400 naming the status it
     * actually holds.
     *
     * @param string $id
     * @param ?string $sessionKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsAbandon(string $id, ?string $sessionKey = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}/abandon'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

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
     * Activate writes exactly one thing: `is_current` on this cart, cleared on
     * every other cart of the same owner (the same contact_id, or the same
     * session_key). It does NOT change the status — an active cart stays
     * active, and only an active cart may be made current. Read it back with `GET
     * /carts?is_current=true` plus the owner: that filter is the only way to see
     * what this route wrote, and a storefront resuming a session is its main
     * caller. The flag is cleared again by abandoning, ordering or merging the
     * cart, so an owner can legitimately have no current cart at all.
     *
     * @param string $id
     * @param ?string $sessionKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsActivate(string $id, ?string $sessionKey = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}/activate'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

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
     * Asks every app the merchant switched on in the market's `charge_types`
     * setting what it charges for this cart as it stands, stores the answer as
     * `charge_lines`, recomputes the bill and answers the cart (RAD-717). Every
     * line write already does this; call it when nothing about the lines changed
     * and the answer may have: before checkout, after a login changed who is
     * buying, or after a provider could not answer (`charges_status.complete`
     * false). Each provider is asked at `POST /v1/{provider}/charges/quote` with
     * the cart's lines (contract `charges/1`). A provider that fails does not
     * fail the call: its charges are left out and `charges_status` names it. A
     * market with no charge type switched on asks nobody and changes nothing.
     * Only an active cart: an ordered cart keeps the charges it was booked with.
     *
     * @param string $id
     * @param ?string $sessionKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsCharges(string $id, ?string $sessionKey = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}/charges'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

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
     * Identical to carts.merge, with the SOURCE taken from the path — which is
     * what makes the merge reachable from anything holding one cart and only one:
     * a Cockpit row action, a detail page, a storefront session. The cart in the
     * path is therefore the one that ends: its lines are copied into the
     * `target_cart_id` named in the body, that target keeps its own lines and
     * survives, and the path cart is closed with status 'merged' and
     * `merged_into_cart_id` pointing at it. Getting the two the wrong way round
     * is the mistake this route exists to make hard, so read the path id as "the
     * cart I am giving away". Both carts must be active, must differ and must be
     * priced in the same currency.
     *
     * @param string $id
     * @param string $targetCartId
     * @param ?string $sessionKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsMergeInto(string $id, string $targetCartId, ?string $sessionKey = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}/merge-into'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

        $apiParams = [];
        $apiParams['target_cart_id'] = $targetCartId;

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
     * The hand-over to order management, and the end of the cart as a workspace:
     * an ACTIVE cart becomes 'ordered', ordered_at is stamped, and the order_ref
     * the call carries — order management's own number for the order this cart
     * became — is stored on the cart, which is what lets anyone filter their
     * way from an order number back to the cart behind it. Nothing moves out of
     * 'ordered' afterwards, and no route will delete it. The conversion applies
     * the two tenant decisions a cart cannot make for itself. price_snapshot_mode
     * (snapshot | live) settles which of a line's two prices is charged — the
     * snapshot the buyer was shown, or the current unit_price — and the cart's
     * subtotal is rewritten to match, so cart and order can never disagree;
     * 'pricing' reports the mode, the lines it rewrote and the subtotal on both
     * sides. convert_reserves_stock (never | request | require) decides whether
     * inventories is asked to hold the lines; at 'require' a refusal answers 409
     * and the cart stays active and unchanged. The reservation is attempted
     * BEFORE anything is written.
     *
     * @param string $id
     * @param ?string $sessionKey
     * @param string|\Revenexx\Omitted|null $orderRef
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsOrder(string $id, ?string $sessionKey = null, string|\Revenexx\Omitted|null $orderRef = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}/order'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

        $apiParams = [];
        if ($orderRef !== \Revenexx\Omitted::Value) {
            $apiParams['order_ref'] = $orderRef;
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
     * Takes an abandoned cart back to 'active' with its lines exactly as they
     * were — what a storefront calls when a buyer follows a recovery mail, and
     * the way out of the 400 a write gets on a cart the maintenance sweep closed
     * while nobody was looking. It also CLEARS `abandoned_at`, so a cart that was
     * abandoned and reopened leaves nothing behind in the funnel: the funnel
     * counts carts that are still abandoned, not carts that ever were. It does
     * not restore `is_current` — a reopened cart is active but not current
     * until carts.activate says so. Only an abandoned cart may be reopened;
     * 'ordered' and 'merged' are final and answer 400 naming the status the cart
     * holds.
     *
     * @param string $id
     * @param ?string $sessionKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsReopen(string $id, ?string $sessionKey = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}/reopen'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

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
     * What a checkout calls before it states what an order costs. A line holds
     * the price it was written with, days ago or by a buyer's browser; this asks
     * the products and prices apps for every article once more, in one call each,
     * writes what changed, asks the charge providers again, recomputes the bill
     * and answers the cart WITH its lines, each saying where its price comes
     * from. Prices are asked for the acting buyer and their company, else for the
     * cart's, in the market the call names, else in the cart's own. A price an
     * operator agreed stays from the agreed quantity on. A line nobody can price
     * (a custom or configured line, an article on request, one the catalogue no
     * longer knows) is left as it was and named in `pricing.unpriced` with the
     * reason: whether it stops an order is the checkout's decision. The answered
     * lines are the ones that were priced; a quantity changed meanwhile is asked
     * again once, and a cart that keeps changing answers 409. A cart that names
     * no company is booked to the acting buyer's. Discounts and shipping stay as
     * the storefront handed them in. Safe to repeat.
     *
     * @param string $id
     * @param ?string $sessionKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function cartsReprice(string $id, ?string $sessionKey = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/carts/{id}/reprice'
        );

        $apiQuery = [];
        if (!is_null($sessionKey)) {
            Client::appendQuery($apiQuery, 'session_key', $sessionKey, 'form', true, false);
        }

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
