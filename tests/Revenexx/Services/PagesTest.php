<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\PageStatus;
use Revenexx\Enums\Deleted;
use Revenexx\Enums\PagesSeedMode;
use Revenexx\Enums\PagesVocabulariesGetName;

final class PagesTest extends TestCase
{
    private $client;
    private $pages;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->pages = new Pages($this->client);
    }

    public function testMethodPagesLibraryList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesLibraryList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesLibraryDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesLibraryDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesLibraryGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesLibraryGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesLibraryUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesLibraryUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesMenusList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesMenusList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesMenusUpsert(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesMenusUpsert(
            "Main navigation",
            "main"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesMenusDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesMenusDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesMenusGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesMenusGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesMenusUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesMenusUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesCreate(
            "About us"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesBundles(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesBundles(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesPublishSourceTranslations(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesPublishSourceTranslations(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesTrashEmpty(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesTrashEmpty(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesDuplicate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesDuplicate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesPurge(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesPurge(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesRestore(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPagesRevisions(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPagesRevisions(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPopupsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPopupsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPopupsCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPopupsCreate(
            "Newsletter-Anmeldung Herbst"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPopupsUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesPopupsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesSeed(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesSeed(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesSettingsSiteList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesSettingsSiteList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesSettingsSiteDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesSettingsSiteDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesSettingsSiteGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesSettingsSiteGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesSettingsSitePut(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesSettingsSitePut(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplateAssignmentsList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesTemplateAssignmentsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplateAssignmentsDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesTemplateAssignmentsDelete(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplateAssignmentsPut(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesTemplateAssignmentsPut(
            "",
            "",
            "product-detail"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplatesList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesTemplatesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplatesDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesTemplatesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplatesGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesTemplatesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplatesPatch(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesTemplatesPatch(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplatesUpdate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesTemplatesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesVocabulariesList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesVocabulariesGet(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->pages->pagesVocabulariesGet(
            PagesVocabulariesGetName::EDITSTATESTATUSES()
        );

        $this->assertSame($data, $response);
    }

}
