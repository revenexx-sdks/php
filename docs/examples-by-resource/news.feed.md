# news.feed

## news-feed-list

Read the caller's inbox

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedList(
    limit: 1, // optional
    offset: 1, // optional
    archived: true, // optional
    locale: '' // optional
);```

## news-feed-read-all

Mark everything in the inbox read

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedReadAll(
    idempotencyKey: '' // optional
);```

## news-feed-get

Read one entry of the inbox

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedGet(
    id: '',
    locale: '' // optional
);```

## news-feed-acknowledge

Acknowledge an announcement

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedAcknowledge(
    id: '',
    idempotencyKey: '' // optional
);```

## news-feed-archive

Archive an entry

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedArchive(
    id: '',
    idempotencyKey: '' // optional
);```

## news-feed-read

Mark an entry read

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedRead(
    id: '',
    idempotencyKey: '' // optional
);```

## news-feed-unarchive

Take an entry out of the archive

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedUnarchive(
    id: '',
    idempotencyKey: '' // optional
);```

## news-feed-unread

Mark an entry unread

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedUnread(
    id: '',
    idempotencyKey: '' // optional
);```

## news-feed-unread-count

Count what the caller has not opened

```php
<?php

use Revenexx\Client;
use Revenexx\Services\NewsFeed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$newsFeed = new NewsFeed($client);

$result = $newsFeed->newsFeedUnreadCount();
```
