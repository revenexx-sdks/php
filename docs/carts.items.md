# CartsItems Service


```http request
GET https://api.revenexx.com/v1/carts/{cart_id}/items
```

** The array is still called 'items'; the response also carries 'page' and 'filter' like every other list, and an unknown cart_id answers 404 instead of an empty page. A cart with more lines than the page size is not silently truncated — 'page.hasMore' says so. Lines come back in position order unless 'order' says otherwise. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| cart_id | string | **Required** The cart the line belongs to, by its id. An id no cart in this tenant has answers 404 rather than an empty list, so a wrong cart is never mistaken for an empty one. |  |
| id | string | One line, in list form. |  |
| type | string | Product lines, configured lines or custom lines. |  |
| product_id | string | Lines for one catalogue product. |  |
| sku | string | Exact article number — the join every ERP integration makes. Not a search: no prefix, no wildcard. |  |
| name | string | Exact line name. Not a search. |  |
| quantity | number | Exact quantity — equality, so it matches a line of exactly this many, never 'at least'. |  |
| unit | string | Lines counted in one unit ('pcs', 'm'). |  |
| unit_price | number | Exact unit price — the lines still sitting at one particular number after a repricing run. |  |
| tax_rate | number | Lines at one VAT rate. |  |
| line_total | number | Exact line total. Equality only — there is no range form, so this finds `0` and little else. |  |
| position | integer | The line at one position. |  |
| created_at | string | Exact instant, not a range. |  |
| updated_at | string | Exact instant, not a range. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. A bare column sorts ascending. Anything else is refused with 400. |  |
| session_key | string | For a call acting for a contact: the session key of a cart owned by no contact — a guest's, or a punchout visit's pSid. Such a cart answers 404 to a buyer who does not present its key. A contact's cart is never reached by a key. Ignored on a call acting for no contact. |  |


```http request
POST https://api.revenexx.com/v1/carts/{cart_id}/items
```

