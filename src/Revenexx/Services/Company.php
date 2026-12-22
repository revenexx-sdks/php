<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\CompanySlot;
use Revenexx\Enums\CompanyListRevisionsEntity;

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
     * @param string|\Revenexx\Omitted|null $accentColor
     * @throws RevenexxException
     * @return array
     */
    public function companyCreateBrandProfile(string $key, ?string $name, ?string $primaryColor, string|\Revenexx\Omitted|null $accentColor = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/brand-profiles'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['key'] = $key;
        if ($accentColor !== \Revenexx\Omitted::Value) {
            $apiParams['accent_color'] = $accentColor;
        }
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
     * @param string|\Revenexx\Omitted|null $accentColor
     * @param string|\Revenexx\Omitted|null $name
     * @param string|\Revenexx\Omitted|null $primaryColor
     * @throws RevenexxException
     * @return array
     */
    public function companyUpdateBrandProfile(string $key, string $ifMatch, string|\Revenexx\Omitted|null $accentColor = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $primaryColor = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/brand-profiles/{key}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($accentColor !== \Revenexx\Omitted::Value) {
            $apiParams['accent_color'] = $accentColor;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($primaryColor !== \Revenexx\Omitted::Value) {
            $apiParams['primary_color'] = $primaryColor;
        }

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
     * @param CompanySlot $slot
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyDeleteBrandAsset(string $key, CompanySlot $slot, string $ifMatch): array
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
     * @param CompanySlot $slot
     * @param string $data
     * @param string $ifMatch
     * @throws RevenexxException
     * @return array
     */
    public function companyPutBrandAsset(string $key, CompanySlot $slot, string $data, string $ifMatch): array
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
     * @param string|\Revenexx\Omitted|null $issuer
     * @param string|\Revenexx\Omitted|null $kind
     * @param string|\Revenexx\Omitted|null $legalEntity
     * @param string|\Revenexx\Omitted|null $name
     * @param string|\Revenexx\Omitted|null $number
     * @param bool|\Revenexx\Omitted|null $xpublic
     * @param string|\Revenexx\Omitted|null $url
     * @param string|\Revenexx\Omitted|null $validUntil
     * @throws RevenexxException
     * @return array
     */
    public function companyCreateCertificate(string|\Revenexx\Omitted|null $issuer = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $kind = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalEntity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $number = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $xpublic = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $url = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/certificates'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($issuer !== \Revenexx\Omitted::Value) {
            $apiParams['issuer'] = $issuer;
        }
        if ($kind !== \Revenexx\Omitted::Value) {
            $apiParams['kind'] = $kind;
        }
        if ($legalEntity !== \Revenexx\Omitted::Value) {
            $apiParams['legal_entity'] = $legalEntity;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($number !== \Revenexx\Omitted::Value) {
            $apiParams['number'] = $number;
        }
        if ($xpublic !== \Revenexx\Omitted::Value) {
            $apiParams['public'] = $xpublic;
        }
        if ($url !== \Revenexx\Omitted::Value) {
            $apiParams['url'] = $url;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
        }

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
     * @param string|\Revenexx\Omitted|null $issuer
     * @param string|\Revenexx\Omitted|null $kind
     * @param string|\Revenexx\Omitted|null $legalEntity
     * @param string|\Revenexx\Omitted|null $name
     * @param string|\Revenexx\Omitted|null $number
     * @param bool|\Revenexx\Omitted|null $xpublic
     * @param string|\Revenexx\Omitted|null $url
     * @param string|\Revenexx\Omitted|null $validUntil
     * @throws RevenexxException
     * @return array
     */
    public function companyUpdateCertificate(string $key, string $ifMatch, string|\Revenexx\Omitted|null $issuer = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $kind = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalEntity = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $name = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $number = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $xpublic = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $url = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $validUntil = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/certificates/{key}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($issuer !== \Revenexx\Omitted::Value) {
            $apiParams['issuer'] = $issuer;
        }
        if ($kind !== \Revenexx\Omitted::Value) {
            $apiParams['kind'] = $kind;
        }
        if ($legalEntity !== \Revenexx\Omitted::Value) {
            $apiParams['legal_entity'] = $legalEntity;
        }
        if ($name !== \Revenexx\Omitted::Value) {
            $apiParams['name'] = $name;
        }
        if ($number !== \Revenexx\Omitted::Value) {
            $apiParams['number'] = $number;
        }
        if ($xpublic !== \Revenexx\Omitted::Value) {
            $apiParams['public'] = $xpublic;
        }
        if ($url !== \Revenexx\Omitted::Value) {
            $apiParams['url'] = $url;
        }
        if ($validUntil !== \Revenexx\Omitted::Value) {
            $apiParams['valid_until'] = $validUntil;
        }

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
     * @param string|\Revenexx\Omitted|null $brandProfile
     * @param array|\Revenexx\Omitted|null $contact
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $dpo
     * @param string|\Revenexx\Omitted|null $economicId
     * @param string|\Revenexx\Omitted|null $euRepresentative
     * @param string|\Revenexx\Omitted|null $privacyAuthority
     * @param string|\Revenexx\Omitted|null $privacyContactEmail
     * @param string|\Revenexx\Omitted|null $professionalRules
     * @param array|\Revenexx\Omitted|null $register
     * @param array|\Revenexx\Omitted|null $representatives
     * @param string|\Revenexx\Omitted|null $supervisoryAuthority
     * @param string|\Revenexx\Omitted|null $taxNumber
     * @param string|\Revenexx\Omitted|null $vatId
     * @throws RevenexxException
     * @return array
     */
    public function companyCreateLegalEntity(string $key, ?array $address, ?array $imprintContact, ?string $legalForm, ?string $legalName, ?string $tradingName, string|\Revenexx\Omitted|null $brandProfile = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $contact = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $dpo = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $economicId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $euRepresentative = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $privacyAuthority = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $privacyContactEmail = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $professionalRules = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $register = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $representatives = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $supervisoryAuthority = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $taxNumber = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $vatId = \Revenexx\Omitted::Value): array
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
        if ($brandProfile !== \Revenexx\Omitted::Value) {
            $apiParams['brand_profile'] = $brandProfile;
        }
        if ($contact !== \Revenexx\Omitted::Value) {
            $apiParams['contact'] = $contact;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($dpo !== \Revenexx\Omitted::Value) {
            $apiParams['dpo'] = $dpo;
        }
        if ($economicId !== \Revenexx\Omitted::Value) {
            $apiParams['economic_id'] = $economicId;
        }
        if ($euRepresentative !== \Revenexx\Omitted::Value) {
            $apiParams['eu_representative'] = $euRepresentative;
        }
        $apiParams['imprint_contact'] = $imprintContact;
        $apiParams['legal_form'] = $legalForm;
        $apiParams['legal_name'] = $legalName;
        if ($privacyAuthority !== \Revenexx\Omitted::Value) {
            $apiParams['privacy_authority'] = $privacyAuthority;
        }
        if ($privacyContactEmail !== \Revenexx\Omitted::Value) {
            $apiParams['privacy_contact_email'] = $privacyContactEmail;
        }
        if ($professionalRules !== \Revenexx\Omitted::Value) {
            $apiParams['professional_rules'] = $professionalRules;
        }
        if ($register !== \Revenexx\Omitted::Value) {
            $apiParams['register'] = $register;
        }
        if ($representatives !== \Revenexx\Omitted::Value) {
            $apiParams['representatives'] = $representatives;
        }
        if ($supervisoryAuthority !== \Revenexx\Omitted::Value) {
            $apiParams['supervisory_authority'] = $supervisoryAuthority;
        }
        if ($taxNumber !== \Revenexx\Omitted::Value) {
            $apiParams['tax_number'] = $taxNumber;
        }
        $apiParams['trading_name'] = $tradingName;
        if ($vatId !== \Revenexx\Omitted::Value) {
            $apiParams['vat_id'] = $vatId;
        }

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
     * @param array|\Revenexx\Omitted|null $address
     * @param string|\Revenexx\Omitted|null $brandProfile
     * @param array|\Revenexx\Omitted|null $contact
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $dpo
     * @param string|\Revenexx\Omitted|null $economicId
     * @param string|\Revenexx\Omitted|null $euRepresentative
     * @param array|\Revenexx\Omitted|null $imprintContact
     * @param string|\Revenexx\Omitted|null $legalForm
     * @param string|\Revenexx\Omitted|null $legalName
     * @param string|\Revenexx\Omitted|null $privacyAuthority
     * @param string|\Revenexx\Omitted|null $privacyContactEmail
     * @param string|\Revenexx\Omitted|null $professionalRules
     * @param array|\Revenexx\Omitted|null $register
     * @param array|\Revenexx\Omitted|null $representatives
     * @param string|\Revenexx\Omitted|null $supervisoryAuthority
     * @param string|\Revenexx\Omitted|null $taxNumber
     * @param string|\Revenexx\Omitted|null $tradingName
     * @param string|\Revenexx\Omitted|null $vatId
     * @throws RevenexxException
     * @return array
     */
    public function companyUpdateLegalEntity(string $key, string $ifMatch, array|\Revenexx\Omitted|null $address = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $brandProfile = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $contact = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $dpo = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $economicId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $euRepresentative = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $imprintContact = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalForm = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $privacyAuthority = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $privacyContactEmail = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $professionalRules = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $register = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $representatives = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $supervisoryAuthority = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $taxNumber = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $tradingName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $vatId = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/company/legal-entities/{key}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($address !== \Revenexx\Omitted::Value) {
            $apiParams['address'] = $address;
        }
        if ($brandProfile !== \Revenexx\Omitted::Value) {
            $apiParams['brand_profile'] = $brandProfile;
        }
        if ($contact !== \Revenexx\Omitted::Value) {
            $apiParams['contact'] = $contact;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($dpo !== \Revenexx\Omitted::Value) {
            $apiParams['dpo'] = $dpo;
        }
        if ($economicId !== \Revenexx\Omitted::Value) {
            $apiParams['economic_id'] = $economicId;
        }
        if ($euRepresentative !== \Revenexx\Omitted::Value) {
            $apiParams['eu_representative'] = $euRepresentative;
        }
        if ($imprintContact !== \Revenexx\Omitted::Value) {
            $apiParams['imprint_contact'] = $imprintContact;
        }
        if ($legalForm !== \Revenexx\Omitted::Value) {
            $apiParams['legal_form'] = $legalForm;
        }
        if ($legalName !== \Revenexx\Omitted::Value) {
            $apiParams['legal_name'] = $legalName;
        }
        if ($privacyAuthority !== \Revenexx\Omitted::Value) {
            $apiParams['privacy_authority'] = $privacyAuthority;
        }
        if ($privacyContactEmail !== \Revenexx\Omitted::Value) {
            $apiParams['privacy_contact_email'] = $privacyContactEmail;
        }
        if ($professionalRules !== \Revenexx\Omitted::Value) {
            $apiParams['professional_rules'] = $professionalRules;
        }
        if ($register !== \Revenexx\Omitted::Value) {
            $apiParams['register'] = $register;
        }
        if ($representatives !== \Revenexx\Omitted::Value) {
            $apiParams['representatives'] = $representatives;
        }
        if ($supervisoryAuthority !== \Revenexx\Omitted::Value) {
            $apiParams['supervisory_authority'] = $supervisoryAuthority;
        }
        if ($taxNumber !== \Revenexx\Omitted::Value) {
            $apiParams['tax_number'] = $taxNumber;
        }
        if ($tradingName !== \Revenexx\Omitted::Value) {
            $apiParams['trading_name'] = $tradingName;
        }
        if ($vatId !== \Revenexx\Omitted::Value) {
            $apiParams['vat_id'] = $vatId;
        }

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
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $sameAs
     * @throws RevenexxException
     * @return array
     */
    public function companyUpdateProfile(string $ifMatch, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $sameAs = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/company/profile'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($sameAs !== \Revenexx\Omitted::Value) {
            $apiParams['same_as'] = $sameAs;
        }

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
     * @param ?CompanyListRevisionsEntity $entity
     * @param ?string $key
     * @param ?int $before
     * @throws RevenexxException
     * @return array
     */
    public function companyListRevisions(?CompanyListRevisionsEntity $entity = null, ?string $key = null, ?int $before = null): array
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
