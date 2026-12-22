# help.my

## help-my-get

Read the help of the caller on one surface

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpMyGetActing;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyGet(
    surface: HelpSurface::SHOP(), // optional
    lang: '', // optional
    acting: HelpMyGetActing::_0() // optional
);```

## help-my-article

Read one article

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyArticle(
    key: '',
    surface: HelpSurface::SHOP(), // optional
    lang: '' // optional
);```

## help-my-progress

Record what the caller did

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpProgressKind;
use Revenexx\Enums\HelpProgressState;
use Revenexx\Enums\HelpProgressSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyProgress(
    kind: HelpProgressKind::WELCOME(),
    ref: '',
    state: HelpProgressState::STARTED(),
    acting: true, // optional
    counts: true, // optional
    step: 1, // optional
    surface: HelpProgressSurface::SHOP(), // optional
    idempotencyKey: '' // optional
);```

## help-my-tour

Read one tour with its steps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMyTour(
    key: '',
    surface: HelpSurface::SHOP(), // optional
    lang: '', // optional
    preview: '' // optional
);```

## help-my-search

Search articles and tours

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpMy;
use Revenexx\Enums\HelpSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpMy = new HelpMy($client);

$result = $helpMy->helpMySearch(
    surface: HelpSurface::SHOP(), // optional
    lang: '', // optional
    q: '' // optional
);```
