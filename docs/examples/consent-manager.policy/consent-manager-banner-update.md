```php
<?php

use Revenexx\Client;
use Revenexx\Services\ConsentManagerPolicy;
use Revenexx\Enums\BannerDraftUpdateRequestLayout;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$consentManagerPolicy = new ConsentManagerPolicy($client);

$result = $consentManagerPolicy->consentManagerBannerUpdate(
    imprintUrl: '/impressum', // optional
    layout: BannerDraftUpdateRequestLayout::BOX(), // optional
    privacyUrl: '/datenschutz', // optional
    texts: [], // optional
    idempotencyKey: '' // optional
);```
