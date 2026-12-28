# orders

## orders-list

Find orders

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrderStatus;
use Revenexx\Enums\OrderPaymentStatus;
use Revenexx\Enums\OrderFulfillmentStatus;
use Revenexx\Enums\OrderCancellationKind;
use Revenexx\Enums\OrderCheckoutStep;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersList(
    id: '', // optional
    number: 'ORD-000123', // optional
    customerOrderNumber: 'PO-2026-0042', // optional
    externalRef: 'ERP-4711', // optional
    acknowledgedAt: '2026-01-01T12:00:00Z', // optional
    cartId: '', // optional
    contactId: '', // optional
    organizationId: '', // optional
    channelId: '', // optional
    currency: 'EUR', // optional
    status: OrderStatus::PENDING(), // optional
    paymentStatus: OrderPaymentStatus::OPEN(), // optional
    fulfillmentStatus: OrderFulfillmentStatus::UNFULFILLED(), // optional
    onHold: true, // optional
    holdReason: 'Credit check pending', // optional
    itemCount: 3, // optional
    lineCount: 2, // optional
    subtotal: 149.7, // optional
    discountTotal: 7.85, // optional
    shippingTotal: 5.9, // optional
    shippingTaxRate: 19, // optional
    shippingTaxAmount: 1.12, // optional
    paymentFeeAmount: 2.5, // optional
    paymentFeeTaxRate: 19, // optional
    paymentFeeTaxAmount: 0.48, // optional
    taxTotal: 29.56, // optional
    grandTotal: 185.16, // optional
    placedAt: '2026-01-01T12:00:00Z', // optional
    placedOn: '2026-01-01', // optional
    completedAt: '2026-01-01T12:00:00Z', // optional
    cancelledAt: '2026-01-01T12:00:00Z', // optional
    cancellationKind: OrderCancellationKind::CANCELLATION(), // optional
    cancelledBy: '66666666-6666-4666-8666-666666666666', // optional
    cancellationReason: 'Over the quarterly budget', // optional
    externalId: 'SO-004711', // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    requestedDeliveryDate: '2026-01-01', // optional
    utmCampaign: 'herbst-2026', // optional
    campaignRef: '', // optional
    placedByRep: 'VK-04711', // optional
    placedByRepName: 'Anna Berger', // optional
    placedByRepExternalId: '4711', // optional
    importedAt: '2026-01-01T12:00:00Z', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    surchargeTotal: 1.5, // optional
    surchargeTaxAmount: 0.285, // optional
    chargeTotal: 0.04, // optional
    chargeTaxAmount: 0.0076, // optional
    chargeShownTotal: 0, // optional
    checkoutKey: 'cart:4d7e0f0a-0000-4000-8000-000000000001:9f2c1b7e', // optional
    checkoutStep: OrderCheckoutStep::WRITING(), // optional
    checkoutStepAt: '2026-01-01T12:00:00Z' // optional
);```

## orders-checkout

Order from a calculation

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersCheckout(
    calculationId: '',
    costCenter: '4711', // optional
    customerOrderNumber: 'PO-2026-0042', // optional
    metadata: [
        'erp_batch' => '2026-W32'
    ], // optional
    placedByRep: 'VK-04711', // optional
    userData: [
        'campaign' => 'spring-catalogue',
        'requested_date' => '2026-03-17',
        'source' => 'webshop'
    ], // optional
    idempotencyKey: '' // optional
);```

## orders-checkout-calculate

Work out what a purchase costs

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersCheckoutCalculate(
    billingAddress: [
        'address_line1' => 'Musterstraße 12',
        'country_code' => 'DE',
        'formatted' => [
            'Anna Berger',
            'Beispiel Industrietechnik GmbH',
            'Musterstraße 12',
            '10115 Berlin',
            'GERMANY'
        ],
        'locality' => 'Berlin',
        'organization_name' => 'Beispiel Industrietechnik GmbH',
        'postal_code' => '10115',
        'recipient_name' => 'Anna Berger'
    ], // optional
    calculationId: '', // optional
    cartId: '', // optional
    payment: [], // optional
    quoteId: '', // optional
    requestedDeliveryDate: '2026-01-01', // optional
    shipping: [], // optional
    shippingAddress: [
        'address_line1' => 'Musterstraße 12',
        'country_code' => 'DE',
        'formatted' => [
            'Anna Berger',
            'Beispiel Industrietechnik GmbH',
            'Musterstraße 12',
            '10115 Berlin',
            'GERMANY'
        ],
        'locality' => 'Berlin',
        'organization_name' => 'Beispiel Industrietechnik GmbH',
        'postal_code' => '10115',
        'recipient_name' => 'Anna Berger'
    ], // optional
    voucherCodes: [], // optional
    idempotencyKey: '' // optional
);```

## orders-checkout-calculations-get

Read a calculation again

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersCheckoutCalculationsGet(
    id: ''
);```

