# NewsMessages Service


```http request
POST https://api.revenexx.com/v1/news/messages
```

** One contact or one company (a Cockpit user also one sales user), published at once without a release. A sales user needs revenexx.news.messages.send and a recipient in its scope. A message to a contact is noted in their timeline in the customers app; `outcome.timeline` says whether it was. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| attachments | array |  |  |
| audience | array |  |  |
| body | string | The text. |  |
| image_url | string | A picture, as an https address. |  |
| locale | string | The language it is written in. |  |
| notify_email | boolean | E-mail on publication. Off by default; marketing e-mail is handed to the mailings app. |  |
| notify_push | boolean | Push on publication. Off by default; a sales user needs revenexx.news.announcements.notify. |  |
| pinned_until | string |  |  |
| priority | string |  |  |
| product_ids | array | Up to six products, in order. |  |
| publish_at | string | Publish at this time instead of at once. |  |
| purpose | string | Marketing is published by Cockpit users only. Default service. |  |
| requires_ack | boolean | Ask the reader to acknowledge it. Such an announcement shows in the inbox even when its category is muted. |  |
| title | string | The headline. |  |
| translations | object | Title and text per further language. |  |
| valid_from | string |  |  |
| valid_until | string |  |  |

