<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\IntegrationsListDeadLettersStatus;
use Revenexx\Enums\Fields;
use Revenexx\Enums\VcsTriggerMode;
use Revenexx\Enums\ReleaseMode;
use Revenexx\Enums\CubesCreateVcsDeploymentType;
use Revenexx\Enums\IntegrationsListTenantRunsStatus;
use Revenexx\Enums\TriggerType;
use Revenexx\Enums\Sort;
use Revenexx\Enums\Direction;
use Revenexx\Enums\IncludeEnum;
use Revenexx\Enums\BlobDefinitionVersion;
use Revenexx\Enums\ExecutionMode;
use Revenexx\Enums\IncludePayloads;
use Revenexx\Enums\IntegrationsCreateTriggerType;

class Integrations extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Returns the latest registered version of each credential type.
     *
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListCredentialTypes(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/credential-types'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the latest registered version of the credential type identified
     * by its namespaced slug.
     *
     * @param string $slug
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetCredentialType(string $slug): array
    {
        $apiPath = str_replace(
            ['{slug}'],
            [(string) $slug],
            '/v1/integrations/credential-types/{slug}'
        );

        $apiParams = [];
        $apiParams['slug'] = $slug;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the current tenant's credential instances, optionally filtered to
     * a single credential type via `?type={slug}`. Secrets are never exposed.
     *
     * @param ?string $type
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListCredentials(?string $type = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/credentials'
        );

        $apiParams = [];

        if (!is_null($type)) {
            $apiParams['type'] = $type;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Validates the submitted `config` against the credential type's declared
     * fields, then stores it encrypted. Returns 201 with the masked instance.
     *
     * An optional `network` routes the credential through one of the tenant's
     * VPN routes (PO-829). It is accepted only for a type that declares which
     * fields a route replaces, and only for an existing route of the kind the
     * type declares; otherwise 422 naming `network`. Those fields are then not
     * required, because the route supplies them.
     *
     * @param array $config
     * @param string $credentialTypeSlug
     * @param string $name
     * @param ?string $network
     * @throws RevenexxException
     * @return array
     */
    public function integrationsCreateCredential(array $config, string $credentialTypeSlug, string $name, ?string $network = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/credentials'
        );

        $apiParams = [];
        $apiParams['config'] = $config;
        $apiParams['credential_type_slug'] = $credentialTypeSlug;
        $apiParams['name'] = $name;
        $apiParams['network'] = $network;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Runs the broker connection test against an inline type + config, before
     * the instance is persisted. Non-blocking. An optional `network` tests
     * through that VPN route, checked as on create; a route that cannot be
     * used answers `ok: false` with its `code`.
     *
     * @param array $config
     * @param string $credentialTypeSlug
     * @param ?string $network
     * @throws RevenexxException
     * @return array
     */
    public function integrationsTestCredentialDraft(array $config, string $credentialTypeSlug, ?string $network = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/credentials/test'
        );

        $apiParams = [];
        $apiParams['config'] = $config;
        $apiParams['credential_type_slug'] = $credentialTypeSlug;
        $apiParams['network'] = $network;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Delete a credential
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function integrationsDeleteCredential(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/integrations/credentials/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Show a credential
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetCredential(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/integrations/credentials/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Updates the name, `config` and/or `network`. When `config` is supplied it
     * is re-validated against the credential type's declared fields; a
     * `network` is checked as on create, and `null` returns the credential to
     * the public internet. A secret left blank keeps the stored one — unless
     * the
     * same edit changes any other value: a stored secret is only sent where it
     * was entered for, so that edit is refused and the secret has to be entered
     * again.
     *
     * @param string $id
     * @param ?array $config
     * @param ?string $name
     * @param ?string $network
     * @throws RevenexxException
     * @return array
     */
    public function integrationsUpdateCredential(string $id, ?array $config = null, ?string $name = null, ?string $network = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/integrations/credentials/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($config)) {
            $apiParams['config'] = $config;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['network'] = $network;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Runs the credential type's connection test in the broker against the
     * stored config and records the outcome on the instance (`last_test_at`,
     * `last_test_ok`, `last_test_message`), so the answer to "do these
     * credentials actually work?" survives a reload — `status` cannot answer
     * that, it only tracks the OAuth refresh lifecycle. The stored config is
     * never modified.
     *
     * `message` — answered and stored alike — is either one string or one
     * sentence per language (`{"de": "…", "en": "…"}`), as the credential
     * type
     * wrote it (PO-400); the reader picks the language. Rows tested before that
     * hold a plain string.
     *
     * An optional `config` tests an edit before it is saved: the stored config
     * with these values laid over it, exactly as an update would merge them — a
     * secret left blank keeps the stored one, unless the same edit changes any
     * other value, which is refused (422). Such a test is recorded only when
     * the values it tried are the stored ones; `recorded` says which it was. It
     * takes the `update` ability rather than `view`, because an overlay that
     * keeps a stored secret and changes where it is sent (a host, a base URL)
     * would otherwise hand that secret to whoever can read the credential.
     *
     * A credential with a `network` is tested through that VPN route
     * (PO-829): the route's current endpoint replaces the fields the type
     * declares, and the stored values are left as they are. An optional
     * `network` tries another route (or `null`, the public internet) the way
     * an edit is tried. A route that cannot be used answers `ok: false` with
     * `code` `VPN_UNAVAILABLE` (its connection is not active) or
     * `VPN_ROUTE_MISSING` (it is gone), and is not recorded: it says nothing
     * about the access data.
     *
     * @param string $id
     * @param ?array $config
     * @throws RevenexxException
     * @return array
     */
    public function integrationsTestCredential(string $id, ?array $config = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/integrations/credentials/{id}/test'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($config)) {
            $apiParams['config'] = $config;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Every trigger firing across the tenant that never became a run, newest
     * first. Optionally narrowed by handling state, by workflow and by a time
     * window.
     *
     * The sibling of `GET /v1/runs`: a firing that produced a run belongs
     * there, one that produced none belongs here. Each row names the workflow
     * it belongs to, which the per-workflow list can leave to the request path
     * and this one cannot.
     *
     * No total is reported — `GET /v1/dead-letters/summary` answers "how many",
     * including the count of those still waiting.
     *
     * @param ?array $status
     * @param ?int $workflowId
     * @param ?string $since
     * @param ?string $until
     * @param ?int $page
     * @param ?int $perPage
     * @param ?string $search
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListDeadLetters(?array $status = null, ?int $workflowId = null, ?string $since = null, ?string $until = null, ?int $page = null, ?int $perPage = null, ?string $search = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/dead-letters'
        );

        $apiParams = [];

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        $apiParams['workflow_id'] = $workflowId;
        $apiParams['since'] = $since;
        $apiParams['until'] = $until;
        $apiParams['page'] = $page;
        $apiParams['per_page'] = $perPage;

        if (!is_null($search)) {
            $apiParams['search'] = $search;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * How many firings never became runs, broken down by handling state, under
     * exactly the narrowing `GET /v1/dead-letters` accepts.
     *
     * `by_status.pending` is the count the studio shows on its Missed runs tab
     * and on the dashboard: the firings still waiting to be sent through or put
     * aside. Every state appears, zeros included, so "none waiting" cannot read
     * as "not loaded yet".
     *
     * @param ?array $status
     * @param ?int $workflowId
     * @param ?string $since
     * @param ?string $until
     * @param ?int $page
     * @param ?int $perPage
     * @param ?string $search
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetDeadLettersSummary(?array $status = null, ?int $workflowId = null, ?string $since = null, ?string $until = null, ?int $page = null, ?int $perPage = null, ?string $search = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/dead-letters/summary'
        );

        $apiParams = [];

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        $apiParams['workflow_id'] = $workflowId;
        $apiParams['since'] = $since;
        $apiParams['until'] = $until;
        $apiParams['page'] = $page;
        $apiParams['per_page'] = $perPage;

        if (!is_null($search)) {
            $apiParams['search'] = $search;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Marks the dead letter `discarded` without starting a run.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function integrationsDiscardDeadLetter(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/integrations/dead-letters/{id}/discard'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Starts a fresh run from the captured trigger payload + handle. Requires
     * the workflow to be runnable again; marks the dead letter `replayed`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function integrationsReplayDeadLetter(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/integrations/dead-letters/{id}/replay'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the registered nodes ordered by `slug` ascending, then
     * semver descending. Optionally filters to a single namespace via the
     * `namespace` query parameter.
     *
     * @param ?string $xnamespace
     * @param ?string $fields
     * @param ?Fields $fieldsBody
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListNodes(?string $xnamespace = null, ?string $fields = null, ?Fields $fieldsBody = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/nodes'
        );

        $apiParams = [];

        if (!is_null($xnamespace)) {
            $apiParams['namespace'] = $xnamespace;
        }

        if (!is_null($fields)) {
            $apiParams['fields'] = $fields;
        }

        if (!is_null($fieldsBody)) {
            $apiParams['fields'] = $fieldsBody;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the registered versions for a given slug, semver-descending.
     * The slug must match at least one stored row, otherwise a 404 is
     * returned — there's no representation for "an empty list of
     * versions". The response intentionally only contains version
     * strings; callers that need the full row should follow up with
     * `GET /nodes/{slug}/{version}`.
     *
     * @param string $slug
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListNodeVersions(string $slug): array
    {
        $apiPath = str_replace(
            ['{slug}'],
            [(string) $slug],
            '/v1/integrations/nodes/{slug}/versions'
        );

        $apiParams = [];
        $apiParams['slug'] = $slug;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns a single node by `(slug, version)`. The version may be the
     * literal string `latest`, in which case the highest semver registered
     * for the slug is returned, or `channel`, in which case the version the
     * tenant's release channel resolves to is returned — what a workflow step
     * pinned to `channel` runs.
     *
     * @param string $slug
     * @param string $version
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetNode(string $slug, string $version): array
    {
        $apiPath = str_replace(
            ['{slug}', '{version}'],
            [(string) $slug, (string) $version],
            '/v1/integrations/nodes/{slug}/{version}'
        );

        $apiParams = [];
        $apiParams['slug'] = $slug;
        $apiParams['version'] = $version;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Counts the workflows, across every tenant, and the templates whose
     * definition uses this version — as numbers only, since they belong to
     * other tenants. The publisher reads this before retiring a version.
     *
     * @param string $slug
     * @param string $version
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetNodeUsage(string $slug, string $version): array
    {
        $apiPath = str_replace(
            ['{slug}', '{version}'],
            [(string) $slug, (string) $version],
            '/v1/integrations/nodes/{slug}/{version}/usage'
        );

        $apiParams = [];
        $apiParams['slug'] = $slug;
        $apiParams['version'] = $version;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Get a list of all the project's integration node packages. You can use the
     * query params to filter your results.
     *
     * @param ?array $queries
     * @param ?string $search
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListPackages(?array $queries = null, ?string $search = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/packages'
        );

        $apiParams = [];

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
        }

        if (!is_null($search)) {
            $apiParams['search'] = $search;
        }

        if (!is_null($total)) {
            $apiParams['total'] = $total;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Create a new integration node package.
     *
     * @param string $integrationId
     * @param string $name
     * @param ?bool $enabled
     * @param ?string $installationId
     * @param ?bool $logging
     * @param ?string $providerBranch
     * @param ?string $providerRepositoryId
     * @param ?string $providerRootDirectory
     * @param ?bool $providerSilentMode
     * @param ?bool $vcsPreviewsEnabled
     * @param ?VcsTriggerMode $vcsTriggerMode
     * @throws RevenexxException
     * @return array
     */
    public function integrationsCreatePackage(string $integrationId, string $name, ?bool $enabled = null, ?string $installationId = null, ?bool $logging = null, ?string $providerBranch = null, ?string $providerRepositoryId = null, ?string $providerRootDirectory = null, ?bool $providerSilentMode = null, ?bool $vcsPreviewsEnabled = null, ?VcsTriggerMode $vcsTriggerMode = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/packages'
        );

        $apiParams = [];
        $apiParams['integrationId'] = $integrationId;
        $apiParams['name'] = $name;

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }

        if (!is_null($installationId)) {
            $apiParams['installationId'] = $installationId;
        }

        if (!is_null($logging)) {
            $apiParams['logging'] = $logging;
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

        if (!is_null($vcsPreviewsEnabled)) {
            $apiParams['vcsPreviewsEnabled'] = $vcsPreviewsEnabled;
        }

        if (!is_null($vcsTriggerMode)) {
            $apiParams['vcsTriggerMode'] = $vcsTriggerMode;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Delete an integration by its unique ID.
     *
     * @param string $packageId
     * @throws RevenexxException
     * @return array
     */
    public function integrationsDeletePackage(string $packageId): array
    {
        $apiPath = str_replace(
            ['{packageId}'],
            [(string) $packageId],
            '/v1/integrations/packages/{packageId}'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Get an integration by its unique ID.
     *
     * @param string $packageId
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetPackage(string $packageId): array
    {
        $apiPath = str_replace(
            ['{packageId}'],
            [(string) $packageId],
            '/v1/integrations/packages/{packageId}'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Update an integration by its unique ID.
     *
     * @param string $packageId
     * @param string $name
     * @param ?bool $enabled
     * @param ?string $installationId
     * @param ?bool $logging
     * @param ?string $providerBranch
     * @param ?string $providerRepositoryId
     * @param ?string $providerRootDirectory
     * @param ?bool $providerSilentMode
     * @param ?bool $vcsPreviewsEnabled
     * @param ?VcsTriggerMode $vcsTriggerMode
     * @throws RevenexxException
     * @return array
     */
    public function integrationsUpdatePackage(string $packageId, string $name, ?bool $enabled = null, ?string $installationId = null, ?bool $logging = null, ?string $providerBranch = null, ?string $providerRepositoryId = null, ?string $providerRootDirectory = null, ?bool $providerSilentMode = null, ?bool $vcsPreviewsEnabled = null, ?VcsTriggerMode $vcsTriggerMode = null): array
    {
        $apiPath = str_replace(
            ['{packageId}'],
            [(string) $packageId],
            '/v1/integrations/packages/{packageId}'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;
        $apiParams['name'] = $name;

        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }

        if (!is_null($installationId)) {
            $apiParams['installationId'] = $installationId;
        }

        if (!is_null($logging)) {
            $apiParams['logging'] = $logging;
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

        if (!is_null($vcsPreviewsEnabled)) {
            $apiParams['vcsPreviewsEnabled'] = $vcsPreviewsEnabled;
        }

        if (!is_null($vcsTriggerMode)) {
            $apiParams['vcsTriggerMode'] = $vcsTriggerMode;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Get a list of all the integration's code deployments. You can use the query
     * params to filter your results.
     *
     * @param string $packageId
     * @param ?array $queries
     * @param ?string $search
     * @param ?bool $total
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListPackageDeployments(string $packageId, ?array $queries = null, ?string $search = null, ?bool $total = null): array
    {
        $apiPath = str_replace(
            ['{packageId}'],
            [(string) $packageId],
            '/v1/integrations/packages/{packageId}/deployments'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;

        if (!is_null($queries)) {
            $apiParams['queries'] = $queries;
        }

        if (!is_null($search)) {
            $apiParams['search'] = $search;
        }

        if (!is_null($total)) {
            $apiParams['total'] = $total;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Create a new integration deployment from a gzipped tar archive of the node
     * package directory. The build publishes the package and registers the
     * version in the integrations registry as a release round.
     *
     * @param string $packageId
     * @param InputFile $code
     * @param ?bool $activate
     * @param ?ReleaseMode $releaseMode
     * @throws RevenexxException
     * @return array
     */
    public function integrationsCreatePackageDeployment(string $packageId, InputFile $code, ?bool $activate = null, ?ReleaseMode $releaseMode = null, ?callable $onProgress = null): array
    {
        $apiPath = str_replace(
            ['{packageId}'],
            [(string) $packageId],
            '/v1/integrations/packages/{packageId}/deployments'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;
        $apiParams['code'] = $code;

        if (!is_null($activate)) {
            $apiParams['activate'] = $activate;
        }

        if (!is_null($releaseMode)) {
            $apiParams['releaseMode'] = $releaseMode;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'multipart/form-data';
        // The API takes one multipart body per upload. It has no chunked or
        // resumable protocol — no content-range, no upload id, no per-chunk
        // endpoint — so the whole file always goes in a single request.
        $size = 0;
        $mimeType = null;
        $postedName = null;
        if (empty($code->getPath() ?? null)) {
            $size = strlen($code->getData());
            $mimeType = $code->getMimeType();
            $postedName = $code->getFilename();
            $apiParams['code'] = new \CURLFile('data://' . $mimeType . ';base64,' . base64_encode($code->getData()), $mimeType, $postedName);
        } else {
            $size = filesize($code->getPath());
            $mimeType = $code->getMimeType() ?? mime_content_type($code->getPath());
            $postedName = $code->getFilename() ?? basename($code->getPath());
            $apiParams['code'] = new \CURLFile($code->getPath(), $mimeType, $postedName);
        }

        $response = $this->client->call(Client::METHOD_POST, $apiPath, [
            'content-type' => 'multipart/form-data',
            ], $apiParams);

        if ($onProgress !== null) {
            $onProgress([
                '$id' => $response['$id'] ?? null,
                'progress' => 100,
                'sizeUploaded' => $size,
                'chunksTotal' => 1,
                'chunksUploaded' => 1,
            ]);
        }

        return $response;

    }

    /**
     * Create a deployment when an integration is connected to VCS.
     *
     * This endpoint lets you create a deployment from a branch or commit.
     *
     * @param string $packageId
     * @param string $reference
     * @param CubesCreateVcsDeploymentType $type
     * @param ?bool $activate
     * @throws RevenexxException
     * @return array
     */
    public function integrationsCreatePackageVcsDeployment(string $packageId, string $reference, CubesCreateVcsDeploymentType $type, ?bool $activate = null): array
    {
        $apiPath = str_replace(
            ['{packageId}'],
            [(string) $packageId],
            '/v1/integrations/packages/{packageId}/deployments/vcs'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;
        $apiParams['reference'] = $reference;
        $apiParams['type'] = $type;

        if (!is_null($activate)) {
            $apiParams['activate'] = $activate;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Get an integration deployment by its unique ID.
     *
     * @param string $packageId
     * @param string $deploymentId
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetPackageDeployment(string $packageId, string $deploymentId): array
    {
        $apiPath = str_replace(
            ['{packageId}', '{deploymentId}'],
            [(string) $packageId, (string) $deploymentId],
            '/v1/integrations/packages/{packageId}/deployments/{deploymentId}'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;
        $apiParams['deploymentId'] = $deploymentId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * List the release rounds of this integration as the
     * integrations registry holds them: version, round number,
     * state (submitted, candidate, approved, rejected), release
     * mode, gate results, decision deadline and rejection reason.
     *
     * @param string $packageId
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListPackageReleases(string $packageId): array
    {
        $apiPath = str_replace(
            ['{packageId}'],
            [(string) $packageId],
            '/v1/integrations/packages/{packageId}/releases'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Accept a preview candidate of this integration after checking
     * it. Without `version` the version of the latest registered
     * deployment is accepted; without `rc` its newest candidate
     * round. Only the integration's vendor can accept, and only a
     * candidate in preview mode.
     *
     * @param string $packageId
     * @param ?int $rc
     * @param ?string $version
     * @throws RevenexxException
     * @return array
     */
    public function integrationsAcceptPackageRelease(string $packageId, ?int $rc = null, ?string $version = null): array
    {
        $apiPath = str_replace(
            ['{packageId}'],
            [(string) $packageId],
            '/v1/integrations/packages/{packageId}/releases/accept'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;

        if (!is_null($rc)) {
            $apiParams['rc'] = $rc;
        }

        if (!is_null($version)) {
            $apiParams['version'] = $version;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Rebuild the source a release of this integration was built
     * from, so its release gates run again and a new release round
     * opens. Picks the newest deployment whose manifest names this
     * version; `commit` narrows it to that commit.
     *
     * @param string $packageId
     * @param string $version
     * @param ?string $commit
     * @throws RevenexxException
     * @return array
     */
    public function integrationsRebuildPackageRelease(string $packageId, string $version, ?string $commit = null): array
    {
        $apiPath = str_replace(
            ['{packageId}'],
            [(string) $packageId],
            '/v1/integrations/packages/{packageId}/releases/rebuild'
        );

        $apiParams = [];
        $apiParams['packageId'] = $packageId;
        $apiParams['version'] = $version;

        if (!is_null($commit)) {
            $apiParams['commit'] = $commit;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Newest first, across every workflow the tenant owns, and optionally in
     * another order — by when a run started, or by how long it took. Optionally
     * narrowed by outcome, by the kind of trigger that
     * started the run, by workflow, and by a time window; the filters narrow
     * together, and the order applies to what they left.
     *
     * The rows are leaner than the per-workflow list's: a run's `result` and
     * captured trigger payload are not included, because they can run to
     * megabytes each. Read them from `GET /workflows/{workflowId}/runs/{runId}`.
     *
     * No total is reported. `GET /v1/runs/summary` answers "how many", and
     * answers it under the same narrowing — a page cannot, and pretending
     * otherwise is what made clients read every page to count.
     *
     * @param ?array $status
     * @param ?int $workflowId
     * @param ?string $since
     * @param ?string $until
     * @param ?int $page
     * @param ?int $perPage
     * @param ?TriggerType $triggerType
     * @param ?string $search
     * @param ?Sort $sort
     * @param ?Direction $direction
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListTenantRuns(?array $status = null, ?int $workflowId = null, ?string $since = null, ?string $until = null, ?int $page = null, ?int $perPage = null, ?TriggerType $triggerType = null, ?string $search = null, ?Sort $sort = null, ?Direction $direction = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/runs'
        );

        $apiParams = [];

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        $apiParams['workflow_id'] = $workflowId;
        $apiParams['since'] = $since;
        $apiParams['until'] = $until;
        $apiParams['page'] = $page;
        $apiParams['per_page'] = $perPage;
        $apiParams['trigger_type'] = $triggerType;
        $apiParams['search'] = $search;
        $apiParams['sort'] = $sort;
        $apiParams['direction'] = $direction;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * One row per workflow that has ever run — its most recent run — newest
     * workflow first. Workflows that have never run are absent rather than
     * present-and-empty.
     *
     * Its own endpoint because it is a different question from the feed, not a
     * page of it. `specs/workflows.md` AC-4 promises a row says how its workflow
     * last ran, and that a workflow which never ran claims no outcome at all —
     * so reading it off the first page of the tenant's runs would make a
     * workflow whose last run happens to be older than a hundred others claim it
     * had never run, which is the mirror of the lie that criterion forbids.
     *
     * Unpaged: there is at most one row per workflow, the same bound
     * `GET /v1/workflows` already lives with.
     *
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListLatestRuns(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/runs/latest-per-workflow'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * How many runs the tenant has, broken down by outcome, under exactly the
     * narrowing `GET /v1/runs` accepts — so a figure and the list beside it can
     * never disagree.
     *
     * Separate from the list on purpose. Coupling "how many" to "which page" is
     * what made clients read every page to count, and a tenant-wide COUNT on a
     * list that refreshes itself every few seconds is the most expensive query
     * this surface could ask for. Asked on its own, it can be asked less often.
     *
     * Every status is present, zeros included. An absent key would leave "none
     * of those" and "not loaded" reading alike, which is the confusion these
     * figures exist to remove.
     *
     * @param ?array $status
     * @param ?int $workflowId
     * @param ?string $since
     * @param ?string $until
     * @param ?int $page
     * @param ?int $perPage
     * @param ?TriggerType $triggerType
     * @param ?string $search
     * @param ?Sort $sort
     * @param ?Direction $direction
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetRunsSummary(?array $status = null, ?int $workflowId = null, ?string $since = null, ?string $until = null, ?int $page = null, ?int $perPage = null, ?TriggerType $triggerType = null, ?string $search = null, ?Sort $sort = null, ?Direction $direction = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/runs/summary'
        );

        $apiParams = [];

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        $apiParams['workflow_id'] = $workflowId;
        $apiParams['since'] = $since;
        $apiParams['until'] = $until;
        $apiParams['page'] = $page;
        $apiParams['per_page'] = $perPage;
        $apiParams['trigger_type'] = $triggerType;
        $apiParams['search'] = $search;
        $apiParams['sort'] = $sort;
        $apiParams['direction'] = $direction;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Every `schedule` trigger across every workflow, and nothing else — a
     * webhook or a manual trigger is not a schedule and is not listed.
     *
     * Served whole rather than paged, like the tenant's workflows and
     * credentials: there is one row per schedule, the page that shows them
     * narrows and sorts them in the browser, and a count of what is live is only
     * true if it covers all of them. `meta` therefore describes the whole
     * tenant, not a page.
     *
     * @param ?bool $active
     * @param ?string $timezone
     * @param ?int $nextFireCount
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListSchedules(?bool $active = null, ?string $timezone = null, ?int $nextFireCount = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/schedules'
        );

        $apiParams = [];
        $apiParams['active'] = $active;
        $apiParams['timezone'] = $timezone;
        $apiParams['next_fire_count'] = $nextFireCount;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the alphabetically sorted secrets of the current tenant in `data`
     * —
     * key plus timestamps, never the value. `updated_at` is when the value was
     * last written, which is what "when was this last rotated" asks for;
     * overwriting a secret with the same plaintext still counts as a write.
     *
     * Replaces the earlier `{"keys": [...]}` envelope. Every consumer of this
     * endpoint is first-party and reads `data`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListSecrets(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/secrets'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Upserts a secret value for the given key within the current tenant.
     * Returns 201 on creation, 200 on update. The value is never echoed back.
     *
     * @param string $key
     * @param string $value
     * @throws RevenexxException
     * @return array
     */
    public function integrationsCreateSecret(string $key, string $value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/secrets'
        );

        $apiParams = [];
        $apiParams['key'] = $key;
        $apiParams['value'] = $value;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Removes the secret identified by `{key}` for the current tenant. The
     * lookup is explicitly scoped to the current tenant, so a key belonging
     * to another tenant — or one that does not exist at all — yields a 404
     * without leaking existence either way.
     *
     * @param string $key
     * @throws RevenexxException
     * @return array
     */
    public function integrationsDeleteSecret(string $key): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [(string) $key],
            '/v1/integrations/secrets/{key}'
        );

        $apiParams = [];
        $apiParams['key'] = $key;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Replaces the value of an existing secret. The key is immutable — create
     * a new secret and delete the old one if you need to rename a key. Returns
     * 404 if the key does not exist for the current tenant.
     *
     * @param string $key
     * @param string $value
     * @throws RevenexxException
     * @return array
     */
    public function integrationsUpdateSecret(string $key, string $value): array
    {
        $apiPath = str_replace(
            ['{key}'],
            [(string) $key],
            '/v1/integrations/secrets/{key}'
        );

        $apiParams = [];
        $apiParams['key'] = $key;
        $apiParams['value'] = $value;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the latest registered version of each template, without the
     * (heavy) embedded workflow `definition` blob — that ships on `show`, or
     * here
     * with `include=definition`.
     *
     * `include=definition` returns each template in the same shape `show` does,
     * so a gallery can read the definitions behind several cards in one request
     * instead of one request per card. It has to name the templates it wants via
     * `slugs`: the definitions are the heavy part, and a batch over the whole
     * catalogue is the very answer this exists to avoid. A slug nobody published
     * is left out rather than refused, and an empty `slugs` is an empty answer.
     *
     * @param ?string $xinclude
     * @param ?string $slugs
     * @param ?IncludeEnum $includeBody
     * @param ?string $slugsBody
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListTemplates(?string $xinclude = null, ?string $slugs = null, ?IncludeEnum $includeBody = null, ?string $slugsBody = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/templates'
        );

        $apiParams = [];

        if (!is_null($xinclude)) {
            $apiParams['include'] = $xinclude;
        }

        if (!is_null($slugs)) {
            $apiParams['slugs'] = $slugs;
        }

        if (!is_null($includeBody)) {
            $apiParams['include'] = $includeBody;
        }
        $apiParams['slugs'] = $slugsBody;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the latest registered version of the template identified by its
     * namespaced slug, including the embedded workflow `definition` used to
     * instantiate a new workflow.
     *
     * @param string $slug
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetTemplate(string $slug): array
    {
        $apiPath = str_replace(
            ['{slug}'],
            [(string) $slug],
            '/v1/integrations/templates/{slug}'
        );

        $apiParams = [];
        $apiParams['slug'] = $slug;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Creates a new workflow (and its triggers) for the current tenant from the
     * template's blueprint. Trigger handles are regenerated so repeated installs
     * never collide; the workflow and all triggers start inactive. Returns the
     * created workflow.
     *
     * @param string $slug
     * @param ?array $credentialBindings
     * @param ?string $name
     * @throws RevenexxException
     * @return array
     */
    public function integrationsInstantiateTemplate(string $slug, ?array $credentialBindings = null, ?string $name = null): array
    {
        $apiPath = str_replace(
            ['{slug}'],
            [(string) $slug],
            '/v1/integrations/templates/{slug}/instantiate'
        );

        $apiParams = [];
        $apiParams['slug'] = $slug;

        if (!is_null($credentialBindings)) {
            $apiParams['credential_bindings'] = $credentialBindings;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Lists the credential types and secret keys the template's workflow
     * references, cross-referenced against the current tenant (how many
     * credential instances already exist, whether each secret key is stored) so
     * an install UI can have the user provision what is missing first.
     *
     * @param string $slug
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetTemplateRequirements(string $slug): array
    {
        $apiPath = str_replace(
            ['{slug}'],
            [(string) $slug],
            '/v1/integrations/templates/{slug}/requirements'
        );

        $apiParams = [];
        $apiParams['slug'] = $slug;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the workflows owned by the current tenant, ordered by name.
     *
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListWorkflows(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/workflows'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Persists a new workflow under the current tenant. The `name` must be
     * unique within the tenant. The `blob` is validated against the schema
     * registered for the supplied `blob_definition_version`.
     *
     * @param BlobDefinitionVersion $blobDefinitionVersion
     * @param string $name
     * @param ?bool $active
     * @param ?array $blob
     * @param ?string $description
     * @param ?ExecutionMode $executionMode
     * @param ?array $triggers
     * @throws RevenexxException
     * @return array
     */
    public function integrationsCreateWorkflow(BlobDefinitionVersion $blobDefinitionVersion, string $name, ?bool $active = null, ?array $blob = null, ?string $description = null, ?ExecutionMode $executionMode = null, ?array $triggers = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/integrations/workflows'
        );

        $apiParams = [];
        $apiParams['blob_definition_version'] = $blobDefinitionVersion;
        $apiParams['name'] = $name;

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }

        if (!is_null($blob)) {
            $apiParams['blob'] = $blob;
        }
        $apiParams['description'] = $description;

        if (!is_null($executionMode)) {
            $apiParams['execution_mode'] = $executionMode;
        }

        if (!is_null($triggers)) {
            $apiParams['triggers'] = $triggers;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Removes the workflow identified by `{id}` for the current tenant.
     * Associated history rows are removed via cascade.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function integrationsDeleteWorkflow(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/integrations/workflows/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns a single workflow by id within the current tenant.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetWorkflow(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/integrations/workflows/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Performs a full-replace update of the workflow with the given id. All
     * domain fields are required. The `revision` counter is incremented
     * exactly when the supplied `blob` differs from the stored one, in which
     * case the previous revision is snapshotted into the workflow history.
     *
     * @param string $id
     * @param bool $active
     * @param BlobDefinitionVersion $blobDefinitionVersion
     * @param ExecutionMode $executionMode
     * @param string $name
     * @param ?array $blob
     * @param ?string $description
     * @param ?array $triggers
     * @throws RevenexxException
     * @return array
     */
    public function integrationsUpdateWorkflow(string $id, bool $active, BlobDefinitionVersion $blobDefinitionVersion, ExecutionMode $executionMode, string $name, ?array $blob = null, ?string $description = null, ?array $triggers = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/integrations/workflows/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['active'] = $active;
        $apiParams['blob_definition_version'] = $blobDefinitionVersion;
        $apiParams['execution_mode'] = $executionMode;
        $apiParams['name'] = $name;

        if (!is_null($blob)) {
            $apiParams['blob'] = $blob;
        }
        $apiParams['description'] = $description;

        if (!is_null($triggers)) {
            $apiParams['triggers'] = $triggers;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Newest first. Only firings for the addressed workflow, scoped to the
     * authenticated tenant.
     *
     * @param string $workflowId
     * @param ?int $page
     * @param ?int $perPage
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListWorkflowDeadLetters(string $workflowId, ?int $page = null, ?int $perPage = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}'],
            [(string) $workflowId],
            '/v1/integrations/workflows/{workflowId}/dead-letters'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['page'] = $page;
        $apiParams['per_page'] = $perPage;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns all runs for the workflow, newest first unless another order is
     * asked for — by when a run started, or by how long it took. The orders and
     * their names are the tenant-wide feed's (`GET /v1/runs`), and so is
     * `trigger_type`: the kind of trigger that started a run, null when that
     * trigger has since been deleted or the run predates it being recorded.
     * It narrows by outcome and by trigger kind with the feed's parameters too,
     * and the total counts what the narrowing leaves.
     *
     * @param string $workflowId
     * @param ?int $page
     * @param ?int $perPage
     * @param ?array $status
     * @param ?TriggerType $triggerType
     * @param ?Sort $sort
     * @param ?Direction $direction
     * @param ?string $workflowIdQuery
     * @param ?string $since
     * @param ?string $until
     * @param ?string $search
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListRuns(string $workflowId, ?int $page = null, ?int $perPage = null, ?array $status = null, ?TriggerType $triggerType = null, ?Sort $sort = null, ?Direction $direction = null, ?string $workflowIdQuery = null, ?string $since = null, ?string $until = null, ?string $search = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}'],
            [(string) $workflowId],
            '/v1/integrations/workflows/{workflowId}/runs'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['page'] = $page;
        $apiParams['per_page'] = $perPage;

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        $apiParams['trigger_type'] = $triggerType;
        $apiParams['sort'] = $sort;
        $apiParams['direction'] = $direction;

        if (!is_null($workflowIdQuery)) {
            $apiParams['workflow_id'] = $workflowIdQuery;
        }

        if (!is_null($since)) {
            $apiParams['since'] = $since;
        }

        if (!is_null($until)) {
            $apiParams['until'] = $until;
        }

        if (!is_null($search)) {
            $apiParams['search'] = $search;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Execution behavior depends on workflow `execution_mode` and optional
     * request `mode`:
     *
     * - Async: starts the run and returns HTTP 202 with status `running`.
     * - Sync: waits for worker completion and returns HTTP 200/422/504/503
     *   with the final outcome.
     *
     * For `caller_decides`, omitting `mode` defaults to async execution.
     *
     * @param string $workflowId
     * @param ?string $mode
     * @param ?string $triggerHandle
     * @param ?array $triggerPayload
     * @throws RevenexxException
     * @return array
     */
    public function integrationsCreateRun(string $workflowId, ?string $mode = null, ?string $triggerHandle = null, ?array $triggerPayload = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}'],
            [(string) $workflowId],
            '/v1/integrations/workflows/{workflowId}/runs'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;

        if (!is_null($mode)) {
            $apiParams['mode'] = $mode;
        }

        if (!is_null($triggerHandle)) {
            $apiParams['trigger_handle'] = $triggerHandle;
        }

        if (!is_null($triggerPayload)) {
            $apiParams['trigger_payload'] = $triggerPayload;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the current state of a workflow run. If the run is still
     * in progress, the worker is polled for the latest Temporal status.
     *
     * @param string $workflowId
     * @param string $runId
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetRun(string $workflowId, string $runId): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{runId}'],
            [(string) $workflowId, (string) $runId],
            '/v1/integrations/workflows/{workflowId}/runs/{runId}'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['runId'] = $runId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Requests graceful cancellation of a still-running run: Temporal delivers a
     * cancellation signal to the workflow, which may run cleanup before closing.
     * The run stays `running` until the next status reconcile flips it to
     * `cancelled`, so this returns HTTP 202.
     *
     * @param string $workflowId
     * @param string $runId
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function integrationsCancelRun(string $workflowId, string $runId, ?string $reason = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{runId}'],
            [(string) $workflowId, (string) $runId],
            '/v1/integrations/workflows/{workflowId}/runs/{runId}/cancel'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['runId'] = $runId;
        $apiParams['reason'] = $reason;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns the execution description (status, timing, history length,
     * parent linkage) via {@see WorkflowExecutionInspector}. The inspector
     * transparently routes between a live Temporal call and the local
     * snapshot taken when the run reached a terminal status; the response
     * carries a `source` field of `"temporal"` or `"snapshot"` so clients
     * know which view they are seeing.
     *
     * @param string $workflowId
     * @param string $runId
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetRunDetails(string $workflowId, string $runId): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{runId}'],
            [(string) $workflowId, (string) $runId],
            '/v1/integrations/workflows/{workflowId}/runs/{runId}/details'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['runId'] = $runId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Returns one page of history events via {@see WorkflowExecutionInspector}.
     * Like the details endpoint, the response is hybrid-routed and carries
     * a `source` field. The `next_page_token` is opaque (source-tagged with
     * `tmp:` or `snp:`); pass it verbatim to the next call. Note that
     * switching sources mid-pagination resets to page 1 (the response's
     * `source` will change), which the client should treat as a fresh
     * pagination.
     *
     * @param string $workflowId
     * @param string $runId
     * @param ?string $pageToken
     * @param ?int $pageSize
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetRunHistory(string $workflowId, string $runId, ?string $pageToken = null, ?int $pageSize = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{runId}'],
            [(string) $workflowId, (string) $runId],
            '/v1/integrations/workflows/{workflowId}/runs/{runId}/history'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['runId'] = $runId;
        $apiParams['page_token'] = $pageToken;
        $apiParams['page_size'] = $pageSize;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Resets the underlying Temporal execution to the workflow-task boundary
     * before the failed step and re-drives it: already-completed steps keep
     * their results, the failed step and everything downstream re-execute. The
     * resumed run is tracked as a new run linked via `resumed_from_run_id`.
     *
     * @param string $workflowId
     * @param string $runId
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function integrationsResumeRun(string $workflowId, string $runId, ?string $reason = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{runId}'],
            [(string) $workflowId, (string) $runId],
            '/v1/integrations/workflows/{workflowId}/runs/{runId}/resume'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['runId'] = $runId;
        $apiParams['reason'] = $reason;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Starts a fresh run from the inputs (trigger payload + trigger handle) of
     * an existing run, linking the new run to its source via
     * `retried_from_run_id`. The source run may be in any state; the re-run
     * always executes against the workflow's currently-built bundle and runs
     * asynchronously.
     *
     * @param string $workflowId
     * @param string $runId
     * @throws RevenexxException
     * @return array
     */
    public function integrationsRetryRun(string $workflowId, string $runId): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{runId}'],
            [(string) $workflowId, (string) $runId],
            '/v1/integrations/workflows/{workflowId}/runs/{runId}/retry'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['runId'] = $runId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Issues the built-in `__stack_trace` query against the workflow worker
     * and returns the formatted stack trace as plain text. Only meaningful
     * while the run is still executing; terminal runs return 409.
     *
     * This is where the *workflow* is suspended, not where a step failed. For
     * the latter, a failed step's `error.frames` on the steps endpoint names
     * the line the node's author wrote.
     *
     * @param string $workflowId
     * @param string $runId
     * @throws RevenexxException
     * @return array
     */
    public function integrationsGetRunStackTrace(string $workflowId, string $runId): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{runId}'],
            [(string) $workflowId, (string) $runId],
            '/v1/integrations/workflows/{workflowId}/runs/{runId}/stack-trace'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['runId'] = $runId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Projects the run's flat Temporal history into an ordered list of node
     * executions (one per scheduling, so a looped node yields one step per
     * iteration) for the step-through replay inspector: per node the status,
     * timing, duration, decoded input/config/output and any error. Like the
     * history endpoint the response is hybrid-routed and carries a `source`
     * field (`snapshot` for terminal snapshotted runs, `temporal` for live
     * reads). Node ids match the workflow blob's canvas node ids.
     *
     * A failed step's `error` carries the failure's `code` (as `type`) and a
     * bounded `message`, and never a stack trace. Where the failure came from
     * a node's own code it also carries `frames`: the author's file relative
     * to the package it belongs to, a 1-based line and column, and the
     * function name where one was recorded, innermost first. Only frames
     * inside a node package appear. `frames` is absent where the failure
     * produced none, or where the artifact the run executed has no source map
     * stored — which is the case for every run recorded before this existed.
     *
     * A step skipped because a branch of a split delivered nothing — a dead
     * end, after which the merger closing that split and every step behind it
     * do not run — comes back as an entry of its own after the steps that ran:
     * `status` `skipped`, `skip_reason` `dead_end`, `dead_end_branch` the
     * 1-based position of the dead branch among the connections leaving the
     * splitter port, `dead_end_splitter` that port as `{node_id, port}` (the
     * node id may be a trigger handle), and every other field null. Such an
     * entry names a node of the workflow as the run executed it, with that
     * node's slug from then (a node deleted or renamed since keeps its entry),
     * never one that also ran in the same run, and appears once the run has
     * completed; runs recorded before this existed have none.
     *
     * @param string $workflowId
     * @param string $runId
     * @param ?IncludePayloads $includePayloads
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListRunSteps(string $workflowId, string $runId, ?IncludePayloads $includePayloads = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{runId}'],
            [(string) $workflowId, (string) $runId],
            '/v1/integrations/workflows/{workflowId}/runs/{runId}/steps'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['runId'] = $runId;
        $apiParams['include_payloads'] = $includePayloads;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Forcefully terminates a still-running run with no cleanup and flips it to
     * `terminated` immediately.
     *
     * @param string $workflowId
     * @param string $runId
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function integrationsTerminateRun(string $workflowId, string $runId, ?string $reason = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{runId}'],
            [(string) $workflowId, (string) $runId],
            '/v1/integrations/workflows/{workflowId}/runs/{runId}/terminate'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['runId'] = $runId;
        $apiParams['reason'] = $reason;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * List triggers for a workflow
     *
     * @param string $workflowId
     * @param ?int $nextFireCount
     * @throws RevenexxException
     * @return array
     */
    public function integrationsListTriggers(string $workflowId, ?int $nextFireCount = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}'],
            [(string) $workflowId],
            '/v1/integrations/workflows/{workflowId}/triggers'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;

        if (!is_null($nextFireCount)) {
            $apiParams['next_fire_count'] = $nextFireCount;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Create a trigger
     *
     * @param string $workflowId
     * @param string $handle
     * @param IntegrationsCreateTriggerType $type
     * @param ?bool $active
     * @param ?array $config
     * @param ?string $name
     * @throws RevenexxException
     * @return array
     */
    public function integrationsCreateTrigger(string $workflowId, string $handle, IntegrationsCreateTriggerType $type, ?bool $active = null, ?array $config = null, ?string $name = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}'],
            [(string) $workflowId],
            '/v1/integrations/workflows/{workflowId}/triggers'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['handle'] = $handle;
        $apiParams['type'] = $type;

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['config'] = $config;
        $apiParams['name'] = $name;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Generates a fresh ingest secret on the trigger's ingress endpoint. The
     * previous secret stops working immediately. Only available for webhook
     * triggers that are exposed via the inbound ingress (`config.public`).
     *
     * @param string $workflowId
     * @param string $triggerHandle
     * @throws RevenexxException
     * @return array
     */
    public function integrationsRotateTriggerSecret(string $workflowId, string $triggerHandle): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{triggerHandle}'],
            [(string) $workflowId, (string) $triggerHandle],
            '/v1/integrations/workflows/{workflowId}/triggers/{triggerHandle}/rotate-secret'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['triggerHandle'] = $triggerHandle;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Delete a trigger
     *
     * @param string $workflowId
     * @param string $triggerId
     * @throws RevenexxException
     * @return array
     */
    public function integrationsDeleteTrigger(string $workflowId, string $triggerId): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{triggerId}'],
            [(string) $workflowId, (string) $triggerId],
            '/v1/integrations/workflows/{workflowId}/triggers/{triggerId}'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['triggerId'] = $triggerId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Update a trigger
     *
     * @param string $workflowId
     * @param string $triggerId
     * @param bool $active
     * @param IntegrationsCreateTriggerType $type
     * @param ?array $config
     * @param ?string $name
     * @throws RevenexxException
     * @return array
     */
    public function integrationsUpdateTrigger(string $workflowId, string $triggerId, bool $active, IntegrationsCreateTriggerType $type, ?array $config = null, ?string $name = null): array
    {
        $apiPath = str_replace(
            ['{workflowId}', '{triggerId}'],
            [(string) $workflowId, (string) $triggerId],
            '/v1/integrations/workflows/{workflowId}/triggers/{triggerId}'
        );

        $apiParams = [];
        $apiParams['workflowId'] = $workflowId;
        $apiParams['triggerId'] = $triggerId;
        $apiParams['active'] = $active;
        $apiParams['type'] = $type;
        $apiParams['config'] = $config;
        $apiParams['name'] = $name;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
