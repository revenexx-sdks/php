# sales-reps.rights

## sales-reps-principal-holders

Who holds a permission key with a scope that covers one customer

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsPrincipalHolders(
    permission: '',
    organizationId: ''
);```

## sales-reps-principal-membership

Which customers a sales user's own or team scope covers, for the gateway

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;
use Revenexx\Enums\SalesUserMembershipScope;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsPrincipalMembership(
    dimension: 'customers',
    repCode: 'VK-04711',
    scope: SalesUserMembershipScope::OWN(),
    idempotencyKey: '' // optional
);```

## sales-reps-roles-list

List the roles this tenant gives its sales users

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;
use Revenexx\Enums\SalesRepsRolesListScope;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesList(
    id: '', // optional
    key: 'field_sales', // optional
    title: 'Field sales', // optional
    description: 'Looks after their own customers. Gives up to 10 % discount.', // optional
    scope: SalesRepsRolesListScope::OWN(), // optional
    active: true, // optional
    isSystem: true, // optional
    position: 1, // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```

## sales-reps-roles-create

Add one role

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;
use Revenexx\Enums\SalesRoleCreateRequestScope;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesCreate(
    title: 'Field sales',
    active: true, // optional
    description: 'Looks after their own customers. Gives up to 10 % discount.', // optional
    descriptions: [
        'de' => 'Betreut die eigenen Kunden.',
        'en' => 'Looks after their own customers.'
    ], // optional
    key: 'field_sales', // optional
    labels: [
        'de' => 'Außendienst',
        'en' => 'Field sales'
    ], // optional
    limits: [
        'discount_percent' => 10
    ], // optional
    permissions: [], // optional
    position: 1, // optional
    scope: SalesRoleCreateRequestScope::OWN(), // optional
    idempotencyKey: '' // optional
);```

## sales-reps-roles-defaults

Seed the four built-in roles

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesDefaults(
    data: [],
    idempotencyKey: '' // optional
);```

## sales-reps-roles-delete

Remove one role nobody holds

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## sales-reps-roles-get

Read one role

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesGet(
    id: ''
);```

## sales-reps-roles-update

Change one role's rights, words or order, or switch it off

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;
use Revenexx\Enums\SalesRoleUpdateRequestScope;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesUpdate(
    id: '',
    active: true, // optional
    description: 'Looks after their own customers. Gives up to 10 % discount.', // optional
    descriptions: [
        'de' => 'Betreut die eigenen Kunden.',
        'en' => 'Looks after their own customers.'
    ], // optional
    key: 'field_sales', // optional
    labels: [
        'de' => 'Außendienst',
        'en' => 'Field sales'
    ], // optional
    limits: [
        'discount_percent' => 10
    ], // optional
    permissions: [], // optional
    position: 1, // optional
    scope: SalesRoleUpdateRequestScope::OWN(), // optional
    title: 'Field sales', // optional
    idempotencyKey: '' // optional
);```

## sales-reps-roles-copy

Add a role that starts with this one's rights

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesCopy(
    id: '',
    title: 'Field sales',
    key: 'field_sales', // optional
    idempotencyKey: '' // optional
);```

## sales-reps-roles-permissions

Replace a role's whole key set

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsRolesPermissions(
    id: '',
    permissions: [],
    idempotencyKey: '' // optional
);```

## sales-reps-teams-list

List the teams of sales users

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsTeamsList(
    id: '', // optional
    code: 'NORD', // optional
    name: 'Sales North', // optional
    description: 'Field and inside sales for the northern postcodes.', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```

## sales-reps-teams-create

Add one team

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsTeamsCreate(
    code: 'NORD',
    name: 'Sales North',
    description: 'Field and inside sales for the northern postcodes.', // optional
    idempotencyKey: '' // optional
);```

## sales-reps-teams-delete

Remove one team nobody belongs to

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsTeamsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## sales-reps-teams-get

Read one team

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsTeamsGet(
    id: ''
);```

## sales-reps-teams-update

Rename one team

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsRights;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsRights = new SalesRepsRights($client);

$result = $salesRepsRights->salesRepsTeamsUpdate(
    id: '',
    code: 'NORD', // optional
    description: 'Field and inside sales for the northern postcodes.', // optional
    name: 'Sales North', // optional
    idempotencyKey: '' // optional
);```
