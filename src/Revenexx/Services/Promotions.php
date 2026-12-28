<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PromotionBundleWriteAllocation;
use Revenexx\Enums\PromotionBundlePatchAllocation;
use Revenexx\Enums\PromotionConditionWriteKind;
use Revenexx\Enums\PromotionConditionWriteMatchMode;
use Revenexx\Enums\ConditionValidateRequestKind;
use Revenexx\Enums\ConditionValidateRequestMatchMode;
use Revenexx\Enums\PromotionConditionPatchKind;
use Revenexx\Enums\PromotionConditionPatchMatchMode;
use Revenexx\Enums\PromotionEffectWriteKind;
use Revenexx\Enums\PromotionEffectWriteTargetScope;
use Revenexx\Enums\PromotionEffectWriteUnitChoice;
use Revenexx\Enums\PromotionEffectWriteValueType;
use Revenexx\Enums\PromotionEffectPatchKind;
use Revenexx\Enums\PromotionEffectPatchTargetScope;
use Revenexx\Enums\PromotionEffectPatchUnitChoice;
use Revenexx\Enums\PromotionEffectPatchValueType;
use Revenexx\Enums\StackingGroupWriteMode;
use Revenexx\Enums\StackingGroupPatchMode;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\PromotionWriteConditionMatch;
use Revenexx\Enums\PromotionWriteReach;
use Revenexx\Enums\PromotionWriteRecurrenceKind;
use Revenexx\Enums\PromotionWriteReturnBehaviour;
use Revenexx\Enums\PromotionWriteStatus;
use Revenexx\Enums\PromotionPatchConditionMatch;
use Revenexx\Enums\PromotionPatchReach;
use Revenexx\Enums\PromotionPatchRecurrenceKind;
use Revenexx\Enums\PromotionPatchReturnBehaviour;
use Revenexx\Enums\PromotionPatchStatus;
use Revenexx\Enums\PromotionCopyRequestParts;
use Revenexx\Enums\PromotionEndRequestWhen;
use Revenexx\Enums\Lang;

