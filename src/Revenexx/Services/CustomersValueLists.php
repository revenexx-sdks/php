<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AddressTypeRowCreateRequestTone;
use Revenexx\Enums\AddressTypeRowUpdateRequestTone;
use Revenexx\Enums\ContactEventKindCreateRequestTone;
use Revenexx\Enums\ContactEventKindUpdateRequestTone;
use Revenexx\Enums\ContactLifecycleStageCreateRequestTone;
use Revenexx\Enums\ContactLifecycleStageUpdateRequestTone;
use Revenexx\Enums\ContactPointKindCreateRequestTone;
use Revenexx\Enums\ContactPointKindUpdateRequestTone;
use Revenexx\Enums\CustomerGroupCreateRequestTone;
use Revenexx\Enums\CustomerGroupUpdateRequestTone;
use Revenexx\Enums\LegalFormCreateRequestTone;
use Revenexx\Enums\LegalFormUpdateRequestTone;
use Revenexx\Enums\LifecycleStageCreateRequestTone;
use Revenexx\Enums\LifecycleStageUpdateRequestTone;
use Revenexx\Enums\PaymentTermCreateRequestTone;
use Revenexx\Enums\PaymentTermUpdateRequestTone;
use Revenexx\Enums\CustomersVocabulariesGetName;

