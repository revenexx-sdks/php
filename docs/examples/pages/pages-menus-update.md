```php
<?php

use Revenexx\Client;
use Revenexx\Services\Pages;
use Revenexx\Enums\MenuUpdateRequestSite;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pages = new Pages($client);

$result = $pages->pagesMenusUpdate(
    id: '',
    actor: [], // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    createdBy: '', // optional
    deletedAt: '2026-01-01T12:00:00Z', // optional
    idBody: '', // optional
    items: [], // optional
    label: 'Main navigation', // optional
    menuKey: 'main', // optional
    metadata: [], // optional
    purgeAt: '2026-01-01T12:00:00Z', // optional
    purgeBlockedReason: 'this record is still referenced by other records', // optional
    tenantId: '', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    site: MenuUpdateRequestSite::SHOP(), // optional
    idempotencyKey: '' // optional
);```
