# Promotions Service


```http request
GET https://api.revenexx.com/v1/promotions/bundles
```

** The offers that count items rather than money: buy three pay two, the cheapest of any four free, a packet of coffee with every machine. A bundle forms from the units a cart holds and repeats up to a cap. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50). Values above 200 are treated as 200: the list answers at most 200 records per page and never refuses a larger value. |  |
| offset | integer | Row offset for pagination (default 0). Page with `page.total` and `page.hasMore`. |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. The column has to be one this entity has. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| promotion_id | string | Keep only rows whose `promotion_id` equals this. |  |
| name | string | Keep only rows whose `name` equals this. |  |
| units_required | string | Keep only rows whose `units_required` equals this. |  |
| max_per_cart | string | Keep only rows whose `max_per_cart` equals this. |  |
| allocation | string | Keep only rows whose `allocation` equals this. |  |


```http request
POST https://api.revenexx.com/v1/promotions/bundles
```

** Adds a bundle to a promotion. It discounts through an effect of kind `bundle` that names it. `units_required` is 2 unless the body says otherwise. A `promotion_id` that names no promotion is refused with 400 `foreign_key_violation`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| allocation | string | How the units that form a bundle are picked: `best_for_buyer` ranks them by price so whichever unit the effect discounts is worth as much as the cart permits, `cart_order` takes the first it finds. Empty follows the tenant default. |  |
| max_per_cart | integer | How often the bundle may repeat in one cart. Empty repeats as often as the cart allows. |  |
| name | string | What the bundle is called, and what every discount it produces is attributed to. |  |
| promotion_id | string | The promotion this row belongs to. Deleting the promotion deletes it. |  |
| selectors | any | What counts towards the bundle, as a list of `{match, quantity}` — which is what expresses "one machine and one packet of coffee" rather than two units of anything. |  |
| units_required | integer | How many units make one bundle, when no selectors are stated. |  |


```http request
DELETE https://api.revenexx.com/v1/promotions/bundles/{id}
```

** Removes the bundle for good, together with the effects that name it. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/bundles/{id}
```

** Returns one bundle with its selectors and limits. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/promotions/bundles/{id}
```

** Changes the fields the body names and leaves the rest as they are. An empty body is refused with 400 `empty_update`, and an unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| allocation | string | How the units that form a bundle are picked: `best_for_buyer` ranks them by price so whichever unit the effect discounts is worth as much as the cart permits, `cart_order` takes the first it finds. Empty follows the tenant default. |  |
| max_per_cart | integer | How often the bundle may repeat in one cart. Empty repeats as often as the cart allows. |  |
| name | string | What the bundle is called, and what every discount it produces is attributed to. |  |
| promotion_id | string | The promotion this row belongs to. Deleting the promotion deletes it. |  |
| selectors | any | What counts towards the bundle, as a list of `{match, quantity}` — which is what expresses "one machine and one packet of coffee" rather than two units of anything. |  |
| units_required | integer | How many units make one bundle, when no selectors are stated. |  |


```http request
GET https://api.revenexx.com/v1/promotions/conditions
```

** The tree that decides which purchases a promotion catches. A row is either a group, which says whether all or any of what it holds must hold, or a question, which asks one thing from a closed vocabulary. Read the assembled tree at GET /promotions/promotions/{id}/conditions. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50). Values above 200 are treated as 200: the list answers at most 200 records per page and never refuses a larger value. |  |
| offset | integer | Row offset for pagination (default 0). Page with `page.total` and `page.hasMore`. |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. The column has to be one this entity has. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| promotion_id | string | Keep only rows whose `promotion_id` equals this. |  |
| parent_id | string | Keep only rows whose `parent_id` equals this. |  |
| kind | string | Keep only rows whose `kind` equals this. |  |
| match_mode | string | Keep only rows whose `match_mode` equals this. |  |
| negate | string | Keep only rows whose `negate` equals this. |  |
| subject | string | Keep only rows whose `subject` equals this. |  |
| comparison | string | Keep only rows whose `comparison` equals this. |  |
| right_subject | string | Keep only rows whose `right_subject` equals this. |  |
| summary | string | Keep only rows whose `summary` equals this. |  |
| position | string | Keep only rows whose `position` equals this. |  |


```http request
POST https://api.revenexx.com/v1/promotions/conditions
```

** Adds a group or a question to the condition tree of a promotion and rewrites the summary texts. A question with an unknown `subject` or `comparison`, a `between` without both values, or a place deeper than the tenant allows is refused with 400. For `in` and `not_in` a comma, semicolon or line separated string is stored as a list, and numeric text for a number comparison is stored as a number. The `summary` fields are written by the app. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| addend | number | Added to the right-hand subject after the factor. |  |
| compare_value | any | What the subject is compared against. |  |
| compare_value_to | any | The upper end of a `between` comparison. |  |
| comparison | string | How the subject is compared: eq, neq, gt, gte, lt, lte, between, in, not_in, is_true, is_false. |  |
| factor | number | Multiplies the right-hand subject before the comparison. |  |
| kind | string | Whether this row is a `group` (which holds others) or a `question` (which asks one thing). |  |
| match_mode | string | For a group: whether `all` of it must hold, or `any` of it. |  |
| negate | boolean | Turns the row around. Excluding a range from an offer is how a merchant protects their margin. |  |
| parent_id | string | The group this row sits inside. Rows with no parent are the outermost level. |  |
| position | integer | Order among siblings, ascending. Two rows with the same position are ordered by their id, so a list never shuffles between reads. |  |
| promotion_id | string | The promotion this row belongs to. Deleting the promotion deletes it. |  |
| right_subject | string | Compare against another subject instead of a literal — "a fifth more than they usually spend", which no fixed threshold can express for a thousand buyers. |  |
| subject | string | What a question asks about — one of a closed vocabulary. A subject accepted at write time and unrecognised at checkout is a promotion that silently never fires, so an unknown one is refused here. |  |


