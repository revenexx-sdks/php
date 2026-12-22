```php
<?php

use Revenexx\Client;
use Revenexx\Services\ProductsDataModel;
use Revenexx\Enums\ProductsAttributeSchemaEntityType;
use Revenexx\Enums\ProductsKind;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$productsDataModel = new ProductsDataModel($client);

$result = $productsDataModel->productsAttributeSchema(
    familyId: '', // optional
    familyCode: '', // optional
    entityType: ProductsAttributeSchemaEntityType::PRODUCT(), // optional
    entityRef: 'brand', // optional
    locale: 'de', // optional
    channel: 'b2b', // optional
    kind: ProductsKind::SIMPLE(), // optional
    system: 'ETIM', // optional
    classCode: 'EC000062', // optional
    release: '10.0' // optional
);```
