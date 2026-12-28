<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AudienceRuleWriteChannel;
use Revenexx\Enums\AudienceRuleWriteKind;
use Revenexx\Enums\AudienceRuleWriteMatchMode;
use Revenexx\Enums\AudienceRulePatchChannel;
use Revenexx\Enums\AudienceRulePatchKind;
use Revenexx\Enums\AudienceRulePatchMatchMode;

class AudiencesRules extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The rule rows of every active audience; filter `?audience_id=` for one
     * audience's tree.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $audienceId
     * @param ?string $parentId
     * @param ?string $kind
     * @param ?string $matchMode
     * @param ?string $negate
     * @param ?string $subject
     * @param ?string $field
     * @param ?string $operator
     * @param ?string $windowDays
     * @param ?string $channel
     * @param ?string $position
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRulesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $audienceId = null, ?string $parentId = null, ?string $kind = null, ?string $matchMode = null, ?string $negate = null, ?string $subject = null, ?string $field = null, ?string $operator = null, ?string $windowDays = null, ?string $channel = null, ?string $position = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/rules'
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
        if (!is_null($audienceId)) {
            Client::appendQuery($apiQuery, 'audience_id', $audienceId, 'form', true, false);
        }
        if (!is_null($parentId)) {
            Client::appendQuery($apiQuery, 'parent_id', $parentId, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($matchMode)) {
            Client::appendQuery($apiQuery, 'match_mode', $matchMode, 'form', true, false);
        }
        if (!is_null($negate)) {
            Client::appendQuery($apiQuery, 'negate', $negate, 'form', true, false);
        }
        if (!is_null($subject)) {
            Client::appendQuery($apiQuery, 'subject', $subject, 'form', true, false);
        }
        if (!is_null($field)) {
            Client::appendQuery($apiQuery, 'field', $field, 'form', true, false);
        }
        if (!is_null($operator)) {
            Client::appendQuery($apiQuery, 'operator', $operator, 'form', true, false);
        }
        if (!is_null($windowDays)) {
            Client::appendQuery($apiQuery, 'window_days', $windowDays, 'form', true, false);
        }
        if (!is_null($channel)) {
            Client::appendQuery($apiQuery, 'channel', $channel, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * Adds a group or a question to the rules of an active audience, inside the
     * group `parent_id` or at the top level. A group takes `match_mode`; a
     * question takes `subject` and `operator`, plus whatever else that subject
     * needs. Without `position` the rule goes last among its siblings. The
     * audience becomes due for a recompute, and its members change only when that
     * runs. A rule the vocabulary does not allow is refused with 400, a static
     * audience with 409 `static_audience`.
     *
     * @param string $audienceId
     * @param AudienceRuleWriteChannel|\Revenexx\Omitted|null $channel
     * @param string|\Revenexx\Omitted|null $field
     * @param ?AudienceRuleWriteKind $kind
     * @param AudienceRuleWriteMatchMode|\Revenexx\Omitted|null $matchMode
     * @param ?bool $negate
     * @param string|\Revenexx\Omitted|null $operator
     * @param string|\Revenexx\Omitted|null $parentId
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $subject
     * @param ?mixed $value
     * @param ?mixed $valueTo
     * @param int|\Revenexx\Omitted|null $windowDays
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRulesCreate(string $audienceId, AudienceRuleWriteChannel|\Revenexx\Omitted|null $channel = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $field = \Revenexx\Omitted::Value, ?AudienceRuleWriteKind $kind = null, AudienceRuleWriteMatchMode|\Revenexx\Omitted|null $matchMode = \Revenexx\Omitted::Value, ?bool $negate = null, string|\Revenexx\Omitted|null $operator = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, mixed $value = null, mixed $valueTo = null, int|\Revenexx\Omitted|null $windowDays = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/rules'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['audience_id'] = $audienceId;
        if ($channel !== \Revenexx\Omitted::Value) {
            $apiParams['channel'] = $channel;
        }
        if ($field !== \Revenexx\Omitted::Value) {
            $apiParams['field'] = $field;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($matchMode !== \Revenexx\Omitted::Value) {
            $apiParams['match_mode'] = $matchMode;
        }
        if (!is_null($negate)) {
            $apiParams['negate'] = $negate;
        }
        if ($operator !== \Revenexx\Omitted::Value) {
            $apiParams['operator'] = $operator;
        }
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
        }
        if (!is_null($value)) {
            $apiParams['value'] = $value;
        }
        if (!is_null($valueTo)) {
            $apiParams['value_to'] = $valueTo;
        }
        if ($windowDays !== \Revenexx\Omitted::Value) {
            $apiParams['window_days'] = $windowDays;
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
     * Deletes a rule for good; deleting a group also deletes the rules inside it.
     * The audience becomes due for a recompute, and its members stay as they are
     * until then. An unknown id answers 404, and a rule of an audience in the
     * trash is refused with 409 `in_trash`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRulesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/rules/{id}'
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
     * Returns one rule row, a group or a question, with its place in the tree
     * (`parent_id`, `position`) and `summary`, the rule as one German sentence.
     * An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRulesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/rules/{id}'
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
     * Changes the fields the body names, then checks the resulting rule as a
     * whole. So a new `subject` or `operator` may require clearing `field` or
     * `value` by sending null. A rule cannot move to another audience (400
     * `invalid_rule`). The audience becomes due for a recompute. A rule of an
     * audience in the trash is refused with 409 `in_trash`.
     *
     * @param string $id
     * @param ?string $audienceId
     * @param AudienceRulePatchChannel|\Revenexx\Omitted|null $channel
     * @param string|\Revenexx\Omitted|null $field
     * @param ?AudienceRulePatchKind $kind
     * @param AudienceRulePatchMatchMode|\Revenexx\Omitted|null $matchMode
     * @param ?bool $negate
     * @param string|\Revenexx\Omitted|null $operator
     * @param string|\Revenexx\Omitted|null $parentId
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $subject
     * @param ?mixed $value
     * @param ?mixed $valueTo
     * @param int|\Revenexx\Omitted|null $windowDays
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRulesUpdate(string $id, ?string $audienceId = null, AudienceRulePatchChannel|\Revenexx\Omitted|null $channel = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $field = \Revenexx\Omitted::Value, ?AudienceRulePatchKind $kind = null, AudienceRulePatchMatchMode|\Revenexx\Omitted|null $matchMode = \Revenexx\Omitted::Value, ?bool $negate = null, string|\Revenexx\Omitted|null $operator = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, mixed $value = null, mixed $valueTo = null, int|\Revenexx\Omitted|null $windowDays = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/rules/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($audienceId)) {
            $apiParams['audience_id'] = $audienceId;
        }
        if ($channel !== \Revenexx\Omitted::Value) {
            $apiParams['channel'] = $channel;
        }
        if ($field !== \Revenexx\Omitted::Value) {
            $apiParams['field'] = $field;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($matchMode !== \Revenexx\Omitted::Value) {
            $apiParams['match_mode'] = $matchMode;
        }
        if (!is_null($negate)) {
            $apiParams['negate'] = $negate;
        }
        if ($operator !== \Revenexx\Omitted::Value) {
            $apiParams['operator'] = $operator;
        }
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
        }
        if (!is_null($value)) {
            $apiParams['value'] = $value;
        }
        if (!is_null($valueTo)) {
            $apiParams['value_to'] = $valueTo;
        }
        if ($windowDays !== \Revenexx\Omitted::Value) {
            $apiParams['window_days'] = $windowDays;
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
}
