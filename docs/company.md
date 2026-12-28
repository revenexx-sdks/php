# Company Service


```http request
GET https://api.revenexx.com/v1/company/brand
```

** Only the brand.

An API key needs the scope `company.brand.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| domain | string | The host the surface runs on, without https. |  |
| brand_profile | string | The profile the surface chose. One that does not exist any more falls back. |  |


```http request
GET https://api.revenexx.com/v1/company/brand-profiles
```

** The looks the tenant's surfaces choose from, the default first.

An API key needs the scope `company.brands.read`. **


```http request
POST https://api.revenexx.com/v1/company/brand-profiles
```

** Add a brand profile.

An API key needs the scope `company.brands.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string |  |  |
| accent_color | string |  |  |
| name | string |  |  |
| primary_color | string | Such as #f5a300. |  |


```http request
DELETE https://api.revenexx.com/v1/company/brand-profiles/{key}
```

** 409 for the default, for a record of the parent, and while a legal entity or a sub-tenant builds on it. Its pictures stay reachable.

An API key needs the scope `company.brands.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
GET https://api.revenexx.com/v1/company/brand-profiles/{key}
```

** One brand profile.

An API key needs the scope `company.brands.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
PATCH https://api.revenexx.com/v1/company/brand-profiles/{key}
```

** A colour that no text reads on is stored as given; `contrast` shows what the clients draw.

An API key needs the scope `company.brands.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |
| accent_color | string |  |  |
| name | string |  |  |
| primary_color | string | Such as #f5a300. |  |


```http request
DELETE https://api.revenexx.com/v1/company/brand-profiles/{key}/assets/{slot}
```

** Take a picture out of the profile.

An API key needs the scope `company.brands.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |
| slot | string | **Required** Which picture of the profile: `logo_light` for white and light surfaces, `logo_on_color` for the primary colour and dark surfaces, `symbol` for the square mark, `favicon` for where the symbol does not serve as one. |  |


```http request
PUT https://api.revenexx.com/v1/company/brand-profiles/{key}/assets/{slot}
```

** Its content decides what it is. An SVG that could run or fetch something is refused; of the rest only known elements and attributes are kept.

An API key needs the scope `company.brands.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |
| slot | string | **Required** Which picture of the profile: `logo_light` for white and light surfaces, `logo_on_color` for the primary colour and dark surfaces, `symbol` for the square mark, `favicon` for where the symbol does not serve as one. |  |
| data | string | The picture itself. A logo is at most 1 MB, a symbol or favicon 512 KB. |  |


```http request
POST https://api.revenexx.com/v1/company/brand-profiles/{key}/default
```

** Make it the default, shown wherever nobody names another.

An API key needs the scope `company.brands.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
POST https://api.revenexx.com/v1/company/brand-profiles/{key}/restore
```

** Takes the values from right after one entry of the history and saves them as a new change.

An API key needs the scope `company.brands.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |
| revision | integer | The id of the entry. |  |


```http request
GET https://api.revenexx.com/v1/company/brand-profiles/{key}/usages
```

** What builds on it, and so keeps it from being removed.

An API key needs the scope `company.brands.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
GET https://api.revenexx.com/v1/company/certificates
```

** The certificates and standards the companies hold.

An API key needs the scope `company.entities.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| legal_entity | string | Only those this company holds, and those all of them hold. |  |


```http request
POST https://api.revenexx.com/v1/company/certificates
```

** Needs a name. It is not public until `public` says so.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| issuer | string |  |  |
| kind | string |  |  |
| legal_entity | string | Key of the company that holds it. Empty means all of them. |  |
| name | string |  |  |
| number | string |  |  |
| public | boolean | Whether visitors see it. |  |
| url | string | https only. |  |
| valid_until | string | The last day, as YYYY-MM-DD. After it, the certificate is not shown any more. |  |


```http request
DELETE https://api.revenexx.com/v1/company/certificates/{key}
```

** 409 for one of the parent.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
GET https://api.revenexx.com/v1/company/certificates/{key}
```

** One certificate.

An API key needs the scope `company.entities.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
PATCH https://api.revenexx.com/v1/company/certificates/{key}
```

** Change a certificate. Only the fields given change.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |
| issuer | string |  |  |
| kind | string |  |  |
| legal_entity | string | Key of the company that holds it. Empty means all of them. |  |
| name | string |  |  |
| number | string |  |  |
| public | boolean | Whether visitors see it. |  |
| url | string | https only. |  |
| valid_until | string | The last day, as YYYY-MM-DD. After it, the certificate is not shown any more. |  |


```http request
DELETE https://api.revenexx.com/v1/company/certificates/{key}/document
```

