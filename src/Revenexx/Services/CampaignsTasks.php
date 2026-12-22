<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class CampaignsTasks extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The active members of the tenant's Cockpit team — the people who sign in
     * to its Cockpit, not the shop's buyers or sales reps — sorted by name; a
     * member without a name is named by the user id and listed last. Read through
     * the gateway's team read, which needs this app's `identity: team` grant
     * consented to by the tenant. What the assignee picker of a task offers.
     *
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTasksAssignees(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/assignees'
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
     * List campaign tasks
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $campaignId
     * @param ?string $title
     * @param ?string $notes
     * @param ?string $assignee
     * @param ?string $assigneeUserId
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTasksList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $campaignId = null, ?string $title = null, ?string $notes = null, ?string $assignee = null, ?string $assigneeUserId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/tasks'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($campaignId)) {
            Client::appendQuery($apiQuery, 'campaign_id', $campaignId, 'form', true, false);
        }
        if (!is_null($title)) {
            Client::appendQuery($apiQuery, 'title', $title, 'form', true, false);
        }
        if (!is_null($notes)) {
            Client::appendQuery($apiQuery, 'notes', $notes, 'form', true, false);
        }
        if (!is_null($assignee)) {
            Client::appendQuery($apiQuery, 'assignee', $assignee, 'form', true, false);
        }
        if (!is_null($assigneeUserId)) {
            Client::appendQuery($apiQuery, 'assignee_user_id', $assigneeUserId, 'form', true, false);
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
     * @param string $campaignId
     * @param string $title
     * @param string|\Revenexx\Omitted|null $assignee
     * @param string|\Revenexx\Omitted|null $assigneeUserId
     * @param string|\Revenexx\Omitted|null $doneAt
     * @param string|\Revenexx\Omitted|null $dueAt
     * @param string|\Revenexx\Omitted|null $notes
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTasksCreate(string $campaignId, string $title, string|\Revenexx\Omitted|null $assignee = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $assigneeUserId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $doneAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dueAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $notes = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/tasks'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($assignee !== \Revenexx\Omitted::Value) {
            $apiParams['assignee'] = $assignee;
        }
        if ($assigneeUserId !== \Revenexx\Omitted::Value) {
            $apiParams['assignee_user_id'] = $assigneeUserId;
        }
        $apiParams['campaign_id'] = $campaignId;
        if ($doneAt !== \Revenexx\Omitted::Value) {
            $apiParams['done_at'] = $doneAt;
        }
        if ($dueAt !== \Revenexx\Omitted::Value) {
            $apiParams['due_at'] = $dueAt;
        }
        if ($notes !== \Revenexx\Omitted::Value) {
            $apiParams['notes'] = $notes;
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
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTasksDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/tasks/{id}'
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
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTasksGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/tasks/{id}'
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
     * @param string $id
     * @param string|\Revenexx\Omitted|null $assignee
     * @param string|\Revenexx\Omitted|null $assigneeUserId
     * @param ?string $campaignId
     * @param string|\Revenexx\Omitted|null $doneAt
     * @param string|\Revenexx\Omitted|null $dueAt
     * @param string|\Revenexx\Omitted|null $notes
     * @param ?string $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTasksUpdate(string $id, string|\Revenexx\Omitted|null $assignee = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $assigneeUserId = \Revenexx\Omitted::Value, ?string $campaignId = null, string|\Revenexx\Omitted|null $doneAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dueAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $notes = \Revenexx\Omitted::Value, ?string $title = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/tasks/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($assignee !== \Revenexx\Omitted::Value) {
            $apiParams['assignee'] = $assignee;
        }
        if ($assigneeUserId !== \Revenexx\Omitted::Value) {
            $apiParams['assignee_user_id'] = $assigneeUserId;
        }
        if (!is_null($campaignId)) {
            $apiParams['campaign_id'] = $campaignId;
        }
        if ($doneAt !== \Revenexx\Omitted::Value) {
            $apiParams['done_at'] = $doneAt;
        }
        if ($dueAt !== \Revenexx\Omitted::Value) {
            $apiParams['due_at'] = $dueAt;
        }
        if ($notes !== \Revenexx\Omitted::Value) {
            $apiParams['notes'] = $notes;
        }
        if (!is_null($title)) {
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
     * Stamps done_at now. A task already done keeps its first stamp.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTasksComplete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/tasks/{id}/complete'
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
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsTasksReopen(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/tasks/{id}/reopen'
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
