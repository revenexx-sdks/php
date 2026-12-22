# mailings

## mailings-list

List mailings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;
use Revenexx\Enums\Trashed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    trashed: Trashed::EXCLUDE(), // optional
    id: '', // optional
    state: '', // optional
    folder: '', // optional
    campaignRef: '', // optional
    audienceId: '', // optional
    subscriptionType: '', // optional
    templateKey: '', // optional
    starter: '', // optional
    timezoneMode: '', // optional
    duplicatedFromId: '', // optional
    abStatus: '', // optional
    sentFrom: '2026-11-01', // optional
    sentTo: '2026-11-30', // optional
    scheduledFrom: '2026-12-01', // optional
    scheduledTo: '2026-12-14' // optional
);```

## mailings-create

Write a mailing down as a draft

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;
use Revenexx\Enums\MailingWriteAbWinnerRule;
use Revenexx\Enums\MailingWriteStarter;
use Revenexx\Enums\MailingWriteTimezoneMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsCreate(
    name: '',
    abTestShare: 1, // optional
    abWaitHours: 1, // optional
    abWinnerRule: MailingWriteAbWinnerRule::OPENRATE(), // optional
    audienceId: '', // optional
    campaignRef: '', // optional
    currency: '', // optional
    excludeAudienceIds: [], // optional
    graymail: true, // optional
    graymailSends: 1, // optional
    metadata: null, // optional
    previewText: '', // optional
    replyTo: '', // optional
    sendAt: '2026-01-01T12:00:00Z', // optional
    sender: '', // optional
    senderName: '', // optional
    starter: MailingWriteStarter::BLANK(), // optional
    subject: '', // optional
    subscriptionType: '', // optional
    templateKey: '', // optional
    timezoneMode: MailingWriteTimezoneMode::TENANT(), // optional
    voucherBatchId: '', // optional
    idempotencyKey: '' // optional
);```

## mailings-empty-trash

Empty the mailing trash, deleting each one for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsEmptyTrash(
    idempotencyKey: '' // optional
);```

## mailings-purge

Delete the mailings that outlived the trash retention

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsPurge(
    idempotencyKey: '' // optional
);```

## mailings-delete

Move a mailing to the trash, or delete it for good from there

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## mailings-get

Read one mailing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsGet(
    id: ''
);```

## mailings-update

Change a mailing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;
use Revenexx\Enums\MailingPatchAbWinnerRule;
use Revenexx\Enums\MailingPatchStarter;
use Revenexx\Enums\MailingPatchTimezoneMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsUpdate(
    id: '',
    abTestShare: 1, // optional
    abWaitHours: 1, // optional
    abWinnerRule: MailingPatchAbWinnerRule::OPENRATE(), // optional
    audienceId: '', // optional
    campaignRef: '', // optional
    currency: '', // optional
    excludeAudienceIds: [], // optional
    graymail: true, // optional
    graymailSends: 1, // optional
    metadata: null, // optional
    name: '', // optional
    previewText: '', // optional
    replyTo: '', // optional
    sendAt: '2026-01-01T12:00:00Z', // optional
    sender: '', // optional
    senderName: '', // optional
    starter: MailingPatchStarter::BLANK(), // optional
    subject: '', // optional
    subscriptionType: '', // optional
    templateKey: '', // optional
    timezoneMode: MailingPatchTimezoneMode::TENANT(), // optional
    voucherBatchId: '', // optional
    idempotencyKey: '' // optional
);```

## mailings-ab-split

Read what a test share would mean in contacts

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsAbSplit(
    id: '',
    share: 10 // optional
);```

## mailings-ab-test

Read the A/B test as a sentence with contact counts

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsAbTest(
    id: ''
);```

## mailings-archive

Archive a mailing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsArchive(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## mailings-cancel

Cancel a scheduled or sending mailing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsCancel(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## mailings-checklist

Read what must be true before a mailing may be scheduled

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsChecklist(
    id: ''
);```

## mailings-duplicate

Copy a mailing as a new draft

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsDuplicate(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## mailings-inbox

Read the line a mail client shows for a mailing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsInbox(
    id: ''
);```

## mailings-preview

Render a mailing as one recipient sees it

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;
use Revenexx\Enums\MailingPreviewRequestDevice;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsPreview(
    id: '',
    contactId: '', // optional
    device: MailingPreviewRequestDevice::DESKTOP(), // optional
    email: '', // optional
    firstName: '', // optional
    lastName: '', // optional
    locale: '', // optional
    market: '', // optional
    variantId: '', // optional
    idempotencyKey: '' // optional
);```

## mailings-reach

Read how many a mailing would reach

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsReach(
    id: ''
);```

## mailings-restore

Bring a mailing back out of the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## mailings-schedule

Schedule a mailing, now or at a time

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;
use Revenexx\Enums\MailingScheduleRequestTimezoneMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsSchedule(
    id: '',
    sendAt: '', // optional
    start: true, // optional
    timezoneMode: MailingScheduleRequestTimezoneMode::TENANT(), // optional
    idempotencyKey: '' // optional
);```

## mailings-test

Send a mailing to colleagues as a test

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsTest(
    id: '',
    locale: '', // optional
    market: '', // optional
    recipients: [], // optional
    variantId: '', // optional
    idempotencyKey: '' // optional
);```

## mailings-unarchive

Take a mailing out of the archive

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsUnarchive(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```
