# help.checklists

## help-checklists-items-list

List items

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsItemsList(
    checklistId: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## help-checklists-items-create

Create an item

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\DoneWhen;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsItemsCreate(
    checklistId: '',
    title: [],
    doneWhen: DoneWhen::TOURCOMPLETED(), // optional
    path: '', // optional
    position: 1, // optional
    tourId: '', // optional
    idempotencyKey: '' // optional
);```

## help-checklists-items-delete

Delete an item

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsItemsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## help-checklists-items-get

Read one item

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsItemsGet(
    id: ''
);```

## help-checklists-items-update

Change an item

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\DoneWhen;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsItemsUpdate(
    id: '',
    checklistId: '', // optional
    doneWhen: DoneWhen::TOURCOMPLETED(), // optional
    path: '', // optional
    position: 1, // optional
    title: [], // optional
    tourId: '', // optional
    idempotencyKey: '' // optional
);```

## help-checklists-list

List checklists

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\HelpAnchorsListSurface;
use Revenexx\Enums\HelpArticlesListStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsList(
    surface: HelpAnchorsListSurface::SHOP(), // optional
    status: HelpArticlesListStatus::DRAFT(), // optional
    key: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## help-checklists-create

Create a checklist

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsCreate(
    key: '',
    title: [],
    surface: HelpAnchorsListSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## help-checklists-delete

Delete a checklist

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## help-checklists-get

Read one checklist

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsGet(
    id: ''
);```

## help-checklists-update

Change a checklist

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsUpdate(
    id: '',
    key: '', // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    title: [], // optional
    idempotencyKey: '' // optional
);```

## help-checklists-archive

Archive a checklist

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsArchive(
    id: '',
    idempotencyKey: '' // optional
);```

## help-checklists-publish

Publish a checklist

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpChecklists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsPublish(
    id: '',
    idempotencyKey: '' // optional
);```
