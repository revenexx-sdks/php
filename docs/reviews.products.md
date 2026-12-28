# ReviewsProducts Service


```http request
GET https://api.revenexx.com/v1/reviews/products/{product_id}
```

** Returns the published reviews of a product with its count, average and star distribution, for one `market` or for all markets together. The author is named as the tenant setting `show_reviewer_name` says, and no contact or order id is returned. A product without reviews answers an empty list and zero figures. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| product_id | string | **Required** The product. |  |
| market | string | Only reviews written in this market, with its figures. Without it: all markets. |  |
| sort | string | Default newest. |  |
| limit | integer | Page size (default 10). |  |
| offset | integer | Row offset. |  |

