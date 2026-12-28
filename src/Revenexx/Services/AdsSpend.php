<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AdsSpendRoasModel;
use Revenexx\Enums\Lang;

class AdsSpend extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Spend per day, clicks and consented conversions per day, from the first
     * active day to the last with every day between, at most the latest 60; and
     * spend per ad campaign, largest first. Spend in the account's currency only;
     * words in the caller's language. Reads only.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function adsSpendFigures(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/accounts/{id}/figures'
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
     * The same figures for up to 100 campaigns at once, for a list: one item per
     * requested id in request order, zeros when a campaign has no spend. Reads
     * only.
     *
     * @param string $campaignIds
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function adsSpendCampaigns(string $campaignIds, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/campaigns/spend'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'campaign_ids', $campaignIds, 'form', true, false);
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

    /**
     * Revenue as campaigns attributes it under the model, divided by the ad spend
     * booked here in the campaign's currency, with spend per platform.
     *
     * @param string $campaignId
     * @param ?AdsSpendRoasModel $model
     * @throws RevenexxException
     * @return array
     */
    public function adsSpendRoas(string $campaignId, ?AdsSpendRoasModel $model = null): array
    {
        $apiPath = str_replace(
            ['{campaign_id}'],
            [\rawurlencode(Client::simpleValue($campaignId, false, false))],
            '/v1/ads/campaigns/{campaign_id}/roas'
        );

        $apiQuery = [];
        if (!is_null($model)) {
            Client::appendQuery($apiQuery, 'model', $model, 'form', true, false);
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

    /**
     * The ad channel of a campaign: imported spend, impressions and clicks per
     * platform and currency, largest first, with the days still waiting to be
     * booked; totals in the currency with the most spend; and whether any ad
     * account is connected. Reads only, never calls campaigns. An unknown
     * campaign answers zeros.
     *
     * @param string $campaignId
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function adsSpendCampaign(string $campaignId, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            ['{campaign_id}'],
            [\rawurlencode(Client::simpleValue($campaignId, false, false))],
            '/v1/ads/campaigns/{campaign_id}/spend'
        );

        $apiQuery = [];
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

    /**
     * Filter `?campaign_id=`, `?ad_account_id=`, `?booking_state=unlinked`,
     * `?spend_date=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $adAccountId
     * @param ?string $externalCampaignId
     * @param ?string $linkId
     * @param ?string $campaignId
     * @param ?string $platform
     * @param ?string $spendDate
     * @param ?string $currency
     * @param ?string $impressions
     * @param ?string $clicks
     * @param ?string $bookingState
     * @param ?string $bookingError
     * @throws RevenexxException
     * @return array
     */
    public function adsSpendList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $adAccountId = null, ?string $externalCampaignId = null, ?string $linkId = null, ?string $campaignId = null, ?string $platform = null, ?string $spendDate = null, ?string $currency = null, ?string $impressions = null, ?string $clicks = null, ?string $bookingState = null, ?string $bookingError = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/spend'
        );

        $apiQuery = [];
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($adAccountId)) {
            Client::appendQuery($apiQuery, 'ad_account_id', $adAccountId, 'form', true, false);
        }
        if (!is_null($externalCampaignId)) {
            Client::appendQuery($apiQuery, 'external_campaign_id', $externalCampaignId, 'form', true, false);
        }
        if (!is_null($linkId)) {
            Client::appendQuery($apiQuery, 'link_id', $linkId, 'form', true, false);
        }
        if (!is_null($campaignId)) {
            Client::appendQuery($apiQuery, 'campaign_id', $campaignId, 'form', true, false);
        }
        if (!is_null($platform)) {
            Client::appendQuery($apiQuery, 'platform', $platform, 'form', true, false);
        }
        if (!is_null($spendDate)) {
            Client::appendQuery($apiQuery, 'spend_date', $spendDate, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($impressions)) {
            Client::appendQuery($apiQuery, 'impressions', $impressions, 'form', true, false);
        }
        if (!is_null($clicks)) {
            Client::appendQuery($apiQuery, 'clicks', $clicks, 'form', true, false);
        }
        if (!is_null($bookingState)) {
            Client::appendQuery($apiQuery, 'booking_state', $bookingState, 'form', true, false);
        }
        if (!is_null($bookingError)) {
            Client::appendQuery($apiQuery, 'booking_error', $bookingError, 'form', true, false);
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

    /**
     * Called by the daily spend workflow. Each row is kept per account, ad
     * campaign and day; a second import of a day replaces it. Mapped spend is
     * booked into the campaign budget, summed per campaign, platform and day.
     *
     * @param array $rows
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function adsSpendImport(array $rows, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/spend'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['rows'] = $rows;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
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
     * Returns the imported spend of one ad campaign on one day, with its budget
     * booking state. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function adsSpendGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/ads/spend/{id}'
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
     * For the Cockpit's marketing start page „Was steht an?“: the ad
     * campaigns with spend in the month and that spend (money in the currency
     * with the most spend days — amounts in different currencies are never
     * compared — other currencies named in `sub`; a month without spend takes
     * the currency most ad accounts bill in, and with no account the figure is a
     * plain 0) as KPIs; ad accounts outside the trash reporting a connection
     * error, and ad campaigns whose spend (above 0) waits for a campaign mapping,
     * as something that needs attention. Spend is as fresh as the last daily
     * import. Reads only. Plain strings in the language of `lang` or
     * Accept-Language (de unless en).
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function adsSpendSummary(?Lang $lang = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/ads/summary'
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
