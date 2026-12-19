# help.my

## help-my-get

Read the help of the caller on one surface

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpAnchorsListSurface;
use Revenexx\Enums\Acting;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyGet(
    surface: HelpAnchorsListSurface::SHOP(), // optional
    lang: '', // optional
    acting: Acting::_0() // optional
);```

## help-my-article

Read one article

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyArticle(
    key: '',
    surface: HelpAnchorsListSurface::SHOP(), // optional
    lang: '' // optional
);```

## help-my-progress

Record what the caller did

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpMyProgressKind;
use Revenexx\Enums\HelpMyProgressState;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyProgress(
    kind: HelpMyProgressKind::WELCOME(),
    ref: '',
    state: HelpMyProgressState::STARTED(),
    acting: true, // optional
    counts: true, // optional
    step: 1, // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## help-my-tour

Read one tour with its steps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyTour(
    key: '',
    surface: HelpAnchorsListSurface::SHOP(), // optional
    lang: '', // optional
    preview: '' // optional
);```

## help-my-search

Search articles and tours

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMySearch(
    surface: HelpAnchorsListSurface::SHOP(), // optional
    lang: '', // optional
    q: '' // optional
);```
