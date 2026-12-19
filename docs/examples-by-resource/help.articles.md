# help.articles

## help-articles-list

List articles

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;
use Revenexx\Enums\HelpAnchorsListSurface;
use Revenexx\Enums\HelpArticlesListStatus;
use Revenexx\Enums\HelpArticlesListAudience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesList(
    surface: HelpAnchorsListSurface::SHOP(), // optional
    status: HelpArticlesListStatus::DRAFT(), // optional
    audience: HelpArticlesListAudience::EVERYONE(), // optional
    key: '', // optional
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## help-articles-create

Create an article

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;
use Revenexx\Enums\HelpArticlesListAudience;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesCreate(
    key: '',
    title: [],
    audience: HelpArticlesListAudience::EVERYONE(), // optional
    body: [], // optional
    keywords: [], // optional
    pages: [], // optional
    position: 1, // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    tourKey: '', // optional
    idempotencyKey: '' // optional
);```

## help-articles-delete

Delete an article

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## help-articles-get

Read one article

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesGet(
    id: ''
);```

## help-articles-update

Change an article

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;
use Revenexx\Enums\HelpArticlesListAudience;
use Revenexx\Enums\HelpAnchorsListSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesUpdate(
    id: '',
    audience: HelpArticlesListAudience::EVERYONE(), // optional
    body: [], // optional
    key: '', // optional
    keywords: [], // optional
    pages: [], // optional
    position: 1, // optional
    surface: HelpAnchorsListSurface::SHOP(), // optional
    title: [], // optional
    tourKey: '', // optional
    idempotencyKey: '' // optional
);```

## help-articles-archive

Archive an article

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesArchive(
    id: '',
    idempotencyKey: '' // optional
);```

## help-articles-publish

Publish an article

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesPublish(
    id: '',
    idempotencyKey: '' // optional
);```
