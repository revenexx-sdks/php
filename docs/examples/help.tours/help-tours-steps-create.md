```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;
use Revenexx\Enums\HelpStepWriteAdvance;
use Revenexx\Enums\HelpStepWritePlacement;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursStepsCreate(
    anchor: '',
    title: [],
    tourId: '',
    advance: HelpStepWriteAdvance::NEXT(), // optional
    body: [], // optional
    path: '', // optional
    placement: HelpStepWritePlacement::AUTO(), // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```
