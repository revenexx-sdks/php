<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class TagManagerContainer extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every container check of this tenant visible in the requested market,
     * paged. Equality filters on plain columns; jsonb columns are answered but
     * not filterable.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $containerVersionId
     * @param ?int $containerVersionNumber
     * @param ?int $policyVersionNumber
     * @param ?string $reason
     * @param ?bool $ok
     * @param ?string $checkedAt
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerContainerChecksList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $containerVersionId = null, ?int $containerVersionNumber = null, ?int $policyVersionNumber = null, ?string $reason = null, ?bool $ok = null, ?string $checkedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/container-checks'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($containerVersionId)) {
            Client::appendQuery($apiQuery, 'container_version_id', $containerVersionId, 'form', true, false);
        }
        if (!is_null($containerVersionNumber)) {
            Client::appendQuery($apiQuery, 'container_version_number', $containerVersionNumber, 'form', true, false);
        }
        if (!is_null($policyVersionNumber)) {
            Client::appendQuery($apiQuery, 'policy_version_number', $policyVersionNumber, 'form', true, false);
        }
        if (!is_null($reason)) {
            Client::appendQuery($apiQuery, 'reason', $reason, 'form', true, false);
        }
        if (!is_null($ok)) {
            Client::appendQuery($apiQuery, 'ok', $ok, 'form', true, false);
        }
        if (!is_null($checkedAt)) {
            Client::appendQuery($apiQuery, 'checked_at', $checkedAt, 'form', true, false);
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
     * One container check by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerContainerChecksGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/container-checks/{id}'
        );

        $apiQuery = [];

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
     * Every container version of this tenant visible in the requested market,
     * paged. Equality filters on plain columns; jsonb columns are answered but
     * not filterable.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?int $number
     * @param ?string $market
     * @param ?string $sha256
     * @param ?int $policyVersionNumber
     * @param ?string $policySha256
     * @param ?int $rolledBackFrom
     * @param ?string $note
     * @param ?string $publishedBy
     * @param ?string $publishedAt
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerContainerVersionsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?int $number = null, ?string $market = null, ?string $sha256 = null, ?int $policyVersionNumber = null, ?string $policySha256 = null, ?int $rolledBackFrom = null, ?string $note = null, ?string $publishedBy = null, ?string $publishedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/container-versions'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($number)) {
            Client::appendQuery($apiQuery, 'number', $number, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($sha256)) {
            Client::appendQuery($apiQuery, 'sha256', $sha256, 'form', true, false);
        }
        if (!is_null($policyVersionNumber)) {
            Client::appendQuery($apiQuery, 'policy_version_number', $policyVersionNumber, 'form', true, false);
        }
        if (!is_null($policySha256)) {
            Client::appendQuery($apiQuery, 'policy_sha256', $policySha256, 'form', true, false);
        }
        if (!is_null($rolledBackFrom)) {
            Client::appendQuery($apiQuery, 'rolled_back_from', $rolledBackFrom, 'form', true, false);
        }
        if (!is_null($note)) {
            Client::appendQuery($apiQuery, 'note', $note, 'form', true, false);
        }
        if (!is_null($publishedBy)) {
            Client::appendQuery($apiQuery, 'published_by', $publishedBy, 'form', true, false);
        }
        if (!is_null($publishedAt)) {
            Client::appendQuery($apiQuery, 'published_at', $publishedAt, 'form', true, false);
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
     * One container version by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerContainerVersionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/container-versions/{id}'
        );

        $apiQuery = [];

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
     * Freeze the active marketing tags, triggers and variables for the requested
     * market into a new container version, after checking them against the
     * consent manager's published policy. Every violation is answered at once.
     *
     * @param ?string $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerContainerPublish(?string $note = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/container/publish'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($note)) {
            $apiParams['note'] = $note;
        }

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
     * Check every live container against the consent policy published now and
     * record the result. Also runs on the consent manager's
     * policy_version.published event. Changes no tag.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerContainerRecheck(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/container/recheck'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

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
     * Publish the snapshot of an earlier version as a NEW version, after the same
     * checks against the policy published now. The old version is not touched.
     *
     * @param int $version
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerContainerRollback(int $version, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/container/rollback'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['version'] = $version;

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
     * Per market: the live version, its hash and policy version, and the latest
     * check with its violations — what the Studio shows as a notice when a new
     * policy no longer discloses a live vendor.
     *
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerContainerStatus(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/container/status'
        );

        $apiQuery = [];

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
     * A dry run of the publish: builds the draft for the requested market, reads
     * the consent manager's published policy for it and answers every violation.
     * Writes nothing.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerContainerValidate(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/container/validate'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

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
     * Mint a token that lets a storefront load the unpublished draft
     * (`?rvx_tm_preview=<token>`). The token is answered once and stored only as
     * its hash.
     *
     * @param ?int $ttlMinutes
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerPreviewCreate(?int $ttlMinutes = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/preview'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($ttlMinutes)) {
            $apiParams['ttl_minutes'] = $ttlMinutes;
        }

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
