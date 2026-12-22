# promotions

## promotions-bundles-list

List bundles

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsBundlesList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    promotionId: '', // optional
    name: '', // optional
    unitsRequired: '', // optional
    maxPerCart: '', // optional
    allocation: '' // optional
);```

## promotions-bundles-create

Define a bundle

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionBundleWriteAllocation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsBundlesCreate(
    name: '',
    promotionId: '',
    allocation: PromotionBundleWriteAllocation::BESTFORBUYER(), // optional
    maxPerCart: 1, // optional
    selectors: null, // optional
    unitsRequired: 1, // optional
    idempotencyKey: '' // optional
);```

## promotions-bundles-delete

Remove a bundle

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsBundlesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## promotions-bundles-get

Read one bundle

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsBundlesGet(
    id: ''
);```

## promotions-bundles-update

Correct a bundle

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionBundlePatchAllocation;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsBundlesUpdate(
    id: '',
    allocation: PromotionBundlePatchAllocation::BESTFORBUYER(), // optional
    maxPerCart: 1, // optional
    name: '', // optional
    promotionId: '', // optional
    selectors: null, // optional
    unitsRequired: 1, // optional
    idempotencyKey: '' // optional
);```

## promotions-conditions-list

List conditions

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditionsList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    promotionId: '', // optional
    parentId: '', // optional
    kind: '', // optional
    matchMode: '', // optional
    negate: '', // optional
    subject: '', // optional
    comparison: '', // optional
    rightSubject: '', // optional
    summary: '', // optional
    position: '' // optional
);```

## promotions-conditions-create

Add a condition

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionConditionWriteKind;
use Revenexx\Enums\PromotionConditionWriteMatchMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditionsCreate(
    promotionId: '',
    addend: 9.99, // optional
    compareValue: null, // optional
    compareValueTo: null, // optional
    comparison: '', // optional
    factor: 9.99, // optional
    kind: PromotionConditionWriteKind::GROUP(), // optional
    matchMode: PromotionConditionWriteMatchMode::ALL(), // optional
    negate: true, // optional
    parentId: '', // optional
    position: 1, // optional
    rightSubject: '', // optional
    subject: '', // optional
    idempotencyKey: '' // optional
);```

## promotions-conditions-validate

Check one condition without saving it

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\ConditionValidateRequestKind;
use Revenexx\Enums\ConditionValidateRequestMatchMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditionsValidate(
    compareValue: null, // optional
    compareValueTo: null, // optional
    comparison: '', // optional
    depth: 1, // optional
    kind: ConditionValidateRequestKind::GROUP(), // optional
    matchMode: ConditionValidateRequestMatchMode::ALL(), // optional
    rightSubject: '', // optional
    subject: '', // optional
    idempotencyKey: '' // optional
);```

## promotions-conditions-delete

Remove a condition

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditionsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## promotions-conditions-get

Read one condition

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditionsGet(
    id: ''
);```

## promotions-conditions-update

Correct a condition

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionConditionPatchKind;
use Revenexx\Enums\PromotionConditionPatchMatchMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditionsUpdate(
    id: '',
    addend: 9.99, // optional
    compareValue: null, // optional
    compareValueTo: null, // optional
    comparison: '', // optional
    factor: 9.99, // optional
    kind: PromotionConditionPatchKind::GROUP(), // optional
    matchMode: PromotionConditionPatchMatchMode::ALL(), // optional
    negate: true, // optional
    parentId: '', // optional
    position: 1, // optional
    promotionId: '', // optional
    rightSubject: '', // optional
    subject: '', // optional
    idempotencyKey: '' // optional
);```

## promotions-custom-effect-types-list

List registered effect types

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsCustomEffectTypesList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    name: '', // optional
    shapeVersion: '', // optional
    carriesAmount: '', // optional
    active: '' // optional
);```

## promotions-custom-effect-types-create

