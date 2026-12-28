<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class LoyaltyPoints extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The ledger. Filter `?membership_id=`, `?kind=`, `?order_id=`. Read-only.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $membershipId
     * @param ?string $entryKey
     * @param ?string $kind
     * @param ?string $points
     * @param ?string $remaining
     * @param ?string $orderId
     * @param ?string $rewardId
     * @param ?string $redemptionId
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyPointsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $membershipId = null, ?string $entryKey = null, ?string $kind = null, ?string $points = null, ?string $remaining = null, ?string $orderId = null, ?string $rewardId = null, ?string $redemptionId = null, ?string $reason = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/point-ledger'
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
        if (!is_null($membershipId)) {
            Client::appendQuery($apiQuery, 'membership_id', $membershipId, 'form', true, false);
        }
        if (!is_null($entryKey)) {
            Client::appendQuery($apiQuery, 'entry_key', $entryKey, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($points)) {
            Client::appendQuery($apiQuery, 'points', $points, 'form', true, false);
        }
        if (!is_null($remaining)) {
            Client::appendQuery($apiQuery, 'remaining', $remaining, 'form', true, false);
        }
        if (!is_null($orderId)) {
            Client::appendQuery($apiQuery, 'order_id', $orderId, 'form', true, false);
        }
        if (!is_null($rewardId)) {
            Client::appendQuery($apiQuery, 'reward_id', $rewardId, 'form', true, false);
        }
        if (!is_null($redemptionId)) {
            Client::appendQuery($apiQuery, 'redemption_id', $redemptionId, 'form', true, false);
        }
        if (!is_null($reason)) {
            Client::appendQuery($apiQuery, 'reason', $reason, 'form', true, false);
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
     * Returns one entry of the point ledger: the signed points, why and when they
     * moved, and for a credit what is left of it and when that expires. An
     * unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyPointsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/point-ledger/{id}'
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
     * What the journeys award_points step calls. Names the member by membership,
     * contact or company (`program_code` when the holder collects in several
     * programmes). A `key` makes a retry book once.
     *
     * @param int $points
     * @param ?string $contactId
     * @param ?string $key
     * @param ?string $membershipId
     * @param ?string $organizationId
     * @param ?string $programCode
     * @param ?string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyPointsAward(int $points, ?string $contactId = null, ?string $key = null, ?string $membershipId = null, ?string $organizationId = null, ?string $programCode = null, ?string $reason = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/points/award'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        if (!is_null($membershipId)) {
            $apiParams['membership_id'] = $membershipId;
        }
        if (!is_null($organizationId)) {
            $apiParams['organization_id'] = $organizationId;
        }
        $apiParams['points'] = $points;
        if (!is_null($programCode)) {
            $apiParams['program_code'] = $programCode;
        }
        if (!is_null($reason)) {
            $apiParams['reason'] = $reason;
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
