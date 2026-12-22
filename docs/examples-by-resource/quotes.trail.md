# quotes.trail

## quotes-trail-attach

Attach a file to a quote

```php
<?php

use Revenexx\Client;
use Revenexx\Services\QuotesTrail;
use Revenexx\Enums\AttachRequestDirection;
use Revenexx\Enums\AttachRequestVisibility;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotesTrail = new QuotesTrail($client);

$result = $quotesTrail->quotesTrailAttach(
    id: '',
    fileRef: '',
    filename: '',
    byteSize: 1, // optional
    contentType: '', // optional
    direction: AttachRequestDirection::BUYER(), // optional
    metadata: [], // optional
    visibility: AttachRequestVisibility::INTERNAL(), // optional
    idempotencyKey: '' // optional
);```

## quotes-trail-note

Write a note on a quote

```php
<?php

use Revenexx\Client;
use Revenexx\Services\QuotesTrail;
use Revenexx\Enums\NoteRequestVisibility;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotesTrail = new QuotesTrail($client);

$result = $quotesTrail->quotesTrailNote(
    id: '',
    body: '',
    actor: '', // optional
    visibility: NoteRequestVisibility::INTERNAL(), // optional
    idempotencyKey: '' // optional
);```
