# classifications.mappings

## classifications-mappings-list

List own mappings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsMappings;
use Revenexx\Enums\ClassificationsMappingsListKind;
use Revenexx\Enums\ClassificationsMappingsListRelation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsMappings = new ClassificationsMappings($client);

$result = $classificationsMappings->classificationsMappingsList(
    id: '', // optional
    kind: ClassificationsMappingsListKind::CLASS_(), // optional
    fromSystem: '', // optional
    fromCode: '', // optional
    toSystem: '', // optional
    toCode: '', // optional
    relation: ClassificationsMappingsListRelation::EXACT(), // optional
    note: '', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## classifications-mappings-create

Map a code of one system to a code of another

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsMappings;
use Revenexx\Enums\ClassificationsMappingsCreateKind;
use Revenexx\Enums\ClassificationsMappingsCreateRelation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsMappings = new ClassificationsMappings($client);

$result = $classificationsMappings->classificationsMappingsCreate(
    fromCode: 'EC000062',
    fromSystem: 'ETIM',
    toCode: '39111800',
    toSystem: 'UNSPSC',
    kind: ClassificationsMappingsCreateKind::CLASS_(), // optional
    note: '', // optional
    relation: ClassificationsMappingsCreateRelation::EXACT(), // optional
    idempotencyKey: '' // optional
);```

## classifications-mappings-delete

Remove one of the own mappings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsMappings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsMappings = new ClassificationsMappings($client);

$result = $classificationsMappings->classificationsMappingsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## classifications-mappings-get

Read one of the own mappings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsMappings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsMappings = new ClassificationsMappings($client);

$result = $classificationsMappings->classificationsMappingsGet(
    id: ''
);```

## classifications-mappings-update

Change how a mapping relates

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ClassificationsMappings;
use Revenexx\Enums\ClassificationsMappingsUpdateRelation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$classificationsMappings = new ClassificationsMappings($client);

$result = $classificationsMappings->classificationsMappingsUpdate(
    id: '',
    note: '', // optional
    relation: ClassificationsMappingsUpdateRelation::EXACT(), // optional
    idempotencyKey: '' // optional
);```
