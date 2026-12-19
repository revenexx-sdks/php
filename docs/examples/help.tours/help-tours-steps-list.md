```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursStepsList(
    tourId: '', // optional
    anchor: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```
