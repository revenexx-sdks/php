<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\CampaignsCalendarReadScope;

class CampaignsCalendar extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Campaign windows and due tasks from this app; mail send times, promotion
     * windows, automation live periods and page publish dates read from their own
     * apps on every call. Mails, promotions and automations of no campaign appear
     * too unless `scope=campaigns` or a filter is set. With a filter (campaign,
     * status, owner, market, `scope=campaigns`) every campaign it keeps is asked
     * for its items whatever its window — the range applies to the items;
     * campaign bars still show only the campaigns whose window touches the range.
     * Every item names its `lane`; a promotion without an end and a live
     * automation without an end are `ongoing`. A campaign still in draft inside
     * its window carries `warning: start_missed`; two mails to one audience on
     * one day are a `same_audience_same_day` warning. `sources` says which app
     * answered. A SALES USER (a caller the Sales Portal or the Sales Companion
     * asserts, holding revenexx.campaigns.calendar.read) reads what goes out
     * only: campaigns, mails, promotions, automations and pages, without drafts,
     * cancelled or failed mails, tasks, assignees, audience ids and warnings.
     *
     * @param ?string $from
     * @param ?string $to
     * @param ?string $type
     * @param ?string $market
     * @param ?string $status
     * @param ?string $ownerId
     * @param ?string $campaignId
     * @param ?CampaignsCalendarReadScope $scope
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCalendarRead(?string $from = null, ?string $to = null, ?string $type = null, ?string $market = null, ?string $status = null, ?string $ownerId = null, ?string $campaignId = null, ?CampaignsCalendarReadScope $scope = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/calendar'
        );

        $apiQuery = [];
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
        }
        if (!is_null($type)) {
            Client::appendQuery($apiQuery, 'type', $type, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($ownerId)) {
            Client::appendQuery($apiQuery, 'owner_id', $ownerId, 'form', true, false);
        }
        if (!is_null($campaignId)) {
            Client::appendQuery($apiQuery, 'campaign_id', $campaignId, 'form', true, false);
        }
        if (!is_null($scope)) {
            Client::appendQuery($apiQuery, 'scope', $scope, 'form', true, false);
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
