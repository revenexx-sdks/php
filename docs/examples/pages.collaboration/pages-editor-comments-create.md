```php
<?php

use Revenexx\Client;
use Revenexx\Services\PagesCollaboration;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pagesCollaboration = new PagesCollaboration($client);

$result = $pagesCollaboration->pagesEditorCommentsCreate(
    pageId: '',
    body: '<p>Please shorten this headline.</p>',
    actor: [], // optional
    blockUuids: [], // optional
    parentUuid: '', // optional
    idempotencyKey: '' // optional
);```
