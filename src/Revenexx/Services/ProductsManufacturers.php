<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ProductsTrashed;

class ProductsManufacturers extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A manufacturer is the company a product is made by, kept once and pointed
     * at by every product it makes (`products.manufacturer_id`) instead of
     * repeated as free text on each. It carries what a brand page shows (name,
     * logo, a description per language, website) and what the EU General Product
     * Safety Regulation requires an offer to name: the legal name, postal address
     * and e-mail address of the manufacturer, and for one outside the European
     * Economic Area the responsible person in the EEA. `gpsr_complete` says
     * whether those are all there. A manufacturer is maintained globally —
     * visible in every market — and can be restricted to markets like a
     * category.
     *
     * Every column of `manufacturers` is an exact-match query parameter, `order`
     * sorts by one column, and `limit`/`offset` page through `page.total`. A
     * query key that is NOT a column is dropped rather than refused, and the
     * `filter` object echoes the ones that were understood — that echo is the
     * only way to tell an unfiltered answer from an empty one. It reads rows
     * exactly as they are stored: no join is resolved, no jsonb value is
     * unpacked.
     *
     * Records in the trash are left out: `trashed=only` reads the trash itself,
     * `trashed=include` both. Any other value of `trashed` is refused with 400.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?ProductsTrashed $trashed
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $aliases
     * @param ?string $descriptions
     * @param ?string $logo
     * @param ?string $website
     * @param ?string $legalName
     * @param ?string $street
     * @param ?string $postalCode
     * @param ?string $city
     * @param ?string $country
     * @param ?string $email
     * @param ?string $eeaResponsibleName
     * @param ?string $eeaResponsibleStreet
     * @param ?string $eeaResponsiblePostalCode
     * @param ?string $eeaResponsibleCity
     * @param ?string $eeaResponsibleCountry
     * @param ?string $eeaResponsibleEmail
     * @param ?string $postalAddress
     * @param ?string $eeaResponsibleAddress
     * @param ?bool $gpsrComplete
     * @param ?bool $active
     * @param ?string $externalId
     * @param ?string $externalRefs
     * @param ?string $sourceSyncedAt
     * @param ?string $sourceData
     * @param ?string $metadata
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?string $deletedAt
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeAt
     * @param ?string $purgeBlockedReason
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersList(?int $limit = null, ?int $offset = null, ?string $order = null, ?ProductsTrashed $trashed = null, ?string $id = null, ?string $code = null, ?string $name = null, ?string $aliases = null, ?string $descriptions = null, ?string $logo = null, ?string $website = null, ?string $legalName = null, ?string $street = null, ?string $postalCode = null, ?string $city = null, ?string $country = null, ?string $email = null, ?string $eeaResponsibleName = null, ?string $eeaResponsibleStreet = null, ?string $eeaResponsiblePostalCode = null, ?string $eeaResponsibleCity = null, ?string $eeaResponsibleCountry = null, ?string $eeaResponsibleEmail = null, ?string $postalAddress = null, ?string $eeaResponsibleAddress = null, ?bool $gpsrComplete = null, ?bool $active = null, ?string $externalId = null, ?string $externalRefs = null, ?string $sourceSyncedAt = null, ?string $sourceData = null, ?string $metadata = null, ?string $createdAt = null, ?string $updatedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/manufacturers'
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
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($aliases)) {
            Client::appendQuery($apiQuery, 'aliases', $aliases, 'form', true, false);
        }
        if (!is_null($descriptions)) {
            Client::appendQuery($apiQuery, 'descriptions', $descriptions, 'form', true, false);
        }
        if (!is_null($logo)) {
            Client::appendQuery($apiQuery, 'logo', $logo, 'form', true, false);
        }
        if (!is_null($website)) {
            Client::appendQuery($apiQuery, 'website', $website, 'form', true, false);
        }
        if (!is_null($legalName)) {
            Client::appendQuery($apiQuery, 'legal_name', $legalName, 'form', true, false);
        }
        if (!is_null($street)) {
            Client::appendQuery($apiQuery, 'street', $street, 'form', true, false);
        }
        if (!is_null($postalCode)) {
            Client::appendQuery($apiQuery, 'postal_code', $postalCode, 'form', true, false);
        }
        if (!is_null($city)) {
            Client::appendQuery($apiQuery, 'city', $city, 'form', true, false);
        }
        if (!is_null($country)) {
            Client::appendQuery($apiQuery, 'country', $country, 'form', true, false);
        }
        if (!is_null($email)) {
            Client::appendQuery($apiQuery, 'email', $email, 'form', true, false);
        }
        if (!is_null($eeaResponsibleName)) {
            Client::appendQuery($apiQuery, 'eea_responsible_name', $eeaResponsibleName, 'form', true, false);
        }
        if (!is_null($eeaResponsibleStreet)) {
            Client::appendQuery($apiQuery, 'eea_responsible_street', $eeaResponsibleStreet, 'form', true, false);
        }
        if (!is_null($eeaResponsiblePostalCode)) {
            Client::appendQuery($apiQuery, 'eea_responsible_postal_code', $eeaResponsiblePostalCode, 'form', true, false);
        }
        if (!is_null($eeaResponsibleCity)) {
            Client::appendQuery($apiQuery, 'eea_responsible_city', $eeaResponsibleCity, 'form', true, false);
        }
        if (!is_null($eeaResponsibleCountry)) {
            Client::appendQuery($apiQuery, 'eea_responsible_country', $eeaResponsibleCountry, 'form', true, false);
        }
        if (!is_null($eeaResponsibleEmail)) {
            Client::appendQuery($apiQuery, 'eea_responsible_email', $eeaResponsibleEmail, 'form', true, false);
        }
        if (!is_null($postalAddress)) {
            Client::appendQuery($apiQuery, 'postal_address', $postalAddress, 'form', true, false);
        }
        if (!is_null($eeaResponsibleAddress)) {
            Client::appendQuery($apiQuery, 'eea_responsible_address', $eeaResponsibleAddress, 'form', true, false);
        }
        if (!is_null($gpsrComplete)) {
            Client::appendQuery($apiQuery, 'gpsr_complete', $gpsrComplete, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($externalRefs)) {
            Client::appendQuery($apiQuery, 'external_refs', $externalRefs, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
        }
        if (!is_null($sourceData)) {
            Client::appendQuery($apiQuery, 'source_data', $sourceData, 'form', true, false);
        }
        if (!is_null($metadata)) {
            Client::appendQuery($apiQuery, 'metadata', $metadata, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($deletedAt)) {
            Client::appendQuery($apiQuery, 'deleted_at', $deletedAt, 'form', true, false);
        }
        if (!is_null($deletedBy)) {
            Client::appendQuery($apiQuery, 'deleted_by', $deletedBy, 'form', true, false);
        }
        if (!is_null($deletedById)) {
            Client::appendQuery($apiQuery, 'deleted_by_id', $deletedById, 'form', true, false);
        }
        if (!is_null($trashBatch)) {
            Client::appendQuery($apiQuery, 'trash_batch', $trashBatch, 'form', true, false);
        }
        if (!is_null($purgeAt)) {
            Client::appendQuery($apiQuery, 'purge_at', $purgeAt, 'form', true, false);
        }
        if (!is_null($purgeBlockedReason)) {
            Client::appendQuery($apiQuery, 'purge_blocked_reason', $purgeBlockedReason, 'form', true, false);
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
     * Creates one manufacturer and answers 201 with the stored row, including the
     * id and the timestamps the database filled in — a client never sends an
     * id, it reads one back and uses it in the path of every later call.
     *
     * A manufacturer is the company a product is made by, kept once and pointed
     * at by every product it makes (`products.manufacturer_id`) instead of
     * repeated as free text on each. It carries what a brand page shows (name,
     * logo, a description per language, website) and what the EU General Product
     * Safety Regulation requires an offer to name: the legal name, postal address
     * and e-mail address of the manufacturer, and for one outside the European
     * Economic Area the responsible person in the EEA. `gpsr_complete` says
     * whether those are all there. A manufacturer is maintained globally —
     * visible in every market — and can be restricted to markets like a
     * category.
     *
     * `code` and `name` are the only columns the database refuses the row
     * without; everything else has a default or is nullable. A second row with
     * the same `code` answers 409.
     *
     * @param string $code
     * @param ?string $country
     * @param string $name
     * @param ?bool $active
     * @param ?mixed $aliases
     * @param string|\Revenexx\Omitted|null $city
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param ?mixed $descriptions
     * @param ?mixed $eeaResponsibleAddress
     * @param string|\Revenexx\Omitted|null $eeaResponsibleCity
     * @param string|\Revenexx\Omitted|null $eeaResponsibleCountry
     * @param string|\Revenexx\Omitted|null $eeaResponsibleEmail
     * @param string|\Revenexx\Omitted|null $eeaResponsibleName
     * @param string|\Revenexx\Omitted|null $eeaResponsiblePostalCode
     * @param string|\Revenexx\Omitted|null $eeaResponsibleStreet
     * @param string|\Revenexx\Omitted|null $email
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $legalName
     * @param string|\Revenexx\Omitted|null $logo
     * @param ?mixed $metadata
     * @param ?mixed $postalAddress
     * @param string|\Revenexx\Omitted|null $postalCode
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $street
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param string|\Revenexx\Omitted|null $website
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersCreate(string $code, ?string $country, string $name, ?bool $active = null, mixed $aliases = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $city = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, mixed $descriptions = \Revenexx\Omitted::Value, mixed $eeaResponsibleAddress = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleCity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleCountry = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleEmail = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsiblePostalCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleStreet = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $email = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $logo = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, mixed $postalAddress = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $postalCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $street = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $website = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/manufacturers'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($aliases !== \Revenexx\Omitted::Value) {
            $apiParams['aliases'] = $aliases;
        }
        if ($city !== \Revenexx\Omitted::Value) {
            $apiParams['city'] = $city;
        }
        $apiParams['code'] = $code;
        $apiParams['country'] = $country;
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($deletedBy !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by'] = $deletedBy;
        }
        if ($deletedById !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by_id'] = $deletedById;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if ($eeaResponsibleAddress !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_address'] = $eeaResponsibleAddress;
        }
        if ($eeaResponsibleCity !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_city'] = $eeaResponsibleCity;
        }
        if ($eeaResponsibleCountry !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_country'] = $eeaResponsibleCountry;
        }
        if ($eeaResponsibleEmail !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_email'] = $eeaResponsibleEmail;
        }
        if ($eeaResponsibleName !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_name'] = $eeaResponsibleName;
        }
        if ($eeaResponsiblePostalCode !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_postal_code'] = $eeaResponsiblePostalCode;
        }
        if ($eeaResponsibleStreet !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_street'] = $eeaResponsibleStreet;
        }
        if ($email !== \Revenexx\Omitted::Value) {
            $apiParams['email'] = $email;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($legalName !== \Revenexx\Omitted::Value) {
            $apiParams['legal_name'] = $legalName;
        }
        if ($logo !== \Revenexx\Omitted::Value) {
            $apiParams['logo'] = $logo;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if ($postalAddress !== \Revenexx\Omitted::Value) {
            $apiParams['postal_address'] = $postalAddress;
        }
        if ($postalCode !== \Revenexx\Omitted::Value) {
            $apiParams['postal_code'] = $postalCode;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($street !== \Revenexx\Omitted::Value) {
            $apiParams['street'] = $street;
        }
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
        }
        if ($website !== \Revenexx\Omitted::Value) {
            $apiParams['website'] = $website;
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
     * Moves a catalog from the free text `attribute_values.common.manufacturer`
     * to manufacturer records: one record per distinct name (trimmed, whitespace
     * collapsed, case ignored — 'Paul Horn' and 'PAUL HORN' are one), each
     * product linked through `manufacturer_id`. A name an existing record already
     * carries — by name, or by the code it would get — is linked to that
     * record instead of founding a second one. The free text is left where it is.
     *
     * **Founded records are global and incomplete.** A record the migration
     * founds is assigned to no market — visible in every market, whichever
     * market the caller is working in — and carries only `code` and `name`: no
     * country, so `gpsr_complete` is false until somebody fills in the GPSR data.
     *
     * **Dry run by default.** Without `"dry_run": false` nothing is written and
     * the answer says what WOULD be created and linked for the products this call
     * walked.
     *
     * **Chunked and caller-driven**, like a category recompute: a call walks the
     * products that carry no `manufacturer_id` in id order for as long as the
     * gateway budget allows, and answers `done` and, while there is more, the
     * `cursor` to send back. Counts are per call. Idempotent: a product is linked
     * with a compare-and-set on `manufacturer_id` being empty, so one linked by
     * hand in the meantime keeps its link and a second run links nothing twice.
     *
     * @param string|\Revenexx\Omitted|null $cursor
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersMigrate(string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/manufacturers/migrate'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($cursor !== \Revenexx\Omitted::Value) {
            $apiParams['cursor'] = $cursor;
        }
        if (!is_null($dryRun)) {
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
     * The manufacturer record a name names — what an import calls instead of
     * founding manufacturers its own way. The name is matched the way the
     * migration matches it: trimmed, whitespace collapsed, case ignored, so 'Paul
     * Horn' and 'PAUL HORN' are one; failing that, a record whose code the name
     * would become. Nothing matches → the record is founded, assigned to no
     * market. It matches and `postal_address` differs from the stored one →
     * that address is written, with every check a manufacturer write applies. It
     * matches and nothing differs → nothing is written. A second identical call
     * therefore changes nothing and answers `resolved: matched`.
     *
     * A record founded without an address has no country, as one the migration
     * founds, and stays incomplete for GPSR until somebody fills it in.
     *
     * @param string $name
     * @param array|\Revenexx\Omitted|null $postalAddress
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersResolve(string $name, array|\Revenexx\Omitted|null $postalAddress = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/manufacturers/resolve'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['name'] = $name;
        if ($postalAddress !== \Revenexx\Omitted::Value) {
            $apiParams['postal_address'] = $postalAddress;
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
     * Deletes the manufacturers in the trash for good, oldest first, up to 200
     * per call, each through the same checks as a second `DELETE`. One that is
     * held is reported with its reason and the rest go on; `more` says another
     * call has work left. Refused with 403 for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/products/manufacturers/trash/empty'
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
     * Moves one manufacturer to the trash — or, called on one that is already
     * there, deletes it for good.
     *
     * The first call stamps the manufacturer, and nothing goes with it; all of
     * them share one `trash_batch` and come back together on `POST
     * …/{id}/restore`. Nothing that points at it changes: its assignments stay
     * and stop acting, and the answer lists them as warnings with a count. Its
     * code stays reserved while it is in the trash.
     *
     * The second call deletes it for good, with the rows of its group, and only
     * then do the cascades and `*.deleted` happen. It is refused with 409 while a
     * blocker holds: a switched-on product still made by the manufacturer holds
     * it; any other product is unlinked. A blocker that could not be checked
     * counts as one. It is refused with 403 for a storefront contact — deleting
     * for good is back-office work.
     *
     * An id no manufacturer of this tenant carries answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/manufacturers/{id}'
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
     * Reads one manufacturer by its id — the whole row, every column, as it is
     * stored.
     *
     * A manufacturer is the company a product is made by, kept once and pointed
     * at by every product it makes (`products.manufacturer_id`) instead of
     * repeated as free text on each. It carries what a brand page shows (name,
     * logo, a description per language, website) and what the EU General Product
     * Safety Regulation requires an offer to name: the legal name, postal address
     * and e-mail address of the manufacturer, and for one outside the European
     * Economic Area the responsible person in the EEA. `gpsr_complete` says
     * whether those are all there. A manufacturer is maintained globally —
     * visible in every market — and can be restricted to markets like a
     * category.
     *
     * An id no manufacturer of this tenant carries answers 404, and so does one
     * belonging to another tenant: row-level security makes that row invisible
     * rather than forbidden. A malformed id answers 400 before the route is
     * reached.
     *
     * Answered from the gateway's tenant cache for up to 30 minutes and dropped
     * the moment this entity is written, because the data model changes weekly at
     * most and every product page asks the same question.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/manufacturers/{id}'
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
     * Updates one manufacturer by id. A partial patch: the body names only the
     * columns to change and every column it leaves out keeps its current value,
     * so there is no read-modify-write and no way to blank a field by forgetting
     * it.
     *
     * A manufacturer is the company a product is made by, kept once and pointed
     * at by every product it makes (`products.manufacturer_id`) instead of
     * repeated as free text on each. It carries what a brand page shows (name,
     * logo, a description per language, website) and what the EU General Product
     * Safety Regulation requires an offer to name: the legal name, postal address
     * and e-mail address of the manufacturer, and for one outside the European
     * Economic Area the responsible person in the EEA. `gpsr_complete` says
     * whether those are all there. A manufacturer is maintained globally —
     * visible in every market — and can be restricted to markets like a
     * category.
     *
     * A body that names nothing writable is refused with 400 rather than answered
     * as a no-op, an id nobody carries answers 404, and a value that collides on
     * `code` answers 409.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?mixed $aliases
     * @param string|\Revenexx\Omitted|null $city
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $country
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param ?mixed $descriptions
     * @param ?mixed $eeaResponsibleAddress
     * @param string|\Revenexx\Omitted|null $eeaResponsibleCity
     * @param string|\Revenexx\Omitted|null $eeaResponsibleCountry
     * @param string|\Revenexx\Omitted|null $eeaResponsibleEmail
     * @param string|\Revenexx\Omitted|null $eeaResponsibleName
     * @param string|\Revenexx\Omitted|null $eeaResponsiblePostalCode
     * @param string|\Revenexx\Omitted|null $eeaResponsibleStreet
     * @param string|\Revenexx\Omitted|null $email
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $legalName
     * @param string|\Revenexx\Omitted|null $logo
     * @param ?mixed $metadata
     * @param ?string $name
     * @param ?mixed $postalAddress
     * @param string|\Revenexx\Omitted|null $postalCode
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $street
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param string|\Revenexx\Omitted|null $website
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersUpdate(string $id, ?bool $active = null, mixed $aliases = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $city = \Revenexx\Omitted::Value, ?string $code = null, string|\Revenexx\Omitted|null $country = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, mixed $descriptions = \Revenexx\Omitted::Value, mixed $eeaResponsibleAddress = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleCity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleCountry = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleEmail = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsiblePostalCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $eeaResponsibleStreet = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $email = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $logo = \Revenexx\Omitted::Value, mixed $metadata = \Revenexx\Omitted::Value, ?string $name = null, mixed $postalAddress = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $postalCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, mixed $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $street = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $website = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/manufacturers/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($aliases !== \Revenexx\Omitted::Value) {
            $apiParams['aliases'] = $aliases;
        }
        if ($city !== \Revenexx\Omitted::Value) {
            $apiParams['city'] = $city;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($country !== \Revenexx\Omitted::Value) {
            $apiParams['country'] = $country;
        }
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($deletedBy !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by'] = $deletedBy;
        }
        if ($deletedById !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by_id'] = $deletedById;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if ($eeaResponsibleAddress !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_address'] = $eeaResponsibleAddress;
        }
        if ($eeaResponsibleCity !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_city'] = $eeaResponsibleCity;
        }
        if ($eeaResponsibleCountry !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_country'] = $eeaResponsibleCountry;
        }
        if ($eeaResponsibleEmail !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_email'] = $eeaResponsibleEmail;
        }
        if ($eeaResponsibleName !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_name'] = $eeaResponsibleName;
        }
        if ($eeaResponsiblePostalCode !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_postal_code'] = $eeaResponsiblePostalCode;
        }
        if ($eeaResponsibleStreet !== \Revenexx\Omitted::Value) {
            $apiParams['eea_responsible_street'] = $eeaResponsibleStreet;
        }
        if ($email !== \Revenexx\Omitted::Value) {
            $apiParams['email'] = $email;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($legalName !== \Revenexx\Omitted::Value) {
            $apiParams['legal_name'] = $legalName;
        }
        if ($logo !== \Revenexx\Omitted::Value) {
            $apiParams['logo'] = $logo;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($postalAddress !== \Revenexx\Omitted::Value) {
            $apiParams['postal_address'] = $postalAddress;
        }
        if ($postalCode !== \Revenexx\Omitted::Value) {
            $apiParams['postal_code'] = $postalCode;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($street !== \Revenexx\Omitted::Value) {
            $apiParams['street'] = $street;
        }
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
        }
        if ($website !== \Revenexx\Omitted::Value) {
            $apiParams['website'] = $website;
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
     * Which of the data the EU General Product Safety Regulation (GPSR) requires
     * an online offer to name about its manufacturer this record carries, and
     * which it is missing: the legal name, a postal address with country and an
     * e-mail address, always; and for a manufacturer outside the European
     * Economic Area (EU plus Iceland, Liechtenstein, Norway) the responsible
     * person in the EEA with address and e-mail. The same rule as the stored
     * `gpsr_complete` column, spelled out per field so a form can say what to
     * fill in. It also answers both addresses as an offer prints them
     * (`address_lines`, `eea_responsible_address_lines`), so a product page or a
     * printout shows the lines rather than assembling them. Writes nothing.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersGpsr(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/manufacturers/{id}/gpsr'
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
     * Clears the manufacturer's `logo`, so a brand page shows its name instead.
     * Reach for it when a logo is wrong or outdated and there is no replacement
     * yet; to swap one logo for another, set the new one directly. The asset or
     * the stored file it pointed at is left alone — other records, or a
     * product's media, may still show it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersLogoRemove(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/manufacturers/{id}/logo'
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
     * Links the manufacturer's `logo` to an asset of this catalog by its code —
     * the search index resolves it to the asset's current delivery path or URL,
     * so a moved logo follows on its own — or sets a path or https URL given
     * directly. Uploading the bytes is the storage service's job (the Cockpit's
     * media picker does it and writes the path through the plain update); this
     * call is for a logo that already exists as an asset, which is the case after
     * an import.
     *
     * @param string $id
     * @param ?string $assetId
     * @param ?string $xpath
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersLogoSet(string $id, ?string $assetId = null, ?string $xpath = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/manufacturers/{id}/logo'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($assetId)) {
            $apiParams['asset_id'] = $assetId;
        }
        if (!is_null($xpath)) {
            $apiParams['path'] = $xpath;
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
     * Folds the manufacturers named in `from` into the one in the path, which
     * stays. The way to clean up records of one manufacturer founded in several
     * spellings — 'f-tronic' and 'F-tronic GmbH' — after a migration or an
     * import.
     *
     * **What moves.** Every product that points at a merged manufacturer points
     * at the one that stays, with its GPSR state — products in the trash too,
     * so a restore brings them back under it. Once no product points at a merged
     * manufacturer any more, it goes to the trash, with `metadata.merged_into`
     * naming the one that stays, and its code stays reserved there like any
     * trashed record's. `manufacturer.merged` is published once, on the channel
     * of the one that stays.
     *
     * **The one that stays wins.** A field it leaves empty is filled from the
     * first merged manufacturer, in the order of `from`, that has it: legal name,
     * e-mail, website, logo and external id one by one; its own address and the
     * responsible person in the EEA each as a whole, never one line from each;
     * the country with the address, or from the first that names one;
     * descriptions, external refs and metadata key by key. An address in another
     * country than its own is not taken and is named in `conflicts`. Code, name,
     * active flag and market assignments stay its own. The merged manufacturers'
     * names become its `aliases`, so resolving or migrating an old spelling lands
     * on it.
     *
     * **Dry run by default.** Without `"dry_run": false` nothing is written and
     * the answer says what would move, what would be filled and which aliases
     * would be added.
     *
     * **Chunked and caller-driven**, like the migration: a call moves products
     * for as long as the gateway budget allows and answers `done: false` while
     * some remain; send the same body again. Idempotent: a call after the merge
     * is done finds nothing to fill, nothing to move and nothing to trash, and
     * publishes nothing.
     *
     * @param string $id
     * @param array $from
     * @param ?bool $dryRun
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersMerge(string $id, array $from, ?bool $dryRun = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/manufacturers/{id}/merge'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        $apiParams['from'] = $from;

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
     * The products linked to one manufacturer through `products.manufacturer_id`,
     * paged — what a brand page lists and what an operator checks before
     * deleting a manufacturer. A product that still names the manufacturer only
     * in the older free text `attribute_values.common.manufacturer` is not
     * listed: it is not linked yet, and `POST /products/manufacturers/migrate` is
     * what links it. Answers the short product shape; read a product by id for
     * the whole row.
     *
     * @param string $id
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersProducts(string $id, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/manufacturers/{id}/products'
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
     * Brings a manufacturer back from the trash, together with every record that
     * went with it (its `trash_batch`). A record trashed on its own before stays
     * in the trash. Everything that pointed at it acts again as it did, because
     * nothing was changed when it went.
     *
     * Restoring needs the same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function productsManufacturersRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/products/manufacturers/{id}/restore'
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
