<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Slot;
use Revenexx\Enums\Entity;

class Company extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Only the brand.
     *
     * An API key needs the scope `company.brand.read`.
     *
     * @param ?string $domain
     * @param ?string $brandProfile
     * @throws RevenexxException
     * @return array
     */
    public function companyGetBrand(?string $domain = null, ?string $brandProfile = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/brand'
        );

        $apiQuery = [];
        if (!is_null($domain)) {
            Client::appendQuery($apiQuery, 'domain', $domain, 'form', true, false);
        }
        if (!is_null($brandProfile)) {
            Client::appendQuery($apiQuery, 'brand_profile', $brandProfile, 'form', true, false);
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
     * The looks the tenant's surfaces choose from, the default first.
     *
     * An API key needs the scope `company.brands.read`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function companyListBrandProfiles(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/brand-profiles'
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
     * Add a brand profile.
     *
     * An API key needs the scope `company.brands.write`.
     *
     * @param string $key
     * @param ?string $name
     * @param ?string $primaryColor
     * @param ?string $accentColor
     * @throws RevenexxException
     * @return array
     */
    public function companyCreateBrandProfile(string $key, ?string $name, ?string $primaryColor, ?string $accentColor = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/brand-profiles'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['key'] = $key;
        $apiParams['accent_color'] = $accentColor;
        $apiParams['name'] = $name;
        $apiParams['primary_color'] = $primaryColor;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * 409 for the default, for a record of the parent, and while a legal entity
     * or a sub-tenant builds on it. Its pictures stay reachable.
     *
     * An API key needs the scope `company.brands.write`.
     *
     * @param string $key
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyDeleteBrandProfile(string $key, string $ifMatch): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/brand-profiles/{key}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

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
     * One brand profile.
     *
     * An API key needs the scope `company.brands.read`.
     *
     * @param string $key
     * @throws RevenexxException
     * @return array
     */
    public function companyGetBrandProfile(string $key): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/brand-profiles/{key}'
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
     * A colour that no text reads on is stored as given; `contrast` shows what
     * the clients draw.
     *
     * An API key needs the scope `company.brands.write`.
     *
     * @param string $key
     * @param string $ifMatch
     * @param ?string $accentColor
     * @param ?string $name
     * @param ?string $primaryColor
     * @throws RevenexxException
     * @return array
     */
    public function companyUpdateBrandProfile(string $key, string $ifMatch, ?string $accentColor = null, ?string $name = null, ?string $primaryColor = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/brand-profiles/{key}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['accent_color'] = $accentColor;
        $apiParams['name'] = $name;
        $apiParams['primary_color'] = $primaryColor;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * Take a picture out of the profile.
     *
     * An API key needs the scope `company.brands.write`.
     *
     * @param string $key
     * @param Slot $slot
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyDeleteBrandAsset(string $key, Slot $slot, string $ifMatch): array
    {
        $apiPath = str_replace(
            ['{key}', '{slot}'],
            [\rawurlencode(Client::simpleValue($key, false, false)), \rawurlencode(Client::simpleValue($slot, false, false))],
            '/v1/company/brand-profiles/{key}/assets/{slot}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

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
     * Its content decides what it is. An SVG that could run or fetch something is
     * refused; of the rest only known elements and attributes are kept.
     *
     * An API key needs the scope `company.brands.write`.
     *
     * @param string $key
     * @param Slot $slot
     * @param string $data
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyPutBrandAsset(string $key, Slot $slot, string $data, string $ifMatch): array
    {
        $apiPath = str_replace(
            ['{key}', '{slot}'],
            [\rawurlencode(Client::simpleValue($key, false, false)), \rawurlencode(Client::simpleValue($slot, false, false))],
            '/v1/company/brand-profiles/{key}/assets/{slot}'
        );

        $apiQuery = [];

        $apiParams = $data;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'image/svg+xml';
        $apiHeaders['accept'] = 'application/json';
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

        $apiResponse = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery,
            true
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Make it the default, shown wherever nobody names another.
     *
     * An API key needs the scope `company.brands.write`.
     *
     * @param string $key
     * @throws RevenexxException
     * @return array
     */
    public function companySetDefaultBrandProfile(string $key): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/brand-profiles/{key}/default'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * Takes the values from right after one entry of the history and saves them
     * as a new change.
     *
     * An API key needs the scope `company.brands.write`.
     *
     * @param string $key
     * @param int $revision
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyRestoreBrandProfile(string $key, int $revision, string $ifMatch): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/brand-profiles/{key}/restore'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['revision'] = $revision;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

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
     * What builds on it, and so keeps it from being removed.
     *
     * An API key needs the scope `company.brands.read`.
     *
     * @param string $key
     * @throws RevenexxException
     * @return array
     */
    public function companyListBrandProfileUsages(string $key): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/brand-profiles/{key}/usages'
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
     * The certificates and standards the companies hold.
     *
     * An API key needs the scope `company.entities.read`.
     *
     * @param ?string $legalEntity
     * @throws RevenexxException
     * @return array
     */
    public function companyListCertificates(?string $legalEntity = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/certificates'
        );

        $apiQuery = [];
        if (!is_null($legalEntity)) {
            Client::appendQuery($apiQuery, 'legal_entity', $legalEntity, 'form', true, false);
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
     * Needs a name. It is not public until `public` says so.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param ?string $issuer
     * @param ?string $kind
     * @param ?string $legalEntity
     * @param ?string $name
     * @param ?string $number
     * @param ?bool $xpublic
     * @param ?string $url
     * @param ?string $validUntil
     * @throws RevenexxException
     * @return array
     */
    public function companyCreateCertificate(?string $issuer = null, ?string $kind = null, ?string $legalEntity = null, ?string $name = null, ?string $number = null, ?bool $xpublic = null, ?string $url = null, ?string $validUntil = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/certificates'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['issuer'] = $issuer;
        $apiParams['kind'] = $kind;
        $apiParams['legal_entity'] = $legalEntity;
        $apiParams['name'] = $name;
        $apiParams['number'] = $number;
        $apiParams['public'] = $xpublic;
        $apiParams['url'] = $url;
        $apiParams['valid_until'] = $validUntil;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * 409 for one of the parent.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param string $key
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyDeleteCertificate(string $key, string $ifMatch): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/certificates/{key}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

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
     * One certificate.
     *
     * An API key needs the scope `company.entities.read`.
     *
     * @param string $key
     * @throws RevenexxException
     * @return array
     */
    public function companyGetCertificate(string $key): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/certificates/{key}'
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
     * Change a certificate. Only the fields given change.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param string $key
     * @param string $ifMatch
     * @param ?string $issuer
     * @param ?string $kind
     * @param ?string $legalEntity
     * @param ?string $name
     * @param ?string $number
     * @param ?bool $xpublic
     * @param ?string $url
     * @param ?string $validUntil
     * @throws RevenexxException
     * @return array
     */
    public function companyUpdateCertificate(string $key, string $ifMatch, ?string $issuer = null, ?string $kind = null, ?string $legalEntity = null, ?string $name = null, ?string $number = null, ?bool $xpublic = null, ?string $url = null, ?string $validUntil = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/certificates/{key}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['issuer'] = $issuer;
        $apiParams['kind'] = $kind;
        $apiParams['legal_entity'] = $legalEntity;
        $apiParams['name'] = $name;
        $apiParams['number'] = $number;
        $apiParams['public'] = $xpublic;
        $apiParams['url'] = $url;
        $apiParams['valid_until'] = $validUntil;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * Take the PDF away from a certificate.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param string $key
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyDeleteCertificateDocument(string $key, string $ifMatch): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/certificates/{key}/document'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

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
     * The PDF kept with a certificate.
     *
     * An API key needs the scope `company.entities.read`.
     *
     * @param string $key
     * @throws RevenexxException
     * @return string
     */
    public function companyGetCertificateDocument(string $key): string
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/certificates/{key}/document'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/pdf';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * Keep a PDF with a certificate.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param string $key
     * @param InputFile $data
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyPutCertificateDocument(string $key, InputFile $data, string $ifMatch): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/certificates/{key}/document'
        );

        $apiQuery = [];

        $apiParams = $data;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/pdf';
        $apiHeaders['accept'] = 'application/json';
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

        $apiResponse = $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery,
            true
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Keys and names for a field in which somebody chooses.
     *
     * An API key needs the scope `company.entities.read`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function companyListEntities(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/entities'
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
     * The companies the tenant sells as, the default first, 25 a page.
     *
     * An API key needs the scope `company.entities.read`.
     *
     * @param ?string $q
     * @param ?int $page
     * @throws RevenexxException
     * @return array
     */
    public function companyListLegalEntities(?string $q = null, ?int $page = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/legal-entities'
        );

        $apiQuery = [];
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($page)) {
            Client::appendQuery($apiQuery, 'page', $page, 'form', true, false);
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
     * Needs `key`, `legal_name`, `legal_form`, `trading_name`, `address` and
     * `imprint_contact`. The key never changes afterwards. Announced as
     * `revenexx.ledger.profile.changed`.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param string $key
     * @param ?array $address
     * @param ?array $imprintContact
     * @param ?string $legalForm
     * @param ?string $legalName
     * @param ?string $tradingName
     * @param ?string $brandProfile
     * @param ?array $contact
     * @param ?string $description
     * @param ?array $dpo
     * @param ?string $economicId
     * @param ?string $euRepresentative
     * @param ?string $privacyAuthority
     * @param ?string $privacyContactEmail
     * @param ?string $professionalRules
     * @param ?array $register
     * @param ?array $representatives
     * @param ?string $supervisoryAuthority
     * @param ?string $taxNumber
     * @param ?string $vatId
     * @throws RevenexxException
     * @return array
     */
    public function companyCreateLegalEntity(string $key, ?array $address, ?array $imprintContact, ?string $legalForm, ?string $legalName, ?string $tradingName, ?string $brandProfile = null, ?array $contact = null, ?string $description = null, ?array $dpo = null, ?string $economicId = null, ?string $euRepresentative = null, ?string $privacyAuthority = null, ?string $privacyContactEmail = null, ?string $professionalRules = null, ?array $register = null, ?array $representatives = null, ?string $supervisoryAuthority = null, ?string $taxNumber = null, ?string $vatId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/legal-entities'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['key'] = $key;
        $apiParams['address'] = $address;
        $apiParams['brand_profile'] = $brandProfile;
        $apiParams['contact'] = $contact;
        $apiParams['description'] = $description;
        $apiParams['dpo'] = $dpo;
        $apiParams['economic_id'] = $economicId;
        $apiParams['eu_representative'] = $euRepresentative;
        $apiParams['imprint_contact'] = $imprintContact;
        $apiParams['legal_form'] = $legalForm;
        $apiParams['legal_name'] = $legalName;
        $apiParams['privacy_authority'] = $privacyAuthority;
        $apiParams['privacy_contact_email'] = $privacyContactEmail;
        $apiParams['professional_rules'] = $professionalRules;
        $apiParams['register'] = $register;
        $apiParams['representatives'] = $representatives;
        $apiParams['supervisory_authority'] = $supervisoryAuthority;
        $apiParams['tax_number'] = $taxNumber;
        $apiParams['trading_name'] = $tradingName;
        $apiParams['vat_id'] = $vatId;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * In a sub-tenant that changed an inherited one, this drops its own values
     * and the record follows the parent again. 409 for the default, for a record
     * of the parent, and while a sub-tenant builds on it. Also 409 while a market
     * or a domain of the tenant names it as its seller, with the code
     * `legal_entity_in_use` and the `usages`; 503 when that cannot be checked.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param string $key
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyDeleteLegalEntity(string $key, string $ifMatch): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/legal-entities/{key}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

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
     * One legal entity.
     *
     * An API key needs the scope `company.entities.read`.
     *
     * @param string $key
     * @throws RevenexxException
     * @return array
     */
    public function companyGetLegalEntity(string $key): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/legal-entities/{key}'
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
     * Null empties a field; in a sub-tenant it follows the parent again. 412 when
     * the record changed since the version in `If-Match`, 428 without one, 409
     * for a tenant that was taken off.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param string $key
     * @param string $ifMatch
     * @param ?array $address
     * @param ?string $brandProfile
     * @param ?array $contact
     * @param ?string $description
     * @param ?array $dpo
     * @param ?string $economicId
     * @param ?string $euRepresentative
     * @param ?array $imprintContact
     * @param ?string $legalForm
     * @param ?string $legalName
     * @param ?string $privacyAuthority
     * @param ?string $privacyContactEmail
     * @param ?string $professionalRules
     * @param ?array $register
     * @param ?array $representatives
     * @param ?string $supervisoryAuthority
     * @param ?string $taxNumber
     * @param ?string $tradingName
     * @param ?string $vatId
     * @throws RevenexxException
     * @return array
     */
    public function companyUpdateLegalEntity(string $key, string $ifMatch, ?array $address = null, ?string $brandProfile = null, ?array $contact = null, ?string $description = null, ?array $dpo = null, ?string $economicId = null, ?string $euRepresentative = null, ?array $imprintContact = null, ?string $legalForm = null, ?string $legalName = null, ?string $privacyAuthority = null, ?string $privacyContactEmail = null, ?string $professionalRules = null, ?array $register = null, ?array $representatives = null, ?string $supervisoryAuthority = null, ?string $taxNumber = null, ?string $tradingName = null, ?string $vatId = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/legal-entities/{key}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['address'] = $address;
        $apiParams['brand_profile'] = $brandProfile;
        $apiParams['contact'] = $contact;
        $apiParams['description'] = $description;
        $apiParams['dpo'] = $dpo;
        $apiParams['economic_id'] = $economicId;
        $apiParams['eu_representative'] = $euRepresentative;
        $apiParams['imprint_contact'] = $imprintContact;
        $apiParams['legal_form'] = $legalForm;
        $apiParams['legal_name'] = $legalName;
        $apiParams['privacy_authority'] = $privacyAuthority;
        $apiParams['privacy_contact_email'] = $privacyContactEmail;
        $apiParams['professional_rules'] = $professionalRules;
        $apiParams['register'] = $register;
        $apiParams['representatives'] = $representatives;
        $apiParams['supervisory_authority'] = $supervisoryAuthority;
        $apiParams['tax_number'] = $taxNumber;
        $apiParams['trading_name'] = $tradingName;
        $apiParams['vat_id'] = $vatId;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * Make it the default, the seller wherever a domain or a market names none.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param string $key
     * @throws RevenexxException
     * @return array
     */
    public function companySetDefaultLegalEntity(string $key): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/legal-entities/{key}/default'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * What builds on it, and so keeps it from being removed. 503 when the markets
     * or domains cannot be read.
     *
     * An API key needs the scope `company.entities.read`.
     *
     * @param string $key
     * @throws RevenexxException
     * @return array
     */
    public function companyListLegalEntityUsages(string $key): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/legal-entities/{key}/usages'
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
     * Social profiles and a short description of the tenant.
     *
     * An API key needs the scope `company.entities.read`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function companyGetProfile(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/profile'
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
     * Change the profile. Only the fields given change.
     *
     * An API key needs the scope `company.entities.write`.
     *
     * @param string $ifMatch
     * @param ?string $description
     * @param ?array $sameAs
     * @throws RevenexxException
     * @return array
     */
    public function companyUpdateProfile(string $ifMatch, ?string $description = null, ?array $sameAs = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/profile'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['description'] = $description;
        $apiParams['same_as'] = $sameAs;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        $apiHeaders['If-Match'] = Client::simpleValue($ifMatch, false, false);

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * Everything a domain may show.
     *
     * An API key needs the scope `company.public.read`.
     *
     * @param string $domain
     * @param ?string $brandProfile
     * @throws RevenexxException
     * @return array
     */
    public function companyGetPublic(string $domain, ?string $brandProfile = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/public'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'domain', $domain, 'form', true, false);
        if (!is_null($brandProfile)) {
            Client::appendQuery($apiQuery, 'brand_profile', $brandProfile, 'form', true, false);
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
     * Somebody who does not administer the tenant sees neither the tax number nor
     * unpublished details of the data protection officer.
     *
     * An API key needs the scope `company.entities.read`.
     *
     * @param ?Entity $entity
     * @param ?string $key
     * @param ?int $before
     * @throws RevenexxException
     * @return array
     */
    public function companyListRevisions(?Entity $entity = null, ?string $key = null, ?int $before = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/revisions'
        );

        $apiQuery = [];
        if (!is_null($entity)) {
            Client::appendQuery($apiQuery, 'entity', $entity, 'form', true, false);
        }
        if (!is_null($key)) {
            Client::appendQuery($apiQuery, 'key', $key, 'form', true, false);
        }
        if (!is_null($before)) {
            Client::appendQuery($apiQuery, 'before', $before, 'form', true, false);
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
