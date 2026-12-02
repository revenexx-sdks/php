<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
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

final class IntegrationsTest extends TestCase
{
    private $client;
    private $integrations;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->integrations = new Integrations($this->client);
    }

    public function testMethodIntegrationsListCredentialTypes(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListCredentialTypes(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetCredentialType(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetCredentialType(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListCredentials(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListCredentials(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsCreateCredential(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsCreateCredential(
            array(),
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsTestCredentialDraft(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsTestCredentialDraft(
            array(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsDeleteCredential(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsDeleteCredential(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetCredential(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetCredential(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsUpdateCredential(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsUpdateCredential(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsTestCredential(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsTestCredential(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListDeadLetters(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListDeadLetters(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetDeadLettersSummary(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetDeadLettersSummary(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsDiscardDeadLetter(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsDiscardDeadLetter(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsReplayDeadLetter(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsReplayDeadLetter(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListNodes(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListNodes(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListNodeVersions(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListNodeVersions(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetNode(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetNode(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetNodeUsage(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetNodeUsage(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListPackages(): void
    {

        $data = array(
            "integrations" => array(),
            "total" => 1);

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListPackages(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsCreatePackage(): void
    {

        $data = array(
            "\$createdAt" => "",
            "\$id" => "",
            "\$updatedAt" => "",
            "buildCommand" => "",
            "buildRuntime" => "",
            "deploymentCreatedAt" => "",
            "deploymentId" => "",
            "enabled" => true,
            "installCommand" => "",
            "installationId" => "",
            "latestDeploymentCreatedAt" => "",
            "latestDeploymentId" => "",
            "latestDeploymentStatus" => "",
            "live" => true,
            "logging" => true,
            "name" => "",
            "providerBranch" => "",
            "providerRepositoryId" => "",
            "providerRootDirectory" => "",
            "providerSilentMode" => true,
            "vars" => array(),
            "vcsPreviewsEnabled" => true,
            "vcsTriggerMode" => "");

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsCreatePackage(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsDeletePackage(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsDeletePackage(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetPackage(): void
    {

        $data = array(
            "\$createdAt" => "",
            "\$id" => "",
            "\$updatedAt" => "",
            "buildCommand" => "",
            "buildRuntime" => "",
            "deploymentCreatedAt" => "",
            "deploymentId" => "",
            "enabled" => true,
            "installCommand" => "",
            "installationId" => "",
            "latestDeploymentCreatedAt" => "",
            "latestDeploymentId" => "",
            "latestDeploymentStatus" => "",
            "live" => true,
            "logging" => true,
            "name" => "",
            "providerBranch" => "",
            "providerRepositoryId" => "",
            "providerRootDirectory" => "",
            "providerSilentMode" => true,
            "vars" => array(),
            "vcsPreviewsEnabled" => true,
            "vcsTriggerMode" => "");

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetPackage(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsUpdatePackage(): void
    {

        $data = array(
            "\$createdAt" => "",
            "\$id" => "",
            "\$updatedAt" => "",
            "buildCommand" => "",
            "buildRuntime" => "",
            "deploymentCreatedAt" => "",
            "deploymentId" => "",
            "enabled" => true,
            "installCommand" => "",
            "installationId" => "",
            "latestDeploymentCreatedAt" => "",
            "latestDeploymentId" => "",
            "latestDeploymentStatus" => "",
            "live" => true,
            "logging" => true,
            "name" => "",
            "providerBranch" => "",
            "providerRepositoryId" => "",
            "providerRootDirectory" => "",
            "providerSilentMode" => true,
            "vars" => array(),
            "vcsPreviewsEnabled" => true,
            "vcsTriggerMode" => "");

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsUpdatePackage(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListPackageDeployments(): void
    {

        $data = array(
            "deployments" => array(),
            "total" => 1);

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListPackageDeployments(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsCreatePackageDeployment(): void
    {

        $data = array(
            "\$createdAt" => "",
            "\$id" => "",
            "\$updatedAt" => "",
            "activate" => true,
            "billingJson" => "",
            "buildDigest" => "",
            "buildDuration" => 1,
            "buildId" => "",
            "buildLogs" => "",
            "buildSize" => 1,
            "entrypoint" => "",
            "gateResultsJson" => "",
            "manifestJson" => "",
            "providerBranch" => "",
            "providerBranchUrl" => "",
            "providerCommitAuthor" => "",
            "providerCommitAuthorUrl" => "",
            "providerCommitHash" => "",
            "providerCommitMessage" => "",
            "providerCommitUrl" => "",
            "providerRepositoryName" => "",
            "providerRepositoryOwner" => "",
            "providerRepositoryUrl" => "",
            "releaseMode" => "",
            "resourceId" => "",
            "resourceType" => "",
            "screenshotDark" => "",
            "screenshotLight" => "",
            "sourceSize" => 1,
            "status" => "waiting",
            "totalSize" => 1,
            "type" => "");

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsCreatePackageDeployment(
            "",
            InputFile::withData('', "image/png")
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsCreatePackageVcsDeployment(): void
    {

        $data = array(
            "\$createdAt" => "",
            "\$id" => "",
            "\$updatedAt" => "",
            "activate" => true,
            "billingJson" => "",
            "buildDigest" => "",
            "buildDuration" => 1,
            "buildId" => "",
            "buildLogs" => "",
            "buildSize" => 1,
            "entrypoint" => "",
            "gateResultsJson" => "",
            "manifestJson" => "",
            "providerBranch" => "",
            "providerBranchUrl" => "",
            "providerCommitAuthor" => "",
            "providerCommitAuthorUrl" => "",
            "providerCommitHash" => "",
            "providerCommitMessage" => "",
            "providerCommitUrl" => "",
            "providerRepositoryName" => "",
            "providerRepositoryOwner" => "",
            "providerRepositoryUrl" => "",
            "releaseMode" => "",
            "resourceId" => "",
            "resourceType" => "",
            "screenshotDark" => "",
            "screenshotLight" => "",
            "sourceSize" => 1,
            "status" => "waiting",
            "totalSize" => 1,
            "type" => "");

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsCreatePackageVcsDeployment(
            "",
            "",
            CubesCreateVcsDeploymentType::BRANCH()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetPackageDeployment(): void
    {

        $data = array(
            "\$createdAt" => "",
            "\$id" => "",
            "\$updatedAt" => "",
            "activate" => true,
            "billingJson" => "",
            "buildDigest" => "",
            "buildDuration" => 1,
            "buildId" => "",
            "buildLogs" => "",
            "buildSize" => 1,
            "entrypoint" => "",
            "gateResultsJson" => "",
            "manifestJson" => "",
            "providerBranch" => "",
            "providerBranchUrl" => "",
            "providerCommitAuthor" => "",
            "providerCommitAuthorUrl" => "",
            "providerCommitHash" => "",
            "providerCommitMessage" => "",
            "providerCommitUrl" => "",
            "providerRepositoryName" => "",
            "providerRepositoryOwner" => "",
            "providerRepositoryUrl" => "",
            "releaseMode" => "",
            "resourceId" => "",
            "resourceType" => "",
            "screenshotDark" => "",
            "screenshotLight" => "",
            "sourceSize" => 1,
            "status" => "waiting",
            "totalSize" => 1,
            "type" => "");

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetPackageDeployment(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListPackageReleases(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListPackageReleases(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsAcceptPackageRelease(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsAcceptPackageRelease(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsRebuildPackageRelease(): void
    {

        $data = array(
            "\$createdAt" => "",
            "\$id" => "",
            "\$updatedAt" => "",
            "activate" => true,
            "billingJson" => "",
            "buildDigest" => "",
            "buildDuration" => 1,
            "buildId" => "",
            "buildLogs" => "",
            "buildSize" => 1,
            "entrypoint" => "",
            "gateResultsJson" => "",
            "manifestJson" => "",
            "providerBranch" => "",
            "providerBranchUrl" => "",
            "providerCommitAuthor" => "",
            "providerCommitAuthorUrl" => "",
            "providerCommitHash" => "",
            "providerCommitMessage" => "",
            "providerCommitUrl" => "",
            "providerRepositoryName" => "",
            "providerRepositoryOwner" => "",
            "providerRepositoryUrl" => "",
            "releaseMode" => "",
            "resourceId" => "",
            "resourceType" => "",
            "screenshotDark" => "",
            "screenshotLight" => "",
            "sourceSize" => 1,
            "status" => "waiting",
            "totalSize" => 1,
            "type" => "");

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsRebuildPackageRelease(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListTenantRuns(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListTenantRuns(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListLatestRuns(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListLatestRuns(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetRunsSummary(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetRunsSummary(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListSchedules(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListSchedules(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListSecrets(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListSecrets(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsCreateSecret(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsCreateSecret(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsDeleteSecret(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsDeleteSecret(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsUpdateSecret(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsUpdateSecret(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListTemplates(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListTemplates(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetTemplate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetTemplate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsInstantiateTemplate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsInstantiateTemplate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetTemplateRequirements(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetTemplateRequirements(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListWorkflows(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListWorkflows(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsCreateWorkflow(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsCreateWorkflow(
            BlobDefinitionVersion::V0DRAFT(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsDeleteWorkflow(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsDeleteWorkflow(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetWorkflow(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetWorkflow(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsUpdateWorkflow(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsUpdateWorkflow(
            "",
            true,
            BlobDefinitionVersion::V0DRAFT(),
            ExecutionMode::ASYNCONLY(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListWorkflowDeadLetters(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListWorkflowDeadLetters(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListRuns(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListRuns(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsCreateRun(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsCreateRun(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetRun(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetRun(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsCancelRun(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsCancelRun(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetRunDetails(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetRunDetails(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetRunHistory(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetRunHistory(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsResumeRun(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsResumeRun(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsRetryRun(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsRetryRun(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsGetRunStackTrace(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsGetRunStackTrace(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListRunSteps(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListRunSteps(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsTerminateRun(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsTerminateRun(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsListTriggers(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsListTriggers(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsCreateTrigger(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsCreateTrigger(
            "",
            "",
            IntegrationsCreateTriggerType::MANUAL()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsRotateTriggerSecret(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsRotateTriggerSecret(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsDeleteTrigger(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsDeleteTrigger(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodIntegrationsUpdateTrigger(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->integrations->integrationsUpdateTrigger(
            "",
            "",
            true,
            IntegrationsCreateTriggerType::MANUAL()
        );

        $this->assertSame($data, $response);
    }

}
