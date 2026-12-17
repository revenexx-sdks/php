# visits.team

## visits-team-summary

Figures per sales user for a manager

```php
<?php

use Revenexx\Client;
use Revenexx\Services\VisitsTeam;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$visitsTeam = new VisitsTeam($client);

$result = $visitsTeam->visitsTeamSummary(
    from: '2026-01-01', // optional
    to: '2026-01-01' // optional
);```
