<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ReviewsProductsGetSort;

class ReviewsProducts extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Returns the published reviews of a product with its count, average and star
     * distribution, for one `market` or for all markets together. The author is
     * named as the tenant setting `show_reviewer_name` says, and no contact or
     * order id is returned. A product without reviews answers an empty list and
     * zero figures.
     *
     * @param string $productId
     * @param ?string $market
     * @param ?ReviewsProductsGetSort $sort
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function reviewsProductsGet(string $productId, ?string $market = null, ?ReviewsProductsGetSort $sort = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            ['{product_id}'],
            [\rawurlencode(Client::simpleValue($productId, false, false))],
            '/v1/reviews/products/{product_id}'
        );

        $apiQuery = [];
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($sort)) {
            Client::appendQuery($apiQuery, 'sort', $sort, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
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