Register an effect type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsCustomEffectTypesCreate(
    name: '',
    active: true, // optional
    carriesAmount: true, // optional
    description: null, // optional
    metadata: null, // optional
    payloadShape: null, // optional
    title: null, // optional
    idempotencyKey: '' // optional
);```

## promotions-custom-effect-types-delete

Delete an effect type nothing uses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsCustomEffectTypesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## promotions-custom-effect-types-get

Read one effect type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsCustomEffectTypesGet(
    id: ''
);```

## promotions-custom-effect-types-update

Change an effect type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsCustomEffectTypesUpdate(
    id: '',
    active: true, // optional
    carriesAmount: true, // optional
    description: null, // optional
    metadata: null, // optional
    name: '', // optional
    payloadShape: null, // optional
    title: null, // optional
    idempotencyKey: '' // optional
);```

## promotions-effects-list

List effects

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEffectsList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    promotionId: '', // optional
    position: '', // optional
    kind: '', // optional
    valueType: '', // optional
    targetScope: '', // optional
    bundleId: '', // optional
    unitChoice: '', // optional
    unitPosition: '', // optional
    spread: '', // optional
    freeItemQuantity: '', // optional
    requiresChoice: '' // optional
);```

## promotions-effects-create

Add an effect

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionEffectWriteKind;
use Revenexx\Enums\PromotionEffectWriteTargetScope;
use Revenexx\Enums\PromotionEffectWriteUnitChoice;
use Revenexx\Enums\PromotionEffectWriteValueType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEffectsCreate(
    promotionId: '',
    amount: 9.99, // optional
    appliesTo: null, // optional
    bundleId: '', // optional
    customPayload: null, // optional
    customShapeVersion: 1, // optional
    customTypeId: '', // optional
    freeItemQuantity: 1, // optional
    freeItems: null, // optional
    kind: PromotionEffectWriteKind::DISCOUNT(), // optional
    maxDiscount: 9.99, // optional
    message: null, // optional
    metadata: null, // optional
    position: 1, // optional
    requiresChoice: true, // optional
    spread: true, // optional
    targetScope: PromotionEffectWriteTargetScope::UNITPRICE(), // optional
    unitChoice: PromotionEffectWriteUnitChoice::CHEAPEST(), // optional
    unitPosition: 1, // optional
    valueType: PromotionEffectWriteValueType::PERCENTAGE(), // optional
    idempotencyKey: '' // optional
);```

## promotions-effects-delete

Remove an effect

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEffectsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## promotions-effects-get

Read one effect

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEffectsGet(
    id: ''
);```

## promotions-effects-update

Correct an effect

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionEffectPatchKind;
use Revenexx\Enums\PromotionEffectPatchTargetScope;
use Revenexx\Enums\PromotionEffectPatchUnitChoice;
use Revenexx\Enums\PromotionEffectPatchValueType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEffectsUpdate(
    id: '',
    amount: 9.99, // optional
    appliesTo: null, // optional
    bundleId: '', // optional
    customPayload: null, // optional
    customShapeVersion: 1, // optional
    customTypeId: '', // optional
    freeItemQuantity: 1, // optional
    freeItems: null, // optional
    kind: PromotionEffectPatchKind::DISCOUNT(), // optional
    maxDiscount: 9.99, // optional
    message: null, // optional
    metadata: null, // optional
    position: 1, // optional
    promotionId: '', // optional
    requiresChoice: true, // optional
    spread: true, // optional
    targetScope: PromotionEffectPatchTargetScope::UNITPRICE(), // optional
    unitChoice: PromotionEffectPatchUnitChoice::CHEAPEST(), // optional
    unitPosition: 1, // optional
    valueType: PromotionEffectPatchValueType::PERCENTAGE(), // optional
    idempotencyKey: '' // optional
);```

## promotions-groups-list

List stacking groups

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsGroupsList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    id: '', // optional
    code: '', // optional
    name: '', // optional
    mode: '', // optional
    parentId: '', // optional
    position: '', // optional
    active: '' // optional
);```

## promotions-groups-create