```http request
POST https://api.revenexx.com/v1/promotions/conditions/validate
```

** What an editor calls while a merchant is still typing, so an unknown subject or a comparison that needs a second value is caught in the form rather than on save. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| compare_value | any | What the subject is compared against. |  |
| compare_value_to | any | The upper end of a `between` comparison. |  |
| comparison | string | How the subject is compared: eq, neq, gt, gte, lt, lte, between, in, not_in, is_true, is_false. |  |
| depth | integer | The level the condition would sit at, 1 for the outermost. Deeper than the tenant allows is refused. Default 1. |  |
| kind | string | Whether this row is a `group` (which holds others) or a `question` (which asks one thing). |  |
| match_mode | string | For a group: whether `all` of it must hold, or `any` of it. |  |
| right_subject | string | Compare against another subject instead of a literal — "a fifth more than they usually spend", which no fixed threshold can express for a thousand buyers. |  |
| subject | string | What a question asks about — one of a closed vocabulary. A subject accepted at write time and unrecognised at checkout is a promotion that silently never fires, so an unknown one is refused here. |  |


```http request
DELETE https://api.revenexx.com/v1/promotions/conditions/{id}
```

** Removes the condition for good. Deleting a group also deletes everything inside it. The summary texts of the promotion are written again. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/conditions/{id}
```

** Returns one row of a condition tree, either a group or a question, with its sentence in `summary`. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/promotions/conditions/{id}
```

** Changes the fields the body names. The resulting row is checked and normalised as on create, and its sentence and the summary texts of the promotion are written again. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| addend | number | Added to the right-hand subject after the factor. |  |
| compare_value | any | What the subject is compared against. |  |
| compare_value_to | any | The upper end of a `between` comparison. |  |
| comparison | string | How the subject is compared: eq, neq, gt, gte, lt, lte, between, in, not_in, is_true, is_false. |  |
| factor | number | Multiplies the right-hand subject before the comparison. |  |
| kind | string | Whether this row is a `group` (which holds others) or a `question` (which asks one thing). |  |
| match_mode | string | For a group: whether `all` of it must hold, or `any` of it. |  |
| negate | boolean | Turns the row around. Excluding a range from an offer is how a merchant protects their margin. |  |
| parent_id | string | The group this row sits inside. Rows with no parent are the outermost level. |  |
| position | integer | Order among siblings, ascending. Two rows with the same position are ordered by their id, so a list never shuffles between reads. |  |
| promotion_id | string | The promotion this row belongs to. Deleting the promotion deletes it. |  |
| right_subject | string | Compare against another subject instead of a literal — "a fifth more than they usually spend", which no fixed threshold can express for a thousand buyers. |  |
| subject | string | What a question asks about — one of a closed vocabulary. A subject accepted at write time and unrecognised at checkout is a promotion that silently never fires, so an unknown one is refused here. |  |


```http request
GET https://api.revenexx.com/v1/promotions/custom-effect-types
```

** Effects a tenant invents: unlock a download, extend a warranty, add a gift message. The engine validates the payload when the promotion is WRITTEN and hands it back verbatim when it applies — it never interprets one. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50). Values above 200 are treated as 200: the list answers at most 200 records per page and never refuses a larger value. |  |
| offset | integer | Row offset for pagination (default 0). Page with `page.total` and `page.hasMore`. |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. The column has to be one this entity has. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| name | string | Keep only rows whose `name` equals this. |  |
| shape_version | string | Keep only rows whose `shape_version` equals this. |  |
| carries_amount | string | Keep only rows whose `carries_amount` equals this. |  |
| active | string | Keep only rows whose `active` equals this. |  |


```http request
POST https://api.revenexx.com/v1/promotions/custom-effect-types
```

** Registers an effect type of the tenant with `shape_version` 1, active unless the body says otherwise. `name` is required, and a name already in use is refused with 409 `conflict`. In `payload_shape.properties` a plain string is stored as the description of that field. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Whether a promotion may newly use this type. An inactive type stays valid on every effect already written against it, which keeps applying and keeps its title; a new effect of it, or an effect moved onto it, is refused with 409. Every type is active until a merchant says otherwise. |  |
| carries_amount | boolean | When true, an effect of this type must also name an amount shape and a target scope, and then goes through exactly the caps, budgets, stacking and rounding a discount does. When false it carries no money at all. |  |
| description | any | What the type is for, for the person configuring a promotion — rarely the person who registered it. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| name | string | The identifier whatever consumes this effect dispatches on. Unique per tenant. |  |
| payload_shape | any | The JSON Schema an effect payload of this type is checked against, when the promotion is WRITTEN rather than at a till. It may grow and may not shrink while effects exist against it. |  |
| title | any | What the type is called where an effect is written. Per locale. |  |


```http request
DELETE https://api.revenexx.com/v1/promotions/custom-effect-types/{id}
```

** Removes the type for good. A type that any effect uses is refused with 409 `conflict`, which names the promotions; set `active` to false to stop new use. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/custom-effect-types/{id}
```

** Returns one registered effect type with its payload shape and `shape_version`. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/promotions/custom-effect-types/{id}
```

