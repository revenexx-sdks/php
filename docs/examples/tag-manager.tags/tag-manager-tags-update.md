```php
<?php

use Revenexx\Client;
use Revenexx\Services\TagManagerTags;
use Revenexx\Enums\TagManagerMarketingTagInputKind;
use Revenexx\Enums\TagManagerMarketingTagInputLoad;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$tagManagerTags = new TagManagerTags($client);

$result = $tagManagerTags->tagManagerTagsUpdate(
    id: '',
    chainedVendorCodes: [], // optional
    code: '', // optional
    config: [], // optional
    description: '', // optional
    eventMap: [], // optional
    isActive: true, // optional
    kind: TagManagerMarketingTagInputKind::REGISTRY(), // optional
    load: TagManagerMarketingTagInputLoad::IMMEDIATE(), // optional
    name: '', // optional
    purposeCode: '', // optional
    registryKey: '', // optional
    scriptUrl: '', // optional
    vendorCode: '', // optional
    idempotencyKey: '' // optional
);```
