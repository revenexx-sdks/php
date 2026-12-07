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

        $apiParams = [];
        $apiParams['platform'] = $platform;
        $apiParams['token'] = $token;

        if (!is_null($deviceId)) {
            $apiParams['device_id'] = $deviceId;
        }

        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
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

        $apiParams = [];
        $apiParams['token'] = $token;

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

        $apiParams = [];
        $apiParams['refresh_token'] = $refreshToken;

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

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Name and sign-in methods of a tenant the client is active for, for the
     * client's first screen. Needs no tenant header and no token. Any tenant the
     * client is not active for — an unknown one included — answers 404. Says
     * nothing about any person or address. Rate-limited per IP.
     *
     * @param string $slug
     * @throws RevenexxException
     * @return array
     */
    public function authGetTenant(string $slug): array
    {
        $apiPath = str_replace(
            ['{slug}'],
            [(string) $slug],
            '/v1/auth/tenants/{slug}'
        );

        $apiParams = [];
        $apiParams['slug'] = $slug;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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

        $apiParams = [];
        $apiParams['refresh_token'] = $refreshToken;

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
