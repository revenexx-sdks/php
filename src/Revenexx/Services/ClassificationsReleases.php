<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ClassificationsReleasesSwitchesStatus;
use Revenexx\Enums\ClassificationsReleasesCompareKind;
use Revenexx\Enums\ClassificationsReleasesCompareChange;

class ClassificationsReleases extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every switch started, with how far it got.
     *
     * @param ?string $id
     * @param ?string $system
     * @param ?string $fromRelease
     * @param ?string $toRelease
     * @param ?ClassificationsReleasesSwitchesStatus $status
     * @param ?int $total
     * @param ?int $cursor
     * @param ?int $written
     * @param ?int $already
     * @param ?int $skipped
     * @param ?int $failed
     * @param ?string $lastError
     * @param ?string $startedBy
     * @param ?string $finishedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function classificationsReleasesSwitches(?string $id = null, ?string $system = null, ?string $fromRelease = null, ?string $toRelease = null, ?ClassificationsReleasesSwitchesStatus $status = null, ?int $total = null, ?int $cursor = null, ?int $written = null, ?int $already = null, ?int $skipped = null, ?int $failed = null, ?string $lastError = null, ?string $startedBy = null, ?string $finishedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/classifications/release-switches'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($system)) {
            Client::appendQuery($apiQuery, 'system', $system, 'form', true, false);
        }
        if (!is_null($fromRelease)) {
            Client::appendQuery($apiQuery, 'from_release', $fromRelease, 'form', true, false);
        }
        if (!is_null($toRelease)) {
            Client::appendQuery($apiQuery, 'to_release', $toRelease, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($total)) {
            Client::appendQuery($apiQuery, 'total', $total, 'form', true, false);
        }
        if (!is_null($cursor)) {
            Client::appendQuery($apiQuery, 'cursor', $cursor, 'form', true, false);
        }
        if (!is_null($written)) {
            Client::appendQuery($apiQuery, 'written', $written, 'form', true, false);
        }
        if (!is_null($already)) {
            Client::appendQuery($apiQuery, 'already', $already, 'form', true, false);
        }
        if (!is_null($skipped)) {
            Client::appendQuery($apiQuery, 'skipped', $skipped, 'form', true, false);
        }
        if (!is_null($failed)) {
            Client::appendQuery($apiQuery, 'failed', $failed, 'form', true, false);
        }
        if (!is_null($lastError)) {
            Client::appendQuery($apiQuery, 'last_error', $lastError, 'form', true, false);
        }
        if (!is_null($startedBy)) {
            Client::appendQuery($apiQuery, 'started_by', $startedBy, 'form', true, false);
        }
        if (!is_null($finishedAt)) {
            Client::appendQuery($apiQuery, 'finished_at', $finishedAt, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * One switch with its counts and the classes it left alone.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function classificationsReleasesSwitchGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/release-switches/{id}'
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
     * One step of a running switch now instead of at the next scheduled run. A
     * switch that is done or stopped is answered as it is. Takes no body.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsReleasesContinue(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/release-switches/{id}/continue'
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
     * Stops the switch where it is. What it wrote stays. Takes no body.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsReleasesStop(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/classifications/release-switches/{id}/stop'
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
     * The classification service's comparison of two releases (counts of classes
     * new, changed, dropped and kept and of features new and dropped; one page of
     * one list with labels; a dropped class with its successor where the official
     * table names one), and beside each class of a dropped or changed page the
     * number of the tenant's products that carry it in the older release
     * (`products`, one counted read each; null where the products app did not
     * answer). `products_in_from` counts every product classification in the
     * older release; `switch` is the latest switch between the two.
     *
     * @param string $system
     * @param ?string $from
     * @param ?string $to
     * @param ?ClassificationsReleasesCompareKind $kind
     * @param ?ClassificationsReleasesCompareChange $change
     * @param ?string $q
     * @param ?string $lang
     * @param ?int $page
     * @param ?int $perPage
     * @throws RevenexxException
     * @return array
     */
    public function classificationsReleasesCompare(string $system, ?string $from = null, ?string $to = null, ?ClassificationsReleasesCompareKind $kind = null, ?ClassificationsReleasesCompareChange $change = null, ?string $q = null, ?string $lang = null, ?int $page = null, ?int $perPage = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/standards/{system}/compare'
        );

        $apiQuery = [];
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($change)) {
            Client::appendQuery($apiQuery, 'change', $change, 'form', true, false);
        }
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($page)) {
            Client::appendQuery($apiQuery, 'page', $page, 'form', true, false);
        }
        if (!is_null($perPage)) {
            Client::appendQuery($apiQuery, 'per_page', $perPage, 'form', true, false);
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
     * Decision E48, on a person's click only. For every product classification in
     * `from`, the product is given the class of `to` as `derived` (through the
     * products app, as the caller): the tenant's own mapping where it has one,
     * else the official successor; a class with neither is left alone and listed
     * in `unmapped`; a product holding a class of `to` already keeps it. The old
     * classification stays. Works in steps: the first runs at once, the schedule
     * goes on every five minutes, `continue` goes on at once. Answers the switch.
     *
     * @param string $system
     * @param string $from
     * @param string $to
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsReleasesSwitch(string $system, string $from, string $to, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/standards/{system}/switch'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['from'] = $from;
        $apiParams['to'] = $to;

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
