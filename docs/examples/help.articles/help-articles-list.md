```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpStatus;
use Revenexx\Enums\HelpAudience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesList(
    surface: HelpSurface::SHOP(), // optional
    status: HelpStatus::DRAFT(), // optional
    audience: HelpAudience::EVERYONE(), // optional
    key: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```