** Changes the fields the body names. A `payload_shape` that differs from the stored one raises `shape_version` by one. While effects use the type, removing a property or requiring a new one is refused with 409 `conflict`, which names the promotions. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| active | boolean | Whether a promotion may newly use this type. An inactive type stays valid on every effect already written against it, which keeps applying and keeps its title; a new effect of it, or an effect moved onto it, is refused with 409. Every type is active until a merchant says otherwise. |  |
| carries_amount | boolean | When true, an effect of this type must also name an amount shape and a target scope, and then goes through exactly the caps, budgets, stacking and rounding a discount does. When false it carries no money at all. |  |
| description | any | What the type is for, for the person configuring a promotion — rarely the person who registered it. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| name | string | The identifier whatever consumes this effect dispatches on. Unique per tenant. |  |
| payload_shape | any | The JSON Schema an effect payload of this type is checked against, when the promotion is WRITTEN rather than at a till. It may grow and may not shrink while effects exist against it. |  |
| title | any | What the type is called where an effect is written. Per locale. |  |


```http request
GET https://api.revenexx.com/v1/promotions/effects
```

** What a promotion takes off. Three amount shapes against six target scopes — the unit price, the line total, the cart subtotal, the grand total, the shipping cost, the payment fee — plus free items, surcharges, notices, bundles and types a tenant registered itself. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50). Values above 200 are treated as 200: the list answers at most 200 records per page and never refuses a larger value. |  |
| offset | integer | Row offset for pagination (default 0). Page with `page.total` and `page.hasMore`. |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. The column has to be one this entity has. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| promotion_id | string | Keep only rows whose `promotion_id` equals this. |  |
| position | string | Keep only rows whose `position` equals this. |  |
| kind | string | Keep only rows whose `kind` equals this. |  |
| value_type | string | Keep only rows whose `value_type` equals this. |  |
| target_scope | string | Keep only rows whose `target_scope` equals this. |  |
| bundle_id | string | Keep only rows whose `bundle_id` equals this. |  |
| unit_choice | string | Keep only rows whose `unit_choice` equals this. |  |
| unit_position | string | Keep only rows whose `unit_position` equals this. |  |
| spread | string | Keep only rows whose `spread` equals this. |  |
| free_item_quantity | string | Keep only rows whose `free_item_quantity` equals this. |  |
| requires_choice | string | Keep only rows whose `requires_choice` equals this. |  |


```http request
POST https://api.revenexx.com/v1/promotions/effects
```

** Adds an effect to a promotion. `kind` is required: `discount`, `surcharge` and `bundle` need `value_type` and `amount`, a discount also `target_scope`, a bundle effect `bundle_id`, a free item `free_items` and a custom effect `custom_type_id`. A surcharge is refused with 400 while the tenant has surcharges switched off, and an inactive custom type with 409 `custom_type_inactive`. A custom payload must carry the fields its type requires and stay within 8192 bytes. The summary texts and product marks of the promotion are updated. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| amount | number | The figure the value type is read with. |  |
| applies_to | any | Which goods the effect touches, as `{skus, product_ids, categories, attribute}`. Empty touches every line. `exclude: {skus, product_ids, categories, attribute}` (or the flat `exclude_skus`, `exclude_product_ids`, `exclude_categories`, `exclude_attribute` the Cockpit writes) takes lines back out: any one criterion is enough, and an excluded line is neither reduced nor counted into the amount a cart-wide effect is measured on. An excluded attribute names both `name` and `value`, and `exclude` takes no other keys; anything else is refused with 400. |  |
| bundle_id | string | The bundle a bundle effect discounts. |  |
| custom_payload | any | What a custom effect carries. Checked against the type shape when the promotion is written, and handed back unchanged when it applies. |  |
| custom_shape_version | integer | The shape version the payload was checked against. |  |
| custom_type_id | string | The registered type a custom effect is of. |  |
| free_item_quantity | integer | How many of the free item. |  |
| free_items | any | The items a free-item effect adds, or offers a choice between. |  |
| kind | string | What the effect does: `discount`, `free_item`, `surcharge`, `notice`, `bundle` or `custom`. |  |
| max_discount | number | A ceiling on a percentage effect. "20% off, up to 50 euro" is an ordinary offer, and a merchant who cannot express the cap writes the percentage smaller. |  |
| message | any | What a notice says, per locale. A notice carries no amount. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| position | integer | Order among siblings, ascending. Two rows with the same position are ordered by their id, so a list never shuffles between reads. |  |
| promotion_id | string | The promotion this row belongs to. Deleting the promotion deletes it. |  |
| requires_choice | boolean | When true, the buyer picks one of the items and the chosen one is what is held and committed. |  |
| spread | boolean | Whether the discount is distributed across the bundle units in proportion to price. A bill showing one line at minus thirty and three at full price cannot be returned line by line. |  |
| target_scope | string | Which amount the effect is measured against: the unit price, the line total, the cart subtotal, the grand total, the shipping cost or the payment fee. |  |
| unit_choice | string | Which unit inside a formed bundle is discounted: `cheapest`, `dearest`, `position` or `all`. |  |
| unit_position | integer | Which unit, when unit_choice is `position`. |  |
| value_type | string | How the amount is stated: `percentage`, `amount`, or `fixed_price` (charge this instead). |  |


```http request
DELETE https://api.revenexx.com/v1/promotions/effects/{id}
```

** Removes the effect for good and updates the summary texts and product marks of its promotion. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/effects/{id}
```

** Returns one effect with its sentence in `summary`. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/promotions/effects/{id}
```

