<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PaymentsLogosGetVariant;
use Revenexx\Enums\PaymentCheckoutMode;

class PaymentsProviders extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Answers the SVG document for a catalog provider code (a shipped
     * assets/logos/{code}.svg, otherwise a generated monogram tile), with
     * content-type image/svg+xml and a one-day cache. For a connector whose brand
     * files are on the platform CDN it redirects (302) there instead: to the full
     * logo, or with `?variant=symbol` to the square symbol. It is the one route
     * in this app that needs no tenant identity: the logos are bundled with the
     * app rather than owned by anyone, so nothing here is tenant data and no key
     * or tenant header is required to fetch one — which is what lets a
     * storefront or a Cockpit screen point an <img> straight at it:
     * https://api.revenexx.com/v1/payments/logos/stripe. Declared
     * unauthenticated, so the gateway serves it with no header at all and passes
     * the content-type, the cache headers and the redirect through. The app
     * domain itself does not answer the internet.
     *
     * @param string $slug
     * @param ?PaymentsLogosGetVariant $variant
     * @throws RevenexxException
     * @return string
     */
    public function paymentsLogosGet(string $slug, ?PaymentsLogosGetVariant $variant = null): string
    {
        $apiPath = str_replace(
            ['{slug}'],
            [\rawurlencode(Client::simpleValue($slug, false, false))],
            '/v1/payments/logos/{slug}'
        );

        $apiQuery = [];
        if (!is_null($variant)) {
            Client::appendQuery($apiQuery, 'variant', $variant, 'form', true, false);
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

        return $apiResponse;

    }

    /**
     * PSP secrets are write-only: 'credentials' and 'webhook_secret' are accepted
     * on create/update, stored for the drivers, and never returned by any route
     * — the responses carry the public columns only (id, provider, name,
     * enabled, test_mode, options, timestamps). To rotate a secret, write the new
     * value; there is no way to read the current one back. Only the public
     * columns, `limit`, `offset` and `order` are query parameters; anything else
     * — a secret column included — answers 400 `unknown_filter`, whatever its
     * value.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $provider
     * @param ?bool $enabled
     * @param ?bool $testMode
     * @throws RevenexxException
     * @return array
     */
    public function paymentsProvidersList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $provider = null, ?bool $enabled = null, ?bool $testMode = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/payments/providers'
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
        if (!is_null($provider)) {
            Client::appendQuery($apiQuery, 'provider', $provider, 'form', true, false);
        }
        if (!is_null($enabled)) {
            Client::appendQuery($apiQuery, 'enabled', $enabled, 'form', true, false);
        }
        if (!is_null($testMode)) {
            Client::appendQuery($apiQuery, 'test_mode', $testMode, 'form', true, false);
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
     * Activates one PSP account of this tenant. The `provider` code is not free
     * text: it has to be one the catalog carries, and anything else is refused
     * with 400 and a message listing the codes that are — so GET
     * /payments/providers/catalog is the call that comes first, both for the code
     * itself and for the credential field names this provider expects. PSP
     * secrets are write-only: 'credentials' and 'webhook_secret' are accepted on
     * create/update, stored for the drivers, and never returned by any route —
     * the responses carry the public columns only (id, provider, name, enabled,
     * test_mode, options, timestamps). To rotate a secret, write the new value;
     * there is no way to read the current one back.
     *
     * @param string $provider
     * @param PaymentCheckoutMode|\Revenexx\Omitted|null $checkoutMode
     * @param array|\Revenexx\Omitted|null $credentials
     * @param bool|\Revenexx\Omitted|null $enabled
     * @param string|\Revenexx\Omitted|null $name
     * @param array|\Revenexx\Omitted|null $options
     * @param string|\Revenexx\Omitted|null $publicKey
     * @param bool|\Revenexx\Omitted|null $testMode
     * @param string|\Revenexx\Omitted|null $webhookSecret
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsProvidersCreate(string $provider, PaymentCheckoutMode|\Revenexx\Omitted|null $checkoutMode = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $credentials = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $enabled = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $options = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $publicKey = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $testMode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $webhookSecret = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/payments/providers'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($checkoutMode !== \Revenexx\Omitted::Value) {
            $apiParams['checkout_mode'] = $checkoutMode;
        }
        if ($credentials !== \Revenexx\Omitted::Value) {
            $apiParams['credentials'] = $credentials;
        }
        if ($enabled !== \Revenexx\Omitted::Value) {
            $apiParams['enabled'] = $enabled;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($options !== \Revenexx\Omitted::Value) {
            $apiParams['options'] = $options;
        }
        $apiParams['provider'] = $provider;
        if ($publicKey !== \Revenexx\Omitted::Value) {
            $apiParams['public_key'] = $publicKey;
        }
        if ($testMode !== \Revenexx\Omitted::Value) {
            $apiParams['test_mode'] = $testMode;
        }
        if ($webhookSecret !== \Revenexx\Omitted::Value) {
            $apiParams['webhook_secret'] = $webhookSecret;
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
     * The connectors this app offers, presented for a picker: EU-headquartered
     * providers first by rank (Novalnet and Mollie lead), then the rest of
     * Europe, then everything else — every entry says its `region`,
     * `hq_country` and whom it is `recommended_for`. Read it to build the "add
     * provider" picker and the credentials form: `credential_schema` is the
     * labelled list of keys to put inside `credentials` (with help text, whether
     * each is required and whether it is a secret), and `credential_fields` the
     * same names as a flat list. Codes POST /payments/providers accepts are these
     * plus the built-in `mock`; nothing is listed that the bundled driver cannot
     * run, and a code the app knows but does not offer is refused on create (422
     * `provider_not_offered`). It says nothing secret about this tenant — only
     * which codes it already has (`configured`, `addable`). `testable` says
     * whether POST /payments/providers/{id}/check can check it. Answers an
     * `ETag`; send it back as `If-None-Match` for a 304.
     *
     * @throws RevenexxException
     * @return array
     */
    public function paymentsProvidersCatalog(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/payments/providers/catalog'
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
     * Removes the PSP account row and its stored secrets, once nothing depends on
     * it any more. The three tables of this app carry no foreign keys at all: a
     * payment names its method by `method_code` and its acquirer by `provider`,
     * both plain text, because a payment records what happened and has to survive
     * the configuration it was made with. So the database will not stop this —
     * whatever the ledger still names, it goes on naming. So the database will
     * not stop this and the count is taken HERE, exactly as DELETE
     * /payments/methods/{id} takes it, and answered as one 409 carrying both
     * numbers. Counted first: every payment still in a status a transition starts
     * from — created, requires_action, authorized or captured — because
     * capture, cancel and refund all resolve the provider BY CODE and would
     * answer 422 `provider_not_configured` with the row gone, leaving an
     * authorization that can neither be collected nor released and a captured
     * payment that can no longer be refunded here at all. Counted second: every
     * payment method naming this provider, because POST
     * /payments/methods/eligible does not check providers, so a checkout would go
     * on offering a method whose next POST /payments fails at authorization
     * unless the tenant's `fallback_provider` names one that is still configured.
     * What is deliberately NOT counted is a settled payment — failed, cancelled
     * or refunded: no transition starts there, so nothing will ask this provider
     * about it again, and a `provider` code is closed catalog data that goes on
     * meaning Stripe or PayPal with no configuration behind it. The refusal names
     * `enabled: false` because that is usually what was meant: a disabled
     * provider stops taking NEW payments exactly as a deleted one does, and every
     * transition on the payments it already holds keeps working, since only the
     * create path asks whether it is enabled.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsProvidersDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/payments/providers/{id}'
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
     * PSP secrets are write-only: 'credentials' and 'webhook_secret' are accepted
     * on create/update, stored for the drivers, and never returned by any route
     * — the responses carry the public columns only (id, provider, name,
     * enabled, test_mode, options, timestamps). To rotate a secret, write the new
     * value; there is no way to read the current one back.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function paymentsProvidersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/payments/providers/{id}'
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
     * A partial write: omitted fields keep their value. Three things are changed
     * here in practice — the `credentials` (and `webhook_secret`) when a key is
     * rotated, `test_mode` when an account moves from the PSP's sandbox to live,
     * and `enabled` when it is switched on or taken out of service. PSP secrets
     * are write-only: 'credentials' and 'webhook_secret' are accepted on
     * create/update, stored for the drivers, and never returned by any route —
     * the responses carry the public columns only (id, provider, name, enabled,
     * test_mode, options, timestamps). To rotate a secret, write the new value;
     * there is no way to read the current one back. One field is not like the
     * others: `provider` is the CODE every payment and every method resolves this
     * PSP by, so writing a different one is the delete through another door and
     * is refused with the same 409 while anything still names the current code.
     * Switching acquirer is a second configuration plus `enabled: false` on this
     * one, never a rename.
     *
     * @param string $id
     * @param PaymentCheckoutMode|\Revenexx\Omitted|null $checkoutMode
     * @param array|\Revenexx\Omitted|null $credentials
     * @param ?bool $enabled
     * @param ?string $name
     * @param array|\Revenexx\Omitted|null $options
     * @param ?string $provider
     * @param string|\Revenexx\Omitted|null $publicKey
     * @param ?bool $testMode
     * @param string|\Revenexx\Omitted|null $webhookSecret
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsProvidersUpdate(string $id, PaymentCheckoutMode|\Revenexx\Omitted|null $checkoutMode = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $credentials = \Revenexx\Omitted::Value, ?bool $enabled = null, ?string $name = null, array|\Revenexx\Omitted|null $options = \Revenexx\Omitted::Value, ?string $provider = null, string|\Revenexx\Omitted|null $publicKey = \Revenexx\Omitted::Value, ?bool $testMode = null, string|\Revenexx\Omitted|null $webhookSecret = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/payments/providers/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($checkoutMode !== \Revenexx\Omitted::Value) {
            $apiParams['checkout_mode'] = $checkoutMode;
        }
        if ($credentials !== \Revenexx\Omitted::Value) {
            $apiParams['credentials'] = $credentials;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($options !== \Revenexx\Omitted::Value) {
            $apiParams['options'] = $options;
        }
        if (!is_null($provider)) {
            $apiParams['provider'] = $provider;
        }
        if ($publicKey !== \Revenexx\Omitted::Value) {
            $apiParams['public_key'] = $publicKey;
        }
        if (!is_null($testMode)) {
            $apiParams['test_mode'] = $testMode;
        }
        if ($webhookSecret !== \Revenexx\Omitted::Value) {
            $apiParams['webhook_secret'] = $webhookSecret;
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
     * "Verbindung prüfen": one cheap authenticated call to the provider in the
     * configuration's own environment (sandbox in test mode, live otherwise) —
     * Stripe reads its balance, PayPal issues an access token, Novalnet reads the
     * merchant details. Nothing is charged and nothing is created at the
     * provider. The outcome is stored as `options.last_check` `{ at, ok, code,
     * environment }` and answered with the configuration; `code` is ok,
     * auth_failed, environment_mismatch (a live key on a test-mode provider or
     * the reverse), missing_credentials, unreachable or provider_error.
     * Credentials appear in no answer and no log. Only connectors the catalog
     * marks `testable` can be checked.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function paymentsProvidersCheck(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/payments/providers/{id}/check'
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
}
