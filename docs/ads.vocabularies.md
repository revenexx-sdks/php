# AdsVocabularies Service


```http request
GET https://api.revenexx.com/v1/ads/vocabularies
```

** Lists the closed value sets this app uses, such as platforms and conversion states, with their titles in English and German. Read one by name for its values. **


```http request
GET https://api.revenexx.com/v1/ads/vocabularies/{name}
```

** Returns every value of one set with its title in English and German, a tone and whether the value is final. An unknown name answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** e.g. conversion-states |  |

