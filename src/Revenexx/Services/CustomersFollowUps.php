<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class CustomersFollowUps extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Changes who does a follow-up (`assignee`), when it is due (`due_at`) and
     * when it was done (`done_at`) — the address every Cockpit surface edits an
     * entry through. Send only what changes; `null` clears a field: a cleared
     * `done_at` reopens the follow-up, a cleared `due_at` makes it a plain entry
     * again. What was filed stays as filed: `contact_id`, `organization_id`,
     * `kind`, `name`, `subject`, `payload`, `actor` and `occurred_at` — and the
     * store's `id` and `created_at` — are accepted when sent back exactly as
     * stored (a form echoing the whole entry) and refused when they differ. Only
     * a follow-up — a task, or an entry that has a due date once this write
     * lands — can carry `done_at`. A write that changes something publishes
     * `contact_event.updated` with the entry as it stands, the fields that
     * changed and their values before; a write that changes nothing answers the
     * entry as it is and publishes nothing. A SALES USER needs
     * `revenexx.customers.activities.manage` and reaches only the people,
     * companies and entries of the organizations in their data scope for that
     * key, and the people they own (`owner_id` is their code) with their entries:
     * any other one is a 404, and nothing is written.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $assignee
     * @param string|\Revenexx\Omitted|null $doneAt
     * @param string|\Revenexx\Omitted|null $dueAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactEventsUpdate(string $id, string|\Revenexx\Omitted|null $assignee = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $doneAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dueAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact_events/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($assignee !== \Revenexx\Omitted::Value) {
            $apiParams['assignee'] = $assignee;
        }
        if ($doneAt !== \Revenexx\Omitted::Value) {
            $apiParams['done_at'] = $doneAt;
        }
        if ($dueAt !== \Revenexx\Omitted::Value) {
            $apiParams['due_at'] = $dueAt;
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
     * A follow-up — a task, or any entry with a due date — is done: `done_at`
     * is set and it leaves every list of open tasks. The entry stays on the
     * timeline as it was filed, and `contact_event.updated` is published with the
     * entry, `changed: ["done_at"]` and the value before. Done twice answers the
     * entry as it is and publishes nothing. A SALES USER needs
     * `revenexx.customers.activities.manage` and reaches only the people,
     * companies and entries of the organizations in their data scope for that
     * key, and the people they own (`owner_id` is their code) with their entries:
     * any other one is a 404, and nothing is written.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactEventsDone(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact_events/{id}/done'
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
