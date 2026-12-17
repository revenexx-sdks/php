# NewsAudiences Service


```http request
GET https://api.revenexx.com/v1/news/audiences/preview
```

** How many each entry of a draft's audience reaches, counted by the app that knows it (customers, audiences, sales users). An entry whose app cannot be asked is marked `counted: false`. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| announcement_id | string | The draft whose audience is counted. |  |