** Take the PDF away from a certificate.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
GET https://api.revenexx.com/v1/company/certificates/{key}/document
```

** The PDF kept with a certificate.

An API key needs the scope `company.entities.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
PUT https://api.revenexx.com/v1/company/certificates/{key}/document
```

** Keep a PDF with a certificate.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |
| data | file | The PDF itself, at most 5 MB. |  |


```http request
GET https://api.revenexx.com/v1/company/entities
```

** Keys and names for a field in which somebody chooses.

An API key needs the scope `company.entities.read`. **


```http request
GET https://api.revenexx.com/v1/company/legal-entities
```

** The companies the tenant sells as, the default first, 25 a page.

An API key needs the scope `company.entities.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| q | string | Part of a key, a name, a VAT ID or a city. |  |
| page | integer | Page of the list, starting at 1. A page holds 25 legal entities, and `meta.pages` says how many pages there are. |  |


```http request
POST https://api.revenexx.com/v1/company/legal-entities
```

** Needs `key`, `legal_name`, `legal_form`, `trading_name`, `address` and `imprint_contact`. The key never changes afterwards. Announced as `revenexx.ledger.profile.changed`.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string |  |  |
| address | object |  |  |
| brand_profile | string | Key of a brand profile. Empty means the default one. |  |
| contact | object |  |  |
| description | string |  |  |
| dpo | object |  |  |
| economic_id | string |  |  |
| eu_representative | string |  |  |
| imprint_contact | object |  |  |
| legal_form | string |  |  |
| legal_name | string |  |  |
| privacy_authority | string |  |  |
| privacy_contact_email | string |  |  |
| professional_rules | string |  |  |
| register | object |  |  |
| representatives | array |  |  |
| supervisory_authority | string |  |  |
| tax_number | string | Never public. Absent for somebody who does not administer the tenant. |  |
| trading_name | string |  |  |
| vat_id | string |  |  |


```http request
DELETE https://api.revenexx.com/v1/company/legal-entities/{key}
```

** In a sub-tenant that changed an inherited one, this drops its own values and the record follows the parent again. 409 for the default, for a record of the parent, and while a sub-tenant builds on it. Also 409 while a market or a domain of the tenant names it as its seller, with the code `legal_entity_in_use` and the `usages`; 503 when that cannot be checked.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
GET https://api.revenexx.com/v1/company/legal-entities/{key}
```

** One legal entity.

An API key needs the scope `company.entities.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
PATCH https://api.revenexx.com/v1/company/legal-entities/{key}
```

** Null empties a field; in a sub-tenant it follows the parent again. 412 when the record changed since the version in `If-Match`, 428 without one, 409 for a tenant that was taken off.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |
| address | object |  |  |
| brand_profile | string | Key of a brand profile. Empty means the default one. |  |
| contact | object |  |  |
| description | string |  |  |
| dpo | object |  |  |
| economic_id | string |  |  |
| eu_representative | string |  |  |
| imprint_contact | object |  |  |
| legal_form | string |  |  |
| legal_name | string |  |  |
| privacy_authority | string |  |  |
| privacy_contact_email | string |  |  |
| professional_rules | string |  |  |
| register | object |  |  |
| representatives | array |  |  |
| supervisory_authority | string |  |  |
| tax_number | string | Never public. Absent for somebody who does not administer the tenant. |  |
| trading_name | string |  |  |
| vat_id | string |  |  |


```http request
POST https://api.revenexx.com/v1/company/legal-entities/{key}/default
```

** Make it the default, the seller wherever a domain or a market names none.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
GET https://api.revenexx.com/v1/company/legal-entities/{key}/usages
```

** What builds on it, and so keeps it from being removed. 503 when the markets or domains cannot be read.

An API key needs the scope `company.entities.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The key of the record. It never changes. A legal entity and a brand profile keep the key chosen when they were added; a certificate gets its key from the service. A key with no record behind it is refused with 404. |  |


```http request
GET https://api.revenexx.com/v1/company/profile
```

** Social profiles and a short description of the tenant.

An API key needs the scope `company.entities.read`. **


```http request
PATCH https://api.revenexx.com/v1/company/profile
```

** Change the profile. Only the fields given change.

An API key needs the scope `company.entities.write`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| description | string |  |  |
| same_as | array |  |  |


```http request
GET https://api.revenexx.com/v1/company/public
```

** Everything a domain may show.

An API key needs the scope `company.public.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| domain | string | **Required** The host the surface runs on, without https. |  |
| brand_profile | string | The profile the surface chose. One that does not exist any more falls back. |  |


```http request
GET https://api.revenexx.com/v1/company/revisions
```

** Somebody who does not administer the tenant sees neither the tax number nor unpublished details of the data protection officer.

An API key needs the scope `company.entities.read`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| entity | string | Only changes to records of this kind. Any other value is refused with 422. |  |
| key | string | The record. |  |
| before | integer | `meta.next_before` of the previous page. |  |

