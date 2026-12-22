<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\PageSite;
use Revenexx\Enums\MenuUpdateRequestSite;
use Revenexx\Enums\PageStatus;
use Revenexx\Enums\PagesDeleted;
use Revenexx\Enums\PageUpdateRequestSite;
use Revenexx\Enums\SeedRequestMode;
use Revenexx\Enums\PagesVocabulariesGetName;

final class PagesTest extends TestCase
{
    private $client;
    private $pages;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->pages = new Pages($this->client);
    }

    public function testMethodPagesLibraryList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesLibraryList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesLibraryDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesMenusList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesMenusUpsert(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesMenusUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesCreate(
            "About us"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesBundles(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesBundles(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPublishSourceTranslations(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesPublishSourceTranslations(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTrashEmpty(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesTrashEmpty(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesDuplicate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesDuplicate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPurge(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesPurge(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesRevisions(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesRevisions(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPopupsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesPopupsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesPopupsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesSeed(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesSettingsSiteList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesSettingsSiteList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesSettingsSiteDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesSettingsSitePut(
            "",
            null
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplateAssignmentsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesTemplateAssignmentsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplateAssignmentsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesTemplatesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesTemplatesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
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
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesVocabulariesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPagesVocabulariesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pages->pagesVocabulariesGet(
            PagesVocabulariesGetName::EDITSTATESTATUSES()
        );

        $this->assertSame($data, $response);
    }

}
