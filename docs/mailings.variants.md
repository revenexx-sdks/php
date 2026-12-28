# MailingsVariants Service


```http request
GET https://api.revenexx.com/v1/mailings/variants
```

** Filter `?mailing_id=` for the variants of one mailing. Each row carries its share, the content it overrides, whether it won and its figures. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| limit | integer | Page size (default 50, max 200). |  |
| offset | integer | Row offset for pagination (default 0). |  |
| order | string | Sort by one column: 'column' | 'column.asc' | 'column.desc'. |  |
| id | string | Keep only rows whose `id` equals this. |  |
| mailing_id | string | Keep only rows whose `mailing_id` equals this. |  |
| is_winner | string | Keep only rows whose `is_winner` equals this. |  |


```http request
POST https://api.revenexx.com/v1/mailings/variants
```

** A mailing with two to five variants is an A/B test. A variant overrides the subject, the preview text or the template and takes the rest from the mailing. Only while the mailing is a draft (or cancelled or failed with nobody reached). **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| label | string | What the variant is called, e.g. A. Empty on create: the next free letter. |  |
| mailing_id | string | The mailing this row belongs to. |  |
| position | integer | Its place among the variants; on a tie the first wins. |  |
| preview_text | string | Its preview text. Empty: the mailing preview text. |  |
| share | integer | Percent of the audience that receives this variant, 1 to 100; all variants together at most 100. Omitted on create: the mailing `ab_test_share` (20 by default), or what is left. |  |
| subject | string | Its subject line. Empty: the mailing subject. |  |
| template_key | string | Its marketing template. Empty: the mailing template. |  |


```http request
DELETE https://api.revenexx.com/v1/mailings/variants/{id}
```

** Only while the mailing is open. A mailing left with one variant does not pass the checklist; with none it is a mailing without a test. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
GET https://api.revenexx.com/v1/mailings/variants/{id}
```

** Returns one A/B variant with its share, the content it overrides, whether it won and its figures. An empty override means the variant takes that value from the mailing. An unknown id answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |


```http request
PUT https://api.revenexx.com/v1/mailings/variants/{id}
```

** One field or the whole row as read back: id, mailing_id, figures and timestamps are ignored. Only while the mailing is open. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| label | string | What the variant is called, e.g. A. Empty on create: the next free letter. |  |
| position | integer | Its place among the variants; on a tie the first wins. |  |
| preview_text | string | Its preview text. Empty: the mailing preview text. |  |
| share | integer | Percent of the audience that receives this variant, 1 to 100; all variants together at most 100. Omitted on create: the mailing `ab_test_share` (20 by default), or what is left. |  |
| subject | string | Its subject line. Empty: the mailing subject. |  |
| template_key | string | Its marketing template. Empty: the mailing template. |  |


```http request
POST https://api.revenexx.com/v1/mailings/variants/{id}/win
```

** While the variants go out or the test waits, under any rule: the variant becomes the winner, decided by hand, and the rest of the audience receives it with the next send run. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| id | string | **Required** The row id, as it came back from the list. |  |
| data | object | Request body |  |

