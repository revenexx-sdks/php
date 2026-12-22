<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AvatarsGetBrowserCode;
use Revenexx\Enums\AvatarsGetCreditCardCode;
use Revenexx\Enums\AvatarsGetFlagCode;
use Revenexx\Enums\AvatarsGetScreenshotTheme;
use Revenexx\Enums\AvatarsGetScreenshotTimezone;
use Revenexx\Enums\AvatarsGetScreenshotPermissions;
use Revenexx\Enums\AvatarsGetScreenshotOutput;

class Avatars extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * You can use this endpoint to show different browser icons to your users.
     * The code argument receives the browser code as it appears in your user [GET
     * /account/sessions](https://app.revenexx.com/docs/references/cloud/client-web/account#getSessions)
     * endpoint. Use width, height and quality arguments to change the output
     * settings.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 100x100px.
     *
     * @param AvatarsGetBrowserCode $code
     * @param ?int $width
     * @param ?int $height
     * @param ?int $quality
     * @throws RevenexxException
     * @return string
     */
    public function avatarsGetBrowser(AvatarsGetBrowserCode $code, ?int $width = null, ?int $height = null, ?int $quality = null): string
    {
        $apiPath = str_replace(
            ['{code}'],
            [\rawurlencode(Client::simpleValue($code, false, false))],
            '/v1/avatars/browsers/{code}'
        );

        $apiQuery = [];
        if (!is_null($width)) {
            Client::appendQuery($apiQuery, 'width', $width, 'form', true, false);
        }
        if (!is_null($height)) {
            Client::appendQuery($apiQuery, 'height', $height, 'form', true, false);
        }
        if (!is_null($quality)) {
            Client::appendQuery($apiQuery, 'quality', $quality, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'image/png';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * The credit card endpoint will return you the icon of the credit card
     * provider you need. Use width, height and quality arguments to change the
     * output settings.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 100x100px.
     *
     *
     * @param AvatarsGetCreditCardCode $code
     * @param ?int $width
     * @param ?int $height
     * @param ?int $quality
     * @throws RevenexxException
     * @return string
     */
    public function avatarsGetCreditCard(AvatarsGetCreditCardCode $code, ?int $width = null, ?int $height = null, ?int $quality = null): string
    {
        $apiPath = str_replace(
            ['{code}'],
            [\rawurlencode(Client::simpleValue($code, false, false))],
            '/v1/avatars/credit-cards/{code}'
        );

        $apiQuery = [];
        if (!is_null($width)) {
            Client::appendQuery($apiQuery, 'width', $width, 'form', true, false);
        }
        if (!is_null($height)) {
            Client::appendQuery($apiQuery, 'height', $height, 'form', true, false);
        }
        if (!is_null($quality)) {
            Client::appendQuery($apiQuery, 'quality', $quality, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'image/png';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * You can use this endpoint to show different country flags icons to your
     * users. The code argument receives the 2 letter country code. Use width,
     * height and quality arguments to change the output settings. Country codes
     * follow the [ISO 3166-1](https://en.wikipedia.org/wiki/ISO_3166-1) standard.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 100x100px.
     *
     *
     * @param AvatarsGetFlagCode $code
     * @param ?int $width
     * @param ?int $height
     * @param ?int $quality
     * @throws RevenexxException
     * @return string
     */
    public function avatarsGetFlag(AvatarsGetFlagCode $code, ?int $width = null, ?int $height = null, ?int $quality = null): string
    {
        $apiPath = str_replace(
            ['{code}'],
            [\rawurlencode(Client::simpleValue($code, false, false))],
            '/v1/avatars/flags/{code}'
        );

        $apiQuery = [];
        if (!is_null($width)) {
            Client::appendQuery($apiQuery, 'width', $width, 'form', true, false);
        }
        if (!is_null($height)) {
            Client::appendQuery($apiQuery, 'height', $height, 'form', true, false);
        }
        if (!is_null($quality)) {
            Client::appendQuery($apiQuery, 'quality', $quality, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'image/png';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * Use this endpoint to fetch a remote image URL and crop it to any image size
     * you want. This endpoint is very useful if you need to crop and display
     * remote images in your app or in case you want to make sure a 3rd party
     * image is properly served using a TLS protocol.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 400x400px.
     *
     * This endpoint does not follow HTTP redirects.
     *
     * @param string $url
     * @param ?int $width
     * @param ?int $height
     * @throws RevenexxException
     * @return string
     */
    public function avatarsGetImage(string $url, ?int $width = null, ?int $height = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/avatars/image'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'url', $url, 'form', true, false);
        if (!is_null($width)) {
            Client::appendQuery($apiQuery, 'width', $width, 'form', true, false);
        }
        if (!is_null($height)) {
            Client::appendQuery($apiQuery, 'height', $height, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'image/*';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * Use this endpoint to show your user initials avatar icon on your website or
     * app. By default, this route will try to print your logged-in user name or
     * email initials. You can also overwrite the user name if you pass the 'name'
     * parameter. If no name is given and no user is logged, an empty avatar will
     * be returned.
     *
     * You can use the color and background params to change the avatar colors. By
     * default, a random theme will be selected. The random theme will persist for
     * the user's initials when reloading the same theme will always return for
     * the same initials.
     *
     * When one dimension is specified and the other is 0, the image is scaled
     * with preserved aspect ratio. If both dimensions are 0, the API provides an
     * image at source quality. If dimensions are not specified, the default size
     * of image returned is 100x100px.
     *
     *
     * @param ?string $name
     * @param ?int $width
     * @param ?int $height
     * @param ?string $background
     * @throws RevenexxException
     * @return string
     */
    public function avatarsGetInitials(?string $name = null, ?int $width = null, ?int $height = null, ?string $background = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/avatars/initials'
        );

        $apiQuery = [];
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($width)) {
            Client::appendQuery($apiQuery, 'width', $width, 'form', true, false);
        }
        if (!is_null($height)) {
            Client::appendQuery($apiQuery, 'height', $height, 'form', true, false);
        }
        if (!is_null($background)) {
            Client::appendQuery($apiQuery, 'background', $background, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'image/png';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * Converts a given plain text to a QR code image. You can use the query
     * parameters to change the size and style of the resulting image.
     *
     *
     * @param string $text
     * @param ?int $size
     * @param ?int $margin
     * @param ?bool $download
     * @throws RevenexxException
     * @return string
     */
    public function avatarsGetQR(string $text, ?int $size = null, ?int $margin = null, ?bool $download = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/avatars/qr'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'text', $text, 'form', true, false);
        if (!is_null($size)) {
            Client::appendQuery($apiQuery, 'size', $size, 'form', true, false);
        }
        if (!is_null($margin)) {
            Client::appendQuery($apiQuery, 'margin', $margin, 'form', true, false);
        }
        if (!is_null($download)) {
            Client::appendQuery($apiQuery, 'download', $download, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'image/png';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }

    /**
     * Use this endpoint to capture a screenshot of any website URL. This endpoint
     * uses a headless browser to render the webpage and capture it as an image.
     *
     * You can configure the browser viewport size, theme, user agent,
     * geolocation, permissions, and more. Capture either just the viewport or the
     * full page scroll.
     *
     * When width and height are specified, the image is resized accordingly. If
     * both dimensions are 0, the API provides an image at original size. If
     * dimensions are not specified, the default viewport size is 1280x720px.
     *
     * @param string $url
     * @param ?array $headers
     * @param ?int $viewportWidth
     * @param ?int $viewportHeight
     * @param ?float $scale
     * @param ?AvatarsGetScreenshotTheme $theme
     * @param ?string $userAgent
     * @param ?bool $fullpage
     * @param ?string $locale
     * @param ?AvatarsGetScreenshotTimezone $timezone
     * @param ?float $latitude
     * @param ?float $longitude
     * @param ?float $accuracy
     * @param ?bool $touch
     * @param ?array $permissions
     * @param ?int $sleep
     * @param ?int $width
     * @param ?int $height
     * @param ?int $quality
     * @param ?AvatarsGetScreenshotOutput $output
     * @throws RevenexxException
     * @return string
     */
    public function avatarsGetScreenshot(string $url, ?array $headers = null, ?int $viewportWidth = null, ?int $viewportHeight = null, ?float $scale = null, ?AvatarsGetScreenshotTheme $theme = null, ?string $userAgent = null, ?bool $fullpage = null, ?string $locale = null, ?AvatarsGetScreenshotTimezone $timezone = null, ?float $latitude = null, ?float $longitude = null, ?float $accuracy = null, ?bool $touch = null, ?array $permissions = null, ?int $sleep = null, ?int $width = null, ?int $height = null, ?int $quality = null, ?AvatarsGetScreenshotOutput $output = null): string
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/avatars/screenshots'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'url', $url, 'form', true, false);
        if (!is_null($headers)) {
            Client::appendQuery($apiQuery, 'headers', $headers, 'form', true, false);
        }
        if (!is_null($viewportWidth)) {
            Client::appendQuery($apiQuery, 'viewportWidth', $viewportWidth, 'form', true, false);
        }
        if (!is_null($viewportHeight)) {
            Client::appendQuery($apiQuery, 'viewportHeight', $viewportHeight, 'form', true, false);
        }
        if (!is_null($scale)) {
            Client::appendQuery($apiQuery, 'scale', $scale, 'form', true, false);
        }
        if (!is_null($theme)) {
            Client::appendQuery($apiQuery, 'theme', $theme, 'form', true, false);
        }
        if (!is_null($userAgent)) {
            Client::appendQuery($apiQuery, 'userAgent', $userAgent, 'form', true, false);
        }
        if (!is_null($fullpage)) {
            Client::appendQuery($apiQuery, 'fullpage', $fullpage, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($timezone)) {
            Client::appendQuery($apiQuery, 'timezone', $timezone, 'form', true, false);
        }
        if (!is_null($latitude)) {
            Client::appendQuery($apiQuery, 'latitude', $latitude, 'form', true, false);
        }
        if (!is_null($longitude)) {
            Client::appendQuery($apiQuery, 'longitude', $longitude, 'form', true, false);
        }
        if (!is_null($accuracy)) {
            Client::appendQuery($apiQuery, 'accuracy', $accuracy, 'form', true, false);
        }
        if (!is_null($touch)) {
            Client::appendQuery($apiQuery, 'touch', $touch, 'form', true, false);
        }
        if (!is_null($permissions)) {
            Client::appendQuery($apiQuery, 'permissions', $permissions, 'form', true, false);
        }
        if (!is_null($sleep)) {
            Client::appendQuery($apiQuery, 'sleep', $sleep, 'form', true, false);
        }
        if (!is_null($width)) {
            Client::appendQuery($apiQuery, 'width', $width, 'form', true, false);
        }
        if (!is_null($height)) {
            Client::appendQuery($apiQuery, 'height', $height, 'form', true, false);
        }
        if (!is_null($quality)) {
            Client::appendQuery($apiQuery, 'quality', $quality, 'form', true, false);
        }
        if (!is_null($output)) {
            Client::appendQuery($apiQuery, 'output', $output, 'form', true, false);
        }

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'image/png';

        $apiResponse = $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams,
            'binary',
            $apiQuery
        );

        return $apiResponse;

    }
}