## orders-checkout-prepare

Prepare an order for approval

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersCheckoutPrepare(
    calculationId: '',
    costCenter: '4711', // optional
    customerOrderNumber: 'PO-2026-0042', // optional
    metadata: [
        'erp_batch' => '2026-W32'
    ], // optional
    placedByRep: 'VK-04711', // optional
    userData: [
        'campaign' => 'spring-catalogue',
        'requested_date' => '2026-03-17',
        'source' => 'webshop'
    ], // optional
    idempotencyKey: '' // optional
);```

## orders-import

Import order history from a source system

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersImport(
    rows: [],
    dryRun: true, // optional
    idempotencyKey: '' // optional
);```

## orders-migrations-line-count

Count the lines of orders stored before line_count

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersMigrationsLineCount(
    cursor: '', // optional
    limit: 200, // optional
    idempotencyKey: '' // optional
);```

## orders-migrations-requested-delivery-date

Lift the wanted delivery date into its own field

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersMigrationsRequestedDeliveryDate(
    cursor: '', // optional
    limit: 500, // optional
    idempotencyKey: '' // optional
);```

## orders-migrations-return-positions

Name return positions stored without SKU and name

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersMigrationsReturnPositions(
    cursor: '', // optional
    limit: 200, // optional
    idempotencyKey: '' // optional
);```

## orders-number-ranges-list

List number ranges

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersNumberRangesList(
    id: '', // optional
    code: 'order', // optional
    prefix: 'ORD-', // optional
    suffix: '', // optional
    padding: 6, // optional
    counter: 123, // optional
    step: 1, // optional
    positionStep: 10, // optional
    title: 'Order numbers', // optional
    active: true, // optional
    channelId: '', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```

## orders-number-ranges-create

Create a number range

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersNumberRangesCreate(
    code: 'order',
    active: true, // optional
    channelId: '', // optional
    counter: 123, // optional
    labels: [
        'de' => 'Bestellnummern',
        'en' => 'Order numbers'
    ], // optional
    metadata: [
        'owner' => 'erp-sync'
    ], // optional
    padding: 6, // optional
    positionStep: 10, // optional
    prefix: 'ORD-', // optional
    step: 1, // optional
    suffix: '', // optional
    title: 'Order numbers', // optional
    idempotencyKey: '' // optional
);```

## orders-number-ranges-defaults

Seed the standard number ranges

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersNumberRangesDefaults(
    idempotencyKey: '' // optional
);```

## orders-number-ranges-delete

Delete a number range

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersNumberRangesDelete(
    id: '',
    idempotencyKey: '' // optional
);```

## orders-number-ranges-get

Read one number range

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersNumberRangesGet(
    id: ''
);```

## orders-number-ranges-update

