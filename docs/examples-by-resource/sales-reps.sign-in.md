# sales-reps.sign-in

## sales-reps-auth-invitation-accept

Take an invitation up and set the password

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthInvitationAccept(
    secret: '',
    userId: 'usr_7c19f4a2e0',
    password: '' // optional
);```

## sales-reps-auth-login

Sign a rep in with their address and password

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthLogin(
    email: 'jana.berger@example.com',
    password: ''
);```

## sales-reps-auth-logout

End one of a rep's sessions

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthLogout(
    sessionId: 'ses_5f2a91c3d7',
    userId: 'usr_7c19f4a2e0'
);```

## sales-reps-auth-magic-link-request

Mail a rep a link that signs them in

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthMagicLinkRequest(
    email: 'jana.berger@example.com',
    url: 'https://reps.example.com/sign-in' // optional
);```

## sales-reps-auth-magic-link-confirm

Sign a rep in with the mailed link

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthMagicLinkConfirm(
    secret: '',
    userId: 'usr_7c19f4a2e0'
);```

## sales-reps-auth-me

The rep behind a session, or 401

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthMe(
    sessionId: 'ses_5f2a91c3d7',
    userId: 'usr_7c19f4a2e0'
);```

## sales-reps-auth-mfa-challenge-request

Mail the second-factor code again, or ask for the authenticator's

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;
use Revenexx\Enums\RepMfaFactor;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthMfaChallengeRequest(
    sessionSecret: '',
    factor: RepMfaFactor::EMAIL() // optional
);```

## sales-reps-auth-mfa-challenge-confirm

Confirm the second-factor code

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthMfaChallengeConfirm(
    challengeId: 'chl_19e0c4b7aa',
    code: '',
    sessionSecret: ''
);```

## sales-reps-auth-otp-request

Mail a rep a one-time code

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthOtpRequest(
    email: 'jana.berger@example.com'
);```

## sales-reps-auth-otp-confirm

Sign a rep in with the mailed code

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthOtpConfirm(
    code: '',
    email: 'jana.berger@example.com'
);```

## sales-reps-auth-recovery-request

Mail a rep a link to set a new password

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthRecoveryRequest(
    email: 'jana.berger@example.com',
    url: 'https://reps.example.com/sign-in' // optional
);```

## sales-reps-auth-recovery-confirm

Set a new password with the mailed link

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthRecoveryConfirm(
    password: '',
    secret: '',
    userId: 'usr_7c19f4a2e0'
);```

## sales-reps-reps-identity

Link or create a rep's login, mailing nothing

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsRepsIdentity(
    id: ''
);```

## sales-reps-reps-invite

Give a rep their login and mail the invitation

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsRepsInvite(
    id: '',
    inviter: 'Jana Berger', // optional
    team: 'Außendienst Süd', // optional
    url: 'https://reps.example.com/sign-in' // optional
);```
