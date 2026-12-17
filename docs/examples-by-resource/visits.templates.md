# visits.templates

## visits-defaults

Seed the default template and value lists

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsDefaults(
    idempotencyKey: '' // optional
);```

## visits-templates-list

List report templates

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsTemplatesList(
    limit: 1, // optional
    offset: 1, // optional
    active: true, // optional
    code: '' // optional
);```

## visits-templates-create

Create a report template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsTemplatesCreate(
    code: '',
    name: '',
    active: true, // optional
    fields: [], // optional
    isDefault: true, // optional
    labels: [], // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```

## visits-templates-delete

Delete an unused report template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsTemplatesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## visits-templates-get

Read one report template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsTemplatesGet(
    id: ''
);```

## visits-templates-update

Change a report template

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsTemplatesUpdate(
    id: '',
    active: true, // optional
    code: '', // optional
    fields: [], // optional
    isDefault: true, // optional
    labels: [], // optional
    name: '', // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```

## visits-vocabularies-list

The value lists this app publishes

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsVocabulariesList();
```

## visits-vocabularies-get

One value list with its words

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;
use Revenexx\Enums\VisitsVocabulariesGetName;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsVocabulariesGet(
    name: VisitsVocabulariesGetName::PURPOSE()
);```

## visits-vocabulary-values-list

List the words of the value lists

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;
use Revenexx\Enums\VisitsVocabularyValuesListVocabulary;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsVocabularyValuesList(
    limit: 1, // optional
    offset: 1, // optional
    vocabulary: VisitsVocabularyValuesListVocabulary::PURPOSE() // optional
);```

## visits-vocabulary-values-create

Add a word to a value list

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;
use Revenexx\Enums\VisitsVocabularyValuesListVocabulary;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsVocabularyValuesCreate(
    code: '',
    vocabulary: VisitsVocabularyValuesListVocabulary::PURPOSE(),
    active: true, // optional
    labels: [], // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```

## visits-vocabulary-values-delete

Delete an unused word

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsVocabularyValuesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## visits-vocabulary-values-get

Read one word

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsVocabularyValuesGet(
    id: ''
);```

## visits-vocabulary-values-update

Change a word

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTemplates;
use Revenexx\Enums\VisitsVocabularyValuesListVocabulary;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTemplates = new VisitsTemplates($client);

$result = $visitsTemplates->visitsVocabularyValuesUpdate(
    id: '',
    active: true, // optional
    code: '', // optional
    labels: [], // optional
    position: 1, // optional
    vocabulary: VisitsVocabularyValuesListVocabulary::PURPOSE(), // optional
    idempotencyKey: '' // optional
);```
