<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AudiencesRulesCreateChannel;
use Revenexx\Enums\AudiencesRulesCreateKind;
use Revenexx\Enums\MatchMode;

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
     * @param string $audienceId
     * @param ?AudiencesRulesCreateChannel $channel
     * @param ?string $field
     * @param ?AudiencesRulesCreateKind $kind
     * @param ?MatchMode $matchMode
     * @param ?bool $negate
     * @param ?string $operator
     * @param ?string $parentId
     * @param ?int $position
     * @param ?string $subject
     * @param ?mixed $value
     * @param ?mixed $valueTo
     * @param ?int $windowDays
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRulesCreate(string $audienceId, ?AudiencesRulesCreateChannel $channel = null, ?string $field = null, ?AudiencesRulesCreateKind $kind = null, ?MatchMode $matchMode = null, ?bool $negate = null, ?string $operator = null, ?string $parentId = null, ?int $position = null, ?string $subject = null, mixed $value = null, mixed $valueTo = null, ?int $windowDays = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/rules'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['audience_id'] = $audienceId;
        $apiParams['channel'] = $channel;
        $apiParams['field'] = $field;

        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        $apiParams['match_mode'] = $matchMode;

        if (!is_null($negate)) {
            $apiParams['negate'] = $negate;
        }
        $apiParams['operator'] = $operator;
        $apiParams['parent_id'] = $parentId;

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['subject'] = $subject;

        if (!is_null($value)) {
            $apiParams['value'] = $value;
        }

        if (!is_null($valueTo)) {
            $apiParams['value_to'] = $valueTo;
        }
        $apiParams['window_days'] = $windowDays;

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
     * @param string $id
     * @param ?string $audienceId
     * @param ?AudiencesRulesCreateChannel $channel
     * @param ?string $field
     * @param ?AudiencesRulesCreateKind $kind
     * @param ?MatchMode $matchMode
     * @param ?bool $negate
     * @param ?string $operator
     * @param ?string $parentId
     * @param ?int $position
     * @param ?string $subject
     * @param ?mixed $value
     * @param ?mixed $valueTo
     * @param ?int $windowDays
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesRulesUpdate(string $id, ?string $audienceId = null, ?AudiencesRulesCreateChannel $channel = null, ?string $field = null, ?AudiencesRulesCreateKind $kind = null, ?MatchMode $matchMode = null, ?bool $negate = null, ?string $operator = null, ?string $parentId = null, ?int $position = null, ?string $subject = null, mixed $value = null, mixed $valueTo = null, ?int $windowDays = null, ?string $idempotencyKey = null): array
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
        $apiParams['channel'] = $channel;
        $apiParams['field'] = $field;

        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        $apiParams['match_mode'] = $matchMode;

        if (!is_null($negate)) {
            $apiParams['negate'] = $negate;
        }
        $apiParams['operator'] = $operator;
        $apiParams['parent_id'] = $parentId;

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['subject'] = $subject;

        if (!is_null($value)) {
            $apiParams['value'] = $value;
        }

        if (!is_null($valueTo)) {
            $apiParams['value_to'] = $valueTo;
        }
        $apiParams['window_days'] = $windowDays;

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
