<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class MailingsTemplates extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The saved marketing contents of the mail editor, each named by the mail it
     * belongs to, so a variant picks another content by name rather than by key.
     *
     * @throws RevenexxException
     * @return array
     */
    public function mailingsTemplatesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/templates'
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
}
