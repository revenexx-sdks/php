```php
<?php

use Revenexx\Client;
use Revenexx\Services\Procurement;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$procurement = new Procurement($client);

$result = $procurement->procurementSubmit(
    cartId: '',
    items: [],
    billingAddress: [], // optional
    buyer: [], // optional
    channelId: '', // optional
    contactId: '', // optional
    currency: '', // optional
    customerOrderNumber: '', // optional
    externalRef: '', // optional
    metadata: [], // optional
    organizationId: '', // optional
    payment: [], // optional
    senderCountry: 'DE', // optional
    shipping: [], // optional
    shippingAddress: [], // optional
    userData: [], // optional
    idempotencyKey: '', // optional
    charges: [], // optional
    surcharges: [] // optional
);```
