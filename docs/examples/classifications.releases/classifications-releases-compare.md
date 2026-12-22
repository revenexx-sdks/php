```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsReleases;
use Revenexx\Enums\ClassificationsReleasesCompareKind;
use Revenexx\Enums\ClassificationsReleasesCompareChange;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsReleases = new ClassificationsReleases($client);

$result = $classificationsReleases->classificationsReleasesCompare(
    system: 'ETIM',
    from: '9.0', // optional
    to: '10.0', // optional
    kind: ClassificationsReleasesCompareKind::CLASSES(), // optional
    change: ClassificationsReleasesCompareChange::NEW(), // optional
    q: '', // optional
    lang: '', // optional
    page: 1, // optional
    perPage: 1 // optional
);```
