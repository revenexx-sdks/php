```php
<?php

use Revenexx\Client;
use Revenexx\Services\InventoriesLocations;
use Revenexx\Enums\LocationType;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$inventoriesLocations = new InventoriesLocations($client);

$result = $inventoriesLocations->inventoriesLocationsUpdate(
    id: '',
    address: [
        'address_line1' => 'Industriering 4',
        'country_code' => 'DE',
        'formatted' => [
            'Industriering 4',
            '90402 Nuremberg'
        ],
        'locality' => 'Nuremberg',
        'postal_code' => '90402'
    ], // optional
    code: 'main', // optional
    enabled: true, // optional
    labels: [
        'de' => 'Hauptlager',
        'en' => 'Main warehouse'
    ], // optional
    metadata: [
        'erp_site' => '1000'
    ], // optional
    name: 'Main warehouse', // optional
    priority: 0, // optional
    type: LocationType::WAREHOUSE(), // optional
    email: 'bremen@example.com', // optional
    openingHours: [
        'exceptions' => [
            [
                'closed' => true,
                'date' => '2026-12-24',
                'note' => 'Christmas Eve'
            ]
        ],
        'weekly' => [
            [
                'closes' => '17:00',
                'days' => [
                    'monday',
                    'tuesday',
                    'wednesday',
                    'thursday',
                    'friday'
                ],
                'opens' => '07:00'
            ],
            [
                'closes' => '12:00',
                'days' => [
                    'saturday'
                ],
                'opens' => '08:00'
            ]
        ]
    ], // optional
    phone: '+49 421 5550100', // optional
    public: true, // optional
    idempotencyKey: '' // optional
);```
