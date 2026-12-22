```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\HelpItemChangeDoneWhen;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsItemsUpdate(
    id: '',
    checklistId: '', // optional
    doneWhen: HelpItemChangeDoneWhen::TOURCOMPLETED(), // optional
    path: '', // optional
    position: 1, // optional
    title: [], // optional
    tourId: '', // optional
    idempotencyKey: '' // optional
);```
