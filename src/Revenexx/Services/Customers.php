<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AuthMfaChallengeRequestFactor;

class Customers extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The same token `POST /customers/auth/magic-link` mints, answered WITH its
     * secret instead of mailed — for a buyer another system has already
     * authenticated and who therefore has no mailbox to check and no link to
     * click. Punchout is the caller it exists for: an ERP hands its user over,
     * this app decides whether that buyer may sign in, and the secret is redeemed
     * through `PUT /customers/auth/magic-link` exactly as a mailed one is. Which
     * is also why the method checked is the magic-link one: a store with
     * `login_magic_link` off cannot redeem what this mints. Nothing is delivered,
     * no account is founded (an address nobody holds is a 404 here, not a
     * registration) and no `contact_event` is written — signing in is
     * mechanics, and this app keeps it off the event bus. Not callable from a
     * browser or a storefront: `handoff_key` is an operations secret configured
     * on the calling app, and a deployment that has none has this capability
     * switched off.
     *
     * @param string $handoffKey
     * @param string|\Revenexx\Omitted|null $actingRep
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $email
     * @param string|\Revenexx\Omitted|null $impersonationId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthHandoff(string $handoffKey, string|\Revenexx\Omitted|null $actingRep = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $email = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $impersonationId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/handoff'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actingRep !== \Revenexx\Omitted::Value) {
            $apiParams['acting_rep'] = $actingRep;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($email !== \Revenexx\Omitted::Value) {
            $apiParams['email'] = $email;
        }
        $apiParams['handoff_key'] = $handoffKey;
        if ($impersonationId !== \Revenexx\Omitted::Value) {
            $apiParams['impersonation_id'] = $impersonationId;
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
     * An identifier — email address, username or customer number, as the shop
     * allows — and a password go in; a session and the CONTACT behind it come
     * back, so a storefront knows in one call both that the buyer is signed in
     * and who they are. The session is minted server-side rather than handed back
     * from the credential check, because the account route hides the session
     * secret from non-privileged responses and a trusted BFF needs it.
     * `permissions` carries the buyer's effective grants, so a BFF does not need
     * a second call to decide what to render.
     *
     * @param string $password
     * @param ?string $email
     * @param ?string $identifier
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthLogin(string $password, ?string $email = null, ?string $identifier = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/login'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($email)) {
            $apiParams['email'] = $email;
        }
        if (!is_null($identifier)) {
            $apiParams['identifier'] = $identifier;
        }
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
     * Ends ONE session — the buyer signs out on this device and stays signed in
     * on the others, because the session id is what is revoked and not the
     * account. The contact row is untouched: signing out is not blocking, and a
     * caller wanting the second thing wants `status: "blocked"` on the contact
     * instead. Both ids come from what `/customers/auth/login` answered, and a
     * BFF should drop its own cookie whatever this answers — the session is
     * unusable afterwards either way.
     *
     * @param string $sessionId
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthLogout(string $sessionId, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/logout'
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
     * Sign in without a password: a link goes to the address, and `PUT
     * /customers/auth/magic-link` turns it into a session. Only a buyer this shop
     * holds, with a login of its own, who may sign in is sent one. For anybody
     * else — an address nobody holds, a contact with no login, a blocked buyer
     * or company, an undecided application, a buyer whose company switched
     * sign-in links off — nothing is created and nothing is sent, and the
     * answer is the same 201 in the same shape, so it cannot be used to find out
     * who is a customer. It never founds an account. The address is matched
     * without regard to case or the spaces around it, and the link goes to the
     * address as the contact holds it. The mail is this shop's own template
     * through the messaging service; the secret is not in this response, only in
     * the link. A login holds one live link or code at a time: asking for a new
     * one voids the one before it. A login is sent at most three links and codes
     * together in ten minutes; a request over that mints nothing and mails
     * nothing, so the link or code the buyer already holds stays good, and is
     * answered exactly like any other request.
     *
     * @param string $email
     * @param string $url
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthMagicLink(string $email, string $url, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/magic-link'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['email'] = $email;
        $apiParams['url'] = $url;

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
     * The buyer clicked the link and the storefront read `userId` and `secret`
     * out of it. Answers exactly what a password login answers — session,
     * contact and effective grants — because a shop must not have to branch on
     * how somebody signed in.
     *
     * @param string $secret
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthMagicLinkConfirm(string $secret, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/magic-link'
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
     * The platform user, the customer record mirrored against it and the
     * effective grants, in one call. The expected caller is a trusted storefront
     * BFF holding the session on the buyer's behalf, which is why the ids travel
     * in the body rather than in a browser-facing header. The grants are derived
     * here on every call rather than returned from anywhere they could be cached,
     * so a role changed a second ago is already reflected.
     *
     * @param string $sessionId
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthMe(string $sessionId, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/me'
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
     * Between the password and the finished session: the buyer has proved one
     * thing and is asked for another. Takes the session the password sign-in
     * answered, and challenges the user that session belongs to; a user named by
     * the caller is not read. Until the session checks out nothing is read about
     * anybody and nothing is mailed. Answered through `PUT
     * /customers/auth/mfa/challenge` with the same session. Needs a platform
     * build that returns the challenge code; without one there is no way to read
     * what to send, and the call answers 502 rather than mailing an empty
     * challenge.
     *
     * @param string $sessionSecret
     * @param AuthMfaChallengeRequestFactor|\Revenexx\Omitted|null $factor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthMfaChallenge(string $sessionSecret, AuthMfaChallengeRequestFactor|\Revenexx\Omitted|null $factor = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/mfa/challenge'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($factor !== \Revenexx\Omitted::Value) {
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
     * The code the buyer typed, against the challenge it was sent for. The
     * session becomes fully authenticated when this answers, and the answer is
     * the one every completed sign-in gives: the session (without its secret,
     * which the caller already holds) and the contact.
     *
     * @param string $challengeId
     * @param string $code
     * @param string $sessionSecret
     * @param string|\Revenexx\Omitted|null $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthMfaChallengeConfirm(string $challengeId, string $code, string $sessionSecret, string|\Revenexx\Omitted|null $userId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/mfa/challenge'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['challenge_id'] = $challengeId;
        $apiParams['code'] = $code;
        $apiParams['session_secret'] = $sessionSecret;
        if ($userId !== \Revenexx\Omitted::Value) {
            $apiParams['user_id'] = $userId;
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
     * The same token as the sign-in link, delivered as a short code instead —
     * for a buyer on a phone, where leaving for a mail client and coming back
     * loses the checkout they were in the middle of. Six digits by default; six
     * characters from 0-9 and a-f where the shop's `otp_code_format` setting says
     * `alphanumeric`, and also while the identity service has not confirmed the
     * limits that make six digits safe. Redeemed with `PUT /customers/auth/otp`.
     * Sent under the same rule as the link: only to a buyer who may sign in, and
     * for anybody else nothing is created or sent while the answer looks exactly
     * the same. A login is sent at most three links and codes together in ten
     * minutes; a request over that mints nothing and mails nothing, so the link
     * or code the buyer already holds stays good, and is answered exactly like
     * any other request.
     *
     * @param string $email
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthOtp(string $email, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/otp'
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
     * The code the buyer typed, plus the address it was asked for. Answers
     * exactly what a password login answers — session, contact and effective
     * grants — so a storefront never has to branch on how somebody signed in.
     * The code is spent on first use and expires, so a second attempt with the
     * same one is a 401 rather than a second session. Spaces in the typed code
     * and the case of its letters do not matter, and a code mailed before the
     * shop changed its code format still works until it expires. A code takes
     * five wrong tries; after them it is void, even when right, until a new one
     * is asked for, and it is refused in the same words as a wrong code. Ten
     * wrong tries of a login within an hour, sent through either sign-in route,
     * have every code of it refused until the hour has passed; a sign-in link
     * still signs in. Asking for a new code, or a new link, voids the one before
     * it.
     *
     * @param string $email
     * @param string $secret
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthOtpConfirm(string $email, string $secret, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/otp'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['email'] = $email;
        $apiParams['secret'] = $secret;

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
     * Step one of two: a link goes to the address given, and `PUT
     * /customers/auth/recovery` is what the buyer's browser comes back to. The
     * identity service mints the token; the MAIL is this shop's own — the
     * tenant's template, layout, language and sending domain, through the
     * messaging service. The secret is NOT in this answer: it exists only inside
     * the mailed link, which is the whole point of the two-step shape, and
     * echoing it here would make the mail decorative. One thing about the contact
     * CAN change: a buyer this shop holds who carries no platform login — an
     * address written straight into the record by an import — is given one
     * here, because the alternative is telling the one person who cannot help
     * themselves that no account exists, with no other way in. Only a buyer who
     * may sign in is given one: a blocked buyer, an application not yet approved
     * and a contact in the trash get none. A login under the user this app mints
     * for the address that no buyer names is deleted and replaced, never taken
     * over. The address is matched without regard to case or the spaces around
     * it, and the mail goes to the address as the contact holds it. Nothing else
     * about the contact moves, and the password only moves in step two.
     *
     * @param string $email
     * @param string $url
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthRecovery(string $email, string $url, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/recovery'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['email'] = $email;
        $apiParams['url'] = $url;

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
     * Step two: the `userId` and `secret` the mailed link carried, plus the
     * password the buyer just typed. The secret is spent on first use and
     * expires, so a link cannot be replayed and a second attempt with the same
     * one is a 401 rather than a second password change. The new password is in
     * effect the moment this answers; what happens to sessions opened with the
     * old one is the identity service's policy, not this app's.
     *
     * @param string $password
     * @param string $secret
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthRecoveryConfirm(string $password, string $secret, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/recovery'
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
     * One call writes the whole buyer: the contact this app is the system of
     * record for, and the platform user behind its login. When the body names a
     * company it also FOUNDS one — an organization, mirrored into platform auth
     * as a team, with this contact as its admin. The tenant setting
     * registration_mode decides what a registration IS. 'open' (the default,
     * unchanged behaviour) creates a finished account:
     * registration_status='approved', status='active', login works.
     * 'approval_required' creates an APPLICATION: registration_status='pending',
     * status='invited', the platform user exists with the applicant's own
     * password but is DISABLED, and a newly founded organization is parked as
     * 'blocked' — check `approval_required` in the response and show a 'we will
     * get back to you' screen instead of logging the buyer in. The registration
     * gates below are all evaluated BEFORE anything is written, and a failure
     * after that point rolls the organization and the contact back together.
     *
     * @param string $email
     * @param string $password
     * @param array|\Revenexx\Omitted|null $billingAddress
     * @param string|\Revenexx\Omitted|null $customerNumber
     * @param string|\Revenexx\Omitted|null $firstName
     * @param string|\Revenexx\Omitted|null $jobTitle
     * @param string|\Revenexx\Omitted|null $lastName
     * @param string|\Revenexx\Omitted|null $locale
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $organizationName
     * @param string|\Revenexx\Omitted|null $phone
     * @param string|\Revenexx\Omitted|null $salutation
     * @param string|\Revenexx\Omitted|null $url
     * @param string|\Revenexx\Omitted|null $vatId
     * @param string|\Revenexx\Omitted|null $verificationUrl
     * @param string|\Revenexx\Omitted|null $customerGroup
     * @param string|\Revenexx\Omitted|null $legalForm
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthRegister(string $email, string $password, array|\Revenexx\Omitted|null $billingAddress = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerNumber = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $firstName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $jobTitle = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $lastName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $locale = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $organizationName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $phone = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $salutation = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $url = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $vatId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $verificationUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $customerGroup = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $legalForm = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/register'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($billingAddress !== \Revenexx\Omitted::Value) {
            $apiParams['billing_address'] = $billingAddress;
        }
        if ($customerGroup !== \Revenexx\Omitted::Value) {
            $apiParams['customer_group'] = $customerGroup;
        }
        if ($customerNumber !== \Revenexx\Omitted::Value) {
            $apiParams['customer_number'] = $customerNumber;
        }
        $apiParams['email'] = $email;
        if ($firstName !== \Revenexx\Omitted::Value) {
            $apiParams['first_name'] = $firstName;
        }
        if ($jobTitle !== \Revenexx\Omitted::Value) {
            $apiParams['job_title'] = $jobTitle;
        }
        if ($lastName !== \Revenexx\Omitted::Value) {
            $apiParams['last_name'] = $lastName;
        }
        if ($legalForm !== \Revenexx\Omitted::Value) {
            $apiParams['legal_form'] = $legalForm;
        }
        if ($locale !== \Revenexx\Omitted::Value) {
            $apiParams['locale'] = $locale;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($organizationName !== \Revenexx\Omitted::Value) {
            $apiParams['organization_name'] = $organizationName;
        }
        $apiParams['password'] = $password;
        if ($phone !== \Revenexx\Omitted::Value) {
            $apiParams['phone'] = $phone;
        }
        if ($salutation !== \Revenexx\Omitted::Value) {
            $apiParams['salutation'] = $salutation;
        }
        if ($url !== \Revenexx\Omitted::Value) {
            $apiParams['url'] = $url;
        }
        if ($vatId !== \Revenexx\Omitted::Value) {
            $apiParams['vat_id'] = $vatId;
        }
        if ($verificationUrl !== \Revenexx\Omitted::Value) {
            $apiParams['verification_url'] = $verificationUrl;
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
     * Confirm that the address belongs to the buyer. Needs no session: the
     * verification is created through the identity service's users surface,
     * because its account counterpart reads the authenticated user and a caller
     * authenticating AS the user cannot see the secret it just created. The buyer
     * still confirms with their own session, through `PUT
     * /customers/auth/verification` — only the creation moved. Send it right
     * after a registration, or from an account page.
     *
     * @param string $url
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthVerification(string $url, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/verification'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['url'] = $url;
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
     * The `userId` and `secret` the mailed link carried. The address counts as
     * confirmed the moment this answers; the secret is spent, so the link cannot
     * be replayed.
     *
     * @param string $secret
     * @param string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersAuthVerificationConfirm(string $secret, string $userId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/auth/verification'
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
     * The capability the API gateway calls to turn whoever is acting into the
     * permission set it forwards to every other app as X-Revenexx-Permissions.
     * This app is the platform's role provider (manifest#provides_roles), and
     * this is the hot path of every attributed request — one contact read plus
     * the tenant's role map. Send EXACTLY ONE of two references. `contact_id` is
     * the storefront plane: a BFF holding the tenant API key asserted a contact,
     * and the gateway is resolving the assertion. `user_id` is the authenticated
     * plane (RAD-12): the gateway verified a person's own Zitadel token and is
     * resolving its subject against `contacts.external_user_id`, so the answer
     * stands on a proven identity rather than a claimed one. The answer is the
     * same shape either way — which plane a request came from is the gateway's
     * business, not this app's. A blocked or pending contact always resolves with
     * active=false; what its `permissions` then say is the tenant's
     * blocked_contact_behavior setting — 'keep' (the default, the role's
     * grants), 'catalog_only' or 'deny_all'.
     *
     * @param ?string $contactId
     * @param ?string $sessionId
     * @param ?string $userId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersPrincipalResolve(?string $contactId = null, ?string $sessionId = null, ?string $userId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/principal/resolve'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($sessionId)) {
            $apiParams['session_id'] = $sessionId;
        }
        if (!is_null($userId)) {
            $apiParams['user_id'] = $userId;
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
