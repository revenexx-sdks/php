<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ListBulkJobsType;
use Revenexx\Enums\ListBulkJobsStatus;
use Revenexx\Enums\CreateExportFormat;
use Revenexx\Enums\CreateImportFormat;
use Revenexx\Enums\CreateImportMode;
use Revenexx\Enums\CreateImportTarget;
use Revenexx\Enums\CreateProfileDirection;
use Revenexx\Enums\CreateProfileFormat;
use Revenexx\Enums\CreateProfileApplyMode;
use Revenexx\Enums\UpdateProfileDirection;
use Revenexx\Enums\UpdateProfileFormat;
use Revenexx\Enums\UpdateProfileApplyMode;

class Io extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The calling tenant's bulk jobs, newest first. Jobs are created by the
     * feature blocks (import / export / A/B swap / tenant copy / sample) —
     * never here; this surface is read-only.
     *
     *
     * @param ?ListBulkJobsType $type
     * @param ?ListBulkJobsStatus $status
     * @param ?string $vendor
     * @param ?string $app
     * @param ?string $entity
     * @param ?int $limit
     * @throws RevenexxException
     * @return array
     */
    public function listBulkJobs(?ListBulkJobsType $type = null, ?ListBulkJobsStatus $status = null, ?string $vendor = null, ?string $app = null, ?string $entity = null, ?int $limit = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/io/bulk-jobs'
        );

        $apiQuery = [];
        if (!is_null($type)) {
            Client::appendQuery($apiQuery, 'type', $type, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($vendor)) {
            Client::appendQuery($apiQuery, 'vendor', $vendor, 'form', true, false);
        }
        if (!is_null($app)) {
            Client::appendQuery($apiQuery, 'app', $app, 'form', true, false);
        }
        if (!is_null($entity)) {
            Client::appendQuery($apiQuery, 'entity', $entity, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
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
     * Status, row counts, and progress for one bulk job.
     *
     * Tenant-scoped: an id belonging to another tenant is filtered out and
     * is therefore indistinguishable from a non-existent one — which is the
     * intent.
     *
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function getBulkJob(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/io/bulk-jobs/{id}'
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
     * Flat list of the entities the calling tenant's installed apps expose,
     * sorted by vendor, app, entity. Feeds the entity pickers of the
     * Integration Studio I/O nodes.
     *
     * The app set comes from `baseline.tenant_app_versions`. Per app the
     * entity list is resolved from the tenant's pinned schema version; when
     * that pointer is stale (missing or not applied) it falls back to the
     * latest applied version of `(vendor, app)`. Apps with no applied
     * schema at all contribute no entities.
     *
     *
     * @throws RevenexxException
     * @return array
     */
    public function listIoEntities(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/io/entities'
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
     * Creates a `bulk_job` and dispatches the engine to export the tenant's
     * rows for an entity. CSV/XML stream row-by-row into an S3 multipart
     * upload (flat RAM); JSON/XLSX are buffered. The response carries the
     * object key the result will be written to.
     *
     *
     * @param string $app
     * @param string $entity
     * @param string $vendor
     * @param ?CreateExportFormat $format
     * @param ?string $profileId
     * @throws RevenexxException
     * @return array
     */
    public function createExport(string $app, string $entity, string $vendor, ?CreateExportFormat $format = null, ?string $profileId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/io/exports'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['app'] = $app;
        $apiParams['entity'] = $entity;
        if (!is_null($format)) {
            $apiParams['format'] = $format;
        }
        if (!is_null($profileId)) {
            $apiParams['profile_id'] = $profileId;
        }
        $apiParams['vendor'] = $vendor;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Mints a short-TTL signed S3 `GET` URL for the object a completed
     * export wrote. Tenant-scoped: an id belonging to another tenant — or
     * to a job that is not an export — is indistinguishable from a
     * non-existent one and answers `404`.
     *
     * The job must have reached `completed` or `partial`; any earlier
     * state answers `409` and carries the current `job_status`.
     *
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function getExportUrl(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/io/exports/{id}/url'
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
     * Creates a `bulk_job` and dispatches the engine to import a previously
     * uploaded object into the named entity. The engine streams CSV
     * row-by-row (flat RAM at 1M+ rows) and COPYs into the entity's staging
     * sibling before a merge / content-hash delta into the target.
     *
     *
     * @param string $app
     * @param string $entity
     * @param string $objectKey
     * @param string $vendor
     * @param ?bool $dryRun
     * @param ?CreateImportFormat $format
     * @param ?array $keys
     * @param ?int $maxRejects
     * @param ?CreateImportMode $mode
     * @param ?string $profileId
     * @param ?CreateImportTarget $target
     * @throws RevenexxException
     * @return array
     */
    public function createImport(string $app, string $entity, string $objectKey, string $vendor, ?bool $dryRun = null, ?CreateImportFormat $format = null, ?array $keys = null, ?int $maxRejects = null, ?CreateImportMode $mode = null, ?string $profileId = null, ?CreateImportTarget $target = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/io/imports'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['app'] = $app;
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        $apiParams['entity'] = $entity;
        if (!is_null($format)) {
            $apiParams['format'] = $format;
        }
        if (!is_null($keys)) {
            $apiParams['keys'] = $keys;
        }
        if (!is_null($maxRejects)) {
            $apiParams['max_rejects'] = $maxRejects;
        }
        if (!is_null($mode)) {
            $apiParams['mode'] = $mode;
        }
        $apiParams['object_key'] = $objectKey;
        if (!is_null($profileId)) {
            $apiParams['profile_id'] = $profileId;
        }
        if (!is_null($target)) {
            $apiParams['target'] = $target;
        }
        $apiParams['vendor'] = $vendor;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Deletes the file an import read from storage. The job stays as
     * history: its `progress` keeps `object_key` and gains
     * `source_removed_at` and `source_removed_by`.
     *
     * Tenant-scoped: an id belonging to another tenant, or to a job that is
     * not an import, answers `404`. While the job is `pending` or `running`
     * the engine may still read the file, so the call answers `409`. Only a
     * key under the tenant's own `io/<tenant>/` prefix is deleted.
     *
     * Repeating the call is harmless and answers the first removal; a file
     * that is already gone counts as removed. Imports registered before the
     * job recorded its `object_key` answer `422 no_object`.
     *
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function deleteImportSource(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/io/imports/{id}/source'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * The calling tenant's saved profiles, ordered by name.
     *
     * When `X-Revenexx-Market` is present the listing is filtered to the
     * profiles offered for that market — global profiles (`markets: null`)
     * plus those whose `markets` contain it. Omit the header to get every
     * profile, which is what the management view wants.
     *
     *
     * @throws RevenexxException
     * @return array
     */
    public function listProfiles(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/io/profiles'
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
     * A tenant-secured, reusable mapping (field rename + transforms + keys)
     * for a direction (`import`/`export`), format, and entity. Runnable
     * on-click via `/io/profiles/{id}/run`.
     *
     *
     * @param string $app
     * @param CreateProfileDirection $direction
     * @param string $entity
     * @param CreateProfileFormat $format
     * @param string $name
     * @param string $vendor
     * @param ?CreateProfileApplyMode $applyMode
     * @param ?array $mapping
     * @param array|\Revenexx\Omitted|null $markets
     * @param ?array $options
     * @throws RevenexxException
     * @return array
     */
    public function createProfile(string $app, CreateProfileDirection $direction, string $entity, CreateProfileFormat $format, string $name, string $vendor, ?CreateProfileApplyMode $applyMode = null, ?array $mapping = null, array|\Revenexx\Omitted|null $markets = \Revenexx\Omitted::Value, ?array $options = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/io/profiles'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['app'] = $app;
        if (!is_null($applyMode)) {
            $apiParams['apply_mode'] = $applyMode;
        }
        $apiParams['direction'] = $direction;
        $apiParams['entity'] = $entity;
        $apiParams['format'] = $format;
        if (!is_null($mapping)) {
            $apiParams['mapping'] = $mapping;
        }
        if ($markets !== \Revenexx\Omitted::Value) {
            $apiParams['markets'] = $markets;
        }
        $apiParams['name'] = $name;
        if (!is_null($options)) {
            $apiParams['options'] = $options;
        }
        $apiParams['vendor'] = $vendor;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Permanently remove a saved profile owned by the calling tenant.
     *
     * Idempotent, and deliberately not a `404` path: deleting an id that
     * does not belong to the tenant still answers `200`, with `deleted: 0`.
     *
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function deleteProfile(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/io/profiles/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * A single saved profile. Tenant-scoped: an id owned by another tenant
     * is indistinguishable from a non-existent one and answers `404`.
     *
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function showProfile(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/io/profiles/{id}'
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
     * Replace a saved profile's mapping, format, or apply mode (tenant-scoped).
     *
     * @param string $id
     * @param string $app
     * @param UpdateProfileDirection $direction
     * @param string $entity
     * @param UpdateProfileFormat $format
     * @param string $name
     * @param string $vendor
     * @param ?UpdateProfileApplyMode $applyMode
     * @param ?array $mapping
     * @param array|\Revenexx\Omitted|null $markets
     * @param ?array $options
     * @throws RevenexxException
     * @return array
     */
    public function updateProfile(string $id, string $app, UpdateProfileDirection $direction, string $entity, UpdateProfileFormat $format, string $name, string $vendor, ?UpdateProfileApplyMode $applyMode = null, ?array $mapping = null, array|\Revenexx\Omitted|null $markets = \Revenexx\Omitted::Value, ?array $options = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/io/profiles/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['app'] = $app;
        if (!is_null($applyMode)) {
            $apiParams['apply_mode'] = $applyMode;
        }
        $apiParams['direction'] = $direction;
        $apiParams['entity'] = $entity;
        $apiParams['format'] = $format;
        if (!is_null($mapping)) {
            $apiParams['mapping'] = $mapping;
        }
        if ($markets !== \Revenexx\Omitted::Value) {
            $apiParams['markets'] = $markets;
        }
        $apiParams['name'] = $name;
        if (!is_null($options)) {
            $apiParams['options'] = $options;
        }
        $apiParams['vendor'] = $vendor;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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

    /**
     * Dispatches the engine using the saved profile. An import run requires
     * `object_key` (upload first); an export run writes a generated key.
     *
     *
     * @param string $id
     * @param ?bool $dryRun
     * @param ?array $markets
     * @param ?string $objectKey
     * @throws RevenexxException
     * @return array
     */
    public function runProfile(string $id, ?bool $dryRun = null, ?array $markets = null, ?string $objectKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/io/profiles/{id}/run'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($dryRun)) {
            $apiParams['dry_run'] = $dryRun;
        }
        if (!is_null($markets)) {
            $apiParams['markets'] = $markets;
        }
        if (!is_null($objectKey)) {
            $apiParams['object_key'] = $objectKey;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Returns a short-lived signed S3 `PUT` URL (+ required headers) and
     * the `object_key` to reference in a subsequent `/io/imports`. The
     * client uploads bytes directly to object storage — never through
     * Baseline.
     *
     *
     * @param ?string $extension
     * @throws RevenexxException
     * @return array
     */
    public function createUpload(?string $extension = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/io/uploads'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($extension)) {
            $apiParams['extension'] = $extension;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
