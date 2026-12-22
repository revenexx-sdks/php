```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;
use Revenexx\Enums\HelpStepChangeAdvance;
use Revenexx\Enums\HelpStepChangePlacement;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursStepsUpdate(
    id: '',
    advance: HelpStepChangeAdvance::NEXT(), // optional
    anchor: '', // optional
    body: [], // optional
    path: '', // optional
    placement: HelpStepChangePlacement::AUTO(), // optional
    position: 1, // optional
    title: [], // optional
    tourId: '', // optional
    idempotencyKey: '' // optional
);```
