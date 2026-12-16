```php
<?php

use Revenexx\Client;
use Revenexx\Services\QuotesQuotes;
use Revenexx\Enums\QuotesQuotesCopyParts;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$quotesQuotes = new QuotesQuotes($client);

$result = $quotesQuotes->quotesQuotesCopy(
    id: '',
    parts: [QuotesQuotesCopyParts::ITEMS()], // optional
    idempotencyKey: '' // optional
);```
