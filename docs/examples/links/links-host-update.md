```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;
use Revenexx\Enums\CodeAlphabet;
use Revenexx\Enums\UnknownPath;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksHostUpdate(
    host: '',
    codeAlphabet: CodeAlphabet::PRINTSAFE(), // optional
    codeCaseSensitive: true, // optional
    codeLength: 4, // optional
    rootRedirect: '', // optional
    unknownPath: UnknownPath::REDIRECTROOT() // optional
);```
