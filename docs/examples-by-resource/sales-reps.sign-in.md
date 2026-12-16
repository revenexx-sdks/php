# sales-reps.sign-in

## sales-reps-auth-approvals-read

The sign-ins waiting for the rep's phone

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

$result = $salesRepsSignIn->salesRepsAuthApprovalsRead();
```

## sales-reps-auth-approvals-answer

Approve or deny a sign-in on the phone

```php
<?php

use Revenexx\Client;
use Revenexx\Services\SalesRepsSignIn;
use Revenexx\Enums\RepSignInDecision;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$salesRepsSignIn = new SalesRepsSignIn($client);

$result = $salesRepsSignIn->salesRepsAuthApprovalsAnswer(
    id: '',
    decision: RepSignInDecision::APPROVE(),
    code: '492018', // optional
    number: 47, // optional
    idempotencyKey: '' // optional
);```

## sales-reps-auth-enrol

Sign the authenticator app in with the QR code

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

$result = $salesRepsSignIn->salesRepsAuthEnrol(
    enrolment: '',
    idempotencyKey: '' // optional
);```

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
    password: '', // optional
    idempotencyKey: '' // optional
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
    password: '',
    idempotencyKey: '' // optional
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
    userId: 'usr_7c19f4a2e0',
    idempotencyKey: '' // optional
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
    url: 'https://reps.example.com/sign-in', // optional
    idempotencyKey: '' // optional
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
    userId: 'usr_7c19f4a2e0',
    idempotencyKey: '' // optional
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
    userId: 'usr_7c19f4a2e0',
    idempotencyKey: '' // optional
);```

## sales-reps-auth-mfa-approval-request

Ask the phone to confirm a sign-in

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

$result = $salesRepsSignIn->salesRepsAuthMfaApprovalRequest(
    sessionSecret: '',
    ip: '', // optional
    userAgent: '', // optional
    idempotencyKey: '' // optional
);```

## sales-reps-auth-mfa-approval-confirm

Ask how the phone answered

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

$result = $salesRepsSignIn->salesRepsAuthMfaApprovalConfirm(
    requestId: '',
    sessionSecret: '',
    idempotencyKey: '' // optional
);```

## sales-reps-auth-mfa-authenticator-delete

Remove the authenticator and sign out its phone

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

$result = $salesRepsSignIn->salesRepsAuthMfaAuthenticatorDelete(
    challengeId: 'chl_19e0c4b7aa', // optional
    code: '492018', // optional
    idempotencyKey: '' // optional
);```

## sales-reps-auth-mfa-authenticator-create

Set up an authenticator and answer its QR link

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

$result = $salesRepsSignIn->salesRepsAuthMfaAuthenticatorCreate(
    challengeId: 'chl_19e0c4b7aa', // optional
    code: '492018', // optional
    sessionSecret: '', // optional
    idempotencyKey: '' // optional
);```

## sales-reps-auth-mfa-authenticator-confirm

Confirm the authenticator with a code it shows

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

$result = $salesRepsSignIn->salesRepsAuthMfaAuthenticatorConfirm(
    code: '492 018',
    sessionSecret: '', // optional
    idempotencyKey: '' // optional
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
    factor: RepMfaFactor::EMAIL(), // optional
    idempotencyKey: '' // optional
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
    sessionSecret: '',
    idempotencyKey: '' // optional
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
    email: 'jana.berger@example.com',
    idempotencyKey: '' // optional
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
    email: 'jana.berger@example.com',
    idempotencyKey: '' // optional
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
    url: 'https://reps.example.com/sign-in', // optional
    idempotencyKey: '' // optional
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
    userId: 'usr_7c19f4a2e0',
    idempotencyKey: '' // optional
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
    id: '',
    idempotencyKey: '' // optional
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
    url: 'https://reps.example.com/sign-in', // optional
    idempotencyKey: '' // optional
);```
