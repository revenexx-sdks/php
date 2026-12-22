<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpStatus;
use Revenexx\Enums\HelpAudience;
use Revenexx\Enums\HelpArticleWriteAudience;
use Revenexx\Enums\HelpArticleWriteSurface;
use Revenexx\Enums\HelpArticleChangeAudience;
use Revenexx\Enums\HelpArticleChangeSurface;

class HelpArticles extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The merchant's articles in every state.
     *
     * @param ?HelpSurface $surface
     * @param ?HelpStatus $status
     * @param ?HelpAudience $audience
     * @param ?string $key
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesList(?HelpSurface $surface = null, ?HelpStatus $status = null, ?HelpAudience $audience = null, ?string $key = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/articles'
        );

        $apiQuery = [];
        if (!is_null($surface)) {
            Client::appendQuery($apiQuery, 'surface', $surface, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($audience)) {
            Client::appendQuery($apiQuery, 'audience', $audience, 'form', true, false);
        }
        if (!is_null($key)) {
            Client::appendQuery($apiQuery, 'key', $key, 'form', true, false);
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
     * Created as a draft.
     *
     * @param string $key
     * @param ?array $title
     * @param ?HelpArticleWriteAudience $audience
     * @param array|\Revenexx\Omitted|null $body
     * @param array|\Revenexx\Omitted|null $keywords
     * @param array|\Revenexx\Omitted|null $pages
     * @param int|\Revenexx\Omitted|null $position
     * @param ?HelpArticleWriteSurface $surface
     * @param string|\Revenexx\Omitted|null $tourKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesCreate(string $key, ?array $title, ?HelpArticleWriteAudience $audience = null, array|\Revenexx\Omitted|null $body = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $keywords = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $pages = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, ?HelpArticleWriteSurface $surface = null, string|\Revenexx\Omitted|null $tourKey = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/articles'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($audience)) {
            $apiParams['audience'] = $audience;
        }
        if ($body !== \Revenexx\Omitted::Value) {
            $apiParams['body'] = $body;
        }
        $apiParams['key'] = $key;
        if ($keywords !== \Revenexx\Omitted::Value) {
            $apiParams['keywords'] = $keywords;
        }
        if ($pages !== \Revenexx\Omitted::Value) {
            $apiParams['pages'] = $pages;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
        }
        $apiParams['title'] = $title;
        if ($tourKey !== \Revenexx\Omitted::Value) {
            $apiParams['tour_key'] = $tourKey;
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
     * Deleted for good, with what belongs to it. Standard content does not come
     * back.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/articles/{id}'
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
     * One article as the merchant wrote it, in every language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/articles/{id}'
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
     * Only what the body names changes; a text is replaced with all its
     * languages.
     *
     * @param string $id
     * @param ?HelpArticleChangeAudience $audience
     * @param array|\Revenexx\Omitted|null $body
     * @param ?string $key
     * @param array|\Revenexx\Omitted|null $keywords
     * @param array|\Revenexx\Omitted|null $pages
     * @param int|\Revenexx\Omitted|null $position
     * @param ?HelpArticleChangeSurface $surface
     * @param array|\Revenexx\Omitted|null $title
     * @param string|\Revenexx\Omitted|null $tourKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesUpdate(string $id, ?HelpArticleChangeAudience $audience = null, array|\Revenexx\Omitted|null $body = \Revenexx\Omitted::Value, ?string $key = null, array|\Revenexx\Omitted|null $keywords = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $pages = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, ?HelpArticleChangeSurface $surface = null, array|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $tourKey = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/articles/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($audience)) {
            $apiParams['audience'] = $audience;
        }
        if ($body !== \Revenexx\Omitted::Value) {
            $apiParams['body'] = $body;
        }
        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        if ($keywords !== \Revenexx\Omitted::Value) {
            $apiParams['keywords'] = $keywords;
        }
        if ($pages !== \Revenexx\Omitted::Value) {
            $apiParams['pages'] = $pages;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
        }
        if ($tourKey !== \Revenexx\Omitted::Value) {
            $apiParams['tour_key'] = $tourKey;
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
     * No longer shown; the text stays.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesArchive(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/articles/{id}/archive'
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
     * Shown from now on.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesPublish(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/articles/{id}/publish'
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
