<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AuthRegisterDevicePlatform;

class Auth extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * What a tenant's mobile app reads at its start, before anybody signs in:
     * colours, start page, switches, texts, and the oldest version phones may
     * still run. Public as a whole; needs no token. Send the ETag of the last
     * answer as If-None-Match and 304 says that it still holds. Any client that
     * is not the tenant's own answers 404. Rate-limited per IP.
     *
     * @throws RevenexxException
     * @return array
     */
    public function authGetAppConfig(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/auth/app-config'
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
     * Registers a push device for the signed-in person's sign-in with the
     * messaging service. The gateway adds the tenant, the client, the person and
     * the sign-in; the client sends only the device. Ending the sign-in removes
     * its devices. A device token that another sign-in in this tenant still holds
     * stays there: 409 `device_held`, and nothing is moved; a token whose sign-in
     * has ended is taken over. 503 `push_unavailable` when the messaging service
     * cannot take it; try again later. 409 `push_not_provisioned` when push is
     * not set up for the tenant; retrying does not help.
     *
     * @param AuthRegisterDevicePlatform $platform
     * @param string $token
     * @param ?string $deviceId
     * @param ?string $locale
     * @throws RevenexxException
     * @return array
     */
    public function authRegisterDevice(AuthRegisterDevicePlatform $platform, string $token, ?string $deviceId = null, ?string $locale = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/auth/devices'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($deviceId)) {
            $apiParams['device_id'] = $deviceId;
        }
        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        $apiParams['platform'] = $platform;
        $apiParams['token'] = $token;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Forgets a push device of this sign-in, by its token. The same token on
     * another sign-in is left alone. Idempotent.
     *
     * @param string $token
     * @throws RevenexxException
     * @return array
     */
    public function authRemoveDevice(string $token): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/auth/devices/remove'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['token'] = $token;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Ends the role provider's session and revokes the sign-in's refresh tokens.
     * Send the refresh token in the body, or the access token as a bearer.
     * Signing out what has already ended answers the same.
     *
     * @param string $refreshToken
     * @throws RevenexxException
     * @return array
     */
    public function authLogout(string $refreshToken): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/auth/logout'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['refresh_token'] = $refreshToken;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * The assistant software the sales user connected in this tenant and that
     * still stands, newest first, and nobody else's. Called as the sales user:
     * the Sales Companion sends the person's access token (`Authorization:
     * Bearer`); a server such as the Sales Portal's sends the tenant's API key
     * (`X-Revenexx-Api-Key`, `X-Revenexx-Tenant`) and names the person in
     * `X-Revenexx-Principal` as `rep:<code>`, with a key that names `sales_user`
     * among the subjects it asserts (a key asserting every subject does not
     * count: 403 `subject_not_assertable`) and whose scopes reach the sales
     * users' session check, e.g. `sales-reps.*` (otherwise 403
     * `key_scope_insufficient`). On a Site the Sales Portal's server sends the
     * Site router's token for the tenant instead (`Authorization: Bearer`, a
     * token the platform minted for a service user of the tenant, pinned to the
     * tenant in `X-Revenexx-Tenant`, otherwise 403 `token_tenant_mismatch`) with
     * the same `X-Revenexx-Principal`, and proves the sales user's own sign-in in
     * `X-Revenexx-Sales-User-Id` and `X-Revenexx-Sales-Session-Id`: the user and
     * session id of their sign-in, as sent to the session check. A sign-in that
     * is missing, has ended or is another sales user's answers 401
     * `sales_session_invalid`. Any other credential answers 401; a sales user the
     * tenant does not know, or knows as inactive, answers 403 (`rep_unknown`,
     * `rep_inactive`). Exists only while the gateway signs sales users in to
     * assistants; otherwise 404.
     *
     * @param ?string $xRevenexxSalesUserId
     * @param ?string $xRevenexxSalesSessionId
     * @throws RevenexxException
     * @return array
     */
    public function authListSalesUserConnections(?string $xRevenexxSalesUserId = null, ?string $xRevenexxSalesSessionId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/auth/oauth/sales/connections'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($xRevenexxSalesUserId)) {
            $apiHeaders['X-Revenexx-Sales-User-Id'] = Client::simpleValue($xRevenexxSalesUserId, false, false);
        }
        if (!is_null($xRevenexxSalesSessionId)) {
            $apiHeaders['X-Revenexx-Sales-Session-Id'] = Client::simpleValue($xRevenexxSalesSessionId, false, false);
        }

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
     * Ends the connection at once: the software's tokens stop working, and the
     * sign-in it held at the Sales Portal is ended. Another person's connection,
     * or one in another tenant, answers 404. Called as the sales user: the Sales
     * Companion sends the person's access token (`Authorization: Bearer`); a
     * server such as the Sales Portal's sends the tenant's API key
     * (`X-Revenexx-Api-Key`, `X-Revenexx-Tenant`) and names the person in
     * `X-Revenexx-Principal` as `rep:<code>`, with a key that names `sales_user`
     * among the subjects it asserts (a key asserting every subject does not
     * count: 403 `subject_not_assertable`) and whose scopes reach the sales
     * users' session check, e.g. `sales-reps.*` (otherwise 403
     * `key_scope_insufficient`). On a Site the Sales Portal's server sends the
     * Site router's token for the tenant instead (`Authorization: Bearer`, a
     * token the platform minted for a service user of the tenant, pinned to the
     * tenant in `X-Revenexx-Tenant`, otherwise 403 `token_tenant_mismatch`) with
     * the same `X-Revenexx-Principal`, and proves the sales user's own sign-in in
     * `X-Revenexx-Sales-User-Id` and `X-Revenexx-Sales-Session-Id`: the user and
     * session id of their sign-in, as sent to the session check. A sign-in that
     * is missing, has ended or is another sales user's answers 401
     * `sales_session_invalid`. Any other credential answers 401; a sales user the
     * tenant does not know, or knows as inactive, answers 403 (`rep_unknown`,
     * `rep_inactive`). Exists only while the gateway signs sales users in to
     * assistants; otherwise 404.
     *
     * @param string $id
     * @param ?string $xRevenexxSalesUserId
     * @param ?string $xRevenexxSalesSessionId
     * @throws RevenexxException
     * @return array
     */
    public function authEndSalesUserConnection(string $id, ?string $xRevenexxSalesUserId = null, ?string $xRevenexxSalesSessionId = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/auth/oauth/sales/connections/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        if (!is_null($xRevenexxSalesUserId)) {
            $apiHeaders['X-Revenexx-Sales-User-Id'] = Client::simpleValue($xRevenexxSalesUserId, false, false);
        }
        if (!is_null($xRevenexxSalesSessionId)) {
            $apiHeaders['X-Revenexx-Sales-Session-Id'] = Client::simpleValue($xRevenexxSalesSessionId, false, false);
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
     * The person behind the access token, as the role provider answers them now,
     * with the tenant, client, subject type, principal and when the sign-in ends
     * (`expires_at`; null for a client without an absolute lifetime, whose
     * sign-in ends only unused, signed out or revoked).
     *
     * @throws RevenexxException
     * @return array
     */
    public function authGetSession(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/auth/session'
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
     * Name, brand and sign-in methods of a tenant the client is active for, for
     * the client's first screen. Needs no tenant header and no token. Any tenant
     * the client is not active for — an unknown one included — answers 404.
     * Says nothing about any person or address. Rate-limited per IP.
     *
     * @param string $slug
     * @throws RevenexxException
     * @return array
     */
    public function authGetTenant(string $slug): array
    {
        $apiPath = str_replace(
            ['{slug}'],
            [\rawurlencode(Client::simpleValue($slug, false, false))],
            '/v1/auth/tenants/{slug}'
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
     * Rotates the refresh token and answers a new pair, after the role provider
     * confirms the session still stands. A refresh token presented a second time
     * revokes the whole sign-in (`refresh_token_reused`); an ended session (the
     * role provider answers 401) answers 401 `session_invalid`; any other refusal
     * of the session check answers 503 `session_check_failed` and keeps the
     * sign-in, so try again later; a client the tenant blocked answers 403
     * `client_not_active`. Every refresh renews the sign-in for the client's idle
     * lifetime; it ends at the client's absolute lifetime (90 days unless its
     * register entry sets another, or none), or earlier when the role provider's
     * session ends. Rate-limited per IP, apart from sign-in.
     *
     * @param string $refreshToken
     * @throws RevenexxException
     * @return array
     */
    public function authRefreshToken(string $refreshToken): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/auth/token'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['refresh_token'] = $refreshToken;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
