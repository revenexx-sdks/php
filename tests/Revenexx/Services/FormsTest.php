<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\FormStatus;
use Revenexx\Enums\FormSubmissionStatus;
use Revenexx\Enums\FormsSubmissionsPruneStatus;
use Revenexx\Enums\Lang;
use Revenexx\Enums\FormsVocabulariesGetName;

final class FormsTest extends TestCase
{
    private $client;
    private $forms;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->forms = new Forms($this->client);
    }

    public function testMethodFormsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsCreate(
            "Price request"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsBlocks(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsBlocks(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsDefaults(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsDefaults(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsSubmissionsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsSubmissionsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsSubmissionsCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsSubmissionsCreate(
            array(),
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsSubmissionsPrune(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsSubmissionsPrune(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsSubmissionsDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsSubmissionsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsSubmissionsGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsSubmissionsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsSubmissionsUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsSubmissionsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsSummary(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsSummary(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsVocabulariesList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsVocabulariesGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsVocabulariesGet(
            FormsVocabulariesGetName::FORMSTATUSES()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsAfterSubmit(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsAfterSubmit(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsChecklist(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsChecklist(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsFigures(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsFigures(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsPreviewGrant(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsPreviewGrant(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsPreviewGrantsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsPreviewGrantsList(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsPreviewGrantsRevoke(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsPreviewGrantsRevoke(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodFormsShare(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->forms->formsShare(
            ""
        );

        $this->assertSame($data, $response);
    }

}
