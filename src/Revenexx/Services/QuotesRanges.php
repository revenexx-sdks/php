<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class QuotesRanges extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The counters quote numbers are drawn from. A market points at one by its
     * `code`; the app seeds `quote` with the prefix `ANG-`. Every range is
     * listed, switched off or not, unless `active` asks for one kind.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?bool $active
     * @throws RevenexxException
     * @return array
     */
    public function quotesRangesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?bool $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/quotes/number-ranges'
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
     * Adds a counter, so one market can number its quotes differently from
     * another. The code is unique per tenant.
     *
     * @param string $code
     * @param ?bool $active
     * @param ?int $counter
     * @param ?string $createdAt
     * @param array|\Revenexx\Omitted|null $labels
     * @param string|\Revenexx\Omitted|null $nextNumber
     * @param ?int $padding
     * @param ?int $positionStep
     * @param ?string $prefix
     * @param ?int $step
     * @param ?string $suffix
     * @param string|\Revenexx\Omitted|null $title
     * @param ?string $updatedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesRangesCreate(string $code, ?bool $active = null, ?int $counter = null, ?string $createdAt = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $nextNumber = \Revenexx\Omitted::Value, ?int $padding = null, ?int $positionStep = null, ?string $prefix = null, ?int $step = null, ?string $suffix = null, string|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, ?string $updatedAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/quotes/number-ranges'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if (!is_null($counter)) {
            $apiParams['counter'] = $counter;
        }
        if (!is_null($createdAt)) {
            $apiParams['created_at'] = $createdAt;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($nextNumber !== \Revenexx\Omitted::Value) {
            $apiParams['next_number'] = $nextNumber;
        }
        if (!is_null($padding)) {
            $apiParams['padding'] = $padding;
        }
        if (!is_null($positionStep)) {
            $apiParams['position_step'] = $positionStep;
        }
        if (!is_null($prefix)) {
            $apiParams['prefix'] = $prefix;
        }
        if (!is_null($step)) {
            $apiParams['step'] = $step;
        }
        if (!is_null($suffix)) {
            $apiParams['suffix'] = $suffix;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
        }
        if (!is_null($updatedAt)) {
            $apiParams['updated_at'] = $updatedAt;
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
     * Creates the `quote` range if it is missing. Idempotent, and what an
     * integration calls first — the install event does not reliably fire on a
     * marketplace install. A range that exists is left as it is, so one a
     * merchant switched off stays off.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesRangesDefaults(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/quotes/number-ranges/defaults'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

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
     * Removes a counter that has drawn no number yet. One that has is refused
     * with 409 `range_in_use`: a range that is gone comes back on the next draw
     * at 0, and every number it then drew would already exist. Switch such a
     * range off (`active: false`) instead.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesRangesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/number-ranges/{id}'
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
     * Reads one counter, including where it currently stands.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function quotesRangesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/number-ranges/{id}'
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
     * Changes a counter — its prefix, its padding, or the counter itself. A
     * range that has drawn a number keeps its `code` (409 `range_in_use`). The
     * counter only moves forward: a lower one would hand out numbers quotes
     * already carry, so it is refused with 422 `counter_rewind`. A counter sent
     * back as it stands is no change.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?int $counter
     * @param ?string $createdAt
     * @param ?string $idBody
     * @param array|\Revenexx\Omitted|null $labels
     * @param string|\Revenexx\Omitted|null $nextNumber
     * @param ?int $padding
     * @param ?int $positionStep
     * @param ?string $prefix
     * @param ?int $step
     * @param ?string $suffix
     * @param string|\Revenexx\Omitted|null $title
     * @param ?string $updatedAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function quotesRangesUpdate(string $id, ?bool $active = null, ?string $code = null, ?int $counter = null, ?string $createdAt = null, ?string $idBody = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $nextNumber = \Revenexx\Omitted::Value, ?int $padding = null, ?int $positionStep = null, ?string $prefix = null, ?int $step = null, ?string $suffix = null, string|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value, ?string $updatedAt = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/quotes/number-ranges/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($counter)) {
            $apiParams['counter'] = $counter;
        }
        if (!is_null($createdAt)) {
            $apiParams['created_at'] = $createdAt;
        }
        if (!is_null($idBody)) {
            $apiParams['id'] = $idBody;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($nextNumber !== \Revenexx\Omitted::Value) {
            $apiParams['next_number'] = $nextNumber;
        }
        if (!is_null($padding)) {
            $apiParams['padding'] = $padding;
        }
        if (!is_null($positionStep)) {
            $apiParams['position_step'] = $positionStep;
        }
        if (!is_null($prefix)) {
            $apiParams['prefix'] = $prefix;
        }
        if (!is_null($step)) {
            $apiParams['step'] = $step;
        }
        if (!is_null($suffix)) {
            $apiParams['suffix'] = $suffix;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
        }
        if (!is_null($updatedAt)) {
            $apiParams['updated_at'] = $updatedAt;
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
