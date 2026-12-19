# help.onboarding

## help-onboarding-get

Read the onboarding of a customer

```php
<?php

use Revenexx\Client;
use Revenexx\Services\HelpOnboarding;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$helpOnboarding = new HelpOnboarding($client);

$result = $helpOnboarding->helpOnboardingGet(
    organizationId: '',
    lang: '' // optional
);```
