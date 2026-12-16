# settings

## settings-get-app-settings

Resolve an app's settings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Settings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$settings = new Settings($client);

$result = $settings->settingsGetAppSettings(
    app: '',
    market: '' // optional
);```

## settings-list-portals

List the tenant's Sales Portal origins

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Settings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$settings = new Settings($client);

$result = $settings->settingsListPortals();
```

## settings-list-storefronts

List the tenant's storefronts

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Settings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$settings = new Settings($client);

$result = $settings->settingsListStorefronts();
```

## settings-list-team

List the tenant's Cockpit team

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Settings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$settings = new Settings($client);

$result = $settings->settingsListTeam();
```