Change how a range numbers

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersNumberRangesUpdate(
    id: '',
    active: true, // optional
    channelId: '', // optional
    code: 'order', // optional
    counter: 123, // optional
    labels: [
        'de' => 'Bestellnummern',
        'en' => 'Order numbers'
    ], // optional
    metadata: [
        'owner' => 'erp-sync'
    ], // optional
    padding: 6, // optional
    positionStep: 10, // optional
    prefix: 'ORD-', // optional
    step: 1, // optional
    suffix: '', // optional
    title: 'Order numbers', // optional
    idempotencyKey: '' // optional
);```

## orders-place

Place an order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersPlace(
    items: [],
    attribution: [
        'campaign_ref' => 'c0ffee00-0000-4000-8000-000000000001',
        'consent' => [
            'ads' => false,
            'analytics' => true,
            'policy_version' => '2026-07'
        ],
        'objection_notice_shown' => true,
        'utm_campaign' => 'herbst-2026',
        'utm_medium' => 'email',
        'utm_source' => 'newsletter'
    ], // optional
    billingAddress: [
        'address_line1' => 'Musterstraße 12',
        'country_code' => 'DE',
        'formatted' => [
            'Anna Berger',
            'Beispiel Industrietechnik GmbH',
            'Musterstraße 12',
            '10115 Berlin',
            'GERMANY'
        ],
        'locality' => 'Berlin',
        'organization_name' => 'Beispiel Industrietechnik GmbH',
        'postal_code' => '10115',
        'recipient_name' => 'Anna Berger'
    ], // optional
    buyer: [
        'company' => 'Beispiel Industrietechnik GmbH',
        'customer_number' => 'K-10042',
        'email' => 'anna.berger@example.com',
        'name' => 'Anna Berger'
    ], // optional
    cartId: '', // optional
    channelId: '', // optional
    contactId: '', // optional
    currency: 'EUR', // optional
    customerOrderNumber: 'PO-2026-0042', // optional
    discounts: [], // optional
    externalId: 'SO-004711', // optional
    externalRefs: [
        'legacy_shop' => '88231',
        'procurement_platform' => 'PO-2026-0042'
    ], // optional
    grandTotal: 243.9, // optional
    metadata: [
        'erp_batch' => '2026-W32'
    ], // optional
    organizationId: '', // optional
    payment: [
        'method' => 'invoice',
        'status' => 'open'
    ], // optional
    placedByRep: 'VK-04711', // optional
    requestedDeliveryDate: '2026-03-17', // optional
    senderCountry: 'DE', // optional
    shipping: [
        'method' => 'standard',
        'price' => 5.9,
        'tax_rate' => 19
    ], // optional
    shippingAddress: [
        'address_line1' => 'Musterstraße 12',
        'country_code' => 'DE',
        'formatted' => [
            'Anna Berger',
            'Beispiel Industrietechnik GmbH',
            'Musterstraße 12',
            '10115 Berlin',
            'GERMANY'
        ],
        'locality' => 'Berlin',
        'organization_name' => 'Beispiel Industrietechnik GmbH',
        'postal_code' => '10115',
        'recipient_name' => 'Anna Berger'
    ], // optional
    shippingTotal: 5.9, // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2MDAwMCI="',
        'raw' => [
            'Document_Type' => 'Order',
            'Payment_Terms_Code' => '14 TAGE'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    userData: [
        'campaign' => 'spring-catalogue',
        'requested_date' => '2026-03-17',
        'source' => 'webshop'
    ], // optional
    surcharges: [], // optional
    idempotencyKey: '', // optional
    charges: [], // optional
    checkout: [] // optional
);```

## orders-reports-customer-rollup

Roll up order facts per organization

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrderStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReportsCustomerRollup(
    asOf: '2026-01-01T12:00:00Z', // optional
    contactIds: [], // optional
    cursor: '', // optional
    organizationIds: [], // optional
    statuses: [OrderStatus::PENDING()], // optional
    idempotencyKey: '' // optional
);```

## orders-return-reasons-list

List the return reasons this tenant keeps

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrderVocabularyTone;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReturnReasonsList(
    id: '', // optional
    code: 'damaged', // optional
    title: 'Damaged in transit', // optional
    description: 'The goods arrived broken. A carrier claim usually follows.', // optional
    isDefault: true, // optional
    tone: OrderVocabularyTone::NEUTRAL(), // optional
    position: 3, // optional
    isSystem: true, // optional
    active: true, // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```

## orders-return-reasons-get

Read one return reason

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReturnReasonsGet(
    id: ''
);```

## orders-returns-list

List the returns across all orders

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrderReturnStatus;
use Revenexx\Enums\OrderReturnRefundMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReturnsList(
    id: '', // optional
    orderId: '', // optional
    number: 'RET-000123', // optional
    status: OrderReturnStatus::REGISTERED(), // optional
    reasonCode: 'damaged', // optional
    reason: 'Two of the four arrived with a cracked housing', // optional
    registeredAt: 'gte.2026-10-01T00:00:00Z', // optional
    receivedAt: 'gte.2026-10-01T00:00:00Z', // optional
    completedAt: 'gte.2026-10-01T00:00:00Z', // optional
    rejectedAt: 'gte.2026-10-01T00:00:00Z', // optional
    resolution: 'refund', // optional
    refundMode: OrderReturnRefundMode::PROPORTIONAL(), // optional
    refundTotal: 64.67, // optional
    discountReturned: 5.23, // optional
    externalId: 'RMA-000271', // optional
    sourceSyncedAt: 'gte.2026-10-01T00:00:00Z', // optional
    createdAt: 'gte.2026-10-01T00:00:00Z', // optional
    updatedAt: 'gte.2026-10-01T00:00:00Z', // optional
    organizationId: '', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```

