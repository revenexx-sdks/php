<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PaymentMethodKind;
use Revenexx\Enums\PaymentFeeType;

class PaymentsMethods extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every method this tenant has configured, enabled or not — what the
     * Cockpit's Payment methods screen shows and how an integration finds out
     * which codes exist. It answers CONFIGURATION, never an offer: nothing here
     * is evaluated against a buyer, so a method restricted to Germany, one whose
     * order-value bounds exclude this basket and one whose PSP was never set up
     * all come back the same way. The call a checkout makes is POST
     * /payments/methods/eligible. Rows come back in whatever order the database
     * returns them, so a storefront-shaped list needs `?order=position.asc` —
     * `position` is the merchant's intended sequence and nothing sorts by it here
     * on its own.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $code
     * @param ?PaymentMethodKind $kind
     * @param ?bool $enabled
     * @param ?string $provider
     * @throws RevenexxException
     * @return array
     */
    public function paymentsMethodsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $code = null, ?PaymentMethodKind $kind = null, ?bool $enabled = null, ?string $provider = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/payments/methods'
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
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($enabled)) {
            Client::appendQuery($apiQuery, 'enabled', $enabled, 'form', true, false);
        }
        if (!is_null($provider)) {
            Client::appendQuery($apiQuery, 'provider', $provider, 'form', true, false);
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
     * Adds a line a checkout can offer. A create cannot omit `code` and `name`;
     * every other column is optional or defaulted by the database. Two rows of
     * this tenant may not share `code` — that is the 409. Two defaults are
     * worth knowing before the first call: `enabled` is false, so a new method
     * reaches no checkout until it is switched on, and `kind` is 'self_managed'
     * — a card or wallet method needs `kind: "psp"` plus a `provider` the
     * catalog carries, or it falls back to the tenant's `default_provider` at
     * payment time and fails there if none is set. The `code` is the value every
     * payment, every checkout and every ERP will name this method by from now on,
     * and once a single payment has been made under it a rename is refused with
     * 409: choose it once.
     *
     * @param string $code
     * @param string $name
     * @param array|\Revenexx\Omitted|null $countries
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $enabled
     * @param ?float $feeAmount
     * @param ?string $feeCurrency
     * @param ?PaymentFeeType $feeType
     * @param ?PaymentMethodKind $kind
     * @param array|\Revenexx\Omitted|null $labels
     * @param float|\Revenexx\Omitted|null $maxOrderValue
     * @param array|\Revenexx\Omitted|null $metadata
     * @param float|\Revenexx\Omitted|null $minOrderValue
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $provider
     * @param string|\Revenexx\Omitted|null $providerMethod
     * @param array|\Revenexx\Omitted|null $segments
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsMethodsCreate(string $code, string $name, array|\Revenexx\Omitted|null $countries = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $enabled = null, ?float $feeAmount = null, ?string $feeCurrency = null, ?PaymentFeeType $feeType = null, ?PaymentMethodKind $kind = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $maxOrderValue = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $minOrderValue = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $provider = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $providerMethod = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $segments = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/payments/methods'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if ($countries !== \Revenexx\Omitted::Value) {
            $apiParams['countries'] = $countries;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($feeAmount)) {
            $apiParams['fee_amount'] = $feeAmount;
        }
        if (!is_null($feeCurrency)) {
            $apiParams['fee_currency'] = $feeCurrency;
        }
        if (!is_null($feeType)) {
            $apiParams['fee_type'] = $feeType;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($maxOrderValue !== \Revenexx\Omitted::Value) {
            $apiParams['max_order_value'] = $maxOrderValue;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($minOrderValue !== \Revenexx\Omitted::Value) {
            $apiParams['min_order_value'] = $minOrderValue;
        }
        $apiParams['name'] = $name;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($provider !== \Revenexx\Omitted::Value) {
            $apiParams['provider'] = $provider;
        }
        if ($providerMethod !== \Revenexx\Omitted::Value) {
            $apiParams['provider_method'] = $providerMethod;
        }
        if ($segments !== \Revenexx\Omitted::Value) {
            $apiParams['segments'] = $segments;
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
     * Tenants seeded on 5.1.0 to 5.1.2 carry each seeded method's plain
     * `description` copied into `descriptions.de` (and into `en` for card). A
     * language line wins over the plain one, so editing the plain description
     * changed nothing in that language's shop. This removes every `descriptions`
     * language whose line is exactly the method's `description`, and writes
     * `descriptions: null` when none is left; a shop shows the same text
     * afterwards, from the fallback. A line that differs by a single character is
     * the merchant's and is kept. Dry-run by default — reports what it would
     * remove and changes nothing until apply:true. `limit` methods a run in id
     * order; `after` continues from the `next` of the previous run. Idempotent: a
     * method without a copy is never written, not even its `updated_at`, so a
     * second run reports 0.
     *
     * @param string|\Revenexx\Omitted|null $after
     * @param bool|\Revenexx\Omitted|null $apply
     * @param int|\Revenexx\Omitted|null $limit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsMethodsCleanup(string|\Revenexx\Omitted|null $after = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $apply = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $limit = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/payments/methods/cleanup'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($after !== \Revenexx\Omitted::Value) {
            $apiParams['after'] = $after;
        }
        if ($apply !== \Revenexx\Omitted::Value) {
            $apiParams['apply'] = $apply;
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
     * Writes the four methods a shop starts with — invoice and prepayment as
     * self-managed, card and PayPal routed at the mock PSP so a fresh install can
     * complete a checkout end to end — together with the four provider rows
     * behind them: the built-in mock plus Stripe, PayPal and Novalnet, the three
     * connectors this app opens outbound. The app already runs this for itself
     * when it is installed (it listens on app.installed), so calling the route is
     * for the second time and after: a method someone deleted, or a row a later
     * release added that an existing install never got. Stripe, PayPal and
     * Novalnet arrive disabled, in test mode and without credentials — the
     * operator fills those in — while the mock arrives enabled, because it
     * moves no money. Re-running is safe by design: it never duplicates a row and
     * never overwrites an existing one, so nothing an operator has set can be
     * undone by calling it again. Only genuinely missing option keys (a logo
     * added after the first install) are filled, and those rows are reported as
     * "updated" rather than created.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsMethodsDefaults(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/payments/methods/defaults'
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
     * The checkout's question — "what can THIS buyer pay with?" — answered
     * server-side before any PSP is involved, so the storefront never renders a
     * method the create would then refuse with 422. It evaluates the buyer
     * context against every configured method: disabled, a country outside
     * `countries`, a currency other than the method's own `fee_currency`, an
     * amount outside `min_order_value`/`max_order_value`. The currency dimension
     * is ADR-0106 D5a: a method is configured for the money it charges in, its
     * two thresholds are read in that currency, and an order in another one is
     * filtered out rather than compared against a bound it is not denominated in.
     * It is reported before the thresholds, because a merchant told "amount below
     * minimum 10" about a CHF order against a EUR method goes looking at the
     * wrong number. Each eligible method carries the currency its own fee is in,
     * never the order's. Restriction dimensions are ANDed and entries within one
     * are ORed, and an empty dimension means unrestricted. Eligible methods come
     * back sorted by `position` with their fee already computed for this amount;
     * everything else lands in `excluded` with the reason in words, which is what
     * makes a support question answerable. It reads only — nothing is written
     * and no provider is called. Two things it does NOT check: whether the
     * method's PSP is configured and enabled (a method whose provider is switched
     * off is still offered here and fails at POST /payments — a provider a
     * method names can no longer be deleted, which closes the other half of the
     * same gap), and anything about the buyer beyond country, amount and — when
     * `organization_id` is sent — the methods the buyer's organization may use
     * (its `allowed_payment_methods` in the customers app; a method not on a
     * non-empty list is excluded as `not allowed for this organization`, and an
     * organization that cannot be read is offered every method) and the customer
     * segments it is a member of (RAD-518: a method naming `segments` is offered
     * only to an organization in at least one of them — excluded as
     * `organization not in customer segments [...]`, as `only for customer
     * segments [...], and no organization was named` without an
     * `organization_id`, and as `customer segments [...] could not be checked`
     * when the customers app cannot say; this one dimension fails closed, every
     * other method stays offered). A context that matches nothing is 200 with an
     * empty `methods` list, never 404.
     *
     * @param float|\Revenexx\Omitted|null $amount
     * @param string|\Revenexx\Omitted|null $country
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsMethodsEligible(float|\Revenexx\Omitted|null $amount = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $country = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/payments/methods/eligible'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($amount !== \Revenexx\Omitted::Value) {
            $apiParams['amount'] = $amount;
        }
        if ($country !== \Revenexx\Omitted::Value) {
            $apiParams['country'] = $country;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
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
     * payments.method_code is a CODE, not a foreign key: a payment records what
     * happened and has to survive the configuration it was made with. The cost of
     * that looseness is that deleting a method turns every payment made with it
     * into a row naming something that no longer exists. So the count is taken
     * HERE and answered as 409 with the number, rather than left to whoever is
     * about to click delete — a client that pre-counts asks a second question
     * whose answer disagrees the moment a payment lands between the two calls.
     * Disabling the method (enabled: false) is what an operator usually meant and
     * stays available.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsMethodsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/payments/methods/{id}'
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
     * One configuration, every column, addressed by its row id — the edit
     * form's read. It is addressed by ID and there is no route that takes a
     * `code`, which matters because the CODE is what a checkout, a payment and an
     * ERP name a method by: to resolve one, filter the list (`GET
     * /payments/methods?code=invoice`), which answers a page of at most one row
     * because (tenant_id, code) is unique. Reading a method says nothing about
     * whether a buyer may use it — that is POST /payments/methods/eligible —
     * and nothing about whether its PSP can transact, which is under the provider
     * configuration.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function paymentsMethodsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/payments/methods/{id}'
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
     * A PUT that PATCHES: only the keys in the body are written and every omitted
     * column keeps its value, so `{"enabled": false}` is the whole request for
     * taking a method out of checkout. A body with no writable key is refused
     * with 400 rather than treated as a no-op. This is the route for all three
     * things an operator changes about a method after it exists — the `enabled`
     * switch that puts it in or out of checkout, the fee it charges (`fee_type`,
     * `fee_amount`, `fee_currency`) and the restrictions that decide who is
     * offered it (`countries`, `min_order_value`, `max_order_value`, and the
     * customer `segments` since RAD-518) — alongside its labels, description,
     * descriptions and `position`. `labels` and `descriptions` are written per
     * language: the languages the body names change, every other one stays, and a
     * language sent as null or "" is removed. `enabled: false` is the safe way to
     * retire one — it disappears from POST /payments/methods/eligible
     * immediately and stays on every payment ever made with it. The one write
     * this route refuses is a rename of `code` while the ledger still names the
     * old one. The three tables of this app carry no foreign keys at all: a
     * payment names its method by `method_code` and its acquirer by `provider`,
     * both plain text, because a payment records what happened and has to survive
     * the configuration it was made with. So the database will not stop this —
     * whatever the ledger still names, it goes on naming. A rename would
     * therefore leave every recorded payment pointing at a code no configuration
     * carries, which is the same harm DELETE on this row answers 409 for — so
     * it answers the same 409, with the same `method_in_use` code and the same
     * count. Renaming a method nothing has been paid with is still free, and so
     * is every other column at any time.
     *
     * @param string $id
     * @param ?string $code
     * @param array|\Revenexx\Omitted|null $countries
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $enabled
     * @param ?float $feeAmount
     * @param ?string $feeCurrency
     * @param ?PaymentFeeType $feeType
     * @param ?PaymentMethodKind $kind
     * @param array|\Revenexx\Omitted|null $labels
     * @param float|\Revenexx\Omitted|null $maxOrderValue
     * @param array|\Revenexx\Omitted|null $metadata
     * @param float|\Revenexx\Omitted|null $minOrderValue
     * @param ?string $name
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $provider
     * @param string|\Revenexx\Omitted|null $providerMethod
     * @param array|\Revenexx\Omitted|null $segments
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsMethodsUpdate(string $id, ?string $code = null, array|\Revenexx\Omitted|null $countries = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $enabled = null, ?float $feeAmount = null, ?string $feeCurrency = null, ?PaymentFeeType $feeType = null, ?PaymentMethodKind $kind = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $maxOrderValue = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $minOrderValue = \Revenexx\Omitted::Value, ?string $name = null, ?int $position = null, string|\Revenexx\Omitted|null $provider = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $providerMethod = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $segments = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/payments/methods/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($countries !== \Revenexx\Omitted::Value) {
            $apiParams['countries'] = $countries;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($feeAmount)) {
            $apiParams['fee_amount'] = $feeAmount;
        }
        if (!is_null($feeCurrency)) {
            $apiParams['fee_currency'] = $feeCurrency;
        }
        if (!is_null($feeType)) {
            $apiParams['fee_type'] = $feeType;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($maxOrderValue !== \Revenexx\Omitted::Value) {
            $apiParams['max_order_value'] = $maxOrderValue;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($minOrderValue !== \Revenexx\Omitted::Value) {
            $apiParams['min_order_value'] = $minOrderValue;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($provider !== \Revenexx\Omitted::Value) {
            $apiParams['provider'] = $provider;
        }
        if ($providerMethod !== \Revenexx\Omitted::Value) {
            $apiParams['provider_method'] = $providerMethod;
        }
        if ($segments !== \Revenexx\Omitted::Value) {
            $apiParams['segments'] = $segments;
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
     * markets.tax_classes is the source of record for the rate and this app
     * points at it by CODE from two places: a method's own tax_class and the
     * market's payment_fee_tax_class fallback. Neither is a foreign key and
     * neither could be — a cross-app FK is what ADR-0055 forbids — so
     * integrity is a question one app asks the other, and this is the answering
     * half: markets calls it when an operator tries to delete a tax class, and a
     * count above zero is what stops the delete. A tax class is unique per
     * market, so 'reduced' may exist in several: the caller names the class's
     * market in `x-revenexx-market`, and only the methods visible in that market
     * count — the ones assigned to it plus the unassigned ones, which are
     * offered in every market and so are taxed through its class too. Without the
     * header every method of the tenant counts. Reports at most 500 methods and
     * names the first 20. Every code answers, used or not — a code nobody
     * points at is `in_use: false`, never a 404.
     *
     * @param string $code
     * @throws RevenexxException
     * @return array
     */
    public function paymentsTaxClassesUsage(string $code): array
    {
        $apiPath = str_replace(
            ['{code}'],
            [\rawurlencode(Client::simpleValue($code, false, false))],
            '/v1/payments/tax-classes/{code}/usage'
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
