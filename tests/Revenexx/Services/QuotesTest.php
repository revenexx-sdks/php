<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\QuotesListOrigin;
use Revenexx\Enums\CopyQuoteRequestParts;
use Revenexx\Enums\Audience;
use Revenexx\Enums\QuotesVocabularyName;

final class QuotesTest extends TestCase
{
    private $client;
    private $quotes;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->quotes = new Quotes($this->client);
    }

    public function testMethodQuotesOpenItems(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesOpenItems(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesCreate(
            "EUR",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesCopy(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesCopy(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesDetail(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesDetail(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesItems(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesItems(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesRequest(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesRequest(
            "EUR",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesVocabularies(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesVocabularies(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodQuotesVocabulary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->quotes->quotesVocabulary(
            QuotesVocabularyName::ACTOR()
        );

        $this->assertSame($data, $response);
    }

}
