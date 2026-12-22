<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\CubesCreateVcsTriggerMode;
use Revenexx\Enums\CubesUpdateVcsTriggerMode;
use Revenexx\Enums\CubesCreateDeploymentReleaseMode;
use Revenexx\Enums\CubesCreateVcsDeploymentType;

class Cubes extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Get a list of all the project's Cubes. You can use the query params to
     * filter your results.
     *
     * @param ?array $queries
     * @param ?string $search
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function cubesList(?array $queries = null, ?string $search = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cubes'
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
     * Create a new Cube.
     *
     * @param string $cubeId
     * @param string $name
     * @param ?bool $enabled
     * @param ?string $installationId
     * @param ?bool $logging
     * @param ?string $providerBranch
     * @param ?string $providerRepositoryId
     * @param ?string $providerRootDirectory
     * @param ?bool $providerSilentMode
     * @param ?CubesCreateVcsTriggerMode $vcsTriggerMode
     * @throws RevenexxException
     * @return array
     */
    public function cubesCreate(string $cubeId, string $name, ?bool $enabled = null, ?string $installationId = null, ?bool $logging = null, ?string $providerBranch = null, ?string $providerRepositoryId = null, ?string $providerRootDirectory = null, ?bool $providerSilentMode = null, ?CubesCreateVcsTriggerMode $vcsTriggerMode = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/cubes'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['cubeId'] = $cubeId;
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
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
     * Delete a Cube by its unique ID.
     *
     * @param string $cubeId
     * @throws RevenexxException
     * @return array
     */
    public function cubesDelete(string $cubeId): array
    {
        $apiPath = str_replace(
            ['{cubeId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false))],
            '/v1/cubes/{cubeId}'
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
     * Get a Cube by its unique ID.
     *
     * @param string $cubeId
     * @throws RevenexxException
     * @return array
     */
    public function cubesGet(string $cubeId): array
    {
        $apiPath = str_replace(
            ['{cubeId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false))],
            '/v1/cubes/{cubeId}'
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
     * Update a Cube by its unique ID.
     *
     * @param string $cubeId
     * @param string $name
     * @param ?bool $enabled
     * @param ?string $installationId
     * @param ?bool $logging
     * @param ?string $providerBranch
     * @param ?string $providerRepositoryId
     * @param ?string $providerRootDirectory
     * @param ?bool $providerSilentMode
     * @param ?CubesUpdateVcsTriggerMode $vcsTriggerMode
     * @throws RevenexxException
     * @return array
     */
    public function cubesUpdate(string $cubeId, string $name, ?bool $enabled = null, ?string $installationId = null, ?bool $logging = null, ?string $providerBranch = null, ?string $providerRepositoryId = null, ?string $providerRootDirectory = null, ?bool $providerSilentMode = null, ?CubesUpdateVcsTriggerMode $vcsTriggerMode = null): array
    {
        $apiPath = str_replace(
            ['{cubeId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false))],
            '/v1/cubes/{cubeId}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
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
     * Get a list of all the Cube's code deployments. You can use the query params
     * to filter your results.
     *
     * @param string $cubeId
     * @param ?array $queries
     * @param ?string $search
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function cubesListDeployments(string $cubeId, ?array $queries = null, ?string $search = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            ['{cubeId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false))],
            '/v1/cubes/{cubeId}/deployments'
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
     * Create a new Cube deployment from a gzipped tar archive of the Cube
     * directory. The build bundles the Cube and submits it as a release for
     * review. The deployment ends `ready` once the release is submitted, or
     * `failed` when it is rejected, with one line per problem in `buildLogs`. The
     * review itself is not reported through this API.
     *
     * @param string $cubeId
     * @param InputFile $code
     * @param ?bool $activate
     * @param ?CubesCreateDeploymentReleaseMode $releaseMode
     * @throws RevenexxException
     * @return array
     */
    public function cubesCreateDeployment(string $cubeId, InputFile $code, ?bool $activate = null, ?CubesCreateDeploymentReleaseMode $releaseMode = null, ?callable $onProgress = null): array
    {
        $apiPath = str_replace(
            ['{cubeId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false))],
            '/v1/cubes/{cubeId}/deployments'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($activate)) {
            $apiParams['activate'] = $activate;
        }
        $apiParams['code'] = $code;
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
     * Create a deployment when a Cube is connected to VCS.
     *
     * This endpoint lets you create a deployment from a branch or commit.
     *
     * @param string $cubeId
     * @param string $reference
     * @param CubesCreateVcsDeploymentType $type
     * @param ?bool $activate
     * @throws RevenexxException
     * @return array
     */
    public function cubesCreateVcsDeployment(string $cubeId, string $reference, CubesCreateVcsDeploymentType $type, ?bool $activate = null): array
    {
        $apiPath = str_replace(
            ['{cubeId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false))],
            '/v1/cubes/{cubeId}/deployments/vcs'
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
     * Get a Cube deployment by its unique ID.
     *
     * @param string $cubeId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function cubesGetDeployment(string $cubeId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{cubeId}', '{deploymentId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false)), \rawurlencode(Client::simpleValue($deploymentId, false, false))],
            '/v1/cubes/{cubeId}/deployments/{deploymentId}'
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
     * List the release rounds of this Cube as the registry holds
     * them: version, round number, state (submitted, candidate,
     * approved, rejected), release mode, gate results, decision
     * deadline, rejection reason and the deployment that opened it.
     *
     * @param string $cubeId
     * @throws RevenexxException
     * @return mixed
     */
    public function cubesListReleases(string $cubeId): mixed
    {
        $apiPath = str_replace(
            ['{cubeId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false))],
            '/v1/cubes/{cubeId}/releases'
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
     * Accept a preview candidate of this Cube after checking it.
     * Without `version` the version of the latest released
     * deployment is accepted; without `rc` its newest candidate
     * round. Only the Cube's vendor can accept, and only a candidate
     * in preview mode.
     *
     * @param string $cubeId
     * @param ?int $rc
     * @param ?string $version
     * @throws RevenexxException
     * @return mixed
     */
    public function cubesAcceptRelease(string $cubeId, ?int $rc = null, ?string $version = null): mixed
    {
        $apiPath = str_replace(
            ['{cubeId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false))],
            '/v1/cubes/{cubeId}/releases/accept'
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
     * Release the source a version of this Cube was built from
     * again, so it is linted and judged again in a new release
     * round. Takes the round's deployment, or the newest deployment
     * whose manifest names this version; `commit` narrows that.
     *
     * @param string $cubeId
     * @param string $version
     * @param ?string $commit
     * @param ?string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function cubesRebuildRelease(string $cubeId, string $version, ?string $commit = null, ?string $deploymentId = null): array
    {
        $apiPath = str_replace(
            ['{cubeId}'],
            [\rawurlencode(Client::simpleValue($cubeId, false, false))],
            '/v1/cubes/{cubeId}/releases/rebuild'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($commit)) {
            $apiParams['commit'] = $commit;
        }
        if (!is_null($deploymentId)) {
            $apiParams['deploymentId'] = $deploymentId;
        }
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
}
