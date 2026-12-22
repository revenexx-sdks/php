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
use Revenexx\Enums\HelpItemWriteDoneWhen;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsItemsCreate(
    checklistId: '',
    title: [],
    doneWhen: HelpItemWriteDoneWhen::TOURCOMPLETED(), // optional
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
use Revenexx\Enums\HelpItemChangeDoneWhen;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsItemsUpdate(
    id: '',
    checklistId: '', // optional
    doneWhen: HelpItemChangeDoneWhen::TOURCOMPLETED(), // optional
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
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsList(
    surface: HelpSurface::SHOP(), // optional
    status: HelpStatus::DRAFT(), // optional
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
use Revenexx\Enums\HelpChecklistWriteSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsCreate(
    key: '',
    title: [],
    surface: HelpChecklistWriteSurface::SHOP(), // optional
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
use Revenexx\Enums\HelpChecklistChangeSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpChecklists = new HelpChecklists($client);

$result = $helpChecklists->helpChecklistsUpdate(
    id: '',
    key: '', // optional
    surface: HelpChecklistChangeSurface::SHOP(), // optional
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
