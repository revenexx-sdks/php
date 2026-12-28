# auth

## auth-get-app-config

Read an app's published configuration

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

$result = $auth->authGetAppConfig();
```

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

## auth-list-sales-user-connections

List a sales user's connected assistants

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

$result = $auth->authListSalesUserConnections(
    xRevenexxSalesUserId: '6650f0c2a1b2c3d4e5f6', // optional
    xRevenexxSalesSessionId: '6650f0d9a1b2c3d4e5f7' // optional
);```

## auth-end-sales-user-connection

End one of a sales user's connected assistants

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

$result = $auth->authEndSalesUserConnection(
    id: 'Zt3m0Qx9hV2kL8pRa1cB4w',
    xRevenexxSalesUserId: '6650f0c2a1b2c3d4e5f6', // optional
    xRevenexxSalesSessionId: '6650f0d9a1b2c3d4e5f7' // optional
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
