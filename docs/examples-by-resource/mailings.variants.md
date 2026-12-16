# mailings.variants

## mailings-variants-list

List A/B variants of mailings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsVariants;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsVariants = new MailingsVariants($client);

$result = $mailingsVariants->mailingsVariantsList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    mailingId: '', // optional
    isWinner: '' // optional
);```

## mailings-variants-create

Add an A/B variant to a mailing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsVariants;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsVariants = new MailingsVariants($client);

$result = $mailingsVariants->mailingsVariantsCreate(
    mailingId: '',
    label: '', // optional
    position: 1, // optional
    previewText: '', // optional
    share: 1, // optional
    subject: '', // optional
    templateKey: '', // optional
    idempotencyKey: '' // optional
);```

## mailings-variants-delete

Remove an A/B variant

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsVariants;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsVariants = new MailingsVariants($client);

$result = $mailingsVariants->mailingsVariantsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## mailings-variants-get

Read one variant

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsVariants;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsVariants = new MailingsVariants($client);

$result = $mailingsVariants->mailingsVariantsGet(
    id: ''
);```

## mailings-variants-update

Change an A/B variant

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsVariants;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsVariants = new MailingsVariants($client);

$result = $mailingsVariants->mailingsVariantsUpdate(
    id: '',
    label: '', // optional
    position: 1, // optional
    previewText: '', // optional
    share: 1, // optional
    subject: '', // optional
    templateKey: '', // optional
    idempotencyKey: '' // optional
);```

## mailings-variants-win

Pick the winner of an A/B test by hand

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsVariants;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsVariants = new MailingsVariants($client);

$result = $mailingsVariants->mailingsVariantsWin(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```
