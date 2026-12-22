```php
<?php

use Revenexx\Client;
use Revenexx\Services\AdsSpend;
use Revenexx\Enums\AdsSpendRoasModel;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$adsSpend = new AdsSpend($client);

$result = $adsSpend->adsSpendRoas(
    campaignId: '',
    model: AdsSpendRoasModel::FIRSTTOUCH() // optional
);```
