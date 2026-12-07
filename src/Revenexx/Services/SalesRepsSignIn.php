<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\RepMfaFactor;

class SalesRepsSignIn extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthInvitationAccept(string $secret, string $userId, ?string $password = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/invitation'
        );

        $apiParams = [];
        $apiParams['secret'] = $secret;
        $apiParams['user_id'] = $userId;

        if (!is_null($password)) {
            $apiParams['password'] = $password;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthLogin(string $email, string $password): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/login'
        );

        $apiParams = [];
        $apiParams['email'] = $email;
        $apiParams['password'] = $password;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * The rep portal's server calls this with the tenant API key; a rep is a
     * platform user of this tenant, and every sign-in asks for an ACTIVE rep
     * linked to the login. Deletes the session. A session already gone counts as
     * logged out.
     *
     * @param string $sessionId
     * @param string $userId
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthLogout(string $sessionId, string $userId): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/logout'
        );

        $apiParams = [];
        $apiParams['session_id'] = $sessionId;
        $apiParams['user_id'] = $userId;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMagicLinkRequest(string $email, ?string $url = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/magic-link'
        );

        $apiParams = [];
        $apiParams['email'] = $email;

        if (!is_null($url)) {
            $apiParams['url'] = $url;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMagicLinkConfirm(string $secret, string $userId): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/magic-link'
        );

        $apiParams = [];
        $apiParams['secret'] = $secret;
        $apiParams['user_id'] = $userId;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMe(string $sessionId, string $userId): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/me'
        );

        $apiParams = [];
        $apiParams['session_id'] = $sessionId;
        $apiParams['user_id'] = $userId;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMfaChallengeRequest(string $sessionSecret, ?RepMfaFactor $factor = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/mfa/challenge'
        );

        $apiParams = [];
        $apiParams['session_secret'] = $sessionSecret;

        if (!is_null($factor)) {
            $apiParams['factor'] = $factor;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthMfaChallengeConfirm(string $challengeId, string $code, string $sessionSecret): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/mfa/challenge'
        );

        $apiParams = [];
        $apiParams['challenge_id'] = $challengeId;
        $apiParams['code'] = $code;
        $apiParams['session_secret'] = $sessionSecret;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthOtpRequest(string $email): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/otp'
        );

        $apiParams = [];
        $apiParams['email'] = $email;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthOtpConfirm(string $code, string $email): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/otp'
        );

        $apiParams = [];
        $apiParams['code'] = $code;
        $apiParams['email'] = $email;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthRecoveryRequest(string $email, ?string $url = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/recovery'
        );

        $apiParams = [];
        $apiParams['email'] = $email;

        if (!is_null($url)) {
            $apiParams['url'] = $url;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsAuthRecoveryConfirm(string $password, string $secret, string $userId): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/auth/recovery'
        );

        $apiParams = [];
        $apiParams['password'] = $password;
        $apiParams['secret'] = $secret;
        $apiParams['user_id'] = $userId;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * The repair for reps an import wrote without a login: the same linking as
     * the invitation, and no mail at all. Idempotent — a rep who has their
     * login is answered 200 with `kept` and nothing is touched. Telling the rep
     * is the invitation's job.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsIdentity(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/reps/{id}/identity'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsInvite(string $id, ?string $inviter = null, ?string $team = null, ?string $url = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/reps/{id}/invite'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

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

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
