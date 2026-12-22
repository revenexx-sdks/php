```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;
use Revenexx\Enums\PreferenceLinksRequestChannel;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsPreferencesLinks(
    recipients: [],
    channel: PreferenceLinksRequestChannel::EMAIL(), // optional
    idempotencyKey: '' // optional
);```
