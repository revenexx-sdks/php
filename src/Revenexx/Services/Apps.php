<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AppsCreateRuntime;
use Revenexx\Enums\AppsCreateScopes;
use Revenexx\Enums\AppsCreateVcsTriggerMode;
use Revenexx\Enums\AppsListTemplatesRuntimes;
use Revenexx\Enums\AppsListTemplatesUseCases;
use Revenexx\Enums\AppsRange;
use Revenexx\Enums\AppsUpdateRuntime;
use Revenexx\Enums\AppsUpdateScopes;
use Revenexx\Enums\AppsUpdateVcsTriggerMode;
use Revenexx\Enums\AppsCreateDeploymentReleaseMode;
use Revenexx\Enums\AppsCreateTemplateDeploymentType;
use Revenexx\Enums\AppsCreateVcsDeploymentType;
use Revenexx\Enums\AppsGetDeploymentDownloadType;
use Revenexx\Enums\AppsCreateExecutionMethod;

class Apps extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * List all Apps in the active project. Pass `search` to filter by name.
     *
     * @param ?array $queries
     * @param ?string $search
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function appsList(?array $queries = null, ?string $search = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/apps'
        );

        $apiQuery = [];
        if (!is_null($queries)) {
            Client::appendQuery($apiQuery, 'queries', $queries, 'form', true, false);
        }
        if (!is_null($search)) {
            Client::appendQuery($apiQuery, 'search', $search, 'form', true, false);
        }
        if (!is_null($total)) {
            Client::appendQuery($apiQuery, 'total', $total, 'form', true, false);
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
     * Create a new revenexx App. An App is the deployment surface for code that
     * runs on the platform — backend jobs, APIs, integrations. The created App
     * owns subsequent deployments and executions.
     *
     * Phase 1 mirrors the underlying Functions runtime 1:1; future phases will
     * add manifest validation, registry coupling and schema migrations.
     *
     * @param string $functionId
     * @param string $name
     * @param AppsCreateRuntime $runtime
     * @param ?string $commands
     * @param ?bool $enabled
     * @param ?string $entrypoint
     * @param ?array $events
     * @param ?array $execute
     * @param ?string $installationId
     * @param ?bool $logging
     * @param ?string $providerBranch
     * @param ?string $providerRepositoryId
     * @param ?string $providerRootDirectory
     * @param ?bool $providerSilentMode
     * @param ?string $schedule
     * @param ?array $scopes
     * @param ?string $specification
     * @param ?int $timeout
     * @param ?bool $vcsPreviewsEnabled
     * @param ?AppsCreateVcsTriggerMode $vcsTriggerMode
     * @throws RevenexxException
     * @return array
     */
    public function appsCreate(string $functionId, string $name, AppsCreateRuntime $runtime, ?string $commands = null, ?bool $enabled = null, ?string $entrypoint = null, ?array $events = null, ?array $execute = null, ?string $installationId = null, ?bool $logging = null, ?string $providerBranch = null, ?string $providerRepositoryId = null, ?string $providerRootDirectory = null, ?bool $providerSilentMode = null, ?string $schedule = null, ?array $scopes = null, ?string $specification = null, ?int $timeout = null, ?bool $vcsPreviewsEnabled = null, ?AppsCreateVcsTriggerMode $vcsTriggerMode = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/apps'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($commands)) {
            $apiParams['commands'] = $commands;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($entrypoint)) {
            $apiParams['entrypoint'] = $entrypoint;
        }
        if (!is_null($events)) {
            $apiParams['events'] = $events;
        }
        if (!is_null($execute)) {
            $apiParams['execute'] = $execute;
        }
        $apiParams['functionId'] = $functionId;
        if (!is_null($installationId)) {
            $apiParams['installationId'] = $installationId;
        }
        if (!is_null($logging)) {
            $apiParams['logging'] = $logging;
        }
        $apiParams['name'] = $name;
        if (!is_null($providerBranch)) {
            $apiParams['providerBranch'] = $providerBranch;
        }
        if (!is_null($providerRepositoryId)) {
            $apiParams['providerRepositoryId'] = $providerRepositoryId;
        }
        if (!is_null($providerRootDirectory)) {
            $apiParams['providerRootDirectory'] = $providerRootDirectory;
        }
        if (!is_null($providerSilentMode)) {
            $apiParams['providerSilentMode'] = $providerSilentMode;
        }
        $apiParams['runtime'] = $runtime;
        if (!is_null($schedule)) {
            $apiParams['schedule'] = $schedule;
        }
        if (!is_null($scopes)) {
            $apiParams['scopes'] = $scopes;
        }
        if (!is_null($specification)) {
            $apiParams['specification'] = $specification;
        }
        if (!is_null($timeout)) {
            $apiParams['timeout'] = $timeout;
        }
        if (!is_null($vcsPreviewsEnabled)) {
            $apiParams['vcsPreviewsEnabled'] = $vcsPreviewsEnabled;
        }
        if (!is_null($vcsTriggerMode)) {
            $apiParams['vcsTriggerMode'] = $vcsTriggerMode;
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
     * List apps published to the Marketplace. Proxies the App Registry on Console
     * with `?published=true` filter.
     *
     * @param ?string $search
     * @param ?int $perPage
     * @param ?int $page
     * @throws RevenexxException
     * @return mixed
     */
    public function appsListMarketplace(?string $search = null, ?int $perPage = null, ?int $page = null): mixed
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/apps/marketplace'
        );

        $apiQuery = [];
        if (!is_null($search)) {
            Client::appendQuery($apiQuery, 'search', $search, 'form', true, false);
        }
        if (!is_null($perPage)) {
            Client::appendQuery($apiQuery, 'per_page', $perPage, 'form', true, false);
        }
        if (!is_null($page)) {
            Client::appendQuery($apiQuery, 'page', $page, 'form', true, false);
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

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * Install a Marketplace app on the calling project's tenant. Body: { owner,
     * name }.
     *
     * @param string $name
     * @param string $owner
     * @throws RevenexxException
     * @return mixed
     */
    public function appsInstallFromMarketplace(string $name, string $owner): mixed
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/apps/marketplace/install'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['name'] = $name;
        $apiParams['owner'] = $owner;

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

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * Rebuild the source a release of this App was built from, so
     * its release gates run again and a new release round opens.
     * Picks the newest deployment whose manifest names this app and
     * version; `commit` narrows it to that commit.
     *
     * @param string $name
     * @param string $version
     * @param ?string $commit
     * @throws RevenexxException
     * @return array
     */
    public function appsRebuildRelease(string $name, string $version, ?string $commit = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/apps/releases/rebuild'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($commit)) {
            $apiParams['commit'] = $commit;
        }
        $apiParams['name'] = $name;
        $apiParams['version'] = $version;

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
     * Get a list of all runtimes available for an App. Identical content to
     * `functions.listRuntimes()`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function appsListRuntimes(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/apps/runtimes'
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
     * List the compute specifications (CPU + memory) available to Apps in this
     * project.
     *
     * @throws RevenexxException
     * @return array
     */
    public function appsListSpecifications(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/apps/specifications'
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
     * List the curated catalogue of App templates that can be used as starting
     * points.
     *
     * @param ?array $runtimes
     * @param ?array $useCases
     * @param ?int $limit
     * @param ?int $offset
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function appsListTemplates(?array $runtimes = null, ?array $useCases = null, ?int $limit = null, ?int $offset = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/apps/templates'
        );

        $apiQuery = [];
        if (!is_null($runtimes)) {
            Client::appendQuery($apiQuery, 'runtimes', $runtimes, 'form', true, false);
        }
        if (!is_null($useCases)) {
            Client::appendQuery($apiQuery, 'useCases', $useCases, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($total)) {
            Client::appendQuery($apiQuery, 'total', $total, 'form', true, false);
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
     * Get a single App template by its ID.
     *
     * @param string $templateId
     * @throws RevenexxException
     * @return array
     */
    public function appsGetTemplate(string $templateId): array
    {
        $apiPath = str_replace(
            ['{templateId}'],
            [\rawurlencode(Client::simpleValue($templateId, false, false))],
            '/v1/apps/templates/{templateId}'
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
     * Get aggregated usage stats across all Apps in the project for the requested
     * time range.
     *
     * @param ?AppsRange $range
     * @throws RevenexxException
     * @return array
     */
    public function appsListUsage(?AppsRange $range = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/apps/usage'
        );

        $apiQuery = [];
        if (!is_null($range)) {
            Client::appendQuery($apiQuery, 'range', $range, 'form', true, false);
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
     * Delete an App and all of its deployments. Cascades to the App Registry —
     * Console removes the matching `RegisteredApp` row.
     *
     * @param string $functionId
     * @throws RevenexxException
     * @return array
     */
    public function appsDelete(string $functionId): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Get an App by its unique ID.
     *
     * @param string $functionId
     * @throws RevenexxException
     * @return array
     */
    public function appsGet(string $functionId): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}'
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
     * Update an App. Use this endpoint to rename, change runtime, schedule,
     * environment variables and other configuration.
     *
     * @param string $functionId
     * @param string $name
     * @param ?string $commands
     * @param ?bool $enabled
     * @param ?string $entrypoint
     * @param ?array $events
     * @param ?array $execute
     * @param ?string $installationId
     * @param ?bool $logging
     * @param ?string $providerBranch
     * @param ?string $providerRepositoryId
     * @param ?string $providerRootDirectory
     * @param ?bool $providerSilentMode
     * @param ?AppsUpdateRuntime $runtime
     * @param ?string $schedule
     * @param ?array $scopes
     * @param ?string $specification
     * @param ?int $timeout
     * @param ?bool $vcsPreviewsEnabled
     * @param ?AppsUpdateVcsTriggerMode $vcsTriggerMode
     * @throws RevenexxException
     * @return array
     */
    public function appsUpdate(string $functionId, string $name, ?string $commands = null, ?bool $enabled = null, ?string $entrypoint = null, ?array $events = null, ?array $execute = null, ?string $installationId = null, ?bool $logging = null, ?string $providerBranch = null, ?string $providerRepositoryId = null, ?string $providerRootDirectory = null, ?bool $providerSilentMode = null, ?AppsUpdateRuntime $runtime = null, ?string $schedule = null, ?array $scopes = null, ?string $specification = null, ?int $timeout = null, ?bool $vcsPreviewsEnabled = null, ?AppsUpdateVcsTriggerMode $vcsTriggerMode = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($commands)) {
            $apiParams['commands'] = $commands;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($entrypoint)) {
            $apiParams['entrypoint'] = $entrypoint;
        }
        if (!is_null($events)) {
            $apiParams['events'] = $events;
        }
        if (!is_null($execute)) {
            $apiParams['execute'] = $execute;
        }
        if (!is_null($installationId)) {
            $apiParams['installationId'] = $installationId;
        }
        if (!is_null($logging)) {
            $apiParams['logging'] = $logging;
        }
        $apiParams['name'] = $name;
        if (!is_null($providerBranch)) {
            $apiParams['providerBranch'] = $providerBranch;
        }
        if (!is_null($providerRepositoryId)) {
            $apiParams['providerRepositoryId'] = $providerRepositoryId;
        }
        if (!is_null($providerRootDirectory)) {
            $apiParams['providerRootDirectory'] = $providerRootDirectory;
        }
        if (!is_null($providerSilentMode)) {
            $apiParams['providerSilentMode'] = $providerSilentMode;
        }
        if (!is_null($runtime)) {
            $apiParams['runtime'] = $runtime;
        }
        if (!is_null($schedule)) {
            $apiParams['schedule'] = $schedule;
        }
        if (!is_null($scopes)) {
            $apiParams['scopes'] = $scopes;
        }
        if (!is_null($specification)) {
            $apiParams['specification'] = $specification;
        }
        if (!is_null($timeout)) {
            $apiParams['timeout'] = $timeout;
        }
        if (!is_null($vcsPreviewsEnabled)) {
            $apiParams['vcsPreviewsEnabled'] = $vcsPreviewsEnabled;
        }
        if (!is_null($vcsTriggerMode)) {
            $apiParams['vcsTriggerMode'] = $vcsTriggerMode;
        }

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
     * Set the active deployment for an App. The chosen deployment must already be
     * `ready`.
     *
     * @param string $functionId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function appsUpdateDeployment(string $functionId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/deployment'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['deploymentId'] = $deploymentId;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * List the deployment history of an App.
     *
     * @param string $functionId
     * @param ?array $queries
     * @param ?string $search
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function appsListDeployments(string $functionId, ?array $queries = null, ?string $search = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/deployments'
        );

        $apiQuery = [];
        if (!is_null($queries)) {
            Client::appendQuery($apiQuery, 'queries', $queries, 'form', true, false);
        }
        if (!is_null($search)) {
            Client::appendQuery($apiQuery, 'search', $search, 'form', true, false);
        }
        if (!is_null($total)) {
            Client::appendQuery($apiQuery, 'total', $total, 'form', true, false);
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
     * Upload a new code deployment for an App. Accepts a `.tar.gz`
     * archive containing the App source. Phase 2 will extract the
     * manifest from this archive and validate it against the App
     * Registry before kicking off the build.
     *
     * @param string $functionId
     * @param bool $activate
     * @param InputFile $code
     * @param ?string $commands
     * @param ?string $entrypoint
     * @param ?AppsCreateDeploymentReleaseMode $releaseMode
     * @throws RevenexxException
     * @return array
     */
    public function appsCreateDeployment(string $functionId, bool $activate, InputFile $code, ?string $commands = null, ?string $entrypoint = null, ?AppsCreateDeploymentReleaseMode $releaseMode = null, ?callable $onProgress = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/deployments'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['activate'] = $activate;
        $apiParams['code'] = $code;
        if (!is_null($commands)) {
            $apiParams['commands'] = $commands;
        }
        if (!is_null($entrypoint)) {
            $apiParams['entrypoint'] = $entrypoint;
        }
        if (!is_null($releaseMode)) {
            $apiParams['releaseMode'] = $releaseMode;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'multipart/form-data';
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        if ($onProgress !== null) {
            $onProgress([
                '$id' => \is_array($apiResponse) ? ($apiResponse['$id'] ?? null) : null,
                'progress' => 100,
                'sizeUploaded' => Client::payloadSize($apiParams),
                'chunksTotal' => 1,
                'chunksUploaded' => 1,
            ]);
        }

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * Re-deploy an existing build under a new deployment ID. Useful for promoting
     * a known-good preview build to production without rebuilding.
     *
     * @param string $functionId
     * @param string $deploymentId
     * @param ?string $buildId
     * @throws RevenexxException
     * @return array
     */
    public function appsCreateDuplicateDeployment(string $functionId, string $deploymentId, ?string $buildId = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/deployments/duplicate'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($buildId)) {
            $apiParams['buildId'] = $buildId;
        }
        $apiParams['deploymentId'] = $deploymentId;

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
     * Create a new App deployment from a template in the App Templates catalogue.
     *
     * @param string $functionId
     * @param string $owner
     * @param string $reference
     * @param string $repository
     * @param string $rootDirectory
     * @param AppsCreateTemplateDeploymentType $type
     * @param ?bool $activate
     * @throws RevenexxException
     * @return array
     */
    public function appsCreateTemplateDeployment(string $functionId, string $owner, string $reference, string $repository, string $rootDirectory, AppsCreateTemplateDeploymentType $type, ?bool $activate = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/deployments/template'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($activate)) {
            $apiParams['activate'] = $activate;
        }
        $apiParams['owner'] = $owner;
        $apiParams['reference'] = $reference;
        $apiParams['repository'] = $repository;
        $apiParams['rootDirectory'] = $rootDirectory;
        $apiParams['type'] = $type;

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
     * Trigger a new deployment from the App's connected Git repository.
     *
     * @param string $functionId
     * @param string $reference
     * @param AppsCreateVcsDeploymentType $type
     * @param ?bool $activate
     * @throws RevenexxException
     * @return array
     */
    public function appsCreateVcsDeployment(string $functionId, string $reference, AppsCreateVcsDeploymentType $type, ?bool $activate = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/deployments/vcs'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($activate)) {
            $apiParams['activate'] = $activate;
        }
        $apiParams['reference'] = $reference;
        $apiParams['type'] = $type;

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
     * Delete a deployment. The active deployment cannot be deleted while it is
     * active — switch first via the deployment-update endpoint.
     *
     * @param string $functionId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function appsDeleteDeployment(string $functionId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{functionId}', '{deploymentId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false)), \rawurlencode(Client::simpleValue($deploymentId, false, false))],
            '/v1/apps/{functionId}/deployments/{deploymentId}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Get a deployment by its unique ID.
     *
     * @param string $functionId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function appsGetDeployment(string $functionId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{functionId}', '{deploymentId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false)), \rawurlencode(Client::simpleValue($deploymentId, false, false))],
            '/v1/apps/{functionId}/deployments/{deploymentId}'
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
     * Get a redirect URL to download the source archive of an App deployment.
     * Useful for re-running a build locally or auditing what was deployed.
     *
     * @param string $functionId
     * @param string $deploymentId
     * @param ?AppsGetDeploymentDownloadType $type
     * @throws RevenexxException
     * @return string
     */
    public function appsGetDeploymentDownload(string $functionId, string $deploymentId, ?AppsGetDeploymentDownloadType $type = null): string
    {
        $apiPath = str_replace(
            ['{functionId}', '{deploymentId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false)), \rawurlencode(Client::simpleValue($deploymentId, false, false))],
            '/v1/apps/{functionId}/deployments/{deploymentId}/download'
        );

        $apiQuery = [];
        if (!is_null($type)) {
            Client::appendQuery($apiQuery, 'type', $type, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = '*/*';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * Cancel an in-progress deployment build. Used by the Cockpit "Cancel build"
     * affordance.
     *
     * @param string $functionId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function appsUpdateDeploymentStatus(string $functionId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{functionId}', '{deploymentId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false)), \rawurlencode(Client::simpleValue($deploymentId, false, false))],
            '/v1/apps/{functionId}/deployments/{deploymentId}/status'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * List the execution history of an App.
     *
     * @param string $functionId
     * @param ?array $queries
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function appsListExecutions(string $functionId, ?array $queries = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/executions'
        );

        $apiQuery = [];
        if (!is_null($queries)) {
            Client::appendQuery($apiQuery, 'queries', $queries, 'form', true, false);
        }
        if (!is_null($total)) {
            Client::appendQuery($apiQuery, 'total', $total, 'form', true, false);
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
     * Trigger an App execution. Use the optional `body`, `path`, `method` and
     * `headers` parameters to invoke the App as if from an HTTP request.
     *
     * @param string $functionId
     * @param ?bool $async
     * @param ?string $body
     * @param ?array $headers
     * @param ?AppsCreateExecutionMethod $method
     * @param ?string $xpath
     * @param ?string $scheduledAt
     * @throws RevenexxException
     * @return array
     */
    public function appsCreateExecution(string $functionId, ?bool $async = null, ?string $body = null, ?array $headers = null, ?AppsCreateExecutionMethod $method = null, ?string $xpath = null, ?string $scheduledAt = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/executions'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($async)) {
            $apiParams['async'] = $async;
        }
        if (!is_null($body)) {
            $apiParams['body'] = $body;
        }
        if (!is_null($headers)) {
            $apiParams['headers'] = $headers;
        }
        if (!is_null($method)) {
            $apiParams['method'] = $method;
        }
        if (!is_null($xpath)) {
            $apiParams['path'] = $xpath;
        }
        if (!is_null($scheduledAt)) {
            $apiParams['scheduledAt'] = $scheduledAt;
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
     * Delete an App execution by its unique ID.
     *
     * @param string $functionId
     * @param string $executionId
     * @throws RevenexxException
     * @return array
     */
    public function appsDeleteExecution(string $functionId, string $executionId): array
    {
        $apiPath = str_replace(
            ['{functionId}', '{executionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false)), \rawurlencode(Client::simpleValue($executionId, false, false))],
            '/v1/apps/{functionId}/executions/{executionId}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Get an App execution by its unique ID.
     *
     * @param string $functionId
     * @param string $executionId
     * @throws RevenexxException
     * @return array
     */
    public function appsGetExecution(string $functionId, string $executionId): array
    {
        $apiPath = str_replace(
            ['{functionId}', '{executionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false)), \rawurlencode(Client::simpleValue($executionId, false, false))],
            '/v1/apps/{functionId}/executions/{executionId}'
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
     * Read-through view of the App's App Registry row — app type + Marketplace
     * publish flag. Used by Cockpit to render the Publish/Unpublish button
     * correctly on cold load.
     *
     * @param string $functionId
     * @throws RevenexxException
     * @return mixed
     */
    public function appsGetMarketplaceStatus(string $functionId): mixed
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/marketplace-status'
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

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * Remove this App from the Marketplace listing. Existing tenant installations
     * are unaffected. Idempotent.
     *
     * @param string $functionId
     * @throws RevenexxException
     * @return mixed
     */
    public function appsUnpublish(string $functionId): mixed
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/publish'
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

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * Publish this App to the Marketplace. The App must have at
     * least one `ready` deployment with a registered manifest,
     * and its manifest field `type` must not be `private`.
     * Idempotent.
     *
     * @param string $functionId
     * @throws RevenexxException
     * @return mixed
     */
    public function appsPublish(string $functionId): mixed
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/publish'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * List the release rounds of this App as the App Registry holds
     * them: version, round number, state (submitted, candidate,
     * approved, rejected), release mode, gate results, decision
     * deadline and rejection reason.
     *
     * @param string $functionId
     * @throws RevenexxException
     * @return mixed
     */
    public function appsListReleases(string $functionId): mixed
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/releases'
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

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * Accept a preview candidate of this App after seeing it run.
     * Without `version` the version of the latest registered
     * deployment is accepted; without `rc` its newest candidate
     * round. Only the App's vendor can accept, and only a candidate
     * in preview mode.
     *
     * @param string $functionId
     * @param ?int $rc
     * @param ?string $version
     * @throws RevenexxException
     * @return mixed
     */
    public function appsAcceptRelease(string $functionId, ?int $rc = null, ?string $version = null): mixed
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/releases/accept'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($rc)) {
            $apiParams['rc'] = $rc;
        }
        if (!is_null($version)) {
            $apiParams['version'] = $version;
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

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * Get usage stats for a single App over the requested time range.
     *
     * @param string $functionId
     * @param ?AppsRange $range
     * @throws RevenexxException
     * @return array
     */
    public function appsGetUsage(string $functionId, ?AppsRange $range = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/usage'
        );

        $apiQuery = [];
        if (!is_null($range)) {
            Client::appendQuery($apiQuery, 'range', $range, 'form', true, false);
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
     * List all environment variables defined for the App.
     *
     * @param string $functionId
     * @throws RevenexxException
     * @return array
     */
    public function appsListVariables(string $functionId): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/variables'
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
     * Create a new App environment variable. These are passed into the App at
     * runtime as `process.env.*`.
     *
     * @param string $functionId
     * @param string $key
     * @param string $value
     * @param ?bool $secret
     * @throws RevenexxException
     * @return array
     */
    public function appsCreateVariable(string $functionId, string $key, string $value, ?bool $secret = null): array
    {
        $apiPath = str_replace(
            ['{functionId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false))],
            '/v1/apps/{functionId}/variables'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['key'] = $key;
        if (!is_null($secret)) {
            $apiParams['secret'] = $secret;
        }
        $apiParams['value'] = $value;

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
     * Delete an App environment variable.
     *
     * @param string $functionId
     * @param string $variableId
     * @throws RevenexxException
     * @return array
     */
    public function appsDeleteVariable(string $functionId, string $variableId): array
    {
        $apiPath = str_replace(
            ['{functionId}', '{variableId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false)), \rawurlencode(Client::simpleValue($variableId, false, false))],
            '/v1/apps/{functionId}/variables/{variableId}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Get an App variable by its unique ID.
     *
     * @param string $functionId
     * @param string $variableId
     * @throws RevenexxException
     * @return array
     */
    public function appsGetVariable(string $functionId, string $variableId): array
    {
        $apiPath = str_replace(
            ['{functionId}', '{variableId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false)), \rawurlencode(Client::simpleValue($variableId, false, false))],
            '/v1/apps/{functionId}/variables/{variableId}'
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
     * Update an App environment variable.
     *
     * @param string $functionId
     * @param string $variableId
     * @param string $key
     * @param ?bool $secret
     * @param ?string $value
     * @throws RevenexxException
     * @return array
     */
    public function appsUpdateVariable(string $functionId, string $variableId, string $key, ?bool $secret = null, ?string $value = null): array
    {
        $apiPath = str_replace(
            ['{functionId}', '{variableId}'],
            [\rawurlencode(Client::simpleValue($functionId, false, false)), \rawurlencode(Client::simpleValue($variableId, false, false))],
            '/v1/apps/{functionId}/variables/{variableId}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['key'] = $key;
        if (!is_null($secret)) {
            $apiParams['secret'] = $secret;
        }
        if (!is_null($value)) {
            $apiParams['value'] = $value;
        }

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
     * Unpublish this Theme from the Marketplace. Existing tenant
     * installations are unaffected; only future Marketplace
     * discovery is gated. Idempotent.
     *
     * @param string $siteId
     * @throws RevenexxException
     * @return mixed
     */
    public function appsUnpublishTheme(string $siteId): mixed
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/publish'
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

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * Publish this Theme to the Marketplace. The Site must have at
     * least one `ready` deployment with a registered theme manifest
     * (theme.json) declaring `kind: theme`, and its manifest field
     * `type` must not be `private`. Idempotent.
     *
     * @param string $siteId
     * @throws RevenexxException
     * @return mixed
     */
    public function appsPublishTheme(string $siteId): mixed
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/publish'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * List the release rounds of this Theme as the App Registry holds
     * them: version, round number, state (submitted, candidate,
     * approved, rejected), release mode, gate results, decision
     * deadline and rejection reason.
     *
     * @param string $siteId
     * @throws RevenexxException
     * @return mixed
     */
    public function appsListThemeReleases(string $siteId): mixed
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/releases'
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

        /** @var mixed $apiResponse */

        return $apiResponse;

    }

    /**
     * Accept a preview candidate of this Theme after seeing it run.
     * Without `version` the version of the latest registered
     * deployment is accepted; without `rc` its newest candidate
     * round. Only the Theme's vendor can accept, and only a candidate
     * in preview mode.
     *
     * @param string $siteId
     * @param ?int $rc
     * @param ?string $version
     * @throws RevenexxException
     * @return mixed
     */
    public function appsAcceptThemeRelease(string $siteId, ?int $rc = null, ?string $version = null): mixed
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/releases/accept'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($rc)) {
            $apiParams['rc'] = $rc;
        }
        if (!is_null($version)) {
            $apiParams['version'] = $version;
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

        /** @var mixed $apiResponse */

        return $apiResponse;

    }
}