## orders-savings

Read what a customer saved with promotions

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersSavings(
    organizationId: '', // optional
    contactId: '', // optional
    from: '2026-01-01', // optional
    to: '2027-01-01', // optional
    reasons: 'promotion' // optional
);```

## orders-shipments-mark-delivered

Mark a shipment delivered by hand

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersShipmentsMarkDelivered(
    id: '',
    deliveredAt: '2026-01-01T12:00:00Z', // optional
    note: 'Signed for by M. Weber at goods-in', // optional
    idempotencyKey: '' // optional
);```

## orders-vocabularies-list

List the enums this app publishes

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersVocabulariesList();
```

## orders-vocabularies-get

Read one vocabulary and its values

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrdersVocabulariesGetName;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersVocabulariesGet(
    name: OrdersVocabulariesGetName::CANCELLATIONKINDS()
);```

## orders-get

Read one order with everything on it

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersGet(
    id: ''
);```

## orders-update

Correct an order after placement

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersUpdate(
    id: '',
    billingAddress: [
        'address_line1' => 'Musterstraße 12',
        'country_code' => 'DE',
        'formatted' => [
            'Anna Berger',
            'Beispiel Industrietechnik GmbH',
            'Musterstraße 12',
            '10115 Berlin',
            'GERMANY'
        ],
        'locality' => 'Berlin',
        'organization_name' => 'Beispiel Industrietechnik GmbH',
        'postal_code' => '10115',
        'recipient_name' => 'Anna Berger'
    ], // optional
    buyer: [
        'company' => 'Beispiel Industrietechnik GmbH',
        'customer_number' => 'K-10042',
        'email' => 'anna.berger@example.com',
        'name' => 'Anna Berger'
    ], // optional
    customerOrderNumber: 'PO-2026-0042', // optional
    externalId: 'SO-004711', // optional
    externalRefs: [
        'legacy_shop' => '88231',
        'procurement_platform' => 'PO-2026-0042'
    ], // optional
    metadata: [
        'erp_batch' => '2026-W32'
    ], // optional
    requestedDeliveryDate: '2026-03-17', // optional
    senderCountry: 'DE', // optional
    shippingAddress: [
        'address_line1' => 'Musterstraße 12',
        'country_code' => 'DE',
        'formatted' => [
            'Anna Berger',
            'Beispiel Industrietechnik GmbH',
            'Musterstraße 12',
            '10115 Berlin',
            'GERMANY'
        ],
        'locality' => 'Berlin',
        'organization_name' => 'Beispiel Industrietechnik GmbH',
        'postal_code' => '10115',
        'recipient_name' => 'Anna Berger'
    ], // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2MDAwMCI="',
        'raw' => [
            'Document_Type' => 'Order',
            'Payment_Terms_Code' => '14 TAGE'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    userData: [
        'campaign' => 'spring-catalogue',
        'requested_date' => '2026-03-17',
        'source' => 'webshop'
    ], // optional
    idempotencyKey: '' // optional
);```

## orders-acknowledge

