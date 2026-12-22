```php
<?php

use Revenexx\Client;
use Revenexx\Services\AdsRules;
use Revenexx\Enums\ConversionRuleWriteEvent;
use Revenexx\Enums\ConversionRuleWriteValueSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$adsRules = new AdsRules($client);

$result = $adsRules->adsRulesCreate(
    adAccountId: '',
    event: ConversionRuleWriteEvent::ORDERPLACED(),
    name: '',
    active: true, // optional
    consentPurpose: '', // optional
    externalConversionRef: '', // optional
    fixedValue: 9.99, // optional
    metadata: null, // optional
    valueSource: ConversionRuleWriteValueSource::ORDERNET(), // optional
    idempotencyKey: '' // optional
);```
