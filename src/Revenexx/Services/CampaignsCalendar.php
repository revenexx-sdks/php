<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Scope;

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
     * answered.
     *
     * @param ?string $from
     * @param ?string $to
     * @param ?string $type
     * @param ?string $market
     * @param ?string $status
     * @param ?string $ownerId
     * @param ?string $campaignId
     * @param ?Scope $scope
     * @throws RevenexxException
     * @return array
     */
    public function campaignsCalendarRead(?string $from = null, ?string $to = null, ?string $type = null, ?string $market = null, ?string $status = null, ?string $ownerId = null, ?string $campaignId = null, ?Scope $scope = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/calendar'
        );

        $apiParams = [];

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($to)) {
            $apiParams['to'] = $to;
        }

        if (!is_null($type)) {
            $apiParams['type'] = $type;
        }

        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }

        if (!is_null($ownerId)) {
            $apiParams['owner_id'] = $ownerId;
        }

        if (!is_null($campaignId)) {
            $apiParams['campaign_id'] = $campaignId;
        }

        if (!is_null($scope)) {
            $apiParams['scope'] = $scope;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
