```php
<?php

use Revenexx\Client;
use Revenexx\Services\Mailings;
use Revenexx\Enums\MailingWriteAbWinnerRule;
use Revenexx\Enums\MailingWriteStarter;
use Revenexx\Enums\MailingWriteTimezoneMode;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$mailings = new Mailings($client);

$result = $mailings->mailingsCreate(
    name: '',
    abTestShare: 1, // optional
    abWaitHours: 1, // optional
    abWinnerRule: MailingWriteAbWinnerRule::OPENRATE(), // optional
    audienceId: '', // optional
    campaignRef: '', // optional
    currency: '', // optional
    excludeAudienceIds: [], // optional
    graymail: true, // optional
    graymailSends: 1, // optional
    metadata: null, // optional
    previewText: '', // optional
    replyTo: '', // optional
    sendAt: '2026-01-01T12:00:00Z', // optional
    sender: '', // optional
    senderName: '', // optional
    starter: MailingWriteStarter::BLANK(), // optional
    subject: '', // optional
    subscriptionType: '', // optional
    templateKey: '', // optional
    timezoneMode: MailingWriteTimezoneMode::TENANT(), // optional
    voucherBatchId: '', // optional
    idempotencyKey: '' // optional
);```
