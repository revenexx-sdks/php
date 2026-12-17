# classifications.delivery

## classifications-delivery-deliver

Deliver products' classifications in a target system and release: exact, derived or gap

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsDelivery;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsDelivery = new ClassificationsDelivery($client);

$result = $classificationsDelivery->classificationsDeliveryDeliver(
    productIds: [],
    features: true, // optional
    locale: 'de-DE', // optional
    target: [], // optional
    idempotencyKey: '' // optional
);```

## classifications-delivery-default

Read the tenant's default delivery target

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsDelivery;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsDelivery = new ClassificationsDelivery($client);

$result = $classificationsDelivery->classificationsDeliveryDefault();
```
