# ClassificationsDelivery Service


```http request
POST https://api.revenexx.com/v1/classifications/deliver
```

** Up to 200 products into one target (`target: null` = the tenant's default, the settings `delivery_system` and `delivery_release`). Per product, in the order asked: rule 1 `exact` — it carries a class in exactly that system and release; rules 2 and 3 `derived` — a class of the same system in another release, or of another system, translated (`via: own_mapping`, the tenant's own mappings, which come first; `via: official`, the standard's mapping table between the two releases, read from the classification service); rule 4 `gap` — nothing translates, `class` is null. A code that maps to several is delivered only where the standard marks its primary successor, or the tenant's own mappings leave one target (one, or one `exact` among several); nothing is guessed. `from` names the classification it was derived from. With `features: true`, the product's values of the classification attributes of the source system: `value` is the select code (a list for several), the amount, `{min,max}`, true/false or the text; `unit` the unit code; each feature and select value translated where a mapping gives it, else that feature is a `gap` with no value. A value the products app kept as free text or of the wrong kind is a gap. `name` and `value_name` are in the language of `locale`. With no target and no default, every product is a gap and `target` is null. Reads only, as the caller. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| features | boolean | Deliver the features and values too (default false). |  |
| locale | string | The language of the names. |  |
| product_ids | array |  |  |
| target | object | The system and release to deliver in; null for the tenant's default. |  |


```http request
GET https://api.revenexx.com/v1/classifications/delivery-default
```

** The system and release products are delivered in when a receiver names none (decision E42): the settings `delivery_system` and `delivery_release` of this app, null until both are set. **

