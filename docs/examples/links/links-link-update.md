```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;
use Revenexx\Enums\LinkInputKind;
use Revenexx\Enums\LinkInputMatch;
use Revenexx\Enums\LinkInputRedirectStatus;
use Revenexx\Enums\LinkInputStatus;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksLinkUpdate(
    link: '',
    campaignId: '', // optional
    expiresAt: '2026-01-01T12:00:00Z', // optional
    host: '', // optional
    kind: LinkInputKind::SHORT(), // optional
    match: LinkInputMatch::EXACT(), // optional
    passQuery: true, // optional
    path: '', // optional
    redirectStatus: LinkInputRedirectStatus::_301(), // optional
    status: LinkInputStatus::ACTIVE(), // optional
    tags: [], // optional
    targets: [], // optional
    title: '' // optional
);```