** Changes the fields the body names. The resulting effect is checked as on create, so an incomplete one is refused with 400. Moving it onto an inactive custom type is refused with 409 `custom_type_inactive`; an effect already of that type keeps it. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| amount | number | The figure the value type is read with. |  |
| applies_to | any | Which goods the effect touches, as `{skus, product_ids, categories, attribute}`. Empty touches every line. `exclude: {skus, product_ids, categories, attribute}` (or the flat `exclude_skus`, `exclude_product_ids`, `exclude_categories`, `exclude_attribute` the Cockpit writes) takes lines back out: any one criterion is enough, and an excluded line is neither reduced nor counted into the amount a cart-wide effect is measured on. An excluded attribute names both `name` and `value`, and `exclude` takes no other keys; anything else is refused with 400. |  |
| bundle_id | string | The bundle a bundle effect discounts. |  |
| custom_payload | any | What a custom effect carries. Checked against the type shape when the promotion is written, and handed back unchanged when it applies. |  |
| custom_shape_version | integer | The shape version the payload was checked against. |  |
| custom_type_id | string | The registered type a custom effect is of. |  |
| free_item_quantity | integer | How many of the free item. |  |
| free_items | any | The items a free-item effect adds, or offers a choice between. |  |
| kind | string | What the effect does: `discount`, `free_item`, `surcharge`, `notice`, `bundle` or `custom`. |  |
| max_discount | number | A ceiling on a percentage effect. "20% off, up to 50 euro" is an ordinary offer, and a merchant who cannot express the cap writes the percentage smaller. |  |
| message | any | What a notice says, per locale. A notice carries no amount. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| position | integer | Order among siblings, ascending. Two rows with the same position are ordered by their id, so a list never shuffles between reads. |  |
| promotion_id | string | The promotion this row belongs to. Deleting the promotion deletes it. |  |
| requires_choice | boolean | When true, the buyer picks one of the items and the chosen one is what is held and committed. |  |
| spread | boolean | Whether the discount is distributed across the bundle units in proportion to price. A bill showing one line at minus thirty and three at full price cannot be returned line by line. |  |
| target_scope | string | Which amount the effect is measured against: the unit price, the line total, the cart subtotal, the grand total, the shipping cost or the payment fee. |  |
| unit_choice | string | Which unit inside a formed bundle is discounted: `cheapest`, `dearest`, `position` or `all`. |  |
| unit_position | integer | Which unit, when unit_choice is `position`. |  |
| value_type | string | How the amount is stated: `percentage`, `amount`, or `fixed_price` (charge this instead). |  |


```http request
GET https://api.revenexx.com/v1/promotions/groups
```

** The sets promotions are weighed in. Whether two offers add up, compete on value or shadow each other is a property of the SET, which a flag on one promotion cannot state. Groups nest, and a nested group competes in its parent as one entry worth what it gives in total. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50). Values above 200 are treated as 200: the list answers at most 200 records per page and never refuses a larger value. |  |
| offset | integer | Row offset for pagination (default 0). Page with `page.total` and `page.hasMore`. |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. The column has to be one this entity has. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| code | string | Keep only rows whose `code` equals this. |  |
| name | string | Keep only rows whose `name` equals this. |  |
| mode | string | Keep only rows whose `mode` equals this. |  |
| parent_id | string | Keep only rows whose `parent_id` equals this. |  |
| position | string | Keep only rows whose `position` equals this. |  |
| active | string | Keep only rows whose `active` equals this. |  |


```http request
POST https://api.revenexx.com/v1/promotions/groups
```

** Creates a stacking group; `mode` is `stack` and `active` is true unless the body says otherwise. A parent that would put the group deeper than the tenant setting `max_nesting_depth` (default 3) is refused with 400. An inactive parent is refused with 409 `group_inactive`, and a `code` already in use with 409 `unique_violation`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| active | boolean | Whether promotions and groups may newly be put into this group. An inactive group keeps what is already in it and goes on weighing those promotions by its mode exactly as before; putting a promotion or a group into it is refused with 409. Every group is active until a merchant says otherwise. |  |
| code | string | The stable identifier a merchant refers to the group by. Unique per tenant. |  |
| labels | any | Display text per locale, e.g. `{"de": "Sommeraktion", "en": "Summer sale"}`. What a storefront shows; `name` is what a merchant searches by. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| mode | string | How the promotions in this group are weighed: `stack` (all of them add up), `highest_value` (only the one worth most) or `first_match` (only the first that matches, by priority). |  |
| name | string | What the group is called in the Cockpit. |  |
| parent_id | string | The group this one sits inside. A nested group is weighed among its own members first, then competes in its parent as ONE entry worth what it gives in total. |  |
| position | integer | Order among siblings, ascending. Two rows with the same position are ordered by their id, so a list never shuffles between reads. |  |


```http request
DELETE https://api.revenexx.com/v1/promotions/groups/{id}
```

** Removes the group for good. Its promotions and child groups are kept and no longer belong to a group, so those promotions follow the tenant default for stacking. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/groups/{id}
```

** Returns one stacking group with its mode, its parent group and whether it still takes new members. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/promotions/groups/{id}
```

** Changes the fields the body names. Naming the group as its own parent, or a parent that is nested too deep, is refused with 400. Moving it into an inactive group is refused with 409 `group_inactive`. Setting `active` to false keeps what is already in the group. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| active | boolean | Whether promotions and groups may newly be put into this group. An inactive group keeps what is already in it and goes on weighing those promotions by its mode exactly as before; putting a promotion or a group into it is refused with 409. Every group is active until a merchant says otherwise. |  |
| code | string | The stable identifier a merchant refers to the group by. Unique per tenant. |  |
| labels | any | Display text per locale, e.g. `{"de": "Sommeraktion", "en": "Summer sale"}`. What a storefront shows; `name` is what a merchant searches by. |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| mode | string | How the promotions in this group are weighed: `stack` (all of them add up), `highest_value` (only the one worth most) or `first_match` (only the first that matches, by priority). |  |
| name | string | What the group is called in the Cockpit. |  |
| parent_id | string | The group this one sits inside. A nested group is weighed among its own members first, then competes in its parent as ONE entry worth what it gives in total. |  |
| position | integer | Order among siblings, ascending. Two rows with the same position are ordered by their id, so a list never shuffles between reads. |  |


