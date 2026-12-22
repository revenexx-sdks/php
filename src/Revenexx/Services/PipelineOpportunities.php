<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PipelineOpportunitiesListOrder;
use Revenexx\Enums\PipelineOpportunitiesListStatus;
use Revenexx\Enums\PipelineOpportunitiesListQueue;

class PipelineOpportunities extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The opportunities the caller reaches: a sales user those they own and those
     * of customers in the scope of their read right; a Cockpit user all. Queues:
     * open, closing_this_month, overdue, stuck, needs_attention, unassigned,
     * owner_inactive, won, lost, trash (trash needs the delete right).
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?PipelineOpportunitiesListOrder $order
     * @param ?string $pipelineId
     * @param ?string $stageId
     * @param ?PipelineOpportunitiesListStatus $status
     * @param ?string $owner
     * @param ?string $organizationId
     * @param ?string $contactId
     * @param ?PipelineOpportunitiesListQueue $queue
     * @param ?string $closeFrom
     * @param ?string $closeTo
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesList(?int $limit = null, ?int $offset = null, ?PipelineOpportunitiesListOrder $order = null, ?string $pipelineId = null, ?string $stageId = null, ?PipelineOpportunitiesListStatus $status = null, ?string $owner = null, ?string $organizationId = null, ?string $contactId = null, ?PipelineOpportunitiesListQueue $queue = null, ?string $closeFrom = null, ?string $closeTo = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/opportunities'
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
        if (!is_null($pipelineId)) {
            Client::appendQuery($apiQuery, 'pipeline_id', $pipelineId, 'form', true, false);
        }
        if (!is_null($stageId)) {
            Client::appendQuery($apiQuery, 'stage_id', $stageId, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($owner)) {
            Client::appendQuery($apiQuery, 'owner', $owner, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($queue)) {
            Client::appendQuery($apiQuery, 'queue', $queue, 'form', true, false);
        }
        if (!is_null($closeFrom)) {
            Client::appendQuery($apiQuery, 'close_from', $closeFrom, 'form', true, false);
        }
        if (!is_null($closeTo)) {
            Client::appendQuery($apiQuery, 'close_to', $closeTo, 'form', true, false);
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
     * Creates an open opportunity for a customer in the caller's scope, or for a
     * person. The caller owns it; naming another owner needs the assign right.
     * The probability is the stage's. With client_id, a repeat by the same person
     * answers the existing opportunity with 200. Files one line in the customer's
     * timeline and moves the person's funnel stage to opportunity, never
     * backwards.
     *
     * @param string $title
     * @param string|\Revenexx\Omitted|null $clientId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $currency
     * @param float|\Revenexx\Omitted|null $estimate
     * @param string|\Revenexx\Omitted|null $expectedCloseOn
     * @param string|\Revenexx\Omitted|null $nextStep
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $owner
     * @param string|\Revenexx\Omitted|null $ownerName
     * @param string|\Revenexx\Omitted|null $pipelineId
     * @param string|\Revenexx\Omitted|null $source
     * @param string|\Revenexx\Omitted|null $stageId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesCreate(string $title, string|\Revenexx\Omitted|null $clientId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $estimate = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $expectedCloseOn = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $nextStep = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $owner = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $ownerName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $pipelineId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $source = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $stageId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/opportunities'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($clientId !== \Revenexx\Omitted::Value) {
            $apiParams['client_id'] = $clientId;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($estimate !== \Revenexx\Omitted::Value) {
            $apiParams['estimate'] = $estimate;
        }
        if ($expectedCloseOn !== \Revenexx\Omitted::Value) {
            $apiParams['expected_close_on'] = $expectedCloseOn;
        }
        if ($nextStep !== \Revenexx\Omitted::Value) {
            $apiParams['next_step'] = $nextStep;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($owner !== \Revenexx\Omitted::Value) {
            $apiParams['owner'] = $owner;
        }
        if ($ownerName !== \Revenexx\Omitted::Value) {
            $apiParams['owner_name'] = $ownerName;
        }
        if ($pipelineId !== \Revenexx\Omitted::Value) {
            $apiParams['pipeline_id'] = $pipelineId;
        }
        if ($source !== \Revenexx\Omitted::Value) {
            $apiParams['source'] = $source;
        }
        if ($stageId !== \Revenexx\Omitted::Value) {
            $apiParams['stage_id'] = $stageId;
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
     * Moves it to the trash: it leaves every list, board and figure, and can be
     * restored.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}'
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
     * One opportunity in reach with its interests and linked quotes; outside the
     * scope it does not exist (404).
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}'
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
     * Changes the title, estimate, currency, expected close date, next step or
     * source, based on a version. A won or lost opportunity changes only its next
     * step. The probability, the owner and the stage change elsewhere.
     *
     * @param string $id
     * @param ?int $baseVersion
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $currency
     * @param float|\Revenexx\Omitted|null $estimate
     * @param string|\Revenexx\Omitted|null $expectedCloseOn
     * @param string|\Revenexx\Omitted|null $nextStep
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $pipelineId
     * @param string|\Revenexx\Omitted|null $source
     * @param string|\Revenexx\Omitted|null $stageId
     * @param ?string $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesUpdate(string $id, ?int $baseVersion = null, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $estimate = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $expectedCloseOn = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $nextStep = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $pipelineId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $source = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $stageId = \Revenexx\Omitted::Value, ?string $title = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseVersion)) {
            $apiParams['base_version'] = $baseVersion;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($estimate !== \Revenexx\Omitted::Value) {
            $apiParams['estimate'] = $estimate;
        }
        if ($expectedCloseOn !== \Revenexx\Omitted::Value) {
            $apiParams['expected_close_on'] = $expectedCloseOn;
        }
        if ($nextStep !== \Revenexx\Omitted::Value) {
            $apiParams['next_step'] = $nextStep;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($pipelineId !== \Revenexx\Omitted::Value) {
            $apiParams['pipeline_id'] = $pipelineId;
        }
        if ($source !== \Revenexx\Omitted::Value) {
            $apiParams['source'] = $source;
        }
        if ($stageId !== \Revenexx\Omitted::Value) {
            $apiParams['stage_id'] = $stageId;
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
     * Sets the owner (or null for nobody), takes it out of the queue owner
     * inactive and tells the new owner when somebody else gave it. Publishes
     * opportunity.owner_changed.
     *
     * @param string $id
     * @param ?string $owner
     * @param ?int $baseVersion
     * @param string|\Revenexx\Omitted|null $ownerName
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesAssign(string $id, ?string $owner, ?int $baseVersion = null, string|\Revenexx\Omitted|null $ownerName = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/assign'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseVersion)) {
            $apiParams['base_version'] = $baseVersion;
        }
        $apiParams['owner'] = $owner;
        if ($ownerName !== \Revenexx\Omitted::Value) {
            $apiParams['owner_name'] = $ownerName;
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
     * Every stage entered, in time order: from, to, when, who or automation, why,
     * the value, currency and probability at entry, and the days in the stage.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesHistory(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/history'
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
     * The unpriced list of products or categories with a quantity, and the
     * opportunity's version to save it against.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesInterests(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/interests'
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
     * Replaces the list (at most 100): each names a product or a category with a
     * positive quantity, never a price. The list never changes the value.
     *
     * @param string $id
     * @param array $items
     * @param ?int $baseVersion
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesInterestsSave(string $id, array $items, ?int $baseVersion = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/interests'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseVersion)) {
            $apiParams['base_version'] = $baseVersion;
        }
        $apiParams['items'] = $items;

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
     * Puts it in its pipeline's lost stage with a reason from the list (required
     * while the tenant asks for one) and a note. A lost one is answered
     * unchanged.
     *
     * @param string $id
     * @param ?int $baseVersion
     * @param string|\Revenexx\Omitted|null $lostNote
     * @param string|\Revenexx\Omitted|null $lostReason
     * @param ?string $stageId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesLose(string $id, ?int $baseVersion = null, string|\Revenexx\Omitted|null $lostNote = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $lostReason = \Revenexx\Omitted::Value, ?string $stageId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/lose'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseVersion)) {
            $apiParams['base_version'] = $baseVersion;
        }
        if ($lostNote !== \Revenexx\Omitted::Value) {
            $apiParams['lost_note'] = $lostNote;
        }
        if ($lostReason !== \Revenexx\Omitted::Value) {
            $apiParams['lost_reason'] = $lostReason;
        }
        if (!is_null($stageId)) {
            $apiParams['stage_id'] = $stageId;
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
     * Moves an open opportunity between open stages, forward or back, also into
     * another pipeline (cause pipeline_changed). A move never closes: won and
     * lost go through win and lose. A move to the stage it stands in changes
     * nothing.
     *
     * @param string $id
     * @param string $stageId
     * @param ?int $baseVersion
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesMove(string $id, string $stageId, ?int $baseVersion = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/move'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseVersion)) {
            $apiParams['base_version'] = $baseVersion;
        }
        $apiParams['stage_id'] = $stageId;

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
     * The linked quotes with their number, status, total under the pipeline's
     * value basis, currency, validity and which is primary.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesQuotes(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/quotes'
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
     * Links a quote of the same customer (or, for a person alone, the same
     * person) that the caller can read. A quote belongs to at most one
     * opportunity. The first link is primary. Clears the flag quote_ended.
     *
     * @param string $id
     * @param string $quoteId
     * @param ?int $baseVersion
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesQuoteLink(string $id, string $quoteId, ?int $baseVersion = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/quotes'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseVersion)) {
            $apiParams['base_version'] = $baseVersion;
        }
        $apiParams['quote_id'] = $quoteId;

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
     * Removes the link. Unlinking the primary quote makes the most recently sent
     * open one primary; with no quote left the value is the estimate.
     *
     * @param string $id
     * @param string $quoteId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesQuoteUnlink(string $id, string $quoteId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{quote_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($quoteId, false, false))],
            '/v1/pipeline/opportunities/{id}/quotes/{quote_id}'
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
     * Makes the linked quote primary; the value follows it.
     *
     * @param string $id
     * @param string $quoteId
     * @param ?int $baseVersion
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesQuotePrimary(string $id, string $quoteId, ?int $baseVersion = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{quote_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($quoteId, false, false))],
            '/v1/pipeline/opportunities/{id}/quotes/{quote_id}/primary'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseVersion)) {
            $apiParams['base_version'] = $baseVersion;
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
     * Opens it again in the stage it was closed from, or in the open stage named.
     * An open one is answered unchanged.
     *
     * @param string $id
     * @param ?int $baseVersion
     * @param string|\Revenexx\Omitted|null $stageId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesReopen(string $id, ?int $baseVersion = null, string|\Revenexx\Omitted|null $stageId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/reopen'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseVersion)) {
            $apiParams['base_version'] = $baseVersion;
        }
        if ($stageId !== \Revenexx\Omitted::Value) {
            $apiParams['stage_id'] = $stageId;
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
     * Brings it back into its stage with its history, interests and linked
     * quotes.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/restore'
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
     * Puts it in its pipeline's won stage, whatever the won rule, with the cause
     * manual. A won one is answered unchanged. Files a timeline line, moves the
     * person's funnel stage to customer, publishes opportunity.won.
     *
     * @param string $id
     * @param ?int $baseVersion
     * @param ?string $stageId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineOpportunitiesWin(string $id, ?int $baseVersion = null, ?string $stageId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/opportunities/{id}/win'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($baseVersion)) {
            $apiParams['base_version'] = $baseVersion;
        }
        if (!is_null($stageId)) {
            $apiParams['stage_id'] = $stageId;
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
