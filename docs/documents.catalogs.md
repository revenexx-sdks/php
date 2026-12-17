# DocumentsCatalogs Service


```http request
GET https://api.revenexx.com/v1/documents/catalog-profiles
```

** A profile says how a merchant prints article numbers, so they are found in a catalogue. `### ### ##` finds "088 345 00" and reads it as 08834500. **


```http request
POST https://api.revenexx.com/v1/documents/catalog-profiles
```

** A profile says how a merchant prints article numbers, so they are found in a catalogue. `### ### ##` finds "088 345 00" and reads it as 08834500. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| is_default | boolean | The profile for every catalogue that names none. One at most; the first profile becomes it. |  |
| patterns | array | How the numbers are printed, one pattern each: `#` is a digit, `@` a letter, everything else itself. After `=>` stands how the shop writes the number; without it the groups are joined. At least four places. |  |
| title | string | What the merchant calls the profile. Required. |  |


```http request
DELETE https://api.revenexx.com/v1/documents/catalog-profiles/{id}
```

** Deletes a profile no catalogue names. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The profile to delete. |  |


```http request
PUT https://api.revenexx.com/v1/documents/catalog-profiles/{id}
```

** A profile says how a merchant prints article numbers, so they are found in a catalogue. `### ### ##` finds "088 345 00" and reads it as 08834500. Catalogues already searched keep their marks until they are searched again. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The profile to edit. |  |
| is_default | boolean | The profile for every catalogue that names none. One at most; the first profile becomes it. |  |
| patterns | array | How the numbers are printed, one pattern each: `#` is a digit, `@` a letter, everything else itself. After `=>` stands how the shop writes the number; without it the groups are joined. At least four places. |  |
| title | string | What the merchant calls the profile. Required. |  |


```http request
GET https://api.revenexx.com/v1/documents/catalogs
```

** A catalogue is a printed catalogue a reader turns page by page in the shop. It keeps its address while its file comes in versions. The list a portal shows, ordered by `position` and then by title. A STOREFRONT CALLER (one acting for a buyer, or one asking with `?audience=customer`) is answered only catalogues that are shown to them: active, inside their days, with a published version, and open to everybody, to signed-in buyers or to the buyer's customer group. Anything else is as absent as a catalogue that does not exist. They read `id`, `title`, `slug`, `description`, `section`, `position`, `valid_from`, `valid_until`, `print_order_sku` and `current_version`; the rest is the merchant's. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| slug | string | The catalogue at this address. |  |
| section | string | The catalogues of one part of the portal. |  |
| audience | string | Ask to be answered as a storefront caller. A shop has to send it for a visitor who is not signed in, or it is answered as the merchant. It only ever narrows. |  |
| trashed | string | Whether the trash is in the answer. A storefront caller never sees it. |  |
| limit | integer | Page size (default 50, max 200). A larger value is clamped rather than refused. |  |
| offset | integer | Row offset for pagination (default 0). Page with `page.total` and `page.hasMore`. |  |


```http request
POST https://api.revenexx.com/v1/documents/catalogs
```

** A catalogue is a printed catalogue a reader turns page by page in the shop. It keeps its address while its file comes in versions. Creating one gives it its address and its place. It is shown once a version is published: add the file with POST /documents/catalogs/{id}/versions. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| access | string | Who may see it. `public`: everybody. `signed_in`: every buyer who is signed in. `groups`: signed-in buyers whose organization is in one of `customer_groups`. Defaults to 'public'. |  |
| active | boolean | Whether the catalogue is shown at all. `false` takes it out of the shop whatever its dates and its access say. Defaults to `true`. |  |
| customer_groups | array | The customer groups that see the catalogue, by the code the customers app keeps them under. Used only while `access` is `groups`, and then at least one is required. |  |
| description | string | A sentence or two for the portal. Null when there is nothing to add. |  |
| metadata | object | Anything the merchant's own systems want to keep beside the row. Not read by this app and not filterable. |  |
| position | integer | Order within the portal, lowest first. Defaults to 0. |  |
| print_order_sku | string | The article a reader orders to get the printed catalogue. Null when it is not handed out. |  |
| profile_id | string | How the numbers in this catalogue are printed, as a profile of GET /documents/catalog-profiles. Null for the default profile. |  |
| section | string | The part of the portal the catalogue stands in. Free text: catalogues with the same value stand together. Null for none. |  |
| slug | string | The catalogue's address in the shop: lower-case letters, digits and single hyphens, unique per tenant. Made from the title when none is sent. It stays the same when a new version is published. |  |
| title | string | What a reader sees in the portal. Required. |  |
| valid_from | string | First day the catalogue is shown, inclusive. Null for no start. |  |
| valid_until | string | Last day the catalogue is shown, inclusive. Null for no end. |  |


