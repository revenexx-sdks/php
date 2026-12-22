<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\CustomersSegmentMembersListSource;
use Revenexx\Enums\SegmentMemberSource;
use Revenexx\Enums\RuleMatch;
use Revenexx\Enums\CustomersSegmentsListMemberType;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\SegmentRuleMatch;
use Revenexx\Enums\SegmentRulePreviewRequestRuleMatch;
use Revenexx\Enums\SegmentRulePreviewRequestTarget;

final class CustomersSegmentsTest extends TestCase
{
    private $client;
    private $customersSegments;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        // A public operation calls through anonymous(); an operation with its
        // own server reads the endpoint.
        $this->client->allows('anonymous')->andReturn($this->client);
        $this->client->allows('getEndpoint')->andReturn('https://example.com/v1');
        $this->customersSegments = new CustomersSegments($this->client);
    }

    public function testMethodCustomersSegmentMembersList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentMembersList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentMembersCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentMembersCreate(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentMembersDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentMembersDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentMembersGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentMembersGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentMembersUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentMembersUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsList(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsList(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsCreate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsCreate(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsRulesRecomputeAll(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsRulesRecomputeAll(
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsTrashEmpty(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsTrashEmpty(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsDelete(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsDelete(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsGet(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsGet(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsUpdate(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsUpdate(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsRestore(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsRestore(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsRulesPreview(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsRulesPreview(
            "",
            array()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodCustomersSegmentsRulesRecompute(): void
    {

        $data = array();

        $this->client
            ->shouldReceive('call')->withAnyArgs()
            ->andReturn($data);

        $response = $this->customersSegments->customersSegmentsRulesRecompute(
            ""
        );

        $this->assertSame($data, $response);
    }

}
