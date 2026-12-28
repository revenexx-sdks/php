<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class LoyaltyReferrals extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?membership_id=`, `?contact_id=`, `?code=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $membershipId
     * @param ?string $contactId
     * @param ?string $code
     * @param ?string $uses
     * @param ?string $active
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyReferralsCodesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $membershipId = null, ?string $contactId = null, ?string $code = null, ?string $uses = null, ?string $active = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/referral-codes'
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
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($uses)) {
            Client::appendQuery($apiQuery, 'uses', $uses, 'form', true, false);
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
     * Returns one referral code with its member, how often it was claimed and
     * whether it is active. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyReferralsCodesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/referral-codes/{id}'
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
     * Switches a referral code off, so a new claim of it answers 404
     * `unknown_code`. Referrals already claimed carry on. The next request for
     * the code of that membership makes a new one. A code that is already off is
     * returned unchanged.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyReferralsCodesDeactivate(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/referral-codes/{id}/deactivate'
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
     * Filter `?state=`, `?referrer_contact_id=`, `?referee_contact_id=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $referralCodeId
     * @param ?string $referrerMembershipId
     * @param ?string $referrerContactId
     * @param ?string $refereeContactId
     * @param ?string $state
     * @param ?string $orderId
     * @param ?string $reason
     * @param ?string $refereeVoucherCode
     * @param ?string $referrerVoucherCode
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyReferralsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $referralCodeId = null, ?string $referrerMembershipId = null, ?string $referrerContactId = null, ?string $refereeContactId = null, ?string $state = null, ?string $orderId = null, ?string $reason = null, ?string $refereeVoucherCode = null, ?string $referrerVoucherCode = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/referrals'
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
        if (!is_null($referralCodeId)) {
            Client::appendQuery($apiQuery, 'referral_code_id', $referralCodeId, 'form', true, false);
        }
        if (!is_null($referrerMembershipId)) {
            Client::appendQuery($apiQuery, 'referrer_membership_id', $referrerMembershipId, 'form', true, false);
        }
        if (!is_null($referrerContactId)) {
            Client::appendQuery($apiQuery, 'referrer_contact_id', $referrerContactId, 'form', true, false);
        }
        if (!is_null($refereeContactId)) {
            Client::appendQuery($apiQuery, 'referee_contact_id', $refereeContactId, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($orderId)) {
            Client::appendQuery($apiQuery, 'order_id', $orderId, 'form', true, false);
        }
        if (!is_null($reason)) {
            Client::appendQuery($apiQuery, 'reason', $reason, 'form', true, false);
        }
        if (!is_null($refereeVoucherCode)) {
            Client::appendQuery($apiQuery, 'referee_voucher_code', $refereeVoucherCode, 'form', true, false);
        }
        if (!is_null($referrerVoucherCode)) {
            Client::appendQuery($apiQuery, 'referrer_voucher_code', $referrerVoucherCode, 'form', true, false);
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
     * The storefront calls it at sign-up. Records the referral and, when the
     * tenant set one, issues a welcome voucher. Claiming the same code again
     * answers the first claim.
     *
     * @param string $code
     * @param string $contactId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyReferralsClaim(string $code, string $contactId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/loyalty/referrals/claim'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        $apiParams['contact_id'] = $contactId;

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
     * Returns one referral: who referred whom, its state, the qualifying order
     * and the voucher codes. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyReferralsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/referrals/{id}'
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
     * Rejects a referral that is `pending` or `qualified` and keeps the reason.
     * Any other state is refused with 409 `referral_closed`, and a missing reason
     * with 400. The referred person cannot claim another code afterwards.
     * Vouchers already issued are not withdrawn.
     *
     * @param string $id
     * @param string $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyReferralsReject(string $id, string $reason, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/referrals/{id}/reject'
        );

        $apiQuery = [];

        $apiParams = [];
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
     * For a referral that qualified while promotions could not issue the voucher.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function loyaltyReferralsReward(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/loyalty/referrals/{id}/reward'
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
}
