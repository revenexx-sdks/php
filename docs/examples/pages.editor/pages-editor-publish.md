```php
<?php

use Revenexx\Client;
use Revenexx\Services\PagesEditor;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pagesEditor = new PagesEditor($client);

$result = $pagesEditor->pagesEditorPublish(
    pageId: '',
    actor: [], // optional
    force: true, // optional
    label: 'Autumn campaign', // optional
    dryRun: true, // optional
    idempotencyKey: '' // optional
);```
