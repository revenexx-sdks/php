```php
<?php

use Revenexx\Client;
use Revenexx\Services\AudiencesRules;
use Revenexx\Enums\AudienceRulePatchChannel;
use Revenexx\Enums\AudienceRulePatchKind;
use Revenexx\Enums\AudienceRulePatchMatchMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiencesRules = new AudiencesRules($client);

$result = $audiencesRules->audiencesRulesUpdate(
    id: '',
    audienceId: '', // optional
    channel: AudienceRulePatchChannel::EMAIL(), // optional
    field: '', // optional
    kind: AudienceRulePatchKind::GROUP(), // optional
    matchMode: AudienceRulePatchMatchMode::ALL(), // optional
    negate: true, // optional
    operator: '', // optional
    parentId: '', // optional
    position: 1, // optional
    subject: '', // optional
    value: null, // optional
    valueTo: null, // optional
    windowDays: 1, // optional
    idempotencyKey: '' // optional
);```