```http request
GET https://api.revenexx.com/v1/promotions/promotions
```

** Every promotion this tenant has written down, whatever state it is in. Filter `?status=active` for the ones that may apply at all — whether one is live ALSO depends on its window and its recurrence, which GET /promotions/promotions/{id}/state answers. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50). Values above 200 are treated as 200: the list answers at most 200 records per page and never refuses a larger value. |  |
| offset | integer | Row offset for pagination (default 0). Page with `page.total` and `page.hasMore`. |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. The column has to be one this entity has. |  |
| trashed | string | Whether promotions in the trash are listed: `exclude` (default) leaves them out, `only` is the trash itself, `include` lists both. |  |
| running_from | string | Keep only the promotions still running on or after this day (`YYYY-MM-DD`, from its start in UTC) or instant: their window ends then or later, or has no end. With `running_to`, the promotions running at some point in the period. Anything else is a 400 `invalid_value` naming the parameter. |  |
| running_to | string | Keep only the promotions that have started by this day (`YYYY-MM-DD`, to its end in UTC) or instant: their window opens then or earlier, or has no start. A `running_from` after it is a 400 `invalid_value`. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| code | string | Keep only rows whose `code` equals this. |  |
| name | string | Keep only rows whose `name` equals this. |  |
| description | string | Keep only rows whose `description` equals this. |  |
| reach | string | Keep only rows whose `reach` equals this. |  |
| status | string | Keep only rows whose `status` equals this. |  |
| effective_state | string | Keep only rows whose `effective_state` equals this. |  |
| priority | string | Keep only rows whose `priority` equals this. |  |
| exclusive | string | Keep only rows whose `exclusive` equals this. |  |
| group_id | string | Keep only rows whose `group_id` equals this. |  |
| search_best_combination | string | Keep only rows whose `search_best_combination` equals this. |  |
| condition_match | string | Keep only rows whose `condition_match` equals this. |  |
| campaign_ref | string | Keep only the promotions one campaign claimed — what the campaigns calendar reads (`?campaign_ref={campaign_id}`, RAD-288). |  |


```http request
POST https://api.revenexx.com/v1/promotions/promotions
```

