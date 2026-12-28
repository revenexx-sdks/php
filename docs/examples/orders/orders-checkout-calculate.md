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
