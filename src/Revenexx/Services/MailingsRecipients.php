<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class MailingsRecipients extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?mailing_id=` for one mailing, `?outcome=` for one outcome. Written
     * by the send pipeline only.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $mailingId
     * @param ?string $contactId
     * @param ?string $email
     * @param ?string $outcome
     * @param ?string $reason
     * @param ?string $market
     * @param ?string $messageId
     * @param ?string $variantId
     * @throws RevenexxException
     * @return array
     */
    public function mailingsRecipientsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $mailingId = null, ?string $contactId = null, ?string $email = null, ?string $outcome = null, ?string $reason = null, ?string $market = null, ?string $messageId = null, ?string $variantId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/recipients'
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
        if (!is_null($mailingId)) {
            Client::appendQuery($apiQuery, 'mailing_id', $mailingId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($email)) {
            Client::appendQuery($apiQuery, 'email', $email, 'form', true, false);
        }
        if (!is_null($outcome)) {
            Client::appendQuery($apiQuery, 'outcome', $outcome, 'form', true, false);
        }
        if (!is_null($reason)) {
            Client::appendQuery($apiQuery, 'reason', $reason, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($messageId)) {
            Client::appendQuery($apiQuery, 'message_id', $messageId, 'form', true, false);
        }
        if (!is_null($variantId)) {
            Client::appendQuery($apiQuery, 'variant_id', $variantId, 'form', true, false);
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
     * Returns one recipient row: one address of one mailing, with its `outcome`,
     * the `reason` when it was not sent to and, where there are any, the voucher
     * code and message id. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsRecipientsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/recipients/{id}'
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
}
