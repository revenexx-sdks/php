<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\LinksHostSettingsCodeAlphabet;
use Revenexx\Enums\LinksHostSettingsUnknownPath;
use Revenexx\Enums\LinkInputKind;
use Revenexx\Enums\LinkInputMatch;
use Revenexx\Enums\LinkInputRedirectStatus;
use Revenexx\Enums\LinkInputStatus;

class Links extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The tenant's link hosts.
     *
     * @throws RevenexxException
     * @return array
     */
    public function linksHostIndex(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/links/hosts'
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
     * Change a host's link settings. Administrator role.
     *
     * @param string $host
     * @param ?LinksHostSettingsCodeAlphabet $codeAlphabet
     * @param ?bool $codeCaseSensitive
     * @param ?int $codeLength
     * @param string|\Revenexx\Omitted|null $rootRedirect
     * @param ?LinksHostSettingsUnknownPath $unknownPath
     * @throws RevenexxException
     * @return array
     */
    public function linksHostUpdate(string $host, ?LinksHostSettingsCodeAlphabet $codeAlphabet = null, ?bool $codeCaseSensitive = null, ?int $codeLength = null, string|\Revenexx\Omitted|null $rootRedirect = \Revenexx\Omitted::Value, ?LinksHostSettingsUnknownPath $unknownPath = null): array
    {
        $apiPath = str_replace(
            ['{host}'],
            [\rawurlencode(Client::simpleValue($host, false, false))],
            '/v1/links/hosts/{host}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($codeAlphabet)) {
            $apiParams['code_alphabet'] = $codeAlphabet;
        }
        if (!is_null($codeCaseSensitive)) {
            $apiParams['code_case_sensitive'] = $codeCaseSensitive;
        }
        if (!is_null($codeLength)) {
            $apiParams['code_length'] = $codeLength;
        }
        if ($rootRedirect !== \Revenexx\Omitted::Value) {
            $apiParams['root_redirect'] = $rootRedirect;
        }
        if (!is_null($unknownPath)) {
            $apiParams['unknown_path'] = $unknownPath;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * The tenant's links, newest first.
     *
     * @param ?string $host
     * @param ?string $kind
     * @param ?string $q
     * @param ?string $page
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkIndex(?string $host = null, ?string $kind = null, ?string $q = null, ?string $page = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/links/links'
        );

        $apiQuery = [];
        if (!is_null($host)) {
            Client::appendQuery($apiQuery, 'host', $host, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($page)) {
            Client::appendQuery($apiQuery, 'page', $page, 'form', true, false);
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
     * Create a link on one of the tenant's hosts. Administrator role.
     *
     * @param string|\Revenexx\Omitted|null $campaignId
     * @param string|\Revenexx\Omitted|null $expiresAt
     * @param ?string $host
     * @param ?LinkInputKind $kind
     * @param ?LinkInputMatch $match
     * @param ?bool $passQuery
     * @param ?string $xpath
     * @param ?LinkInputRedirectStatus $redirectStatus
     * @param ?LinkInputStatus $status
     * @param ?array $tags
     * @param ?array $targets
     * @param string|\Revenexx\Omitted|null $title
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkStore(string|\Revenexx\Omitted|null $campaignId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $expiresAt = \Revenexx\Omitted::Value, ?string $host = null, ?LinkInputKind $kind = null, ?LinkInputMatch $match = null, ?bool $passQuery = null, ?string $xpath = null, ?LinkInputRedirectStatus $redirectStatus = null, ?LinkInputStatus $status = null, ?array $tags = null, ?array $targets = null, string|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/links/links'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($campaignId !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_id'] = $campaignId;
        }
        if ($expiresAt !== \Revenexx\Omitted::Value) {
            $apiParams['expires_at'] = $expiresAt;
        }
        if (!is_null($host)) {
            $apiParams['host'] = $host;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($match)) {
            $apiParams['match'] = $match;
        }
        if (!is_null($passQuery)) {
            $apiParams['pass_query'] = $passQuery;
        }
        if (!is_null($xpath)) {
            $apiParams['path'] = $xpath;
        }
        if (!is_null($redirectStatus)) {
            $apiParams['redirect_status'] = $redirectStatus;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if (!is_null($tags)) {
            $apiParams['tags'] = $tags;
        }
        if (!is_null($targets)) {
            $apiParams['targets'] = $targets;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Delete a link. Administrator role.
     *
     * @param string $link
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkDestroy(string $link): array
    {
        $apiPath = str_replace(
            ['{link}'],
            [\rawurlencode(Client::simpleValue($link, false, false))],
            '/v1/links/links/{link}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * One link.
     *
     * @param string $link
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkShow(string $link): array
    {
        $apiPath = str_replace(
            ['{link}'],
            [\rawurlencode(Client::simpleValue($link, false, false))],
            '/v1/links/links/{link}'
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
     * Change a link. Administrator role.
     *
     * @param string $link
     * @param string|\Revenexx\Omitted|null $campaignId
     * @param string|\Revenexx\Omitted|null $expiresAt
     * @param ?string $host
     * @param ?LinkInputKind $kind
     * @param ?LinkInputMatch $match
     * @param ?bool $passQuery
     * @param ?string $xpath
     * @param ?LinkInputRedirectStatus $redirectStatus
     * @param ?LinkInputStatus $status
     * @param ?array $tags
     * @param ?array $targets
     * @param string|\Revenexx\Omitted|null $title
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkUpdate(string $link, string|\Revenexx\Omitted|null $campaignId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $expiresAt = \Revenexx\Omitted::Value, ?string $host = null, ?LinkInputKind $kind = null, ?LinkInputMatch $match = null, ?bool $passQuery = null, ?string $xpath = null, ?LinkInputRedirectStatus $redirectStatus = null, ?LinkInputStatus $status = null, ?array $tags = null, ?array $targets = null, string|\Revenexx\Omitted|null $title = \Revenexx\Omitted::Value): array
    {
        $apiPath = str_replace(
            ['{link}'],
            [\rawurlencode(Client::simpleValue($link, false, false))],
            '/v1/links/links/{link}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($campaignId !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_id'] = $campaignId;
        }
        if ($expiresAt !== \Revenexx\Omitted::Value) {
            $apiParams['expires_at'] = $expiresAt;
        }
        if (!is_null($host)) {
            $apiParams['host'] = $host;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($match)) {
            $apiParams['match'] = $match;
        }
        if (!is_null($passQuery)) {
            $apiParams['pass_query'] = $passQuery;
        }
        if (!is_null($xpath)) {
            $apiParams['path'] = $xpath;
        }
        if (!is_null($redirectStatus)) {
            $apiParams['redirect_status'] = $redirectStatus;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }
        if (!is_null($tags)) {
            $apiParams['tags'] = $tags;
        }
        if (!is_null($targets)) {
            $apiParams['targets'] = $targets;
        }
        if ($title !== \Revenexx\Omitted::Value) {
            $apiParams['title'] = $title;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * The link's QR code as SVG or PNG; it encodes the link, never the target.
     *
     * @param string $link
     * @param ?string $format
     * @param ?string $design
     * @param ?string $size
     * @throws RevenexxException
     * @return string
     */
    public function linksLinkQr(string $link, ?string $format = null, ?string $design = null, ?string $size = null): string
    {
        $apiPath = str_replace(
            ['{link}'],
            [\rawurlencode(Client::simpleValue($link, false, false))],
            '/v1/links/links/{link}/qr'
        );

        $apiQuery = [];
        if (!is_null($format)) {
            Client::appendQuery($apiQuery, 'format', $format, 'form', true, false);
        }
        if (!is_null($design)) {
            Client::appendQuery($apiQuery, 'design', $design, 'form', true, false);
        }
        if (!is_null($size)) {
            Client::appendQuery($apiQuery, 'size', $size, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'image/svg+xml';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'text',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * Whether the QR code will scan, and its minimum print width.
     *
     * @param string $link
     * @param ?string $design
     * @param ?string $distanceCm
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkQrCheck(string $link, ?string $design = null, ?string $distanceCm = null): array
    {
        $apiPath = str_replace(
            ['{link}'],
            [\rawurlencode(Client::simpleValue($link, false, false))],
            '/v1/links/links/{link}/qr/check'
        );

        $apiQuery = [];
        if (!is_null($design)) {
            Client::appendQuery($apiQuery, 'design', $design, 'form', true, false);
        }
        if (!is_null($distanceCm)) {
            Client::appendQuery($apiQuery, 'distance_cm', $distanceCm, 'form', true, false);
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
     * The clicks of a link, per day, by source, country, device and referrer,
     * from beats.
     *
     * @param string $link
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkStats(string $link, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            ['{link}'],
            [\rawurlencode(Client::simpleValue($link, false, false))],
            '/v1/links/links/{link}/stats'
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
     * The signed-in merchant, in the tenant they named.
     *
     * @throws RevenexxException
     * @return array
     */
    public function linksMeShow(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/links/me'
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
     * The QR palette.
     *
     * @throws RevenexxException
     * @return array
     */
    public function linksQrColorIndex(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/links/qr/colors'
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
     * Add a colour to the QR palette.
     *
     * @param ?array $data
     * @throws RevenexxException
     * @return array
     */
    public function linksQrColorStore(?array $data = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/links/qr/colors'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($data)) {
            $apiParams = \array_merge($apiParams, $data);
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Remove a palette colour.
     *
     * @param string $color
     * @throws RevenexxException
     * @return array
     */
    public function linksQrColorDestroy(string $color): array
    {
        $apiPath = str_replace(
            ['{color}'],
            [\rawurlencode(Client::simpleValue($color, false, false))],
            '/v1/links/qr/colors/{color}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Change a palette colour.
     *
     * @param string $color
     * @param ?array $data
     * @throws RevenexxException
     * @return array
     */
    public function linksQrColorUpdate(string $color, ?array $data = null): array
    {
        $apiPath = str_replace(
            ['{color}'],
            [\rawurlencode(Client::simpleValue($color, false, false))],
            '/v1/links/qr/colors/{color}'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($data)) {
            $apiParams = \array_merge($apiParams, $data);
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * The QR designs.
     *
     * @throws RevenexxException
     * @return array
     */
    public function linksQrDesignIndex(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/links/qr/designs'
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
     * Create a QR design.
     *
     * @param ?array $data
     * @throws RevenexxException
     * @return array
     */
    public function linksQrDesignStore(?array $data = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/links/qr/designs'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($data)) {
            $apiParams = \array_merge($apiParams, $data);
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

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
     * Delete a QR design and its logo.
     *
     * @param string $design
     * @throws RevenexxException
     * @return array
     */
    public function linksQrDesignDestroy(string $design): array
    {
        $apiPath = str_replace(
            ['{design}'],
            [\rawurlencode(Client::simpleValue($design, false, false))],
            '/v1/links/qr/designs/{design}'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];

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
     * Change a QR design.
     *
     * @param string $design
     * @param ?array $data
     * @throws RevenexxException
     * @return array
     */
    public function linksQrDesignUpdate(string $design, ?array $data = null): array
    {
        $apiPath = str_replace(
            ['{design}'],
            [\rawurlencode(Client::simpleValue($design, false, false))],
            '/v1/links/qr/designs/{design}'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($data)) {
            $apiParams = \array_merge($apiParams, $data);
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_PATCH,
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
     * Remove the design's logo.
     *
     * @param string $design
     * @throws RevenexxException
     * @return array
     */
    public function linksQrDesignLogoDestroy(string $design): array
    {
        $apiPath = str_replace(
            ['{design}'],
            [\rawurlencode(Client::simpleValue($design, false, false))],
            '/v1/links/qr/designs/{design}/logo'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';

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
     * Upload the design's logo (PNG, JPEG, WebP or SVG, at most 512 KB).
     *
     * @param string $design
     * @param ?InputFile $logo
     * @throws RevenexxException
     * @return array
     */
    public function linksQrDesignLogoStore(string $design, ?InputFile $logo = null, ?callable $onProgress = null): array
    {
        $apiPath = str_replace(
            ['{design}'],
            [\rawurlencode(Client::simpleValue($design, false, false))],
            '/v1/links/qr/designs/{design}/logo'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($logo)) {
            $apiParams['logo'] = $logo;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'multipart/form-data';
        $apiHeaders['accept'] = 'application/json';

        $apiResponse = $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams,
            null,
            $apiQuery
        );

        if ($onProgress !== null) {
            $onProgress([
                '$id' => \is_array($apiResponse) ? ($apiResponse['$id'] ?? null) : null,
                'progress' => 100,
                'sizeUploaded' => Client::payloadSize($apiParams),
                'chunksTotal' => 1,
                'chunksUploaded' => 1,
            ]);
        }

        // A success response with no body (202, an empty 200) is no data.
        return $apiResponse === '' ? [] : $apiResponse;

    }
}
