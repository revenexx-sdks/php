<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PipelineVocabularyValuesListVocabulary;
use Revenexx\Enums\ValueCreateVocabulary;

class PipelineVocabularyValues extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The values, switched-off ones too for Cockpit users.
     *
     * @param ?PipelineVocabularyValuesListVocabulary $vocabulary
     * @throws RevenexxException
     * @return array
     */
    public function pipelineVocabularyValuesList(?PipelineVocabularyValuesListVocabulary $vocabulary = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/vocabulary-values'
        );

        $apiQuery = [];
        if (!is_null($vocabulary)) {
            Client::appendQuery($apiQuery, 'vocabulary', $vocabulary, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Adds a value to a list.
     *
     * @param string $code
     * @param array $labels
     * @param ValueCreateVocabulary $vocabulary
     * @param ?int $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineVocabularyValuesCreate(string $code, array $labels, ValueCreateVocabulary $vocabulary, ?int $position = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pipeline/vocabulary-values'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        $apiParams['labels'] = $labels;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['vocabulary'] = $vocabulary;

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

    /**
     * Deletes a value no opportunity names; otherwise switch it off.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineVocabularyValuesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/vocabulary-values/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Changes the names, the order or the active flag. A switched-off value is no
     * longer offered.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?array $labels
     * @param ?int $position
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function pipelineVocabularyValuesUpdate(string $id, ?bool $active = null, ?array $labels = null, ?int $position = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/pipeline/vocabulary-values/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($labels)) {
            $apiParams['labels'] = $labels;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_PUT,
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