** Adds one line to an ACTIVE cart — the add-to-basket call. `name` or `sku` is required (a line sent with only a SKU takes the SKU as its name, so a line always has something to show) and `quantity` must be greater than zero; everything else defaults. The line is priced in the CART's currency and stores none of its own, so a `currency` in the payload may only repeat the cart's — a different one is a 409. The one thing that surprises a caller: a plain product line with the same product/sku AND the same `unit_price` as a line already in the cart does not open a second row — its quantity is added to that line, and the 201 names a row that already existed. Price is part of that identity on purpose, so a changed price never averages into an old line. A configured or custom line always stands alone. The cart's `item_count` (the sum of QUANTITIES) and `subtotal` are recomputed before the answer, and `max_items_per_cart` / `max_quantity_per_line` are checked on the RESULT of the merge (422), so ten calls of one piece cannot walk past a limit one call of ten would hit. A BUYER'S APP (the gateway says so in `X-Revenexx-Client`) sends an article and a quantity: number, name, price and tax rate are asked of the products and prices apps, whatever the payload says, and the quantity is added to the article's line at any price, the whole line then costing what the new quantity costs. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| cart_id | string | **Required** The cart the line belongs to, by its id. An id no cart in this tenant has answers 404 rather than an empty list, so a wrong cart is never mistaken for an empty one. |  |
| session_key | string | For a call acting for a contact: the session key of a cart owned by no contact — a guest's, or a punchout visit's pSid. Such a cart answers 404 to a buyer who does not present its key. A contact's cart is never reached by a key. Ignored on a call acting for no contact. |  |
| configuration | object | What was configured on this line, in the configurator's own vocabulary — this app stores it and reads nothing out of it. Its mere PRESENCE is behaviour: a line that carries a configuration never merges with another, because two differently configured units of the same article are not one line. Keys are the configurator's; the example is one shape, not the shape. |  |
| currency | string | Optional, and it cannot change anything: a line is read in its CART's currency and stores none of its own. Sending the cart's code (or nothing) is accepted — which is what makes an exported line re-importable — and sending a different one answers 409 `currency_mismatch` rather than being converted or quietly stored. |  |
| metadata | object | Free-form data the storefront hangs on the line. Stored and returned verbatim; no key in here is read by this app. |  |
| name | string | What the line reads as on the cart page. Falls back to 'sku' when omitted, so a line always has something to show. From a buyer's app it is ignored: the line gets the catalogue's name. |  |
| position | integer | Sort order within the cart, ascending. Default 0 when adding a line; in a bulk replace the payload order fills it in. From a buyer's app a new line always stands at a place of its own: at the one it names while that is free, else behind the others. |  |
| product_id | string | The catalogue product, when the line comes from one. Part of the merge identity: same product, same price, one line. From a buyer's app it names the article, and a `sku` beside it is not read. |  |
| quantity | number | How much of it — default 1. Fractional is legal (2.5 m of cable); zero and negative are not. On a plain product line that merges into an existing one, this is ADDED to what is already there, and max_quantity_per_line is checked on the result. |  |
| sku | string | The article number, exactly as the merchant knows it. Free text from the shop's own software, and part of the merge identity together with product_id and unit_price. From a buyer's app it is looked up in the catalogue when no product_id is sent. The example only shows the shape of a real article number; nothing here enforces one. |  |
| snapshot | object | The product as the buyer was shown it when this line was added — the cart's own copy, so it stays honest when the catalogue moves underneath it. Free-form apart from the price and the note of an agreed one: conversion reads `unit_price` (or `price` as a fallback) and nothing else. A snapshot without a readable price leaves the line alone in both price modes, which is deliberate — a missing snapshot must never be read as "free". |  |
| tax_rate | number | VAT percent for this line, as a number (19 means 19 %). Stored for the order to use — no total in this app includes tax. From a buyer's app it is ignored, like `unit_price`. |  |
| type | string | Line type (default 'product'). Plain product lines merge by product+price; configurations always stand alone. A buyer's app can only send 'product' (422 `article_required`). |  |
| unit | string | The unit the quantity is counted in. Display and ERP hand-over only — this app converts nothing. |  |
| unit_price | number | Net price of one unit — line_total is always derived from it, never sent. Part of the merge identity: the same article at a different price opens a new line rather than averaging into the old one. From a buyer's app it is ignored: the line gets the price the prices app answers for the buyer. |  |


```http request
PUT https://api.revenexx.com/v1/carts/{cart_id}/items
```

** Set semantics: the payload IS the cart. Every existing line is dropped and the payload is written in its place, so a line left out of the array is a line removed — this is the storefront sync, not a bulk add, and carts.items.create is what adds. Lines are numbered by their place in the array unless they carry their own `position`, and nothing merges: two identical lines in one payload stay two rows. The limits are checked against the payload BEFORE a single existing line is destroyed, so a sync refused with 422 leaves the cart exactly as it was. The cart must be active, and its totals are recomputed before the answer. The note that an operator agreed a price stays with its article. For a BUYER'S APP every line is an article and a quantity, priced as on carts.items.create at its own quantity, and one article without a price refuses the whole list. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| cart_id | string | **Required** The cart the line belongs to, by its id. An id no cart in this tenant has answers 404 rather than an empty list, so a wrong cart is never mistaken for an empty one. |  |
| session_key | string | For a call acting for a contact: the session key of a cart owned by no contact — a guest's, or a punchout visit's pSid. Such a cart answers 404 to a buyer who does not present its key. A contact's cart is never reached by a key. Ignored on a call acting for no contact. |  |
| items | array | The complete new item set (set semantics). |  |


```http request
POST https://api.revenexx.com/v1/carts/{cart_id}/items/priced
```

