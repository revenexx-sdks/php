# pipeline.forecast

## pipeline-forecast-months

The forecast by month

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineForecast;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineForecast = new PipelineForecast($client);

$result = $pipelineForecast->pipelineForecastMonths(
    pipelineId: '', // optional
    from: '', // optional
    to: '', // optional
    owner: '' // optional
);```

## pipeline-forecast-by-owner

The forecast per owner

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineForecast;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineForecast = new PipelineForecast($client);

$result = $pipelineForecast->pipelineForecastByOwner(
    pipelineId: '', // optional
    from: '', // optional
    to: '' // optional
);```

## pipeline-forecast-summary

Open and weighted value by stage

```php
<?php

use Revenexx\Client;
use Revenexx\Services\PipelineForecast;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$pipelineForecast = new PipelineForecast($client);

$result = $pipelineForecast->pipelineForecastSummary(
    pipelineId: '' // optional
);```
