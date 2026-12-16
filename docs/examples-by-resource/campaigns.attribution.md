# campaigns.attribution

## campaigns-attribution-list

List attribution facts

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CampaignsAttribution;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaignsAttribution = new CampaignsAttribution($client);

$result = $campaignsAttribution->campaignsAttributionList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    factKey: '', // optional
    campaignId: '', // optional
    orderId: '', // optional
    orderNumber: '', // optional
    contactId: '', // optional
    organizationId: '', // optional
    currency: '', // optional
    market: '', // optional
    touchKind: '', // optional
    touchRef: '', // optional
    variantId: '', // optional
    isFirstTouch: '', // optional
    isLastTouch: '' // optional
);```

## campaigns-attribution-get

Read one attribution fact

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CampaignsAttribution;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaignsAttribution = new CampaignsAttribution($client);

$result = $campaignsAttribution->campaignsAttributionGet(
    id: ''
);```

## campaigns-attribution-sweep

Record what orders and redemptions of the last two days owe campaigns

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CampaignsAttribution;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaignsAttribution = new CampaignsAttribution($client);

$result = $campaignsAttribution->campaignsAttributionSweep(
    data: [],
    idempotencyKey: '' // optional
);```
