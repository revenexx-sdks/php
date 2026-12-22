# audiences.rules

## audiences-rules-list

List audience rules

```php
<?php

use Revenexx\Client;
use Revenexx\Services\AudiencesRules;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiencesRules = new AudiencesRules($client);

$result = $audiencesRules->audiencesRulesList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    audienceId: '', // optional
    parentId: '', // optional
    kind: '', // optional
    matchMode: '', // optional
    negate: '', // optional
    subject: '', // optional
    field: '', // optional
    operator: '', // optional
    windowDays: '', // optional
    channel: '', // optional
    position: '' // optional
);```

## audiences-rules-create

Add a rule or a group to an audience

```php
<?php

use Revenexx\Client;
use Revenexx\Services\AudiencesRules;
use Revenexx\Enums\AudienceRuleWriteChannel;
use Revenexx\Enums\AudienceRuleWriteKind;
use Revenexx\Enums\AudienceRuleWriteMatchMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiencesRules = new AudiencesRules($client);

$result = $audiencesRules->audiencesRulesCreate(
    audienceId: '',
    channel: AudienceRuleWriteChannel::EMAIL(), // optional
    field: '', // optional
    kind: AudienceRuleWriteKind::GROUP(), // optional
    matchMode: AudienceRuleWriteMatchMode::ALL(), // optional
    negate: true, // optional
    operator: '', // optional
    parentId: '', // optional
    position: 1, // optional
    subject: '', // optional
    value: null, // optional
    valueTo: null, // optional
    windowDays: 1, // optional
    idempotencyKey: '' // optional
);```

## audiences-rules-delete

Remove a rule (and, for a group, what it holds)

```php
<?php

use Revenexx\Client;
use Revenexx\Services\AudiencesRules;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiencesRules = new AudiencesRules($client);

$result = $audiencesRules->audiencesRulesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## audiences-rules-get

Read one rule

```php
<?php

use Revenexx\Client;
use Revenexx\Services\AudiencesRules;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiencesRules = new AudiencesRules($client);

$result = $audiencesRules->audiencesRulesGet(
    id: ''
);```

## audiences-rules-update

Correct a rule

```php
<?php

use Revenexx\Client;
use Revenexx\Services\AudiencesRules;
use Revenexx\Enums\AudienceRulePatchChannel;
use Revenexx\Enums\AudienceRulePatchKind;
use Revenexx\Enums\AudienceRulePatchMatchMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$audiencesRules = new AudiencesRules($client);

$result = $audiencesRules->audiencesRulesUpdate(
    id: '',
    audienceId: '', // optional
    channel: AudienceRulePatchChannel::EMAIL(), // optional
    field: '', // optional
    kind: AudienceRulePatchKind::GROUP(), // optional
    matchMode: AudienceRulePatchMatchMode::ALL(), // optional
    negate: true, // optional
    operator: '', // optional
    parentId: '', // optional
    position: 1, // optional
    subject: '', // optional
    value: null, // optional
    valueTo: null, // optional
    windowDays: 1, // optional
    idempotencyKey: '' // optional
);```
