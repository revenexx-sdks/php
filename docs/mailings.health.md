# MailingsHealth Service


```http request
GET https://api.revenexx.com/v1/mailings/health
```

** Sent, delivered, bounced, complained and unsubscribed over the mailings of the last 30 days, the rates, and `alert` when the complaint rate passes the setting. `bars` are the three rates as bar-list rows in the language of Accept-Language, with the counts behind them and the alert sentence on the complaint row. **


```http request
GET https://api.revenexx.com/v1/mailings/summary
```

** For the Cockpit's marketing start page „Was steht an?“: mails sent this month (tenant time zone) as a KPI with how many are scheduled; the complaint alert of the sending health and mails that failed in the last 14 days as things that need attention; the scheduled mails whose send time lies in the window `from`…`to` (today … today + 14 days by default), dated in the tenant time zone, and mails being sent or prepared now as `ongoing`. Plain strings in the language of `lang` or Accept-Language (de unless en). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| lang | string | Language of the texts; Accept-Language otherwise. |  |
| from | string | First day of the window (tenant time zone); today when absent. |  |
| to | string | Last day of the window; 14 days after `from` when absent. |  |

