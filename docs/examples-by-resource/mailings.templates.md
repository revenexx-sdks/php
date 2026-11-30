# mailings.templates

## mailings-templates-list

List the marketing contents a variant can send

```php
<?php

use Revenexx\Client;
use Revenexx\Services\MailingsTemplates;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailingsTemplates = new MailingsTemplates($client);

$result = $mailingsTemplates->mailingsTemplatesList();
```
