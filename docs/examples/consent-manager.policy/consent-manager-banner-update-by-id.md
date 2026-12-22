```php
<?php

use Revenexx\Client;
use Revenexx\Services\ConsentManagerPolicy;
use Revenexx\Enums\BannerDraftUpdateByIdRequestLayout;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$consentManagerPolicy = new ConsentManagerPolicy($client);

$result = $consentManagerPolicy->consentManagerBannerUpdateById(
    id: '',
    createdAt: '', // optional
    idBody: '', // optional
    imprintUrl: '/impressum', // optional
    layout: BannerDraftUpdateByIdRequestLayout::BOX(), // optional
    market: 'de', // optional
    privacyUrl: '/datenschutz', // optional
    texts: [], // optional
    updatedAt: '', // optional
    idempotencyKey: '' // optional
);```
