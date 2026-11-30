```php
<?php

use Revenexx\Client;
use Revenexx\InputFile;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrDesignLogoStore(
    design: '',
    logo: InputFile::withPath('file.png') // optional
);```
