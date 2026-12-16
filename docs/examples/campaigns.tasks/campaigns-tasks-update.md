```php
<?php

use Revenexx\Client;
use Revenexx\Services\CampaignsTasks;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$campaignsTasks = new CampaignsTasks($client);

$result = $campaignsTasks->campaignsTasksUpdate(
    id: '',
    assignee: '', // optional
    assigneeUserId: '', // optional
    campaignId: '', // optional
    doneAt: '2026-01-01T12:00:00Z', // optional
    dueAt: '2026-01-01T12:00:00Z', // optional
    notes: '', // optional
    title: '', // optional
    idempotencyKey: '' // optional
);```
