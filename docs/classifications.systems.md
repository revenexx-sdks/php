# ClassificationsSystems Service


```http request
GET https://api.revenexx.com/v1/classifications/systems/{system}/classes
```

** The classes of the release in use that match, with the tenant's labels laid over and its hidden classes left out. Own classes that match come first, on the first page only; `page.total` counts both. A page may hold fewer than `per_page` standard classes when some were hidden (`page.hidden` says how many). When the service cannot be reached, the classes in the lookup table and the own classes answer, marked `standards_reachable: false`; a `parent` filter then finds own classes only. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| q | string | Text to find in a code, a label or a synonym. |  |
| parent | string | Only the classes directly under this group or class. |  |
| kind | string | Only this level: 'group', 'class', … |  |
| release | string | Read this release (its id or its version) instead of the one in use. Must be a release offered to the tenant. |  |
| lang | string | Languages to answer labels in, comma-separated. Absent: the languages in use for the standard. |  |
| page | integer | Page, from 1 (default 1). |  |
| per_page | integer | Classes per page of the standard (default 100, max 500). |  |
| include_hidden | boolean | true puts the entries the tenant hid back into the answer, marked `hidden: true` — for the screen that unhides them. Default false. |  |


```http request
POST https://api.revenexx.com/v1/classifications/systems/{system}/classes/batch
```

** Up to 500 classes in one call, each as the single class read answers it (the tenant's labels laid over, hidden features and values left out, own features after the standard's, own classes with their own features) — without the class it hangs under. The standard is read once for all of them and each kind of adaptation once. `missing` names the codes neither the release nor the own classes hold. `adaptations_version` changes when an own label or a hidden entry of the standard does: a caller that keeps classes for a while (an import, from chunk to chunk) reads them again when it changes. An empty `codes` answers the version alone. Reads only. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| codes | array |  |  |
| include_hidden | boolean |  |  |
| languages | array |  |  |
| release | string | Read this release instead of the one in use. |  |


```http request
GET https://api.revenexx.com/v1/classifications/systems/{system}/classes/{class_code}
```

** A class and the features it asks for in the release, each with its data type, unit and allowed values — the form a product is classified in. The tenant's labels are laid over, hidden features and values removed, and the tenant's own features follow the standard's, ordered by their `sort`. An own class answers with its own features only. A hidden class read directly is answered, marked `hidden`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| class_code | string | **Required** A class (or group) of the system — the standard's own code, or the code of an own class. |  |
| release | string | Read this release (its id or its version) instead of the one in use. Must be a release offered to the tenant. |  |
| lang | string | Languages to answer labels in, comma-separated. Absent: the languages in use for the standard. |  |
| include_hidden | boolean | true puts the entries the tenant hid back into the answer, marked `hidden: true` — for the screen that unhides them. Default false. |  |


```http request
GET https://api.revenexx.com/v1/classifications/systems/{system}/classes/{class_code}/features/{feature_code}/values
```

** The allowed values of one feature in one class, adapted like the class read, for a select that loads its options as the user types. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| class_code | string | **Required** A class (or group) of the system — the standard's own code, or the code of an own class. |  |
| feature_code | string | **Required** A feature the class carries — the standard's code, or an own feature's. |  |
| q | string | Text to find in a value's code or label. |  |
| limit | integer | Values per page (default 100, max 500). |  |
| offset | integer | Values to skip (default 0). |  |
| release | string | Read this release (its id or its version) instead of the one in use. Must be a release offered to the tenant. |  |
| lang | string | Languages to answer labels in, comma-separated. Absent: the languages in use for the standard. |  |
| include_hidden | boolean | true puts the entries the tenant hid back into the answer, marked `hidden: true` — for the screen that unhides them. Default false. |  |


```http request
GET https://api.revenexx.com/v1/classifications/systems/{system}/options
```

** The codes of the release in use as choices for a picker that searches as the operator types: `code`, `label` (per language, the tenant's own labels laid over) and `description` (the code again, for the line beside the name). Own classes, features and values come with the standard's, marked `origin: own`. Hidden entries are offered too, marked. During an outage classes answer from the lookup table and the own classes (`standards_reachable: false`); the other kinds are a 503. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| kind | string | What to offer: 'class' (default), 'feature', 'value' or 'unit'. |  |
| q | string | Text to find in a code or a label (a class also by a synonym). |  |
| class | string | With kind 'feature': only the features this class asks for. With kind 'value': only the values this class allows — of `feature` when it is named, else of any of its features. |  |
| feature | string | With kind 'value': only the values of this feature. |  |
| limit | integer | Choices to answer (default 50, max 200). |  |
| lang | string | Languages to answer labels in, comma-separated. Absent: the languages in use for the standard. |  |


```http request
POST https://api.revenexx.com/v1/classifications/systems/{system}/resolve
```

** Up to 5000 codes of classes, features, values and units in one call — for an import, and for the products app checking a value. Each code is answered found (with its adapted label, `origin`, `verified`, and `hidden` when the tenant hid it), missing (the release does not hold it), or unverified (the service could not be reached and the lookup table did not know it). Own classes, features and values are answered by this app. Every found code is recorded in the lookup table; a code that arrives during an outage is recorded as not verified rather than refused. Nothing is changed in the standard. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| system | string | **Required** The classification system, by its code: ETIM, ECLASS, UNSPSC, GS1_GPC, a revenexx standard or one of the tenant's own. Compared in capitals. |  |
| classes | array |  |  |
| features | array |  |  |
| languages | array |  |  |
| release | string | Read this release instead of the one in use. |  |
| units | array |  |  |
| values | array |  |  |

