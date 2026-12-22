# cost_centers

## cost-centers-budget-changes-list

List BudgetChange

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetChangesList(
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## cost-centers-budget-changes-get

Read one budget change

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetChangesGet(
    id: ''
);```

## cost-centers-budgets-list

List Budget

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;
use Revenexx\Enums\CostCentersBudgetsListDiscarded;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetsList(
    limit: 1, // optional
    offset: 1, // optional
    order: '', // optional
    discarded: CostCentersBudgetsListDiscarded::INCLUDE() // optional
);```

## cost-centers-budgets-create

Create a budget

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetsCreate(
    costCenterId: '',
    name: '',
    active: true, // optional
    initialValue: 9.99, // optional
    metadata: [], // optional
    periodLength: 1, // optional
    periodStart: '2026-01-01', // optional
    recurring: true, // optional
    sequence: 1, // optional
    takeover: [], // optional
    idempotencyKey: '' // optional
);```

## cost-centers-budgets-rollover

Run one budget period rollover pass (idempotent; a rolled period is skipped)

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetsRollover(
    today: '', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-budgets-get

Read one budget

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetsGet(
    id: ''
);```

## cost-centers-budgets-update

Update a budget

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetsUpdate(
    id: '',
    active: true, // optional
    costCenterId: '', // optional
    initialValue: 9.99, // optional
    metadata: [], // optional
    name: '', // optional
    periodLength: 1, // optional
    periodStart: '2026-01-01', // optional
    recurring: true, // optional
    sequence: 1, // optional
    takeover: [], // optional
    idempotencyKey: '' // optional
);```

## cost-centers-budgets-adjust

Manually adjust a budget; appends a manual ledger row with an actor

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetsAdjust(
    id: '',
    actor: '',
    amount: 9.99, // optional
    currency: '', // optional
    note: '', // optional
    target: 9.99, // optional
    idempotencyKey: '' // optional
);```

## cost-centers-budgets-discard

Discard a draft budget (only its initialized ledger entry, no rollover chain): writes it to zero, stamps it and sets it inactive, and budget.discarded announces it; 409 budget_in_use once anything moved, 409 budget_discarded if already discarded

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersBudgetsDiscard(
    id: '',
    actor: '', // optional
    note: '', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-commit

Commit a direct order against budgets, no reservation (idempotent on order_id); tracking-only centres are skipped; dry_run answers without writing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersCommit(
    allocations: [],
    contactId: '', // optional
    currency: '', // optional
    dryRun: true, // optional
    note: '', // optional
    orderId: '', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-confirm

Confirm a purchase request reservation as an order (idempotent)

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersConfirm(
    purchaseRequestId: '',
    allocations: [], // optional
    currency: '', // optional
    note: '', // optional
    orderId: '', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-contact-limits-list

List ContactLimit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersContactLimitsList(
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## cost-centers-contact-limits-create

Create a contact limit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersContactLimitsCreate(
    contactId: '',
    currency: '', // optional
    metadata: [], // optional
    monetaryLimit: 9.99, // optional
    idempotencyKey: '' // optional
);```

## cost-centers-contact-limits-delete

Delete a contact limit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersContactLimitsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## cost-centers-contact-limits-get

Read one contact limit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersContactLimitsGet(
    id: ''
);```

## cost-centers-contact-limits-update

Update a contact limit

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersContactLimitsUpdate(
    id: '',
    contactId: '', // optional
    currency: '', // optional
    metadata: [], // optional
    monetaryLimit: 9.99, // optional
    idempotencyKey: '' // optional
);```

## cost-centers-list

List CostCenter

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersList(
    limit: 1, // optional
    offset: 1, // optional
    order: '', // optional
    punchoutAccountCode: '', // optional
    externalId: 'KOSTENSTELLE-4711' // optional
);```

## cost-centers-create

Create a cost centre

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;
use Revenexx\Enums\CostCenterCreateRequestBudgetType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersCreate(
    code: '',
    name: '',
    organizationId: '',
    accountableContactId: '', // optional
    active: true, // optional
    budgetType: CostCenterCreateRequestBudgetType::MONETARY(), // optional
    currency: '', // optional
    externalId: 'KOSTENSTELLE-4711', // optional
    externalRefs: [
        'business-central' => 'KOSTENSTELLE-4711',
        'legacy_shop' => 'kst-4711'
    ], // optional
    metadata: [], // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'Blocked' => false,
            'Dimension_Code' => 'KOSTENSTELLE'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-delete

Delete a cost centre

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## cost-centers-get

Read one cost centre

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersGet(
    id: ''
);```

## cost-centers-update

Update a cost centre

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;
use Revenexx\Enums\CostCenterUpdateRequestBudgetType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersUpdate(
    id: '',
    accountableContactId: '', // optional
    active: true, // optional
    budgetType: CostCenterUpdateRequestBudgetType::MONETARY(), // optional
    code: '', // optional
    currency: '', // optional
    externalId: 'KOSTENSTELLE-4711', // optional
    externalRefs: [
        'business-central' => 'KOSTENSTELLE-4711',
        'legacy_shop' => 'kst-4711'
    ], // optional
    metadata: [], // optional
    name: '', // optional
    organizationId: '', // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2"',
        'raw' => [
            'Blocked' => false,
            'Dimension_Code' => 'KOSTENSTELLE'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-archive

Archive a cost centre: set it inactive so nothing books to it (idempotent). The way out for a centre that ever held a budget, which the store does not let go

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersArchive(
    id: '',
    idempotencyKey: '' // optional
);```

## cost-centers-consume

Spend across a cost centre budget stack in sequence (last may go negative)

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersConsume(
    id: '',
    amount: 9.99,
    actor: '', // optional
    currency: '', // optional
    note: '', // optional
    orderId: '', // optional
    purchaseRequestId: '', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-evaluate

Evaluate budget-aware conditions (availableBudget, personalLimit) for a spend; refuses a cost centre this punchout session may not book to

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;
use Revenexx\Enums\EvaluateRequestConditions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersEvaluate(
    amount: 9.99,
    conditions: [EvaluateRequestConditions::AVAILABLEBUDGET()], // optional
    contactId: '', // optional
    costCenterId: '', // optional
    currency: '', // optional
    punchoutAccountCode: '', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-release

Give back the budget booked for a cancelled order (idempotent on key); a closed period is skipped with a zero entry, tracking-only centres are skipped

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersRelease(
    key: '',
    orderId: '',
    allocations: [], // optional
    contactId: '', // optional
    currency: '', // optional
    note: '', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-reserve

Reserve budget for a purchase request (idempotent on purchase_request_id); tracking-only centres are skipped; dry_run answers without writing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersReserve(
    allocations: [],
    contactId: '', // optional
    currency: '', // optional
    dryRun: true, // optional
    note: '', // optional
    purchaseRequestId: '', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-reserve-adjust

Move a held reservation to a new amount; the allocations are its new shape in full (idempotent)

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersReserveAdjust(
    allocations: [],
    purchaseRequestId: '',
    contactId: '', // optional
    currency: '', // optional
    note: '', // optional
    idempotencyKey: '' // optional
);```

## cost-centers-restrictions-list

List CostCenterRestriction

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersRestrictionsList(
    limit: 1, // optional
    offset: 1, // optional
    order: '' // optional
);```

## cost-centers-restrictions-create

Create a restriction

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;
use Revenexx\Enums\CostCenterRestrictionCreateRequestType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersRestrictionsCreate(
    costCenterId: '',
    parameters: [],
    type: CostCenterRestrictionCreateRequestType::CONTACT(),
    active: true, // optional
    idempotencyKey: '' // optional
);```

## cost-centers-restrictions-delete

Delete a restriction

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersRestrictionsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## cost-centers-restrictions-get

Read one restriction

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersRestrictionsGet(
    id: ''
);```

## cost-centers-restrictions-update

Update a restriction

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;
use Revenexx\Enums\CostCenterRestrictionUpdateRequestType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersRestrictionsUpdate(
    id: '',
    active: true, // optional
    costCenterId: '', // optional
    parameters: [], // optional
    type: CostCenterRestrictionUpdateRequestType::CONTACT(), // optional
    idempotencyKey: '' // optional
);```

## cost-centers-usable

Usable cost centres per line for a buyer (restriction eval incl. punchout + auto-select)

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersUsable(
    lines: [],
    organizationId: '',
    contactId: '', // optional
    punchoutAccountCode: '', // optional
    roles: [], // optional
    idempotencyKey: '' // optional
);```

## cost-centers-vocabularies

List the value sets this app enforces, without their values

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersVocabularies();
```

## cost-centers-vocabulary

Read one value set with its values, parsed from the constraint the store enforces

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;
use Revenexx\Enums\CostCentersVocabularyName;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersVocabulary(
    name: CostCentersVocabularyName::BUDGETCHANGEREASONS()
);```

## cost-centers-withdraw

Withdraw a purchase request reservation, crediting budgets back (idempotent)

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CostCenters;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$costCenters = new CostCenters($client);

$result = $costCenters->costCentersWithdraw(
    purchaseRequestId: '',
    allocations: [], // optional
    currency: '', // optional
    note: '', // optional
    idempotencyKey: '' // optional
);```
