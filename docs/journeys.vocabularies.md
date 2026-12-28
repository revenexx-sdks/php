# JourneysVocabularies Service


```http request
GET https://api.revenexx.com/v1/journeys/vocabularies
```

** Lists the closed lists this app enforces, such as journey statuses, triggers and step kinds. The values are not included; read one list by name for them. **


```http request
GET https://api.revenexx.com/v1/journeys/vocabularies/{name}
```

** Returns one list with its values in display order, each with its stored key, its titles and a tone. An unknown name answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** e.g. step-kinds |  |

