# signals

## signals-cleanup

Delete the closed hints and stored briefings older than the retention period.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsCleanup(
    data: [],
    idempotencyKey: '' // optional
);```

## signals-hints-list

The open hints of the tenant, ordered by priority. Names no recipient, only whether a hint is unassigned.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsHintsList(
    unassigned: true, // optional
    limit: 1, // optional
    offset: 1 // optional
);```

## signals-hints-take

The Cockpit user named by the gateway takes an unassigned hint into their own list.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsHintsTake(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## signals-my-briefing-get

The caller's briefing: a short text a model words from their open hints, with the list underneath.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsMyBriefingGet(
    locale: '' // optional
);```

## signals-my-hints-list

The caller's own open hints, ordered by priority.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsMyHintsList();
```

## signals-my-hints-get

One of the caller's own hints; another person's answers 404.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsMyHintsGet(
    id: ''
);```

## signals-my-hints-dismiss

Dismiss one of the caller's hints.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsMyHintsDismiss(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## signals-my-hints-done

Mark one of the caller's hints done.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsMyHintsDone(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```

## signals-my-hints-snooze

Snooze one of the caller's hints until a moment, or for some hours; at most 30 days.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsMyHintsSnooze(
    id: '',
    hours: 1, // optional
    until: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## signals-my-mutes-get

The rules the caller muted for themself.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsMyMutesGet();
```

## signals-my-mutes-update

Set the rules the caller mutes; a muted rule makes no hint and no notice for them.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsMyMutesUpdate(
    rules: [],
    idempotencyKey: '' // optional
);```

## signals-rules-list

The ten rules, with their switch, thresholds, priority and whether each can run.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsRulesList();
```

## signals-rules-defaults

Seed the ten rules, idempotently; a rule the tenant changed stays as it is.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsRulesDefaults(
    data: [],
    idempotencyKey: '' // optional
);```

## signals-rules-settings-update

Save one rule row from the Cockpit rule form: switch, priority, the thresholds the rule has.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsRulesSettingsUpdate(
    id: '',
    days: 1, // optional
    enabled: true, // optional
    factor: 9.99, // optional
    minOrders: 1, // optional
    minValue: 9.99, // optional
    percent: 9.99, // optional
    priority: 1, // optional
    rule: '', // optional
    idempotencyKey: '' // optional
);```

## signals-rules-get

One rule.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsRulesGet(
    rule: ''
);```

## signals-rules-update

Switch a rule, set the thresholds it has and its priority.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsRulesUpdate(
    rule: '',
    days: 1, // optional
    enabled: true, // optional
    factor: 9.99, // optional
    minOrders: 1, // optional
    minValue: 9.99, // optional
    percent: 9.99, // optional
    priority: 1, // optional
    idempotencyKey: '' // optional
);```

## signals-rules-dry-run

How many hints a rule would create today, with the thresholds sent. Creates nothing and sends nothing.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsRulesDryRun(
    rule: '',
    days: 1, // optional
    factor: 9.99, // optional
    minOrders: 1, // optional
    minValue: 9.99, // optional
    percent: 9.99, // optional
    idempotencyKey: '' // optional
);```

## signals-run

Run the hourly rules now, and close the hints whose cause is gone.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsRun(
    data: [],
    idempotencyKey: '' // optional
);```

## signals-team-counts

The number of open hints per team. Names no person and nothing a person did with a hint.

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Signals;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$signals = new Signals($client);

$result = $signals->signalsTeamCounts();
```
