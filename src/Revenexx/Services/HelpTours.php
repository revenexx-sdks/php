<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\HelpStepWriteAdvance;
use Revenexx\Enums\HelpStepWritePlacement;
use Revenexx\Enums\HelpStepChangeAdvance;
use Revenexx\Enums\HelpStepChangePlacement;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpStatus;
use Revenexx\Enums\HelpAudience;
use Revenexx\Enums\HelpTourWriteAudience;
use Revenexx\Enums\HelpTourWriteSurface;
use Revenexx\Enums\HelpTourChangeAudience;
use Revenexx\Enums\HelpTourChangeSurface;

class HelpTours extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The merchant's steps in every state.
     *
     * @param ?string $tourId
     * @param ?string $anchor
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function helpToursStepsList(?string $tourId = null, ?string $anchor = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/steps'
        );

        $apiQuery = [];
        if (!is_null($tourId)) {
            Client::appendQuery($apiQuery, 'tour_id', $tourId, 'form', true, false);
        }
        if (!is_null($anchor)) {
            Client::appendQuery($apiQuery, 'anchor', $anchor, 'form', true, false);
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
     * Added at the end unless a position is given.
     *
     * @param string $anchor
     * @param ?array $title
     * @param string $tourId
     * @param ?HelpStepWriteAdvance $advance
     * @param array|\Revenexx\Omitted|null $body
     * @param string|\Revenexx\Omitted|null $xpath
     * @param ?HelpStepWritePlacement $placement
     * @param int|\Revenexx\Omitted|null $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpToursStepsCreate(string $anchor, ?array $title, string $tourId, ?HelpStepWriteAdvance $advance = null, array|\Revenexx\Omitted|null $body = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $xpath = \Revenexx\Omitted::Value, ?HelpStepWritePlacement $placement = null, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/steps'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($advance)) {
            $apiParams['advance'] = $advance;
        }
        $apiParams['anchor'] = $anchor;
        if ($body !== \Revenexx\Omitted::Value) {
            $apiParams['body'] = $body;
        }
        if ($xpath !== \Revenexx\Omitted::Value) {
            $apiParams['path'] = $xpath;
        }
        if (!is_null($placement)) {
            $apiParams['placement'] = $placement;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        $apiParams['tour_id'] = $tourId;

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
    public function helpToursStepsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/steps/{id}'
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
     * One step as the merchant wrote it, in every language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function helpToursStepsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/steps/{id}'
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
     * @param ?HelpStepChangeAdvance $advance
     * @param ?string $anchor
     * @param array|\Revenexx\Omitted|null $body
     * @param string|\Revenexx\Omitted|null $xpath
     * @param ?HelpStepChangePlacement $placement
     * @param int|\Revenexx\Omitted|null $position
     * @param array|\Revenexx\Omitted|null $title
     * @param ?string $tourId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpToursStepsUpdate(string $id, ?HelpStepChangeAdvance $advance = null, ?string $anchor = null, array|\Revenexx\Omitted|null $body = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $xpath = \Revenexx\Omitted::Value, ?HelpStepChangePlacement $placement = null, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, ?string $tourId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/steps/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($advance)) {
            $apiParams['advance'] = $advance;
        }
        if (!is_null($anchor)) {
            $apiParams['anchor'] = $anchor;
        }
        if ($body !== \Revenexx\Omitted::Value) {
            $apiParams['body'] = $body;
        }
        if ($xpath !== \Revenexx\Omitted::Value) {
            $apiParams['path'] = $xpath;
        }
        if (!is_null($placement)) {
            $apiParams['placement'] = $placement;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
        }
        if (!is_null($tourId)) {
            $apiParams['tour_id'] = $tourId;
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
     * The merchant's tours in every state.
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
    public function helpToursList(?HelpSurface $surface = null, ?HelpStatus $status = null, ?HelpAudience $audience = null, ?string $key = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/tours'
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
     * @param ?HelpTourWriteAudience $audience
     * @param int|\Revenexx\Omitted|null $durationSeconds
     * @param array|\Revenexx\Omitted|null $pages
     * @param int|\Revenexx\Omitted|null $position
     * @param string|\Revenexx\Omitted|null $startPath
     * @param array|\Revenexx\Omitted|null $summary
     * @param ?HelpTourWriteSurface $surface
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpToursCreate(string $key, ?array $title, ?HelpTourWriteAudience $audience = null, int|\Revenexx\Omitted|null $durationSeconds = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $pages = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $startPath = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $summary = \Revenexx\Omitted::Value, ?HelpTourWriteSurface $surface = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/tours'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($audience)) {
            $apiParams['audience'] = $audience;
        }
        if ($durationSeconds !== \Revenexx\Omitted::Value) {
            $apiParams['duration_seconds'] = $durationSeconds;
        }
        $apiParams['key'] = $key;
        if ($pages !== \Revenexx\Omitted::Value) {
            $apiParams['pages'] = $pages;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($startPath !== \Revenexx\Omitted::Value) {
            $apiParams['start_path'] = $startPath;
        }
        if ($summary !== \Revenexx\Omitted::Value) {
            $apiParams['summary'] = $summary;
        }
        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
        }
        $apiParams['title'] = $title;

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
    public function helpToursDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/tours/{id}'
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
     * One tour as the merchant wrote it, in every language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function helpToursGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/tours/{id}'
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
     * @param ?HelpTourChangeAudience $audience
     * @param int|\Revenexx\Omitted|null $durationSeconds
     * @param ?string $key
     * @param array|\Revenexx\Omitted|null $pages
     * @param int|\Revenexx\Omitted|null $position
     * @param string|\Revenexx\Omitted|null $startPath
     * @param array|\Revenexx\Omitted|null $summary
     * @param ?HelpTourChangeSurface $surface
     * @param array|\Revenexx\Omitted|null $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpToursUpdate(string $id, ?HelpTourChangeAudience $audience = null, int|\Revenexx\Omitted|null $durationSeconds = \Revenexx\Omitted::Value, ?string $key = null, array|\Revenexx\Omitted|null $pages = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $startPath = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $summary = \Revenexx\Omitted::Value, ?HelpTourChangeSurface $surface = null, array|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/tours/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($audience)) {
            $apiParams['audience'] = $audience;
        }
        if ($durationSeconds !== \Revenexx\Omitted::Value) {
            $apiParams['duration_seconds'] = $durationSeconds;
        }
        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        if ($pages !== \Revenexx\Omitted::Value) {
            $apiParams['pages'] = $pages;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($startPath !== \Revenexx\Omitted::Value) {
            $apiParams['start_path'] = $startPath;
        }
        if ($summary !== \Revenexx\Omitted::Value) {
            $apiParams['summary'] = $summary;
        }
        if (!is_null($surface)) {
            $apiParams['surface'] = $surface;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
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
     * No longer offered; links to it start nothing.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpToursArchive(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/tours/{id}/archive'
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
     * How many people started, completed and left it, and at which step. Counted
     * from the progress still kept; never names a person.
     *
     * @param string $id
     * @param ?string $lang
     * @throws RevenexxException
     * @return array
     */
    public function helpToursFigures(string $id, ?string $lang = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/tours/{id}/figures'
        );

        $apiQuery = [];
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
     * Answers an address of the shop or the Sales Portal that shows the tour as
     * it stands, for 24 hours. A preview stores no progress.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpToursPreview(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/tours/{id}/preview'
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
     * Goes live only when its check passes.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpToursPublish(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/tours/{id}/publish'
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
     * A start page, at least one step, a text in every step and no anchor known
     * to be missing. Missing translations and unchecked anchors are warnings.
     *
     * @param string $id
     * @param ?string $lang
     * @throws RevenexxException
     * @return array
     */
    public function helpToursReadiness(string $id, ?string $lang = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/tours/{id}/readiness'
        );

        $apiQuery = [];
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
}
