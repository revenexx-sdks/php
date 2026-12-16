<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PageSite;

class PagesDelivery extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * One call gives a theme its whole chrome: header, footer and account
     * navigation, each under the key the theme looks it up by — of one site,
     * the shop unless `site` says `sales-portal`. Fetch all of them once and
     * index by `id`. A Sales Portal menu answers its typed items: a `page` item
     * carries `page` (`id`, `title`, `slug`, `route`) while that page is
     * published in the portal and is left out while it is not; `builtin` and
     * `link` items come as stored, `hidden` included, so the portal shows its
     * screens in the tenant's order and leaves out the hidden ones. A tenant
     * without a `main` menu gets no entry, which is the portal's cue to show its
     * own default navigation.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?PageSite $site
     * @throws RevenexxException
     * @return array
     */
    public function pagesDeliveryMenus(?int $limit = null, ?int $offset = null, ?string $order = null, ?PageSite $site = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/delivery/menus'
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
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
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
     * What a storefront calls to render a URL: `GET
     * /pages/delivery/page?slug=about-us&langcode=de`. Send exactly one selector
     * — `slug`, `route` or `id`. `slug` is matched against the page and then
     * against its translations, so a localized URL resolves to its page; `route`
     * finds the page served at a route, `/` being the home. Only pages of one
     * site are answered — the shop unless `site` says `sales-portal` — so the
     * shop never serves a portal page, by any selector. The portal reads its home
     * page "Heute" as `?site=sales-portal&route=/`; its block fields are the
     * regions the tenant edits around the fixed parts of that screen. Only the
     * PUBLISHED revision is served, so an edit in progress never leaks. What
     * comes back is finished rather than raw: `langcode` is resolved field by
     * field with the page's source language behind it, blocks whose publish
     * window has not opened or has already closed are left out, and every library
     * reference is expanded into the subtree it points at — so a renderer walks
     * the tree it is given and makes no second call for any of it.
     *
     * @param ?string $slug
     * @param ?string $id
     * @param ?string $langcode
     * @param ?string $audiences
     * @param ?string $consents
     * @param ?string $route
     * @param ?PageSite $site
     * @throws RevenexxException
     * @return array
     */
    public function pagesDeliveryPage(?string $slug = null, ?string $id = null, ?string $langcode = null, ?string $audiences = null, ?string $consents = null, ?string $route = null, ?PageSite $site = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/delivery/page'
        );

        $apiQuery = [];
        if (!is_null($slug)) {
            Client::appendQuery($apiQuery, 'slug', $slug, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($route)) {
            Client::appendQuery($apiQuery, 'route', $route, 'form', true, false);
        }
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
        }
        if (!is_null($langcode)) {
            Client::appendQuery($apiQuery, 'langcode', $langcode, 'form', true, false);
        }
        if (!is_null($audiences)) {
            Client::appendQuery($apiQuery, 'audiences', $audiences, 'form', true, false);
        }
        if (!is_null($consents)) {
            Client::appendQuery($apiQuery, 'consents', $consents, 'form', true, false);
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
     * The route a sitemap, a static build or a link picker is generated from.
     * Only pages that can be delivered — published AND pointing at the revision
     * a publish wrote, so a page created under a "published" default and never
     * published is not listed — and never a soft-deleted one; `filter` echoes
     * the predicates the route applies on its own. A `?status=` of your own is
     * ignored: this route is the published view by definition. Each page comes
     * with its addresses in every language, the storefront route it is served at
     * when that is not its slug, when it went live, whether it may be indexed,
     * and whether it renders as another record's template. `?updated_since=`
     * keeps a rebuild to the pages that changed. A page that stops being
     * published drops out of this list; that is announced as `page.unpublished`,
     * `page.archived` or `page.trashed`, and a page deleted outright as
     * `page.deleted`, each with the page id as `topic_id`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $bundle
     * @param ?string $updatedSince
     * @param ?PageSite $site
     * @throws RevenexxException
     * @return array
     */
    public function pagesDeliveryPages(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $bundle = null, ?string $updatedSince = null, ?PageSite $site = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/delivery/pages'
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
        if (!is_null($bundle)) {
            Client::appendQuery($apiQuery, 'bundle', $bundle, 'form', true, false);
        }
        if (!is_null($updatedSince)) {
            Client::appendQuery($apiQuery, 'updated_since', $updatedSince, 'form', true, false);
        }
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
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
     * What a storefront asks on every page: the pop-ups switched on, inside their
     * window and visible to this visitor — `audiences` and `consents` as for a
     * page; anonymous sees only those naming no audience — with their content
     * resolved in `langcode`. The storefront applies the trigger and the
     * frequency and posts impressions and clicks to the campaigns app (`POST
     * /v1/campaigns/touches`).
     *
     * @param ?string $langcode
     * @param ?string $audiences
     * @param ?string $consents
     * @throws RevenexxException
     * @return array
     */
    public function pagesDeliveryPopups(?string $langcode = null, ?string $audiences = null, ?string $consents = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/delivery/popups'
        );

        $apiQuery = [];
        if (!is_null($langcode)) {
            Client::appendQuery($apiQuery, 'langcode', $langcode, 'form', true, false);
        }
        if (!is_null($audiences)) {
            Client::appendQuery($apiQuery, 'audiences', $audiences, 'form', true, false);
        }
        if (!is_null($consents)) {
            Client::appendQuery($apiQuery, 'consents', $consents, 'form', true, false);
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
     * The same shape `GET /pages/delivery/page` answers, built from the
     * UNPUBLISHED working copy instead of the published revision — so a
     * reviewer without an editor account sees exactly what the storefront would
     * render.
     *
     * @param string $token
     * @param ?string $langcode
     * @throws RevenexxException
     * @return array
     */
    public function pagesDeliveryPreview(string $token, ?string $langcode = null): array
    {
        $apiPath = str_replace(
            ['{token}'],
            [\rawurlencode(Client::simpleValue($token, false, false))],
            '/v1/pages/delivery/preview/{token}'
        );

        $apiQuery = [];
        if (!is_null($langcode)) {
            Client::appendQuery($apiQuery, 'langcode', $langcode, 'form', true, false);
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
     * What a theme styles the whole storefront with, in one object keyed by
     * setting name, for one site — the shop unless `site` says `sales-portal`.
     * `appearance`, `design` and `customCss` are always present — `null` when
     * the tenant has not set them, which is the theme's cue to use its own
     * default — and any other key the tenant set is answered alongside them.
     *
     * @param ?PageSite $site
     * @throws RevenexxException
     * @return array
     */
    public function pagesDeliverySiteSettings(?PageSite $site = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/delivery/site-settings'
        );

        $apiQuery = [];
        if (!is_null($site)) {
            Client::appendQuery($apiQuery, 'site', $site, 'form', true, false);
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
     * Which page a product or a category renders with: `GET
     * /pages/delivery/template?type=product&id=5137` answers `{ "slug":
     * "product-detail" }`, and the theme then renders that page through `GET
     * /pages/delivery/page`. 404 means "use the default template" — no page is
     * assigned, or the one assigned is hidden or not published, so a visitor is
     * never sent to a page delivery would refuse.
     *
     * @param ?string $type
     * @param ?string $id
     * @throws RevenexxException
     * @return array
     */
    public function pagesDeliveryTemplate(?string $type = null, ?string $id = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/delivery/template'
        );

        $apiQuery = [];
        if (!is_null($type)) {
            Client::appendQuery($apiQuery, 'type', $type, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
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
     * One value that changes after every write that could change what the other
     * delivery reads answer: a publish, a page hidden or deleted, a menu, a
     * library item, a site setting or a template assignment written. A storefront
     * that keeps delivery answers in its own memory polls this every few seconds
     * and drops them when the value changes. Editor steps short of publishing
     * leave it as it was. `"0"` until the tenant first wrote anything.
     *
     * @throws RevenexxException
     * @return array
     */
    public function pagesDeliveryVersion(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/pages/delivery/version'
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
