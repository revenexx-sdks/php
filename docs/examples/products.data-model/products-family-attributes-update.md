```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsDataModel;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsDataModel = new ProductsDataModel($client);

$result = $productsDataModel->productsFamilyAttributesUpdate(
    id: '',
    attributeId: '', // optional
    familyId: '', // optional
    groupId: '', // optional
    isRequired: true, // optional
    position: 1, // optional
    requiredChannels: [
        'shop',
        'b2b'
    ], // optional
    idempotencyKey: '' // optional
);```
