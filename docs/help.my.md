# HelpMy Service


```http request
GET https://api.revenexx.com/v1/help/my
```

** Everything a person needs in one call: whether the help is shown at all, the welcome, the start checklist with its state, the live articles and tours with the pages they belong to, the general contact and the form for requests. A guest has no checklist and no welcome. `visible: false` means the surface draws no help. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| surface | string | Where the help is shown. Default `shop`. |  |
| lang | string | The language, e.g. `de` or `de-DE`. A missing text answers in English, then German. |  |
| acting | string | `1` in a session a sales user opened for this buyer: no welcome. |  |


```http request
GET https://api.revenexx.com/v1/help/my/articles/{key}
```

** The text is plain: blank lines between paragraphs, `- ` before a list item. Never markup. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The article's key. |  |
| surface | string | Where the help is shown. Default `shop`. |  |
| lang | string | The language, e.g. `de` or `de-DE`. A missing text answers in English, then German. |  |


```http request
POST https://api.revenexx.com/v1/help/my/progress
```

** A guest, and a sales user showing the shop as a buyer without `counts`, store nothing and get `stored: false`. A completed tour stays completed. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| acting | boolean | A sales user opened this session for the buyer. |  |
| counts | boolean | With `acting`: let it count for the buyer. A welcome never does. |  |
| kind | string |  |  |
| ref | string | `welcome`, the tour's key or the checklist item's id. |  |
| state | string |  |  |
| step | integer | The step reached, from 1. |  |
| surface | string |  |  |


```http request
GET https://api.revenexx.com/v1/help/my/tours/{key}
```

** With a valid preview token a draft is answered too, to whoever holds the token. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| key | string | **Required** The tour's key. |  |
| surface | string | Where the help is shown. Default `shop`. |  |
| lang | string | The language, e.g. `de` or `de-DE`. A missing text answers in English, then German. |  |
| preview | string | A preview token. |  |


```http request
GET https://api.revenexx.com/v1/help/search
```

** Every word has to be found. A hit in the title comes first. From two characters, at most 20 hits, and only what the caller may read. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| surface | string | Where the help is shown. Default `shop`. |  |
| lang | string | The language, e.g. `de` or `de-DE`. A missing text answers in English, then German. |  |
| q | string | What to look for. |  |

