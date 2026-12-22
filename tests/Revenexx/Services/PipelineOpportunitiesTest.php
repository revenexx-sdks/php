<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\PipelineOpportunitiesListOrder;
use Revenexx\Enums\PipelineOpportunitiesListStatus;
use Revenexx\Enums\PipelineOpportunitiesListQueue;

final class PipelineOpportunitiesTest extends TestCase
{
    private $client;
    private $pipelineOpportunities;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->pipelineOpportunities = new PipelineOpportunities($this->client);
    }

    public function testMethodPipelineOpportunitiesList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesCreate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesAssign(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesAssign(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesHistory(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesHistory(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesInterests(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesInterests(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesInterestsSave(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesInterestsSave(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesLose(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesLose(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesMove(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesMove(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesQuotes(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesQuotes(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesQuoteLink(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesQuoteLink(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesQuoteUnlink(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesQuoteUnlink(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesQuotePrimary(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesQuotePrimary(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesReopen(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesReopen(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodPipelineOpportunitiesWin(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->pipelineOpportunities->pipelineOpportunitiesWin(
            ""
        );

        $this->assertSame($data, $response);
    }

}
