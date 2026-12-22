<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class ClassificationsStandards extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Decision E37: nothing becomes a shop filter by itself. This is the click on
     * a filter suggestion: it sets `is_filterable` of that one attribute in the
     * products app (`PUT /v1/products/attributes/{id}` through the gateway, as
     * the caller). Takes no body.
     *
     * @param string $attributeId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsMakeFilterable(string $attributeId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{attribute_id}'],
            [\rawurlencode(Client::simpleValue($attributeId, false, false))],
            '/v1/classifications/filter-suggestions/{attribute_id}/filterable'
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
     * One answer for the first page of the Classification section, drawn from
     * four sources read in parallel. From this app: the adaptations counted per
     * kind and the lookup table's codes not verified or found missing. From the
     * classification service: the standards in use with release, languages and
     * adaptations, the open licence requests. From the products app
     * (`/v1/products/classification-summary`, products 1.8.0): coverage (products
     * per standard, without a class, with an unknown class), completeness against
     * a threshold of 80 %, the classes with the most products (labelled from the
     * lookup table), the marked values as a work list per feature, and per
     * most-used class the features that suit a shop filter. From the tenant's
     * import jobs (`/v1/io/bulk-jobs`): the last five imports with a
     * classification report and its figures. `notices` names what to look at: a
     * newer release of a standard in use, a licence unlock ending within 30 days,
     * a licence request rejected, and every source that did not answer. A source
     * that does not answer empties its own sections and says so in `sources`; the
     * answer is still 200. `standards_reachable` stays for older readers.
     *
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsOverview(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/overview'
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
     * Every standard the platform offers and every own standard of this tenant,
     * each with the tenant's access (free, licence needed, requested, granted,
     * …), the release in use and the releases on offer, and how many
     * adaptations the tenant keeps for it. `in_use`, `requestable` and `readable`
     * narrow the list for a picker. When the classification service cannot be
     * reached the answer is still 200: it lists the systems the lookup table and
     * the adaptations name, with nothing known about access or releases, and says
     * `standards_reachable: false`.
     *
     * @param ?bool $inUse
     * @param ?bool $requestable
     * @param ?bool $readable
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsList(?bool $inUse = null, ?bool $requestable = null, ?bool $readable = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/standards'
        );

        $apiQuery = [];
        if (!is_null($inUse)) {
            Client::appendQuery($apiQuery, 'in_use', $inUse, 'form', true, false);
        }
        if (!is_null($requestable)) {
            Client::appendQuery($apiQuery, 'requestable', $requestable, 'form', true, false);
        }
        if (!is_null($readable)) {
            Client::appendQuery($apiQuery, 'readable', $readable, 'form', true, false);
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
     * Add a standard of the tenant's own (variant 3). It lives in the
     * classification service, seen and used by this tenant alone; its releases
     * are loaded there from the service's CSV template (uploaded to the gateway
     * directly). Its code may not be one the platform or the tenant already uses.
     *
     * @param string $code
     * @param bool $hasFeatures
     * @param string $name
     * @param string|\Revenexx\Omitted|null $description
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsCreate(string $code, bool $hasFeatures, string $name, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/standards'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        $apiParams['has_features'] = $hasFeatures;
        $apiParams['name'] = $name;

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
     * Every licence request this tenant made for a licensed standard, with its
     * state (requested, granted, rejected, revoked, withdrawn) and the reason
     * revenexx gave.
     *
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsRequests(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/standards/requests'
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
     * Take back an open licence request. Takes no body.
     *
     * @param string $requestId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsWithdraw(string $requestId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{request_id}'],
            [\rawurlencode(Client::simpleValue($requestId, false, false))],
            '/v1/classifications/standards/requests/{request_id}/withdraw'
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
     * Remove an own standard from the classification service, and with it every
     * adaptation this app keeps for it (labels, hidden entries, own classes and
     * features, mappings from or to it). Lookup table rows stay: the codes may
     * still be on products. A platform standard is refused by the service.
     *
     * @param string $system
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsDelete(string $system, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/standards/{system}'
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
     * One standard as the catalogue answers it, with this tenant's adaptation
     * counts.
     *
     * @param string $system
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsGet(string $system): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/standards/{system}'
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
     * Change the name, the description or whether an own standard carries
     * features. The code never changes. A platform standard is refused by the
     * service.
     *
     * @param string $system
     * @param string|\Revenexx\Omitted|null $description
     * @param ?bool $hasFeatures
     * @param ?string $name
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsUpdate(string $system, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?bool $hasFeatures = null, ?string $name = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/standards/{system}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if (!is_null($hasFeatures)) {
            $apiParams['has_features'] = $hasFeatures;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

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
     * The releases of one standard on offer to this tenant, newest as the service
     * orders them, each with its version, the languages it holds and whether it
     * is the one in use — for the release picker of "use a standard".
     *
     * @param string $system
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsReleases(string $system): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/standards/{system}/releases'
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
     * Remove a release this tenant loaded itself (an own standard's, or one under
     * its own licence). A release in use is refused: choose another first.
     *
     * @param string $system
     * @param string $release
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsReleaseRemove(string $system, string $release, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{system}', '{release}'],
            [\rawurlencode(Client::simpleValue($system, false, false)), \rawurlencode(Client::simpleValue($release, false, false))],
            '/v1/classifications/standards/{system}/releases/{release}'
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
     * The languages "use this release" offers, each with its name in German and
     * English, instead of a typed list (decision E18). The languages of the
     * tenant's markets (the markets app's `GET /v1/markets/locale-policy`, read
     * as the caller) that the release holds come with `in_release: true`, under
     * the code the release holds them in; a market language the release lacks
     * comes with `in_release: false`, shown but not to be chosen, and again in
     * `missing`. A language the release holds that no market sells in is not
     * offered. Where the markets app does not answer (`market_languages: null`)
     * or names no language (`market_languages: []`), every language the release
     * holds is offered. A release is read in some of these languages, never in
     * one it does not hold.
     *
     * @param string $system
     * @param string $release
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsReleaseLanguages(string $system, string $release): array
    {
        $apiPath = str_replace(
            ['{system}', '{release}'],
            [\rawurlencode(Client::simpleValue($system, false, false)), \rawurlencode(Client::simpleValue($release, false, false))],
            '/v1/classifications/standards/{system}/releases/{release}/languages'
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
     * Ask revenexx to unlock a licensed standard for this tenant, with the
     * evidence that the tenant holds the licence (a contract, a membership
     * number) and an optional comment. revenexx reviews it and grants (possibly
     * until a date) or rejects with a reason. An evidence FILE (PDF or image) is
     * attached by sending the same request multipart to the gateway's
     * /v1/classification-standards/systems/{system}/requests directly — a
     * function does not carry files.
     *
     * @param string $system
     * @param string $evidence
     * @param string|\Revenexx\Omitted|null $comment
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsRequest(string $system, string $evidence, string|\Revenexx\Omitted|null $comment = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/standards/{system}/requests'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($comment !== \Revenexx\Omitted::Value) {
            $apiParams['comment'] = $comment;
        }
        $apiParams['evidence'] = $evidence;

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
     * This tenant no longer uses the standard. Its adaptations and its lookup
     * table rows stay — the codes may still be on products.
     *
     * @param string $system
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsStop(string $system, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/standards/{system}/use'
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
     * Make a release the one this tenant reads the standard in, and choose the
     * languages it is read in (the languages of the tenant's markets). Every
     * adapted read without an explicit `release` reads this one. A licensed
     * standard needs its licence first.
     *
     * @param string $system
     * @param array $languages
     * @param string $release
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsStandardsUse(string $system, array $languages, string $release, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/standards/{system}/use'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['languages'] = $languages;
        $apiParams['release'] = $release;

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
