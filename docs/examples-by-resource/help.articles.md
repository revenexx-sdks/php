# help.articles

## help-articles-list

List articles

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpArticles;
use Revenexx\Enums\HelpSurface;
use Revenexx\Enums\HelpStatus;
use Revenexx\Enums\HelpAudience;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesList(
    surface: HelpSurface::SHOP(), // optional
    status: HelpStatus::DRAFT(), // optional
    audience: HelpAudience::EVERYONE(), // optional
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
use Revenexx\Enums\HelpArticleWriteAudience;
use Revenexx\Enums\HelpArticleWriteSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesCreate(
    key: '',
    title: [],
    audience: HelpArticleWriteAudience::EVERYONE(), // optional
    body: [], // optional
    keywords: [], // optional
    pages: [], // optional
    position: 1, // optional
    surface: HelpArticleWriteSurface::SHOP(), // optional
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
use Revenexx\Enums\HelpArticleChangeAudience;
use Revenexx\Enums\HelpArticleChangeSurface;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpArticles = new HelpArticles($client);

$result = $helpArticles->helpArticlesUpdate(
    id: '',
    audience: HelpArticleChangeAudience::EVERYONE(), // optional
    body: [], // optional
    key: '', // optional
    keywords: [], // optional
    pages: [], // optional
    position: 1, // optional
    surface: HelpArticleChangeSurface::SHOP(), // optional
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
