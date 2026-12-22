<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\CustomersAddressFormatGetCountry;
use Revenexx\Enums\CustomersAddressesListDeliveryPointType;
use Revenexx\Enums\CustomersAddressesListValidationStatus;
use Revenexx\Enums\AddressCreateRequestDeliveryPointType;
use Revenexx\Enums\AddressCreateRequestValidationStatus;
use Revenexx\Enums\AddressUpdateRequestDeliveryPointType;
use Revenexx\Enums\AddressUpdateRequestValidationStatus;
use Revenexx\Enums\CustomersOrganizationsListStatus;
use Revenexx\Enums\CreditLimitMode;
use Revenexx\Enums\ShippingAdvice;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\OrganizationStatus;
use Revenexx\Enums\OrganizationBlockRequestReason;
use Revenexx\Enums\OrganizationBlockRequestKind;
use Revenexx\Enums\OrganizationChangeCreditRequestReason;
use Revenexx\Enums\OrganizationChangeCreditRequestCreditLimitMode;

class CustomersOrganizations extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The address type every revenexx app stores a postal address as, and the
     * countries that carry rules for it. `schema` is the JSON Schema (2020-12)
     * itself, with a versioned `$id`
     * (https://schemas.revenexx.com/apps/customers/address/1.1.0.json) an app
     * pins its copy by; only `country_code` is required by the type, and what
     * else an address needs depends on its country. `countries` lists every ISO
     * 3166-1 code with rules, by code and name — read one with GET
     * /customers/address-format/{country}. The same for every tenant: this is a
     * contract, not data.
     *
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressFormatList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/address-format'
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
     * What an address in one country looks like and needs: the fields in the
     * order they are printed, the ones it requires, the postal-code pattern with
     * an example, the word a form shows for each field that varies by country
     * (de/en), the regions as ISO 3166-2 codes, and the contact fields (phone,
     * email) every country takes but never prints. Derived from Google's
     * libaddressinput data. A region the data names only in words carries `code:
     * null`; an address there gives the region by name in
     * `administrative_area_name`.
     *
     * @param CustomersAddressFormatGetCountry $country
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressFormatGet(CustomersAddressFormatGetCountry $country): array
    {
        $apiPath = str_replace(
            ['{country}'],
            [\rawurlencode(Client::simpleValue($country, false, false))],
            '/v1/customers/address-format/{country}'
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
     * A postal address used for billing or for shipping, owned by an organization
     * (the company address everyone in it may use), a contact (a private one only
     * that person uses), or both: a person's address inside their company. Both
     * owner columns are nullable and at least one is set. Sending neither is
     * refused (`address_owner_required`), and so is sending both when the contact
     * belongs to another organization (`contact_not_in_organization`). Every
     * address this tenant holds, filterable by owner (`organization_id`,
     * `contact_id`), by `type` and by any other column. It is how the addresses
     * tab of a company or a person is filled; the page is
     * `limit`/`offset`/`order`. A SALES USER is answered only the addresses of
     * the organizations in their data scope for
     * `revenexx.customers.organizations.read` (`organization_id`): an address
     * held by a contact alone, or by an organization out of scope, is absent from
     * a list and a 404 at its address.
     *
     * @param ?string $id
     * @param ?string $organizationId
     * @param ?string $contactId
     * @param ?string $type
     * @param ?string $company
     * @param ?string $name
     * @param ?string $name2
     * @param ?string $street
     * @param ?string $street2
     * @param ?string $zip
     * @param ?string $city
     * @param ?string $region
     * @param ?string $country
     * @param ?string $phone
     * @param ?string $email
     * @param ?string $addressLine3
     * @param ?string $dependentLocality
     * @param ?string $administrativeAreaCode
     * @param ?string $sortingCode
     * @param ?string $streetName
     * @param ?string $houseNumber
     * @param ?string $houseNumberAddition
     * @param ?CustomersAddressesListDeliveryPointType $deliveryPointType
     * @param ?string $deliveryPointId
     * @param ?string $languageCode
     * @param ?string $script
     * @param ?CustomersAddressesListValidationStatus $validationStatus
     * @param ?string $validatedAt
     * @param ?string $validationSource
     * @param ?bool $isDefault
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressesList(?string $id = null, ?string $organizationId = null, ?string $contactId = null, ?string $type = null, ?string $company = null, ?string $name = null, ?string $name2 = null, ?string $street = null, ?string $street2 = null, ?string $zip = null, ?string $city = null, ?string $region = null, ?string $country = null, ?string $phone = null, ?string $email = null, ?string $addressLine3 = null, ?string $dependentLocality = null, ?string $administrativeAreaCode = null, ?string $sortingCode = null, ?string $streetName = null, ?string $houseNumber = null, ?string $houseNumberAddition = null, ?CustomersAddressesListDeliveryPointType $deliveryPointType = null, ?string $deliveryPointId = null, ?string $languageCode = null, ?string $script = null, ?CustomersAddressesListValidationStatus $validationStatus = null, ?string $validatedAt = null, ?string $validationSource = null, ?bool $isDefault = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/addresses'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($type)) {
            Client::appendQuery($apiQuery, 'type', $type, 'form', true, false);
        }
        if (!is_null($company)) {
            Client::appendQuery($apiQuery, 'company', $company, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($name2)) {
            Client::appendQuery($apiQuery, 'name2', $name2, 'form', true, false);
        }
        if (!is_null($street)) {
            Client::appendQuery($apiQuery, 'street', $street, 'form', true, false);
        }
        if (!is_null($street2)) {
            Client::appendQuery($apiQuery, 'street2', $street2, 'form', true, false);
        }
        if (!is_null($zip)) {
            Client::appendQuery($apiQuery, 'zip', $zip, 'form', true, false);
        }
        if (!is_null($city)) {
            Client::appendQuery($apiQuery, 'city', $city, 'form', true, false);
        }
        if (!is_null($region)) {
            Client::appendQuery($apiQuery, 'region', $region, 'form', true, false);
        }
        if (!is_null($country)) {
            Client::appendQuery($apiQuery, 'country', $country, 'form', true, false);
        }
        if (!is_null($phone)) {
            Client::appendQuery($apiQuery, 'phone', $phone, 'form', true, false);
        }
        if (!is_null($email)) {
            Client::appendQuery($apiQuery, 'email', $email, 'form', true, false);
        }
        if (!is_null($addressLine3)) {
            Client::appendQuery($apiQuery, 'address_line3', $addressLine3, 'form', true, false);
        }
        if (!is_null($dependentLocality)) {
            Client::appendQuery($apiQuery, 'dependent_locality', $dependentLocality, 'form', true, false);
        }
        if (!is_null($administrativeAreaCode)) {
            Client::appendQuery($apiQuery, 'administrative_area_code', $administrativeAreaCode, 'form', true, false);
        }
        if (!is_null($sortingCode)) {
            Client::appendQuery($apiQuery, 'sorting_code', $sortingCode, 'form', true, false);
        }
        if (!is_null($streetName)) {
            Client::appendQuery($apiQuery, 'street_name', $streetName, 'form', true, false);
        }
        if (!is_null($houseNumber)) {
            Client::appendQuery($apiQuery, 'house_number', $houseNumber, 'form', true, false);
        }
        if (!is_null($houseNumberAddition)) {
            Client::appendQuery($apiQuery, 'house_number_addition', $houseNumberAddition, 'form', true, false);
        }
        if (!is_null($deliveryPointType)) {
            Client::appendQuery($apiQuery, 'delivery_point_type', $deliveryPointType, 'form', true, false);
        }
        if (!is_null($deliveryPointId)) {
            Client::appendQuery($apiQuery, 'delivery_point_id', $deliveryPointId, 'form', true, false);
        }
        if (!is_null($languageCode)) {
            Client::appendQuery($apiQuery, 'language_code', $languageCode, 'form', true, false);
        }
        if (!is_null($script)) {
            Client::appendQuery($apiQuery, 'script', $script, 'form', true, false);
        }
        if (!is_null($validationStatus)) {
            Client::appendQuery($apiQuery, 'validation_status', $validationStatus, 'form', true, false);
        }
        if (!is_null($validatedAt)) {
            Client::appendQuery($apiQuery, 'validated_at', $validatedAt, 'form', true, false);
        }
        if (!is_null($validationSource)) {
            Client::appendQuery($apiQuery, 'validation_source', $validationSource, 'form', true, false);
        }
        if (!is_null($isDefault)) {
            Client::appendQuery($apiQuery, 'is_default', $isDefault, 'form', true, false);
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
     * A postal address used for billing or for shipping, owned by an organization
     * (the company address everyone in it may use), a contact (a private one only
     * that person uses), or both: a person's address inside their company. Both
     * owner columns are nullable and at least one is set. Sending neither is
     * refused (`address_owner_required`), and so is sending both when the contact
     * belongs to another organization (`contact_not_in_organization`). `type`
     * names one of this tenant's own address types — billing and shipping are
     * seeded, and a merchant may add a works entrance or a central accounts
     * office without a release of this app. `is_default` picks the one a checkout
     * should preselect for that owner and that type. `country` is the only field
     * a create cannot omit; everything else is optional or defaulted by the
     * database. Two rows of this tenant may not share `external_id` (while
     * external_id IS NOT NULL).
     *
     * @param string|\Revenexx\Omitted|null $addressLine1
     * @param string|\Revenexx\Omitted|null $addressLine2
     * @param string|\Revenexx\Omitted|null $addressLine3
     * @param string|\Revenexx\Omitted|null $administrativeAreaCode
     * @param string|\Revenexx\Omitted|null $administrativeAreaName
     * @param string|\Revenexx\Omitted|null $careOf
     * @param string|\Revenexx\Omitted|null $city
     * @param string|\Revenexx\Omitted|null $company
     * @param string|\Revenexx\Omitted|null $contactId
     * @param ?string $country
     * @param ?string $countryCode
     * @param ?string $createdAt
     * @param string|\Revenexx\Omitted|null $deliveryPointId
     * @param AddressCreateRequestDeliveryPointType|\Revenexx\Omitted|null $deliveryPointType
     * @param string|\Revenexx\Omitted|null $dependentLocality
     * @param string|\Revenexx\Omitted|null $email
     * @param string|\Revenexx\Omitted|null $externalId
     * @param string|\Revenexx\Omitted|null $houseNumber
     * @param string|\Revenexx\Omitted|null $houseNumberAddition
     * @param ?bool $isDefault
     * @param string|\Revenexx\Omitted|null $languageCode
     * @param array|\Revenexx\Omitted|null $latin
     * @param string|\Revenexx\Omitted|null $locality
     * @param string|\Revenexx\Omitted|null $name
     * @param string|\Revenexx\Omitted|null $name2
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $organizationName
     * @param string|\Revenexx\Omitted|null $phone
     * @param string|\Revenexx\Omitted|null $postalCode
     * @param string|\Revenexx\Omitted|null $recipientName
     * @param string|\Revenexx\Omitted|null $region
     * @param string|\Revenexx\Omitted|null $script
     * @param string|\Revenexx\Omitted|null $sortingCode
     * @param ?string $street
     * @param string|\Revenexx\Omitted|null $street2
     * @param string|\Revenexx\Omitted|null $streetName
     * @param ?string $type
     * @param string|\Revenexx\Omitted|null $validatedAt
     * @param string|\Revenexx\Omitted|null $validationSource
     * @param AddressCreateRequestValidationStatus|\Revenexx\Omitted|null $validationStatus
     * @param string|\Revenexx\Omitted|null $zip
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressesCreate(string|\Revenexx\Omitted|null $addressLine1 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $addressLine2 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $addressLine3 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $administrativeAreaCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $administrativeAreaName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $careOf = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $city = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $company = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, ?string $country = null, ?string $countryCode = null, ?string $createdAt = null, string|\Revenexx\Omitted|null $deliveryPointId = \Revenexx\Omitted::Value, AddressCreateRequestDeliveryPointType|\Revenexx\Omitted|null $deliveryPointType = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dependentLocality = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $email = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $houseNumber = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $houseNumberAddition = \Revenexx\Omitted::Value, ?bool $isDefault = null, string|\Revenexx\Omitted|null $languageCode = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $latin = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $locality = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name2 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $phone = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $postalCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $recipientName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $region = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $script = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sortingCode = \Revenexx\Omitted::Value, ?string $street = null, string|\Revenexx\Omitted|null $street2 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $streetName = \Revenexx\Omitted::Value, ?string $type = null, string|\Revenexx\Omitted|null $validatedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validationSource = \Revenexx\Omitted::Value, AddressCreateRequestValidationStatus|\Revenexx\Omitted|null $validationStatus = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $zip = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/addresses'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($addressLine1 !== \Revenexx\Omitted::Value) {
            $apiParams['address_line1'] = $addressLine1;
        }
        if ($addressLine2 !== \Revenexx\Omitted::Value) {
            $apiParams['address_line2'] = $addressLine2;
        }
        if ($addressLine3 !== \Revenexx\Omitted::Value) {
            $apiParams['address_line3'] = $addressLine3;
        }
        if ($administrativeAreaCode !== \Revenexx\Omitted::Value) {
            $apiParams['administrative_area_code'] = $administrativeAreaCode;
        }
        if ($administrativeAreaName !== \Revenexx\Omitted::Value) {
            $apiParams['administrative_area_name'] = $administrativeAreaName;
        }
        if ($careOf !== \Revenexx\Omitted::Value) {
            $apiParams['care_of'] = $careOf;
        }
        if ($city !== \Revenexx\Omitted::Value) {
            $apiParams['city'] = $city;
        }
        if ($company !== \Revenexx\Omitted::Value) {
            $apiParams['company'] = $company;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($country)) {
            $apiParams['country'] = $country;
        }
        if (!is_null($countryCode)) {
            $apiParams['country_code'] = $countryCode;
        }
        if (!is_null($createdAt)) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($deliveryPointId !== \Revenexx\Omitted::Value) {
            $apiParams['delivery_point_id'] = $deliveryPointId;
        }
        if ($deliveryPointType !== \Revenexx\Omitted::Value) {
            $apiParams['delivery_point_type'] = $deliveryPointType;
        }
        if ($dependentLocality !== \Revenexx\Omitted::Value) {
            $apiParams['dependent_locality'] = $dependentLocality;
        }
        if ($email !== \Revenexx\Omitted::Value) {
            $apiParams['email'] = $email;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($houseNumber !== \Revenexx\Omitted::Value) {
            $apiParams['house_number'] = $houseNumber;
        }
        if ($houseNumberAddition !== \Revenexx\Omitted::Value) {
            $apiParams['house_number_addition'] = $houseNumberAddition;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($languageCode !== \Revenexx\Omitted::Value) {
            $apiParams['language_code'] = $languageCode;
        }
        if ($latin !== \Revenexx\Omitted::Value) {
            $apiParams['latin'] = $latin;
        }
        if ($locality !== \Revenexx\Omitted::Value) {
            $apiParams['locality'] = $locality;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($name2 !== \Revenexx\Omitted::Value) {
            $apiParams['name2'] = $name2;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($organizationName !== \Revenexx\Omitted::Value) {
            $apiParams['organization_name'] = $organizationName;
        }
        if ($phone !== \Revenexx\Omitted::Value) {
            $apiParams['phone'] = $phone;
        }
        if ($postalCode !== \Revenexx\Omitted::Value) {
            $apiParams['postal_code'] = $postalCode;
        }
        if ($recipientName !== \Revenexx\Omitted::Value) {
            $apiParams['recipient_name'] = $recipientName;
        }
        if ($region !== \Revenexx\Omitted::Value) {
            $apiParams['region'] = $region;
        }
        if ($script !== \Revenexx\Omitted::Value) {
            $apiParams['script'] = $script;
        }
        if ($sortingCode !== \Revenexx\Omitted::Value) {
            $apiParams['sorting_code'] = $sortingCode;
        }
        if (!is_null($street)) {
            $apiParams['street'] = $street;
        }
        if ($street2 !== \Revenexx\Omitted::Value) {
            $apiParams['street2'] = $street2;
        }
        if ($streetName !== \Revenexx\Omitted::Value) {
            $apiParams['street_name'] = $streetName;
        }
        if (!is_null($type)) {
            $apiParams['type'] = $type;
        }
        if ($validatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['validated_at'] = $validatedAt;
        }
        if ($validationSource !== \Revenexx\Omitted::Value) {
            $apiParams['validation_source'] = $validationSource;
        }
        if ($validationStatus !== \Revenexx\Omitted::Value) {
            $apiParams['validation_status'] = $validationStatus;
        }
        if ($zip !== \Revenexx\Omitted::Value) {
            $apiParams['zip'] = $zip;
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
     * A postal address used for billing or for shipping, owned by an organization
     * (the company address everyone in it may use), a contact (a private one only
     * that person uses), or both: a person's address inside their company. Both
     * owner columns are nullable and at least one is set. Sending neither is
     * refused (`address_owner_required`), and so is sending both when the contact
     * belongs to another organization (`contact_not_in_organization`). Removes
     * the address. Orders already placed keep the address they were placed with;
     * nothing in this app reaches back. Deleting one takes every `contact_points`
     * row that points at it with it — the foreign keys decide, not this route.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/addresses/{id}'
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
     * A postal address used for billing or for shipping, owned by an organization
     * (the company address everyone in it may use), a contact (a private one only
     * that person uses), or both: a person's address inside their company. Both
     * owner columns are nullable and at least one is set. Sending neither is
     * refused (`address_owner_required`), and so is sending both when the contact
     * belongs to another organization (`contact_not_in_organization`). One
     * address by id, whichever of the two owners it hangs off. A SALES USER is
     * answered only the addresses of the organizations in their data scope for
     * `revenexx.customers.organizations.read` (`organization_id`): an address
     * held by a contact alone, or by an organization out of scope, is absent from
     * a list and a 404 at its address.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/addresses/{id}'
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
     * A postal address used for billing or for shipping, owned by an organization
     * (the company address everyone in it may use), a contact (a private one only
     * that person uses), or both: a person's address inside their company. Both
     * owner columns are nullable and at least one is set. Sending neither is
     * refused (`address_owner_required`), and so is sending both when the contact
     * belongs to another organization (`contact_not_in_organization`). A partial
     * update — send only what changes. An empty body is refused rather than
     * answered as a no-op, so a client that built the wrong patch finds out; a
     * body that only repeats the record — a read sent back unchanged — is
     * answered 200 with the record and writes nothing. Two rows of this tenant
     * may not share `external_id` (while external_id IS NOT NULL).
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $addressLine1
     * @param string|\Revenexx\Omitted|null $addressLine2
     * @param string|\Revenexx\Omitted|null $addressLine3
     * @param string|\Revenexx\Omitted|null $administrativeAreaCode
     * @param string|\Revenexx\Omitted|null $administrativeAreaName
     * @param string|\Revenexx\Omitted|null $careOf
     * @param string|\Revenexx\Omitted|null $city
     * @param string|\Revenexx\Omitted|null $company
     * @param string|\Revenexx\Omitted|null $contactId
     * @param ?string $country
     * @param ?string $countryCode
     * @param string|\Revenexx\Omitted|null $deliveryPointId
     * @param AddressUpdateRequestDeliveryPointType|\Revenexx\Omitted|null $deliveryPointType
     * @param string|\Revenexx\Omitted|null $dependentLocality
     * @param string|\Revenexx\Omitted|null $email
     * @param string|\Revenexx\Omitted|null $externalId
     * @param string|\Revenexx\Omitted|null $houseNumber
     * @param string|\Revenexx\Omitted|null $houseNumberAddition
     * @param ?bool $isDefault
     * @param string|\Revenexx\Omitted|null $languageCode
     * @param array|\Revenexx\Omitted|null $latin
     * @param string|\Revenexx\Omitted|null $locality
     * @param string|\Revenexx\Omitted|null $name
     * @param string|\Revenexx\Omitted|null $name2
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $organizationName
     * @param string|\Revenexx\Omitted|null $phone
     * @param string|\Revenexx\Omitted|null $postalCode
     * @param string|\Revenexx\Omitted|null $recipientName
     * @param string|\Revenexx\Omitted|null $region
     * @param string|\Revenexx\Omitted|null $script
     * @param string|\Revenexx\Omitted|null $sortingCode
     * @param ?string $street
     * @param string|\Revenexx\Omitted|null $street2
     * @param string|\Revenexx\Omitted|null $streetName
     * @param ?string $type
     * @param string|\Revenexx\Omitted|null $validatedAt
     * @param string|\Revenexx\Omitted|null $validationSource
     * @param AddressUpdateRequestValidationStatus|\Revenexx\Omitted|null $validationStatus
     * @param string|\Revenexx\Omitted|null $zip
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAddressesUpdate(string $id, string|\Revenexx\Omitted|null $addressLine1 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $addressLine2 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $addressLine3 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $administrativeAreaCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $administrativeAreaName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $careOf = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $city = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $company = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, ?string $country = null, ?string $countryCode = null, string|\Revenexx\Omitted|null $deliveryPointId = \Revenexx\Omitted::Value, AddressUpdateRequestDeliveryPointType|\Revenexx\Omitted|null $deliveryPointType = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dependentLocality = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $email = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $houseNumber = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $houseNumberAddition = \Revenexx\Omitted::Value, ?bool $isDefault = null, string|\Revenexx\Omitted|null $languageCode = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $latin = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $locality = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name2 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $phone = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $postalCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $recipientName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $region = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $script = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sortingCode = \Revenexx\Omitted::Value, ?string $street = null, string|\Revenexx\Omitted|null $street2 = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $streetName = \Revenexx\Omitted::Value, ?string $type = null, string|\Revenexx\Omitted|null $validatedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validationSource = \Revenexx\Omitted::Value, AddressUpdateRequestValidationStatus|\Revenexx\Omitted|null $validationStatus = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $zip = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/addresses/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($addressLine1 !== \Revenexx\Omitted::Value) {
            $apiParams['address_line1'] = $addressLine1;
        }
        if ($addressLine2 !== \Revenexx\Omitted::Value) {
            $apiParams['address_line2'] = $addressLine2;
        }
        if ($addressLine3 !== \Revenexx\Omitted::Value) {
            $apiParams['address_line3'] = $addressLine3;
        }
        if ($administrativeAreaCode !== \Revenexx\Omitted::Value) {
            $apiParams['administrative_area_code'] = $administrativeAreaCode;
        }
        if ($administrativeAreaName !== \Revenexx\Omitted::Value) {
            $apiParams['administrative_area_name'] = $administrativeAreaName;
        }
        if ($careOf !== \Revenexx\Omitted::Value) {
            $apiParams['care_of'] = $careOf;
        }
        if ($city !== \Revenexx\Omitted::Value) {
            $apiParams['city'] = $city;
        }
        if ($company !== \Revenexx\Omitted::Value) {
            $apiParams['company'] = $company;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($country)) {
            $apiParams['country'] = $country;
        }
        if (!is_null($countryCode)) {
            $apiParams['country_code'] = $countryCode;
        }
        if ($deliveryPointId !== \Revenexx\Omitted::Value) {
            $apiParams['delivery_point_id'] = $deliveryPointId;
        }
        if ($deliveryPointType !== \Revenexx\Omitted::Value) {
            $apiParams['delivery_point_type'] = $deliveryPointType;
        }
        if ($dependentLocality !== \Revenexx\Omitted::Value) {
            $apiParams['dependent_locality'] = $dependentLocality;
        }
        if ($email !== \Revenexx\Omitted::Value) {
            $apiParams['email'] = $email;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($houseNumber !== \Revenexx\Omitted::Value) {
            $apiParams['house_number'] = $houseNumber;
        }
        if ($houseNumberAddition !== \Revenexx\Omitted::Value) {
            $apiParams['house_number_addition'] = $houseNumberAddition;
        }
        if (!is_null($isDefault)) {
            $apiParams['is_default'] = $isDefault;
        }
        if ($languageCode !== \Revenexx\Omitted::Value) {
            $apiParams['language_code'] = $languageCode;
        }
        if ($latin !== \Revenexx\Omitted::Value) {
            $apiParams['latin'] = $latin;
        }
        if ($locality !== \Revenexx\Omitted::Value) {
            $apiParams['locality'] = $locality;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($name2 !== \Revenexx\Omitted::Value) {
            $apiParams['name2'] = $name2;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($organizationName !== \Revenexx\Omitted::Value) {
            $apiParams['organization_name'] = $organizationName;
        }
        if ($phone !== \Revenexx\Omitted::Value) {
            $apiParams['phone'] = $phone;
        }
        if ($postalCode !== \Revenexx\Omitted::Value) {
            $apiParams['postal_code'] = $postalCode;
        }
        if ($recipientName !== \Revenexx\Omitted::Value) {
            $apiParams['recipient_name'] = $recipientName;
        }
        if ($region !== \Revenexx\Omitted::Value) {
            $apiParams['region'] = $region;
        }
        if ($script !== \Revenexx\Omitted::Value) {
            $apiParams['script'] = $script;
        }
        if ($sortingCode !== \Revenexx\Omitted::Value) {
            $apiParams['sorting_code'] = $sortingCode;
        }
        if (!is_null($street)) {
            $apiParams['street'] = $street;
        }
        if ($street2 !== \Revenexx\Omitted::Value) {
            $apiParams['street2'] = $street2;
        }
        if ($streetName !== \Revenexx\Omitted::Value) {
            $apiParams['street_name'] = $streetName;
        }
        if (!is_null($type)) {
            $apiParams['type'] = $type;
        }
        if ($validatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['validated_at'] = $validatedAt;
        }
        if ($validationSource !== \Revenexx\Omitted::Value) {
            $apiParams['validation_source'] = $validationSource;
        }
        if ($validationStatus !== \Revenexx\Omitted::Value) {
            $apiParams['validation_status'] = $validationStatus;
        }
        if ($zip !== \Revenexx\Omitted::Value) {
            $apiParams['zip'] = $zip;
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
     * A contact point is WHERE one kind of document goes for one company: the
     * invoice to accounts payable, the order confirmation to the buyer who placed
     * it, the shipping notice to goods-in, the dunning letter to whoever settles
     * it. An ERP keeps these as four separate addresses per debtor and they had
     * nowhere to land here — the `email` of an address is the delivery's, not a
     * document's — so these rows create a home rather than moving one. Exactly
     * one point per company and kind is flagged as the one to use. Every contact
     * point this tenant holds, filtered by `organization_id` for one company, by
     * `kind` for one kind of document, by `is_primary` for the ones actually in
     * use. `?organization_id=…&kind=invoice&is_primary=true` is the single read
     * behind "where does this company's invoice go" — and it answers at most
     * one row, because this app keeps the flag single. The page is
     * `limit`/`offset`/`order`.
     *
     * @param ?string $id
     * @param ?string $organizationId
     * @param ?string $addressId
     * @param ?string $kind
     * @param ?string $email
     * @param ?string $phone
     * @param ?bool $isPrimary
     * @param ?int $position
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointsList(?string $id = null, ?string $organizationId = null, ?string $addressId = null, ?string $kind = null, ?string $email = null, ?string $phone = null, ?bool $isPrimary = null, ?int $position = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contact_points'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($addressId)) {
            Client::appendQuery($apiQuery, 'address_id', $addressId, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($email)) {
            Client::appendQuery($apiQuery, 'email', $email, 'form', true, false);
        }
        if (!is_null($phone)) {
            Client::appendQuery($apiQuery, 'phone', $phone, 'form', true, false);
        }
        if (!is_null($isPrimary)) {
            Client::appendQuery($apiQuery, 'is_primary', $isPrimary, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * A contact point is WHERE one kind of document goes for one company: the
     * invoice to accounts payable, the order confirmation to the buyer who placed
     * it, the shipping notice to goods-in, the dunning letter to whoever settles
     * it. An ERP keeps these as four separate addresses per debtor and they had
     * nowhere to land here — the `email` of an address is the delivery's, not a
     * document's — so these rows create a home rather than moving one. Exactly
     * one point per company and kind is flagged as the one to use. `kind` is
     * required and names one of this tenant's own document recipient types —
     * nothing is defaulted, because a point filed as the wrong document is worse
     * than a point refused. A point needs an `email` or a `phone`, since one with
     * neither delivers nothing. The FIRST point of a kind becomes the one to use
     * on its own; a later one takes over only when it is sent as `is_primary`,
     * which demotes the incumbent in the same call. A create cannot omit
     * `organization_id` and `kind`; everything else is optional or defaulted by
     * the database. Two rows of this tenant may not share the combination of
     * `organization_id` + `kind` (while is_primary) or `external_id` (while
     * external_id IS NOT NULL).
     *
     * @param string $kind
     * @param string $organizationId
     * @param string|\Revenexx\Omitted|null $addressId
     * @param ?string $createdAt
     * @param string|\Revenexx\Omitted|null $email
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?bool $isPrimary
     * @param string|\Revenexx\Omitted|null $phone
     * @param ?int $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointsCreate(string $kind, string $organizationId, string|\Revenexx\Omitted|null $addressId = \Revenexx\Omitted::Value, ?string $createdAt = null, string|\Revenexx\Omitted|null $email = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, ?bool $isPrimary = null, string|\Revenexx\Omitted|null $phone = \Revenexx\Omitted::Value, ?int $position = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contact_points'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($addressId !== \Revenexx\Omitted::Value) {
            $apiParams['address_id'] = $addressId;
        }
        if (!is_null($createdAt)) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($email !== \Revenexx\Omitted::Value) {
            $apiParams['email'] = $email;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($isPrimary)) {
            $apiParams['is_primary'] = $isPrimary;
        }
        $apiParams['kind'] = $kind;
        $apiParams['organization_id'] = $organizationId;
        if ($phone !== \Revenexx\Omitted::Value) {
            $apiParams['phone'] = $phone;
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
     * A contact point is WHERE one kind of document goes for one company: the
     * invoice to accounts payable, the order confirmation to the buyer who placed
     * it, the shipping notice to goods-in, the dunning letter to whoever settles
     * it. An ERP keeps these as four separate addresses per debtor and they had
     * nowhere to land here — the `email` of an address is the delivery's, not a
     * document's — so these rows create a home rather than moving one. Exactly
     * one point per company and kind is flagged as the one to use. Removes the
     * point. If it was the flagged one, the next point of that kind takes over
     * — so the kind keeps an answer for as long as it has any point at all, and
     * the company is left with none only once the last one goes. Nothing else in
     * this app points at it, so nothing else goes with it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact_points/{id}'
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
     * A contact point is WHERE one kind of document goes for one company: the
     * invoice to accounts payable, the order confirmation to the buyer who placed
     * it, the shipping notice to goods-in, the dunning letter to whoever settles
     * it. An ERP keeps these as four separate addresses per debtor and they had
     * nowhere to land here — the `email` of an address is the delivery's, not a
     * document's — so these rows create a home rather than moving one. Exactly
     * one point per company and kind is flagged as the one to use. One contact
     * point by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact_points/{id}'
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
     * A contact point is WHERE one kind of document goes for one company: the
     * invoice to accounts payable, the order confirmation to the buyer who placed
     * it, the shipping notice to goods-in, the dunning letter to whoever settles
     * it. An ERP keeps these as four separate addresses per debtor and they had
     * nowhere to land here — the `email` of an address is the delivery's, not a
     * document's — so these rows create a home rather than moving one. Exactly
     * one point per company and kind is flagged as the one to use. A partial
     * update — send only what changes. The owning company is fixed (the flag is
     * scoped by it, so moving a point between companies would move an invariant
     * with it) and an empty body is refused, while a body that only repeats the
     * record is answered 200 with it. A flag MOVES rather than switching off:
     * send `is_primary` on the point that should take over, because a kind with
     * points and no flag is a question with no answer. Two rows of this tenant
     * may not share the combination of `organization_id` + `kind` (while
     * is_primary) or `external_id` (while external_id IS NOT NULL).
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $addressId
     * @param string|\Revenexx\Omitted|null $email
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?bool $isPrimary
     * @param ?string $kind
     * @param ?string $organizationId
     * @param string|\Revenexx\Omitted|null $phone
     * @param ?int $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactPointsUpdate(string $id, string|\Revenexx\Omitted|null $addressId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $email = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, ?bool $isPrimary = null, ?string $kind = null, ?string $organizationId = null, string|\Revenexx\Omitted|null $phone = \Revenexx\Omitted::Value, ?int $position = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact_points/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($addressId !== \Revenexx\Omitted::Value) {
            $apiParams['address_id'] = $addressId;
        }
        if ($email !== \Revenexx\Omitted::Value) {
            $apiParams['email'] = $email;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($isPrimary)) {
            $apiParams['is_primary'] = $isPrimary;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($phone !== \Revenexx\Omitted::Value) {
            $apiParams['phone'] = $phone;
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
     * Every derived column again, from the rows as they stand: each company's
     * city, revenue of 365 days, last order, main contact and account manager
     * (from the sales-reps app, when it answers), each person's shop access, and
     * how many people hold each role. Every write of this app keeps them already;
     * this is for rows written around it — an import straight into a table —
     * and for the first run after the release that added them. Only what is wrong
     * is written, so it is free to repeat. The hourly metrics tick runs it too.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersDerivedRefresh(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/derived/refresh'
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
     * What an organization has BOUGHT, materialized into this app from the orders
     * app: lifetime revenue, revenue over the last 30/90/365 days, order count,
     * average order value, and the first and last order dates. Revenue lives in
     * orders and may not be joined (ADR-0055: no cross-app foreign key, grant or
     * view), so it is pulled on a schedule and stored here — one row per
     * organization, all-zero for a company that never ordered, so that a "never
     * bought anything" rule has something to match. The customer-value list: sort
     * by `revenue_365d` for the best customers, filter `last_order_at` for the
     * dormant ones. Every row carries `computed_at`, and a row is only as current
     * as the last refresh — `GET /customers/organization_metrics/freshness`
     * says how stale the set is before a number is shown to anybody.
     *
     * @param ?string $id
     * @param ?string $organizationId
     * @param ?int $orderCount
     * @param ?int $orderCount30d
     * @param ?int $orderCount90d
     * @param ?int $orderCount365d
     * @param ?float $revenueTotal
     * @param ?float $revenue30d
     * @param ?float $revenue90d
     * @param ?float $revenue365d
     * @param ?float $avgOrderValue
     * @param ?float $avgOrderValue365d
     * @param ?string $firstOrderAt
     * @param ?string $lastOrderAt
     * @param ?string $currency
     * @param ?bool $currencyMixed
     * @param ?string $ordersAsOf
     * @param ?string $computedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationMetricsList(?string $id = null, ?string $organizationId = null, ?int $orderCount = null, ?int $orderCount30d = null, ?int $orderCount90d = null, ?int $orderCount365d = null, ?float $revenueTotal = null, ?float $revenue30d = null, ?float $revenue90d = null, ?float $revenue365d = null, ?float $avgOrderValue = null, ?float $avgOrderValue365d = null, ?string $firstOrderAt = null, ?string $lastOrderAt = null, ?string $currency = null, ?bool $currencyMixed = null, ?string $ordersAsOf = null, ?string $computedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/organization_metrics'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($orderCount)) {
            Client::appendQuery($apiQuery, 'order_count', $orderCount, 'form', true, false);
        }
        if (!is_null($orderCount30d)) {
            Client::appendQuery($apiQuery, 'order_count_30d', $orderCount30d, 'form', true, false);
        }
        if (!is_null($orderCount90d)) {
            Client::appendQuery($apiQuery, 'order_count_90d', $orderCount90d, 'form', true, false);
        }
        if (!is_null($orderCount365d)) {
            Client::appendQuery($apiQuery, 'order_count_365d', $orderCount365d, 'form', true, false);
        }
        if (!is_null($revenueTotal)) {
            Client::appendQuery($apiQuery, 'revenue_total', $revenueTotal, 'form', true, false);
        }
        if (!is_null($revenue30d)) {
            Client::appendQuery($apiQuery, 'revenue_30d', $revenue30d, 'form', true, false);
        }
        if (!is_null($revenue90d)) {
            Client::appendQuery($apiQuery, 'revenue_90d', $revenue90d, 'form', true, false);
        }
        if (!is_null($revenue365d)) {
            Client::appendQuery($apiQuery, 'revenue_365d', $revenue365d, 'form', true, false);
        }
        if (!is_null($avgOrderValue)) {
            Client::appendQuery($apiQuery, 'avg_order_value', $avgOrderValue, 'form', true, false);
        }
        if (!is_null($avgOrderValue365d)) {
            Client::appendQuery($apiQuery, 'avg_order_value_365d', $avgOrderValue365d, 'form', true, false);
        }
        if (!is_null($firstOrderAt)) {
            Client::appendQuery($apiQuery, 'first_order_at', $firstOrderAt, 'form', true, false);
        }
        if (!is_null($lastOrderAt)) {
            Client::appendQuery($apiQuery, 'last_order_at', $lastOrderAt, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($currencyMixed)) {
            Client::appendQuery($apiQuery, 'currency_mixed', $currencyMixed, 'form', true, false);
        }
        if (!is_null($ordersAsOf)) {
            Client::appendQuery($apiQuery, 'orders_as_of', $ordersAsOf, 'form', true, false);
        }
        if (!is_null($computedAt)) {
            Client::appendQuery($apiQuery, 'computed_at', $computedAt, 'form', true, false);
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
     * The projection is materialized, so it is only as true as its last refresh.
     * This is that fact as one answer: the OLDEST computed_at in the table (the
     * floor, not an average), the anchor those numbers were measured from, and
     * how many organizations are not covered at all yet.
     *
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationMetricsFreshness(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/organization_metrics/freshness'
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
     * Revenue lives in the orders app and cannot be joined (ADR-0055: no
     * cross-app FK, grant or view), so it is PULLED: this route walks
     * organizations in id order, asks orders.reports.customer-rollup about a
     * batch of them at a time and materializes the answer into
     * organization_metrics — one row per organization, all-zero for those that
     * never ordered, so that 'never bought' rules match something. Rows are only
     * rewritten when a value actually changed, so a routine refresh costs almost
     * no writes. Bounded by a wall-clock budget below the gateway's upstream
     * timeout: while 'done' is false, POST again with the returned 'cursor' AND
     * 'as_of' (pinning as_of is what stops the rolling windows sliding during a
     * multi-call refresh). 'organization_ids' refreshes exactly those
     * organizations in a single call — the targeted path after a customer
     * ordered.
     *
     * @param string|\Revenexx\Omitted|null $asOf
     * @param string|\Revenexx\Omitted|null $cursor
     * @param array|\Revenexx\Omitted|null $organizationIds
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationMetricsRefresh(string|\Revenexx\Omitted|null $asOf = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $cursor = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $organizationIds = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/organization_metrics/refresh'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($asOf !== \Revenexx\Omitted::Value) {
            $apiParams['as_of'] = $asOf;
        }
        if ($cursor !== \Revenexx\Omitted::Value) {
            $apiParams['cursor'] = $cursor;
        }
        if ($organizationIds !== \Revenexx\Omitted::Value) {
            $apiParams['organization_ids'] = $organizationIds;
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
     * What an organization has BOUGHT, materialized into this app from the orders
     * app: lifetime revenue, revenue over the last 30/90/365 days, order count,
     * average order value, and the first and last order dates. Revenue lives in
     * orders and may not be joined (ADR-0055: no cross-app foreign key, grant or
     * view), so it is pulled on a schedule and stored here — one row per
     * organization, all-zero for a company that never ordered, so that a "never
     * bought anything" rule has something to match. One company's numbers by the
     * metrics row id. All zeroes mean the company has never ordered, not that the
     * projection is missing — a missing row means the refresh has not reached
     * that company yet.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationMetricsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organization_metrics/{id}'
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
     * An organization is a buying COMPANY — the unit a contract, a credit
     * limit, a price list and a payment term belong to, and the unit an order is
     * placed on behalf of. It is not a household and not a person: the people are
     * `contacts`, and a company with no contacts yet is a perfectly normal row.
     * Every organization is mirrored into platform auth as a team, so a name
     * written here is the name storefront authentication shows. The company list
     * a sales or service desk works from, and the read a segment rule is written
     * against. Every column of the table is a filter and the page is
     * `limit`/`offset`/`order` — including the two that are constantly
     * confused: `status` is ACCESS (active or blocked) and `lifecycle_stage` is
     * the sales PIPELINE, so filtering the wrong one answers with the wrong
     * companies rather than with an error. A SALES USER is answered only the
     * organizations in their data scope for
     * `revenexx.customers.organizations.read` (own customers, the team's, or all,
     * as their roles say): any other one is absent from a list and its total, and
     * a 404 at its address. Without `revenexx.customers.credit.read` the payment
     * terms, credit limit and mode, balances, credit figures and blocks are left
     * out of each organization.
     *
     * @param ?string $id
     * @param ?string $name
     * @param ?string $vatId
     * @param ?string $branche
     * @param ?string $customerNumber
     * @param ?string $claimedCustomerNumber
     * @param ?CustomersOrganizationsListStatus $status
     * @param ?string $blockReason
     * @param ?string $blockNote
     * @param ?string $blockedAt
     * @param ?string $blockedBy
     * @param ?string $lifecycleStage
     * @param ?string $paymentTerms
     * @param ?CreditLimitMode $creditLimitMode
     * @param ?float $creditLimit
     * @param ?float $balance
     * @param ?float $balanceDue
     * @param ?float $creditAvailable
     * @param ?int $creditUtilisation
     * @param ?string $priceList
     * @param ?ShippingAdvice $shippingAdvice
     * @param ?string $locationCode
     * @param ?bool $deliveryBlock
     * @param ?string $deliveryBlockReason
     * @param ?string $deliveryBlockedAt
     * @param ?string $deliveryBlockedBy
     * @param ?string $primaryContactId
     * @param ?string $parentOrganizationId
     * @param ?string $city
     * @param ?string $accountManagerName
     * @param ?float $revenue365d
     * @param ?string $lastOrderAt
     * @param ?string $externalTeamId
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $deletedAt
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeAt
     * @param ?string $purgeBlockedReason
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?Trashed $trashed
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $customerGroup
     * @param ?string $legalForm
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsList(?string $id = null, ?string $name = null, ?string $vatId = null, ?string $branche = null, ?string $customerNumber = null, ?string $claimedCustomerNumber = null, ?CustomersOrganizationsListStatus $status = null, ?string $blockReason = null, ?string $blockNote = null, ?string $blockedAt = null, ?string $blockedBy = null, ?string $lifecycleStage = null, ?string $paymentTerms = null, ?CreditLimitMode $creditLimitMode = null, ?float $creditLimit = null, ?float $balance = null, ?float $balanceDue = null, ?float $creditAvailable = null, ?int $creditUtilisation = null, ?string $priceList = null, ?ShippingAdvice $shippingAdvice = null, ?string $locationCode = null, ?bool $deliveryBlock = null, ?string $deliveryBlockReason = null, ?string $deliveryBlockedAt = null, ?string $deliveryBlockedBy = null, ?string $primaryContactId = null, ?string $parentOrganizationId = null, ?string $city = null, ?string $accountManagerName = null, ?float $revenue365d = null, ?string $lastOrderAt = null, ?string $externalTeamId = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null, ?string $createdAt = null, ?string $updatedAt = null, ?Trashed $trashed = null, ?int $limit = null, ?int $offset = null, ?string $order = null, ?string $customerGroup = null, ?string $legalForm = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/organizations'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($vatId)) {
            Client::appendQuery($apiQuery, 'vat_id', $vatId, 'form', true, false);
        }
        if (!is_null($branche)) {
            Client::appendQuery($apiQuery, 'branche', $branche, 'form', true, false);
        }
        if (!is_null($customerGroup)) {
            Client::appendQuery($apiQuery, 'customer_group', $customerGroup, 'form', true, false);
        }
        if (!is_null($legalForm)) {
            Client::appendQuery($apiQuery, 'legal_form', $legalForm, 'form', true, false);
        }
        if (!is_null($customerNumber)) {
            Client::appendQuery($apiQuery, 'customer_number', $customerNumber, 'form', true, false);
        }
        if (!is_null($claimedCustomerNumber)) {
            Client::appendQuery($apiQuery, 'claimed_customer_number', $claimedCustomerNumber, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($blockReason)) {
            Client::appendQuery($apiQuery, 'block_reason', $blockReason, 'form', true, false);
        }
        if (!is_null($blockNote)) {
            Client::appendQuery($apiQuery, 'block_note', $blockNote, 'form', true, false);
        }
        if (!is_null($blockedAt)) {
            Client::appendQuery($apiQuery, 'blocked_at', $blockedAt, 'form', true, false);
        }
        if (!is_null($blockedBy)) {
            Client::appendQuery($apiQuery, 'blocked_by', $blockedBy, 'form', true, false);
        }
        if (!is_null($lifecycleStage)) {
            Client::appendQuery($apiQuery, 'lifecycle_stage', $lifecycleStage, 'form', true, false);
        }
        if (!is_null($paymentTerms)) {
            Client::appendQuery($apiQuery, 'payment_terms', $paymentTerms, 'form', true, false);
        }
        if (!is_null($creditLimitMode)) {
            Client::appendQuery($apiQuery, 'credit_limit_mode', $creditLimitMode, 'form', true, false);
        }
        if (!is_null($creditLimit)) {
            Client::appendQuery($apiQuery, 'credit_limit', $creditLimit, 'form', true, false);
        }
        if (!is_null($balance)) {
            Client::appendQuery($apiQuery, 'balance', $balance, 'form', true, false);
        }
        if (!is_null($balanceDue)) {
            Client::appendQuery($apiQuery, 'balance_due', $balanceDue, 'form', true, false);
        }
        if (!is_null($creditAvailable)) {
            Client::appendQuery($apiQuery, 'credit_available', $creditAvailable, 'form', true, false);
        }
        if (!is_null($creditUtilisation)) {
            Client::appendQuery($apiQuery, 'credit_utilisation', $creditUtilisation, 'form', true, false);
        }
        if (!is_null($priceList)) {
            Client::appendQuery($apiQuery, 'price_list', $priceList, 'form', true, false);
        }
        if (!is_null($shippingAdvice)) {
            Client::appendQuery($apiQuery, 'shipping_advice', $shippingAdvice, 'form', true, false);
        }
        if (!is_null($locationCode)) {
            Client::appendQuery($apiQuery, 'location_code', $locationCode, 'form', true, false);
        }
        if (!is_null($deliveryBlock)) {
            Client::appendQuery($apiQuery, 'delivery_block', $deliveryBlock, 'form', true, false);
        }
        if (!is_null($deliveryBlockReason)) {
            Client::appendQuery($apiQuery, 'delivery_block_reason', $deliveryBlockReason, 'form', true, false);
        }
        if (!is_null($deliveryBlockedAt)) {
            Client::appendQuery($apiQuery, 'delivery_blocked_at', $deliveryBlockedAt, 'form', true, false);
        }
        if (!is_null($deliveryBlockedBy)) {
            Client::appendQuery($apiQuery, 'delivery_blocked_by', $deliveryBlockedBy, 'form', true, false);
        }
        if (!is_null($primaryContactId)) {
            Client::appendQuery($apiQuery, 'primary_contact_id', $primaryContactId, 'form', true, false);
        }
        if (!is_null($parentOrganizationId)) {
            Client::appendQuery($apiQuery, 'parent_organization_id', $parentOrganizationId, 'form', true, false);
        }
        if (!is_null($city)) {
            Client::appendQuery($apiQuery, 'city', $city, 'form', true, false);
        }
        if (!is_null($accountManagerName)) {
            Client::appendQuery($apiQuery, 'account_manager_name', $accountManagerName, 'form', true, false);
        }
        if (!is_null($revenue365d)) {
            Client::appendQuery($apiQuery, 'revenue_365d', $revenue365d, 'form', true, false);
        }
        if (!is_null($lastOrderAt)) {
            Client::appendQuery($apiQuery, 'last_order_at', $lastOrderAt, 'form', true, false);
        }
        if (!is_null($externalTeamId)) {
            Client::appendQuery($apiQuery, 'external_team_id', $externalTeamId, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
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
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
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
     * An organization is a buying COMPANY — the unit a contract, a credit
     * limit, a price list and a payment term belong to, and the unit an order is
     * placed on behalf of. It is not a household and not a person: the people are
     * `contacts`, and a company with no contacts yet is a perfectly normal row.
     * Every organization is mirrored into platform auth as a team, so a name
     * written here is the name storefront authentication shows. Registers a
     * company as a customer. It is mirrored into platform auth as a team in the
     * same call, so a failure of the identity service fails the create rather
     * than leaving half a company behind. `payment_terms` and `lifecycle_stage`
     * name values from this tenant's own sets, and a newly founded company
     * inherits the tenant's `default_payment_terms` / `default_credit_limit`
     * where the merchant set them. `name` is the only field a create cannot omit;
     * everything else is optional or defaulted by the database. Two rows of this
     * tenant may not share `customer_number` (while customer_number IS NOT NULL),
     * `external_team_id` (while external_team_id IS NOT NULL) or `external_id`
     * (while external_id IS NOT NULL). A SALES USER needs
     * `revenexx.customers.organizations.create` and may send only `name`,
     * `legal_form`, `customer_group`, `vat_id`, `branche` and `lifecycle_stage`.
     * The company gets the tenant's commercial defaults as any other, and is
     * assigned to the sales user as primary in the sales-reps app, with
     * `account_manager_name` set; the answer adds `account_manager_code`, and
     * leaves out the credit fields without `revenexx.customers.credit.read`.
     * Where the assignment cannot be made nothing is created.
     *
     * @param string $name
     * @param ?mixed $allowedPaymentMethods
     * @param float|\Revenexx\Omitted|null $balance
     * @param float|\Revenexx\Omitted|null $balanceDue
     * @param string|\Revenexx\Omitted|null $branche
     * @param string|\Revenexx\Omitted|null $claimedCustomerNumber
     * @param ?string $createdAt
     * @param float|\Revenexx\Omitted|null $creditLimit
     * @param ?CreditLimitMode $creditLimitMode
     * @param string|\Revenexx\Omitted|null $customerNumber
     * @param ?bool $deliveryBlock
     * @param ?string $lifecycleStage
     * @param string|\Revenexx\Omitted|null $locationCode
     * @param string|\Revenexx\Omitted|null $paymentTerms
     * @param string|\Revenexx\Omitted|null $priceList
     * @param array|\Revenexx\Omitted|null $settings
     * @param ShippingAdvice|\Revenexx\Omitted|null $shippingAdvice
     * @param ?OrganizationStatus $status
     * @param string|\Revenexx\Omitted|null $vatId
     * @param string|\Revenexx\Omitted|null $customerGroup
     * @param string|\Revenexx\Omitted|null $legalForm
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsCreate(string $name, mixed $allowedPaymentMethods = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $balance = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $balanceDue = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $branche = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $claimedCustomerNumber = \Revenexx\Omitted::Value, ?string $createdAt = null, float|\Revenexx\Omitted|null $creditLimit = \Revenexx\Omitted::Value, ?CreditLimitMode $creditLimitMode = null, string|\Revenexx\Omitted|null $customerNumber = \Revenexx\Omitted::Value, ?bool $deliveryBlock = null, ?string $lifecycleStage = null, string|\Revenexx\Omitted|null $locationCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $paymentTerms = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $priceList = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $settings = \Revenexx\Omitted::Value, ShippingAdvice|\Revenexx\Omitted|null $shippingAdvice = \Revenexx\Omitted::Value, ?OrganizationStatus $status = null, string|\Revenexx\Omitted|null $vatId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerGroup = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalForm = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/organizations'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($allowedPaymentMethods !== \Revenexx\Omitted::Value) {
            $apiParams['allowed_payment_methods'] = $allowedPaymentMethods;
        }
        if ($balance !== \Revenexx\Omitted::Value) {
            $apiParams['balance'] = $balance;
        }
        if ($balanceDue !== \Revenexx\Omitted::Value) {
            $apiParams['balance_due'] = $balanceDue;
        }
        if ($branche !== \Revenexx\Omitted::Value) {
            $apiParams['branche'] = $branche;
        }
        if ($claimedCustomerNumber !== \Revenexx\Omitted::Value) {
            $apiParams['claimed_customer_number'] = $claimedCustomerNumber;
        }
        if (!is_null($createdAt)) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($creditLimit !== \Revenexx\Omitted::Value) {
            $apiParams['credit_limit'] = $creditLimit;
        }
        if (!is_null($creditLimitMode)) {
            $apiParams['credit_limit_mode'] = $creditLimitMode;
        }
        if ($customerGroup !== \Revenexx\Omitted::Value) {
            $apiParams['customer_group'] = $customerGroup;
        }
        if ($customerNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_number'] = $customerNumber;
        }
        if (!is_null($deliveryBlock)) {
            $apiParams['delivery_block'] = $deliveryBlock;
        }
        if ($legalForm !== \Revenexx\Omitted::Value) {
            $apiParams['legal_form'] = $legalForm;
        }
        if (!is_null($lifecycleStage)) {
            $apiParams['lifecycle_stage'] = $lifecycleStage;
        }
        if ($locationCode !== \Revenexx\Omitted::Value) {
            $apiParams['location_code'] = $locationCode;
        }
        $apiParams['name'] = $name;
        if ($paymentTerms !== \Revenexx\Omitted::Value) {
            $apiParams['payment_terms'] = $paymentTerms;
        }
        if ($priceList !== \Revenexx\Omitted::Value) {
            $apiParams['price_list'] = $priceList;
        }
        if ($settings !== \Revenexx\Omitted::Value) {
            $apiParams['settings'] = $settings;
        }
        if ($shippingAdvice !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_advice'] = $shippingAdvice;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if ($vatId !== \Revenexx\Omitted::Value) {
            $apiParams['vat_id'] = $vatId;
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
     * Found a business customer the way a merchant thinks of it: the company, its
     * billing address, its main contact — invited to the shop when
     * `send_invite` is true — and its responsible sales rep, in one call. The
     * company and the person go through the same checks their plain creates run;
     * a failure after the company exists takes everything this call founded back
     * out. The sales rep is best effort: an unknown code or an unreachable
     * sales-reps app founds the customer without one. A SALES USER needs
     * `revenexx.customers.organizations.create`, and
     * `revenexx.customers.contacts.manage` when a main contact is sent. They may
     * send the company fields of the plain create, the billing and delivery
     * address, the main contact (no username) and a note: payment terms, price
     * list, credit, the customer number, the account manager, the invitation and
     * every other field are refused. The sales user becomes the primary rep of
     * the company — not best effort: where that cannot be made nothing is
     * founded. A main contact at a stage short of `customer` is owned by the
     * sales user. The answer adds `account_manager_code`, and leaves out the
     * credit fields without `revenexx.customers.credit.read`.
     *
     * @param string $name
     * @param string|\Revenexx\Omitted|null $accountManager
     * @param string|\Revenexx\Omitted|null $billingCity
     * @param string|\Revenexx\Omitted|null $billingCountry
     * @param string|\Revenexx\Omitted|null $billingStreet
     * @param string|\Revenexx\Omitted|null $billingZip
     * @param string|\Revenexx\Omitted|null $branche
     * @param string|\Revenexx\Omitted|null $contactEmail
     * @param string|\Revenexx\Omitted|null $contactFirstName
     * @param string|\Revenexx\Omitted|null $contactJobTitle
     * @param string|\Revenexx\Omitted|null $contactLastName
     * @param string|\Revenexx\Omitted|null $contactPhone
     * @param string|\Revenexx\Omitted|null $contactRole
     * @param string|\Revenexx\Omitted|null $customerNumber
     * @param string|\Revenexx\Omitted|null $lifecycleStage
     * @param string|\Revenexx\Omitted|null $paymentTerms
     * @param ?bool $sendInvite
     * @param ?string $url
     * @param string|\Revenexx\Omitted|null $vatId
     * @param string|\Revenexx\Omitted|null $billingEmail
     * @param string|\Revenexx\Omitted|null $billingPhone
     * @param string|\Revenexx\Omitted|null $contactLeadSource
     * @param string|\Revenexx\Omitted|null $contactLifecycleStage
     * @param string|\Revenexx\Omitted|null $contactSalutation
     * @param string|\Revenexx\Omitted|null $customerGroup
     * @param string|\Revenexx\Omitted|null $legalForm
     * @param string|\Revenexx\Omitted|null $note
     * @param string|\Revenexx\Omitted|null $shippingCity
     * @param string|\Revenexx\Omitted|null $shippingCountry
     * @param string|\Revenexx\Omitted|null $shippingStreet
     * @param string|\Revenexx\Omitted|null $shippingZip
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsOnboard(string $name, string|\Revenexx\Omitted|null $accountManager = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $billingCity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $billingCountry = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $billingStreet = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $billingZip = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $branche = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactEmail = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactFirstName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactJobTitle = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactLastName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactPhone = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactRole = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerNumber = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $lifecycleStage = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $paymentTerms = \Revenexx\Omitted::Value, ?bool $sendInvite = null, ?string $url = null, string|\Revenexx\Omitted|null $vatId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $billingEmail = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $billingPhone = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactLeadSource = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactLifecycleStage = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactSalutation = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerGroup = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalForm = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $shippingCity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $shippingCountry = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $shippingStreet = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $shippingZip = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/organizations/onboard'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($accountManager !== \Revenexx\Omitted::Value) {
            $apiParams['account_manager'] = $accountManager;
        }
        if ($billingCity !== \Revenexx\Omitted::Value) {
            $apiParams['billing_city'] = $billingCity;
        }
        if ($billingCountry !== \Revenexx\Omitted::Value) {
            $apiParams['billing_country'] = $billingCountry;
        }
        if ($billingEmail !== \Revenexx\Omitted::Value) {
            $apiParams['billing_email'] = $billingEmail;
        }
        if ($billingPhone !== \Revenexx\Omitted::Value) {
            $apiParams['billing_phone'] = $billingPhone;
        }
        if ($billingStreet !== \Revenexx\Omitted::Value) {
            $apiParams['billing_street'] = $billingStreet;
        }
        if ($billingZip !== \Revenexx\Omitted::Value) {
            $apiParams['billing_zip'] = $billingZip;
        }
        if ($branche !== \Revenexx\Omitted::Value) {
            $apiParams['branche'] = $branche;
        }
        if ($contactEmail !== \Revenexx\Omitted::Value) {
            $apiParams['contact_email'] = $contactEmail;
        }
        if ($contactFirstName !== \Revenexx\Omitted::Value) {
            $apiParams['contact_first_name'] = $contactFirstName;
        }
        if ($contactJobTitle !== \Revenexx\Omitted::Value) {
            $apiParams['contact_job_title'] = $contactJobTitle;
        }
        if ($contactLastName !== \Revenexx\Omitted::Value) {
            $apiParams['contact_last_name'] = $contactLastName;
        }
        if ($contactLeadSource !== \Revenexx\Omitted::Value) {
            $apiParams['contact_lead_source'] = $contactLeadSource;
        }
        if ($contactLifecycleStage !== \Revenexx\Omitted::Value) {
            $apiParams['contact_lifecycle_stage'] = $contactLifecycleStage;
        }
        if ($contactPhone !== \Revenexx\Omitted::Value) {
            $apiParams['contact_phone'] = $contactPhone;
        }
        if ($contactRole !== \Revenexx\Omitted::Value) {
            $apiParams['contact_role'] = $contactRole;
        }
        if ($contactSalutation !== \Revenexx\Omitted::Value) {
            $apiParams['contact_salutation'] = $contactSalutation;
        }
        if ($customerGroup !== \Revenexx\Omitted::Value) {
            $apiParams['customer_group'] = $customerGroup;
        }
        if ($customerNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_number'] = $customerNumber;
        }
        if ($legalForm !== \Revenexx\Omitted::Value) {
            $apiParams['legal_form'] = $legalForm;
        }
        if ($lifecycleStage !== \Revenexx\Omitted::Value) {
            $apiParams['lifecycle_stage'] = $lifecycleStage;
        }
        $apiParams['name'] = $name;
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        if ($paymentTerms !== \Revenexx\Omitted::Value) {
            $apiParams['payment_terms'] = $paymentTerms;
        }
        if (!is_null($sendInvite)) {
            $apiParams['send_invite'] = $sendInvite;
        }
        if ($shippingCity !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_city'] = $shippingCity;
        }
        if ($shippingCountry !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_country'] = $shippingCountry;
        }
        if ($shippingStreet !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_street'] = $shippingStreet;
        }
        if ($shippingZip !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_zip'] = $shippingZip;
        }
        if (!is_null($url)) {
            $apiParams['url'] = $url;
        }
        if ($vatId !== \Revenexx\Omitted::Value) {
            $apiParams['vat_id'] = $vatId;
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
     * Deletes every organization in the trash for good, oldest first and at most
     * fifty per call, each checked on its own exactly like a second DELETE. A
     * organization something still blocks stays in the trash and is listed with
     * the reason; the rest go. POST again while `more` is true. An
     * administrator's right, never a buyer's.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsTrashEmpty(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/organizations/trash/empty'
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
     * An organization is a buying COMPANY — the unit a contract, a credit
     * limit, a price list and a payment term belong to, and the unit an order is
     * placed on behalf of. It is not a household and not a person: the people are
     * `contacts`, and a company with no contacts yet is a perfectly normal row.
     * Every organization is mirrored into platform auth as a team, so a name
     * written here is the name storefront authentication shows. The first DELETE
     * moves the organization to the trash: it keeps everything that points at it,
     * leaves every list, and can no longer sign in or be signed in for. An
     * organization takes its live contacts along as one group: their logins are
     * switched off and their sessions ended, nothing is deleted. A second DELETE
     * on a organization already in the trash deletes it for good, with its
     * platform team and the logins of the contacts that went with it — refused
     * while another app still holds an open order, quote, purchase request or
     * approval, an enabled punchout account, a punchout account naming the person
     * as its fallback contact, a customer price list, an active cost centre or a
     * personal voucher. An app that does not answer blocks too. The daily purge
     * runs the same delete once the tenant's trash retention has run out.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}'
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
     * An organization is a buying COMPANY — the unit a contract, a credit
     * limit, a price list and a payment term belong to, and the unit an order is
     * placed on behalf of. It is not a household and not a person: the people are
     * `contacts`, and a company with no contacts yet is a perfectly normal row.
     * Every organization is mirrored into platform auth as a team, so a name
     * written here is the name storefront authentication shows. One company by
     * id, with its commercial terms as stored. What it has BOUGHT is not in here
     * — that is the `organization_metrics` row for the same id, refreshed on
     * its own schedule. A SALES USER is answered only the organizations in their
     * data scope for `revenexx.customers.organizations.read` (own customers, the
     * team's, or all, as their roles say): any other one is absent from a list
     * and its total, and a 404 at its address. Without
     * `revenexx.customers.credit.read` the payment terms, credit limit and mode,
     * balances, credit figures and blocks are left out of each organization.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}'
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
     * An organization is a buying COMPANY — the unit a contract, a credit
     * limit, a price list and a payment term belong to, and the unit an order is
     * placed on behalf of. It is not a household and not a person: the people are
     * `contacts`, and a company with no contacts yet is a perfectly normal row.
     * Every organization is mirrored into platform auth as a team, so a name
     * written here is the name storefront authentication shows. A partial update
     * — send only what changes. `external_team_id` is mirror-managed and
     * ignored if sent. Blocking a company here is what stops it trading; moving
     * it through the pipeline is `lifecycle_stage`, and the two are independent.
     * Two rows of this tenant may not share `customer_number` (while
     * customer_number IS NOT NULL), `external_team_id` (while external_team_id IS
     * NOT NULL) or `external_id` (while external_id IS NOT NULL).
     *
     * @param string $id
     * @param ?mixed $allowedPaymentMethods
     * @param float|\Revenexx\Omitted|null $balance
     * @param float|\Revenexx\Omitted|null $balanceDue
     * @param string|\Revenexx\Omitted|null $branche
     * @param string|\Revenexx\Omitted|null $claimedCustomerNumber
     * @param float|\Revenexx\Omitted|null $creditLimit
     * @param ?CreditLimitMode $creditLimitMode
     * @param string|\Revenexx\Omitted|null $customerNumber
     * @param ?bool $deliveryBlock
     * @param ?string $lifecycleStage
     * @param string|\Revenexx\Omitted|null $locationCode
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $paymentTerms
     * @param string|\Revenexx\Omitted|null $priceList
     * @param array|\Revenexx\Omitted|null $settings
     * @param ShippingAdvice|\Revenexx\Omitted|null $shippingAdvice
     * @param ?OrganizationStatus $status
     * @param string|\Revenexx\Omitted|null $vatId
     * @param string|\Revenexx\Omitted|null $customerGroup
     * @param string|\Revenexx\Omitted|null $legalForm
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsUpdate(string $id, mixed $allowedPaymentMethods = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $balance = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $balanceDue = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $branche = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $claimedCustomerNumber = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $creditLimit = \Revenexx\Omitted::Value, ?CreditLimitMode $creditLimitMode = null, string|\Revenexx\Omitted|null $customerNumber = \Revenexx\Omitted::Value, ?bool $deliveryBlock = null, ?string $lifecycleStage = null, string|\Revenexx\Omitted|null $locationCode = \Revenexx\Omitted::Value, ?string $name = null, string|\Revenexx\Omitted|null $paymentTerms = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $priceList = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $settings = \Revenexx\Omitted::Value, ShippingAdvice|\Revenexx\Omitted|null $shippingAdvice = \Revenexx\Omitted::Value, ?OrganizationStatus $status = null, string|\Revenexx\Omitted|null $vatId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerGroup = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalForm = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($allowedPaymentMethods !== \Revenexx\Omitted::Value) {
            $apiParams['allowed_payment_methods'] = $allowedPaymentMethods;
        }
        if ($balance !== \Revenexx\Omitted::Value) {
            $apiParams['balance'] = $balance;
        }
        if ($balanceDue !== \Revenexx\Omitted::Value) {
            $apiParams['balance_due'] = $balanceDue;
        }
        if ($branche !== \Revenexx\Omitted::Value) {
            $apiParams['branche'] = $branche;
        }
        if ($claimedCustomerNumber !== \Revenexx\Omitted::Value) {
            $apiParams['claimed_customer_number'] = $claimedCustomerNumber;
        }
        if ($creditLimit !== \Revenexx\Omitted::Value) {
            $apiParams['credit_limit'] = $creditLimit;
        }
        if (!is_null($creditLimitMode)) {
            $apiParams['credit_limit_mode'] = $creditLimitMode;
        }
        if ($customerGroup !== \Revenexx\Omitted::Value) {
            $apiParams['customer_group'] = $customerGroup;
        }
        if ($customerNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_number'] = $customerNumber;
        }
        if (!is_null($deliveryBlock)) {
            $apiParams['delivery_block'] = $deliveryBlock;
        }
        if ($legalForm !== \Revenexx\Omitted::Value) {
            $apiParams['legal_form'] = $legalForm;
        }
        if (!is_null($lifecycleStage)) {
            $apiParams['lifecycle_stage'] = $lifecycleStage;
        }
        if ($locationCode !== \Revenexx\Omitted::Value) {
            $apiParams['location_code'] = $locationCode;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($paymentTerms !== \Revenexx\Omitted::Value) {
            $apiParams['payment_terms'] = $paymentTerms;
        }
        if ($priceList !== \Revenexx\Omitted::Value) {
            $apiParams['price_list'] = $priceList;
        }
        if ($settings !== \Revenexx\Omitted::Value) {
            $apiParams['settings'] = $settings;
        }
        if ($shippingAdvice !== \Revenexx\Omitted::Value) {
            $apiParams['shipping_advice'] = $shippingAdvice;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if ($vatId !== \Revenexx\Omitted::Value) {
            $apiParams['vat_id'] = $vatId;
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
     * A block is a decision with a reason, not a field somebody edits. `kind:
     * order` sets `status` to 'blocked' with the reason, the note, when and who
     * — every contact behind the company stops buying and
     * `organization.blocked` is published, exactly as when the status is edited.
     * `kind: delivery` sets `delivery_block`: orders are still taken and nothing
     * ships. Both land on the company's timeline as a system entry. Lifting a
     * block is its own call, with a note.
     *
     * @param string $id
     * @param OrganizationBlockRequestReason $reason
     * @param string|\Revenexx\Omitted|null $actor
     * @param ?OrganizationBlockRequestKind $kind
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsBlock(string $id, OrganizationBlockRequestReason $reason, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, ?OrganizationBlockRequestKind $kind = null, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}/block'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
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
     * The account manager, from the sales-reps app, and the main contact, from
     * here — what the card on the company's page shows. The sales-reps half is
     * null when that app cannot be asked, so the card still names the main
     * contact.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsCare(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}/care'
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
     * The credit a company buys on is changed with a reason, so its timeline says
     * what it was, what it is and why. The same rules as an edit apply: a limited
     * mode needs an amount, any other mode clears it.
     *
     * @param string $id
     * @param OrganizationChangeCreditRequestReason $reason
     * @param float|\Revenexx\Omitted|null $creditLimit
     * @param ?OrganizationChangeCreditRequestCreditLimitMode $creditLimitMode
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsChangeCredit(string $id, OrganizationChangeCreditRequestReason $reason, float|\Revenexx\Omitted|null $creditLimit = \Revenexx\Omitted::Value, ?OrganizationChangeCreditRequestCreditLimitMode $creditLimitMode = null, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}/change-credit'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($creditLimit !== \Revenexx\Omitted::Value) {
            $apiParams['credit_limit'] = $creditLimit;
        }
        if (!is_null($creditLimitMode)) {
            $apiParams['credit_limit_mode'] = $creditLimitMode;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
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
     * Brings an organization back from the trash together with the contacts that
     * went with it — the ones that carry its `trash_batch`. A contact trashed
     * on its own before stays in the trash. Their logins are switched back on
     * unless the record itself says no (blocked, or an undecided registration).
     * Needs the same right as the delete.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}/restore'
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
     * Who is responsible for a customer lives in the sales-reps app, so this call
     * asks it: the coverage of the rep and the company is recorded when there is
     * none, and the rep is made the responsible one there. The rep's name is
     * copied to `account_manager_name` for the company list, and the change lands
     * on the company's timeline.
     *
     * @param string $id
     * @param string $repCode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsSetAccountManager(string $id, string $repCode, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}/set-account-manager'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['rep_code'] = $repCode;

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
     * Mark one person of the company as its main contact — the recipient of
     * documents and invitations — and release whoever held it, in one call.
     * `primary_contact_id` follows. Naming the main contact again changes
     * nothing.
     *
     * @param string $id
     * @param string $contactId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsSetPrimaryContact(string $id, string $contactId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}/set-primary-contact'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;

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
     * Lift the delivery block of a company, with a note saying why. The reason,
     * the note, when and who are cleared from the record and the lifting lands on
     * the company's timeline.
     *
     * @param string $id
     * @param string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsUnblockDelivery(string $id, string $note, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}/unblock-delivery'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['note'] = $note;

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
     * Lift the order block of a company, with a note saying why. The reason, the
     * note, when and who are cleared from the record and the lifting lands on the
     * company's timeline.
     *
     * @param string $id
     * @param string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsUnblockOrder(string $id, string $note, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/organizations/{id}/unblock-order'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['note'] = $note;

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
