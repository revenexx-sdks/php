# ads.platforms

## ads-platforms-targets

List what an ad account can report conversions to

```php
<?php

use Revenexx\Client;
use Revenexx\Services\AdsPlatforms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$adsPlatforms = new AdsPlatforms($client);

$result = $adsPlatforms->adsPlatformsTargets(
    adAccountId: ''
);```

## ads-platforms-accounts

List the ad accounts a login reaches

```php
<?php

use Revenexx\Client;
use Revenexx\Services\AdsPlatforms;
use Revenexx\Enums\AdsPlatformsAccountsPlatform;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$adsPlatforms = new AdsPlatforms($client);

$result = $adsPlatforms->adsPlatformsAccounts(
    platform: AdsPlatformsAccountsPlatform::GOOGLEADS()
);```

## ads-platforms-add

Add an ad account the login reaches

```php
<?php

use Revenexx\Client;
use Revenexx\Services\AdsPlatforms;
use Revenexx\Enums\PlatformAccountAddPlatform;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$adsPlatforms = new AdsPlatforms($client);

$result = $adsPlatforms->adsPlatformsAdd(
    externalAccountId: '',
    platform: PlatformAccountAddPlatform::GOOGLEADS(),
    idempotencyKey: '' // optional
);```

## ads-platforms-list

Read the state of the logins at Google, Meta and LinkedIn

```php
<?php

use Revenexx\Client;
use Revenexx\Services\AdsPlatforms;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$adsPlatforms = new AdsPlatforms($client);

$result = $adsPlatforms->adsPlatformsList();
```
