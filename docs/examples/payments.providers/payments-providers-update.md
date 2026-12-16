```php
<?php

use Revenexx\Client;
use Revenexx\Services\PaymentsProviders;
use Revenexx\Enums\PaymentCheckoutMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$paymentsProviders = new PaymentsProviders($client);

$result = $paymentsProviders->paymentsProvidersUpdate(
    id: '',
    checkoutMode: PaymentCheckoutMode::EMBEDDED(), // optional
    credentials: [], // optional
    enabled: true, // optional
    name: 'Stripe', // optional
    options: [
        'capture_method' => 'automatic',
        'logo_url' => 'https://apps.example.com/payments/logos/stripe',
        'three_ds' => false
    ], // optional
    provider: 'stripe', // optional
    publicKey: '', // optional
    testMode: true, // optional
    webhookSecret: '', // optional
    idempotencyKey: '' // optional
);```
