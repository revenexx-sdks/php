<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class VisitsVoice extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The visit's owner sends their own spoken summary (base64 audio). The
     * platform's AI service turns it into text, which fills the report draft;
     * fields a model filled are marked. The audio is never stored; the text is
     * gone once the report is submitted. Off unless the tenant switched voice
     * notes on.
     *
     * @param string $audio
     * @param string $mimeType
     * @param string $visitId
     * @param string|\Revenexx\Omitted|null $language
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function visitsVoiceTranscribe(string $audio, string $mimeType, string $visitId, string|\Revenexx\Omitted|null $language = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/visits/voice-notes'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['audio'] = $audio;
        if ($language !== \Revenexx\Omitted::Value) {
            $apiParams['language'] = $language;
        }
        $apiParams['mime_type'] = $mimeType;
        $apiParams['visit_id'] = $visitId;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }
}
