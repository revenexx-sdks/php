<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class CampaignsAssets extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?campaign_id=` for one campaign, `?asset_app=&asset_id=` for the
     * campaign that holds an asset. Written only through attach and detach.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $campaignId
     * @param ?string $assetApp
     * @param ?string $assetEntity
     * @param ?string $assetId
     * @param ?string $label
     * @param ?string $claim
     * @param ?string $addedBy
     * @throws RevenexxException
     * @return array
     */
    public function campaignsAssetsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $campaignId = null, ?string $assetApp = null, ?string $assetEntity = null, ?string $assetId = null, ?string $label = null, ?string $claim = null, ?string $addedBy = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/campaigns/assets'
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
        if (!is_null($campaignId)) {
            Client::appendQuery($apiQuery, 'campaign_id', $campaignId, 'form', true, false);
        }
        if (!is_null($assetApp)) {
            Client::appendQuery($apiQuery, 'asset_app', $assetApp, 'form', true, false);
        }
        if (!is_null($assetEntity)) {
            Client::appendQuery($apiQuery, 'asset_entity', $assetEntity, 'form', true, false);
        }
        if (!is_null($assetId)) {
            Client::appendQuery($apiQuery, 'asset_id', $assetId, 'form', true, false);
        }
        if (!is_null($label)) {
            Client::appendQuery($apiQuery, 'label', $label, 'form', true, false);
        }
        if (!is_null($claim)) {
            Client::appendQuery($apiQuery, 'claim', $claim, 'form', true, false);
        }
        if (!is_null($addedBy)) {
            Client::appendQuery($apiQuery, 'added_by', $addedBy, 'form', true, false);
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
     * Returns one asset row: which app owns the asset, its id there and the
     * campaign that holds it. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function campaignsAssetsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/assets/{id}'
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
     * The same as detaching from the campaign, addressed by the asset row —
     * what a list row offers.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function campaignsAssetsDetach(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/campaigns/assets/{id}/detach'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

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
}