** Creates a promotion, as a draft that applies on its own unless `status` or `reach` say otherwise. Without a `code` one is formed from the `name`; a code held by a promotion in the trash is refused with 409 `in_trash`, any other taken code with 409 `unique_violation`. An inactive `group_id` is refused with 409 `group_inactive`. A running total or a trash field with a value is refused with 400 `read_only_field`, and a recurrence stated both by weekdays and by days of the month with 400. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| audience_channels | any | Who it is for, by channel: a list of channel codes, one of which the cart must arrive through. Empty is every channel. Checked before the conditions, like a question that must hold. |  |
| audience_roles | any | Who it is for, by role: a list of role keys, one of which the buying contact must carry. Empty is every role. |  |
| audience_segments | any | Who it is for, by segment: a list of segment codes, one of which the buying organisation must be in — asked of customers, and never held when customers cannot say. Empty is everybody. |  |
| budget_discount | number | The most this promotion may give away in total. Reaching it stops the promotion rather than refusing the cart. |  |
| budget_redemptions | integer | The most times it may be redeemed in total. |  |
| campaign_ref | string | The campaign this promotion belongs to — the id of a campaign in the campaigns app, written when that app claims the promotion (`PUT { campaign_ref }`, null releases it). Filterable, so the campaigns calendar finds a campaign's promotions. Nothing in an evaluation reads it; `redemption.committed` carries it for attribution. |  |
| channel_id | string | The sales channel this promotion is limited to. Empty applies in every channel. |  |
| code | string | The short identifier a merchant recognises the promotion by. Unique per tenant. |  |
| condition_match | string | How the outermost conditions are held together when they are a flat list: `all` or `any`. |  |
| currency | string | The currency this promotion is stated in. A cart in another currency skips it rather than inventing an exchange rate. Empty applies in every currency. |  |
| deleted_at | string | When the promotion was moved to the trash. Empty for a promotion that is not in it. A trashed promotion applies nowhere and keeps its code reserved. |  |
| deleted_by | string | Who moved it to the trash, as the platform named them — an email, or `system`. |  |
| deleted_by_id | string | The platform subject of whoever moved it to the trash. Kept apart from the name so the history can be pseudonymised. |  |
| description | string | What the promotion is for, in the merchant own words. |  |
| ends_at | string | When it stops. Empty means it runs until somebody stops it. |  |
| exclusive | boolean | When true, this promotion applying ends the whole evaluation across every group — the "cannot be combined with anything" printed on a voucher. |  |
| group_id | string | The stacking group this promotion is weighed in. A promotion in no group follows the tenant default. |  |
| label_id | string | The label from the products app's label library (the id of a `badges` row there) the promotion puts on its products while it is scheduled or running, with its own window. Empty (null or an empty string) puts none. Only an offer every shopper can get is labelled: one that needs a code, names a channel, segment, role or market, or asks about the buyer is not. |  |
| labels | any | Display text per locale, e.g. `{"de": "Sommeraktion", "en": "Summer sale"}`. What a storefront shows; `name` is what a merchant searches by. |  |
| limit_per_contact | integer | How often one person may redeem it. |  |
| limit_per_organization | integer | How often one company may redeem it. In B2B this is usually what a merchant means by "once per customer". |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| name | string | What the promotion is called. |  |
| priority | integer | Higher goes first. The order decides the money as soon as two effects touch the same amount, and a tie is settled by creation time so one cart never produces two different bills. |  |
| product_ids | any | The same, by product id. |  |
| product_skus | any | The products this promotion is about, by SKU, beside those its effects select. What it marks with its label and the product attribute — also when it takes nothing off because the price comes from a dated price list. |  |
| product_sync | any | What was last applied to products: the label and window, the products resolved and the ones that named nothing, whether the attribute is set and on which products (`attribute_products`), an attribute products lacks (`attribute_missing`), why the promotion marks nothing (`withheld`: `code`, `audience`, `market`, `buyer_condition`), the products out of stock, `state` (`synced`, `pending` while a large set is still being written, or `failed`) and the error. Written by this app on every write and by the quarter-hourly sweep; never by a caller. |  |
| purge_at | string | When the daily purge deletes it for good: the moment it was trashed plus the tenant trash retention. |  |
| purge_blocked_reason | string | Why the purge could not delete it for good. Empty unless a purge tried and was refused; cleared on restore. |  |
| reach | string | How a buyer arrives at it: `automatic` applies on its own, `code` applies only to a buyer who entered one of its vouchers. |  |
| recurrence_days | any | Days of the month it runs on: numbers from 1 to 31, or the word `last`. A day a month does not have simply does not occur that month. |  |
| recurrence_from | string | Time of day it starts, as HH:MM. A range that crosses midnight is honoured as one range. |  |
| recurrence_kind | string | Whether it recurs inside its window, and how: `none`, `weekdays` or `days_of_month`. Never both shapes at once. |  |
| recurrence_until | string | Time of day it stops, as HH:MM. |  |
| recurrence_weekdays | any | Day numbers from 1 (Monday) to 7 (Sunday) the promotion runs on. |  |
| return_behaviour | string | What a return does to this promotion discounts: `reverse_proportionally` gives back what the returned lines carried, `reevaluate` decides again on the goods that were kept. Empty follows the tenant default. |  |
| search_best_combination | boolean | When true, this promotion is searched against the others that asked for it, and the order giving the buyer most is used. Bounded by a tenant setting; beyond it the stated order is used and the answer says so. |  |
| starts_at | string | When the promotion becomes live. Empty means it is live as soon as it is active. |  |
| status | string | What the merchant set: `draft`, `active`, `paused` or `archived`. What the promotion IS right now also depends on the clock — read `effective_state`. |  |
| tags | any | Free labels a merchant groups promotions by. Carried onto every fact this app publishes. |  |
| template | string | Which template the Cockpit wizard started the promotion from. A record of where it began; nothing reads it. |  |
| timezone | string | The IANA timezone the window and the recurrence are read in. Empty follows the market, then the tenant setting — a merchant means their own midnight. |  |
| trash_batch | string | One id per trash action, shared by everything that went in with it. Restoring brings back exactly that batch. |  |
| while_in_stock | boolean | "Solange Vorrat reicht": a product inventories reports with nothing available loses the label and the attribute and is not discounted by this promotion until stock returns. |  |


```http request
GET https://api.revenexx.com/v1/promotions/promotions/overlap-check
```

** The question the Cockpit wizard asks before a promotion exists: `ok` is false while any promotion is running, and `overlaps` names them, so the merchant checks the priorities. **


```http request
POST https://api.revenexx.com/v1/promotions/promotions/trash/empty
```

** Every promotion in the trash is deleted for good on its own terms. One that something still blocks stays in the trash and is named with its reason, so a partial success says exactly what remained. A right of its own, apart from deleting. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
POST https://api.revenexx.com/v1/promotions/promotions/trash/purge
```

** What the daily purge does, callable by hand: every promotion in the trash for longer than the tenant trash retention (90 days unless the tenant set another) is deleted for good through the same rules as a second delete. A blocked one stays and carries its reason. When the retention cannot be read, nothing is deleted. Also the cron schedule. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |


```http request
DELETE https://api.revenexx.com/v1/promotions/promotions/{id}
```

** The first delete moves the promotion to the trash: it applies nowhere, its code stays reserved, and its conditions, effects, bundles, vouchers and batches stay with it untouched. Refused for a promotion that has been redeemed, which is archived instead. The second delete, on a promotion already in the trash, deletes it for good — only then do its parts go and `promotion.deleted` fire. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/promotions/{id}
```

