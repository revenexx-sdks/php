<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\CodeAlphabet;
use Revenexx\Enums\UnknownPath;
use Revenexx\Enums\LinksLinkStoreKind;
use Revenexx\Enums\MatchEnum;
use Revenexx\Enums\RedirectStatus;
use Revenexx\Enums\LinksLinkStoreStatus;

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

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Change a host's link settings. Administrator role.
     *
     * @param string $host
     * @param ?CodeAlphabet $codeAlphabet
     * @param ?bool $codeCaseSensitive
     * @param ?int $codeLength
     * @param ?string $rootRedirect
     * @param ?UnknownPath $unknownPath
     * @throws RevenexxException
     * @return array
     */
    public function linksHostUpdate(string $host, ?CodeAlphabet $codeAlphabet = null, ?bool $codeCaseSensitive = null, ?int $codeLength = null, ?string $rootRedirect = null, ?UnknownPath $unknownPath = null): array
    {
        $apiPath = str_replace(
            ['{host}'],
            [(string) $host],
            '/v1/links/hosts/{host}'
        );

        $apiParams = [];
        $apiParams['host'] = $host;

        if (!is_null($codeAlphabet)) {
            $apiParams['code_alphabet'] = $codeAlphabet;
        }

        if (!is_null($codeCaseSensitive)) {
            $apiParams['code_case_sensitive'] = $codeCaseSensitive;
        }

        if (!is_null($codeLength)) {
            $apiParams['code_length'] = $codeLength;
        }
        $apiParams['root_redirect'] = $rootRedirect;

        if (!is_null($unknownPath)) {
            $apiParams['unknown_path'] = $unknownPath;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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

        $apiParams = [];

        if (!is_null($host)) {
            $apiParams['host'] = $host;
        }

        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }

        if (!is_null($q)) {
            $apiParams['q'] = $q;
        }

        if (!is_null($page)) {
            $apiParams['page'] = $page;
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
     * Create a link on one of the tenant's hosts. Administrator role.
     *
     * @param ?string $campaignId
     * @param ?string $expiresAt
     * @param ?string $host
     * @param ?LinksLinkStoreKind $kind
     * @param ?MatchEnum $match
     * @param ?bool $passQuery
     * @param ?string $xpath
     * @param ?RedirectStatus $redirectStatus
     * @param ?LinksLinkStoreStatus $status
     * @param ?array $tags
     * @param ?array $targets
     * @param ?string $title
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkStore(?string $campaignId = null, ?string $expiresAt = null, ?string $host = null, ?LinksLinkStoreKind $kind = null, ?MatchEnum $match = null, ?bool $passQuery = null, ?string $xpath = null, ?RedirectStatus $redirectStatus = null, ?LinksLinkStoreStatus $status = null, ?array $tags = null, ?array $targets = null, ?string $title = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/links/links'
        );

        $apiParams = [];
        $apiParams['campaign_id'] = $campaignId;
        $apiParams['expires_at'] = $expiresAt;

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
        $apiParams['title'] = $title;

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
            [(string) $link],
            '/v1/links/links/{link}'
        );

        $apiParams = [];
        $apiParams['link'] = $link;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
            [(string) $link],
            '/v1/links/links/{link}'
        );

        $apiParams = [];
        $apiParams['link'] = $link;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Change a link. Administrator role.
     *
     * @param string $link
     * @param ?string $campaignId
     * @param ?string $expiresAt
     * @param ?string $host
     * @param ?LinksLinkStoreKind $kind
     * @param ?MatchEnum $match
     * @param ?bool $passQuery
     * @param ?string $xpath
     * @param ?RedirectStatus $redirectStatus
     * @param ?LinksLinkStoreStatus $status
     * @param ?array $tags
     * @param ?array $targets
     * @param ?string $title
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkUpdate(string $link, ?string $campaignId = null, ?string $expiresAt = null, ?string $host = null, ?LinksLinkStoreKind $kind = null, ?MatchEnum $match = null, ?bool $passQuery = null, ?string $xpath = null, ?RedirectStatus $redirectStatus = null, ?LinksLinkStoreStatus $status = null, ?array $tags = null, ?array $targets = null, ?string $title = null): array
    {
        $apiPath = str_replace(
            ['{link}'],
            [(string) $link],
            '/v1/links/links/{link}'
        );

        $apiParams = [];
        $apiParams['link'] = $link;
        $apiParams['campaign_id'] = $campaignId;
        $apiParams['expires_at'] = $expiresAt;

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
        $apiParams['title'] = $title;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * The link's QR code as SVG or PNG; it encodes the link, never the target.
     *
     * @param string $link
     * @param ?string $format
     * @param ?string $design
     * @param ?string $size
     * @throws RevenexxException
     * @return array
     */
    public function linksLinkQr(string $link, ?string $format = null, ?string $design = null, ?string $size = null): array
    {
        $apiPath = str_replace(
            ['{link}'],
            [(string) $link],
            '/v1/links/links/{link}/qr'
        );

        $apiParams = [];
        $apiParams['link'] = $link;

        if (!is_null($format)) {
            $apiParams['format'] = $format;
        }

        if (!is_null($design)) {
            $apiParams['design'] = $design;
        }

        if (!is_null($size)) {
            $apiParams['size'] = $size;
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
            [(string) $link],
            '/v1/links/links/{link}/qr/check'
        );

        $apiParams = [];
        $apiParams['link'] = $link;

        if (!is_null($design)) {
            $apiParams['design'] = $design;
        }

        if (!is_null($distanceCm)) {
            $apiParams['distance_cm'] = $distanceCm;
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
            [(string) $link],
            '/v1/links/links/{link}/stats'
        );

        $apiParams = [];
        $apiParams['link'] = $link;

        if (!is_null($from)) {
            $apiParams['from'] = $from;
        }

        if (!is_null($to)) {
            $apiParams['to'] = $to;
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

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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

        $apiParams = [];

        if (!is_null($data)) {
            $apiParams = \array_merge($apiParams, $data);
        }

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
            [(string) $color],
            '/v1/links/qr/colors/{color}'
        );

        $apiParams = [];
        $apiParams['color'] = $color;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
            [(string) $color],
            '/v1/links/qr/colors/{color}'
        );

        $apiParams = [];
        $apiParams['color'] = $color;

        if (!is_null($data)) {
            $apiParams = \array_merge($apiParams, $data);
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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

        $apiParams = [];

        if (!is_null($data)) {
            $apiParams = \array_merge($apiParams, $data);
        }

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
            [(string) $design],
            '/v1/links/qr/designs/{design}'
        );

        $apiParams = [];
        $apiParams['design'] = $design;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
            [(string) $design],
            '/v1/links/qr/designs/{design}'
        );

        $apiParams = [];
        $apiParams['design'] = $design;

        if (!is_null($data)) {
            $apiParams = \array_merge($apiParams, $data);
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PATCH,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
            [(string) $design],
            '/v1/links/qr/designs/{design}/logo'
        );

        $apiParams = [];
        $apiParams['design'] = $design;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_DELETE,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
            [(string) $design],
            '/v1/links/qr/designs/{design}/logo'
        );

        $apiParams = [];
        $apiParams['design'] = $design;

        if (!is_null($logo)) {
            $apiParams['logo'] = $logo;
        }

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'multipart/form-data';
        // The API takes one multipart body per upload. It has no chunked or
        // resumable protocol — no content-range, no upload id, no per-chunk
        // endpoint — so the whole file always goes in a single request.
        $size = 0;
        $mimeType = null;
        $postedName = null;
        // Optional file: when it is not given, the body goes out without it.
        if ($logo !== null && empty($logo->getPath() ?? null)) {
            $size = strlen($logo->getData());
            $mimeType = $logo->getMimeType();
            $postedName = $logo->getFilename();
            $apiParams['logo'] = new \CURLFile('data://' . $mimeType . ';base64,' . base64_encode($logo->getData()), $mimeType, $postedName);
        } elseif ($logo !== null) {
            $size = filesize($logo->getPath());
            $mimeType = $logo->getMimeType() ?? mime_content_type($logo->getPath());
            $postedName = $logo->getFilename() ?? basename($logo->getPath());
            $apiParams['logo'] = new \CURLFile($logo->getPath(), $mimeType, $postedName);
        }

        $response = $this->client->call(Client::METHOD_POST, $apiPath, [
            'content-type' => 'multipart/form-data',
            ], $apiParams);

        if ($onProgress !== null) {
            $onProgress([
                '$id' => $response['$id'] ?? null,
                'progress' => 100,
                'sizeUploaded' => $size,
                'chunksTotal' => 1,
                'chunksUploaded' => 1,
            ]);
        }

        return $response;

    }
}
