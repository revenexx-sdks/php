# VisitsVoice Service


```http request
POST https://api.revenexx.com/v1/visits/voice-notes
```

** The visit's owner sends their own spoken summary (base64 audio). The platform's AI service turns it into text, which fills the report draft; fields a model filled are marked. The audio is never stored; the text is gone once the report is submitted. Off unless the tenant switched voice notes on. **

### Parameters

| Field Name | Type | Description | Default |
| --- | --- | --- | --- |
| audio | string | The recording, base64. |  |
| language | string | e.g. de. |  |
| mime_type | string | e.g. audio/m4a. |  |
| visit_id | string | The visit. |  |