class CustomersValueLists extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * What an address is used for. Billing and shipping are what a checkout
     * needs; a works entrance or a central accounts office is the tenant's own. A
     * fresh install is seeded with billing, shipping, and the set seeds on first
     * read too, so the page is never empty and `addresses.type` always has a
     * value it may carry. The whole set comes back in one page in the tenant's
     * own order — this route takes no limit/offset/order, so `page` describes
     * the full set. Retired values are included; `?active=true` answers only the
     * values on offer, `?active=false` only the retired ones. No other filter is
     * taken.
     *
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressTypesList(?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/address-types'
        );

        $apiQuery = [];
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
     * Extends this tenant's address types set with a value of their own — the
     * whole reason these four stopped being CHECK constraints. What an address is
     * used for. Billing and shipping are what a checkout needs; a works entrance
     * or a central accounts office is the tenant's own. The code is lowercase and
     * becomes what `addresses.type` stores; it cannot be changed afterwards,
     * because every record carrying it would be orphaned.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?AddressTypeRowCreateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressTypesCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?AddressTypeRowCreateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/address-types'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Takes a value out of the address types set. There is no foreign key behind
     * `addresses.type` — one added to a table that starts empty fails the
     * migration of every existing tenant — so this route IS the integrity: it
     * refuses while any record still carries the code, and it refuses to empty
     * the set. Retiring a value that is in use is therefore a two-step job: move
     * the records onto another value first, then remove it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressTypesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/address-types/{id}'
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
     * One value of the address types set, by its id — its code, its fallback
     * title, the per-language `labels` an operator reads and the badge `tone` a
     * client renders it with. What an address is used for. Billing and shipping
     * are what a checkout needs; a works entrance or a central accounts office is
     * the tenant's own. Reading one value is the rare path: `GET
     * /customers/address-types` answers the whole set in a single page, which is
     * what a select needs.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressTypesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/address-types/{id}'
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
     * Everything about a value except the value itself: its titles, its help
     * text, its badge tone, its `position` in the select, and which one of the
     * set is the default. The `code` is immutable, so no record carrying it is
     * ever orphaned by an edit here — a merchant who retitles `shipping` to
     * wording of their own changes what people READ and nothing about what
     * `addresses.type` stores. Seeded values (`is_system`) are renameable like
     * any other, and re-seeding leaves the rename alone.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?AddressTypeRowUpdateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressTypesUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?string $title = null, ?AddressTypeRowUpdateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/address-types/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * What kind of entry lands on a customer timeline. 'system' is the app's own
     * decision trail and a caller may not file one, whatever the set says. A
     * fresh install is seeded with system, note, call, email, meeting, visit,
     * task, and the set seeds on first read too, so the page is never empty and
     * `contact_events.kind` always has a value it may carry. The whole set comes
     * back in one page in the tenant's own order — this route takes no
     * limit/offset/order, so `page` describes the full set. Retired values are
     * included; `?active=true` answers only the values on offer, `?active=false`
     * only the retired ones. No other filter is taken.
     *
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function customersContactEventKindsList(?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contact-event-kinds'
        );

        $apiQuery = [];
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
     * Extends this tenant's activity types set with a value of their own — the
     * whole reason these four stopped being CHECK constraints. What kind of entry
     * lands on a customer timeline. 'system' is the app's own decision trail and
     * a caller may not file one, whatever the set says. The code is lowercase and
     * becomes what `contact_events.kind` stores; it cannot be changed afterwards,
     * because every record carrying it would be orphaned.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?ContactEventKindCreateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactEventKindsCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?ContactEventKindCreateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contact-event-kinds'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Takes a value out of the activity types set. There is no foreign key behind
     * `contact_events.kind` — one added to a table that starts empty fails the
     * migration of every existing tenant — so this route IS the integrity: it
     * refuses while any record still carries the code, and it refuses to empty
     * the set. Retiring a value that is in use is therefore a two-step job: move
     * the records onto another value first, then remove it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactEventKindsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact-event-kinds/{id}'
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
     * One value of the activity types set, by its id — its code, its fallback
     * title, the per-language `labels` an operator reads and the badge `tone` a
     * client renders it with. What kind of entry lands on a customer timeline.
     * 'system' is the app's own decision trail and a caller may not file one,
     * whatever the set says. Reading one value is the rare path: `GET
     * /customers/contact-event-kinds` answers the whole set in a single page,
     * which is what a select needs.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersContactEventKindsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact-event-kinds/{id}'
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
     * Everything about a value except the value itself: its titles, its help
     * text, its badge tone, its `position` in the select, and which one of the
     * set is the default. The `code` is immutable, so no record carrying it is
     * ever orphaned by an edit here — a merchant who retitles `call` to wording
     * of their own changes what people READ and nothing about what
     * `contact_events.kind` stores. Seeded values (`is_system`) are renameable
     * like any other, and re-seeding leaves the rename alone.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?ContactEventKindUpdateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactEventKindsUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?string $title = null, ?ContactEventKindUpdateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact-event-kinds/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Where a PERSON stands in the marketing and sales funnel, apart from the
     * company's stage. The marketing apps name the six seeded codes; a merchant
     * may rename them and add steps of their own. A fresh install is seeded with
     * subscriber, lead, mql, sql, opportunity, customer, and the set seeds on
     * first read too, so the page is never empty and `contacts.lifecycle_stage`
     * always has a value it may carry. The whole set comes back in one page in
     * the tenant's own order — this route takes no limit/offset/order, so
     * `page` describes the full set. Retired values are included; `?active=true`
     * answers only the values on offer, `?active=false` only the retired ones. No
     * other filter is taken.
     *
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function customersContactLifecycleStagesList(?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contact-lifecycle-stages'
        );

        $apiQuery = [];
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
     * Extends this tenant's contact stages set with a value of their own — the
     * whole reason these four stopped being CHECK constraints. Where a PERSON
     * stands in the marketing and sales funnel, apart from the company's stage.
     * The marketing apps name the six seeded codes; a merchant may rename them
     * and add steps of their own. The code is lowercase and becomes what
     * `contacts.lifecycle_stage` stores; it cannot be changed afterwards, because
     * every record carrying it would be orphaned.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?ContactLifecycleStageCreateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactLifecycleStagesCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?ContactLifecycleStageCreateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contact-lifecycle-stages'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Takes a value out of the contact stages set. There is no foreign key behind
     * `contacts.lifecycle_stage` — one added to a table that starts empty fails
     * the migration of every existing tenant — so this route IS the integrity:
     * it refuses while any record still carries the code, and it refuses to empty
     * the set. Retiring a value that is in use is therefore a two-step job: move
     * the records onto another value first, then remove it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactLifecycleStagesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact-lifecycle-stages/{id}'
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
     * One value of the contact stages set, by its id — its code, its fallback
     * title, the per-language `labels` an operator reads and the badge `tone` a
     * client renders it with. Where a PERSON stands in the marketing and sales
     * funnel, apart from the company's stage. The marketing apps name the six
     * seeded codes; a merchant may rename them and add steps of their own.
     * Reading one value is the rare path: `GET
     * /customers/contact-lifecycle-stages` answers the whole set in a single
     * page, which is what a select needs.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersContactLifecycleStagesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact-lifecycle-stages/{id}'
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
     * Everything about a value except the value itself: its titles, its help
     * text, its badge tone, its `position` in the select, and which one of the
     * set is the default. The `code` is immutable, so no record carrying it is
     * ever orphaned by an edit here — a merchant who retitles `lead` to wording
     * of their own changes what people READ and nothing about what
     * `contacts.lifecycle_stage` stores. Seeded values (`is_system`) are
     * renameable like any other, and re-seeding leaves the rename alone.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?ContactLifecycleStageUpdateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactLifecycleStagesUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?string $title = null, ?ContactLifecycleStageUpdateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact-lifecycle-stages/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Which document a contact point receives. Four is what an ERP delivers per
     * debtor; a merchant whose own mails a credit note or a statement separately
     * adds theirs. A fresh install is seeded with invoice, order_confirmation,
     * shipping_notice, dunning, and the set seeds on first read too, so the page
     * is never empty. The whole set comes back in one page in the tenant's own
     * order — this route takes no limit/offset/order, so `page` describes the
     * full set. Retired values are included; `?active=true` answers only the
     * values on offer, `?active=false` only the retired ones. No other filter is
     * taken.
     *
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointKindsList(?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contact-point-kinds'
        );

        $apiQuery = [];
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
     * Extends this tenant's recipient types set with a value of their own — the
     * whole reason these four stopped being CHECK constraints. Which document a
     * contact point receives. Four is what an ERP delivers per debtor; a merchant
     * whose own mails a credit note or a statement separately adds theirs. The
     * code is lowercase and becomes what `contact_points.kind` stores; it cannot
     * be changed afterwards, because every record carrying it would be orphaned.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?ContactPointKindCreateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointKindsCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?ContactPointKindCreateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contact-point-kinds'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Takes a value out of the recipient types set. There is no foreign key
     * behind `contact_points.kind` — one added to a table that starts empty
     * fails the migration of every existing tenant — so this route IS the
     * integrity: it refuses while any record still carries the code, and it
     * refuses to empty the set. Retiring a value that is in use is therefore a
     * two-step job: move the records onto another value first, then remove it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointKindsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact-point-kinds/{id}'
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
     * One value of the recipient types set, by its id — its code, its fallback
     * title, the per-language `labels` an operator reads and the badge `tone` a
     * client renders it with. Which document a contact point receives. Four is
     * what an ERP delivers per debtor; a merchant whose own mails a credit note
     * or a statement separately adds theirs. Reading one value is the rare path:
     * `GET /customers/contact-point-kinds` answers the whole set in a single
     * page, which is what a select needs.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointKindsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact-point-kinds/{id}'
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
     * Everything about a value except the value itself: its titles, its help
     * text, its badge tone, its `position` in the select, and which one of the
     * set is the default. The `code` is immutable, so no record carrying it is
     * ever orphaned by an edit here — a merchant who retitles `invoice` to
     * wording of their own changes what people READ and nothing about what
     * `contact_points.kind` stores. Seeded values (`is_system`) are renameable
     * like any other, and re-seeding leaves the rename alone.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?ContactPointKindUpdateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointKindsUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?string $title = null, ?ContactPointKindUpdateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact-point-kinds/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * What kind of business a company is, as the merchant sorts its customers —
     * an electrical installer, a heating engineer, a public authority. Offered at
     * registration; a buyer picks one and the merchant moves the company
     * afterwards. A fresh install is seeded with nothing: the set is empty until
     * the merchant adds values, and an empty set is a real answer — a form
     * hides the field while it is. The whole set comes back in one page in the
     * tenant's own order — this route takes no limit/offset/order, so `page`
     * describes the full set. Retired values are included; `?active=true` answers
     * only the values on offer, `?active=false` only the retired ones. No other
     * filter is taken.
     *
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function customersCustomerGroupsList(?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/customer-groups'
        );

        $apiQuery = [];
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
     * Extends this tenant's customer groups set with a value of their own — the
     * whole reason these four stopped being CHECK constraints. What kind of
     * business a company is, as the merchant sorts its customers — an
     * electrical installer, a heating engineer, a public authority. Offered at
     * registration; a buyer picks one and the merchant moves the company
     * afterwards. The code is lowercase and becomes what
     * `organizations.customer_group` stores; it cannot be changed afterwards,
     * because every record carrying it would be orphaned.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?CustomerGroupCreateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersCustomerGroupsCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?CustomerGroupCreateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/customer-groups'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Takes a value out of the customer groups set. There is no foreign key
     * behind `organizations.customer_group` — one added to a table that starts
     * empty fails the migration of every existing tenant — so this route IS the
     * integrity: it refuses while any record still carries the code (the set
     * itself may be emptied: nothing needs a value from it). Retiring a value
     * that is in use is therefore a two-step job: move the records onto another
     * value first, then remove it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersCustomerGroupsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/customer-groups/{id}'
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
     * One value of the customer groups set, by its id — its code, its fallback
     * title, the per-language `labels` an operator reads and the badge `tone` a
     * client renders it with. What kind of business a company is, as the merchant
     * sorts its customers — an electrical installer, a heating engineer, a
     * public authority. Offered at registration; a buyer picks one and the
     * merchant moves the company afterwards. Reading one value is the rare path:
     * `GET /customers/customer-groups` answers the whole set in a single page,
     * which is what a select needs.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersCustomerGroupsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/customer-groups/{id}'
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
     * Everything about a value except the value itself: its titles, its help
     * text, its badge tone, its `position` in the select, and which one of the
     * set is the default. The `code` is immutable, so no record carrying it is
     * ever orphaned by an edit here — a merchant who retitles
     * `electrical_installer` to wording of their own changes what people READ and
     * nothing about what `organizations.customer_group` stores. Seeded values
     * (`is_system`) are renameable like any other, and re-seeding leaves the
     * rename alone.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?CustomerGroupUpdateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersCustomerGroupsUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?string $title = null, ?CustomerGroupUpdateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/customer-groups/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * What the app.installed event runs. It fills all 8 of the value sets a
     * tenant needs before anything else works — the payment terms, the address
     * types, the lifecycle stages, the contact stages, the activity types, the
     * recipient types, the customer groups and the legal forms — in one call.
     * Idempotent by code: a set that already has its rows is left completely
     * alone, so a re-delivered event and a merchant's renames both survive. A
     * tenant installed before these tables existed is seeded lazily instead, by
     * the first read that finds one empty.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersDefaults(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/defaults'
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
     * A company's legal form — GmbH, GmbH & Co. KG, sole trader. Offered at
     * registration, and the company keeps it. A fresh install is seeded with
     * nothing: the set is empty until the merchant adds values, and an empty set
     * is a real answer — a form hides the field while it is. The whole set
     * comes back in one page in the tenant's own order — this route takes no
     * limit/offset/order, so `page` describes the full set. Retired values are
     * included; `?active=true` answers only the values on offer, `?active=false`
     * only the retired ones. No other filter is taken.
     *
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function customersLegalFormsList(?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/legal-forms'
        );

        $apiQuery = [];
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
     * Extends this tenant's legal forms set with a value of their own — the
     * whole reason these four stopped being CHECK constraints. A company's legal
     * form — GmbH, GmbH & Co. KG, sole trader. Offered at registration, and the
     * company keeps it. The code is lowercase and becomes what
     * `organizations.legal_form` stores; it cannot be changed afterwards, because
     * every record carrying it would be orphaned.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?LegalFormCreateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersLegalFormsCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?LegalFormCreateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/legal-forms'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Takes a value out of the legal forms set. There is no foreign key behind
     * `organizations.legal_form` — one added to a table that starts empty fails
     * the migration of every existing tenant — so this route IS the integrity:
     * it refuses while any record still carries the code (the set itself may be
     * emptied: nothing needs a value from it). Retiring a value that is in use is
     * therefore a two-step job: move the records onto another value first, then
     * remove it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersLegalFormsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/legal-forms/{id}'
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
     * One value of the legal forms set, by its id — its code, its fallback
     * title, the per-language `labels` an operator reads and the badge `tone` a
     * client renders it with. A company's legal form — GmbH, GmbH & Co. KG,
     * sole trader. Offered at registration, and the company keeps it. Reading one
     * value is the rare path: `GET /customers/legal-forms` answers the whole set
     * in a single page, which is what a select needs.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersLegalFormsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/legal-forms/{id}'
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
     * Everything about a value except the value itself: its titles, its help
     * text, its badge tone, its `position` in the select, and which one of the
     * set is the default. The `code` is immutable, so no record carrying it is
     * ever orphaned by an edit here — a merchant who retitles `gmbh` to wording
     * of their own changes what people READ and nothing about what
     * `organizations.legal_form` stores. Seeded values (`is_system`) are
     * renameable like any other, and re-seeding leaves the rename alone.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?LegalFormUpdateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersLegalFormsUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?string $title = null, ?LegalFormUpdateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/legal-forms/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Where a company stands in the sales pipeline — a separate axis from
     * status, and one whose steps are a sales team's own. A fresh install is
     * seeded with lead, prospect, customer, churned, and the set seeds on first
     * read too, so the page is never empty and `organizations.lifecycle_stage`
     * always has a value it may carry. The whole set comes back in one page in
     * the tenant's own order — this route takes no limit/offset/order, so
     * `page` describes the full set. Retired values are included; `?active=true`
     * answers only the values on offer, `?active=false` only the retired ones. No
     * other filter is taken.
     *
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function customersLifecycleStagesList(?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/lifecycle-stages'
        );

        $apiQuery = [];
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
     * Extends this tenant's lifecycle stages set with a value of their own —
     * the whole reason these four stopped being CHECK constraints. Where a
     * company stands in the sales pipeline — a separate axis from status, and
     * one whose steps are a sales team's own. The code is lowercase and becomes
     * what `organizations.lifecycle_stage` stores; it cannot be changed
     * afterwards, because every record carrying it would be orphaned.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?LifecycleStageCreateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersLifecycleStagesCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?LifecycleStageCreateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/lifecycle-stages'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Takes a value out of the lifecycle stages set. There is no foreign key
     * behind `organizations.lifecycle_stage` — one added to a table that starts
     * empty fails the migration of every existing tenant — so this route IS the
     * integrity: it refuses while any record still carries the code, and it
     * refuses to empty the set. Retiring a value that is in use is therefore a
     * two-step job: move the records onto another value first, then remove it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersLifecycleStagesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/lifecycle-stages/{id}'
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
     * One value of the lifecycle stages set, by its id — its code, its fallback
     * title, the per-language `labels` an operator reads and the badge `tone` a
     * client renders it with. Where a company stands in the sales pipeline — a
     * separate axis from status, and one whose steps are a sales team's own.
     * Reading one value is the rare path: `GET /customers/lifecycle-stages`
     * answers the whole set in a single page, which is what a select needs.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersLifecycleStagesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/lifecycle-stages/{id}'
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
     * Everything about a value except the value itself: its titles, its help
     * text, its badge tone, its `position` in the select, and which one of the
     * set is the default. The `code` is immutable, so no record carrying it is
     * ever orphaned by an edit here — a merchant who retitles `customer` to
     * wording of their own changes what people READ and nothing about what
     * `organizations.lifecycle_stage` stores. Seeded values (`is_system`) are
     * renameable like any other, and re-seeding leaves the rename alone.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?LifecycleStageUpdateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersLifecycleStagesUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?string $title = null, ?LifecycleStageUpdateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/lifecycle-stages/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * When a company has to pay. A wholesaler who agrees net 45 with one customer
     * used to need a release of this app to say so. A fresh install is seeded
     * with prepayment, direct_debit, net_7, net_14, net_30, net_60, net_90, and
     * the set seeds on first read too, so the page is never empty and
     * `organizations.payment_terms` always has a value it may carry. The whole
     * set comes back in one page in the tenant's own order — this route takes
     * no limit/offset/order, so `page` describes the full set. Retired values are
     * included; `?active=true` answers only the values on offer, `?active=false`
     * only the retired ones. No other filter is taken.
     *
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function customersPaymentTermsList(?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/payment-terms'
        );

        $apiQuery = [];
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
     * Extends this tenant's payment terms set with a value of their own — the
     * whole reason these four stopped being CHECK constraints. When a company has
     * to pay. A wholesaler who agrees net 45 with one customer used to need a
     * release of this app to say so. The code is lowercase and becomes what
     * `organizations.payment_terms` stores; it cannot be changed afterwards,
     * because every record carrying it would be orphaned.
     *
     * @param string $code
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?PaymentTermCreateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersPaymentTermsCreate(string $code, string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?PaymentTermCreateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/payment-terms'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Takes a value out of the payment terms set. There is no foreign key behind
     * `organizations.payment_terms` — one added to a table that starts empty
     * fails the migration of every existing tenant — so this route IS the
     * integrity: it refuses while any record still carries the code, and it
     * refuses to empty the set. Retiring a value that is in use is therefore a
     * two-step job: move the records onto another value first, then remove it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersPaymentTermsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/payment-terms/{id}'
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
     * One value of the payment terms set, by its id — its code, its fallback
     * title, the per-language `labels` an operator reads and the badge `tone` a
     * client renders it with. When a company has to pay. A wholesaler who agrees
     * net 45 with one customer used to need a release of this app to say so.
     * Reading one value is the rare path: `GET /customers/payment-terms` answers
     * the whole set in a single page, which is what a select needs.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersPaymentTermsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/payment-terms/{id}'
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
     * Everything about a value except the value itself: its titles, its help
     * text, its badge tone, its `position` in the select, and which one of the
     * set is the default. The `code` is immutable, so no record carrying it is
     * ever orphaned by an edit here — a merchant who retitles `net_30` to
     * wording of their own changes what people READ and nothing about what
     * `organizations.payment_terms` stores. Seeded values (`is_system`) are
     * renameable like any other, and re-seeding leaves the rename alone.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?bool $isDefault
     * @param array|\Revenexx\Omitted|null $labels
     * @param ?int $position
     * @param ?string $title
     * @param ?PaymentTermUpdateRequestTone $tone
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersPaymentTermsUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?bool $isDefault = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, ?int $position = null, ?string $title = null, ?PaymentTermUpdateRequestTone $tone = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/payment-terms/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tone)) {
            $apiParams['tone'] = $tone;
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
     * Discovery for the vocabulary routes: every enum this app publishes, each as
     * a name, a title and a description. The VALUES are deliberately left out —
     * this is the call that says which vocabularies exist, and the detail route
     * is the one that answers what is in them. Names: address-types,
     * contact-event-kinds, contact-lifecycle-stages, contact-point-kinds,
     * contact-statuses, credit-limit-modes, customer-groups, lead-sources,
     * legal-forms, lifecycle-stages, locales, order-approval-modes,
     * organization-statuses, payment-terms, permissions, registration-statuses,
     * roles, rule-matches, segment-member-types, segment-sources,
     * shipping-advice, shop-access. Fetch one with GET
     * /customers/vocabularies/{name}; a client holding the qualified pair
     * 'customers.<name>' builds that URL from the pair alone.
     *
     * @throws RevenexxException
     * @return array
     */
    public function customersVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/vocabularies'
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
     * One vocabulary in full: every permitted value, each with its title, its
     * description and the badge tone a client renders it with — enough to build
     * a select without a second call. Two kinds of set, and 'source' says which
     * one answered. 'schema' — the values are read out of the column's CHECK
     * constraint, so the served set IS the enforced set and the two cannot drift;
     * a value added to the constraint appears here even before anyone labels it,
     * titled from its own key. 'table' — the values are the TENANT's own rows
     * (payment terms, address types, lifecycle stages, activity types, roles), so
     * they carry labels/descriptions per locale, is_system, is_default and
     * active, and a merchant may add to them without a release of this app. A
     * value the merchant retired (active: false) is not in 'values', which is
     * what a picker offers; it is in 'inactive', in the same shape, so a screen
     * still renders the title of a record that carries one from this one answer.
     * 'tenant'/'defaults' are the two answers for a set the merchant configures
     * but may not extend. Either way 'closed' is true: the set is exhaustive at
     * this moment, so a value in neither 'values' nor 'inactive' is stale data
     * rather than a missing label. Values come back in the order a select should
     * offer them — lifecycle order for a status, the merchant's own position
     * for a table. Names: address-types, contact-event-kinds,
     * contact-lifecycle-stages, contact-point-kinds, contact-statuses,
     * credit-limit-modes, customer-groups, lead-sources, legal-forms,
     * lifecycle-stages, locales, order-approval-modes, organization-statuses,
     * payment-terms, permissions, registration-statuses, roles, rule-matches,
     * segment-member-types, segment-sources, shipping-advice, shop-access.
     *
     * @param CustomersVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function customersVocabulariesGet(CustomersVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/customers/vocabularies/{name}'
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
