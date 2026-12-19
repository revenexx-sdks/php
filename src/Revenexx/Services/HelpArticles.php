<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\HelpAnchorsListSurface;
use Revenexx\Enums\HelpArticlesListStatus;
use Revenexx\Enums\HelpArticlesListAudience;

class HelpArticles extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The merchant's articles in every state.
     *
     * @param ?HelpAnchorsListSurface $surface
     * @param ?HelpArticlesListStatus $status
     * @param ?HelpArticlesListAudience $audience
     * @param ?string $key
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesList(?HelpAnchorsListSurface $surface = null, ?HelpArticlesListStatus $status = null, ?HelpArticlesListAudience $audience = null, ?string $key = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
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
     * @param ?HelpArticlesListAudience $audience
     * @param ?array $body
     * @param ?array $keywords
     * @param ?array $pages
     * @param ?int $position
     * @param ?HelpAnchorsListSurface $surface
     * @param ?string $tourKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesCreate(string $key, ?array $title, ?HelpArticlesListAudience $audience = null, ?array $body = null, ?array $keywords = null, ?array $pages = null, ?int $position = null, ?HelpAnchorsListSurface $surface = null, ?string $tourKey = null, ?string $idempotencyKey = null): array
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
        $apiParams['body'] = $body;
        $apiParams['key'] = $key;
        $apiParams['keywords'] = $keywords;
        $apiParams['pages'] = $pages;
        $apiParams['position'] = $position;

        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
        }
        $apiParams['title'] = $title;
        $apiParams['tour_key'] = $tourKey;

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
     * @param ?HelpArticlesListAudience $audience
     * @param ?array $body
     * @param ?string $key
     * @param ?array $keywords
     * @param ?array $pages
     * @param ?int $position
     * @param ?HelpAnchorsListSurface $surface
     * @param ?array $title
     * @param ?string $tourKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpArticlesUpdate(string $id, ?HelpArticlesListAudience $audience = null, ?array $body = null, ?string $key = null, ?array $keywords = null, ?array $pages = null, ?int $position = null, ?HelpAnchorsListSurface $surface = null, ?array $title = null, ?string $tourKey = null, ?string $idempotencyKey = null): array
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
        $apiParams['body'] = $body;

        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        $apiParams['keywords'] = $keywords;
        $apiParams['pages'] = $pages;
        $apiParams['position'] = $position;

        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
        }
        $apiParams['title'] = $title;
        $apiParams['tour_key'] = $tourKey;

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
