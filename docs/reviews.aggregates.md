# ReviewsAggregates Service


```http request
GET https://api.revenexx.com/v1/reviews/aggregates
```

** With `product_ids` (comma-separated, at most 200): one entry per product, zero for a product nobody reviewed. Without: the stored figures, paged, most reviewed first. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| product_ids | string | Comma-separated product ids. |  |
| market | string | A market code; default `*`, all markets together. |  |
| product_id | string | Without product_ids: one product. |  |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |


```http request
POST https://api.revenexx.com/v1/reviews/aggregates/rebuild
```

** For the named products, or for every product with reviews or figures (up to 1000 per call). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| product_ids | array |  |  |


```http request
GET https://api.revenexx.com/v1/reviews/reviews/{id}/stars
```

** The figures of the review's product across all markets as plain numbers: the count of published reviews, their average, how many come from a confirmed purchase, and their spread over the stars, five down to one, each with its count and share; the entry of the review's own stars is marked `mine`. A product with no published review answers zero figures and an empty `distribution`. The answer carries no wording or styling: a screen words and draws it. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |

