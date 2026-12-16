```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\PageSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesPagesCreate(
    title: 'About us',
    actor: [], // optional
    bundle: 'standard', // optional
    hostOptions: [], // optional
    meta: [], // optional
    route: '/cart', // optional
    slug: 'about-us', // optional
    sourceLanguage: 'de', // optional
    templateId: '', // optional
    site: PageSite::SHOP(), // optional
    idempotencyKey: '' // optional
);```
