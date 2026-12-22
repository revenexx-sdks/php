# customers

## customers-auth-handoff

Sign a buyer in for a trusted app

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthHandoff(
    handoffKey: '',
    actingRep: 'REP-01', // optional
    contactId: '', // optional
    email: 'einkauf@example.com', // optional
    impersonationId: '', // optional
    idempotencyKey: '' // optional
);```

## customers-auth-login

Create a platform session

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthLogin(
    password: '',
    email: 'einkauf@example.com', // optional
    identifier: 'einkauf@example.com', // optional
    idempotencyKey: '' // optional
);```

## customers-auth-logout

Revoke a platform session

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthLogout(
    sessionId: '',
    userId: '',
    idempotencyKey: '' // optional
);```

## customers-auth-magic-link

Send a sign-in link

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthMagicLink(
    email: 'einkauf@example.com',
    url: 'https://example.com',
    idempotencyKey: '' // optional
);```

## customers-auth-magic-link-confirm

Sign in with a mailed link

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthMagicLinkConfirm(
    secret: '',
    userId: '',
    idempotencyKey: '' // optional
);```

## customers-auth-me

Resolve the signed-in buyer

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthMe(
    sessionId: '',
    userId: '',
    idempotencyKey: '' // optional
);```

## customers-auth-mfa-challenge

Send a second-factor code

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;
use Revenexx\Enums\AuthMfaChallengeRequestFactor;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthMfaChallenge(
    sessionSecret: '',
    factor: AuthMfaChallengeRequestFactor::EMAIL(), // optional
    idempotencyKey: '' // optional
);```

## customers-auth-mfa-challenge-confirm

Answer a second-factor challenge

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthMfaChallengeConfirm(
    challengeId: '',
    code: '',
    sessionSecret: '',
    userId: '', // optional
    idempotencyKey: '' // optional
);```

## customers-auth-otp

Send a sign-in code

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthOtp(
    email: 'einkauf@example.com',
    idempotencyKey: '' // optional
);```

## customers-auth-otp-confirm

Sign in with a mailed code

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthOtpConfirm(
    email: 'einkauf@example.com',
    secret: '',
    idempotencyKey: '' // optional
);```

## customers-auth-recovery

Start password recovery

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthRecovery(
    email: 'einkauf@example.com',
    url: 'https://example.com',
    idempotencyKey: '' // optional
);```

## customers-auth-recovery-confirm

Confirm password recovery

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthRecoveryConfirm(
    password: '',
    secret: '',
    userId: '',
    idempotencyKey: '' // optional
);```

## customers-auth-register

Register a buyer

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthRegister(
    email: 'einkauf@example.com',
    password: '',
    billingAddress: [], // optional
    customerNumber: '10042', // optional
    firstName: 'Anna', // optional
    jobTitle: 'Einkaufsleitung', // optional
    lastName: 'Berger', // optional
    locale: 'de-DE', // optional
    organizationId: '', // optional
    organizationName: 'Beispiel Industrietechnik GmbH', // optional
    phone: '+49 30 5550123', // optional
    salutation: 'Frau', // optional
    url: 'https://shop.example.com/account', // optional
    vatId: 'DE123456789', // optional
    verificationUrl: 'https://shop.example.com/bestaetigen', // optional
    customerGroup: 'electrical_installer', // optional
    legalForm: 'gmbh', // optional
    idempotencyKey: '' // optional
);```

## customers-auth-verification

Send an address verification

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthVerification(
    url: 'https://example.com',
    userId: '',
    idempotencyKey: '' // optional
);```

## customers-auth-verification-confirm

Confirm an address

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersAuthVerificationConfirm(
    secret: '',
    userId: '',
    idempotencyKey: '' // optional
);```

## customers-principal-resolve

Resolve an acting principal

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Customers;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$customers = new Customers($client);

$result = $customers->customersPrincipalResolve(
    contactId: '', // optional
    sessionId: '', // optional
    userId: '284392058374652910', // optional
    idempotencyKey: '' // optional
);```
