<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ShippingCarriersListStatus;
use Revenexx\Enums\ShippingCarrierStatus;

class ShippingCarriers extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filterable by exact column value — `?code=`, `?status=` and
     * `?service_level=` are applied as equalities and echoed back in `filter`. A
     * query key that names no column of this entity is SILENTLY IGNORED: the page
     * comes back unfiltered, 200, with an empty `filter`, so compare the echo
     * against what you sent rather than trusting the status.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $code
     * @param ?ShippingCarriersListStatus $status
     * @param ?string $serviceLevel
     * @param ?string $externalId
     * @throws RevenexxException
     * @return array
     */
    public function shippingCarriersList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $code = null, ?ShippingCarriersListStatus $status = null, ?string $serviceLevel = null, ?string $externalId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/shipping/carriers'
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
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($serviceLevel)) {
            Client::appendQuery($apiQuery, 'service_level', $serviceLevel, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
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
     * A carrier row is one company shipping one class of service: it owns the
     * tracking-URL template, the service level, the transit days, the pickup
     * cut-off and the handling days, and every method that ships with it inherits
     * all of those unless it states its own. A carrier selling both a parcel and
     * an express product is two rows. Reach for it for a carrier this app does
     * not describe — a regional courier, a forwarder, an own fleet; for the
     * DACH networks read GET /shipping/carriers/catalog and let POST
     * /shipping/carriers/defaults write them. A create cannot omit `code` and
     * `name`; every other column is optional or defaulted by the database. Two
     * rows of this tenant may not share `code` or `external_id` — that is the
     * 409. `service_level` has to name one of the tenant's own levels and
     * `cutoff_time` has to be HH:MM in 24-hour UTC — both are refused rather
     * than stored, because a cut-off the estimator cannot read would be dropped
     * in silence and the shop would keep promising a ship date nobody computed.
     * Creating a carrier quotes nothing on its own: a method has to reference it
     * (`carrier_id`, or a `carrier` text equal to this code) before any of it is
     * inherited.
     *
     * @param string $code
     * @param string $name
     * @param array|\Revenexx\Omitted|null $countries
     * @param string|\Revenexx\Omitted|null $cutoffTime
     * @param int|\Revenexx\Omitted|null $etaDaysMax
     * @param int|\Revenexx\Omitted|null $etaDaysMin
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param int|\Revenexx\Omitted|null $handlingDays
     * @param array|\Revenexx\Omitted|null $labels
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?int $position
     * @param ?string $serviceLevel
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?ShippingCarrierStatus $status
     * @param string|\Revenexx\Omitted|null $trackingUrlTemplate
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingCarriersCreate(string $code, string $name, array|\Revenexx\Omitted|null $countries = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $cutoffTime = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $etaDaysMax = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $etaDaysMin = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $handlingDays = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?int $position = null, ?string $serviceLevel = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?ShippingCarrierStatus $status = null, string|\Revenexx\Omitted|null $trackingUrlTemplate = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/shipping/carriers'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if ($countries !== \Revenexx\Omitted::Value) {
            $apiParams['countries'] = $countries;
        }
        if ($cutoffTime !== \Revenexx\Omitted::Value) {
            $apiParams['cutoff_time'] = $cutoffTime;
        }
        if ($etaDaysMax !== \Revenexx\Omitted::Value) {
            $apiParams['eta_days_max'] = $etaDaysMax;
        }
        if ($etaDaysMin !== \Revenexx\Omitted::Value) {
            $apiParams['eta_days_min'] = $etaDaysMin;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($handlingDays !== \Revenexx\Omitted::Value) {
            $apiParams['handling_days'] = $handlingDays;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($serviceLevel)) {
            $apiParams['service_level'] = $serviceLevel;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if ($trackingUrlTemplate !== \Revenexx\Omitted::Value) {
            $apiParams['tracking_url_template'] = $trackingUrlTemplate;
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
     * The DACH set — the three German parcel networks, the express carriers,
     * the AT/CH incumbents and the pallet forwarders — each with the tracking
     * template, service level, transit time and pickup cut-off it would be
     * created with. `seeded` marks the four a fresh install already has. Adding a
     * carrier is a data change, never a code change, and a merchant may of course
     * create one that is not in here at all.
     *
     * @throws RevenexxException
     * @return array
     */
    public function shippingCarriersCatalog(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/shipping/carriers/catalog'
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
     * The four networks a DACH shop is expected to have — DHL, DPD, GLS and UPS
     * — created by code, and only the ones that are missing. The app runs this
     * itself on `app.installed`, so a fresh install already has them; calling it
     * by hand afterwards is how a tenant that predates a catalog entry catches
     * up, and calling it twice costs nothing, because it reconciles rather than
     * seeds. An existing row belongs to the merchant: only columns that are
     * genuinely EMPTY are filled in (a tracking template added to the catalog
     * after their install), never a value they set. Nothing is deleted.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingCarriersDefaults(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/shipping/carriers/defaults'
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
     * Deleting one clears `shipping_methods.carrier_id` rather than deleting
     * those rows — the foreign keys decide that, not this route. So a method
     * that referenced this carrier keeps working and resolves through its
     * `carrier` code instead, which is also why this never answers a conflict —
     * and it is the reason to prefer `status: 'retired'` where the carrier is
     * merely finished. What the method silently LOSES is everything it was
     * inheriting: the tracking template, the pickup cut-off, the handling days
     * and the transit days. Unless its `carrier` text still matches another
     * carrier, its ship date is recomputed on the market's own cut-off and
     * handling settings, and a method that stated no `eta_days_min`/`max` of its
     * own stops carrying a `delivery` estimate altogether. Nothing errors; the
     * promise in the checkout just changes.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingCarriersDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/shipping/carriers/{id}'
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
     * A carrier row is one company shipping one class of service: it owns the
     * tracking-URL template, the service level, the transit days, the pickup
     * cut-off and the handling days, and every method that ships with it inherits
     * all of those unless it states its own. A carrier selling both a parcel and
     * an express product is two rows. Read it when you need to know what a
     * method's delivery promise really is: `cutoff_time`, `handling_days` and
     * `eta_days_min`/`max` are inherited from here, so a shop that seems to
     * promise the wrong ship date is usually explained by this row rather than by
     * the method. It does NOT say which methods ship with it — that is GET
     * /shipping/methods?carrier_id=… for the ones holding a reference and
     * ?carrier=… for the ones still resolving through the legacy code text.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function shippingCarriersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/shipping/carriers/{id}'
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
     * A carrier row is one company shipping one class of service: it owns the
     * tracking-URL template, the service level, the transit days, the pickup
     * cut-off and the handling days, and every method that ships with it inherits
     * all of those unless it states its own. A carrier selling both a parcel and
     * an express product is two rows. A partial update — send only what
     * changes, which is where a carrier is paused, given a different tracking
     * template, or moved to another pickup cut-off or transit time. This is the
     * one switch that acts on several methods at once, in both directions. Moving
     * `status` off 'active' takes every method that ships with this carrier out
     * of POST /shipping/rates with a reason, which beats disabling each of them
     * and forgetting one; tracking links are deliberately not gated on it, so a
     * retired carrier's old shipments stay resolvable. Editing `cutoff_time` or
     * `handling_days` MOVES THE PROMISED SHIP DATE of every method that ships
     * with this carrier: the estimator adds the handling days, then one further
     * day when the cut-off has already passed at the instant being evaluated —
     * compared at or after, in UTC, and as calendar days that do not skip a
     * weekend. Editing `eta_days_min`/`max` leaves the ship date where it is and
     * moves the DELIVERY WINDOW instead (`earliest` / `latest` are the ship date
     * plus those transit days) of every method that states no ETA of its own. Two
     * rows of this tenant may not share `code` or `external_id` — that is the
     * 409.
     *
     * @param string $id
     * @param ?string $code
     * @param array|\Revenexx\Omitted|null $countries
     * @param string|\Revenexx\Omitted|null $cutoffTime
     * @param int|\Revenexx\Omitted|null $etaDaysMax
     * @param int|\Revenexx\Omitted|null $etaDaysMin
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param int|\Revenexx\Omitted|null $handlingDays
     * @param array|\Revenexx\Omitted|null $labels
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param ?int $position
     * @param ?string $serviceLevel
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?ShippingCarrierStatus $status
     * @param string|\Revenexx\Omitted|null $trackingUrlTemplate
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingCarriersUpdate(string $id, ?string $code = null, array|\Revenexx\Omitted|null $countries = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $cutoffTime = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $etaDaysMax = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $etaDaysMin = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $handlingDays = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, ?int $position = null, ?string $serviceLevel = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?ShippingCarrierStatus $status = null, string|\Revenexx\Omitted|null $trackingUrlTemplate = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/shipping/carriers/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($countries !== \Revenexx\Omitted::Value) {
            $apiParams['countries'] = $countries;
        }
        if ($cutoffTime !== \Revenexx\Omitted::Value) {
            $apiParams['cutoff_time'] = $cutoffTime;
        }
        if ($etaDaysMax !== \Revenexx\Omitted::Value) {
            $apiParams['eta_days_max'] = $etaDaysMax;
        }
        if ($etaDaysMin !== \Revenexx\Omitted::Value) {
            $apiParams['eta_days_min'] = $etaDaysMin;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($handlingDays !== \Revenexx\Omitted::Value) {
            $apiParams['handling_days'] = $handlingDays;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($serviceLevel)) {
            $apiParams['service_level'] = $serviceLevel;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if ($trackingUrlTemplate !== \Revenexx\Omitted::Value) {
            $apiParams['tracking_url_template'] = $trackingUrlTemplate;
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
     * Hand in a carrier code and the tracking number printed on the label, and
     * this answers the URL a buyer follows. The carrier owns the URL format, so
     * nobody else has to. `order_shipments` stores a tracking_url per shipment
     * today, which is one carrier's URL shape copied into every row — the day
     * it changes, every historic link is wrong. Ask here instead. Tracking is NOT
     * gated on carrier status: a retired carrier's old shipments stay resolvable.
     *
     * @param string $carrier
     * @param string|\Revenexx\Omitted|null $country
     * @param string|\Revenexx\Omitted|null $postalCode
     * @param string|\Revenexx\Omitted|null $trackingCode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function shippingTracking(string $carrier, string|\Revenexx\Omitted|null $country = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $postalCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trackingCode = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/shipping/tracking'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['carrier'] = $carrier;
        if ($country !== \Revenexx\Omitted::Value) {
            $apiParams['country'] = $country;
        }
        if ($postalCode !== \Revenexx\Omitted::Value) {
            $apiParams['postal_code'] = $postalCode;
        }
        if ($trackingCode !== \Revenexx\Omitted::Value) {
            $apiParams['tracking_code'] = $trackingCode;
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
}
