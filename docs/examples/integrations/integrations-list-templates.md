```php
<?php

use Revenexx\Client;
use Revenexx\Services\Integrations;
use Revenexx\Enums\IntegrationsListTemplatesInclude;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$integrations = new Integrations($client);

$result = $integrations->integrationsListTemplates(
    include: '', // optional
    slugs: '', // optional
    includeBody: IntegrationsListTemplatesInclude::DEFINITION(), // optional
    slugsBody: '' // optional
);```
