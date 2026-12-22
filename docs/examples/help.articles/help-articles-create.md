```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;
use Revenexx\Enums\HelpArticleWriteAudience;
use Revenexx\Enums\HelpArticleWriteSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesCreate(
    key: '',
    title: [],
    audience: HelpArticleWriteAudience::EVERYONE(), // optional
    body: [], // optional
    keywords: [], // optional
    pages: [], // optional
    position: 1, // optional
    surface: HelpArticleWriteSurface::SHOP(), // optional
    tourKey: '', // optional
    idempotencyKey: '' // optional
);```