class Promotions extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The offers that count items rather than money: buy three pay two, the
     * cheapest of any four free, a packet of coffee with every machine. A bundle
     * forms from the units a cart holds and repeats up to a cap.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $promotionId
     * @param ?string $name
     * @param ?string $unitsRequired
     * @param ?string $maxPerCart
     * @param ?string $allocation
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBundlesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $promotionId = null, ?string $name = null, ?string $unitsRequired = null, ?string $maxPerCart = null, ?string $allocation = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/bundles'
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
        if (!is_null($promotionId)) {
            Client::appendQuery($apiQuery, 'promotion_id', $promotionId, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($unitsRequired)) {
            Client::appendQuery($apiQuery, 'units_required', $unitsRequired, 'form', true, false);
        }
        if (!is_null($maxPerCart)) {
            Client::appendQuery($apiQuery, 'max_per_cart', $maxPerCart, 'form', true, false);
        }
        if (!is_null($allocation)) {
            Client::appendQuery($apiQuery, 'allocation', $allocation, 'form', true, false);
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
     * Adds a bundle to a promotion. It discounts through an effect of kind
     * `bundle` that names it. `units_required` is 2 unless the body says
     * otherwise. A `promotion_id` that names no promotion is refused with 400
     * `foreign_key_violation`.
     *
     * @param string $name
     * @param string $promotionId
     * @param PromotionBundleWriteAllocation|\Revenexx\Omitted|null $allocation
     * @param int|\Revenexx\Omitted|null $maxPerCart
     * @param ?mixed $selectors
     * @param ?int $unitsRequired
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBundlesCreate(string $name, string $promotionId, PromotionBundleWriteAllocation|\Revenexx\Omitted|null $allocation = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $maxPerCart = \Revenexx\Omitted::Value, mixed $selectors = null, ?int $unitsRequired = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/bundles'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($allocation !== \Revenexx\Omitted::Value) {
            $apiParams['allocation'] = $allocation;
        }
        if ($maxPerCart !== \Revenexx\Omitted::Value) {
            $apiParams['max_per_cart'] = $maxPerCart;
        }
        $apiParams['name'] = $name;
        $apiParams['promotion_id'] = $promotionId;
        if (!is_null($selectors)) {
            $apiParams['selectors'] = $selectors;
        }
        if (!is_null($unitsRequired)) {
            $apiParams['units_required'] = $unitsRequired;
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
     * Removes the bundle for good, together with the effects that name it. An
     * unknown id answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBundlesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/bundles/{id}'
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
     * Returns one bundle with its selectors and limits. An unknown id answers
     * 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBundlesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/bundles/{id}'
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
     * Changes the fields the body names and leaves the rest as they are. An empty
     * body is refused with 400 `empty_update`, and an unknown id answers 404.
     *
     * @param string $id
     * @param PromotionBundlePatchAllocation|\Revenexx\Omitted|null $allocation
     * @param int|\Revenexx\Omitted|null $maxPerCart
     * @param ?string $name
     * @param ?string $promotionId
     * @param ?mixed $selectors
     * @param ?int $unitsRequired
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBundlesUpdate(string $id, PromotionBundlePatchAllocation|\Revenexx\Omitted|null $allocation = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $maxPerCart = \Revenexx\Omitted::Value, ?string $name = null, ?string $promotionId = null, mixed $selectors = null, ?int $unitsRequired = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/bundles/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($allocation !== \Revenexx\Omitted::Value) {
            $apiParams['allocation'] = $allocation;
        }
        if ($maxPerCart !== \Revenexx\Omitted::Value) {
            $apiParams['max_per_cart'] = $maxPerCart;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($promotionId)) {
            $apiParams['promotion_id'] = $promotionId;
        }
        if (!is_null($selectors)) {
            $apiParams['selectors'] = $selectors;
        }
        if (!is_null($unitsRequired)) {
            $apiParams['units_required'] = $unitsRequired;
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
     * The tree that decides which purchases a promotion catches. A row is either
     * a group, which says whether all or any of what it holds must hold, or a
     * question, which asks one thing from a closed vocabulary. Read the assembled
     * tree at GET /promotions/promotions/{id}/conditions.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $promotionId
     * @param ?string $parentId
     * @param ?string $kind
     * @param ?string $matchMode
     * @param ?string $negate
     * @param ?string $subject
     * @param ?string $comparison
     * @param ?string $rightSubject
     * @param ?string $summary
     * @param ?string $position
     * @throws RevenexxException
     * @return array
     */
    public function promotionsConditionsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $promotionId = null, ?string $parentId = null, ?string $kind = null, ?string $matchMode = null, ?string $negate = null, ?string $subject = null, ?string $comparison = null, ?string $rightSubject = null, ?string $summary = null, ?string $position = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/conditions'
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
        if (!is_null($promotionId)) {
            Client::appendQuery($apiQuery, 'promotion_id', $promotionId, 'form', true, false);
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
        if (!is_null($comparison)) {
            Client::appendQuery($apiQuery, 'comparison', $comparison, 'form', true, false);
        }
        if (!is_null($rightSubject)) {
            Client::appendQuery($apiQuery, 'right_subject', $rightSubject, 'form', true, false);
        }
        if (!is_null($summary)) {
            Client::appendQuery($apiQuery, 'summary', $summary, 'form', true, false);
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
     * Adds a group or a question to the condition tree of a promotion and
     * rewrites the summary texts. A question with an unknown `subject` or
     * `comparison`, a `between` without both values, or a place deeper than the
     * tenant allows is refused with 400. For `in` and `not_in` a comma, semicolon
     * or line separated string is stored as a list, and numeric text for a number
     * comparison is stored as a number. The `summary` fields are written by the
     * app.
     *
     * @param string $promotionId
     * @param float|\Revenexx\Omitted|null $addend
     * @param ?mixed $compareValue
     * @param ?mixed $compareValueTo
     * @param string|\Revenexx\Omitted|null $comparison
     * @param float|\Revenexx\Omitted|null $factor
     * @param ?PromotionConditionWriteKind $kind
     * @param PromotionConditionWriteMatchMode|\Revenexx\Omitted|null $matchMode
     * @param ?bool $negate
     * @param string|\Revenexx\Omitted|null $parentId
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $rightSubject
     * @param string|\Revenexx\Omitted|null $subject
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsConditionsCreate(string $promotionId, float|\Revenexx\Omitted|null $addend = \Revenexx\Omitted::Value, mixed $compareValue = null, mixed $compareValueTo = null, string|\Revenexx\Omitted|null $comparison = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $factor = \Revenexx\Omitted::Value, ?PromotionConditionWriteKind $kind = null, PromotionConditionWriteMatchMode|\Revenexx\Omitted|null $matchMode = \Revenexx\Omitted::Value, ?bool $negate = null, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, ?int $position = null, string|\Revenexx\Omitted|null $rightSubject = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/conditions'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($addend !== \Revenexx\Omitted::Value) {
            $apiParams['addend'] = $addend;
        }
        if (!is_null($compareValue)) {
            $apiParams['compare_value'] = $compareValue;
        }
        if (!is_null($compareValueTo)) {
            $apiParams['compare_value_to'] = $compareValueTo;
        }
        if ($comparison !== \Revenexx\Omitted::Value) {
            $apiParams['comparison'] = $comparison;
        }
        if ($factor !== \Revenexx\Omitted::Value) {
            $apiParams['factor'] = $factor;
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
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['promotion_id'] = $promotionId;
        if ($rightSubject !== \Revenexx\Omitted::Value) {
            $apiParams['right_subject'] = $rightSubject;
        }
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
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
     * What an editor calls while a merchant is still typing, so an unknown
     * subject or a comparison that needs a second value is caught in the form
     * rather than on save.
     *
     * @param ?mixed $compareValue
     * @param ?mixed $compareValueTo
     * @param string|\Revenexx\Omitted|null $comparison
     * @param ?int $depth
     * @param ?ConditionValidateRequestKind $kind
     * @param ConditionValidateRequestMatchMode|\Revenexx\Omitted|null $matchMode
     * @param string|\Revenexx\Omitted|null $rightSubject
     * @param string|\Revenexx\Omitted|null $subject
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsConditionsValidate(mixed $compareValue = null, mixed $compareValueTo = null, string|\Revenexx\Omitted|null $comparison = \Revenexx\Omitted::Value, ?int $depth = null, ?ConditionValidateRequestKind $kind = null, ConditionValidateRequestMatchMode|\Revenexx\Omitted|null $matchMode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $rightSubject = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/conditions/validate'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($compareValue)) {
            $apiParams['compare_value'] = $compareValue;
        }
        if (!is_null($compareValueTo)) {
            $apiParams['compare_value_to'] = $compareValueTo;
        }
        if ($comparison !== \Revenexx\Omitted::Value) {
            $apiParams['comparison'] = $comparison;
        }
        if (!is_null($depth)) {
            $apiParams['depth'] = $depth;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($matchMode !== \Revenexx\Omitted::Value) {
            $apiParams['match_mode'] = $matchMode;
        }
        if ($rightSubject !== \Revenexx\Omitted::Value) {
            $apiParams['right_subject'] = $rightSubject;
        }
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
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
     * Removes the condition for good. Deleting a group also deletes everything
     * inside it. The summary texts of the promotion are written again. An unknown
     * id answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsConditionsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/conditions/{id}'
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
     * Returns one row of a condition tree, either a group or a question, with its
     * sentence in `summary`. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsConditionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/conditions/{id}'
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
     * Changes the fields the body names. The resulting row is checked and
     * normalised as on create, and its sentence and the summary texts of the
     * promotion are written again. An unknown id answers 404.
     *
     * @param string $id
     * @param float|\Revenexx\Omitted|null $addend
     * @param ?mixed $compareValue
     * @param ?mixed $compareValueTo
     * @param string|\Revenexx\Omitted|null $comparison
     * @param float|\Revenexx\Omitted|null $factor
     * @param ?PromotionConditionPatchKind $kind
     * @param PromotionConditionPatchMatchMode|\Revenexx\Omitted|null $matchMode
     * @param ?bool $negate
     * @param string|\Revenexx\Omitted|null $parentId
     * @param ?int $position
     * @param ?string $promotionId
     * @param string|\Revenexx\Omitted|null $rightSubject
     * @param string|\Revenexx\Omitted|null $subject
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsConditionsUpdate(string $id, float|\Revenexx\Omitted|null $addend = \Revenexx\Omitted::Value, mixed $compareValue = null, mixed $compareValueTo = null, string|\Revenexx\Omitted|null $comparison = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $factor = \Revenexx\Omitted::Value, ?PromotionConditionPatchKind $kind = null, PromotionConditionPatchMatchMode|\Revenexx\Omitted|null $matchMode = \Revenexx\Omitted::Value, ?bool $negate = null, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, ?int $position = null, ?string $promotionId = null, string|\Revenexx\Omitted|null $rightSubject = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/conditions/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($addend !== \Revenexx\Omitted::Value) {
            $apiParams['addend'] = $addend;
        }
        if (!is_null($compareValue)) {
            $apiParams['compare_value'] = $compareValue;
        }
        if (!is_null($compareValueTo)) {
            $apiParams['compare_value_to'] = $compareValueTo;
        }
        if ($comparison !== \Revenexx\Omitted::Value) {
            $apiParams['comparison'] = $comparison;
        }
        if ($factor !== \Revenexx\Omitted::Value) {
            $apiParams['factor'] = $factor;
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
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($promotionId)) {
            $apiParams['promotion_id'] = $promotionId;
        }
        if ($rightSubject !== \Revenexx\Omitted::Value) {
            $apiParams['right_subject'] = $rightSubject;
        }
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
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
     * Effects a tenant invents: unlock a download, extend a warranty, add a gift
     * message. The engine validates the payload when the promotion is WRITTEN and
     * hands it back verbatim when it applies — it never interprets one.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $name
     * @param ?string $shapeVersion
     * @param ?string $carriesAmount
     * @param ?string $active
     * @throws RevenexxException
     * @return array
     */
    public function promotionsCustomEffectTypesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $name = null, ?string $shapeVersion = null, ?string $carriesAmount = null, ?string $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/custom-effect-types'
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
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($shapeVersion)) {
            Client::appendQuery($apiQuery, 'shape_version', $shapeVersion, 'form', true, false);
        }
        if (!is_null($carriesAmount)) {
            Client::appendQuery($apiQuery, 'carries_amount', $carriesAmount, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Registers an effect type of the tenant with `shape_version` 1, active
     * unless the body says otherwise. `name` is required, and a name already in
     * use is refused with 409 `conflict`. In `payload_shape.properties` a plain
     * string is stored as the description of that field.
     *
     * @param string $name
     * @param ?bool $active
     * @param ?bool $carriesAmount
     * @param ?mixed $description
     * @param ?mixed $metadata
     * @param ?mixed $payloadShape
     * @param ?mixed $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsCustomEffectTypesCreate(string $name, ?bool $active = null, ?bool $carriesAmount = null, mixed $description = null, mixed $metadata = null, mixed $payloadShape = null, mixed $title = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/custom-effect-types'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($carriesAmount)) {
            $apiParams['carries_amount'] = $carriesAmount;
        }
        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($payloadShape)) {
            $apiParams['payload_shape'] = $payloadShape;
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
     * Removes the type for good. A type that any effect uses is refused with 409
     * `conflict`, which names the promotions; set `active` to false to stop new
     * use. An unknown id answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsCustomEffectTypesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/custom-effect-types/{id}'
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
     * Returns one registered effect type with its payload shape and
     * `shape_version`. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsCustomEffectTypesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/custom-effect-types/{id}'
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
     * Changes the fields the body names. A `payload_shape` that differs from the
     * stored one raises `shape_version` by one. While effects use the type,
     * removing a property or requiring a new one is refused with 409 `conflict`,
     * which names the promotions. An unknown id answers 404.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?bool $carriesAmount
     * @param ?mixed $description
     * @param ?mixed $metadata
     * @param ?string $name
     * @param ?mixed $payloadShape
     * @param ?mixed $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsCustomEffectTypesUpdate(string $id, ?bool $active = null, ?bool $carriesAmount = null, mixed $description = null, mixed $metadata = null, ?string $name = null, mixed $payloadShape = null, mixed $title = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/custom-effect-types/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($carriesAmount)) {
            $apiParams['carries_amount'] = $carriesAmount;
        }
        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($payloadShape)) {
            $apiParams['payload_shape'] = $payloadShape;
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
     * What a promotion takes off. Three amount shapes against six target scopes
     * — the unit price, the line total, the cart subtotal, the grand total, the
     * shipping cost, the payment fee — plus free items, surcharges, notices,
     * bundles and types a tenant registered itself.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $promotionId
     * @param ?string $position
     * @param ?string $kind
     * @param ?string $valueType
     * @param ?string $targetScope
     * @param ?string $bundleId
     * @param ?string $unitChoice
     * @param ?string $unitPosition
     * @param ?string $spread
     * @param ?string $freeItemQuantity
     * @param ?string $requiresChoice
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEffectsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $promotionId = null, ?string $position = null, ?string $kind = null, ?string $valueType = null, ?string $targetScope = null, ?string $bundleId = null, ?string $unitChoice = null, ?string $unitPosition = null, ?string $spread = null, ?string $freeItemQuantity = null, ?string $requiresChoice = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/effects'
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
        if (!is_null($promotionId)) {
            Client::appendQuery($apiQuery, 'promotion_id', $promotionId, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($valueType)) {
            Client::appendQuery($apiQuery, 'value_type', $valueType, 'form', true, false);
        }
        if (!is_null($targetScope)) {
            Client::appendQuery($apiQuery, 'target_scope', $targetScope, 'form', true, false);
        }
        if (!is_null($bundleId)) {
            Client::appendQuery($apiQuery, 'bundle_id', $bundleId, 'form', true, false);
        }
        if (!is_null($unitChoice)) {
            Client::appendQuery($apiQuery, 'unit_choice', $unitChoice, 'form', true, false);
        }
        if (!is_null($unitPosition)) {
            Client::appendQuery($apiQuery, 'unit_position', $unitPosition, 'form', true, false);
        }
        if (!is_null($spread)) {
            Client::appendQuery($apiQuery, 'spread', $spread, 'form', true, false);
        }
        if (!is_null($freeItemQuantity)) {
            Client::appendQuery($apiQuery, 'free_item_quantity', $freeItemQuantity, 'form', true, false);
        }
        if (!is_null($requiresChoice)) {
            Client::appendQuery($apiQuery, 'requires_choice', $requiresChoice, 'form', true, false);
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
     * Adds an effect to a promotion. `kind` is required: `discount`, `surcharge`
     * and `bundle` need `value_type` and `amount`, a discount also
     * `target_scope`, a bundle effect `bundle_id`, a free item `free_items` and a
     * custom effect `custom_type_id`. A surcharge is refused with 400 while the
     * tenant has surcharges switched off, and an inactive custom type with 409
     * `custom_type_inactive`. A custom payload must carry the fields its type
     * requires and stay within 8192 bytes. The summary texts and product marks of
     * the promotion are updated.
     *
     * @param string $promotionId
     * @param float|\Revenexx\Omitted|null $amount
     * @param ?mixed $appliesTo
     * @param string|\Revenexx\Omitted|null $bundleId
     * @param ?mixed $customPayload
     * @param int|\Revenexx\Omitted|null $customShapeVersion
     * @param string|\Revenexx\Omitted|null $customTypeId
     * @param int|\Revenexx\Omitted|null $freeItemQuantity
     * @param ?mixed $freeItems
     * @param ?PromotionEffectWriteKind $kind
     * @param float|\Revenexx\Omitted|null $maxDiscount
     * @param ?mixed $message
     * @param ?mixed $metadata
     * @param ?int $position
     * @param ?bool $requiresChoice
     * @param ?bool $spread
     * @param PromotionEffectWriteTargetScope|\Revenexx\Omitted|null $targetScope
     * @param PromotionEffectWriteUnitChoice|\Revenexx\Omitted|null $unitChoice
     * @param int|\Revenexx\Omitted|null $unitPosition
     * @param PromotionEffectWriteValueType|\Revenexx\Omitted|null $valueType
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEffectsCreate(string $promotionId, float|\Revenexx\Omitted|null $amount = \Revenexx\Omitted::Value, mixed $appliesTo = null, string|\Revenexx\Omitted|null $bundleId = \Revenexx\Omitted::Value, mixed $customPayload = null, int|\Revenexx\Omitted|null $customShapeVersion = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customTypeId = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $freeItemQuantity = \Revenexx\Omitted::Value, mixed $freeItems = null, ?PromotionEffectWriteKind $kind = null, float|\Revenexx\Omitted|null $maxDiscount = \Revenexx\Omitted::Value, mixed $message = null, mixed $metadata = null, ?int $position = null, ?bool $requiresChoice = null, ?bool $spread = null, PromotionEffectWriteTargetScope|\Revenexx\Omitted|null $targetScope = \Revenexx\Omitted::Value, PromotionEffectWriteUnitChoice|\Revenexx\Omitted|null $unitChoice = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $unitPosition = \Revenexx\Omitted::Value, PromotionEffectWriteValueType|\Revenexx\Omitted|null $valueType = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/effects'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($amount !== \Revenexx\Omitted::Value) {
            $apiParams['amount'] = $amount;
        }
        if (!is_null($appliesTo)) {
            $apiParams['applies_to'] = $appliesTo;
        }
        if ($bundleId !== \Revenexx\Omitted::Value) {
            $apiParams['bundle_id'] = $bundleId;
        }
        if (!is_null($customPayload)) {
            $apiParams['custom_payload'] = $customPayload;
        }
        if ($customShapeVersion !== \Revenexx\Omitted::Value) {
            $apiParams['custom_shape_version'] = $customShapeVersion;
        }
        if ($customTypeId !== \Revenexx\Omitted::Value) {
            $apiParams['custom_type_id'] = $customTypeId;
        }
        if ($freeItemQuantity !== \Revenexx\Omitted::Value) {
            $apiParams['free_item_quantity'] = $freeItemQuantity;
        }
        if (!is_null($freeItems)) {
            $apiParams['free_items'] = $freeItems;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($maxDiscount !== \Revenexx\Omitted::Value) {
            $apiParams['max_discount'] = $maxDiscount;
        }
        if (!is_null($message)) {
            $apiParams['message'] = $message;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['promotion_id'] = $promotionId;
        if (!is_null($requiresChoice)) {
            $apiParams['requires_choice'] = $requiresChoice;
        }
        if (!is_null($spread)) {
            $apiParams['spread'] = $spread;
        }
        if ($targetScope !== \Revenexx\Omitted::Value) {
            $apiParams['target_scope'] = $targetScope;
        }
        if ($unitChoice !== \Revenexx\Omitted::Value) {
            $apiParams['unit_choice'] = $unitChoice;
        }
        if ($unitPosition !== \Revenexx\Omitted::Value) {
            $apiParams['unit_position'] = $unitPosition;
        }
        if ($valueType !== \Revenexx\Omitted::Value) {
            $apiParams['value_type'] = $valueType;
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
     * Removes the effect for good and updates the summary texts and product marks
     * of its promotion. An unknown id answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEffectsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/effects/{id}'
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
     * Returns one effect with its sentence in `summary`. An unknown id answers
     * 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEffectsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/effects/{id}'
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
     * Changes the fields the body names. The resulting effect is checked as on
     * create, so an incomplete one is refused with 400. Moving it onto an
     * inactive custom type is refused with 409 `custom_type_inactive`; an effect
     * already of that type keeps it. An unknown id answers 404.
     *
     * @param string $id
     * @param float|\Revenexx\Omitted|null $amount
     * @param ?mixed $appliesTo
     * @param string|\Revenexx\Omitted|null $bundleId
     * @param ?mixed $customPayload
     * @param int|\Revenexx\Omitted|null $customShapeVersion
     * @param string|\Revenexx\Omitted|null $customTypeId
     * @param int|\Revenexx\Omitted|null $freeItemQuantity
     * @param ?mixed $freeItems
     * @param ?PromotionEffectPatchKind $kind
     * @param float|\Revenexx\Omitted|null $maxDiscount
     * @param ?mixed $message
     * @param ?mixed $metadata
     * @param ?int $position
     * @param ?string $promotionId
     * @param ?bool $requiresChoice
     * @param ?bool $spread
     * @param PromotionEffectPatchTargetScope|\Revenexx\Omitted|null $targetScope
     * @param PromotionEffectPatchUnitChoice|\Revenexx\Omitted|null $unitChoice
     * @param int|\Revenexx\Omitted|null $unitPosition
     * @param PromotionEffectPatchValueType|\Revenexx\Omitted|null $valueType
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEffectsUpdate(string $id, float|\Revenexx\Omitted|null $amount = \Revenexx\Omitted::Value, mixed $appliesTo = null, string|\Revenexx\Omitted|null $bundleId = \Revenexx\Omitted::Value, mixed $customPayload = null, int|\Revenexx\Omitted|null $customShapeVersion = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customTypeId = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $freeItemQuantity = \Revenexx\Omitted::Value, mixed $freeItems = null, ?PromotionEffectPatchKind $kind = null, float|\Revenexx\Omitted|null $maxDiscount = \Revenexx\Omitted::Value, mixed $message = null, mixed $metadata = null, ?int $position = null, ?string $promotionId = null, ?bool $requiresChoice = null, ?bool $spread = null, PromotionEffectPatchTargetScope|\Revenexx\Omitted|null $targetScope = \Revenexx\Omitted::Value, PromotionEffectPatchUnitChoice|\Revenexx\Omitted|null $unitChoice = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $unitPosition = \Revenexx\Omitted::Value, PromotionEffectPatchValueType|\Revenexx\Omitted|null $valueType = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/effects/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($amount !== \Revenexx\Omitted::Value) {
            $apiParams['amount'] = $amount;
        }
        if (!is_null($appliesTo)) {
            $apiParams['applies_to'] = $appliesTo;
        }
        if ($bundleId !== \Revenexx\Omitted::Value) {
            $apiParams['bundle_id'] = $bundleId;
        }
        if (!is_null($customPayload)) {
            $apiParams['custom_payload'] = $customPayload;
        }
        if ($customShapeVersion !== \Revenexx\Omitted::Value) {
            $apiParams['custom_shape_version'] = $customShapeVersion;
        }
        if ($customTypeId !== \Revenexx\Omitted::Value) {
            $apiParams['custom_type_id'] = $customTypeId;
        }
        if ($freeItemQuantity !== \Revenexx\Omitted::Value) {
            $apiParams['free_item_quantity'] = $freeItemQuantity;
        }
        if (!is_null($freeItems)) {
            $apiParams['free_items'] = $freeItems;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($maxDiscount !== \Revenexx\Omitted::Value) {
            $apiParams['max_discount'] = $maxDiscount;
        }
        if (!is_null($message)) {
            $apiParams['message'] = $message;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($promotionId)) {
            $apiParams['promotion_id'] = $promotionId;
        }
        if (!is_null($requiresChoice)) {
            $apiParams['requires_choice'] = $requiresChoice;
        }
        if (!is_null($spread)) {
            $apiParams['spread'] = $spread;
        }
        if ($targetScope !== \Revenexx\Omitted::Value) {
            $apiParams['target_scope'] = $targetScope;
        }
        if ($unitChoice !== \Revenexx\Omitted::Value) {
            $apiParams['unit_choice'] = $unitChoice;
        }
        if ($unitPosition !== \Revenexx\Omitted::Value) {
            $apiParams['unit_position'] = $unitPosition;
        }
        if ($valueType !== \Revenexx\Omitted::Value) {
            $apiParams['value_type'] = $valueType;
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
     * The sets promotions are weighed in. Whether two offers add up, compete on
     * value or shadow each other is a property of the SET, which a flag on one
     * promotion cannot state. Groups nest, and a nested group competes in its
     * parent as one entry worth what it gives in total.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $mode
     * @param ?string $parentId
     * @param ?string $position
     * @param ?string $active
     * @throws RevenexxException
     * @return array
     */
    public function promotionsGroupsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $name = null, ?string $mode = null, ?string $parentId = null, ?string $position = null, ?string $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/groups'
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
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($mode)) {
            Client::appendQuery($apiQuery, 'mode', $mode, 'form', true, false);
        }
        if (!is_null($parentId)) {
            Client::appendQuery($apiQuery, 'parent_id', $parentId, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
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
     * Creates a stacking group; `mode` is `stack` and `active` is true unless the
     * body says otherwise. A parent that would put the group deeper than the
     * tenant setting `max_nesting_depth` (default 3) is refused with 400. An
     * inactive parent is refused with 409 `group_inactive`, and a `code` already
     * in use with 409 `unique_violation`.
     *
     * @param string $code
     * @param string $name
     * @param ?bool $active
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?StackingGroupWriteMode $mode
     * @param string|\Revenexx\Omitted|null $parentId
     * @param ?int $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsGroupsCreate(string $code, string $name, ?bool $active = null, mixed $labels = null, mixed $metadata = null, ?StackingGroupWriteMode $mode = null, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, ?int $position = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/groups'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($mode)) {
            $apiParams['mode'] = $mode;
        }
        $apiParams['name'] = $name;
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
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
     * Removes the group for good. Its promotions and child groups are kept and no
     * longer belong to a group, so those promotions follow the tenant default for
     * stacking. An unknown id answers 404.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsGroupsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/groups/{id}'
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
     * Returns one stacking group with its mode, its parent group and whether it
     * still takes new members. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsGroupsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/groups/{id}'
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
     * Changes the fields the body names. Naming the group as its own parent, or a
     * parent that is nested too deep, is refused with 400. Moving it into an
     * inactive group is refused with 409 `group_inactive`. Setting `active` to
     * false keeps what is already in the group. An unknown id answers 404.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?mixed $labels
     * @param ?mixed $metadata
     * @param ?StackingGroupPatchMode $mode
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $parentId
     * @param ?int $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsGroupsUpdate(string $id, ?bool $active = null, ?string $code = null, mixed $labels = null, mixed $metadata = null, ?StackingGroupPatchMode $mode = null, ?string $name = null, string|\Revenexx\Omitted|null $parentId = \Revenexx\Omitted::Value, ?int $position = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/groups/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($mode)) {
            $apiParams['mode'] = $mode;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($parentId !== \Revenexx\Omitted::Value) {
            $apiParams['parent_id'] = $parentId;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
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
     * Every promotion this tenant has written down, whatever state it is in.
     * Filter `?status=active` for the ones that may apply at all — whether one
     * is live ALSO depends on its window and its recurrence, which GET
     * /promotions/promotions/{id}/state answers.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?Trashed $trashed
     * @param ?string $runningFrom
     * @param ?string $runningTo
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $description
     * @param ?string $reach
     * @param ?string $status
     * @param ?string $effectiveState
     * @param ?string $priority
     * @param ?string $exclusive
     * @param ?string $groupId
     * @param ?string $searchBestCombination
     * @param ?string $conditionMatch
     * @param ?string $campaignRef
     * @throws RevenexxException
     * @return array
     */
    public function promotionsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $runningFrom = null, ?string $runningTo = null, ?string $id = null, ?string $code = null, ?string $name = null, ?string $description = null, ?string $reach = null, ?string $status = null, ?string $effectiveState = null, ?string $priority = null, ?string $exclusive = null, ?string $groupId = null, ?string $searchBestCombination = null, ?string $conditionMatch = null, ?string $campaignRef = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/promotions'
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
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
        }
        if (!is_null($runningFrom)) {
            Client::appendQuery($apiQuery, 'running_from', $runningFrom, 'form', true, false);
        }
        if (!is_null($runningTo)) {
            Client::appendQuery($apiQuery, 'running_to', $runningTo, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($reach)) {
            Client::appendQuery($apiQuery, 'reach', $reach, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($effectiveState)) {
            Client::appendQuery($apiQuery, 'effective_state', $effectiveState, 'form', true, false);
        }
        if (!is_null($priority)) {
            Client::appendQuery($apiQuery, 'priority', $priority, 'form', true, false);
        }
        if (!is_null($exclusive)) {
            Client::appendQuery($apiQuery, 'exclusive', $exclusive, 'form', true, false);
        }
        if (!is_null($groupId)) {
            Client::appendQuery($apiQuery, 'group_id', $groupId, 'form', true, false);
        }
        if (!is_null($searchBestCombination)) {
            Client::appendQuery($apiQuery, 'search_best_combination', $searchBestCombination, 'form', true, false);
        }
        if (!is_null($conditionMatch)) {
            Client::appendQuery($apiQuery, 'condition_match', $conditionMatch, 'form', true, false);
        }
        if (!is_null($campaignRef)) {
            Client::appendQuery($apiQuery, 'campaign_ref', $campaignRef, 'form', true, false);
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
     * Creates a promotion, as a draft that applies on its own unless `status` or
     * `reach` say otherwise. Without a `code` one is formed from the `name`; a
     * code held by a promotion in the trash is refused with 409 `in_trash`, any
     * other taken code with 409 `unique_violation`. An inactive `group_id` is
     * refused with 409 `group_inactive`. A running total or a trash field with a
     * value is refused with 400 `read_only_field`, and a recurrence stated both
     * by weekdays and by days of the month with 400.
     *
     * @param string $name
     * @param ?mixed $audienceChannels
     * @param ?mixed $audienceRoles
     * @param ?mixed $audienceSegments
     * @param float|\Revenexx\Omitted|null $budgetDiscount
     * @param int|\Revenexx\Omitted|null $budgetRedemptions
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param string|\Revenexx\Omitted|null $channelId
     * @param ?string $code
     * @param ?PromotionWriteConditionMatch $conditionMatch
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $endsAt
     * @param ?bool $exclusive
     * @param string|\Revenexx\Omitted|null $groupId
     * @param string|\Revenexx\Omitted|null $labelId
     * @param ?mixed $labels
     * @param int|\Revenexx\Omitted|null $limitPerContact
     * @param int|\Revenexx\Omitted|null $limitPerOrganization
     * @param ?mixed $metadata
     * @param ?int $priority
     * @param ?mixed $productIds
     * @param ?mixed $productSkus
     * @param ?mixed $productSync
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param ?PromotionWriteReach $reach
     * @param ?mixed $recurrenceDays
     * @param string|\Revenexx\Omitted|null $recurrenceFrom
     * @param ?PromotionWriteRecurrenceKind $recurrenceKind
     * @param string|\Revenexx\Omitted|null $recurrenceUntil
     * @param ?mixed $recurrenceWeekdays
     * @param PromotionWriteReturnBehaviour|\Revenexx\Omitted|null $returnBehaviour
     * @param ?bool $searchBestCombination
     * @param string|\Revenexx\Omitted|null $startsAt
     * @param ?PromotionWriteStatus $status
     * @param ?mixed $tags
     * @param string|\Revenexx\Omitted|null $template
     * @param string|\Revenexx\Omitted|null $timezone
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param ?bool $whileInStock
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsCreate(string $name, mixed $audienceChannels = null, mixed $audienceRoles = null, mixed $audienceSegments = null, float|\Revenexx\Omitted|null $budgetDiscount = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $budgetRedemptions = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, ?string $code = null, ?PromotionWriteConditionMatch $conditionMatch = null, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $endsAt = \Revenexx\Omitted::Value, ?bool $exclusive = null, string|\Revenexx\Omitted|null $groupId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $labelId = \Revenexx\Omitted::Value, mixed $labels = null, int|\Revenexx\Omitted|null $limitPerContact = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $limitPerOrganization = \Revenexx\Omitted::Value, mixed $metadata = null, ?int $priority = null, mixed $productIds = null, mixed $productSkus = null, mixed $productSync = null, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, ?PromotionWriteReach $reach = null, mixed $recurrenceDays = null, string|\Revenexx\Omitted|null $recurrenceFrom = \Revenexx\Omitted::Value, ?PromotionWriteRecurrenceKind $recurrenceKind = null, string|\Revenexx\Omitted|null $recurrenceUntil = \Revenexx\Omitted::Value, mixed $recurrenceWeekdays = null, PromotionWriteReturnBehaviour|\Revenexx\Omitted|null $returnBehaviour = \Revenexx\Omitted::Value, ?bool $searchBestCombination = null, string|\Revenexx\Omitted|null $startsAt = \Revenexx\Omitted::Value, ?PromotionWriteStatus $status = null, mixed $tags = null, string|\Revenexx\Omitted|null $template = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $timezone = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, ?bool $whileInStock = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/promotions'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($audienceChannels)) {
            $apiParams['audience_channels'] = $audienceChannels;
        }
        if (!is_null($audienceRoles)) {
            $apiParams['audience_roles'] = $audienceRoles;
        }
        if (!is_null($audienceSegments)) {
            $apiParams['audience_segments'] = $audienceSegments;
        }
        if ($budgetDiscount !== \Revenexx\Omitted::Value) {
            $apiParams['budget_discount'] = $budgetDiscount;
        }
        if ($budgetRedemptions !== \Revenexx\Omitted::Value) {
            $apiParams['budget_redemptions'] = $budgetRedemptions;
        }
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($conditionMatch)) {
            $apiParams['condition_match'] = $conditionMatch;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($deletedBy !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by'] = $deletedBy;
        }
        if ($deletedById !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by_id'] = $deletedById;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($endsAt !== \Revenexx\Omitted::Value) {
            $apiParams['ends_at'] = $endsAt;
        }
        if (!is_null($exclusive)) {
            $apiParams['exclusive'] = $exclusive;
        }
        if ($groupId !== \Revenexx\Omitted::Value) {
            $apiParams['group_id'] = $groupId;
        }
        if ($labelId !== \Revenexx\Omitted::Value) {
            $apiParams['label_id'] = $labelId;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if ($limitPerContact !== \Revenexx\Omitted::Value) {
            $apiParams['limit_per_contact'] = $limitPerContact;
        }
        if ($limitPerOrganization !== \Revenexx\Omitted::Value) {
            $apiParams['limit_per_organization'] = $limitPerOrganization;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }
        if (!is_null($productIds)) {
            $apiParams['product_ids'] = $productIds;
        }
        if (!is_null($productSkus)) {
            $apiParams['product_skus'] = $productSkus;
        }
        if (!is_null($productSync)) {
            $apiParams['product_sync'] = $productSync;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if (!is_null($reach)) {
            $apiParams['reach'] = $reach;
        }
        if (!is_null($recurrenceDays)) {
            $apiParams['recurrence_days'] = $recurrenceDays;
        }
        if ($recurrenceFrom !== \Revenexx\Omitted::Value) {
            $apiParams['recurrence_from'] = $recurrenceFrom;
        }
        if (!is_null($recurrenceKind)) {
            $apiParams['recurrence_kind'] = $recurrenceKind;
        }
        if ($recurrenceUntil !== \Revenexx\Omitted::Value) {
            $apiParams['recurrence_until'] = $recurrenceUntil;
        }
        if (!is_null($recurrenceWeekdays)) {
            $apiParams['recurrence_weekdays'] = $recurrenceWeekdays;
        }
        if ($returnBehaviour !== \Revenexx\Omitted::Value) {
            $apiParams['return_behaviour'] = $returnBehaviour;
        }
        if (!is_null($searchBestCombination)) {
            $apiParams['search_best_combination'] = $searchBestCombination;
        }
        if ($startsAt !== \Revenexx\Omitted::Value) {
            $apiParams['starts_at'] = $startsAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if (!is_null($tags)) {
            $apiParams['tags'] = $tags;
        }
        if ($template !== \Revenexx\Omitted::Value) {
            $apiParams['template'] = $template;
        }
        if ($timezone !== \Revenexx\Omitted::Value) {
            $apiParams['timezone'] = $timezone;
        }
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
        }
        if (!is_null($whileInStock)) {
            $apiParams['while_in_stock'] = $whileInStock;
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
     * The question the Cockpit wizard asks before a promotion exists: `ok` is
     * false while any promotion is running, and `overlaps` names them, so the
     * merchant checks the priorities.
     *
     * @throws RevenexxException
     * @return array
     */
    public function promotionsOverlapCheck(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/promotions/overlap-check'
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
     * Every promotion in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. A right of its own, apart
     * from deleting.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/promotions/trash/empty'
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
     * What the daily purge does, callable by hand: every promotion in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/promotions/trash/purge'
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
     * The first delete moves the promotion to the trash: it applies nowhere, its
     * code stays reserved, and its conditions, effects, bundles, vouchers and
     * batches stay with it untouched. Refused for a promotion that has been
     * redeemed, which is archived instead. The second delete, on a promotion
     * already in the trash, deletes it for good — only then do its parts go and
     * `promotion.deleted` fire.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}'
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
     * Returns one promotion by its id, a promotion in the trash included.
     * `effective_state` and the summary texts are the stored values; use the
     * state operation for what the clock makes of it now. An unknown id answers
     * 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}'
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
     * Changes the fields the body names. A promotion in the trash is refused with
     * 409 `in_trash`, and pausing a draft with 409 `conflict`. A new code or
     * group is refused as on create. Changing a running total or a trash field is
     * refused with 400 `read_only_field`; sending back the stored value is
     * accepted. An unknown id answers 404.
     *
     * @param string $id
     * @param ?mixed $audienceChannels
     * @param ?mixed $audienceRoles
     * @param ?mixed $audienceSegments
     * @param float|\Revenexx\Omitted|null $budgetDiscount
     * @param int|\Revenexx\Omitted|null $budgetRedemptions
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param string|\Revenexx\Omitted|null $channelId
     * @param ?string $code
     * @param ?PromotionPatchConditionMatch $conditionMatch
     * @param string|\Revenexx\Omitted|null $currency
     * @param string|\Revenexx\Omitted|null $deletedAt
     * @param string|\Revenexx\Omitted|null $deletedBy
     * @param string|\Revenexx\Omitted|null $deletedById
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $endsAt
     * @param ?bool $exclusive
     * @param string|\Revenexx\Omitted|null $groupId
     * @param string|\Revenexx\Omitted|null $labelId
     * @param ?mixed $labels
     * @param int|\Revenexx\Omitted|null $limitPerContact
     * @param int|\Revenexx\Omitted|null $limitPerOrganization
     * @param ?mixed $metadata
     * @param ?string $name
     * @param ?int $priority
     * @param ?mixed $productIds
     * @param ?mixed $productSkus
     * @param ?mixed $productSync
     * @param string|\Revenexx\Omitted|null $purgeAt
     * @param string|\Revenexx\Omitted|null $purgeBlockedReason
     * @param ?PromotionPatchReach $reach
     * @param ?mixed $recurrenceDays
     * @param string|\Revenexx\Omitted|null $recurrenceFrom
     * @param ?PromotionPatchRecurrenceKind $recurrenceKind
     * @param string|\Revenexx\Omitted|null $recurrenceUntil
     * @param ?mixed $recurrenceWeekdays
     * @param PromotionPatchReturnBehaviour|\Revenexx\Omitted|null $returnBehaviour
     * @param ?bool $searchBestCombination
     * @param string|\Revenexx\Omitted|null $startsAt
     * @param ?PromotionPatchStatus $status
     * @param ?mixed $tags
     * @param string|\Revenexx\Omitted|null $template
     * @param string|\Revenexx\Omitted|null $timezone
     * @param string|\Revenexx\Omitted|null $trashBatch
     * @param ?bool $whileInStock
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsUpdate(string $id, mixed $audienceChannels = null, mixed $audienceRoles = null, mixed $audienceSegments = null, float|\Revenexx\Omitted|null $budgetDiscount = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $budgetRedemptions = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $channelId = \Revenexx\Omitted::Value, ?string $code = null, ?PromotionPatchConditionMatch $conditionMatch = null, string|\Revenexx\Omitted|null $currency = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedBy = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $deletedById = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $endsAt = \Revenexx\Omitted::Value, ?bool $exclusive = null, string|\Revenexx\Omitted|null $groupId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $labelId = \Revenexx\Omitted::Value, mixed $labels = null, int|\Revenexx\Omitted|null $limitPerContact = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $limitPerOrganization = \Revenexx\Omitted::Value, mixed $metadata = null, ?string $name = null, ?int $priority = null, mixed $productIds = null, mixed $productSkus = null, mixed $productSync = null, string|\Revenexx\Omitted|null $purgeAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $purgeBlockedReason = \Revenexx\Omitted::Value, ?PromotionPatchReach $reach = null, mixed $recurrenceDays = null, string|\Revenexx\Omitted|null $recurrenceFrom = \Revenexx\Omitted::Value, ?PromotionPatchRecurrenceKind $recurrenceKind = null, string|\Revenexx\Omitted|null $recurrenceUntil = \Revenexx\Omitted::Value, mixed $recurrenceWeekdays = null, PromotionPatchReturnBehaviour|\Revenexx\Omitted|null $returnBehaviour = \Revenexx\Omitted::Value, ?bool $searchBestCombination = null, string|\Revenexx\Omitted|null $startsAt = \Revenexx\Omitted::Value, ?PromotionPatchStatus $status = null, mixed $tags = null, string|\Revenexx\Omitted|null $template = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $timezone = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $trashBatch = \Revenexx\Omitted::Value, ?bool $whileInStock = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($audienceChannels)) {
            $apiParams['audience_channels'] = $audienceChannels;
        }
        if (!is_null($audienceRoles)) {
            $apiParams['audience_roles'] = $audienceRoles;
        }
        if (!is_null($audienceSegments)) {
            $apiParams['audience_segments'] = $audienceSegments;
        }
        if ($budgetDiscount !== \Revenexx\Omitted::Value) {
            $apiParams['budget_discount'] = $budgetDiscount;
        }
        if ($budgetRedemptions !== \Revenexx\Omitted::Value) {
            $apiParams['budget_redemptions'] = $budgetRedemptions;
        }
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if ($channelId !== \Revenexx\Omitted::Value) {
            $apiParams['channel_id'] = $channelId;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($conditionMatch)) {
            $apiParams['condition_match'] = $conditionMatch;
        }
        if ($currency !== \Revenexx\Omitted::Value) {
            $apiParams['currency'] = $currency;
        }
        if ($deletedAt !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_at'] = $deletedAt;
        }
        if ($deletedBy !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by'] = $deletedBy;
        }
        if ($deletedById !== \Revenexx\Omitted::Value) {
            $apiParams['deleted_by_id'] = $deletedById;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($endsAt !== \Revenexx\Omitted::Value) {
            $apiParams['ends_at'] = $endsAt;
        }
        if (!is_null($exclusive)) {
            $apiParams['exclusive'] = $exclusive;
        }
        if ($groupId !== \Revenexx\Omitted::Value) {
            $apiParams['group_id'] = $groupId;
        }
        if ($labelId !== \Revenexx\Omitted::Value) {
            $apiParams['label_id'] = $labelId;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if ($limitPerContact !== \Revenexx\Omitted::Value) {
            $apiParams['limit_per_contact'] = $limitPerContact;
        }
        if ($limitPerOrganization !== \Revenexx\Omitted::Value) {
            $apiParams['limit_per_organization'] = $limitPerOrganization;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }
        if (!is_null($productIds)) {
            $apiParams['product_ids'] = $productIds;
        }
        if (!is_null($productSkus)) {
            $apiParams['product_skus'] = $productSkus;
        }
        if (!is_null($productSync)) {
            $apiParams['product_sync'] = $productSync;
        }
        if ($purgeAt !== \Revenexx\Omitted::Value) {
            $apiParams['purge_at'] = $purgeAt;
        }
        if ($purgeBlockedReason !== \Revenexx\Omitted::Value) {
            $apiParams['purge_blocked_reason'] = $purgeBlockedReason;
        }
        if (!is_null($reach)) {
            $apiParams['reach'] = $reach;
        }
        if (!is_null($recurrenceDays)) {
            $apiParams['recurrence_days'] = $recurrenceDays;
        }
        if ($recurrenceFrom !== \Revenexx\Omitted::Value) {
            $apiParams['recurrence_from'] = $recurrenceFrom;
        }
        if (!is_null($recurrenceKind)) {
            $apiParams['recurrence_kind'] = $recurrenceKind;
        }
        if ($recurrenceUntil !== \Revenexx\Omitted::Value) {
            $apiParams['recurrence_until'] = $recurrenceUntil;
        }
        if (!is_null($recurrenceWeekdays)) {
            $apiParams['recurrence_weekdays'] = $recurrenceWeekdays;
        }
        if ($returnBehaviour !== \Revenexx\Omitted::Value) {
            $apiParams['return_behaviour'] = $returnBehaviour;
        }
        if (!is_null($searchBestCombination)) {
            $apiParams['search_best_combination'] = $searchBestCombination;
        }
        if ($startsAt !== \Revenexx\Omitted::Value) {
            $apiParams['starts_at'] = $startsAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if (!is_null($tags)) {
            $apiParams['tags'] = $tags;
        }
        if ($template !== \Revenexx\Omitted::Value) {
            $apiParams['template'] = $template;
        }
        if ($timezone !== \Revenexx\Omitted::Value) {
            $apiParams['timezone'] = $timezone;
        }
        if ($trashBatch !== \Revenexx\Omitted::Value) {
            $apiParams['trash_batch'] = $trashBatch;
        }
        if (!is_null($whileInStock)) {
            $apiParams['while_in_stock'] = $whileInStock;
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
     * The rows of the condition list, built into the tree the engine evaluates,
     * with the depth it reaches. What an editor renders and what a reader checks
     * an offer against.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsConditions(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}/conditions'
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
     * An empty group holds for nothing or for everything, so whichever a merchant
     * meant, one of the two silently ruins the promotion. This finds those, and a
     * tree deeper than the tenant allows, before a shopper does.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsConditionsCheck(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}/conditions/check'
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
     * A draft with everything the promotion says about itself, under a new code,
     * plus the parts asked for: `conditions` (the whole tree) and `effects`.
     * Vouchers, redemptions and the budget used are never copied — they are
     * what happened to the original. Answers the new promotion with `copied`
     * counting what came along.
     *
     * @param string $id
     * @param string $code
     * @param ?array $parts
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsCopy(string $id, string $code, ?array $parts = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}/copy'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if (!is_null($parts)) {
            $apiParams['parts'] = $parts;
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
     * Sets the end of a running, scheduled or paused promotion — now, or at a
     * later date — and nothing else, so its redemptions stay as they are. Holds
     * open carts carry keep counting, unless `honour_reservations` is false and
     * it ends now: then they are given back as expired.
     *
     * @param string $id
     * @param ?string $at
     * @param ?bool $honourReservations
     * @param ?PromotionEndRequestWhen $when
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsEnd(string $id, ?string $at = null, ?bool $honourReservations = null, ?PromotionEndRequestWhen $when = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}/end'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($at)) {
            $apiParams['at'] = $at;
        }
        if (!is_null($honourReservations)) {
            $apiParams['honour_reservations'] = $honourReservations;
        }
        if (!is_null($when)) {
            $apiParams['when'] = $when;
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
     * Running or scheduled promotions whose window overlaps this one, that act on
     * the same kind of amount (goods or shipping) and share a market — a
     * promotion in no market is in every one. Each says when and where they meet,
     * and how they combine by exclusivity and priority.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsOverlaps(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}/overlaps'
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
     * Two panels of German sentences for the Cockpit record: `effect` (the
     * sentence, every effect, the goods, whether it combines) and `runtime`
     * (state against release, time left, budget used, a forecast of when the
     * budget runs out at the current pace, and how many carts hold it now).
     * `usage` carries the discount budget, the redemption ceiling and the runtime
     * as rows of label and value with the share gone, worded in the caller
     * language (Accept-Language; German unless English is asked for), the carts
     * holding it as a `footer` row.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsOverview(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}/overview'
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
     * Clears the trash marks on the promotion. Its conditions, effects, bundles,
     * vouchers and batches were never touched, so they come back with it, and it
     * applies again exactly as it did before — in the state it was in. The same
     * right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}/restore'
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
     * Two facts, never one: the state a merchant set, and what the clock has made
     * of it. A surface showing only the first tells a merchant their finished
     * campaign is still running. Also reports whether any buyer can reach it, and
     * what is left of its budget.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsState(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}/state'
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
     * Redemptions committed per day, and of those the ones later taken back (a
     * cancellation or a return) on the day they were taken back, in the promotion
     * time zone (Europe/Berlin when it names none) — from the first such day to
     * the last with every day between, at most the latest 60 days.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsTimeline(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/promotions/{id}/timeline'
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
     * For the Sales Portal and the Sales Companion: the released promotions
     * running now or starting later, running first (the one ending soonest on
     * top), then the coming ones (the next first), the whole list in one answer.
     * Each with its title, window, state, what it gives and what it asks in words
     * (`lang` or Accept-Language, de unless en), the segments, roles and channels
     * it is limited to, its markets, and whether it needs a code — with a code
     * meant to be passed on when there is one (not from a batch, not issued or
     * held for a buyer, needing no reservation). Never a budget, a counter, a
     * result, the description, a draft, a paused, ended or archived promotion, or
     * one whose budget is used up. With `organization_id`: only the promotions
     * that customer fits and has not used, with a code issued to it, if any; an
     * organization outside a sales user's data scope fits none. A SALES USER (a
     * caller the Sales Portal or the Sales Companion asserts) needs
     * revenexx.promotions.read.
     *
     * @param ?string $state
     * @param ?string $organizationId
     * @param ?Lang $lang
     * @throws RevenexxException
     * @return array
     */
    public function promotionsSalesList(?string $state = null, ?string $organizationId = null, ?Lang $lang = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/sales/promotions'
        );

        $apiQuery = [];
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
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
     * The organizations in the caller's data scope (for revenexx.promotions.read)
     * that fit a running or coming promotion and have not used it. Fits: the
     * segments, figures (revenue, order count, first order) and loyalty tiers the
     * promotion asks about hold for the organization; what only the order decides
     * — the cart, the market, the channel, the role of the contact who orders
     * — counts as still possible and is named in `decided_at_order`. Used: a
     * committed redemption, or a hold still live. An organization whose figures
     * customers or loyalty could not tell is counted in `undetermined`, never
     * listed. At most 500 organizations are judged; `complete` is false when the
     * scope held more. A code issued to the organization comes along. A promotion
     * a sales user may not see (draft, paused, ended, archived, budget used up,
     * in the trash) is a 404. A SALES USER needs revenexx.promotions.read.
     *
     * @param string $id
     * @param ?Lang $lang
     * @throws RevenexxException
     * @return array
     */
    public function promotionsSalesCustomers(string $id, ?Lang $lang = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/sales/promotions/{id}/customers'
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
     * For the Cockpit's marketing start page „Was steht an?“: the promotions
     * running now (with how many are scheduled and how many ended this month) and
     * this month's revenue of orders with a promotion, each order once, as KPIs;
     * drafts meant to run by the end of the window but not released, and running
     * promotions whose discount budget is used up or nearly so, as things that
     * need attention; released promotions starting or ending inside the window as
     * upcoming. Plain strings in the language of `lang` or Accept-Language (de
     * unless en). Days are read in each promotion's time zone, Berlin when it
     * names none.
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function promotionsSummary(?Lang $lang = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/summary'
        );

        $apiQuery = [];
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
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
