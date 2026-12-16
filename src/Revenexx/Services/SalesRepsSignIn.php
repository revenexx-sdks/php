<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\RepSignInDecision;
use Revenexx\Enums\RepMfaFactor;

class SalesRepsSignIn extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The authenticator app reads the rep's open requests, newest first: when a
     * push arrives, and when it is opened. Called with the rep's person token of
     * the client `authenticator`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthApprovalsRead(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/approvals'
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
     * The authenticator app answers one request. `approve` takes the number the
     * rep tapped and the authenticator's current code: the right number and a
     * valid code approve the sign-in; a wrong number ends the request. `deny`
     * ends it, mails the rep, and records the attempt (the event
     * `approval.denied`).
     *
     * @param string $id
     * @param RepSignInDecision $decision
     * @param ?string $code
     * @param ?int $number
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthApprovalsAnswer(string $id, RepSignInDecision $decision, ?string $code = null, ?int $number = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/auth/approvals/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        $apiParams['decision'] = $decision;

        if (!is_null($number)) {
            $apiParams['number'] = $number;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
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
     * A sign-in route for the client `authenticator` only (the gateway refuses it
     * to every other client): the phone that scanned the setup QR code redeems
     * `rx_enrol` and is signed in as the rep, for the approval routes and its
     * push device. Valid ten minutes, once. The session it opens has no maximum
     * age here (the gateway ends it after 90 days without use) and ends when the
     * authenticator is removed.
     *
     * @param string $enrolment
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthEnrol(string $enrolment, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/enrol'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['enrolment'] = $enrolment;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. The invitation's link proves the mailbox; the password
     * chosen here is the login's from now on. Signs nobody in — the rep signs
     * in afterwards. In a tenant that switched password sign-in off, no password
     * is taken and the rep signs in with a link or a code.
     *
     * @param string $secret
     * @param string $userId
     * @param ?string $password
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthInvitationAccept(string $secret, string $userId, ?string $password = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/invitation'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($password)) {
            $apiParams['password'] = $password;
        }
        $apiParams['secret'] = $secret;
        $apiParams['user_id'] = $userId;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. The identity service checks the password; a wrong one,
     * an address nobody holds, a blocked login and a login with no active rep —
     * a shop buyer's, a deactivated rep's — all get the same 401. With the
     * tenant's second factor on, the code is mailed here and the answer is
     * `mfa_required: true` with a session `me` refuses until the code is
     * confirmed. Where the tenant allows only the authenticator and the rep has
     * none, the mailed code opens a sign-in for the authenticator's setup only,
     * which the answer says with `authenticator_setup_required: true`; an app is
     * refused with 403 instead and nothing is mailed.
     *
     * @param string $email
     * @param string $password
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthLogin(string $email, string $password, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/login'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['email'] = $email;
        $apiParams['password'] = $password;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Deletes the session. A session already gone counts as
     * logged out.
     *
     * @param string $sessionId
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthLogout(string $sessionId, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/logout'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['session_id'] = $sessionId;
        $apiParams['user_id'] = $userId;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Mails a link valid for an hour, usable once, to an
     * address that belongs to an active rep's login; every other address gets the
     * same answer and no mail. It never creates a login. A login holds one live
     * link or code: a new one voids the one before it; it no longer touches an
     * open invitation or new-password link.
     *
     * @param string $email
     * @param ?string $url
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMagicLinkRequest(string $email, ?string $url = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/magic-link'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['email'] = $email;

        if (!is_null($url)) {
            $apiParams['url'] = $url;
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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Redeems the link once. The link proves the mailbox, so
     * it satisfies the second factor too. Where the tenant allows only the
     * authenticator (`mfa_methods: ["totp"]`), the mailbox completes nothing: a
     * rep with an authenticator is answered `mfa_required: true` and owes its
     * code or the phone, and a rep without one gets a sign-in for the
     * authenticator's setup only (`authenticator_setup_required: true`, no `rep`;
     * an app is refused with 403).
     *
     * @param string $secret
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMagicLinkConfirm(string $secret, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/magic-link'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['secret'] = $secret;
        $apiParams['user_id'] = $userId;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Asked by the portal's server on every request, so
     * deactivating a rep, blocking their login and the tenant's maximum session
     * age take effect on the next one. Answers the rep's own record and nothing
     * about any other rep. It is not a resolver the gateway calls, and nothing
     * outside this app is narrowed by it.
     *
     * @param string $sessionId
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMe(string $sessionId, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/me'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['session_id'] = $sessionId;
        $apiParams['user_id'] = $userId;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. For a password sign-in that owes a second factor, by a
     * rep whose authenticator app is signed in (`methods` holds `approve`):
     * creates a request valid 90 seconds with three numbers, pushes it to the
     * rep's phone, and answers the number the surface shows. Poll with PUT. The
     * waiting session's secret is not stored.
     *
     * @param string $sessionSecret
     * @param ?string $ip
     * @param ?string $userAgent
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMfaApprovalRequest(string $sessionSecret, ?string $ip = null, ?string $userAgent = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/mfa/approval'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($ip)) {
            $apiParams['ip'] = $ip;
        }
        $apiParams['session_secret'] = $sessionSecret;

        if (!is_null($userAgent)) {
            $apiParams['user_agent'] = $userAgent;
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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. The surface polls this every few seconds. `approved`
     * completes the sign-in as a confirmed code does: the answer carries the rep
     * and the session, without its secret, and `me` accepts the session from now
     * on. `denied` shows "Sign-in rejected"; `wrong_number` and `expired` end the
     * request, and the rep can ask again or type a code.
     *
     * @param string $requestId
     * @param string $sessionSecret
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMfaApprovalConfirm(string $requestId, string $sessionSecret, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/mfa/approval'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['request_id'] = $requestId;
        $apiParams['session_secret'] = $sessionSecret;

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
     * A signed-in rep sets up their own authenticator: the rep portal's server
     * asserts the rep, or the Sales Companion calls with the rep's person token.
     * The authenticator is the identity service's TOTP factor of the rep's login.
     * A confirmed authenticator goes only with fresh proof (`code`, see 202), and
     * the rep is mailed. Removes the authenticator from the rep's login, ends
     * every phone that signed in with its QR code — their next refresh is
     * refused, and their push device goes with the sign-in — and ends any
     * request still waiting for the phone. Removing none is not an error.
     *
     * @param ?string $challengeId
     * @param ?string $code
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMfaAuthenticatorDelete(?string $challengeId = null, ?string $code = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/mfa/authenticator'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($challengeId)) {
            $apiParams['challenge_id'] = $challengeId;
        }

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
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
     * A signed-in rep sets up their own authenticator: the rep portal's server
     * asserts the rep, or the Sales Companion calls with the rep's person token.
     * The authenticator is the identity service's TOTP factor of the rep's login.
     * A rep who already has a confirmed authenticator replaces it only with fresh
     * proof (`code`, see 202); the old one is removed, its phone signed out, and
     * the rep mailed. Answers the `otpauth://` link the surface shows as a QR
     * code: the standard parameters under the tenant's name, plus
     * `rx_kind=gateway`, `rx_push` (the gateway's base URL), `rx_enrol` (a
     * one-time enrolment token, ten minutes), `rx_tenant` (the tenant) and
     * `rx_tenant_name`. The rep portal's server may instead send `session_secret`
     * without asserting a rep: that is the way for a sign-in that opens only the
     * setup. Any authenticator app reads the code; the revenexx Authenticator
     * also signs in with `rx_enrol` (POST /sales-reps/auth/enrol) to receive
     * sign-in requests. The authenticator counts only once it is confirmed with a
     * code (PUT). A new setup replaces one never confirmed, and signs out a phone
     * that enrolled with it. ⚠ The link carries the secret: show it, never log
     * it.
     *
     * @param ?string $challengeId
     * @param ?string $code
     * @param ?string $sessionSecret
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMfaAuthenticatorCreate(?string $challengeId = null, ?string $code = null, ?string $sessionSecret = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/mfa/authenticator'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($challengeId)) {
            $apiParams['challenge_id'] = $challengeId;
        }

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }

        if (!is_null($sessionSecret)) {
            $apiParams['session_secret'] = $sessionSecret;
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
     * A signed-in rep sets up their own authenticator: the rep portal's server
     * asserts the rep, or the Sales Companion calls with the rep's person token.
     * The authenticator is the identity service's TOTP factor of the rep's login.
     * Confirms the authenticator set up by POST with a code it shows; from here
     * it is a second factor the rep may give, and the rep is mailed that it was
     * added. Wrong codes count toward the limit. The rep portal's server may
     * instead send `session_secret` without asserting a rep: that is the way for
     * a sign-in that opens only the setup. Confirming does not make such a
     * sign-in whole: where only the authenticator is allowed it then owes the
     * authenticator's code like any sign-in of a rep who has one (`mfa_required:
     * true` in the answer; POST and PUT /sales-reps/auth/mfa/challenge with
     * `factor: totp`).
     *
     * @param string $code
     * @param ?string $sessionSecret
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMfaAuthenticatorConfirm(string $code, ?string $sessionSecret = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/mfa/authenticator'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;

        if (!is_null($sessionSecret)) {
            $apiParams['session_secret'] = $sessionSecret;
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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. With `factor: email` (the default) a code is mailed
     * for the half-finished sign-in — again, or for the first time where the
     * sign-in mailed none because the rep has an authenticator. With `factor:
     * totp` nothing is mailed: the challenge names what the authenticator's code
     * answers. Needs that sign-in's session secret.
     *
     * @param string $sessionSecret
     * @param ?RepMfaFactor $factor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMfaChallengeRequest(string $sessionSecret, ?RepMfaFactor $factor = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/mfa/challenge'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($factor)) {
            $apiParams['factor'] = $factor;
        }
        $apiParams['session_secret'] = $sessionSecret;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Completes the sign-in the password started: from here
     * `me` accepts the session. Does not answer the secret again — the portal's
     * server already holds it. Where the tenant allows only the authenticator and
     * the rep has none, the mailed code completes a sign-in for the
     * authenticator's setup only: `authenticator_setup_required: true` and no
     * `rep` (an app is refused with 403 and the sign-in ended).
     *
     * @param string $challengeId
     * @param string $code
     * @param string $sessionSecret
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMfaChallengeConfirm(string $challengeId, string $code, string $sessionSecret, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/mfa/challenge'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['challenge_id'] = $challengeId;
        $apiParams['code'] = $code;
        $apiParams['session_secret'] = $sessionSecret;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Mails a code valid for fifteen minutes — six digits,
     * or six characters from 0-9 and a-f where the tenant's `otp_code_format`
     * setting says `alphanumeric` or while the identity service has not confirmed
     * the limits that make six digits safe — to an address that belongs to an
     * active rep's login — for a mailbox on another device, or an app shell a
     * link will not open in. Every other address gets the same answer and no
     * mail.
     *
     * @param string $email
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthOtpRequest(string $email, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/otp'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['email'] = $email;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Redeemed with the address the code went to, because
     * the request never answered an id. Usable once; satisfies the second factor.
     * A code takes five wrong tries; after them it is void, even when right,
     * until a new one is asked for. Ten wrong tries of a login's codes within an
     * hour have every code of the login refused until the hour has passed; a
     * sign-in link still works. A login holds one live link or code: asking for a
     * new one voids the one before it. A void code is refused in the same words
     * as a wrong one. Where the tenant allows only the authenticator
     * (`mfa_methods: ["totp"]`), the mailbox completes nothing: a rep with an
     * authenticator is answered `mfa_required: true` and owes its code or the
     * phone, and a rep without one gets a sign-in for the authenticator's setup
     * only (`authenticator_setup_required: true`, no `rep`; an app is refused
     * with 403).
     *
     * @param string $code
     * @param string $email
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthOtpConfirm(string $code, string $email, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/otp'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        $apiParams['email'] = $email;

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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Mails a link valid for an hour to an address that
     * belongs to an active rep's login; every other address gets the same answer
     * and no mail.
     *
     * @param string $email
     * @param ?string $url
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthRecoveryRequest(string $email, ?string $url = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/recovery'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['email'] = $email;

        if (!is_null($url)) {
            $apiParams['url'] = $url;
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
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Redeems the link once and sets the password. Signs
     * nobody in: the rep signs in with the new password afterwards.
     *
     * @param string $password
     * @param string $secret
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthRecoveryConfirm(string $password, string $secret, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/recovery'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['password'] = $password;
        $apiParams['secret'] = $secret;
        $apiParams['user_id'] = $userId;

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
     * The repair for reps an import wrote without a login: the same linking as
     * the invitation, and no mail at all. Idempotent — a rep who has their
     * login is answered 200 with `kept` and nothing is touched. Telling the rep
     * is the invitation's job.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsIdentity(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/reps/{id}/identity'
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
     * The one call that tells a rep anything: creating or importing a rep mails
     * nobody. It links the platform user that already holds the rep's address, or
     * creates one, then mails a link valid for seven days to the page that sets
     * the password (PUT /sales-reps/auth/invitation). Repeatable; each call mails
     * a new link. A mail that did not go out is a 502 — the login stays linked,
     * and the call can simply be repeated.
     *
     * @param string $id
     * @param ?string $inviter
     * @param ?string $team
     * @param ?string $url
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsInvite(string $id, ?string $inviter = null, ?string $team = null, ?string $url = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/reps/{id}/invite'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($inviter)) {
            $apiParams['inviter'] = $inviter;
        }

        if (!is_null($team)) {
            $apiParams['team'] = $team;
        }

        if (!is_null($url)) {
            $apiParams['url'] = $url;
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
