```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesDuplicate(
    id: '',
    actor: [], // optional
    slug: 'about-us-2', // optional
    title: 'About us (copy)', // optional
    idempotencyKey: '' // optional
);```
