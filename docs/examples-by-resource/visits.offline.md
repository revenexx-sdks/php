# visits.offline

## visits-offline-bundle

The offline bundle for the Sales Companion

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsOffline;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsOffline = new VisitsOffline($client);

$result = $visitsOffline->visitsOfflineBundle();
```