** The operator's add-to-basket. The caller names an article and a quantity; the line is written with the article's name and SKU from the products catalogue and the price the prices app resolves for THIS cart's buyer — contact, organization, currency and market (the request's market, else the cart's own) — so a cart filled in a customer's name carries the prices that customer sees in the shop. This app computes no price: it asks, exactly as a storefront asks before it adds. An agreed price may be stated as `unit_price`; the snapshot then keeps the resolved price beside it, and notes what was agreed for how many (`agreed_price`, `agreed_quantity`), so that a buyer's app and carts.reprice let it stand. From there the line goes the way every add goes — an identical product line at the same price folds into the existing one, the line limits apply and the totals are recomputed. It fails closed: an article prices cannot price for this buyer answers 422 `no_price` unless an agreed price was sent, and a tax rate that cannot be resolved is a refusal, never a line at 0 %. A request acting for a contact is refused with 403. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| cart_id | string | **Required** The cart the line belongs to, by its id. An id no cart in this tenant has answers 404 rather than an empty list, so a wrong cart is never mistaken for an empty one. |  |
| session_key | string | For a call acting for a contact: the session key of a cart owned by no contact — a guest's, or a punchout visit's pSid. Such a cart answers 404 to a buyer who does not present its key. A contact's cart is never reached by a key. Ignored on a call acting for no contact. |  |
| product_id | string | The catalogue product. Send this or `sku`. |  |
| quantity | number | How much of it — default 1. It is also the quantity the price is resolved for, so a tier price applies. |  |
| sku | string | The article number, when no product id is at hand. Resolved against the products catalogue. |  |
| tax_rate | number | VAT percent, read only for an article the prices app has no price for, together with `unit_price`. A rate prices answers always wins. |  |
| unit_price | number | An agreed net unit price that overrides the resolved one. Omit it and the line carries the price the customer would see in the shop. The snapshot keeps both. |  |


```http request
DELETE https://api.revenexx.com/v1/carts/{cart_id}/items/{id}
```

** Removes one line from an ACTIVE cart and recomputes the owning cart's `item_count` and `subtotal` before answering. This is how a quantity reaches zero: `quantity` is constrained to be greater than zero, so "none of it" is a DELETE and never an update to 0. The cart in the path is part of the address — a line belonging to a different cart answers 404 and is left where it is. Deleting the last line leaves an empty cart, not a deleted one; the cart itself goes through carts.delete, which takes every line with it in one call. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| cart_id | string | **Required** The cart the line belongs to, by its id. An id no cart in this tenant has answers 404 rather than an empty list, so a wrong cart is never mistaken for an empty one. |  |
| id | string | **Required** The line, by its id. The cart in the path is checked too: a line that belongs to a different cart answers 404, so an id guessed from another cart never resolves here. |  |
| session_key | string | For a call acting for a contact: the session key of a cart owned by no contact — a guest's, or a punchout visit's pSid. Such a cart answers 404 to a buyer who does not present its key. A contact's cart is never reached by a key. Ignored on a call acting for no contact. |  |


```http request
GET https://api.revenexx.com/v1/carts/{cart_id}/items/{id}
```

** One line, addressed through the cart that owns it. Both ids are checked, not just the line's: a line that exists but belongs to a different cart answers 404 rather than the row, so an id copied out of another cart never resolves here and a caller can trust that what came back is a line of the cart they asked about. The line carries both of its prices — the working `unit_price`, which a resync or a repricing job may have moved, and the `snapshot` the buyer was shown when the line was added — and its own `line_total`, which is never what a payload claimed. To read a whole cart's lines, list them: this route is for one known line. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| cart_id | string | **Required** The cart the line belongs to, by its id. An id no cart in this tenant has answers 404 rather than an empty list, so a wrong cart is never mistaken for an empty one. |  |
| id | string | **Required** The line, by its id. The cart in the path is checked too: a line that belongs to a different cart answers 404, so an id guessed from another cart never resolves here. |  |
| session_key | string | For a call acting for a contact: the session key of a cart owned by no contact — a guest's, or a punchout visit's pSid. Such a cart answers 404 to a buyer who does not present its key. A contact's cart is never reached by a key. Ignored on a call acting for no contact. |  |


```http request
PUT https://api.revenexx.com/v1/carts/{cart_id}/items/{id}
```

