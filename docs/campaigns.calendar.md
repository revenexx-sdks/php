# CampaignsCalendar Service


```http request
GET https://api.revenexx.com/v1/campaigns/calendar
```

** Campaign windows and due tasks from this app; mail send times, promotion windows, automation live periods and page publish dates read from their own apps on every call. Mails, promotions and automations of no campaign appear too unless `scope=campaigns` or a filter is set. With a filter (campaign, status, owner, market, `scope=campaigns`) every campaign it keeps is asked for its items whatever its window — the range applies to the items; campaign bars still show only the campaigns whose window touches the range. Every item names its `lane`; a promotion without an end and a live automation without an end are `ongoing`. A campaign still in draft inside its window carries `warning: start_missed`; two mails to one audience on one day are a `same_audience_same_day` warning. `sources` says which app answered. A SALES USER (a caller the Sales Portal or the Sales Companion asserts, holding revenexx.campaigns.calendar.read) reads what goes out only: campaigns, mails, promotions, automations and pages, without drafts, cancelled or failed mails, tasks, assignees, audience ids and warnings. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| from | string | Start of the range, a date or a time. Required. |  |
| to | string | End of the range; a bare date means the whole day. At most 400 days after from. |  |
| type | string | Comma-separated kinds: campaign, mailing, promotion, journey, page, task. |  |
| market | string | Only campaigns in this market, or in no market. |  |
| status | string | Only campaigns with this status. |  |
| owner_id | string | Only campaigns of this owner. |  |
| campaign_id | string | Only this campaign. |  |
| scope | string | `all` (default) adds mails, promotions and automations of no campaign; `campaigns` shows campaign activity only. A campaign, status, owner or market filter implies `campaigns`. |  |

