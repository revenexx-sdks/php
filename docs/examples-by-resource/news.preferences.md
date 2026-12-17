# news.preferences

## news-preferences-get

Read the caller's notification settings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsPreferences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsPreferences = new NewsPreferences($client);

$result = $newsPreferences->newsPreferencesGet();
```

## news-preferences-set

Change the caller's notification settings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsPreferences;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsPreferences = new NewsPreferences($client);

$result = $newsPreferences->newsPreferencesSet(
    choices: [], // optional
    digest: [], // optional
    quietHours: [], // optional
    idempotencyKey: '' // optional
);```
