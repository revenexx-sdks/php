# marketing-consents.subscriptions

## marketing-consents-subscriptions-confirm

Confirm a sign-up by its link

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsSubscriptionsConfirm(
    token: '',
    ip: '203.0.113.7', // optional
    pageUrl: '', // optional
    userAgent: '', // optional
    idempotencyKey: '' // optional
);```

## marketing-consents-contacts-link-run

Link subscriptions to the one contact holding their address

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsContactsLinkRun(
    data: [],
    idempotencyKey: '' // optional
);```

## marketing-consents-eligibility-check

Ask which recipients may get a marketing send of a type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;
use Revenexx\Enums\EligibilityRequestChannel;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsEligibilityCheck(
    recipients: [],
    subscriptionType: 'newsletter', // optional
    channel: EligibilityRequestChannel::EMAIL(), // optional
    idempotencyKey: '' // optional
);```

## marketing-consents-setup-overview

Read the setup checklist and the figures of the consent page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsSetupOverview(
    lang: Lang::DE() // optional
);```

## marketing-consents-preferences-links

Issue preference centre links for addresses

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;
use Revenexx\Enums\PreferenceLinksRequestChannel;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsPreferencesLinks(
    recipients: [],
    channel: PreferenceLinksRequestChannel::EMAIL(), // optional
    idempotencyKey: '' // optional
);```

## marketing-consents-preferences-get

Read what the preference centre shows

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsPreferencesGet(
    token: '',
    locale: 'de' // optional
);```

## marketing-consents-preferences-update

Save what a recipient chose in the preference centre

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsPreferencesUpdate(
    token: '',
    choices: [], // optional
    ip: '', // optional
    locale: '', // optional
    unsubscribeAll: true, // optional
    userAgent: '', // optional
    idempotencyKey: '' // optional
);```

## marketing-consents-push-consent-get

Read the signed-in buyer's consent to marketing by push

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsPushConsentGet(
    locale: 'de' // optional
);```

## marketing-consents-push-consent-update

Give or withdraw the signed-in buyer's consent to marketing by push

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsPushConsentUpdate(
    choices: [], // optional
    ip: '', // optional
    locale: '', // optional
    unsubscribeAll: true, // optional
    userAgent: '', // optional
    idempotencyKey: '' // optional
);```

## marketing-consents-subscriptions-list

List the subscriptions

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;
use Revenexx\Enums\MarketingConsentsChannel;
use Revenexx\Enums\MarketingConsentsSubscriptionsListState;
use Revenexx\Enums\MarketingConsentsLegalBasis;
use Revenexx\Enums\MarketingConsentsSubscriptionsListSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsSubscriptionsList(
    id: '', // optional
    contactId: '', // optional
    channel: MarketingConsentsChannel::EMAIL(), // optional
    address: '', // optional
    addressHash: '', // optional
    subscriptionTypeId: '', // optional
    state: MarketingConsentsSubscriptionsListState::PENDING(), // optional
    legalBasis: MarketingConsentsLegalBasis::CONSENTDOI(), // optional
    consentTextId: '', // optional
    locale: '', // optional
    market: '', // optional
    campaignRef: '', // optional
    source: MarketingConsentsSubscriptionsListSource::FORM(), // optional
    sourceRef: '', // optional
    requestedAt: '2026-01-01T12:00:00Z', // optional
    confirmationSentAt: '2026-01-01T12:00:00Z', // optional
    confirmedAt: '2026-01-01T12:00:00Z', // optional
    withdrawnAt: '2026-01-01T12:00:00Z', // optional
    lapseAt: '2026-01-01T12:00:00Z', // optional
    erasedAt: '2026-01-01T12:00:00Z', // optional
    suppressionWrittenAt: '2026-01-01T12:00:00Z', // optional
    suppressionRef: '', // optional
    externalId: '', // optional
    sourceSyncedAt: '2026-01-01T12:00:00Z', // optional
    createdAt: '2026-01-01T12:00:00Z', // optional
    updatedAt: '2026-01-01T12:00:00Z', // optional
    limit: 50, // optional
    offset: 0, // optional
    order: 'created_at.desc', // optional
    registerGranted: true // optional
);```

## marketing-consents-subscriptions-request

Sign an address up for a subscription type

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;
use Revenexx\Enums\SubscriptionRequestChannel;
use Revenexx\Enums\SubscriptionRequestSource;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsSubscriptionsRequest(
    subscriptionType: 'newsletter',
    address: '', // optional
    attribution: [
        'click_id' => 'EAIaIQobChMI',
        'click_id_kind' => 'gclid',
        'consent' => [
            'ads' => true,
            'analytics' => true,
            'policy_version' => '2026-10'
        ],
        'utm_medium' => 'cpc',
        'utm_source' => 'google'
    ], // optional
    campaignRef: '7a8b9c0d-0000-4000-8000-000000000000', // optional
    channel: SubscriptionRequestChannel::EMAIL(), // optional
    consentTextId: '', // optional
    contactId: '', // optional
    email: 'anna.berger@example.com', // optional
    firstName: '', // optional
    ip: '203.0.113.7', // optional
    lastName: '', // optional
    locale: 'de', // optional
    pageUrl: 'https://shop.example.com/newsletter', // optional
    phone: '+4915112345678', // optional
    source: SubscriptionRequestSource::FORM(), // optional
    sourceRef: 'form:5e6f7a8b-0000-4000-8000-000000000000', // optional
    userAgent: '', // optional
    idempotencyKey: '' // optional
);```

## marketing-consents-subscriptions-get

Read one subscription

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsSubscriptionsGet(
    id: ''
);```

## marketing-consents-subscriptions-create-contact

Create the contact of a subscription without one

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsSubscriptionsCreateContact(
    id: '',
    firstName: 'Anna', // optional
    lastName: 'Berger', // optional
    organizationId: '', // optional
    idempotencyKey: '' // optional
);```

## marketing-consents-subscriptions-link-contact

Link a subscription without a contact to a contact

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsSubscriptionsLinkContact(
    id: '',
    contactId: '',
    idempotencyKey: '' // optional
);```

## marketing-consents-subscriptions-withdraw

Withdraw a subscription from the back office

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsSubscriptionsWithdraw(
    id: '',
    reason: 'Telefonischer Widerruf am 18.10.', // optional
    idempotencyKey: '' // optional
);```

## marketing-consents-setup-summary

Read this app's part of the marketing start page

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MarketingConsentsSubscriptions;
use Revenexx\Enums\Lang;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$marketingConsentsSubscriptions = new MarketingConsentsSubscriptions($client);

$result = $marketingConsentsSubscriptions->marketingConsentsSetupSummary(
    lang: Lang::DE(), // optional
    from: '2026-01-01', // optional
    to: '2026-01-01' // optional
);```
