<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class MailingsVariants extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Filter `?mailing_id=` for the variants of one mailing. Each row carries its
     * share, the content it overrides, whether it won and its figures.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $mailingId
     * @param ?string $isWinner
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $mailingId = null, ?string $isWinner = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/variants'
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
        if (!is_null($isWinner)) {
            Client::appendQuery($apiQuery, 'is_winner', $isWinner, 'form', true, false);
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
     * A mailing with two to five variants is an A/B test. A variant overrides the
     * subject, the preview text or the template and takes the rest from the
     * mailing. Only while the mailing is a draft (or cancelled or failed with
     * nobody reached).
     *
     * @param string $mailingId
     * @param ?string $label
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $previewText
     * @param ?int $share
     * @param string|\Revenexx\Omitted|null $subject
     * @param string|\Revenexx\Omitted|null $templateKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsCreate(string $mailingId, ?string $label = null, ?int $position = null, string|\Revenexx\Omitted|null $previewText = \Revenexx\Omitted::Value, ?int $share = null, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $templateKey = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/variants'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }
        $apiParams['mailing_id'] = $mailingId;
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($previewText !== \Revenexx\Omitted::Value) {
            $apiParams['preview_text'] = $previewText;
        }
        if (!is_null($share)) {
            $apiParams['share'] = $share;
        }
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
        }
        if ($templateKey !== \Revenexx\Omitted::Value) {
            $apiParams['template_key'] = $templateKey;
        }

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
     * Only while the mailing is open. A mailing left with one variant does not
     * pass the checklist; with none it is a mailing without a test.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/variants/{id}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_DELETE,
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
     * Returns one A/B variant with its share, the content it overrides, whether
     * it won and its figures. An empty override means the variant takes that
     * value from the mailing. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/variants/{id}'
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
     * One field or the whole row as read back: id, mailing_id, figures and
     * timestamps are ignored. Only while the mailing is open.
     *
     * @param string $id
     * @param ?string $label
     * @param ?int $position
     * @param string|\Revenexx\Omitted|null $previewText
     * @param ?int $share
     * @param string|\Revenexx\Omitted|null $subject
     * @param string|\Revenexx\Omitted|null $templateKey
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsUpdate(string $id, ?string $label = null, ?int $position = null, string|\Revenexx\Omitted|null $previewText = \Revenexx\Omitted::Value, ?int $share = null, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $templateKey = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/variants/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if ($previewText !== \Revenexx\Omitted::Value) {
            $apiParams['preview_text'] = $previewText;
        }
        if (!is_null($share)) {
            $apiParams['share'] = $share;
        }
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
        }
        if ($templateKey !== \Revenexx\Omitted::Value) {
            $apiParams['template_key'] = $templateKey;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($idempotencyKey)) {
            $apiHeaders['Idempotency-Key'] = Client::simpleValue($idempotencyKey, false, false);
        }

        $apiResponse = $this->client->call(
            Client::METHOD_PUT,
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
     * While the variants go out or the test waits, under any rule: the variant
     * becomes the winner, decided by hand, and the rest of the audience receives
     * it with the next send run.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsWin(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/variants/{id}/win'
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
