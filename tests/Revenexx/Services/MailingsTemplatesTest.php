<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;

final class MailingsTemplatesTest extends TestCase
{
    private $client;
    private $mailingsTemplates;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->mailingsTemplates = new MailingsTemplates($this->client);
    }

    public function testMethodMailingsTemplatesList(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->mailingsTemplates->mailingsTemplatesList(
        );

        $this->assertSame($data, $response);
    }

}
