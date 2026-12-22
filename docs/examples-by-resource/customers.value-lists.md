# customers.value-lists

## customers-address-types-list

The address types this tenant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersAddressTypesList(
    active: true // optional
);```

## customers-address-types-create

Add an address type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\AddressTypeRowCreateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersAddressTypesCreate(
    code: '',
    title: 'Shipping address',
    active: true, // optional
    description: 'Where the goods go.', // optional
    descriptions: [
        'de' => 'Wohin die Ware geliefert wird.',
        'en' => 'Where the goods go.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Lieferadresse',
        'en' => 'Shipping address'
    ], // optional
    position: 1, // optional
    tone: AddressTypeRowCreateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-address-types-delete

Remove an address type nothing uses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersAddressTypesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## customers-address-types-get

Read one address type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersAddressTypesGet(
    id: ''
);```

## customers-address-types-update

Rename an address type or move it in the order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\AddressTypeRowUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersAddressTypesUpdate(
    id: '',
    active: true, // optional
    description: 'Where the goods go.', // optional
    descriptions: [
        'de' => 'Wohin die Ware geliefert wird.',
        'en' => 'Where the goods go.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Lieferadresse',
        'en' => 'Shipping address'
    ], // optional
    position: 1, // optional
    title: 'Shipping address', // optional
    tone: AddressTypeRowUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-contact-event-kinds-list

The activity types this tenant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactEventKindsList(
    active: true // optional
);```

## customers-contact-event-kinds-create

Add an activity type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\ContactEventKindCreateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactEventKindsCreate(
    code: '',
    title: 'Phone call',
    active: true, // optional
    description: 'Somebody spoke to this person on the phone.', // optional
    descriptions: [
        'de' => 'Es wurde mit dieser Person telefoniert.',
        'en' => 'Somebody spoke to this person on the phone.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Telefonat',
        'en' => 'Phone call'
    ], // optional
    position: 1, // optional
    tone: ContactEventKindCreateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-contact-event-kinds-delete

Remove an activity type nothing uses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactEventKindsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## customers-contact-event-kinds-get

Read one activity type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactEventKindsGet(
    id: ''
);```

## customers-contact-event-kinds-update

Rename an activity type or move it in the order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\ContactEventKindUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactEventKindsUpdate(
    id: '',
    active: true, // optional
    description: 'Somebody spoke to this person on the phone.', // optional
    descriptions: [
        'de' => 'Es wurde mit dieser Person telefoniert.',
        'en' => 'Somebody spoke to this person on the phone.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Telefonat',
        'en' => 'Phone call'
    ], // optional
    position: 1, // optional
    title: 'Phone call', // optional
    tone: ContactEventKindUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-contact-lifecycle-stages-list

The contact stages this tenant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactLifecycleStagesList(
    active: true // optional
);```

## customers-contact-lifecycle-stages-create

Add a contact stage

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\ContactLifecycleStageCreateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactLifecycleStagesCreate(
    code: '',
    title: 'Lead',
    active: true, // optional
    description: 'Showed an interest of their own — a form, a fair, a call.', // optional
    descriptions: [
        'de' => 'Hat selbst Interesse gezeigt.',
        'en' => 'Showed an interest of their own.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Lead',
        'en' => 'Lead'
    ], // optional
    position: 1, // optional
    tone: ContactLifecycleStageCreateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-contact-lifecycle-stages-delete

Remove a contact stage nothing uses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactLifecycleStagesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## customers-contact-lifecycle-stages-get

Read one contact stage

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactLifecycleStagesGet(
    id: ''
);```

## customers-contact-lifecycle-stages-update

Rename a contact stage or move it in the order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\ContactLifecycleStageUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactLifecycleStagesUpdate(
    id: '',
    active: true, // optional
    description: 'Showed an interest of their own — a form, a fair, a call.', // optional
    descriptions: [
        'de' => 'Hat selbst Interesse gezeigt.',
        'en' => 'Showed an interest of their own.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Lead',
        'en' => 'Lead'
    ], // optional
    position: 1, // optional
    title: 'Lead', // optional
    tone: ContactLifecycleStageUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-contact-point-kinds-list

The recipient types this tenant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactPointKindsList(
    active: true // optional
);```

## customers-contact-point-kinds-create

Add a recipient type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\ContactPointKindCreateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactPointKindsCreate(
    code: '',
    title: 'Invoice',
    active: true, // optional
    description: 'Where the invoice is sent.', // optional
    descriptions: [
        'de' => 'Wohin die Rechnung geschickt wird.',
        'en' => 'Where the invoice is sent.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Rechnung',
        'en' => 'Invoice'
    ], // optional
    position: 1, // optional
    tone: ContactPointKindCreateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-contact-point-kinds-delete

Remove a recipient type nothing uses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactPointKindsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## customers-contact-point-kinds-get

Read one recipient type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactPointKindsGet(
    id: ''
);```

## customers-contact-point-kinds-update

Rename a recipient type or move it in the order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\ContactPointKindUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersContactPointKindsUpdate(
    id: '',
    active: true, // optional
    description: 'Where the invoice is sent.', // optional
    descriptions: [
        'de' => 'Wohin die Rechnung geschickt wird.',
        'en' => 'Where the invoice is sent.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Rechnung',
        'en' => 'Invoice'
    ], // optional
    position: 1, // optional
    title: 'Invoice', // optional
    tone: ContactPointKindUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-customer-groups-list

The customer groups this tenant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersCustomerGroupsList(
    active: true // optional
);```

## customers-customer-groups-create

Add a customer group

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\CustomerGroupCreateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersCustomerGroupsCreate(
    code: '',
    title: 'Electrical installer',
    active: true, // optional
    description: 'Installs electrical systems for third parties.', // optional
    descriptions: [
        'de' => 'Errichtet elektrische Anlagen für Dritte.',
        'en' => 'Installs electrical systems for third parties.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Elektroinstallationsbetrieb',
        'en' => 'Electrical installer'
    ], // optional
    position: 1, // optional
    tone: CustomerGroupCreateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-customer-groups-delete

Remove a customer group nothing uses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersCustomerGroupsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## customers-customer-groups-get

Read one customer group

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersCustomerGroupsGet(
    id: ''
);```

## customers-customer-groups-update

Rename a customer group or move it in the order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\CustomerGroupUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersCustomerGroupsUpdate(
    id: '',
    active: true, // optional
    description: 'Installs electrical systems for third parties.', // optional
    descriptions: [
        'de' => 'Errichtet elektrische Anlagen für Dritte.',
        'en' => 'Installs electrical systems for third parties.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Elektroinstallationsbetrieb',
        'en' => 'Electrical installer'
    ], // optional
    position: 1, // optional
    title: 'Electrical installer', // optional
    tone: CustomerGroupUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-defaults

Seed this tenant's value sets

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersDefaults(
    data: [],
    idempotencyKey: '' // optional
);```

## customers-legal-forms-list

The legal forms this tenant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLegalFormsList(
    active: true // optional
);```

## customers-legal-forms-create

Add a legal form

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\LegalFormCreateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLegalFormsCreate(
    code: '',
    title: 'GmbH',
    active: true, // optional
    description: 'Gesellschaft mit beschränkter Haftung.', // optional
    descriptions: [
        'de' => 'Gesellschaft mit beschränkter Haftung.',
        'en' => 'Private limited company.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'GmbH',
        'en' => 'GmbH'
    ], // optional
    position: 1, // optional
    tone: LegalFormCreateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-legal-forms-delete

Remove a legal form nothing uses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLegalFormsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## customers-legal-forms-get

Read one legal form

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLegalFormsGet(
    id: ''
);```

## customers-legal-forms-update

Rename a legal form or move it in the order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\LegalFormUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLegalFormsUpdate(
    id: '',
    active: true, // optional
    description: 'Gesellschaft mit beschränkter Haftung.', // optional
    descriptions: [
        'de' => 'Gesellschaft mit beschränkter Haftung.',
        'en' => 'Private limited company.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'GmbH',
        'en' => 'GmbH'
    ], // optional
    position: 1, // optional
    title: 'GmbH', // optional
    tone: LegalFormUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-lifecycle-stages-list

The lifecycle stages this tenant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLifecycleStagesList(
    active: true // optional
);```

## customers-lifecycle-stages-create

Add a lifecycle stage

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\LifecycleStageCreateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLifecycleStagesCreate(
    code: '',
    title: 'Customer',
    active: true, // optional
    description: 'Has ordered at least once and is being served.', // optional
    descriptions: [
        'de' => 'Hat mindestens einmal bestellt und wird betreut.',
        'en' => 'Has ordered at least once and is being served.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Kunde',
        'en' => 'Customer'
    ], // optional
    position: 1, // optional
    tone: LifecycleStageCreateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-lifecycle-stages-delete

Remove a lifecycle stage nothing uses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLifecycleStagesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## customers-lifecycle-stages-get

Read one lifecycle stage

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLifecycleStagesGet(
    id: ''
);```

## customers-lifecycle-stages-update

Rename a lifecycle stage or move it in the order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\LifecycleStageUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersLifecycleStagesUpdate(
    id: '',
    active: true, // optional
    description: 'Has ordered at least once and is being served.', // optional
    descriptions: [
        'de' => 'Hat mindestens einmal bestellt und wird betreut.',
        'en' => 'Has ordered at least once and is being served.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Kunde',
        'en' => 'Customer'
    ], // optional
    position: 1, // optional
    title: 'Customer', // optional
    tone: LifecycleStageUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-payment-terms-list

The payment terms this tenant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersPaymentTermsList(
    active: true // optional
);```

## customers-payment-terms-create

Add a payment term

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\PaymentTermCreateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersPaymentTermsCreate(
    code: '',
    title: 'Net 30 days',
    active: true, // optional
    description: 'Invoice due 30 days after the delivery note.', // optional
    descriptions: [
        'de' => 'Rechnung 30 Tage nach Lieferschein fällig.',
        'en' => 'Invoice due 30 days after the delivery note.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Zahlbar in 30 Tagen',
        'en' => 'Net 30 days'
    ], // optional
    position: 1, // optional
    tone: PaymentTermCreateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-payment-terms-delete

Remove a payment term nothing uses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersPaymentTermsDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## customers-payment-terms-get

Read one payment term

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersPaymentTermsGet(
    id: ''
);```

## customers-payment-terms-update

Rename a payment term or move it in the order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\PaymentTermUpdateRequestTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersPaymentTermsUpdate(
    id: '',
    active: true, // optional
    description: 'Invoice due 30 days after the delivery note.', // optional
    descriptions: [
        'de' => 'Rechnung 30 Tage nach Lieferschein fällig.',
        'en' => 'Invoice due 30 days after the delivery note.'
    ], // optional
    isDefault: true, // optional
    labels: [
        'de' => 'Zahlbar in 30 Tagen',
        'en' => 'Net 30 days'
    ], // optional
    position: 1, // optional
    title: 'Net 30 days', // optional
    tone: PaymentTermUpdateRequestTone::NEUTRAL(), // optional
    idempotencyKey: '' // optional
);```

## customers-vocabularies-list

List the vocabularies

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersVocabulariesList();
```

## customers-vocabularies-get

Read one vocabulary

```php
<?php

use Revenexx\Client;
use Revenexx\Services\CustomersValueLists;
use Revenexx\Enums\CustomersVocabulariesGetName;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customersValueLists = new CustomersValueLists($client);

$result = $customersValueLists->customersVocabulariesGet(
    name: CustomersVocabulariesGetName::ADDRESSTYPES()
);```
