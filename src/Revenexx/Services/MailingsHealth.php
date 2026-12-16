<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Lang;

class MailingsHealth extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Sent, delivered, bounced, complained and unsubscribed over the mailings of
     * the last 30 days, the rates, and `alert` when the complaint rate passes the
     * setting. `bars` are the three rates as bar-list rows in the language of
     * Accept-Language, with the counts behind them and the alert sentence on the
     * complaint row.
     *
     * @throws RevenexxException
     * @return array
     */
    public function mailingsHealthRead(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/health'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }

    /**
     * For the Cockpit's marketing start page „Was steht an?“: mails sent this
     * month (tenant time zone) as a KPI with how many are scheduled; the
     * complaint alert of the sending health and mails that failed in the last 14
     * days as things that need attention; the scheduled mails whose send time
     * lies in the window `from`…`to` (today … today + 14 days by default),
     * dated in the tenant time zone, and mails being sent or prepared now as
     * `ongoing`. Plain strings in the language of `lang` or Accept-Language (de
     * unless en).
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function mailingsHealthSummary(?Lang $lang = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/summary'
        );

        $apiQuery = [];
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }
}
