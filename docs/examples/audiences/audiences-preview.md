```php
<?php

use Revenexx\Client;
use Revenexx\Services\Audiences;
use Revenexx\Enums\RuleMatch;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiences = new Audiences($client);

$result = $audiences->audiencesPreview(
    id: '',
    ruleMatch: RuleMatch::ALL(), // optional
    rules: [], // optional
    idempotencyKey: '' // optional
);```