** Changes one line of an ACTIVE cart — the quantity stepper on the cart page. The fields sent are merged onto the stored line and the whole line is validated again, so `quantity` must still be greater than zero and `type` still one of the three. `line_total` is not settable: it is recomputed as quantity × unit_price, and the cart's `item_count` and `subtotal` follow before the answer. What it will NOT do is merge — only carts.items.create folds one line into another, so giving this line the same product and price as a sibling leaves two rows standing, and the next add joins whichever it matches. `max_quantity_per_line` is enforced on the result (422). A quantity of zero is not the way to remove a line; the delete is. For a BUYER'S APP the line is priced anew at its quantity, as on carts.items.create. A custom or configured line the shop wrote keeps the price it holds, and the app may change its quantity, position and metadata. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| cart_id | string | **Required** The cart the line belongs to, by its id. An id no cart in this tenant has answers 404 rather than an empty list, so a wrong cart is never mistaken for an empty one. |  |
| id | string | **Required** The line, by its id. The cart in the path is checked too: a line that belongs to a different cart answers 404, so an id guessed from another cart never resolves here. |  |
| session_key | string | For a call acting for a contact: the session key of a cart owned by no contact — a guest's, or a punchout visit's pSid. Such a cart answers 404 to a buyer who does not present its key. A contact's cart is never reached by a key. Ignored on a call acting for no contact. |  |
| configuration | object | What was configured on this line, in the configurator's own vocabulary — this app stores it and reads nothing out of it. Its mere PRESENCE is behaviour: a line that carries a configuration never merges with another, because two differently configured units of the same article are not one line. Keys are the configurator's; the example is one shape, not the shape. |  |
| currency | string | Optional, and it cannot change anything: a line is read in its CART's currency and stores none of its own. Sending the cart's code (or nothing) is accepted — which is what makes an exported line re-importable — and sending a different one answers 409 `currency_mismatch` rather than being converted or quietly stored. |  |
| metadata | object | Free-form data the storefront hangs on the line. Stored and returned verbatim; no key in here is read by this app. |  |
| name | string | What the line reads as on the cart page. Falls back to 'sku' when omitted, so a line always has something to show. From a buyer's app it is ignored: the line gets the catalogue's name. |  |
| position | integer | Sort order within the cart, ascending. Default 0 when adding a line; in a bulk replace the payload order fills it in. From a buyer's app a new line always stands at a place of its own: at the one it names while that is free, else behind the others. |  |
| product_id | string | The catalogue product, when the line comes from one. Part of the merge identity: same product, same price, one line. From a buyer's app it names the article, and a `sku` beside it is not read. |  |
| quantity | number | How much of it — default 1. Fractional is legal (2.5 m of cable); zero and negative are not. On a plain product line that merges into an existing one, this is ADDED to what is already there, and max_quantity_per_line is checked on the result. |  |
| sku | string | The article number, exactly as the merchant knows it. Free text from the shop's own software, and part of the merge identity together with product_id and unit_price. From a buyer's app it is looked up in the catalogue when no product_id is sent. The example only shows the shape of a real article number; nothing here enforces one. |  |
| snapshot | object | The product as the buyer was shown it when this line was added — the cart's own copy, so it stays honest when the catalogue moves underneath it. Free-form apart from the price and the note of an agreed one: conversion reads `unit_price` (or `price` as a fallback) and nothing else. A snapshot without a readable price leaves the line alone in both price modes, which is deliberate — a missing snapshot must never be read as "free". |  |
| tax_rate | number | VAT percent for this line, as a number (19 means 19 %). Stored for the order to use — no total in this app includes tax. From a buyer's app it is ignored, like `unit_price`. |  |
| type | string | Line type (default 'product'). Plain product lines merge by product+price; configurations always stand alone. A buyer's app can only send 'product' (422 `article_required`). |  |
| unit | string | The unit the quantity is counted in. Display and ERP hand-over only — this app converts nothing. |  |
| unit_price | number | Net price of one unit — line_total is always derived from it, never sent. Part of the merge identity: the same article at a different price opens a new line rather than averaging into the old one. From a buyer's app it is ignored: the line gets the price the prices app answers for the buyer. |  |

