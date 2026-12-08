# marketplace

## marketplace-list-installed

List the tenant's installed extensions

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Marketplace;
use Revenexx\Enums\MarketplaceListInstalledKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketplace = new Marketplace($client);

$result = $marketplace->marketplaceListInstalled(
    kind: MarketplaceListInstalledKind::APPS() // optional
);```
