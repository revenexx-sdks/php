```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;
use Revenexx\Enums\HelpArticleChangeAudience;
use Revenexx\Enums\HelpArticleChangeSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesUpdate(
    id: '',
    audience: HelpArticleChangeAudience::EVERYONE(), // optional
    body: [], // optional
    key: '', // optional
    keywords: [], // optional
    pages: [], // optional
    position: 1, // optional
    surface: HelpArticleChangeSurface::SHOP(), // optional
    title: [], // optional
    tourKey: '', // optional
    idempotencyKey: '' // optional
);```
