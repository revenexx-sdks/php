<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpMyGetActing;
use Revenexx\Enums\HelpProgressKind;
use Revenexx\Enums\HelpProgressState;
use Revenexx\Enums\HelpProgressSurface;

class HelpMy extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Everything a person needs in one call: whether the help is shown at all,
     * the welcome, the start checklist with its state, the live articles and
     * tours with the pages they belong to, the general contact and the form for
     * requests. A guest has no checklist and no welcome. `visible: false` means
     * the surface draws no help.
     *
     * @param ?HelpSurface $surface
     * @param ?string $lang
     * @param ?HelpMyGetActing $acting
     * @throws RevenexxException
     * @return array
     */
    public function helpMyGet(?HelpSurface $surface = null, ?string $lang = null, ?HelpMyGetActing $acting = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/my'
        );

        $apiQuery = [];
        if (!is_null($surface)) {
            Client::appendQuery($apiQuery, 'surface', $surface, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($acting)) {
            Client::appendQuery($apiQuery, 'acting', $acting, 'form', true, false);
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
     * The text is plain: blank lines between paragraphs, `- ` before a list item.
     * Never markup.
     *
     * @param string $key
     * @param ?HelpSurface $surface
     * @param ?string $lang
     * @throws RevenexxException
     * @return array
     */
    public function helpMyArticle(string $key, ?HelpSurface $surface = null, ?string $lang = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/help/my/articles/{key}'
        );

        $apiQuery = [];
        if (!is_null($surface)) {
            Client::appendQuery($apiQuery, 'surface', $surface, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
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
     * A guest, and a sales user showing the shop as a buyer without `counts`,
     * store nothing and get `stored: false`. A completed tour stays completed.
     *
     * @param HelpProgressKind $kind
     * @param string $ref
     * @param HelpProgressState $state
     * @param ?bool $acting
     * @param ?bool $counts
     * @param int|\Revenexx\Omitted|null $step
     * @param ?HelpProgressSurface $surface
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpMyProgress(HelpProgressKind $kind, string $ref, HelpProgressState $state, ?bool $acting = null, ?bool $counts = null, int|\Revenexx\Omitted|null $step = \Revenexx\Omitted::Value, ?HelpProgressSurface $surface = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/my/progress'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($acting)) {
            $apiParams['acting'] = $acting;
        }
        if (!is_null($counts)) {
            $apiParams['counts'] = $counts;
        }
        $apiParams['kind'] = $kind;
        $apiParams['ref'] = $ref;
        $apiParams['state'] = $state;
        if ($step !== \Revenexx\Omitted::Value) {
            $apiParams['step'] = $step;
        }
        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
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
     * With a valid preview token a draft is answered too, to whoever holds the
     * token.
     *
     * @param string $key
     * @param ?HelpSurface $surface
     * @param ?string $lang
     * @param ?string $preview
     * @throws RevenexxException
     * @return array
     */
    public function helpMyTour(string $key, ?HelpSurface $surface = null, ?string $lang = null, ?string $preview = null): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [\rawurlencode(Client::simpleValue($key, false, false))],
            '/v1/help/my/tours/{key}'
        );

        $apiQuery = [];
        if (!is_null($surface)) {
            Client::appendQuery($apiQuery, 'surface', $surface, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($preview)) {
            Client::appendQuery($apiQuery, 'preview', $preview, 'form', true, false);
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
     * Every word has to be found. A hit in the title comes first. From two
     * characters, at most 20 hits, and only what the caller may read.
     *
     * @param ?HelpSurface $surface
     * @param ?string $lang
     * @param ?string $q
     * @throws RevenexxException
     * @return array
     */
    public function helpMySearch(?HelpSurface $surface = null, ?string $lang = null, ?string $q = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/search'
        );

        $apiQuery = [];
        if (!is_null($surface)) {
            Client::appendQuery($apiQuery, 'surface', $surface, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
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
