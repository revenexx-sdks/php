# MailingsVocabularies Service


```http request
GET https://api.revenexx.com/v1/mailings/vocabularies
```

** Lists the closed lists this app enforces, such as mailing states, folders and recipient outcomes. The values are not included; read one list by name for them. **


```http request
GET https://api.revenexx.com/v1/mailings/vocabularies/{name}
```

** Returns one list with its values in display order, each with its stored key, a title and a tone. An unknown name answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** e.g. outcomes |  |

