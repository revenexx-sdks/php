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

        $apiParams = [];

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
        }

        if (!is_null($order)) {
            $apiParams['order'] = $order;
        }

        if (!is_null($id)) {
            $apiParams['id'] = $id;
        }

        if (!is_null($mailingId)) {
            $apiParams['mailing_id'] = $mailingId;
        }

        if (!is_null($isWinner)) {
            $apiParams['is_winner'] = $isWinner;
        }

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @param ?string $previewText
     * @param ?int $share
     * @param ?string $subject
     * @param ?string $templateKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsCreate(string $mailingId, ?string $label = null, ?int $position = null, ?string $previewText = null, ?int $share = null, ?string $subject = null, ?string $templateKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/variants'
        );

        $apiParams = [];
        $apiParams['mailing_id'] = $mailingId;

        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['preview_text'] = $previewText;

        if (!is_null($share)) {
            $apiParams['share'] = $share;
        }
        $apiParams['subject'] = $subject;
        $apiParams['template_key'] = $templateKey;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Only while the mailing is open. A mailing left with one variant does not
     * pass the checklist; with none it is a mailing without a test.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/mailings/variants/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/mailings/variants/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * One field or the whole row as read back: id, mailing_id, figures and
     * timestamps are ignored. Only while the mailing is open.
     *
     * @param string $id
     * @param ?string $label
     * @param ?int $position
     * @param ?string $previewText
     * @param ?int $share
     * @param ?string $subject
     * @param ?string $templateKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsUpdate(string $id, ?string $label = null, ?int $position = null, ?string $previewText = null, ?int $share = null, ?string $subject = null, ?string $templateKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/mailings/variants/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($label)) {
            $apiParams['label'] = $label;
        }

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        $apiParams['preview_text'] = $previewText;

        if (!is_null($share)) {
            $apiParams['share'] = $share;
        }
        $apiParams['subject'] = $subject;
        $apiParams['template_key'] = $templateKey;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * While the variants go out or the test waits, under any rule: the variant
     * becomes the winner, decided by hand, and the rest of the audience receives
     * it with the next send run.
     *
     * @param string $id
     * @param array $data
     * @throws RevenexxException
     * @return array
     */
    public function mailingsVariantsWin(string $id, array $data): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/mailings/variants/{id}/win'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams = \array_merge($apiParams, $data);

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