** Returns one promotion by its id, a promotion in the trash included. `effective_state` and the summary texts are the stored values; use the state operation for what the clock makes of it now. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/promotions/promotions/{id}
```

** Changes the fields the body names. A promotion in the trash is refused with 409 `in_trash`, and pausing a draft with 409 `conflict`. A new code or group is refused as on create. Changing a running total or a trash field is refused with 400 `read_only_field`; sending back the stored value is accepted. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| audience_channels | any | Who it is for, by channel: a list of channel codes, one of which the cart must arrive through. Empty is every channel. Checked before the conditions, like a question that must hold. |  |
| audience_roles | any | Who it is for, by role: a list of role keys, one of which the buying contact must carry. Empty is every role. |  |
| audience_segments | any | Who it is for, by segment: a list of segment codes, one of which the buying organisation must be in — asked of customers, and never held when customers cannot say. Empty is everybody. |  |
| budget_discount | number | The most this promotion may give away in total. Reaching it stops the promotion rather than refusing the cart. |  |
| budget_redemptions | integer | The most times it may be redeemed in total. |  |
| campaign_ref | string | The campaign this promotion belongs to — the id of a campaign in the campaigns app, written when that app claims the promotion (`PUT { campaign_ref }`, null releases it). Filterable, so the campaigns calendar finds a campaign's promotions. Nothing in an evaluation reads it; `redemption.committed` carries it for attribution. |  |
| channel_id | string | The sales channel this promotion is limited to. Empty applies in every channel. |  |
| code | string | The short identifier a merchant recognises the promotion by. Unique per tenant. |  |
| condition_match | string | How the outermost conditions are held together when they are a flat list: `all` or `any`. |  |
| currency | string | The currency this promotion is stated in. A cart in another currency skips it rather than inventing an exchange rate. Empty applies in every currency. |  |
| deleted_at | string | When the promotion was moved to the trash. Empty for a promotion that is not in it. A trashed promotion applies nowhere and keeps its code reserved. |  |
| deleted_by | string | Who moved it to the trash, as the platform named them — an email, or `system`. |  |
| deleted_by_id | string | The platform subject of whoever moved it to the trash. Kept apart from the name so the history can be pseudonymised. |  |
| description | string | What the promotion is for, in the merchant own words. |  |
| ends_at | string | When it stops. Empty means it runs until somebody stops it. |  |
| exclusive | boolean | When true, this promotion applying ends the whole evaluation across every group — the "cannot be combined with anything" printed on a voucher. |  |
| group_id | string | The stacking group this promotion is weighed in. A promotion in no group follows the tenant default. |  |
| label_id | string | The label from the products app's label library (the id of a `badges` row there) the promotion puts on its products while it is scheduled or running, with its own window. Empty (null or an empty string) puts none. Only an offer every shopper can get is labelled: one that needs a code, names a channel, segment, role or market, or asks about the buyer is not. |  |
| labels | any | Display text per locale, e.g. `{"de": "Sommeraktion", "en": "Summer sale"}`. What a storefront shows; `name` is what a merchant searches by. |  |
| limit_per_contact | integer | How often one person may redeem it. |  |
| limit_per_organization | integer | How often one company may redeem it. In B2B this is usually what a merchant means by "once per customer". |  |
| metadata | any | Free-form JSON a caller may keep on the row. Nothing here reads it. |  |
| name | string | What the promotion is called. |  |
| priority | integer | Higher goes first. The order decides the money as soon as two effects touch the same amount, and a tie is settled by creation time so one cart never produces two different bills. |  |
| product_ids | any | The same, by product id. |  |
| product_skus | any | The products this promotion is about, by SKU, beside those its effects select. What it marks with its label and the product attribute — also when it takes nothing off because the price comes from a dated price list. |  |
| product_sync | any | What was last applied to products: the label and window, the products resolved and the ones that named nothing, whether the attribute is set and on which products (`attribute_products`), an attribute products lacks (`attribute_missing`), why the promotion marks nothing (`withheld`: `code`, `audience`, `market`, `buyer_condition`), the products out of stock, `state` (`synced`, `pending` while a large set is still being written, or `failed`) and the error. Written by this app on every write and by the quarter-hourly sweep; never by a caller. |  |
| purge_at | string | When the daily purge deletes it for good: the moment it was trashed plus the tenant trash retention. |  |
| purge_blocked_reason | string | Why the purge could not delete it for good. Empty unless a purge tried and was refused; cleared on restore. |  |
| reach | string | How a buyer arrives at it: `automatic` applies on its own, `code` applies only to a buyer who entered one of its vouchers. |  |
| recurrence_days | any | Days of the month it runs on: numbers from 1 to 31, or the word `last`. A day a month does not have simply does not occur that month. |  |
| recurrence_from | string | Time of day it starts, as HH:MM. A range that crosses midnight is honoured as one range. |  |
| recurrence_kind | string | Whether it recurs inside its window, and how: `none`, `weekdays` or `days_of_month`. Never both shapes at once. |  |
| recurrence_until | string | Time of day it stops, as HH:MM. |  |
| recurrence_weekdays | any | Day numbers from 1 (Monday) to 7 (Sunday) the promotion runs on. |  |
| return_behaviour | string | What a return does to this promotion discounts: `reverse_proportionally` gives back what the returned lines carried, `reevaluate` decides again on the goods that were kept. Empty follows the tenant default. |  |
| search_best_combination | boolean | When true, this promotion is searched against the others that asked for it, and the order giving the buyer most is used. Bounded by a tenant setting; beyond it the stated order is used and the answer says so. |  |
| starts_at | string | When the promotion becomes live. Empty means it is live as soon as it is active. |  |
| status | string | What the merchant set: `draft`, `active`, `paused` or `archived`. What the promotion IS right now also depends on the clock — read `effective_state`. |  |
| tags | any | Free labels a merchant groups promotions by. Carried onto every fact this app publishes. |  |
| template | string | Which template the Cockpit wizard started the promotion from. A record of where it began; nothing reads it. |  |
| timezone | string | The IANA timezone the window and the recurrence are read in. Empty follows the market, then the tenant setting — a merchant means their own midnight. |  |
| trash_batch | string | One id per trash action, shared by everything that went in with it. Restoring brings back exactly that batch. |  |
| while_in_stock | boolean | "Solange Vorrat reicht": a product inventories reports with nothing available loses the label and the attribute and is not discounted by this promotion until stock returns. |  |


```http request
GET https://api.revenexx.com/v1/promotions/promotions/{id}/conditions
```

** The rows of the condition list, built into the tree the engine evaluates, with the depth it reaches. What an editor renders and what a reader checks an offer against. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
POST https://api.revenexx.com/v1/promotions/promotions/{id}/conditions/check
```

