# LoyaltyVocabularies Service


```http request
GET https://api.revenexx.com/v1/loyalty/vocabularies
```

** Lists the closed value sets of this app, such as programme kinds and agreement states, with their names and titles. Read one by name for its values. **


```http request
GET https://api.revenexx.com/v1/loyalty/vocabularies/{name}
```

** Returns one value set: every value with its title, description, tone and whether it is final. An unknown name answers 404. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| name | string | **Required** e.g. agreement-states |  |

