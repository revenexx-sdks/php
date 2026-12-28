# ReviewsModeration Service


```http request
POST https://api.revenexx.com/v1/reviews/reviews/publish-pending
```

** The batch approval of the review inbox ("Alle 5-Sterne freigeben"): publishes the reviews that wait for approval with exactly this rating, oldest first, at most 200 per call, leaving reviews in the trash alone. Each product's figures are recomputed once, also when the batch breaks off. A review rejected or trashed after it was read is skipped. `remaining` is true when more wait, `waiting` says how many; call again. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| rating | integer | The star rating to publish: a JSON number in the body, or a single digit as `?rating=`. |  |


```http request
POST https://api.revenexx.com/v1/reviews/reviews/{id}/publish
```

** Shows it in the shop and recomputes the product figures. Publishing a published review answers it unchanged. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| data | object | Request body |  |


```http request
POST https://api.revenexx.com/v1/reviews/reviews/{id}/reject
```

** Rejects a review and keeps the reason. A published review leaves the shop and its product figures are recomputed. A review that is already rejected is returned unchanged, with its first reason. A missing `reason` is refused with 400 `reason_required`, and a review in the trash with 409 `in_trash`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| reason | string | Why the merchant will not quote. |  |


```http request
POST https://api.revenexx.com/v1/reviews/reviews/{id}/reply
```

** Sets the public answer of the merchant on a review, replacing any earlier one. An empty or missing `reply` removes the answer. The state of the review stays as it is. A rejected review is refused with 409 `review_rejected`, one in the trash with 409 `in_trash`, and a reply over 5000 characters with 400 `too_long`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| reply | string | Empty or null removes the answer. |  |


```http request
GET https://api.revenexx.com/v1/reviews/summary
```

** For the Cockpit's marketing start page „Was steht an?“: reviews waiting for moderation (outside the trash, with how long the oldest waits) and the average stars over every published review of every market as KPIs; waiting reviews (a warning once the oldest waits over seven days) and published one- and two-star reviews of the last 30 days without an answer as something that needs attention. Reads only; not cut by market. Plain strings in the language of `lang` or Accept-Language (de unless en). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| lang | string | Language of the texts; Accept-Language otherwise. |  |
| from | string | Start of the start page's window; not used. |  |
| to | string | End of the start page's window; not used. |  |

