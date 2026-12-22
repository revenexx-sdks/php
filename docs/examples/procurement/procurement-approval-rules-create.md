```php
<?php

use Revenexx\Client;
use Revenexx\Services\Procurement;
use Revenexx\Enums\ApprovalRuleCreateRequestCondition;
use Revenexx\Enums\ApprovalRuleCreateRequestEffect;
use Revenexx\Enums\ApprovalRuleCreateRequestApproverType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$procurement = new Procurement($client);

$result = $procurement->procurementApprovalRulesCreate(
    condition: ApprovalRuleCreateRequestCondition::ALWAYS(),
    effect: ApprovalRuleCreateRequestEffect::PENDINGORDER(),
    name: '',
    active: true, // optional
    approverContactId: '', // optional
    approverRole: '', // optional
    approverType: ApprovalRuleCreateRequestApproverType::CONTACT(), // optional
    conditionParameters: [], // optional
    costCenterId: '', // optional
    effectParameters: [], // optional
    metadata: [], // optional
    sequence: 1, // optional
    showCondition: true, // optional
    idempotencyKey: '' // optional
);```
