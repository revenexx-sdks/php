<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\LoyaltyMembershipWriteStatus;
use Revenexx\Enums\LoyaltyMembershipPatchStatus;

class LoyaltyMemberships extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?program_id=`, `?contact_id=`, `?organization_id=`, `?tier_id=` or
     * `?tier_code=` (what the audiences rule reads), `?status=active`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $programId
     * @param ?string $holder
     * @param ?string $holderKey
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $tierId
     * @param ?string $tierCode
     * @param ?string $status
     * @param ?string $pointsBalance
     * @param ?string $pointsPeriod
     * @param ?string $pointsLifetime
     * @param ?string $market
     * @param ?string $externalId
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyMembershipsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $programId = null, ?string $holder = null, ?string $holderKey = null, ?string $contactId = null, ?string $organizationId = null, ?string $tierId = null, ?string $tierCode = null, ?string $status = null, ?string $pointsBalance = null, ?string $pointsPeriod = null, ?string $pointsLifetime = null, ?string $market = null, ?string $externalId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/memberships'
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
        if (!is_null($programId)) {
            Client::appendQuery($apiQuery, 'program_id', $programId, 'form', true, false);
        }
        if (!is_null($holder)) {
            Client::appendQuery($apiQuery, 'holder', $holder, 'form', true, false);
        }
        if (!is_null($holderKey)) {
            Client::appendQuery($apiQuery, 'holder_key', $holderKey, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($tierId)) {
            Client::appendQuery($apiQuery, 'tier_id', $tierId, 'form', true, false);
        }
        if (!is_null($tierCode)) {
            Client::appendQuery($apiQuery, 'tier_code', $tierCode, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($pointsBalance)) {
            Client::appendQuery($apiQuery, 'points_balance', $pointsBalance, 'form', true, false);
        }
        if (!is_null($pointsPeriod)) {
            Client::appendQuery($apiQuery, 'points_period', $pointsPeriod, 'form', true, false);
        }
        if (!is_null($pointsLifetime)) {
            Client::appendQuery($apiQuery, 'points_lifetime', $pointsLifetime, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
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
     * Enrols a contact or a company, whichever the programme collects for;
     * without that id the call is refused with 400 `holder_required`. A holder
     * who is already a member gets the existing membership back with 200,
     * whatever its status. A new membership is `active` with no points and
     * answers 201. Of the body only `program_id`, `contact_id`, `organization_id`
     * and `market` are used. A programme that is switched off is refused with 409
     * `program_inactive`, and one in the trash with 409 `in_trash`.
     *
     * @param string $programId
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $market
     * @param ?mixed $metadata
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?LoyaltyMembershipWriteStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyMembershipsCreate(string $programId, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = null, string|\Revenexx\Omitted|null $market = \Revenexx\Omitted::Value, mixed $metadata = null, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?LoyaltyMembershipWriteStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/memberships'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($market !== \Revenexx\Omitted::Value) {
            $apiParams['market'] = $market;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        $apiParams['program_id'] = $programId;
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * What the storefront account page and cart perk hint, the loyalty_tier
     * condition in promotions and the loyalty_tier rule in audiences ask. A
     * contact counts together with its company. Only active memberships of active
     * programmes answer; `tier_codes` lists every tier held.
     *
     * @param ?string $contactId
     * @param ?string $organizationId
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyMembershipsLookup(?string $contactId = null, ?string $organizationId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/memberships/lookup'
        );

        $apiQuery = [];
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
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
     * Deletes a membership for good and lowers the member count of its programme.
     * A membership with point bookings, a bonus agreement or a referral code is
     * refused with 409 `membership_in_use`; set its status to `ended` instead.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyMembershipsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/memberships/{id}'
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
     * Returns one membership with its holder, status, tier and point balances. An
     * unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyMembershipsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/memberships/{id}'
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
     * Changes `status`, `market` or `metadata`; other fields are ignored. A
     * paused membership earns no points or turnover from orders and cannot redeem
     * rewards. Setting `ended` records `ended_at` and is final: a later change of
     * status is refused with 409 `membership_ended`.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $externalId
     * @param ?mixed $externalRefs
     * @param string|\Revenexx\Omitted|null $market
     * @param ?mixed $metadata
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param ?string $programId
     * @param ?mixed $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param ?LoyaltyMembershipPatchStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyMembershipsUpdate(string $id, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, mixed $externalRefs = null, string|\Revenexx\Omitted|null $market = \Revenexx\Omitted::Value, mixed $metadata = null, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, ?string $programId = null, mixed $sourceData = null, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, ?LoyaltyMembershipPatchStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/memberships/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if (!is_null($externalRefs)) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($market !== \Revenexx\Omitted::Value) {
            $apiParams['market'] = $market;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if (!is_null($programId)) {
            $apiParams['program_id'] = $programId;
        }
        if (!is_null($sourceData)) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * A credit or a debit with a reason. A debit never takes the balance below
     * zero. A `key` makes a retry book once.
     *
     * @param string $id
     * @param int $points
     * @param string $reason
     * @param ?string $key
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyMembershipsAdjust(string $id, int $points, string $reason, ?string $key = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/memberships/{id}/adjust'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        $apiParams['points'] = $points;
        $apiParams['reason'] = $reason;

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
     * Every tier of the programme, lowest first, with how far the member has come
     * towards it: points of this period for a points programme, this year's
     * turnover through the agreement for a turnover bonus. Reached tiers say so,
     * the next says how much is missing. No tiers, or no agreement this year,
     * answers no rows.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyMembershipsProgress(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/memberships/{id}/progress'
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
     * Answers the active code of the membership, making one on first ask. A
     * company membership names the person who refers with `contact_id`.
     *
     * @param string $id
     * @param ?string $contactId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyMembershipsReferralCode(string $id, ?string $contactId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/memberships/{id}/referral-code'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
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
