```php
<?php

use Revenexx\Client;
use Revenexx\Services\Search;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$search = new Search($client);

$result = $search->searchSuggest(
    q: '',
    collections: [], // optional
    perPage: 1, // optional
    xRevenexxLocale: '', // optional
    xRevenexxChannel: '' // optional
);```
