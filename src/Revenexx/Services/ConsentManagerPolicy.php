<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\BannerDraftUpdateRequestLayout;
use Revenexx\Enums\BannerDraftUpdateByIdRequestLayout;

class ConsentManagerPolicy extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The draft for the market in `x-revenexx-market`. A market without its own
     * answers the shop's draft with `inherited: true`. A tenant with no draft at
     * all gets the default one created.
     *
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerBannerGet(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/banner'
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
     * Save the draft for the market in `x-revenexx-market` ('' = the shop). A
     * market's first save starts from a copy of the shop's draft. Nothing a
     * visitor sees changes until the next publish.
     *
     * @param string|\Revenexx\Omitted|null $imprintUrl
     * @param BannerDraftUpdateRequestLayout|\Revenexx\Omitted|null $layout
     * @param string|\Revenexx\Omitted|null $privacyUrl
     * @param ?array $texts
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerBannerUpdate(string|\Revenexx\Omitted|null $imprintUrl = \Revenexx\Omitted::Value, BannerDraftUpdateRequestLayout|\Revenexx\Omitted|null $layout = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $privacyUrl = \Revenexx\Omitted::Value, ?array $texts = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/banner'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($imprintUrl !== \Revenexx\Omitted::Value) {
            $apiParams['imprint_url'] = $imprintUrl;
        }
        if ($layout !== \Revenexx\Omitted::Value) {
            $apiParams['layout'] = $layout;
        }
        if ($privacyUrl !== \Revenexx\Omitted::Value) {
            $apiParams['privacy_url'] = $privacyUrl;
        }
        if (!is_null($texts)) {
            $apiParams['texts'] = $texts;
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
     * Partial update of one market's draft, named by its own id — for a screen
     * that lists every market's draft and edits the row it was given. The draft
     * keeps its market; the rules are those of PUT /consent-manager/banner.
     * Nothing a visitor sees changes until the next publish.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $createdAt
     * @param string|\Revenexx\Omitted|null $idBody
     * @param string|\Revenexx\Omitted|null $imprintUrl
     * @param BannerDraftUpdateByIdRequestLayout|\Revenexx\Omitted|null $layout
     * @param string|\Revenexx\Omitted|null $market
     * @param string|\Revenexx\Omitted|null $privacyUrl
     * @param ?array $texts
     * @param string|\Revenexx\Omitted|null $updatedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerBannerUpdateById(string $id, string|\Revenexx\Omitted|null $createdAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $idBody = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $imprintUrl = \Revenexx\Omitted::Value, BannerDraftUpdateByIdRequestLayout|\Revenexx\Omitted|null $layout = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $market = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $privacyUrl = \Revenexx\Omitted::Value, ?array $texts = null, string|\Revenexx\Omitted|null $updatedAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/banner/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($createdAt !== \Revenexx\Omitted::Value) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($idBody !== \Revenexx\Omitted::Value) {
            $apiParams['id'] = $idBody;
        }
        if ($imprintUrl !== \Revenexx\Omitted::Value) {
            $apiParams['imprint_url'] = $imprintUrl;
        }
        if ($layout !== \Revenexx\Omitted::Value) {
            $apiParams['layout'] = $layout;
        }
        if ($market !== \Revenexx\Omitted::Value) {
            $apiParams['market'] = $market;
        }
        if ($privacyUrl !== \Revenexx\Omitted::Value) {
            $apiParams['privacy_url'] = $privacyUrl;
        }
        if (!is_null($texts)) {
            $apiParams['texts'] = $texts;
        }
        if ($updatedAt !== \Revenexx\Omitted::Value) {
            $apiParams['updated_at'] = $updatedAt;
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
     * Every published version. There is no route that edits or deletes one —
     * both answer 405 — because a version is the evidence of what visitors
     * read.
     *
     * @param ?string $id
     * @param ?int $number
     * @param ?string $market
     * @param ?bool $material
     * @param ?int $materialNumber
     * @param ?string $sha256
     * @param ?string $note
     * @param ?string $publishedAt
     * @param ?string $publishedBy
     * @param ?string $createdAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerPolicyVersionsList(?string $id = null, ?int $number = null, ?string $market = null, ?bool $material = null, ?int $materialNumber = null, ?string $sha256 = null, ?string $note = null, ?string $publishedAt = null, ?string $publishedBy = null, ?string $createdAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/policy-versions'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($number)) {
            Client::appendQuery($apiQuery, 'number', $number, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($material)) {
            Client::appendQuery($apiQuery, 'material', $material, 'form', true, false);
        }
        if (!is_null($materialNumber)) {
            Client::appendQuery($apiQuery, 'material_number', $materialNumber, 'form', true, false);
        }
        if (!is_null($sha256)) {
            Client::appendQuery($apiQuery, 'sha256', $sha256, 'form', true, false);
        }
        if (!is_null($note)) {
            Client::appendQuery($apiQuery, 'note', $note, 'form', true, false);
        }
        if (!is_null($publishedAt)) {
            Client::appendQuery($apiQuery, 'published_at', $publishedAt, 'form', true, false);
        }
        if (!is_null($publishedBy)) {
            Client::appendQuery($apiQuery, 'published_by', $publishedBy, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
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
     * One version with its full frozen content and hash.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerPolicyVersionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/consent-manager/policy-versions/{id}'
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
     * Renders the draft exactly as publishing would, without publishing it, and
     * answers a token that reads it at GET
     * /consent-manager/delivery/preview/{token} until it expires (72 hours by
     * default, at most 168). The same refusals as a publish apply.
     *
     * @param ?int $ttlHours
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerPolicyPreview(?int $ttlHours = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/policy/preview'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($ttlHours)) {
            $apiParams['ttl_hours'] = $ttlHours;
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
     * Renders the draft, the active purposes and vendors and the settings in
     * every language the draft speaks, and stores them as a new immutable version
     * with a SHA-256 hash over the canonical content. The version is for the
     * market in `x-revenexx-market` ('' = the shop). `material: false` keeps
     * visitors' earlier decisions valid — unless the `reconsent_on_publish`
     * setting is `always`, or there is no earlier version.
     *
     * @param ?bool $material
     * @param ?string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function consentManagerPolicyPublish(?bool $material = null, ?string $note = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/consent-manager/policy/publish'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($material)) {
            $apiParams['material'] = $material;
        }
        if (!is_null($note)) {
            $apiParams['note'] = $note;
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
