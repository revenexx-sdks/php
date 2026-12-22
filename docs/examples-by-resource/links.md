# links

## links-host-index

The tenant's link hosts

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksHostIndex();
```

## links-host-update

Change a host's link settings

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;
use Revenexx\Enums\LinksHostSettingsCodeAlphabet;
use Revenexx\Enums\LinksHostSettingsUnknownPath;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksHostUpdate(
    host: '',
    codeAlphabet: LinksHostSettingsCodeAlphabet::PRINTSAFE(), // optional
    codeCaseSensitive: true, // optional
    codeLength: 4, // optional
    rootRedirect: '', // optional
    unknownPath: LinksHostSettingsUnknownPath::REDIRECTROOT() // optional
);```

## links-link-index

The tenant's links, newest first

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksLinkIndex(
    host: '', // optional
    kind: '', // optional
    q: '', // optional
    page: '' // optional
);```

## links-link-store

Create a link on one of the tenant's hosts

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

$result = $links->linksLinkStore(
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

## links-link-destroy

Delete a link

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksLinkDestroy(
    link: ''
);```

## links-link-show

One link

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksLinkShow(
    link: ''
);```

## links-link-update

Change a link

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

## links-link-qr

The link's QR code as SVG or PNG; it encodes the link, never the target

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksLinkQr(
    link: '',
    format: '', // optional
    design: '', // optional
    size: '' // optional
);```

## links-link-qr-check

Whether the QR code will scan, and its minimum print width

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksLinkQrCheck(
    link: '',
    design: '', // optional
    distanceCm: '' // optional
);```

## links-link-stats

The clicks of a link, per day, by source, country, device and referrer, from beats

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksLinkStats(
    link: '',
    from: '', // optional
    to: '' // optional
);```

## links-me-show

The signed-in merchant, in the tenant they named

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksMeShow();
```

## links-qr-color-index

The QR palette

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrColorIndex();
```

## links-qr-color-store

Add a colour to the QR palette

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrColorStore(
    data: [] // optional
);```

## links-qr-color-destroy

Remove a palette colour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrColorDestroy(
    color: ''
);```

## links-qr-color-update

Change a palette colour

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrColorUpdate(
    color: '',
    data: [] // optional
);```

## links-qr-design-index

The QR designs

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrDesignIndex();
```

## links-qr-design-store

Create a QR design

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrDesignStore(
    data: [] // optional
);```

## links-qr-design-destroy

Delete a QR design and its logo

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrDesignDestroy(
    design: ''
);```

## links-qr-design-update

Change a QR design

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrDesignUpdate(
    design: '',
    data: [] // optional
);```

## links-qr-design-logo-destroy

Remove the design's logo

```php
<?php

use Revenexx\Client;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrDesignLogoDestroy(
    design: ''
);```

## links-qr-design-logo-store

Upload the design's logo (PNG, JPEG, WebP or SVG, at most 512 KB)

```php
<?php

use Revenexx\Client;
use Revenexx\InputFile;
use Revenexx\Services\Links;

$client = (new Client())
    ->setEndpoint('https://api.revenexx.com') // Your API Endpoint
    ->setTenant('<TENANT_SLUG>') // Your tenant slug
    ->setApiKeyAuth('<API_KEY>') // A gateway-managed scoped API key (rvxk_…).
;

$links = new Links($client);

$result = $links->linksQrDesignLogoStore(
    design: '',
    logo: InputFile::withPath('file.png') // optional
);```