```http request
GET https://api.revenexx.com/v1/documents/catalogs/by-sku/{sku}
```

** For the page of a product: which catalogues show it, and on which pages. Looks at published versions only. A STOREFRONT CALLER (one acting for a buyer, or one asking with `?audience=customer`) is answered only catalogues that are shown to them: active, inside their days, with a published version, and open to everybody, to signed-in buyers or to the buyer's customer group. Anything else is as absent as a catalogue that does not exist. They read `id`, `title`, `slug`, `description`, `section`, `position`, `valid_from`, `valid_until`, `print_order_sku` and `current_version`; the rest is the merchant's. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| sku | string | **Required** The article number, as the shop writes it. |  |
| audience | string | Ask to be answered as a storefront caller. A shop has to send it for a visitor who is not signed in, or it is answered as the merchant. It only ever narrows. |  |


```http request
POST https://api.revenexx.com/v1/documents/catalogs/trash/empty
```

** Removes every catalogue in the trash for good, with its versions. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/documents/catalogs/trash/purge
```

** What the nightly schedule runs, callable by hand. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| data | object | Request body |  |


```http request
DELETE https://api.revenexx.com/v1/documents/catalogs/{id}
```

** A live catalogue goes into the trash and out of the shop, and its files are made private. Deleting it once more removes it and its versions for good. The PDFs stay in storage. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue. |  |


```http request
GET https://api.revenexx.com/v1/documents/catalogs/{id}
```

** A catalogue is a printed catalogue a reader turns page by page in the shop. It keeps its address while its file comes in versions. A STOREFRONT CALLER (one acting for a buyer, or one asking with `?audience=customer`) is answered only catalogues that are shown to them: active, inside their days, with a published version, and open to everybody, to signed-in buyers or to the buyer's customer group. Anything else is as absent as a catalogue that does not exist. They read `id`, `title`, `slug`, `description`, `section`, `position`, `valid_from`, `valid_until`, `print_order_sku` and `current_version`; the rest is the merchant's. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue to read. |  |
| audience | string | Ask to be answered as a storefront caller. A shop has to send it for a visitor who is not signed in, or it is answered as the merchant. It only ever narrows. |  |


```http request
PUT https://api.revenexx.com/v1/documents/catalogs/{id}
```

** A catalogue is a printed catalogue a reader turns page by page in the shop. It keeps its address while its file comes in versions. A partial update. When the catalogue stops being open to everybody, its files are made private before anything is saved, so an address handed out earlier stops working. Copies a cache already holds can outlive that for a while. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue to edit. |  |
| access | string | Who may see it. `public`: everybody. `signed_in`: every buyer who is signed in. `groups`: signed-in buyers whose organization is in one of `customer_groups`. Defaults to 'public'. |  |
| active | boolean | Whether the catalogue is shown at all. `false` takes it out of the shop whatever its dates and its access say. Defaults to `true`. |  |
| customer_groups | array | The customer groups that see the catalogue, by the code the customers app keeps them under. Used only while `access` is `groups`, and then at least one is required. |  |
| description | string | A sentence or two for the portal. Null when there is nothing to add. |  |
| metadata | object | Anything the merchant's own systems want to keep beside the row. Not read by this app and not filterable. |  |
| position | integer | Order within the portal, lowest first. Defaults to 0. |  |
| print_order_sku | string | The article a reader orders to get the printed catalogue. Null when it is not handed out. |  |
| profile_id | string | How the numbers in this catalogue are printed, as a profile of GET /documents/catalog-profiles. Null for the default profile. |  |
| section | string | The part of the portal the catalogue stands in. Free text: catalogues with the same value stand together. Null for none. |  |
| slug | string | The catalogue's address in the shop: lower-case letters, digits and single hyphens, unique per tenant. Made from the title when none is sent. It stays the same when a new version is published. |  |
| title | string | What a reader sees in the portal. Required. |  |
| valid_from | string | First day the catalogue is shown, inclusive. Null for no start. |  |
| valid_until | string | Last day the catalogue is shown, inclusive. Null for no end. |  |


```http request
POST https://api.revenexx.com/v1/documents/catalogs/{id}/link
```

** The address of the published version, for the `src` of a viewer. A catalogue open to everybody has a lasting address every reader shares. Any other has a signed one that works for an hour; ask again when it ran out. A STOREFRONT CALLER (one acting for a buyer, or one asking with `?audience=customer`) is answered only catalogues that are shown to them: active, inside their days, with a published version, and open to everybody, to signed-in buyers or to the buyer's customer group. Anything else is as absent as a catalogue that does not exist. They read `id`, `title`, `slug`, `description`, `section`, `position`, `valid_from`, `valid_until`, `print_order_sku` and `current_version`; the rest is the merchant's. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue to read. |  |
| audience | string | Ask to be answered as a storefront caller. A shop has to send it for a visitor who is not signed in, or it is answered as the merchant. It only ever narrows. |  |
| version_id | string | A version other than the published one, to look at before publishing. Operators only. |  |


```http request
GET https://api.revenexx.com/v1/documents/catalogs/{id}/marks
```

** What a viewer draws over the pages of the published version: the article numbers a product carries, with their place. A STOREFRONT CALLER (one acting for a buyer, or one asking with `?audience=customer`) is answered only catalogues that are shown to them: active, inside their days, with a published version, and open to everybody, to signed-in buyers or to the buyer's customer group. Anything else is as absent as a catalogue that does not exist. They read `id`, `title`, `slug`, `description`, `section`, `position`, `valid_from`, `valid_until`, `print_order_sku` and `current_version`; the rest is the merchant's. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue to read. |  |
| pages | string | **Required** The pages to read, as `50`, `50-53` or `50,51,60`. At most 50. |  |
| audience | string | Ask to be answered as a storefront caller. A shop has to send it for a visitor who is not signed in, or it is answered as the merchant. It only ever narrows. |  |


```http request
POST https://api.revenexx.com/v1/documents/catalogs/{id}/restore
```

** The catalogue is back as it was, published version included. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue. |  |


```http request
GET https://api.revenexx.com/v1/documents/catalogs/{id}/versions
```

** Every file of one catalogue, the newest first, with the progress of the one being rendered. For the merchant: a storefront caller is answered 404 and reads `current_version` on the catalogue instead. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue. |  |


```http request
POST https://api.revenexx.com/v1/documents/catalogs/{id}/versions
```

** Upload the PDF to storage first (`POST /v1/storage/uploads` for a large one) and send its id. The file is made private and its pages are rendered, which takes minutes for a large catalogue. What is shown does not change until the new version is published. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue the file belongs to. |  |
| storage_asset_id | string | The PDF in this tenant's storage, as the `ast_…` id the upload answered. |  |


```http request
GET https://api.revenexx.com/v1/documents/catalogs/{id}/versions/{version_id}/pages
```

** One entry per page that was searched, to find the pages that need a look. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue. |  |
| version_id | string | **Required** The version. |  |


```http request
GET https://api.revenexx.com/v1/documents/catalogs/{id}/versions/{version_id}/pages/{page}
```

** For the merchant, unknown numbers included. A page without marks answers an empty list. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue. |  |
| version_id | string | **Required** The version. |  |
| page | integer | **Required** The page, counted from 1. |  |


```http request
PUT https://api.revenexx.com/v1/documents/catalogs/{id}/versions/{version_id}/pages/{page}
```

** Send every mark the page should have. One that is left out is removed, one without a known `id` is added, and one that changed counts as both. On a published version readers see the correction at once. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue. |  |
| version_id | string | **Required** The version. |  |
| page | integer | **Required** The page, counted from 1. |  |
| marks | array | Every mark the page should have. |  |


```http request
POST https://api.revenexx.com/v1/documents/catalogs/{id}/versions/{version_id}/publish
```

** From now on the catalogue shows this version, at the address it has always had. An older version can be published again. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue. |  |
| version_id | string | **Required** The version to show. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/documents/catalogs/{id}/versions/{version_id}/recognize
```

** Runs by itself when the pages of a new file are ready. Call it after a profile changed or products were added. The marks shown now stay until the new search is done. Corrections stay: a mark a person added is kept, one a person removed does not come back. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The catalogue. |  |
| version_id | string | **Required** The version. |  |
| data | object | Request body |  |

