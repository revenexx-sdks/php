# reviews.privacy

## reviews-privacy-anonymise

Remove a person from their reviews

```php
<?php

use Revenexx\Client;
use Revenexx\Services\ReviewsPrivacy;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$reviewsPrivacy = new ReviewsPrivacy($client);

$result = $reviewsPrivacy->reviewsPrivacyAnonymise(
    contactId: '',
    data: [],
    idempotencyKey: '' // optional
);```
