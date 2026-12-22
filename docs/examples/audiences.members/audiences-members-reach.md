```php
<?php

use Revenexx\Client;
use Revenexx\Services\AudiencesMembers;
use Revenexx\Enums\AudienceReachRequestChannel;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiencesMembers = new AudiencesMembers($client);

$result = $audiencesMembers->audiencesMembersReach(
    audienceIds: [],
    channel: AudienceReachRequestChannel::EMAIL(), // optional
    idempotencyKey: '' // optional
);```
