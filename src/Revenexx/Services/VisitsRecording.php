<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\RecordingPolicyUpdateCheckIn;
use Revenexx\Enums\RecordingPolicyUpdateOnSwitchOff;

class VisitsRecording extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The tenant's one recording policy, created with the defaults on first read.
     *
     * @throws RevenexxException
     * @return array
     */
    public function visitsRecordingList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/recording-policies'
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
     * The one policy.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function visitsRecordingGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/recording-policies/{id}'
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
     * Cockpit users only. Switching a recording off needs on_switch_off: keep
     * (until the retention period ends) or delete (now); without it 422
     * choice_required. Recording stops at once.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $changedBy
     * @param ?RecordingPolicyUpdateCheckIn $checkIn
     * @param RecordingPolicyUpdateOnSwitchOff|\Revenexx\Omitted|null $onSwitchOff
     * @param ?bool $recordTimes
     * @param ?int $retentionDays
     * @param ?bool $storeCoordinates
     * @param ?int $version
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsRecordingUpdate(string $id, string|\Revenexx\Omitted|null $changedBy = \Revenexx\Omitted::Value, ?RecordingPolicyUpdateCheckIn $checkIn = null, RecordingPolicyUpdateOnSwitchOff|\Revenexx\Omitted|null $onSwitchOff = \Revenexx\Omitted::Value, ?bool $recordTimes = null, ?int $retentionDays = null, ?bool $storeCoordinates = null, ?int $version = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/visits/recording-policies/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($changedBy !== \Revenexx\Omitted::Value) {
            $apiParams['changed_by'] = $changedBy;
        }
        if (!is_null($checkIn)) {
            $apiParams['check_in'] = $checkIn;
        }
        if ($onSwitchOff !== \Revenexx\Omitted::Value) {
            $apiParams['on_switch_off'] = $onSwitchOff;
        }
        if (!is_null($recordTimes)) {
            $apiParams['record_times'] = $recordTimes;
        }
        if (!is_null($retentionDays)) {
            $apiParams['retention_days'] = $retentionDays;
        }
        if (!is_null($storeCoordinates)) {
            $apiParams['store_coordinates'] = $storeCoordinates;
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
}
