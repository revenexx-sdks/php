# auth

## auth-register-device

Register a push device

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Auth;
use Revenexx\Enums\AuthRegisterDevicePlatform;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$auth = new Auth($client);

$result = $auth->authRegisterDevice(
    platform: AuthRegisterDevicePlatform::IOS(),
    token: 'f1d2c3b4a5',
    deviceId: '8F3A-11', // optional
    locale: 'de-DE' // optional
);```

## auth-remove-device

Forget a push device

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Auth;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$auth = new Auth($client);

$result = $auth->authRemoveDevice(
    token: 'f1d2c3b4a5'
);```

## auth-logout

Sign a person out

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Auth;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$auth = new Auth($client);

$result = $auth->authLogout(
    refreshToken: 'rvxr_q8Xh2v0Lk9wY3dZ7rT1mB5nC4pF6sJ8eA0uG2iK4oM6'
);```

## auth-get-session

Read the signed-in person

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Auth;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$auth = new Auth($client);

$result = $auth->authGetSession();
```

## auth-get-tenant

Look a tenant up for a public client

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Auth;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$auth = new Auth($client);

$result = $auth->authGetTenant(
    slug: 'acme-prod'
);```

## auth-refresh-token

Refresh a person token

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Auth;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$auth = new Auth($client);

$result = $auth->authRefreshToken(
    refreshToken: 'rvxr_q8Xh2v0Lk9wY3dZ7rT1mB5nC4pF6sJ8eA0uG2iK4oM6'
);```
