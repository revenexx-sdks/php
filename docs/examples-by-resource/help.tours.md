# help.tours

## help-tours-steps-list

List steps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursStepsList(
    tourId: '', // optional
    anchor: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## help-tours-steps-create

Create a step

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;
use Revenexx\Enums\Advance;
use Revenexx\Enums\Placement;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursStepsCreate(
    anchor: '',
    title: [],
    tourId: '',
    advance: Advance::NEXT(), // optional
    body: [], // optional
    path: '', // optional
    placement: Placement::AUTO(), // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```

## help-tours-steps-delete

Delete a step

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursStepsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## help-tours-steps-get

Read one step

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursStepsGet(
    id: ''
);```

## help-tours-steps-update

Change a step

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;
use Revenexx\Enums\Advance;
use Revenexx\Enums\Placement;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursStepsUpdate(
    id: '',
    advance: Advance::NEXT(), // optional
    anchor: '', // optional
    body: [], // optional
    path: '', // optional
    placement: Placement::AUTO(), // optional
    position: 1, // optional
    title: [], // optional
    tourId: '', // optional
    idempotencyKey: '' // optional
);```

## help-tours-list

List tours

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;
use Revenexx\Enums\HelpAnchorsListSurface;
use Revenexx\Enums\HelpArticlesListStatus;
use Revenexx\Enums\HelpArticlesListAudience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursList(
    surface: HelpAnchorsListSurface::SHOP(), // optional
    status: HelpArticlesListStatus::DRAFT(), // optional
    audience: HelpArticlesListAudience::EVERYONE(), // optional
    key: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## help-tours-create

Create a tour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;
use Revenexx\Enums\HelpArticlesListAudience;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursCreate(
    key: '',
    title: [],
    audience: HelpArticlesListAudience::EVERYONE(), // optional
    durationSeconds: 1, // optional
    pages: [], // optional
    position: 1, // optional
    startPath: '', // optional
    summary: [], // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## help-tours-delete

Delete a tour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## help-tours-get

Read one tour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursGet(
    id: ''
);```

## help-tours-update

Change a tour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;
use Revenexx\Enums\HelpArticlesListAudience;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursUpdate(
    id: '',
    audience: HelpArticlesListAudience::EVERYONE(), // optional
    durationSeconds: 1, // optional
    key: '', // optional
    pages: [], // optional
    position: 1, // optional
    startPath: '', // optional
    summary: [], // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    title: [], // optional
    idempotencyKey: '' // optional
);```

## help-tours-archive

Archive a tour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursArchive(
    id: '',
    idempotencyKey: '' // optional
);```

## help-tours-figures

Read the figures of a tour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursFigures(
    id: '',
    lang: '' // optional
);```

## help-tours-preview

Open a tour as a preview

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursPreview(
    id: '',
    idempotencyKey: '' // optional
);```

## help-tours-publish

Publish a tour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursPublish(
    id: '',
    idempotencyKey: '' // optional
);```

## help-tours-readiness

Check whether a tour can go live

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpTours;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpTours = new HelpTours($client);

$result = $helpTours->helpToursReadiness(
    id: '',
    lang: '' // optional
);```
