<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\VisitsTasksListOrder;
use Revenexx\Enums\VisitsTasksListState;
use Revenexx\Enums\VisitsTasksListSource;
use Revenexx\Enums\VisitsTasksCreateLinkKind;

class VisitsTasks extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The one task list: a sales user's own and those in the scope of their right
     * to read tasks; a Cockpit user all. `reassign=true` is the queue to
     * re-assign.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?VisitsTasksListOrder $order
     * @param ?string $assignee
     * @param ?VisitsTasksListState $state
     * @param ?string $organizationId
     * @param ?string $contactId
     * @param ?string $linkKind
     * @param ?string $linkId
     * @param ?VisitsTasksListSource $source
     * @param ?bool $reassign
     * @param ?string $contactEventId
     * @param ?string $dueBefore
     * @throws RevenexxException
     * @return array
     */
    public function visitsTasksList(?int $limit = null, ?int $offset = null, ?VisitsTasksListOrder $order = null, ?string $assignee = null, ?VisitsTasksListState $state = null, ?string $organizationId = null, ?string $contactId = null, ?string $linkKind = null, ?string $linkId = null, ?VisitsTasksListSource $source = null, ?bool $reassign = null, ?string $contactEventId = null, ?string $dueBefore = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/tasks'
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
        if (!is_null($assignee)) {
            Client::appendQuery($apiQuery, 'assignee', $assignee, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($linkKind)) {
            Client::appendQuery($apiQuery, 'link_kind', $linkKind, 'form', true, false);
        }
        if (!is_null($linkId)) {
            Client::appendQuery($apiQuery, 'link_id', $linkId, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($reassign)) {
            Client::appendQuery($apiQuery, 'reassign', $reassign, 'form', true, false);
        }
        if (!is_null($contactEventId)) {
            Client::appendQuery($apiQuery, 'contact_event_id', $contactEventId, 'form', true, false);
        }
        if (!is_null($dueBefore)) {
            Client::appendQuery($apiQuery, 'due_before', $dueBefore, 'form', true, false);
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
     * A task for oneself, or with the assign right for another person, who is
     * told. A task naming a contact files one plain line in the customer
     * timeline.
     *
     * @param string $title
     * @param ?string $assignee
     * @param ?string $clientId
     * @param ?string $contactId
     * @param ?string $contactName
     * @param ?string $dueAt
     * @param ?string $linkId
     * @param ?VisitsTasksCreateLinkKind $linkKind
     * @param ?string $note
     * @param ?string $organizationId
     * @param ?string $remindAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsTasksCreate(string $title, ?string $assignee = null, ?string $clientId = null, ?string $contactId = null, ?string $contactName = null, ?string $dueAt = null, ?string $linkId = null, ?VisitsTasksCreateLinkKind $linkKind = null, ?string $note = null, ?string $organizationId = null, ?string $remindAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/tasks'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['assignee'] = $assignee;
        $apiParams['client_id'] = $clientId;
        $apiParams['contact_id'] = $contactId;
        $apiParams['contact_name'] = $contactName;
        $apiParams['due_at'] = $dueAt;
        $apiParams['link_id'] = $linkId;
        $apiParams['link_kind'] = $linkKind;
        $apiParams['note'] = $note;
        $apiParams['organization_id'] = $organizationId;
        $apiParams['remind_at'] = $remindAt;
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
     * One task in reach.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function visitsTasksGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/tasks/{id}'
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
     * Changes title, note, dates or link, based on the version read. A done task
     * is refused with 409 task_done: done wins.
     *
     * @param string $id
     * @param ?string $assignee
     * @param ?string $clientId
     * @param ?string $contactId
     * @param ?string $contactName
     * @param ?string $dueAt
     * @param ?string $linkId
     * @param ?VisitsTasksCreateLinkKind $linkKind
     * @param ?string $note
     * @param ?string $organizationId
     * @param ?string $remindAt
     * @param ?string $title
     * @param ?int $version
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsTasksUpdate(string $id, ?string $assignee = null, ?string $clientId = null, ?string $contactId = null, ?string $contactName = null, ?string $dueAt = null, ?string $linkId = null, ?VisitsTasksCreateLinkKind $linkKind = null, ?string $note = null, ?string $organizationId = null, ?string $remindAt = null, ?string $title = null, ?int $version = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/tasks/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['assignee'] = $assignee;
        $apiParams['client_id'] = $clientId;
        $apiParams['contact_id'] = $contactId;
        $apiParams['contact_name'] = $contactName;
        $apiParams['due_at'] = $dueAt;
        $apiParams['link_id'] = $linkId;
        $apiParams['link_kind'] = $linkKind;
        $apiParams['note'] = $note;
        $apiParams['organization_id'] = $organizationId;
        $apiParams['remind_at'] = $remindAt;

        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }

        if (!is_null($version)) {
            $apiParams['version'] = $version;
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
     * Sets the assignee (a person reference; null sends it to the queue, Cockpit
     * users only). The new assignee is told unless they assigned it themselves.
     *
     * @param string $id
     * @param ?string $assignee
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsTasksAssign(string $id, ?string $assignee, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/tasks/{id}/assign'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['assignee'] = $assignee;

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
     * Idempotent; publishes task.done; ticks the timeline follow-up the task was
     * adopted from.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsTasksDone(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/tasks/{id}/done'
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
     * Open again, without a done time.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsTasksReopen(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/tasks/{id}/reopen'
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
