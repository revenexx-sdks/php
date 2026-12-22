<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\SitesCreateBuildRuntime;
use Revenexx\Enums\SitesCreateFramework;
use Revenexx\Enums\SitesCreateAdapter;
use Revenexx\Enums\SitesCreateVcsTriggerMode;
use Revenexx\Enums\SitesUpdateFramework;
use Revenexx\Enums\SitesUpdateAdapter;
use Revenexx\Enums\SitesUpdateBuildRuntime;
use Revenexx\Enums\SitesUpdateVcsTriggerMode;
use Revenexx\Enums\SitesCreateDeploymentReleaseMode;
use Revenexx\Enums\SitesCreateTemplateDeploymentType;
use Revenexx\Enums\SitesCreateVcsDeploymentType;
use Revenexx\Enums\SitesGetDeploymentDownloadType;

class Sites extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Get a list of all the project's sites. You can use the query params to
     * filter your results.
     *
     * @param ?array $queries
     * @param ?string $search
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function sitesList(?array $queries = null, ?string $search = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sites'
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
     * Create a new site.
     *
     * @param SitesCreateBuildRuntime $buildRuntime
     * @param SitesCreateFramework $framework
     * @param string $name
     * @param string $siteId
     * @param ?SitesCreateAdapter $adapter
     * @param ?string $buildCommand
     * @param ?bool $enabled
     * @param ?string $fallbackFile
     * @param ?string $installCommand
     * @param ?string $installationId
     * @param ?bool $logging
     * @param ?string $outputDirectory
     * @param ?string $providerBranch
     * @param ?string $providerRepositoryId
     * @param ?string $providerRootDirectory
     * @param ?bool $providerSilentMode
     * @param ?string $specification
     * @param ?int $timeout
     * @param ?bool $vcsPreviewsEnabled
     * @param ?SitesCreateVcsTriggerMode $vcsTriggerMode
     * @throws RevenexxException
     * @return array
     */
    public function sitesCreate(SitesCreateBuildRuntime $buildRuntime, SitesCreateFramework $framework, string $name, string $siteId, ?SitesCreateAdapter $adapter = null, ?string $buildCommand = null, ?bool $enabled = null, ?string $fallbackFile = null, ?string $installCommand = null, ?string $installationId = null, ?bool $logging = null, ?string $outputDirectory = null, ?string $providerBranch = null, ?string $providerRepositoryId = null, ?string $providerRootDirectory = null, ?bool $providerSilentMode = null, ?string $specification = null, ?int $timeout = null, ?bool $vcsPreviewsEnabled = null, ?SitesCreateVcsTriggerMode $vcsTriggerMode = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sites'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($adapter)) {
            $apiParams['adapter'] = $adapter;
        }
        if (!is_null($buildCommand)) {
            $apiParams['buildCommand'] = $buildCommand;
        }
        $apiParams['buildRuntime'] = $buildRuntime;
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($fallbackFile)) {
            $apiParams['fallbackFile'] = $fallbackFile;
        }
        $apiParams['framework'] = $framework;
        if (!is_null($installCommand)) {
            $apiParams['installCommand'] = $installCommand;
        }
        if (!is_null($installationId)) {
            $apiParams['installationId'] = $installationId;
        }
        if (!is_null($logging)) {
            $apiParams['logging'] = $logging;
        }
        $apiParams['name'] = $name;
        if (!is_null($outputDirectory)) {
            $apiParams['outputDirectory'] = $outputDirectory;
        }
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
        $apiParams['siteId'] = $siteId;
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
     * Get a list of all frameworks that are currently available on the server
     * instance.
     *
     * @throws RevenexxException
     * @return array
     */
    public function sitesListFrameworks(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sites/frameworks'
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
     * List allowed site specifications for this instance.
     *
     * @throws RevenexxException
     * @return array
     */
    public function sitesListSpecifications(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sites/specifications'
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
     * Delete a site by its unique ID.
     *
     * @param string $siteId
     * @throws RevenexxException
     * @return array
     */
    public function sitesDelete(string $siteId): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}'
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
     * Get a site by its unique ID.
     *
     * @param string $siteId
     * @throws RevenexxException
     * @return array
     */
    public function sitesGet(string $siteId): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}'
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
     * Update site by its unique ID.
     *
     * @param string $siteId
     * @param SitesUpdateFramework $framework
     * @param string $name
     * @param ?SitesUpdateAdapter $adapter
     * @param ?string $buildCommand
     * @param ?SitesUpdateBuildRuntime $buildRuntime
     * @param ?bool $enabled
     * @param ?string $fallbackFile
     * @param ?string $installCommand
     * @param ?string $installationId
     * @param ?bool $logging
     * @param ?string $outputDirectory
     * @param ?string $providerBranch
     * @param ?string $providerRepositoryId
     * @param ?string $providerRootDirectory
     * @param ?bool $providerSilentMode
     * @param ?string $specification
     * @param ?int $timeout
     * @param ?bool $vcsPreviewsEnabled
     * @param ?SitesUpdateVcsTriggerMode $vcsTriggerMode
     * @throws RevenexxException
     * @return array
     */
    public function sitesUpdate(string $siteId, SitesUpdateFramework $framework, string $name, ?SitesUpdateAdapter $adapter = null, ?string $buildCommand = null, ?SitesUpdateBuildRuntime $buildRuntime = null, ?bool $enabled = null, ?string $fallbackFile = null, ?string $installCommand = null, ?string $installationId = null, ?bool $logging = null, ?string $outputDirectory = null, ?string $providerBranch = null, ?string $providerRepositoryId = null, ?string $providerRootDirectory = null, ?bool $providerSilentMode = null, ?string $specification = null, ?int $timeout = null, ?bool $vcsPreviewsEnabled = null, ?SitesUpdateVcsTriggerMode $vcsTriggerMode = null): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($adapter)) {
            $apiParams['adapter'] = $adapter;
        }
        if (!is_null($buildCommand)) {
            $apiParams['buildCommand'] = $buildCommand;
        }
        if (!is_null($buildRuntime)) {
            $apiParams['buildRuntime'] = $buildRuntime;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($fallbackFile)) {
            $apiParams['fallbackFile'] = $fallbackFile;
        }
        $apiParams['framework'] = $framework;
        if (!is_null($installCommand)) {
            $apiParams['installCommand'] = $installCommand;
        }
        if (!is_null($installationId)) {
            $apiParams['installationId'] = $installationId;
        }
        if (!is_null($logging)) {
            $apiParams['logging'] = $logging;
        }
        $apiParams['name'] = $name;
        if (!is_null($outputDirectory)) {
            $apiParams['outputDirectory'] = $outputDirectory;
        }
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
     * Update the site active deployment. Use this endpoint to switch the code
     * deployment that should be used when visitor opens your site.
     *
     * @param string $siteId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function sitesUpdateSiteDeployment(string $siteId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/deployment'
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
     * Get a list of all the site's code deployments. You can use the query params
     * to filter your results.
     *
     * @param string $siteId
     * @param ?array $queries
     * @param ?string $search
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function sitesListDeployments(string $siteId, ?array $queries = null, ?string $search = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/deployments'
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
     * Create a new site code deployment. Use this endpoint to upload a new
     * version of your site code. To activate your newly uploaded code, you'll
     * need to update the site's deployment to use your new deployment ID.
     *
     * @param string $siteId
     * @param bool $activate
     * @param InputFile $code
     * @param ?string $buildCommand
     * @param ?string $installCommand
     * @param ?string $outputDirectory
     * @param ?SitesCreateDeploymentReleaseMode $releaseMode
     * @throws RevenexxException
     * @return array
     */
    public function sitesCreateDeployment(string $siteId, bool $activate, InputFile $code, ?string $buildCommand = null, ?string $installCommand = null, ?string $outputDirectory = null, ?SitesCreateDeploymentReleaseMode $releaseMode = null, ?callable $onProgress = null): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/deployments'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['activate'] = $activate;
        if (!is_null($buildCommand)) {
            $apiParams['buildCommand'] = $buildCommand;
        }
        $apiParams['code'] = $code;
        if (!is_null($installCommand)) {
            $apiParams['installCommand'] = $installCommand;
        }
        if (!is_null($outputDirectory)) {
            $apiParams['outputDirectory'] = $outputDirectory;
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
     * Create a new build for an existing site deployment. This endpoint allows
     * you to rebuild a deployment with the updated site configuration, including
     * its commands and output directory if they have been modified. The build
     * process will be queued and executed asynchronously. The original
     * deployment's code will be preserved and used for the new build.
     *
     * @param string $siteId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function sitesCreateDuplicateDeployment(string $siteId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/deployments/duplicate'
        );

        $apiQuery = [];

        $apiParams = [];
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
     * Create a deployment based on a template.
     *
     * Unlike app templates, site templates have no listing on this API — that
     * catalogue is the vendor's and is not reproduced here. Take `repository`,
     * `owner`, `rootDirectory` and `reference` from wherever the template is
     * published.
     *
     * @param string $siteId
     * @param string $owner
     * @param string $reference
     * @param string $repository
     * @param string $rootDirectory
     * @param SitesCreateTemplateDeploymentType $type
     * @param ?bool $activate
     * @throws RevenexxException
     * @return array
     */
    public function sitesCreateTemplateDeployment(string $siteId, string $owner, string $reference, string $repository, string $rootDirectory, SitesCreateTemplateDeploymentType $type, ?bool $activate = null): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/deployments/template'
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
     * Create a deployment when a site is connected to VCS.
     *
     * This endpoint lets you create deployment from a branch, commit, or a tag.
     *
     * @param string $siteId
     * @param string $reference
     * @param SitesCreateVcsDeploymentType $type
     * @param ?bool $activate
     * @throws RevenexxException
     * @return array
     */
    public function sitesCreateVcsDeployment(string $siteId, string $reference, SitesCreateVcsDeploymentType $type, ?bool $activate = null): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/deployments/vcs'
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
     * Delete a site deployment by its unique ID.
     *
     * @param string $siteId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function sitesDeleteDeployment(string $siteId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{siteId}', '{deploymentId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false)), \rawurlencode(Client::simpleValue($deploymentId, false, false))],
            '/v1/sites/{siteId}/deployments/{deploymentId}'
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
     * Get a site deployment by its unique ID.
     *
     * @param string $siteId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function sitesGetDeployment(string $siteId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{siteId}', '{deploymentId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false)), \rawurlencode(Client::simpleValue($deploymentId, false, false))],
            '/v1/sites/{siteId}/deployments/{deploymentId}'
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
     * Get a site deployment content by its unique ID. The endpoint response
     * return with a 'Content-Disposition: attachment' header that tells the
     * browser to start downloading the file to user downloads directory.
     *
     * @param string $siteId
     * @param string $deploymentId
     * @param ?SitesGetDeploymentDownloadType $type
     * @throws RevenexxException
     * @return string
     */
    public function sitesGetDeploymentDownload(string $siteId, string $deploymentId, ?SitesGetDeploymentDownloadType $type = null): string
    {
        $apiPath = str_replace(
            ['{siteId}', '{deploymentId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false)), \rawurlencode(Client::simpleValue($deploymentId, false, false))],
            '/v1/sites/{siteId}/deployments/{deploymentId}/download'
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
     * Cancel an ongoing site deployment build. If the build is already in
     * progress, it will be stopped and marked as canceled. If the build hasn't
     * started yet, it will be marked as canceled without executing. You cannot
     * cancel builds that have already completed (status 'ready') or failed. The
     * response includes the final build status and details.
     *
     * @param string $siteId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function sitesUpdateDeploymentStatus(string $siteId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{siteId}', '{deploymentId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false)), \rawurlencode(Client::simpleValue($deploymentId, false, false))],
            '/v1/sites/{siteId}/deployments/{deploymentId}/status'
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
     * Get a list of all site logs. You can use the query params to filter your
     * results.
     *
     * @param string $siteId
     * @param ?array $queries
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function sitesListLogs(string $siteId, ?array $queries = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/logs'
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
     * Delete a site log by its unique ID.
     *
     * @param string $siteId
     * @param string $logId
     * @throws RevenexxException
     * @return array
     */
    public function sitesDeleteLog(string $siteId, string $logId): array
    {
        $apiPath = str_replace(
            ['{siteId}', '{logId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false)), \rawurlencode(Client::simpleValue($logId, false, false))],
            '/v1/sites/{siteId}/logs/{logId}'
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
     * Get a site request log by its unique ID.
     *
     * @param string $siteId
     * @param string $logId
     * @throws RevenexxException
     * @return array
     */
    public function sitesGetLog(string $siteId, string $logId): array
    {
        $apiPath = str_replace(
            ['{siteId}', '{logId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false)), \rawurlencode(Client::simpleValue($logId, false, false))],
            '/v1/sites/{siteId}/logs/{logId}'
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
     * Get a list of all variables of a specific site.
     *
     * @param string $siteId
     * @throws RevenexxException
     * @return array
     */
    public function sitesListVariables(string $siteId): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/variables'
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
     * Create a new site variable. These variables can be accessed during build
     * and runtime (server-side rendering) as environment variables.
     *
     * @param string $siteId
     * @param string $key
     * @param string $value
     * @param ?bool $secret
     * @throws RevenexxException
     * @return array
     */
    public function sitesCreateVariable(string $siteId, string $key, string $value, ?bool $secret = null): array
    {
        $apiPath = str_replace(
            ['{siteId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false))],
            '/v1/sites/{siteId}/variables'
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
     * Delete a variable by its unique ID.
     *
     * @param string $siteId
     * @param string $variableId
     * @throws RevenexxException
     * @return array
     */
    public function sitesDeleteVariable(string $siteId, string $variableId): array
    {
        $apiPath = str_replace(
            ['{siteId}', '{variableId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false)), \rawurlencode(Client::simpleValue($variableId, false, false))],
            '/v1/sites/{siteId}/variables/{variableId}'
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
     * Get a variable by its unique ID.
     *
     * @param string $siteId
     * @param string $variableId
     * @throws RevenexxException
     * @return array
     */
    public function sitesGetVariable(string $siteId, string $variableId): array
    {
        $apiPath = str_replace(
            ['{siteId}', '{variableId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false)), \rawurlencode(Client::simpleValue($variableId, false, false))],
            '/v1/sites/{siteId}/variables/{variableId}'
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
     * Update variable by its unique ID.
     *
     * @param string $siteId
     * @param string $variableId
     * @param string $key
     * @param ?bool $secret
     * @param ?string $value
     * @throws RevenexxException
     * @return array
     */
    public function sitesUpdateVariable(string $siteId, string $variableId, string $key, ?bool $secret = null, ?string $value = null): array
    {
        $apiPath = str_replace(
            ['{siteId}', '{variableId}'],
            [\rawurlencode(Client::simpleValue($siteId, false, false)), \rawurlencode(Client::simpleValue($variableId, false, false))],
            '/v1/sites/{siteId}/variables/{variableId}'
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
}
