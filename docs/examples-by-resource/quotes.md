# quotes

## quotes-open-items

List the open quote positions that name a product

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesOpenItems(
    productId: '',
    status: 'requested,in_review,quoted,partially_accepted', // optional
    limit: 50, // optional
    offset: 0 // optional
);```

## quotes-list

List quotes

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;
use Revenexx\Enums\QuotesListOrigin;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    status: '', // optional
    origin: QuotesListOrigin::BUYER(), // optional
    organizationId: '', // optional
    contactId: '', // optional
    ownerId: '', // optional
    cartId: '', // optional
    number: '', // optional
    externalId: 'ANG-20481' // optional
);```

## quotes-create

Open a quote at a desk

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesCreate(
    currency: 'EUR',
    items: [],
    billingAddress: [], // optional
    buyer: [], // optional
    contactId: '', // optional
    externalId: 'ANG-20481', // optional
    externalRefs: [
        'cpq' => 'Q-88120',
        'entitys' => '4711'
    ], // optional
    metadata: [], // optional
    organizationId: '', // optional
    ownerId: '', // optional
    reason: '', // optional
    sellerNote: '', // optional
    shippingAddress: [], // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'Salesperson_Code' => 'VK07'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## quotes-get

Read one quote

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesGet(
    id: ''
);```

## quotes-copy

Copy a quote as a new one

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;
use Revenexx\Enums\CopyQuoteRequestParts;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesCopy(
    id: '',
    parts: [CopyQuoteRequestParts::ITEMS()], // optional
    idempotencyKey: '' // optional
);```

## quotes-detail

Read a quote with everything on it

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;
use Revenexx\Enums\Audience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesDetail(
    id: '',
    audience: Audience::CUSTOMER() // optional
);```

## quotes-items

List the positions of a quote

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesItems(
    id: ''
);```

## quotes-request

Ask for a quote

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesRequest(
    currency: 'EUR',
    items: [],
    billingAddress: [], // optional
    buyer: [], // optional
    buyerNote: '', // optional
    cartId: '', // optional
    contactId: '', // optional
    externalId: 'ANG-20481', // optional
    externalRefs: [
        'cpq' => 'Q-88120',
        'entitys' => '4711'
    ], // optional
    metadata: [], // optional
    organizationId: '', // optional
    reason: '', // optional
    shippingAddress: [], // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'Salesperson_Code' => 'VK07'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## quotes-vocabularies

Read the closed lists this app enforces

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesVocabularies();
```

## quotes-vocabulary

Read one list with the words and colours a screen shows

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Quotes;
use Revenexx\Enums\QuotesVocabularyName;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotes = new Quotes($client);

$result = $quotes->quotesVocabulary(
    name: QuotesVocabularyName::ACTOR()
);```