Confirm the ERP has taken the order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersAcknowledge(
    id: '',
    externalId: 'SO-004711', // optional
    externalRef: 'ERP-4711', // optional
    externalRefs: [
        'legacy_shop' => '88231',
        'procurement_platform' => 'PO-2026-0042'
    ], // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2MDAwMCI="',
        'raw' => [
            'Document_Type' => 'Order',
            'Payment_Terms_Code' => '14 TAGE'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## orders-approve

Approve an order awaiting approval

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersApprove(
    id: '',
    idempotencyKey: '' // optional
);```

## orders-cancel

Cancel the whole order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersCancel(
    id: '',
    cancelledBy: 'service-desk', // optional
    cancelledByOther: 'Außendienst Süd', // optional
    reason: 'Customer withdrew the order', // optional
    dryRun: true, // optional
    idempotencyKey: '' // optional
);```

## orders-comments-list

Read the notes on an order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrderCommentVisibility;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersCommentsList(
    id: '',
    idQuery: '', // optional
    body: 'Called the customer, delivery agreed for next week.', // optional
    visibility: OrderCommentVisibility::INTERNAL(), // optional
    author: 'service-desk', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```

## orders-comments-create

Add a note to an order

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrderCommentVisibility;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersCommentsCreate(
    id: '',
    body: 'Called the customer, delivery agreed for next week.',
    author: 'service-desk', // optional
    visibility: OrderCommentVisibility::INTERNAL(), // optional
    idempotencyKey: '' // optional
);```

## orders-complete

Close the order by hand

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersComplete(
    id: '',
    checkOpen: true, // optional
    completedBy: 'service-desk', // optional
    idempotencyKey: '' // optional
);```

## orders-events-list

Read an order's history

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersEventsList(
    id: '',
    idQuery: '', // optional
    name: 'order.shipment.created', // optional
    actor: '', // optional
    idempotencyKey: 'order.cancelled:7f3a9c1e-0000-4000-8000-000000000001', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc' // optional
);```

## orders-hold

Put an order on hold

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersHold(
    id: '',
    reason: 'Credit check pending', // optional
    idempotencyKey: '' // optional
);```

## orders-items-cancel

Cancel quantities off single positions

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersItemsCancel(
    id: '',
    positions: [],
    cancelledBy: 'service-desk', // optional
    cancelledByOther: 'Außendienst Süd', // optional
    reason: 'Out of stock, customer agreed', // optional
    idempotencyKey: '' // optional
);```

## orders-payment-status-update

Tell the order where its money stands

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrderPaymentStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersPaymentStatusUpdate(
    id: '',
    status: OrderPaymentStatus::OPEN(),
    paymentId: 'pay_000000000001', // optional
    transactionReference: 'pay_000000000001', // optional
    idempotencyKey: '' // optional
);```

## orders-reject

Reject an order awaiting approval

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReject(
    id: '',
    reason: 'Over the quarterly budget for this cost centre',
    idempotencyKey: '' // optional
);```

## orders-return

Register a return

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReturn(
    id: '',
    externalId: 'RMA-000271', // optional
    externalRefs: [
        'rma_portal' => 'C-2026-0917'
    ], // optional
    metadata: [
        'rma_portal_case' => 'C-2026-0917'
    ], // optional
    positions: [], // optional
    reason: 'Two of the four arrived with a cracked housing', // optional
    reasonCode: 'damaged', // optional
    restock: true, // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2MDAwMCI="',
        'raw' => [
            'Credit_Memo_No' => 'GS-004411',
            'Return_Reason_Code' => 'TRANSPORT'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    idempotencyKey: '' // optional
);```

## orders-returnable

Ask what may still be returned

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReturnable(
    id: ''
);```

## orders-returns-complete

Settle a return in the customer's favour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrderReturnSettlement;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReturnsComplete(
    id: '',
    rid: '',
    resolution: OrderReturnSettlement::REFUND(), // optional
    idempotencyKey: '' // optional
);```

## orders-returns-receive

Record that returned goods arrived

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReturnsReceive(
    id: '',
    rid: '',
    data: [],
    idempotencyKey: '' // optional
);```

## orders-returns-reject

Refuse a return

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;
use Revenexx\Enums\OrderReturnRefusal;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersReturnsReject(
    id: '',
    rid: '',
    reason: 'Returned outside the agreed window', // optional
    resolution: OrderReturnRefusal::WEARANDTEAR(), // optional
    idempotencyKey: '' // optional
);```

## orders-ship

Record a shipment

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersShip(
    id: '',
    carrier: 'DHL', // optional
    carrierCode: 'dhl-paket', // optional
    externalId: 'WS-000815', // optional
    externalRefs: [
        'carrier_portal' => 'DHL-2026-77120'
    ], // optional
    metadata: [
        'warehouse' => 'HAM-1'
    ], // optional
    number: 'DEL-000123', // optional
    positions: [], // optional
    shippedAt: '2026-01-01T12:00:00Z', // optional
    sourceData: [
        'etag' => 'W/"JzQ0O0c2MDAwMCI="',
        'raw' => [
            'Posting_Date' => '2026-09-28',
            'Shipment_Method_Code' => 'EXW'
        ],
        'system' => 'business-central'
    ], // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    trackingCode: '00340434161234567890', // optional
    trackingUrl: 'https://example.com/track/00340434161234567890', // optional
    idempotencyKey: '' // optional
);```

## orders-shippable

Ask what may still be shipped

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersShippable(
    id: ''
);```

## orders-unhold

Release a hold

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Orders;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$orders = new Orders($client);

$result = $orders->ordersUnhold(
    id: '',
    data: [],
    idempotencyKey: '' // optional
);```
