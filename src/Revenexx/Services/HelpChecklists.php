<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\HelpItemWriteDoneWhen;
use Revenexx\Enums\HelpItemChangeDoneWhen;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpStatus;
use Revenexx\Enums\HelpChecklistWriteSurface;
use Revenexx\Enums\HelpChecklistChangeSurface;

class HelpChecklists extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The merchant's items in every state.
     *
     * @param ?string $checklistId
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsItemsList(?string $checklistId = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/checklist-items'
        );

        $apiQuery = [];
        if (!is_null($checklistId)) {
            Client::appendQuery($apiQuery, 'checklist_id', $checklistId, 'form', true, false);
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
     * @param string $checklistId
     * @param ?array $title
     * @param ?HelpItemWriteDoneWhen $doneWhen
     * @param string|\Revenexx\Omitted|null $xpath
     * @param int|\Revenexx\Omitted|null $position
     * @param string|\Revenexx\Omitted|null $tourId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsItemsCreate(string $checklistId, ?array $title, ?HelpItemWriteDoneWhen $doneWhen = null, string|\Revenexx\Omitted|null $xpath = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $tourId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/checklist-items'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['checklist_id'] = $checklistId;
        if (!is_null($doneWhen)) {
            $apiParams['done_when'] = $doneWhen;
        }
        if ($xpath !== \Revenexx\Omitted::Value) {
            $apiParams['path'] = $xpath;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        $apiParams['title'] = $title;
        if ($tourId !== \Revenexx\Omitted::Value) {
            $apiParams['tour_id'] = $tourId;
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
    public function helpChecklistsItemsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/checklist-items/{id}'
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
     * One item as the merchant wrote it, in every language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsItemsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/checklist-items/{id}'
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
     * @param ?string $checklistId
     * @param ?HelpItemChangeDoneWhen $doneWhen
     * @param string|\Revenexx\Omitted|null $xpath
     * @param int|\Revenexx\Omitted|null $position
     * @param array|\Revenexx\Omitted|null $title
     * @param string|\Revenexx\Omitted|null $tourId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsItemsUpdate(string $id, ?string $checklistId = null, ?HelpItemChangeDoneWhen $doneWhen = null, string|\Revenexx\Omitted|null $xpath = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $position = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $tourId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/checklist-items/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($checklistId)) {
            $apiParams['checklist_id'] = $checklistId;
        }
        if (!is_null($doneWhen)) {
            $apiParams['done_when'] = $doneWhen;
        }
        if ($xpath !== \Revenexx\Omitted::Value) {
            $apiParams['path'] = $xpath;
        }
        if ($position !== \Revenexx\Omitted::Value) {
            $apiParams['position'] = $position;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
        }
        if ($tourId !== \Revenexx\Omitted::Value) {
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
     * The merchant's checklists in every state.
     *
     * @param ?HelpSurface $surface
     * @param ?HelpStatus $status
     * @param ?string $key
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsList(?HelpSurface $surface = null, ?HelpStatus $status = null, ?string $key = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/checklists'
        );

        $apiQuery = [];
        if (!is_null($surface)) {
            Client::appendQuery($apiQuery, 'surface', $surface, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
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
     * @param ?HelpChecklistWriteSurface $surface
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsCreate(string $key, ?array $title, ?HelpChecklistWriteSurface $surface = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/help/checklists'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['key'] = $key;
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
    public function helpChecklistsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/checklists/{id}'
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
     * One checklist as the merchant wrote it, in every language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/checklists/{id}'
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
     * @param ?string $key
     * @param ?HelpChecklistChangeSurface $surface
     * @param array|\Revenexx\Omitted|null $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsUpdate(string $id, ?string $key = null, ?HelpChecklistChangeSurface $surface = null, array|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/checklists/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($key)) {
            $apiParams['key'] = $key;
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
     * No longer shown.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsArchive(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/checklists/{id}/archive'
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
     * It takes over from the one that was live on the same surface.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function helpChecklistsPublish(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/help/checklists/{id}/publish'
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
