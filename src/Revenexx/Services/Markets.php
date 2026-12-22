<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\MarketsListStatus;
use Revenexx\Enums\MarketStatus;
use Revenexx\Enums\MarketsVocabularyName;
use Revenexx\Enums\MarketLocaleCreateRequestStatus;

class Markets extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every column is an exact-match filter and they combine with AND
     * (?code=northwind); each one is declared as a query parameter above. A
     * `?column=value` this entity does not have is DROPPED rather than refused
     * — the call answers 200 with the unfiltered list — and `filter` echoes
     * what was actually applied, which is the only way to tell that apart from a
     * filter that matched nothing.
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $labels
     * @param ?string $currency
     * @param ?string $shipFromCountry
     * @param ?bool $shipFromCountryReview
     * @param ?MarketsListStatus $status
     * @param ?bool $isDefault
     * @param ?int $position
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $seller
     * @throws RevenexxException
     * @return array
     */
    public function marketsList(?string $id = null, ?string $code = null, ?string $name = null, ?string $labels = null, ?string $currency = null, ?string $shipFromCountry = null, ?bool $shipFromCountryReview = null, ?MarketsListStatus $status = null, ?bool $isDefault = null, ?int $position = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null, ?string $seller = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/markets'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($shipFromCountry)) {
            Client::appendQuery($apiQuery, 'ship_from_country', $shipFromCountry, 'form', true, false);
        }
        if (!is_null($shipFromCountryReview)) {
            Client::appendQuery($apiQuery, 'ship_from_country_review', $shipFromCountryReview, 'form', true, false);
        }
        if (!is_null($seller)) {
            Client::appendQuery($apiQuery, 'seller', $seller, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * A market needs a 'code' and a 'name' — currency defaults to EUR. A
     * tenant's first market starts active unless the body names a status, and
     * becomes the default market unless the body sends `is_default: false` or
     * creates it inactive; `is_default: true` on an inactive market is refused
     * with 409 `default_market_inactive`. Every later market starts inactive
     * unless the body names a status, because it still needs its locales,
     * currencies and tax classes before it sells. To get a market that can
     * actually trade, clone an existing one instead: POST /markets/{id}/clone.
     *
     * @param string $code
     * @param string $name
     * @param ?string $currency
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $shipFromCountry
     * @param ?bool $shipFromCountryReview
     * @param ?MarketStatus $status
     * @param string|\Revenexx\Omitted|null $seller
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsCreate(string $code, string $name, ?string $currency = null, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $shipFromCountry = \Revenexx\Omitted::Value, ?bool $shipFromCountryReview = null, ?MarketStatus $status = null, string|\Revenexx\Omitted|null $seller = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/markets'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        $apiParams['name'] = $name;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($seller !== \Revenexx\Omitted::Value) {
            $apiParams['seller'] = $seller;
        }
        if ($shipFromCountry !== \Revenexx\Omitted::Value) {
            $apiParams['ship_from_country'] = $shipFromCountry;
        }
        if (!is_null($shipFromCountryReview)) {
            $apiParams['ship_from_country_review'] = $shipFromCountryReview;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * Stores, for this tenant, every setting the app needs STORED rather than
     * merely declared and that the tenant has not stored yet — today
     * `locale_granularity`, which the search service refuses to publish without.
     * The value is the declared default, and a value the tenant already stored is
     * never touched, so the call is idempotent and safe to repeat. The app does
     * the same by itself whenever a market's locales change. Answers what was
     * written, what was already stored, and why nothing was written when nothing
     * was.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsDefaults(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/markets/defaults'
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
     * How this tenant keys its translations, resolved for a surface that stands
     * in no market at all. The Cockpit edits a tenant BASELINE when no market is
     * selected, and a baseline value has to be readable by every market — so
     * the locale set answered here is the UNION of every market's locales, each
     * one already resolved to the key it is written under, not one market's list
     * and not a pair of setting names to re-implement. Each entry names the
     * markets that asked for that locale: an editor listing six inputs without
     * saying who needs them invites translations nobody will ever read.
     * Write/read keys follow the same two settings as the per-market answer, so a
     * baseline and a market value can never be keyed differently.
     *
     * @throws RevenexxException
     * @return array
     */
    public function marketsLocalePolicy(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/markets/locale-policy'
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
     * What this app needs once before it is ready, as the checklist the Cockpit's
     * „Einrichtung“ shows: every step of `cockpit.json#setup`, done or not,
     * in the order declared. A step is done when what it names exists — at
     * least one market, one locale, one tax class — or, for the locale policy,
     * when the tenant's settings STORE how locales are maintained (the declared
     * default alone is no answer). A read only: it stores nothing. Not cached: a
     * changed setting reaches no code here.
     *
     * @throws RevenexxException
     * @return array
     */
    public function marketsSetup(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/markets/setup'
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
     * Every closed value set this app owns, listed by name with its title and its
     * description but WITHOUT its values — enough to build a menu of them, and
     * a name to fetch one by when a select box actually needs the values. Static
     * per app version; nothing about a tenant changes it. It reads no table and
     * takes no parameter, so 200 is the only answer it has beyond the gateway's
     * own.
     *
     * @throws RevenexxException
     * @return array
     */
    public function marketsVocabularies(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/markets/vocabularies'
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
     * One value set in full: every value the column may hold, in the order it may
     * hold them, with the copy and the badge tone a client renders each one as.
     * The values are not kept in a list beside the database, they are parsed out
     * of the CHECK constraint in this app's own schema.json — so the set served
     * here IS the set enforced on a write, and a select box built from it cannot
     * offer a value the write would then refuse. A name outside the declared enum
     * is a 404 rather than an empty list — an empty vocabulary and an unknown
     * one mean different things to a select box.
     *
     * @param MarketsVocabularyName $name
     * @throws RevenexxException
     * @return array
     */
    public function marketsVocabulary(MarketsVocabularyName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/markets/vocabularies/{name}'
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
     * Deleting a market takes its locales, currencies and tax classes with it:
     * all three carry an ON DELETE CASCADE onto markets.id, so this is never
     * refused for having children. The tenant's default market is not deleted
     * (409 `default_market`) — move the flag first.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}'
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
     * Resolved by uuid only — unlike /readiness, /clone, /backfill and
     * /make-default, a market CODE here is a 400 rather than a lookup.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}'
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
     * Partial: omitted fields keep their value.
     *
     * @param string $id
     * @param ?string $code
     * @param ?string $currency
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?string $name
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $shipFromCountry
     * @param ?bool $shipFromCountryReview
     * @param ?MarketStatus $status
     * @param string|\Revenexx\Omitted|null $seller
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsUpdate(string $id, ?string $code = null, ?string $currency = null, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?string $name = null, ?int $position = null, string|\Revenexx\Omitted|null $shipFromCountry = \Revenexx\Omitted::Value, ?bool $shipFromCountryReview = null, ?MarketStatus $status = null, string|\Revenexx\Omitted|null $seller = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($seller !== \Revenexx\Omitted::Value) {
            $apiParams['seller'] = $seller;
        }
        if ($shipFromCountry !== \Revenexx\Omitted::Value) {
            $apiParams['ship_from_country'] = $shipFromCountry;
        }
        if (!is_null($shipFromCountryReview)) {
            $apiParams['ship_from_country_review'] = $shipFromCountryReview;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * Switches an inactive market to `active`, but only while its readiness
     * verdict is green — the same verdict `GET /markets/{id}/readiness`
     * answers, so a guided setup's last step cannot disagree with the readiness
     * tile. A market that is not ready is refused with 409 `market_not_ready`,
     * and `details.blocking` names what blocks it. An active market is answered
     * unchanged and nothing is written. Accepts an id or a market CODE. `PUT
     * /markets/{id}` with `status: active` is unchanged: this is the guarded way
     * to switch a market on, not the only one.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsActivate(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}/activate'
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
     * Repairs the market in the path out of a source market that is already
     * right. The two are compared by CODE, collection by collection, and only the
     * codes this market does not already carry are added — so a locale, a
     * currency or a tax class it already holds is left exactly as the merchant
     * left it, rate included, and is never overwritten. Both the path id and
     * `source` are resolved by uuid OR by market code. Idempotent: running it
     * twice adds nothing the second time.
     *
     * @param string $id
     * @param string $source
     * @param ?bool $currencies
     * @param ?bool $locales
     * @param ?bool $taxClasses
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsBackfill(string $id, string $source, ?bool $currencies = null, ?bool $locales = null, ?bool $taxClasses = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}/backfill'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($currencies)) {
            $apiParams['currencies'] = $currencies;
        }
        if (!is_null($locales)) {
            $apiParams['locales'] = $locales;
        }
        $apiParams['source'] = $source;
        if (!is_null($taxClasses)) {
            $apiParams['tax_classes'] = $taxClasses;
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
     * Creates a NEW market out of an existing one, taking its locales, its traded
     * currencies, its tax classes and its seller with it in a single call. That
     * is the difference between this and POST /markets: a plain create leaves a
     * row that cannot serve anybody, while what comes back here is a market with
     * a language to render in, a currency to price in and a rate to tax with. The
     * path id is the SOURCE market, resolved by uuid OR by market code.
     *
     * @param string $id
     * @param string $code
     * @param ?bool $copyCurrencies
     * @param ?bool $copyLocales
     * @param ?bool $copyTaxClasses
     * @param ?string $currency
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $shipFromCountry
     * @param ?MarketStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsClone(string $id, string $code, ?bool $copyCurrencies = null, ?bool $copyLocales = null, ?bool $copyTaxClasses = null, ?string $currency = null, ?string $name = null, string|\Revenexx\Omitted|null $shipFromCountry = \Revenexx\Omitted::Value, ?MarketStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}/clone'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if (!is_null($copyCurrencies)) {
            $apiParams['copy_currencies'] = $copyCurrencies;
        }
        if (!is_null($copyLocales)) {
            $apiParams['copy_locales'] = $copyLocales;
        }
        if (!is_null($copyTaxClasses)) {
            $apiParams['copy_tax_classes'] = $copyTaxClasses;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($shipFromCountry !== \Revenexx\Omitted::Value) {
            $apiParams['ship_from_country'] = $shipFromCountry;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * Clears `ship_from_country_review`, the flag the RAD-246 backfill set on a
     * market whose ship-from country it had to guess. Editing the market clears
     * it only when the country actually changes, because an edit form posts the
     * stored value back and that confirms nothing; this is the call for "the
     * guessed country is right as it is". Accepts an id or a market CODE. Answers
     * the market; a market that carries no flag is answered unchanged and nothing
     * is written.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsConfirmShipFrom(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}/confirm-ship-from'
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
     * The storefront bootstrap: everything a frontend needs to render one market,
     * resolved server-side so no client re-derives it — the market row, its
     * locales, the currencies it trades in and its tax classes; WHICH locale to
     * actually render in and where that answer came from; which key to read and
     * write a translation under; whether the prices it will be handed are gross
     * or net; and whether any of it is trustworthy. One call rather than five,
     * and — more to the point — one place the resolution rules live, instead
     * of a slightly different copy of them in every storefront. This one resolves
     * the market by id only: unlike /readiness, /clone and /backfill, a market
     * CODE here is a 400, not a lookup.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketsContext(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}/context'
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
     * A tenant has ONE default market: it is what every call naming none falls
     * back to. Moving the flag from a client was promote-then-demote, two PATCHes
     * that leave two defaults when the second does not land and none when the
     * first does. This is the one call instead — it promotes the market in the
     * path and demotes whoever held the flag in the same operation, writing once
     * per row that was actually wrong and not touching the rest. Accepts an id or
     * a market CODE. Answers the market plus the codes it demoted; repeating the
     * call writes nothing.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsMakeDefault(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}/make-default'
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
     * Whether this market can actually trade, and if not, what is missing. Every
     * check runs on every call and comes back with its own severity, so the
     * answer is a diagnosis rather than a yes or a no: a market with no currency
     * registered has nothing to price in and a market with no tax class has
     * nothing to tax with, and both of those fail BLOCKING, which is what turns
     * `ready` false. A check that is merely degraded — no locale of its own,
     * while the tenant declares a fallback_locale that covers for it — fails as
     * a warning and leaves the market serviceable. Resolves the market by uuid OR
     * by market code.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketsReadiness(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{id}/readiness'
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
     * Every column is an exact-match filter and they combine with AND
     * (?code=EUR); each one is declared as a query parameter above. A
     * `?column=value` this entity does not have is DROPPED rather than refused
     * — the call answers 200 with the unfiltered list — and `filter` echoes
     * what was actually applied, which is the only way to tell that apart from a
     * filter that matched nothing. `market_id` is not among them: the owning
     * market comes from the path and overwrites anything the query says. An
     * unknown but well-formed market lists empty rather than 404 — the parent
     * is filtered on, not verified.
     *
     * @param string $marketId
     * @param ?string $id
     * @param ?string $code
     * @param ?bool $isDefault
     * @param ?bool $active
     * @param ?int $position
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function marketsCurrenciesList(string $marketId, ?string $id = null, ?string $code = null, ?bool $isDefault = null, ?bool $active = null, ?int $position = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            ['{market_id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false))],
            '/v1/markets/{market_id}/currencies'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * The owning market comes from the path and overrides anything in the body.
     *
     * @param string $marketId
     * @param string $code
     * @param ?bool $active
     * @param ?bool $isDefault
     * @param ?int $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsCurrenciesCreate(string $marketId, string $code, ?bool $active = null, ?bool $isDefault = null, ?int $position = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{market_id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false))],
            '/v1/markets/{market_id}/currencies'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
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
     * Scoped to the market in the path — a row belonging to another market is a
     * 404 here, and is never deleted.
     *
     * @param string $marketId
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsCurrenciesDelete(string $marketId, string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{market_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{market_id}/currencies/{id}'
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
     * Scoped strictly to the market in the path: a row belonging to another
     * market is a 404 here, never a 200.
     *
     * @param string $marketId
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketsCurrenciesGet(string $marketId, string $id): array
    {
        $apiPath = str_replace(
            ['{market_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{market_id}/currencies/{id}'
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
     * Partial: omitted fields keep their value.
     *
     * @param string $marketId
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?bool $isDefault
     * @param ?int $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsCurrenciesUpdate(string $marketId, string $id, ?bool $active = null, ?string $code = null, ?bool $isDefault = null, ?int $position = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{market_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{market_id}/currencies/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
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
     * Every column is an exact-match filter and they combine with AND
     * (?code=de-DE); each one is declared as a query parameter above. A
     * `?column=value` this entity does not have is DROPPED rather than refused
     * — the call answers 200 with the unfiltered list — and `filter` echoes
     * what was actually applied, which is the only way to tell that apart from a
     * filter that matched nothing. `market_id` is not among them: the owning
     * market comes from the path and overwrites anything the query says. An
     * unknown but well-formed market lists empty rather than 404 — the parent
     * is filtered on, not verified.
     *
     * @param string $marketId
     * @param ?string $id
     * @param ?string $code
     * @param ?string $language
     * @param ?string $country
     * @param ?bool $isDefault
     * @param ?int $position
     * @param ?string $status
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function marketsLocalesList(string $marketId, ?string $id = null, ?string $code = null, ?string $language = null, ?string $country = null, ?bool $isDefault = null, ?int $position = null, ?string $status = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            ['{market_id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false))],
            '/v1/markets/{market_id}/locales'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($language)) {
            Client::appendQuery($apiQuery, 'language', $language, 'form', true, false);
        }
        if (!is_null($country)) {
            Client::appendQuery($apiQuery, 'country', $country, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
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
     * The owning market comes from the path and overrides anything in the body.
     *
     * @param string $marketId
     * @param string $code
     * @param ?string $country
     * @param ?bool $isDefault
     * @param ?string $language
     * @param ?int $position
     * @param ?MarketLocaleCreateRequestStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsLocalesCreate(string $marketId, string $code, ?string $country = null, ?bool $isDefault = null, ?string $language = null, ?int $position = null, ?MarketLocaleCreateRequestStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{market_id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false))],
            '/v1/markets/{market_id}/locales'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if (!is_null($country)) {
            $apiParams['country'] = $country;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if (!is_null($language)) {
            $apiParams['language'] = $language;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * Scoped to the market in the path — a row belonging to another market is a
     * 404 here, and is never deleted.
     *
     * @param string $marketId
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsLocalesDelete(string $marketId, string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{market_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{market_id}/locales/{id}'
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
     * Scoped strictly to the market in the path: a row belonging to another
     * market is a 404 here, never a 200.
     *
     * @param string $marketId
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketsLocalesGet(string $marketId, string $id): array
    {
        $apiPath = str_replace(
            ['{market_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{market_id}/locales/{id}'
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
     * Partial: omitted fields keep their value.
     *
     * @param string $marketId
     * @param string $id
     * @param ?string $code
     * @param ?string $country
     * @param ?bool $isDefault
     * @param ?string $language
     * @param ?int $position
     * @param ?string $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsLocalesUpdate(string $marketId, string $id, ?string $code = null, ?string $country = null, ?bool $isDefault = null, ?string $language = null, ?int $position = null, ?string $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{market_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{market_id}/locales/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($country)) {
            $apiParams['country'] = $country;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if (!is_null($language)) {
            $apiParams['language'] = $language;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * Every column is an exact-match filter and they combine with AND
     * (?code=standard); each one is declared as a query parameter above. A
     * `?column=value` this entity does not have is DROPPED rather than refused
     * — the call answers 200 with the unfiltered list — and `filter` echoes
     * what was actually applied, which is the only way to tell that apart from a
     * filter that matched nothing. `market_id` is not among them: the owning
     * market comes from the path and overwrites anything the query says. An
     * unknown but well-formed market lists empty rather than 404 — the parent
     * is filtered on, not verified.
     *
     * @param string $marketId
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $labels
     * @param ?float $rate
     * @param ?bool $isDefault
     * @param ?bool $active
     * @param ?int $position
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function marketsTaxClassesList(string $marketId, ?string $id = null, ?string $code = null, ?string $name = null, ?string $labels = null, ?float $rate = null, ?bool $isDefault = null, ?bool $active = null, ?int $position = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            ['{market_id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false))],
            '/v1/markets/{market_id}/tax_classes'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($labels)) {
            Client::appendQuery($apiQuery, 'labels', $labels, 'form', true, false);
        }
        if (!is_null($rate)) {
            Client::appendQuery($apiQuery, 'rate', $rate, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * The owning market comes from the path and overrides anything in the body.
     *
     * @param string $marketId
     * @param string $code
     * @param string $name
     * @param ?bool $active
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?float $rate
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsTaxClassesCreate(string $marketId, string $code, string $name, ?bool $active = null, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?float $rate = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{market_id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false))],
            '/v1/markets/{market_id}/tax_classes'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        $apiParams['name'] = $name;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($rate)) {
            $apiParams['rate'] = $rate;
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
     * Refused with a 409 (`tax_class_in_use`) for as long as another app still
     * points at this tax class by its code. A tax class is the source of record
     * for a rate, and other apps name it by CODE with no foreign key behind it
     * — a cross-app FK is what ADR-0055 forbids. So this asks shipping,
     * products and payments what still uses the code (shipping.tax-classes.usage,
     * products.tax-classes.usage, payments.tax-classes.usage), each in the
     * class's own market (`x-revenexx-market`, never the caller's), and answers
     * 409 with the counts and the first few names per app rather than leaving
     * records quoting a rate nobody defines. The check FAILS OPEN: an app that is
     * not installed, does not answer yet, or is unreachable does not stop the
     * delete, and 'usage_checked' says whether every app answered.
     *
     * @param string $marketId
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsTaxClassesDelete(string $marketId, string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{market_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{market_id}/tax_classes/{id}'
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
     * Scoped strictly to the market in the path: a row belonging to another
     * market is a 404 here, never a 200.
     *
     * @param string $marketId
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function marketsTaxClassesGet(string $marketId, string $id): array
    {
        $apiPath = str_replace(
            ['{market_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{market_id}/tax_classes/{id}'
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
     * Partial: omitted fields keep their value.
     *
     * @param string $marketId
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?string $name
     * @param ?int $position
     * @param ?float $rate
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function marketsTaxClassesUpdate(string $marketId, string $id, ?bool $active = null, ?string $code = null, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?string $name = null, ?int $position = null, ?float $rate = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{market_id}', '{id}'],
            [\rawurlencode(Client::simpleValue($marketId, false, false)), \rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/markets/{market_id}/tax_classes/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($rate)) {
            $apiParams['rate'] = $rate;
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