** An empty group holds for nothing or for everything, so whichever a merchant meant, one of the two silently ruins the promotion. This finds those, and a tree deeper than the tenant allows, before a shopper does. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
POST https://api.revenexx.com/v1/promotions/promotions/{id}/copy
```

** A draft with everything the promotion says about itself, under a new code, plus the parts asked for: `conditions` (the whole tree) and `effects`. Vouchers, redemptions and the budget used are never copied — they are what happened to the original. Answers the new promotion with `copied` counting what came along. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| code | string | The code of the copy. Unique per tenant, including the trash. |  |
| parts | array | What comes along. Omitted means both. |  |


```http request
POST https://api.revenexx.com/v1/promotions/promotions/{id}/end
```

** Sets the end of a running, scheduled or paused promotion — now, or at a later date — and nothing else, so its redemptions stay as they are. Holds open carts carry keep counting, unless `honour_reservations` is false and it ends now: then they are given back as expired. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| at | string | When it ends, for `when: at`. Not in the past. |  |
| honour_reservations | boolean | Whether holds open carts carry may still be committed (default true). |  |
| when | string | Now (default) or at the date in `at`. |  |


```http request
GET https://api.revenexx.com/v1/promotions/promotions/{id}/overlaps
```

** Running or scheduled promotions whose window overlaps this one, that act on the same kind of amount (goods or shipping) and share a market — a promotion in no market is in every one. Each says when and where they meet, and how they combine by exclusivity and priority. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/promotions/{id}/overview
```

** Two panels of German sentences for the Cockpit record: `effect` (the sentence, every effect, the goods, whether it combines) and `runtime` (state against release, time left, budget used, a forecast of when the budget runs out at the current pace, and how many carts hold it now). `usage` carries the discount budget, the redemption ceiling and the runtime as rows of label and value with the share gone, worded in the caller language (Accept-Language; German unless English is asked for), the carts holding it as a `footer` row. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
POST https://api.revenexx.com/v1/promotions/promotions/{id}/restore
```

** Clears the trash marks on the promotion. Its conditions, effects, bundles, vouchers and batches were never touched, so they come back with it, and it applies again exactly as it did before — in the state it was in. The same right as deleting. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/promotions/{id}/state
```

** Two facts, never one: the state a merchant set, and what the clock has made of it. A surface showing only the first tells a merchant their finished campaign is still running. Also reports whether any buyer can reach it, and what is left of its budget. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/promotions/{id}/timeline
```

** Redemptions committed per day, and of those the ones later taken back (a cancellation or a return) on the day they were taken back, in the promotion time zone (Europe/Berlin when it names none) — from the first such day to the last with every day between, at most the latest 60 days. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/promotions/sales/promotions
```

** For the Sales Portal and the Sales Companion: the released promotions running now or starting later, running first (the one ending soonest on top), then the coming ones (the next first), the whole list in one answer. Each with its title, window, state, what it gives and what it asks in words (`lang` or Accept-Language, de unless en), the segments, roles and channels it is limited to, its markets, and whether it needs a code — with a code meant to be passed on when there is one (not from a batch, not issued or held for a buyer, needing no reservation). Never a budget, a counter, a result, the description, a draft, a paused, ended or archived promotion, or one whose budget is used up. With `organization_id`: only the promotions that customer fits and has not used, with a code issued to it, if any; an organization outside a sales user's data scope fits none. A SALES USER (a caller the Sales Portal or the Sales Companion asserts) needs revenexx.promotions.read. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| state | string | `running`, `scheduled`, or both comma-separated (default both). |  |
| organization_id | string | Only the promotions this customer fits and has not used. |  |
| lang | string | Language of the texts; Accept-Language otherwise. |  |


```http request
GET https://api.revenexx.com/v1/promotions/sales/promotions/{id}/customers
```

** The organizations in the caller's data scope (for revenexx.promotions.read) that fit a running or coming promotion and have not used it. Fits: the segments, figures (revenue, order count, first order) and loyalty tiers the promotion asks about hold for the organization; what only the order decides — the cart, the market, the channel, the role of the contact who orders — counts as still possible and is named in `decided_at_order`. Used: a committed redemption, or a hold still live. An organization whose figures customers or loyalty could not tell is counted in `undetermined`, never listed. At most 500 organizations are judged; `complete` is false when the scope held more. A code issued to the organization comes along. A promotion a sales user may not see (draft, paused, ended, archived, budget used up, in the trash) is a 404. A SALES USER needs revenexx.promotions.read. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| lang | string | Language of the texts; Accept-Language otherwise. |  |


```http request
GET https://api.revenexx.com/v1/promotions/summary
```

** For the Cockpit's marketing start page „Was steht an?“: the promotions running now (with how many are scheduled and how many ended this month) and this month's revenue of orders with a promotion, each order once, as KPIs; drafts meant to run by the end of the window but not released, and running promotions whose discount budget is used up or nearly so, as things that need attention; released promotions starting or ending inside the window as upcoming. Plain strings in the language of `lang` or Accept-Language (de unless en). Days are read in each promotion's time zone, Berlin when it names none. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| lang | string | Language of the texts; Accept-Language otherwise. |  |
| from | string | Start of the start page's window; today when left out. |  |
| to | string | End of the start page's window; 14 days after `from` when left out. |  |