Create a stacking group

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\StackingGroupWriteMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsGroupsCreate(
    code: '',
    name: '',
    active: true, // optional
    labels: null, // optional
    metadata: null, // optional
    mode: StackingGroupWriteMode::STACK(), // optional
    parentId: '', // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```

## promotions-groups-delete

Delete a stacking group

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsGroupsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## promotions-groups-get

Read one stacking group

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsGroupsGet(
    id: ''
);```

## promotions-groups-update

Correct a stacking group

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\StackingGroupPatchMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsGroupsUpdate(
    id: '',
    active: true, // optional
    code: '', // optional
    labels: null, // optional
    metadata: null, // optional
    mode: StackingGroupPatchMode::STACK(), // optional
    name: '', // optional
    parentId: '', // optional
    position: 1, // optional
    idempotencyKey: '' // optional
);```

## promotions-list

List promotions

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\Trashed;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsList(
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    trashed: Trashed::EXCLUDE(), // optional
    runningFrom: '2026-11-01', // optional
    runningTo: '2026-11-30', // optional
    id: '', // optional
    code: '', // optional
    name: '', // optional
    description: '', // optional
    reach: '', // optional
    status: '', // optional
    effectiveState: '', // optional
    priority: '', // optional
    exclusive: '', // optional
    groupId: '', // optional
    searchBestCombination: '', // optional
    conditionMatch: '', // optional
    campaignRef: '' // optional
);```

## promotions-create

Write a promotion down

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionWriteConditionMatch;
use Revenexx\Enums\PromotionWriteReach;
use Revenexx\Enums\PromotionWriteRecurrenceKind;
use Revenexx\Enums\PromotionWriteReturnBehaviour;
use Revenexx\Enums\PromotionWriteStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsCreate(
    name: '',
    audienceChannels: null, // optional
    audienceRoles: null, // optional
    audienceSegments: null, // optional
    budgetDiscount: 9.99, // optional
    budgetRedemptions: 1, // optional
    campaignRef: '', // optional
    channelId: '', // optional
    code: '', // optional
    conditionMatch: PromotionWriteConditionMatch::ALL(), // optional
    currency: '', // optional
    deletedAt: '2026-01-01T12:00:00Z', // optional
    deletedBy: '', // optional
    deletedById: '', // optional
    description: '', // optional
    endsAt: '2026-01-01T12:00:00Z', // optional
    exclusive: true, // optional
    groupId: '', // optional
    labelId: '', // optional
    labels: null, // optional
    limitPerContact: 1, // optional
    limitPerOrganization: 1, // optional
    metadata: null, // optional
    priority: 1, // optional
    productIds: null, // optional
    productSkus: null, // optional
    productSync: null, // optional
    purgeAt: '2026-01-01T12:00:00Z', // optional
    purgeBlockedReason: '', // optional
    reach: PromotionWriteReach::AUTOMATIC(), // optional
    recurrenceDays: null, // optional
    recurrenceFrom: '', // optional
    recurrenceKind: PromotionWriteRecurrenceKind::NONE(), // optional
    recurrenceUntil: '', // optional
    recurrenceWeekdays: null, // optional
    returnBehaviour: PromotionWriteReturnBehaviour::REVERSEPROPORTIONALLY(), // optional
    searchBestCombination: true, // optional
    startsAt: '2026-01-01T12:00:00Z', // optional
    status: PromotionWriteStatus::DRAFT(), // optional
    tags: null, // optional
    template: '', // optional
    timezone: '', // optional
    trashBatch: '', // optional
    whileInStock: true, // optional
    idempotencyKey: '' // optional
);```

## promotions-overlap-check

Say whether a promotion is running that a new one would meet

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsOverlapCheck();
```

## promotions-empty-trash

Empty the promotion trash, deleting each one for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEmptyTrash(
    idempotencyKey: '' // optional
);```

## promotions-purge

Delete the promotions that outlived the trash retention

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsPurge(
    idempotencyKey: '' // optional
);```

## promotions-delete

Move a promotion to the trash, or delete one in the trash for good

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## promotions-get

Read one promotion

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsGet(
    id: ''
);```

## promotions-update

Correct a promotion

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionPatchConditionMatch;
use Revenexx\Enums\PromotionPatchReach;
use Revenexx\Enums\PromotionPatchRecurrenceKind;
use Revenexx\Enums\PromotionPatchReturnBehaviour;
use Revenexx\Enums\PromotionPatchStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsUpdate(
    id: '',
    audienceChannels: null, // optional
    audienceRoles: null, // optional
    audienceSegments: null, // optional
    budgetDiscount: 9.99, // optional
    budgetRedemptions: 1, // optional
    campaignRef: '', // optional
    channelId: '', // optional
    code: '', // optional
    conditionMatch: PromotionPatchConditionMatch::ALL(), // optional
    currency: '', // optional
    deletedAt: '2026-01-01T12:00:00Z', // optional
    deletedBy: '', // optional
    deletedById: '', // optional
    description: '', // optional
    endsAt: '2026-01-01T12:00:00Z', // optional
    exclusive: true, // optional
    groupId: '', // optional
    labelId: '', // optional
    labels: null, // optional
    limitPerContact: 1, // optional
    limitPerOrganization: 1, // optional
    metadata: null, // optional
    name: '', // optional
    priority: 1, // optional
    productIds: null, // optional
    productSkus: null, // optional
    productSync: null, // optional
    purgeAt: '2026-01-01T12:00:00Z', // optional
    purgeBlockedReason: '', // optional
    reach: PromotionPatchReach::AUTOMATIC(), // optional
    recurrenceDays: null, // optional
    recurrenceFrom: '', // optional
    recurrenceKind: PromotionPatchRecurrenceKind::NONE(), // optional
    recurrenceUntil: '', // optional
    recurrenceWeekdays: null, // optional
    returnBehaviour: PromotionPatchReturnBehaviour::REVERSEPROPORTIONALLY(), // optional
    searchBestCombination: true, // optional
    startsAt: '2026-01-01T12:00:00Z', // optional
    status: PromotionPatchStatus::DRAFT(), // optional
    tags: null, // optional
    template: '', // optional
    timezone: '', // optional
    trashBatch: '', // optional
    whileInStock: true, // optional
    idempotencyKey: '' // optional
);```

## promotions-conditions

Read a promotion condition tree, assembled

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditions(
    id: ''
);```

## promotions-conditions-check

Check a promotion condition tree before it is relied on

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsConditionsCheck(
    id: '',
    idempotencyKey: '' // optional
);```

## promotions-copy

Copy a promotion as a draft under a new code

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionCopyRequestParts;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsCopy(
    id: '',
    code: '',
    parts: [PromotionCopyRequestParts::CONDITIONS()], // optional
    idempotencyKey: '' // optional
);```

## promotions-end

End a promotion now or at a date

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\PromotionEndRequestWhen;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsEnd(
    id: '',
    at: '2026-01-01T12:00:00Z', // optional
    honourReservations: true, // optional
    when: PromotionEndRequestWhen::NOW(), // optional
    idempotencyKey: '' // optional
);```

## promotions-overlaps

List the live promotions this one can meet in one cart

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsOverlaps(
    id: ''
);```

## promotions-overview

Say what a promotion does and how it stands

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsOverview(
    id: ''
);```

## promotions-restore

Bring a promotion back out of the trash

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsRestore(
    id: '',
    idempotencyKey: '' // optional
);```

## promotions-state

Report what a promotion is right now

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsState(
    id: ''
);```

## promotions-timeline

Read the redemptions of a promotion per day

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsTimeline(
    id: ''
);```

## promotions-sales-list

List the running and coming promotions, as a sales user reads them

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsSalesList(
    state: 'running', // optional
    organizationId: '', // optional
    lang: Lang::DE() // optional
);```

## promotions-sales-customers

List the customers of a sales user's book a promotion fits and who have not used it

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsSalesCustomers(
    id: '',
    lang: Lang::DE() // optional
);```

## promotions-summary

Read this app's part of the marketing start page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Promotions;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$promotions = new Promotions($client);

$result = $promotions->promotionsSummary(
    lang: Lang::DE(), // optional
    from: '2026-01-01', // optional
    to: '2026-01-01' // optional
);```
