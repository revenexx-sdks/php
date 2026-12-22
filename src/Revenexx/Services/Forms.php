<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\FormStatus;
use Revenexx\Enums\FormSubmissionStatus;
use Revenexx\Enums\FormSubmissionPruneRequestStatus;
use Revenexx\Enums\Lang;
use Revenexx\Enums\FormsVocabulariesGetName;

class Forms extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The catalogue of forms this tenant has authored, a page at a time. A row is
     * the whole form — `definition`, `settings`, `status`, `slug` — so a list
     * read is not a summary view that has to be followed by a read per row.
     *
     * Every column of a form except the three jsonb ones is an exact-match
     * filter, and they combine: `?slug=contact&status=live&limit=1` is how the
     * storefront resolves the form for a page, and it is why a page never needs
     * the form's id. The jsonb columns are the deliberate exception — a
     * comparison against `definition`, `settings` or `metadata` can only be
     * equality against the WHOLE document, which matches only for a caller who
     * already holds it, so there is no searching inside a form's fields from
     * here. (Sending one anyway is not a silent failure: `?definition={}` is
     * honoured as that whole-document equality, and `?definition=x` is refused
     * with 400 `invalid_value` naming the parameter.) A query key that is not a
     * filterable column is dropped rather than refused, and the `filter` echo in
     * the answer is what tells you which of the two happened: an empty echo
     * beside a query string that carried a filter means the filter was
     * misspelled.
     *
     * Paging is `limit`/`offset` with a single-column `order`. The default page
     * is 50 and 200 is the ceiling — a larger `limit` is clamped rather than
     * refused, and `page.limit` reports what was applied — while `page.total`
     * is the figure to show a merchant and `page.hasMore` answers whether another
     * page follows instead of leaving it to be inferred from a short one.
     * `order=created_at.desc` is the newest-first reading an editor wants.
     *
     * @param ?string $id
     * @param ?string $name
     * @param ?string $slug
     * @param ?FormStatus $status
     * @param ?string $campaignRef
     * @param ?string $leadStage
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function formsList(?string $id = null, ?string $name = null, ?string $slug = null, ?FormStatus $status = null, ?string $campaignRef = null, ?string $leadStage = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/forms'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($slug)) {
            Client::appendQuery($apiQuery, 'slug', $slug, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($campaignRef)) {
            Client::appendQuery($apiQuery, 'campaign_ref', $campaignRef, 'form', true, false);
        }
        if (!is_null($leadStage)) {
            Client::appendQuery($apiQuery, 'lead_stage', $leadStage, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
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
     * A form is born a `draft` and stays off the storefront until somebody moves
     * it to `live`, so creating one is safe: the cover BFF resolves live forms
     * only, and nothing renders until the status says it may. `definition` may be
     * omitted entirely — the row is then the empty shell the Form Builder fills
     * in.
     *
     * `slug` is the one field that is not free. It is unique per tenant and it is
     * what a storefront resolves a form by, so a create that reuses one is a 409
     * rather than a second form answering to the same page — and the collision
     * is often with a form the caller has never opened. Since 4.1.0 it may be
     * left out: the app then makes one from `name` and appends `-2`, `-3` …
     * until it is free, so only a slug the caller names can collide. `name` is
     * operator-facing only and may be anything.
     *
     * An unbounded definition is a storefront page nobody can load, so the tenant
     * sets a ceiling on how many named inputs one form may declare. Only nodes
     * carrying a non-empty `name` count against it: a form with twenty paragraphs
     * of legal text and three inputs is a three-field form. A definition over the
     * ceiling is a 422 and not a 400 — the payload is well formed and would
     * have been accepted under a higher limit — and the body names both the
     * count and the limit.
     *
     * @param string $name
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param ?array $definition
     * @param string|\Revenexx\Omitted|null $leadStage
     * @param array|\Revenexx\Omitted|null $metadata
     * @param array|\Revenexx\Omitted|null $settings
     * @param ?string $slug
     * @param ?FormStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsCreate(string $name, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, ?array $definition = null, string|\Revenexx\Omitted|null $leadStage = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $settings = \Revenexx\Omitted::Value, ?string $slug = null, ?FormStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/forms'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if (!is_null($definition)) {
            $apiParams['definition'] = $definition;
        }
        if ($leadStage !== \Revenexx\Omitted::Value) {
            $apiParams['lead_stage'] = $leadStage;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if ($settings !== \Revenexx\Omitted::Value) {
            $apiParams['settings'] = $settings;
        }
        if (!is_null($slug)) {
            $apiParams['slug'] = $slug;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * The building blocks a Form Builder palette inserts as they are: the consent
     * checkbox first, then the e-mail input it needs beside it.
     *
     * The consent block is a FormKit checkbox carrying `consent: {
     * subscription_type, channel }` — the node that makes a submission a
     * sign-up request to the consent app. Its words are German, with English as a
     * form translation in the shape `settings.i18n` keeps. It signs up for
     * `newsletter` by e-mail unless `subscription_type` names another code of the
     * consent app. Saved without an e-mail or phone input, a form with it is
     * refused with 422 `invalid_consent_field`, so `requires` names the e-mail
     * block.
     *
     * @param ?string $subscriptionType
     * @throws RevenexxException
     * @return array
     */
    public function formsBlocks(?string $subscriptionType = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/forms/blocks'
        );

        $apiQuery = [];
        if (!is_null($subscriptionType)) {
            Client::appendQuery($apiQuery, 'subscription_type', $subscriptionType, 'form', true, false);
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
     * Every tenant starts with one sample form so the Form Builder is never empty
     * and there is a live render and submit target from the first minute — the
     * `contact` slug the read examples throughout this document resolve against.
     *
     * Normally nobody calls it. The same seeding runs on `app.installed`, so a
     * tenant that has had the app for more than a moment already has the sample.
     *
     * It seeds ONCE per tenant (4.0.0). The sample is created as a draft, and the
     * app records that it did; a sample the merchant has rewritten is never
     * overwritten, and one the merchant deleted is not put back — by this call
     * or by a reinstall. A tenant that holds any form or submission already
     * counts as seeded. The answer says what happened, slug by slug: `created`
     * names what this call wrote, `existing` what is still there, `withheld` a
     * sample seeded before and since deleted.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsDefaults(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/forms/defaults'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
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
     * The inbox: every submission this tenant has received, a page at a time. A
     * row is the whole submission, `data` included, so the list is the inbox and
     * the detail view at once — nothing has to be fetched per row to show what
     * somebody wrote. Treat all of it as END-USER data.
     *
     * Every column except the two jsonb ones is an exact-match filter and they
     * combine, so `?form_slug=contact&status=new&order=created_at.desc` is the
     * unread inbox of one form, newest first. Two of those filters ask the same
     * question differently: `form_id` is the reliable one and survives a rename
     * of the form, while `form_slug` is the denormalised copy and needs neither a
     * join nor a prior lookup. What was SUBMITTED is not searchable here —
     * `data` is jsonb, and the only comparison available on it is equality
     * against the whole document, which matches only for a caller who already
     * holds the entire submission (`?data=x`, not being a JSON document at all,
     * is refused with 400 `invalid_value`) — so an inbox search belongs on top
     * of the rows this returns.
     *
     * Paging is `limit`/`offset` with a single-column `order`: the default page
     * is 50, 200 is the ceiling, and a larger `limit` is clamped rather than
     * refused. `page.total` is the count to put in front of a merchant while
     * `page.returned` is only what fitted on this page, and `page.hasMore` says
     * whether to ask for another.
     *
     * @param ?string $id
     * @param ?string $formId
     * @param ?string $formSlug
     * @param ?string $source
     * @param ?FormSubmissionStatus $status
     * @param ?string $contactId
     * @param ?string $pageUrl
     * @param ?string $campaignRef
     * @param ?string $leadStage
     * @param ?bool $isPreview
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function formsSubmissionsList(?string $id = null, ?string $formId = null, ?string $formSlug = null, ?string $source = null, ?FormSubmissionStatus $status = null, ?string $contactId = null, ?string $pageUrl = null, ?string $campaignRef = null, ?string $leadStage = null, ?bool $isPreview = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/forms/submissions'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($formId)) {
            Client::appendQuery($apiQuery, 'form_id', $formId, 'form', true, false);
        }
        if (!is_null($formSlug)) {
            Client::appendQuery($apiQuery, 'form_slug', $formSlug, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($pageUrl)) {
            Client::appendQuery($apiQuery, 'page_url', $pageUrl, 'form', true, false);
        }
        if (!is_null($campaignRef)) {
            Client::appendQuery($apiQuery, 'campaign_ref', $campaignRef, 'form', true, false);
        }
        if (!is_null($leadStage)) {
            Client::appendQuery($apiQuery, 'lead_stage', $leadStage, 'form', true, false);
        }
        if (!is_null($isPreview)) {
            Client::appendQuery($apiQuery, 'is_preview', $isPreview, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($order)) {
            Client::appendQuery($apiQuery, 'order', $order, 'form', true, false);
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
     * The storefront's path, and the moment a lead enters the platform. A stored
     * submission emits `form.submitted` onto the tenant event bus with the row
     * itself as the payload — that is the event an Integration Studio workflow
     * or a notification email listens to, and it is the only event this app
     * raises about a submission. A call that is refused therefore leaves no trace
     * anywhere: no row, and no automation that ever hears about it.
     *
     * Only a `live` form accepts submissions: a draft is still being built and an
     * archived form is no longer offered, so either is a 422 and nothing is
     * stored. The exception is a preview: a draft accepts a submission that
     * carries `preview_token`, a valid grant for that form from `POST
     * /v1/forms/{id}/preview-grant`. It is recorded with `is_preview: true`,
     * announced like any other, files no contact and signs nobody up. An archived
     * form refuses it all the same. A submission arrives `new` — or `spam` when
     * the honeypot caught it — and is filed under its form's own slug; a body
     * that names a `status` or a `form_slug` is not refused, and neither is read.
     * Triage is the inbox's, and which form collected a lead is the form's.
     *
     * It is also the only moment anything is known about a submission, so the
     * tenant's policy is applied here. If honeypot_field names a decoy and the
     * submission filled it in, the field is stripped — it is a trap, not an
     * answer the visitor gave, so it never reaches `data` — and spam_handling
     * (flag | reject) decides between storing the row as 'spam' and refusing
     * outright with 422.
     *
     * The answers are checked against the form's own definition (4.0.0): every
     * key in `data` has to be the `name` of one of its inputs, every input whose
     * `validation` says `required` has to be answered — unless it carries an
     * `if` condition this app does not evaluate — and a value has to have the
     * shape of its input type, as far as the type is one whose shape is
     * unambiguous. An input type this app does not know takes any value. The
     * honeypot decoy is stripped before the check, so it is never an unknown
     * field.
     *
     * The notification recipient is resolved once, here: the form's own
     * notify_email, else the tenant's, stamped into metadata.notify_email with
     * metadata.notify_source naming which of the two won. It is resolved at
     * insert rather than at delivery because the row IS the event payload — a
     * workflow reads the address off the event instead of re-resolving a form's
     * settings that may since have changed.
     *
     * @param array $data
     * @param string $formId
     * @param array|\Revenexx\Omitted|null $attribution
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param string|\Revenexx\Omitted|null $ip
     * @param string|\Revenexx\Omitted|null $locale
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $pageUrl
     * @param string|\Revenexx\Omitted|null $previewToken
     * @param string|\Revenexx\Omitted|null $source
     * @param string|\Revenexx\Omitted|null $userAgent
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsSubmissionsCreate(array $data, string $formId, array|\Revenexx\Omitted|null $attribution = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $ip = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $locale = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $pageUrl = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $previewToken = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $source = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $userAgent = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/forms/submissions'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($attribution !== \Revenexx\Omitted::Value) {
            $apiParams['attribution'] = $attribution;
        }
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        $apiParams['data'] = $data;
        $apiParams['form_id'] = $formId;
        if ($ip !== \Revenexx\Omitted::Value) {
            $apiParams['ip'] = $ip;
        }
        if ($locale !== \Revenexx\Omitted::Value) {
            $apiParams['locale'] = $locale;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($pageUrl !== \Revenexx\Omitted::Value) {
            $apiParams['page_url'] = $pageUrl;
        }
        if ($previewToken !== \Revenexx\Omitted::Value) {
            $apiParams['preview_token'] = $previewToken;
        }
        if ($source !== \Revenexx\Omitted::Value) {
            $apiParams['source'] = $source;
        }
        if ($userAgent !== \Revenexx\Omitted::Value) {
            $apiParams['user_agent'] = $userAgent;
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
     * The retention sweep. It deletes submissions the tenant has stopped
     * promising to keep — everything older than `submission_retention_days` —
     * and it is the one route in this app that reads that promise at all.
     *
     * Nothing runs on a timer — an app that quietly deletes a merchant's leads
     * on a schedule nobody watched is the failure mode worth avoiding. This is
     * the only thing that acts on submission_retention_days, it previews unless
     * dry_run is explicitly false, and it deletes at most 500 rows per call
     * (`remaining` says whether to call again).
     *
     * The sweep is TENANT-WIDE and cannot be narrowed to a market. A submission
     * carries no market: there is no such column, and the platform's scope
     * register is written by a best-effort trigger that only fires when the
     * writer sent `X-Revenexx-Market` — which the storefront omits whenever the
     * visitor has selected no market, and the Cockpit never sends. So an
     * unassigned row means "nobody recorded it" at least as often as it means
     * "global", and attributing it either way would risk deleting one market's
     * leads on another market's schedule.
     *
     * `submission_retention_days` is per market, because a retention period is a
     * legal answer and the law is territorial. The floor this sweep applies is
     * therefore the STRICTEST one in the tenant — the longest value configured
     * anywhere, baseline or market — and not the one the calling market sees.
     * `retention_days` reports it and `retention_market` names whose it was. The
     * consequence worth knowing: one market cannot prune on a shorter schedule
     * than another market promised, because the one sweep would take both
     * markets' rows.
     *
     * The floor is established, never assumed. If the tenant's markets cannot be
     * listed, or a settings read falls back to its declared defaults (which for
     * retention is 0 — no floor at all), or a stored retention value is not a
     * number of days within its bounds (4.0.0), the answer is 503 and nothing is
     * deleted.
     *
     * @param bool|\Revenexx\Omitted|null $dryRun
     * @param string|\Revenexx\Omitted|null $formSlug
     * @param bool|\Revenexx\Omitted|null $isPreview
     * @param int|\Revenexx\Omitted|null $olderThanDays
     * @param FormSubmissionPruneRequestStatus|\Revenexx\Omitted|null $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsSubmissionsPrune(bool|\Revenexx\Omitted|null $dryRun = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $formSlug = \Revenexx\Omitted::Value, bool|\Revenexx\Omitted|null $isPreview = \Revenexx\Omitted::Value, int|\Revenexx\Omitted|null $olderThanDays = \Revenexx\Omitted::Value, FormSubmissionPruneRequestStatus|\Revenexx\Omitted|null $status = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/forms/submissions/prune'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($dryRun !== \Revenexx\Omitted::Value) {
            $apiParams['dry_run'] = $dryRun;
        }
        if ($formSlug !== \Revenexx\Omitted::Value) {
            $apiParams['form_slug'] = $formSlug;
        }
        if ($isPreview !== \Revenexx\Omitted::Value) {
            $apiParams['is_preview'] = $isPreview;
        }
        if ($olderThanDays !== \Revenexx\Omitted::Value) {
            $apiParams['older_than_days'] = $olderThanDays;
        }
        if ($status !== \Revenexx\Omitted::Value) {
            $apiParams['status'] = $status;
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
     * Removes one submission permanently. There is no soft delete anywhere in
     * this app — no `deleted_at`, no trash, no undo — so the row and the
     * end-user data in it are gone when this answers.
     *
     * Nothing is emitted when they go. This app publishes `form.submitted` on
     * insert and has no delete event, so an automation that already acted on the
     * submission is never told it was withdrawn; if that matters, the withdrawal
     * has to be carried by whatever raised it.
     *
     * Nothing else is touched: the form keeps its `definition` and its other
     * submissions. Reach for this for the one-off — an erasure request, a test
     * row, a duplicate. For the many, use `POST /v1/forms/submissions/prune`,
     * which previews before it acts and cannot go below the tenant's
     * `submission_retention_days`; that floor does NOT apply here, so this route
     * deletes a submission the retention policy would still be keeping. And if
     * the point is to get a lead out of the inbox rather than out of the
     * database, PUT its `status` to `archived` instead.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsSubmissionsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/submissions/{id}'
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
     * One received submission, whole — the detail view behind a row of `GET
     * /v1/forms/submissions`.
     *
     * `data` is the substance: what the visitor actually typed, keyed by the
     * `name` of each node in the form's `definition`. Around it are `source` (the
     * page that carried the form), the inbox `status`, and the `metadata` this
     * app stamped at insert — `notify_email` and `notify_source`, the recipient
     * the `form.submitted` event carried, so a workflow and a human reading the
     * inbox see the same answer.
     *
     * Treat what comes back as END-USER data: a name, an address, an enquiry,
     * whatever the operator asked for. This is also the call the retention
     * preview points at — `POST /v1/forms/submissions/prune` deliberately
     * samples only id, form and date, so this route is where you look to see what
     * a sweep would actually take.
     *
     * What you read here is what was sent: under the shipped `submission_edit`
     * policy a PUT may move `status` and `metadata` and nothing else, so the
     * submitted values, the form and the arrival time are the record rather than
     * a draft.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function formsSubmissionsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/submissions/{id}'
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
     * Triage, not correction. What this route is FOR is moving the inbox `status`
     * — 'new' to 'read' as somebody opens the lead, 'archived' once it is dealt
     * with, 'spam' for what the honeypot did not catch — and stamping whatever
     * an integration keeps in `metadata`.
     *
     * A received submission is a record of what somebody sent, so under
     * submission_edit = 'status_only' (the default) those two are the only
     * columns that may move. A patch that would alter the submitted data, its
     * form or its timestamp is refused with 403, and the message names the
     * columns it refused. A patch that merely echoes the stored value back is not
     * a change and passes, so a client that PUTs the whole row still works.
     *
     * `updated_at` moves with the triage, which makes it evidence about the
     * handling and never about the submitted values. And if the point is to get a
     * lead out of the inbox rather than out of the database, this is the route
     * for it: set `status` to `archived` here instead of reaching for the delete,
     * which is permanent and has no undo.
     *
     * @param string $id
     * @param ?array $data
     * @param ?string $formId
     * @param ?string $formSlug
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $source
     * @param ?FormSubmissionStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsSubmissionsUpdate(string $id, ?array $data = null, ?string $formId = null, ?string $formSlug = null, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $source = \Revenexx\Omitted::Value, ?FormSubmissionStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/submissions/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($data)) {
            $apiParams['data'] = $data;
        }
        if (!is_null($formId)) {
            $apiParams['form_id'] = $formId;
        }
        if (!is_null($formSlug)) {
            $apiParams['form_slug'] = $formSlug;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if ($source !== \Revenexx\Omitted::Value) {
            $apiParams['source'] = $source;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * For the Cockpit's marketing start page „Was steht an?“: real
     * submissions of the last 30 days (neither test submissions nor spam) as a
     * KPI against the 30 days before, with how many are unread; submissions
     * nobody has looked at and drafts worked on in the last 30 days that are not
     * published as things that need attention. A form has no date to plan, so
     * `upcoming` is always empty.
     *
     * Every figure is one count. Plain strings in the language of `lang` or
     * Accept-Language (de unless en). The `from`/`to` window the start page sends
     * is accepted and has no effect.
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function formsSummary(?Lang $lang = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/forms/summary'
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

    /**
     * The enums this app publishes, so a client can discover them instead of
     * holding a copy. Names: form-statuses, submission-statuses.
     *
     * An entry carries the three things a menu needs — the `name` a URL is
     * built from, the human `title`, and a `description` of what the set decides
     * — and deliberately NOT the values. Enough to build a menu, not enough to
     * fill a select: `GET /forms/vocabularies/{name}` is the call for that, and a
     * client holding the qualified pair 'forms.<name>' builds that URL from the
     * pair alone, which is what makes reading this index worth more than
     * hard-coding two names.
     *
     * Both `title` and `description` come back either as a plain string or as a
     * locale map keyed by language tag; read the tag you want and fall back to
     * `en`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function formsVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/forms/vocabularies'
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
     * One vocabulary WITH its values: every value the column permits, each
     * carrying the `key` the database stores, the `title` and `description` a
     * human reads, a semantic badge `tone`, and a `final` flag for the values
     * that end the lifecycle. This is the call that fills a select or renders a
     * status badge. Names: form-statuses, submission-statuses.
     *
     * The values are read out of the column's CHECK constraint, so the served set
     * IS the enforced set and the two cannot drift — a value added to the
     * constraint appears here even before anyone labels it, titled from its own
     * key and falling back to `default_tone` for its badge. That is the whole
     * reason to come here rather than hard-code three statuses in a UI.
     *
     * Values come back in constraint order, which is lifecycle order, and
     * therefore the order a select should offer them in. `closed` says the set is
     * exhaustive: there is no value outside it this API will accept. `title` and
     * `description` are each either a plain string or a locale map keyed by
     * language tag — read the tag you want and fall back to `en` — and a
     * value nobody has translated is a bare string rather than an error.
     *
     * @param FormsVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function formsVocabulariesGet(FormsVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/forms/vocabularies/{name}'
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
     * Deleting a form deletes every submission it ever received.
     *
     * `submissions.form_id` is ON DELETE CASCADE, so the inbox goes with the
     * form, in the database, permanently. The form's preview grants go with it
     * too. Nothing is archived on the way out, no event is emitted for the
     * submissions that vanish, and there is no soft delete in this app to recover
     * them from. A submission is an end user's data, which is why this is the
     * first sentence rather than a footnote.
     *
     * That is what the tenant setting form_delete_policy (block | archive |
     * cascade, default 'block') stands in front of: REFUSE with 409 and the
     * count, ARCHIVE the form and keep everything, or CASCADE on purpose. A form
     * with no submissions always deletes, under every policy. Under 'archive', a
     * form that is ALREADY archived is deleted for good with its submissions
     * (4.0.0): archiving answered the first delete, and a second one asks for the
     * form and its inbox to go.
     *
     * That setting is the one in this app with ONE value for the whole tenant.
     * The other six are per-market, because what they decide is market-local;
     * this one is not, so `X-Revenexx-Market` does not change the answer this
     * route gives. A market that could set 'cascade' for itself would be deleting
     * leads that belong to markets which had said 'block'.
     *
     * Both the 409 body and the 200 body carry `submissions`, the number of rows
     * at stake. It counts the form's WHOLE inbox — every market, not the share
     * belonging to the one a request names — because that is what the cascade
     * takes. It is the only figure a merchant has to judge this by, so read it
     * before allowing the cascade, and `GET /v1/forms/submissions?form_id=…` is
     * how to see what they are first.
     *
     * The policy is a guard on THIS route, not a database constraint: the cascade
     * is what the database does on its own, and a client that removes the row by
     * some other path gets it with nothing in front of it.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/{id}'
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
     * The whole form: `definition` — the flat FormKit node array the storefront
     * renders verbatim — plus `settings`, `status` and `slug`.
     *
     * This is the route for an id you are already holding: a submission's
     * `form_id`, a row the Cockpit list handed you. A storefront resolving a PAGE
     * does not come here, because it has a slug and not an id — `GET
     * /v1/forms?slug=contact&status=live&limit=1` is the call that answers that,
     * and the `status` filter is what keeps a half-built form off a live page.
     * There is no filtering on this route at all: a `draft` form comes back
     * exactly like a published one, so a caller that must not render a draft has
     * to check `status` itself.
     *
     * Nothing is folded in on the way out. The `definition` is returned in the
     * language it was authored in — the per-form `i18n` overlay is applied by
     * the storefront BFF, not by this API — and the submissions the form has
     * collected are neither included nor counted here. The inbox for one form is
     * `GET /v1/forms/submissions?form_id=…`, and it is worth asking for before
     * a delete: see `DELETE /v1/forms/{id}`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function formsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/{id}'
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
     * A partial update over everything a create may set — `definition`,
     * `settings`, `status`, `name`, `slug`, `metadata` — where an omitted field
     * keeps the value it has. It is the write behind the Form Builder's save, and
     * equally behind the one-field change that publishes a form by moving
     * `status` from `draft` to `live`. `updated_at` is stamped on every call, so
     * it is the column an editor sorts by.
     *
     * An editor may send the whole record back. `id`, `created_at` and
     * `updated_at` in the body are ignored rather than refused, so a save that
     * echoes the stored form works; a body that carries nothing else is an empty
     * change. An `id` other than the path's, or a `tenant_id` other than the
     * request's, is not an echo: it is refused with 400 and the code
     * `store_owned_field`, naming the field.
     *
     * The same field ceiling applies as on the create, or a form would simply
     * grow past it later: the tenant's `max_form_fields` is counted over the
     * nodes of the NEW `definition` that carry a non-empty `name`, and a
     * definition above it is refused with 422 rather than stored truncated.
     *
     * Moving `slug` is the edit to think about twice. It is unique per tenant, so
     * a rename onto a slug another form holds is a 409 — but it is the rename
     * that SUCCEEDS that changes behaviour, because the slug is how a storefront
     * page resolves this form: change it and the page naming the old one resolves
     * nothing. The submissions already collected are unaffected either way; each
     * keeps the slug it arrived under in its own `form_slug`, which is exactly
     * what that copy is for.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param ?array $definition
     * @param string|\Revenexx\Omitted|null $leadStage
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param array|\Revenexx\Omitted|null $settings
     * @param ?string $slug
     * @param ?FormStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsUpdate(string $id, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, ?array $definition = null, string|\Revenexx\Omitted|null $leadStage = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, array|\Revenexx\Omitted|null $settings = \Revenexx\Omitted::Value, ?string $slug = null, ?FormStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if (!is_null($definition)) {
            $apiParams['definition'] = $definition;
        }
        if ($leadStage !== \Revenexx\Omitted::Value) {
            $apiParams['lead_stage'] = $leadStage;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($settings !== \Revenexx\Omitted::Value) {
            $apiParams['settings'] = $settings;
        }
        if (!is_null($slug)) {
            $apiParams['slug'] = $slug;
        }
        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * What a submission to this form sets off, in plain words and in order —
     * worded from the stored form alone, in the caller's language
     * (`Accept-Language`: English when asked for, German otherwise).
     *
     * `steps` is a checklist: the thank-you text, the recipient the submission is
     * reported to (the form's own, else the tenant's fallback), the contact the
     * sender is filed as, one step per consent field (a double opt-in into the
     * mailing list for its subscription type) and the campaign. What the form
     * does is `state: ok`; a gap the merchant can close — a draft, no thank-you
     * text, no recipient, no consent field, a contact stage with no e-mail or
     * phone input — is `state: warning` with an `action` (`route`, `label`)
     * leading to where it is closed.
     *
     * `elsewhere` names what other areas may do with a submission — an audience
     * with a rule on this form, an automation starting on `form.submitted` — as
     * hints: they are decided there and not known here. `advanced` holds the
     * technical facts the screens used to lead with: the event, a custom event
     * name, where the recipient comes from and the storefront hand-offs (webhook,
     * entity).
     *
     * @param string $id
     * @param ?string $acceptLanguage
     * @throws RevenexxException
     * @return array
     */
    public function formsAfterSubmit(string $id, ?string $acceptLanguage = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/{id}/after-submit'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($acceptLanguage)) {
            $apiHeaders['Accept-Language'] = Client::simpleValue($acceptLanguage, false, false);
        }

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
     * "Ready to go?" for one form, in the caller's language: `ready` and one item
     * per thing a form needs — fields that ask something, an e-mail or phone
     * input beside a consent field, a consent field, a thank-you text, a
     * recipient, and the status.
     *
     * `state` is `ok`, `warning` (shown, does not block) or `error` (blocks: no
     * field asks anything, or a consent field nobody can be written to). An empty
     * value is never `ok`. A gap carries an `action` (`label`, `route`) leading
     * to where it is closed. The list is advisory: publishing a form refuses none
     * of it.
     *
     * @param string $id
     * @param ?string $acceptLanguage
     * @throws RevenexxException
     * @return array
     */
    public function formsChecklist(string $id, ?string $acceptLanguage = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/{id}/checklist'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($acceptLanguage)) {
            $apiHeaders['Accept-Language'] = Client::simpleValue($acceptLanguage, false, false);
        }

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
     * Submissions in the last 30 days against the 30 days before, and how many of
     * the recent ones ticked a consent — test submissions and spam left out and
     * counted as left out. In the caller's language.
     *
     * `rows` is a bar list (`label`, `value`, `display`, `sub`, `share`, a
     * `footer` row for what was left out). The figures count at most the newest
     * 5,000 submissions of the 60 days. `orders` is null: the orders that
     * followed a submission are not counted yet.
     *
     * @param string $id
     * @param ?string $acceptLanguage
     * @throws RevenexxException
     * @return array
     */
    public function formsFigures(string $id, ?string $acceptLanguage = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/{id}/figures'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($acceptLanguage)) {
            $apiHeaders['Accept-Language'] = Client::simpleValue($acceptLanguage, false, false);
        }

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
     * A short-lived token that lets this form be test-submitted before it is
     * live. A draft form refuses every submission; a submission that carries this
     * token in `preview_token` is accepted and recorded as a test submission
     * (`is_preview: true`), so an operator can try a form end to end,
     * notifications included, before publishing it.
     *
     * The token is bound to this one form and expires after `ttl_hours` (default
     * 72, at most 168). It is the only trusted sign of a preview this API has:
     * identity headers do not reach the app and anything else in a body is the
     * caller's own word. Hand it only to the preview, never to a public page. An
     * archived form takes no submissions, preview or not, so it gets no grant.
     *
     * A grant ends with its expiry, with its form — deleting the form deletes
     * its grants — or when it is revoked: `GET /v1/forms/{id}/preview-grants`
     * lists a form's grants and `DELETE /v1/forms/{id}/preview-grants/{grant_id}`
     * revokes one.
     *
     * @param string $id
     * @param int|\Revenexx\Omitted|null $ttlHours
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsPreviewGrant(string $id, int|\Revenexx\Omitted|null $ttlHours = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/{id}/preview-grant'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($ttlHours !== \Revenexx\Omitted::Value) {
            $apiParams['ttl_hours'] = $ttlHours;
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
     * Every preview grant issued for this form, newest first, live or expired —
     * so an operator can see who handed out a test link and until when, and
     * revoke one that should not run its course.
     *
     * A listed grant never carries its token. The token is what lets a draft be
     * test-submitted, and it is shown once, in the answer that issues it; a list
     * is read far more widely than a grant is issued. `expired` says whether the
     * grant still opens the form.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function formsPreviewGrantsList(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/{id}/preview-grants'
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
     * Ends one preview grant before it expires. From this answer on, a submission
     * carrying its token is refused with 422 `preview_grant_invalid`, as a token
     * nobody issued is.
     *
     * Test submissions already recorded under the grant stay: they are cleared by
     * the retention sweep on the test-submission period, or one by one. Revoking
     * is permanent; issue a new grant for a new test.
     *
     * @param string $id
     * @param string $grantId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function formsPreviewGrantsRevoke(string $id, string $grantId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{grant_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($grantId, false, false))],
            '/v1/forms/{id}/preview-grants/{grant_id}'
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
     * How this form is put on a storefront page, and the slug and preview facts
     * that belong with sharing rather than beside Save. In the caller's language.
     *
     * A form is embedded through the Experience Studio's Form block, which names
     * it by `slug`; only a `live` form is `embeddable`. `link` is null: the
     * storefront offers no page of its own per form, so there is no address to
     * hand out. `preview_grants_active` counts the preview links that still open
     * the form — never their tokens, which are shown once when issued (`POST
     * /v1/forms/{id}/preview-grant`).
     *
     * @param string $id
     * @param ?string $acceptLanguage
     * @throws RevenexxException
     * @return array
     */
    public function formsShare(string $id, ?string $acceptLanguage = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/forms/{id}/share'
        );

        $apiQuery = [];

        $apiParams = [];

        $apiHeaders = [];
        $apiHeaders['accept'] = 'application/json';
        if (!is_null($acceptLanguage)) {
            $apiHeaders['Accept-Language'] = Client::simpleValue($acceptLanguage, false, false);
        }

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
