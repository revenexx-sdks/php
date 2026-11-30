```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;
use Revenexx\Enums\LinksLinkStoreKind;
use Revenexx\Enums\MatchEnum;
use Revenexx\Enums\RedirectStatus;
use Revenexx\Enums\LinksLinkStoreStatus;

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
    kind: LinksLinkStoreKind::SHORT(), // optional
    match: MatchEnum::EXACT(), // optional
    passQuery: true, // optional
    path: '', // optional
    redirectStatus: RedirectStatus::_301(), // optional
    status: LinksLinkStoreStatus::ACTIVE(), // optional
    tags: [], // optional
    targets: [], // optional
    title: '' // optional
);```
