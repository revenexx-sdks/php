```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\HelpItemWriteDoneWhen;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsItemsCreate(
    checklistId: '',
    title: [],
    doneWhen: HelpItemWriteDoneWhen::TOURCOMPLETED(), // optional
    path: '', // optional
    position: 1, // optional
    tourId: '', // optional
    idempotencyKey: '' // optional
);```
