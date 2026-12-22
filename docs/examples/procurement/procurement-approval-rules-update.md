```php
<?php

use Revenexx\Client;
use Revenexx\Services\Procurement;
use Revenexx\Enums\ApprovalRuleUpdateRequestApproverType;
use Revenexx\Enums\ApprovalRuleUpdateRequestCondition;
use Revenexx\Enums\ApprovalRuleUpdateRequestEffect;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$procurement = new Procurement($client);

$result = $procurement->procurementApprovalRulesUpdate(
    id: '',
    active: true, // optional
    approverContactId: '', // optional
    approverRole: '', // optional
    approverType: ApprovalRuleUpdateRequestApproverType::CONTACT(), // optional
    condition: ApprovalRuleUpdateRequestCondition::ALWAYS(), // optional
    conditionParameters: [], // optional
    costCenterId: '', // optional
    effect: ApprovalRuleUpdateRequestEffect::PENDINGORDER(), // optional
    effectParameters: [], // optional
    metadata: [], // optional
    name: '', // optional
    sequence: 1, // optional
    showCondition: true, // optional
    idempotencyKey: '' // optional
);```
