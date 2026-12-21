# sales-reps.portal

## sales-reps-acting-end

The shop ends a handed-over session

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsActingEnd(
    id: '',
    idempotencyKey: '' // optional
);```

## sales-reps-my-acting-leave

End the signed-in rep's open handover

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyActingLeave(
    idempotencyKey: '' // optional
);```

## sales-reps-my-colleagues-list

Colleagues by code, as a signed-in rep sees them

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyColleaguesList(
    code: 'VK-04711,VK-04712'
);```

## sales-reps-my-customers-list

The signed-in rep's worklist: the customers they carry

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyCustomersList(
    limit: 50, // optional
    offset: 0 // optional
);```

## sales-reps-my-customers-contacts-list

The people of one customer the signed-in rep carries

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyCustomersContactsList(
    organizationId: '',
    limit: 50, // optional
    offset: 0 // optional
);```

## sales-reps-my-customers-contacts-act

Open the shop as one buyer of a customer the rep carries

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyCustomersContactsAct(
    organizationId: '',
    contactId: '',
    reason: 'placed a telephone order', // optional
    idempotencyKey: '', // optional
    tour: 'quick-order', // optional
    tourCounts: false // optional
);```

## sales-reps-my-photo-delete

Remove the signed-in rep's own photo

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyPhotoDelete(
    idempotencyKey: '' // optional
);```

## sales-reps-my-photo-set

Upload or replace the signed-in rep's own photo

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyPhotoSet(
    content: '',
    idempotencyKey: '' // optional
);```

## sales-reps-my-profile-read

The signed-in rep's own profile, with the photo

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyProfileRead();
```

## sales-reps-my-profile-update

Choose what a buyer sees of the signed-in rep

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyProfileUpdate(
    showsEmail: false, // optional
    showsPhone: false, // optional
    idempotencyKey: '' // optional
);```

## sales-reps-my-reps-list

The reps who carry the signed-in buyer's company

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsMyRepsList();
```

## sales-reps-principal-resolve

Resolve an asserted sales user for the gateway

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsPortal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsPortal = new SalesRepsPortal($client);

$result = $salesRepsPortal->salesRepsPrincipalResolve(
    repCode: 'VK-04711',
    idempotencyKey: '' // optional
);```
