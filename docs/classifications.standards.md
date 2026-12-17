# ClassificationsStandards Service


```http request
POST https://api.revenexx.com/v1/classifications/filter-suggestions/{attribute_id}/filterable
```

** Decision E37: nothing becomes a shop filter by itself. This is the click on a filter suggestion: it sets `is_filterable` of that one attribute in the products app (`PUT /v1/products/attributes/{id}` through the gateway, as the caller). Takes no body. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| attribute_id | string | **Required** The attribute of the products app, as a filter suggestion of the overview names it. |  |


```http request
GET https://api.revenexx.com/v1/classifications/overview
```

** One answer for the first page of the Classification section, drawn from four sources read in parallel. From this app: the adaptations counted per kind and the lookup table's codes not verified or found missing. From the classification service: the standards in use with release, languages and adaptations, the open licence requests. From the products app (`/v1/products/classification-summary`, products 1.8.0): coverage (products per standard, without a class, with an unknown class), completeness against a threshold of 80 %, the classes with the most products (labelled from the lookup table), the marked values as a work list per feature, and per most-used class the features that suit a shop filter. From the tenant's import jobs (`/v1/io/bulk-jobs`): the last five imports with a classification report and its figures. `notices` names what to look at: a newer release of a standard in use, a licence unlock ending within 30 days, a licence request rejected, and every source that did not answer. A source that does not answer empties its own sections and says so in `sources`; the answer is still 200. `standards_reachable` stays for older readers. **


```http request
GET https://api.revenexx.com/v1/classifications/standards
```

** Every standard the platform offers and every own standard of this tenant, each with the tenant's access (free, licence needed, requested, granted, …), the release in use and the releases on offer, and how many adaptations the tenant keeps for it. `in_use`, `requestable` and `readable` narrow the list for a picker. When the classification service cannot be reached the answer is still 200: it lists the systems the lookup table and the adaptations name, with nothing known about access or releases, and says `standards_reachable: false`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| in_use | boolean | true: only the standards in use; false: only those not in use. For the system picker of an adaptation. |  |
| requestable | boolean | true: only the licensed standards a licence can be asked for now (never asked, expired, rejected, withdrawn or revoked). |  |
| readable | boolean | true: only the standards this tenant may read (free, own or licence granted). |  |


```http request
POST https://api.revenexx.com/v1/classifications/standards
```

** Add a standard of the tenant's own (variant 3). It lives in the classification service, seen and used by this tenant alone; its releases are loaded there from the service's CSV template (uploaded to the gateway directly). Its code may not be one the platform or the tenant already uses. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| code | string |  |  |
| description | string |  |  |
| has_features | boolean |  |  |
| name | string |  |  |


```http request
GET https://api.revenexx.com/v1/classifications/standards/requests
```

** Every licence request this tenant made for a licensed standard, with its state (requested, granted, rejected, revoked, withdrawn) and the reason revenexx gave. **


```http request
POST https://api.revenexx.com/v1/classifications/standards/requests/{request_id}/withdraw
```

** Take back an open licence request. Takes no body. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| request_id | string | **Required** The request, as the request list names it. |  |


```http request
DELETE https://api.revenexx.com/v1/classifications/standards/{system}
```

** Remove an own standard from the classification service, and with it every adaptation this app keeps for it (labels, hidden entries, own classes and features, mappings from or to it). Lookup table rows stay: the codes may still be on products. A platform standard is refused by the service. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |


```http request
GET https://api.revenexx.com/v1/classifications/standards/{system}
```

** One standard as the catalogue answers it, with this tenant's adaptation counts. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |


```http request
PATCH https://api.revenexx.com/v1/classifications/standards/{system}
```

** Change the name, the description or whether an own standard carries features. The code never changes. A platform standard is refused by the service. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| description | string |  |  |
| has_features | boolean |  |  |
| name | string |  |  |


```http request
GET https://api.revenexx.com/v1/classifications/standards/{system}/releases
```

** The releases of one standard on offer to this tenant, newest as the service orders them, each with its version, the languages it holds and whether it is the one in use — for the release picker of "use a standard". **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |


```http request
DELETE https://api.revenexx.com/v1/classifications/standards/{system}/releases/{release}
```

** Remove a release this tenant loaded itself (an own standard's, or one under its own licence). A release in use is refused: choose another first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| release | string | **Required** The release, by its id. |  |


```http request
GET https://api.revenexx.com/v1/classifications/standards/{system}/releases/{release}/languages
```

** The languages "use this release" offers, each with its name in German and English, instead of a typed list (decision E18). The languages of the tenant's markets (the markets app's `GET /v1/markets/locale-policy`, read as the caller) that the release holds come with `in_release: true`, under the code the release holds them in; a market language the release lacks comes with `in_release: false`, shown but not to be chosen, and again in `missing`. A language the release holds that no market sells in is not offered. Where the markets app does not answer (`market_languages: null`) or names no language (`market_languages: []`), every language the release holds is offered. A release is read in some of these languages, never in one it does not hold. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| release | string | **Required** The release, by its id or its version. |  |


```http request
POST https://api.revenexx.com/v1/classifications/standards/{system}/requests
```

** Ask revenexx to unlock a licensed standard for this tenant, with the evidence that the tenant holds the licence (a contract, a membership number) and an optional comment. revenexx reviews it and grants (possibly until a date) or rejects with a reason. An evidence FILE (PDF or image) is attached by sending the same request multipart to the gateway's /v1/classification-standards/systems/{system}/requests directly — a function does not carry files. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| comment | string |  |  |
| evidence | string |  |  |


```http request
DELETE https://api.revenexx.com/v1/classifications/standards/{system}/use
```

** This tenant no longer uses the standard. Its adaptations and its lookup table rows stay — the codes may still be on products. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |


```http request
PUT https://api.revenexx.com/v1/classifications/standards/{system}/use
```

** Make a release the one this tenant reads the standard in, and choose the languages it is read in (the languages of the tenant's markets). Every adapted read without an explicit `release` reads this one. A licensed standard needs its licence first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| languages | array |  |  |
| release | string | The release, by its id or its version. |  |

