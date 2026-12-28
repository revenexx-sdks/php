<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\CustomersContactsListStatus;
use Revenexx\Enums\CustomersContactsListShopAccess;
use Revenexx\Enums\OrderApprovalMode;
use Revenexx\Enums\RegistrationStatus;
use Revenexx\Enums\LeadSource;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\ContactCreateRequestRegistrationStatus;
use Revenexx\Enums\ContactStatus;
use Revenexx\Enums\ContactActivityKind;
use Revenexx\Enums\ContactRevokeAccessRequestReason;

class CustomersContacts extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A contact event is one entry on a customer's timeline: an activity somebody
     * logged (a call, a visit, a meeting, a note) or a registration decision this
     * app recorded itself. Every entry is keyed by a CONTACT and stamped with the
     * organization derived from that contact, so a company's history is one
     * indexed read rather than a join. What was filed is never edited and nothing
     * is deleted, which is what makes it usable as evidence; only the follow-up
     * half — due date, assignee, done — changes, through PUT
     * /customers/contact_events/{id}. The activity feed, filtered by whichever
     * column the question needs: `contact_id` for one person, `organization_id`
     * for a whole company, `kind` for one type of activity. `kind: "system"` is
     * this app's own registration decision trail (`registration.submitted` /
     * `.approved` / `.rejected`), and no caller may file one of those. Paged with
     * `limit`/`offset`/`order`; newest first is `order=occurred_at.desc`. A SALES
     * USER is answered only the entries of the organizations in their data scope
     * for `revenexx.customers.activities.read`, and the entries of a person whose
     * `owner_id` is their own code: any other entry is absent from a list and its
     * total, and a 404 at its address. A list reaches an owned person's entries
     * outside that scope only by `contact_id=<that person>`; an unfiltered list
     * is narrowed by company.
     *
     * @param ?string $id
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $kind
     * @param ?string $name
     * @param ?string $subject
     * @param ?string $actor
     * @param ?string $occurredAt
     * @param ?string $dueAt
     * @param ?string $assignee
     * @param ?string $doneAt
     * @param ?string $createdAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function customersContactEventsList(?string $id = null, ?string $contactId = null, ?string $organizationId = null, ?string $kind = null, ?string $name = null, ?string $subject = null, ?string $actor = null, ?string $occurredAt = null, ?string $dueAt = null, ?string $assignee = null, ?string $doneAt = null, ?string $createdAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contact_events'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($subject)) {
            Client::appendQuery($apiQuery, 'subject', $subject, 'form', true, false);
        }
        if (!is_null($actor)) {
            Client::appendQuery($apiQuery, 'actor', $actor, 'form', true, false);
        }
        if (!is_null($occurredAt)) {
            Client::appendQuery($apiQuery, 'occurred_at', $occurredAt, 'form', true, false);
        }
        if (!is_null($dueAt)) {
            Client::appendQuery($apiQuery, 'due_at', $dueAt, 'form', true, false);
        }
        if (!is_null($assignee)) {
            Client::appendQuery($apiQuery, 'assignee', $assignee, 'form', true, false);
        }
        if (!is_null($doneAt)) {
            Client::appendQuery($apiQuery, 'done_at', $doneAt, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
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
     * A contact event is one entry on a customer's timeline: an activity somebody
     * logged (a call, a visit, a meeting, a note) or a registration decision this
     * app recorded itself. Every entry is keyed by a CONTACT and stamped with the
     * organization derived from that contact, so a company's history is one
     * indexed read rather than a join. What was filed is never edited and nothing
     * is deleted, which is what makes it usable as evidence; only the follow-up
     * half — due date, assignee, done — changes, through PUT
     * /customers/contact_events/{id}. One timeline entry by id. What was filed is
     * what was recorded at the time; the due date, the assignee and the done date
     * are as they stand now. A SALES USER is answered only the entries of the
     * organizations in their data scope for `revenexx.customers.activities.read`,
     * and the entries of a person whose `owner_id` is their own code: any other
     * entry is absent from a list and its total, and a 404 at its address. A list
     * reaches an owned person's entries outside that scope only by
     * `contact_id=<that person>`; an unfiltered list is narrowed by company.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersContactEventsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contact_events/{id}'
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
     * A contact is a PERSON, and the unit that logs in: one platform user, one
     * email address, one role held inside its organization. A contact without an
     * organization is a standalone buyer rather than an error, and two people at
     * the same company are two contacts sharing an `organization_id`. The people
     * list, and the read behind an approval queue: `registration_status=pending`
     * is every application waiting for a decision. Every column is a filter —
     * `external_user_id` in particular is how a storefront turns a platform auth
     * id back into a customer — and the page is `limit`/`offset`/`order`. A
     * SALES USER is answered only the contacts of the organizations in their data
     * scope for `revenexx.customers.contacts.read`, and the contacts whose
     * `owner_id` is their own code, with or without a company: any other contact
     * is absent from a list and its total, and a 404 at its address. A list
     * reaches the owned contacts outside that scope only by `owner_id=<own
     * code>`; an unfiltered list is narrowed by company.
     *
     * @param ?string $id
     * @param ?string $organizationId
     * @param ?string $email
     * @param ?string $username
     * @param ?string $firstName
     * @param ?string $lastName
     * @param ?string $phone
     * @param ?string $jobTitle
     * @param ?string $salutation
     * @param ?string $role
     * @param ?CustomersContactsListStatus $status
     * @param ?CustomersContactsListShopAccess $shopAccess
     * @param ?string $invitedAt
     * @param ?string $accessBlockedReason
     * @param ?OrderApprovalMode $orderApprovalMode
     * @param ?float $orderApprovalLimit
     * @param ?RegistrationStatus $registrationStatus
     * @param ?string $registrationDecidedAt
     * @param ?string $registrationDecidedBy
     * @param ?string $registrationReason
     * @param ?string $locale
     * @param ?bool $consentMarketing
     * @param ?string $lifecycleStage
     * @param ?string $lifecycleChangedAt
     * @param ?LeadSource $leadSource
     * @param ?string $leadSourceRef
     * @param ?string $ownerId
     * @param ?int $leadScore
     * @param ?string $consentMarketingSyncedAt
     * @param ?bool $isPrimary
     * @param ?string $externalUserId
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $deletedAt
     * @param ?string $deletedBy
     * @param ?string $deletedById
     * @param ?string $trashBatch
     * @param ?string $purgeAt
     * @param ?string $purgeBlockedReason
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?Trashed $trashed
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $deletionRequestedAt
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsList(?string $id = null, ?string $organizationId = null, ?string $email = null, ?string $username = null, ?string $firstName = null, ?string $lastName = null, ?string $phone = null, ?string $jobTitle = null, ?string $salutation = null, ?string $role = null, ?CustomersContactsListStatus $status = null, ?CustomersContactsListShopAccess $shopAccess = null, ?string $invitedAt = null, ?string $accessBlockedReason = null, ?OrderApprovalMode $orderApprovalMode = null, ?float $orderApprovalLimit = null, ?RegistrationStatus $registrationStatus = null, ?string $registrationDecidedAt = null, ?string $registrationDecidedBy = null, ?string $registrationReason = null, ?string $locale = null, ?bool $consentMarketing = null, ?string $lifecycleStage = null, ?string $lifecycleChangedAt = null, ?LeadSource $leadSource = null, ?string $leadSourceRef = null, ?string $ownerId = null, ?int $leadScore = null, ?string $consentMarketingSyncedAt = null, ?bool $isPrimary = null, ?string $externalUserId = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $deletedAt = null, ?string $deletedBy = null, ?string $deletedById = null, ?string $trashBatch = null, ?string $purgeAt = null, ?string $purgeBlockedReason = null, ?string $createdAt = null, ?string $updatedAt = null, ?Trashed $trashed = null, ?int $limit = null, ?int $offset = null, ?string $order = null, ?string $deletionRequestedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contacts'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($email)) {
            Client::appendQuery($apiQuery, 'email', $email, 'form', true, false);
        }
        if (!is_null($username)) {
            Client::appendQuery($apiQuery, 'username', $username, 'form', true, false);
        }
        if (!is_null($firstName)) {
            Client::appendQuery($apiQuery, 'first_name', $firstName, 'form', true, false);
        }
        if (!is_null($lastName)) {
            Client::appendQuery($apiQuery, 'last_name', $lastName, 'form', true, false);
        }
        if (!is_null($phone)) {
            Client::appendQuery($apiQuery, 'phone', $phone, 'form', true, false);
        }
        if (!is_null($jobTitle)) {
            Client::appendQuery($apiQuery, 'job_title', $jobTitle, 'form', true, false);
        }
        if (!is_null($salutation)) {
            Client::appendQuery($apiQuery, 'salutation', $salutation, 'form', true, false);
        }
        if (!is_null($role)) {
            Client::appendQuery($apiQuery, 'role', $role, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($shopAccess)) {
            Client::appendQuery($apiQuery, 'shop_access', $shopAccess, 'form', true, false);
        }
        if (!is_null($invitedAt)) {
            Client::appendQuery($apiQuery, 'invited_at', $invitedAt, 'form', true, false);
        }
        if (!is_null($accessBlockedReason)) {
            Client::appendQuery($apiQuery, 'access_blocked_reason', $accessBlockedReason, 'form', true, false);
        }
        if (!is_null($orderApprovalMode)) {
            Client::appendQuery($apiQuery, 'order_approval_mode', $orderApprovalMode, 'form', true, false);
        }
        if (!is_null($orderApprovalLimit)) {
            Client::appendQuery($apiQuery, 'order_approval_limit', $orderApprovalLimit, 'form', true, false);
        }
        if (!is_null($registrationStatus)) {
            Client::appendQuery($apiQuery, 'registration_status', $registrationStatus, 'form', true, false);
        }
        if (!is_null($registrationDecidedAt)) {
            Client::appendQuery($apiQuery, 'registration_decided_at', $registrationDecidedAt, 'form', true, false);
        }
        if (!is_null($registrationDecidedBy)) {
            Client::appendQuery($apiQuery, 'registration_decided_by', $registrationDecidedBy, 'form', true, false);
        }
        if (!is_null($registrationReason)) {
            Client::appendQuery($apiQuery, 'registration_reason', $registrationReason, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($consentMarketing)) {
            Client::appendQuery($apiQuery, 'consent_marketing', $consentMarketing, 'form', true, false);
        }
        if (!is_null($lifecycleStage)) {
            Client::appendQuery($apiQuery, 'lifecycle_stage', $lifecycleStage, 'form', true, false);
        }
        if (!is_null($lifecycleChangedAt)) {
            Client::appendQuery($apiQuery, 'lifecycle_changed_at', $lifecycleChangedAt, 'form', true, false);
        }
        if (!is_null($leadSource)) {
            Client::appendQuery($apiQuery, 'lead_source', $leadSource, 'form', true, false);
        }
        if (!is_null($leadSourceRef)) {
            Client::appendQuery($apiQuery, 'lead_source_ref', $leadSourceRef, 'form', true, false);
        }
        if (!is_null($ownerId)) {
            Client::appendQuery($apiQuery, 'owner_id', $ownerId, 'form', true, false);
        }
        if (!is_null($leadScore)) {
            Client::appendQuery($apiQuery, 'lead_score', $leadScore, 'form', true, false);
        }
        if (!is_null($consentMarketingSyncedAt)) {
            Client::appendQuery($apiQuery, 'consent_marketing_synced_at', $consentMarketingSyncedAt, 'form', true, false);
        }
        if (!is_null($isPrimary)) {
            Client::appendQuery($apiQuery, 'is_primary', $isPrimary, 'form', true, false);
        }
        if (!is_null($externalUserId)) {
            Client::appendQuery($apiQuery, 'external_user_id', $externalUserId, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
        }
        if (!is_null($deletedAt)) {
            Client::appendQuery($apiQuery, 'deleted_at', $deletedAt, 'form', true, false);
        }
        if (!is_null($deletedBy)) {
            Client::appendQuery($apiQuery, 'deleted_by', $deletedBy, 'form', true, false);
        }
        if (!is_null($deletedById)) {
            Client::appendQuery($apiQuery, 'deleted_by_id', $deletedById, 'form', true, false);
        }
        if (!is_null($trashBatch)) {
            Client::appendQuery($apiQuery, 'trash_batch', $trashBatch, 'form', true, false);
        }
        if (!is_null($purgeAt)) {
            Client::appendQuery($apiQuery, 'purge_at', $purgeAt, 'form', true, false);
        }
        if (!is_null($purgeBlockedReason)) {
            Client::appendQuery($apiQuery, 'purge_blocked_reason', $purgeBlockedReason, 'form', true, false);
        }
        if (!is_null($deletionRequestedAt)) {
            Client::appendQuery($apiQuery, 'deletion_requested_at', $deletionRequestedAt, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
        }
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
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
     * A contact is a PERSON, and the unit that logs in: one platform user, one
     * email address, one role held inside its organization. A contact without an
     * organization is a standalone buyer rather than an error, and two people at
     * the same company are two contacts sharing an `organization_id`. Creates the
     * person and their platform login together, so a contact that exists can
     * always sign in. `role` names one of this tenant's own roles and decides
     * what they may do; `registration_status` may only be set to `pending` or
     * `approved` here, because a rejection has to carry a reason and that is the
     * reject route's job. Two rows of this tenant may not share `email`,
     * `external_user_id` (while external_user_id IS NOT NULL), `external_id`
     * (while external_id IS NOT NULL) or `username` (while username IS NOT NULL).
     * A SALES USER creates a person at a company in their data scope for
     * `revenexx.customers.contacts.manage` (another company is a 404), or a lead
     * without a company under `revenexx.customers.leads.manage`: such a person
     * starts at the stage `lead` when none is named, may not be a `customer`, and
     * has no login. A person at a stage short of `customer` is owned by the sales
     * user; another `owner_id` is refused. They may send the person's name,
     * email, username, phone, job title, salutation, role, locale, `is_primary`
     * and the pipeline fields; a registration status, an invitation, the access
     * status, the approval limit, the consent flag, the settings, the metadata
     * and the source keys are refused. No invitation is sent.
     *
     * @param string $email
     * @param ?string $createdAt
     * @param string|\Revenexx\Omitted|null $externalId
     * @param string|\Revenexx\Omitted|null $firstName
     * @param ?bool $isPrimary
     * @param string|\Revenexx\Omitted|null $jobTitle
     * @param string|\Revenexx\Omitted|null $lastName
     * @param string|\Revenexx\Omitted|null $locale
     * @param float|\Revenexx\Omitted|null $orderApprovalLimit
     * @param ?OrderApprovalMode $orderApprovalMode
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $phone
     * @param ?ContactCreateRequestRegistrationStatus $registrationStatus
     * @param ?string $role
     * @param string|\Revenexx\Omitted|null $salutation
     * @param ?ContactStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsCreate(string $email, ?string $createdAt = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $firstName = \Revenexx\Omitted::Value, ?bool $isPrimary = null, string|\Revenexx\Omitted|null $jobTitle = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $lastName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $locale = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $orderApprovalLimit = \Revenexx\Omitted::Value, ?OrderApprovalMode $orderApprovalMode = null, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $phone = \Revenexx\Omitted::Value, ?ContactCreateRequestRegistrationStatus $registrationStatus = null, ?string $role = null, string|\Revenexx\Omitted|null $salutation = \Revenexx\Omitted::Value, ?ContactStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contacts'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($createdAt)) {
            $apiParams['created_at'] = $createdAt;
        }
        $apiParams['email'] = $email;
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($firstName !== \Revenexx\Omitted::Value) {
            $apiParams['first_name'] = $firstName;
        }
        if (!is_null($isPrimary)) {
            $apiParams['is_primary'] = $isPrimary;
        }
        if ($jobTitle !== \Revenexx\Omitted::Value) {
            $apiParams['job_title'] = $jobTitle;
        }
        if ($lastName !== \Revenexx\Omitted::Value) {
            $apiParams['last_name'] = $lastName;
        }
        if ($locale !== \Revenexx\Omitted::Value) {
            $apiParams['locale'] = $locale;
        }
        if ($orderApprovalLimit !== \Revenexx\Omitted::Value) {
            $apiParams['order_approval_limit'] = $orderApprovalLimit;
        }
        if (!is_null($orderApprovalMode)) {
            $apiParams['order_approval_mode'] = $orderApprovalMode;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($phone !== \Revenexx\Omitted::Value) {
            $apiParams['phone'] = $phone;
        }
        if (!is_null($registrationStatus)) {
            $apiParams['registration_status'] = $registrationStatus;
        }
        if (!is_null($role)) {
            $apiParams['role'] = $role;
        }
        if ($salutation !== \Revenexx\Omitted::Value) {
            $apiParams['salutation'] = $salutation;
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
     * What `POST /customers/contacts/{contact_id}/password` does, for up to 50
     * people in one call: a move from another shop, or a list of test logins.
     * Each entry names one person by `contact_id`, `external_id`, `email` or
     * `username` and carries `password` or `password_hash`. Each entry succeeds
     * or fails on its own and the answer says which, in the order sent. Nobody is
     * mailed. Merchant only.
     *
     * @param array $items
     * @param string|\Revenexx\Omitted|null $actor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsSetPasswords(array $items, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contacts/passwords'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        $apiParams['items'] = $items;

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
     * Deletes every contact in the trash for good, oldest first and at most fifty
     * per call, each checked on its own exactly like a second DELETE. A contact
     * something still blocks stays in the trash and is listed with the reason;
     * the rest go. POST again while `more` is true. An administrator's right,
     * never a buyer's.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsTrashEmpty(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/contacts/trash/empty'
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
     * This is how a call, a visit, a meeting, an email or a plain note reaches
     * one person's timeline. It writes a contact_events row with kind != 'system'
     * and emits contact_event.created, so an activity travels on the same bus as
     * a registration decision and a timeline is one query rather than a union.
     * organization_id is DERIVED from the contact, never taken from the body —
     * an activity cannot be filed under a company the person does not belong to.
     * A SALES USER needs `revenexx.customers.activities.manage` and reaches only
     * the people, companies and entries of the organizations in their data scope
     * for that key, and the people they own (`owner_id` is their code) with their
     * entries: any other one is a 404, and nothing is written.
     *
     * @param string $contactId
     * @param string $subject
     * @param string|\Revenexx\Omitted|null $actor
     * @param string|\Revenexx\Omitted|null $assignee
     * @param string|\Revenexx\Omitted|null $dueAt
     * @param ?ContactActivityKind $kind
     * @param string|\Revenexx\Omitted|null $note
     * @param string|\Revenexx\Omitted|null $occurredAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsEventsCreate(string $contactId, string $subject, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $assignee = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dueAt = \Revenexx\Omitted::Value, ?ContactActivityKind $kind = null, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $occurredAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/events'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        if ($assignee !== \Revenexx\Omitted::Value) {
            $apiParams['assignee'] = $assignee;
        }
        if ($dueAt !== \Revenexx\Omitted::Value) {
            $apiParams['due_at'] = $dueAt;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        if ($occurredAt !== \Revenexx\Omitted::Value) {
            $apiParams['occurred_at'] = $occurredAt;
        }
        $apiParams['subject'] = $subject;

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
     * Repair the one contact an import leaves unable to sign in. A contact
     * created through this API is mirrored as a platform login in the same call;
     * a contact written straight into the record by a migration or an ERP feed is
     * not, and reads as a customer everywhere while being able to do nothing —
     * no password, no recovery, and "no account found for that address" as the
     * only explanation. This call creates the missing login and links it. It is
     * idempotent: a contact that already has one is answered with it and
     * `created` false, and nothing is touched, so a whole import is healed with
     * one call per contact and is safe to re-run. It takes no password — the
     * person is handed to `POST /customers/auth/recovery` and mints their own. It
     * mirrors the state it finds: a blocked contact, or one whose registration is
     * still pending or rejected, gets its login created DISABLED, so a repair can
     * never hand access to somebody who was refused it. A contact in the trash
     * gets none and is answered 409 `in_trash`, with the address that restores
     * it. And it delivers nothing at all — telling the person is what the
     * invitation is for.
     *
     * @param string $contactId
     * @param string|\Revenexx\Omitted|null $createdBy
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsIdentity(string $contactId, string|\Revenexx\Omitted|null $createdBy = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/identity'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($createdBy !== \Revenexx\Omitted::Value) {
            $apiParams['created_by'] = $createdBy;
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
     * Tell somebody they were added to a company. A deliberate act rather than a
     * side effect of creating the contact: a merchant entering a colleague from a
     * business card is not always ready to mail them, and "added" and "told" are
     * different decisions. No secret travels — the platform team membership is
     * confirmed as it is created, so there is nothing to accept; the message says
     * "you are in, here is the way in". Unlike the auth mails, a failure here IS
     * a failure: the identity service sends nothing for this occasion, so this is
     * the only message the person gets.
     *
     * @param string $contactId
     * @param string|\Revenexx\Omitted|null $invitedBy
     * @param ?string $url
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsInvite(string $contactId, string|\Revenexx\Omitted|null $invitedBy = \Revenexx\Omitted::Value, ?string $url = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/invite'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($invitedBy !== \Revenexx\Omitted::Value) {
            $apiParams['invited_by'] = $invitedBy;
        }
        if (!is_null($url)) {
            $apiParams['url'] = $url;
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
     * For a person a mailed reset does not reach: a login by customer number
     * without an address, a shop whose mail is not switched on yet, a move from
     * another shop. A person without a login gets one first. `password` sets or
     * replaces the password and ends every session of the login. `password_hash`
     * takes over a bcrypt hash: only for a login that has no password, so an
     * import run twice never brings back a password its owner changed since. The
     * state is mirrored: a blocked person can sign in with it once they are let
     * in again. The password is never answered or written on the timeline; the
     * timeline says who set it and when. Nobody is mailed unless `notify` is
     * true, and that mail does not carry the password. Merchant only.
     *
     * @param string $contactId
     * @param string|\Revenexx\Omitted|null $actor
     * @param ?bool $notify
     * @param ?string $password
     * @param ?string $passwordHash
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsSetPassword(string $contactId, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, ?bool $notify = null, ?string $password = null, ?string $passwordHash = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/password'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        if (!is_null($notify)) {
            $apiParams['notify'] = $notify;
        }
        if (!is_null($password)) {
            $apiParams['password'] = $password;
        }
        if (!is_null($passwordHash)) {
            $apiParams['password_hash'] = $passwordHash;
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
     * Computed from contacts.role on every call — the grants are never
     * persisted, so this always reflects the role the contact holds right now.
     *
     * @param string $contactId
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsPermissions(string $contactId): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/permissions'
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
     * Only reachable for a contact whose registration_status is 'pending' or
     * 'rejected' (approving a rejection reinstates it). Enables the platform user
     * FIRST — the password the applicant chose at submit time works
     * immediately, no new credential is issued — then sets
     * registration_status='approved' and status='active', and un-blocks the
     * organization this registration itself founded. Approving an
     * already-approved registration is a no-op that emits nothing, so a retry is
     * safe. Writes a contact_events row named 'registration.approved'.
     *
     * @param string $contactId
     * @param string|\Revenexx\Omitted|null $decidedBy
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersRegistrationsApprove(string $contactId, string|\Revenexx\Omitted|null $decidedBy = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/registration/approve'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($decidedBy !== \Revenexx\Omitted::Value) {
            $apiParams['decided_by'] = $decidedBy;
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
     * Only reachable from 'pending'. Sets registration_status='rejected' and
     * status='blocked', keeps the platform user in place but disabled — the
     * email must not fall free for a silent second identity, and the merchant
     * keeps the record. Delete the contact to remove both. 'reason' is mandatory
     * and is stored on the contact plus carried in the event payload, so the
     * applicant can be told why. Rejecting an already-rejected registration is a
     * no-op. Writes a contact_events row named 'registration.rejected'.
     *
     * @param string $contactId
     * @param string $reason
     * @param string|\Revenexx\Omitted|null $decidedBy
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersRegistrationsReject(string $contactId, string $reason, string|\Revenexx\Omitted|null $decidedBy = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/registration/reject'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($decidedBy !== \Revenexx\Omitted::Value) {
            $apiParams['decided_by'] = $decidedBy;
        }
        $apiParams['reason'] = $reason;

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
     * For somebody who has not taken the first invitation up: the same mail
     * again, and `invited_at` moves. Only while the shop access says 'invited'.
     * Without a `url` the shop's first link origin is where it points.
     *
     * @param string $contactId
     * @param ?string $url
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsReinvite(string $contactId, ?string $url = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/reinvite'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($url)) {
            $apiParams['url'] = $url;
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
     * The status returns to 'active', the reason is cleared, and the login is
     * switched on again — unless the person is an application nobody decided,
     * whose login stays off until approval.
     *
     * @param string $contactId
     * @param string|\Revenexx\Omitted|null $actor
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsRestoreAccess(string $contactId, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/restore-access'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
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
     * The login is switched off, the status becomes 'blocked' with the reason,
     * and `contact.blocked` is published — the same as an edit to 'blocked',
     * with the reason on the record and on the timeline. The record, the role and
     * the history stay.
     *
     * @param string $contactId
     * @param ContactRevokeAccessRequestReason $reason
     * @param string|\Revenexx\Omitted|null $actor
     * @param string|\Revenexx\Omitted|null $note
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsRevokeAccess(string $contactId, ContactRevokeAccessRequestReason $reason, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/revoke-access'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        $apiParams['reason'] = $reason;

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
     * A contact is a PERSON, and the unit that logs in: one platform user, one
     * email address, one role held inside its organization. A contact without an
     * organization is a standalone buyer rather than an error, and two people at
     * the same company are two contacts sharing an `organization_id`. The first
     * DELETE moves the contact to the trash: it keeps everything that points at
     * it, leaves every list, and can no longer sign in or be signed in for. The
     * person's platform login is switched off and every session ended, but kept
     * — so a restore needs no new invitation. A second DELETE on a contact
     * already in the trash deletes it for good, with its platform user —
     * refused while another app still holds an open order, quote, purchase
     * request or approval, an enabled punchout account, a punchout account naming
     * the person as its fallback contact, a customer price list, an active cost
     * centre or a personal voucher. An app that does not answer blocks too. The
     * daily purge runs the same delete once the tenant's trash retention has run
     * out.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contacts/{id}'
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
     * A contact is a PERSON, and the unit that logs in: one platform user, one
     * email address, one role held inside its organization. A contact without an
     * organization is a standalone buyer rather than an error, and two people at
     * the same company are two contacts sharing an `organization_id`. One person
     * by id. What they are ALLOWED to do is not in here: permissions are derived
     * from `role` at read time and answered by `GET
     * /customers/contacts/{contact_id}/permissions`. A SALES USER is answered
     * only the contacts of the organizations in their data scope for
     * `revenexx.customers.contacts.read`, and the contacts whose `owner_id` is
     * their own code, with or without a company: any other contact is absent from
     * a list and its total, and a 404 at its address. A list reaches the owned
     * contacts outside that scope only by `owner_id=<own code>`; an unfiltered
     * list is narrowed by company.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contacts/{id}'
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
     * A contact is a PERSON, and the unit that logs in: one platform user, one
     * email address, one role held inside its organization. A contact without an
     * organization is a standalone buyer rather than an error, and two people at
     * the same company are two contacts sharing an `organization_id`. A partial
     * update — send only what changes. `external_user_id` and every
     * `registration_*` column are ignored: the link to platform auth is
     * mirror-managed, and registration state is only ever moved by the approve
     * and reject routes, which record why. Two rows of this tenant may not share
     * `email`, `external_user_id` (while external_user_id IS NOT NULL),
     * `external_id` (while external_id IS NOT NULL) or `username` (while username
     * IS NOT NULL). A SALES USER reaches only the people of the organizations in
     * their data scope for `revenexx.customers.contacts.manage`, and the people
     * they own (`owner_id` is their code): any other person is a 404. Without
     * that key the edit is a 403 `permission_missing`, and nothing is written.
     *
     * @param string $id
     * @param ?string $email
     * @param string|\Revenexx\Omitted|null $externalId
     * @param string|\Revenexx\Omitted|null $firstName
     * @param ?bool $isPrimary
     * @param string|\Revenexx\Omitted|null $jobTitle
     * @param string|\Revenexx\Omitted|null $lastName
     * @param string|\Revenexx\Omitted|null $locale
     * @param float|\Revenexx\Omitted|null $orderApprovalLimit
     * @param ?OrderApprovalMode $orderApprovalMode
     * @param string|\Revenexx\Omitted|null $organizationId
     * @param string|\Revenexx\Omitted|null $phone
     * @param ?string $role
     * @param string|\Revenexx\Omitted|null $salutation
     * @param ?ContactStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsUpdate(string $id, ?string $email = null, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $firstName = \Revenexx\Omitted::Value, ?bool $isPrimary = null, string|\Revenexx\Omitted|null $jobTitle = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $lastName = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $locale = \Revenexx\Omitted::Value, float|\Revenexx\Omitted|null $orderApprovalLimit = \Revenexx\Omitted::Value, ?OrderApprovalMode $orderApprovalMode = null, string|\Revenexx\Omitted|null $organizationId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $phone = \Revenexx\Omitted::Value, ?string $role = null, string|\Revenexx\Omitted|null $salutation = \Revenexx\Omitted::Value, ?ContactStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contacts/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($email)) {
            $apiParams['email'] = $email;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($firstName !== \Revenexx\Omitted::Value) {
            $apiParams['first_name'] = $firstName;
        }
        if (!is_null($isPrimary)) {
            $apiParams['is_primary'] = $isPrimary;
        }
        if ($jobTitle !== \Revenexx\Omitted::Value) {
            $apiParams['job_title'] = $jobTitle;
        }
        if ($lastName !== \Revenexx\Omitted::Value) {
            $apiParams['last_name'] = $lastName;
        }
        if ($locale !== \Revenexx\Omitted::Value) {
            $apiParams['locale'] = $locale;
        }
        if ($orderApprovalLimit !== \Revenexx\Omitted::Value) {
            $apiParams['order_approval_limit'] = $orderApprovalLimit;
        }
        if (!is_null($orderApprovalMode)) {
            $apiParams['order_approval_mode'] = $orderApprovalMode;
        }
        if ($organizationId !== \Revenexx\Omitted::Value) {
            $apiParams['organization_id'] = $organizationId;
        }
        if ($phone !== \Revenexx\Omitted::Value) {
            $apiParams['phone'] = $phone;
        }
        if (!is_null($role)) {
            $apiParams['role'] = $role;
        }
        if ($salutation !== \Revenexx\Omitted::Value) {
            $apiParams['salutation'] = $salutation;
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
     * „Personendaten löschen“ — a person's erasure request under Art. 17
     * GDPR. It skips the trash: the contact is deleted for good right away, in
     * the trash or not, with its platform user, its addresses and its timeline.
     * The same checks as a final delete apply, because an open order keeps its
     * buyer until it is closed (Art. 17(3)(b)); documents already issued keep
     * their own snapshot in the apps that hold them. Pseudonymising the person in
     * the record history is not done by this call yet — `history_pseudonymised`
     * says so.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsErase(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contacts/{id}/erase'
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
     * Brings a contact back from the trash and switches its login back on unless
     * the record itself says no (blocked, or an undecided registration). Refused
     * while its organization is in the trash: restoring the organization brings
     * back the contacts that went with it. Needs the same right as the delete.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/customers/contacts/{id}/restore'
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
     * The buyer leaves. They are signed out everywhere, cannot sign in any more
     * and are gone from every list at once; what is stored about them is deleted
     * for good when the tenant's trash retention runs out, thirty days later at
     * the latest. Until then the merchant can restore the person. Their company,
     * its orders and its documents stay. The call names nobody: it closes the
     * account of the buyer the session belongs to.
     *
     * @param bool $confirm
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersMyAccountClose(bool $confirm, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/my/account/close'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['confirm'] = $confirm;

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
     * The order preferences of the buyer the session belongs to: whether every
     * order needs a reference, what happens to missing stock, the default order
     * list, Quick Checkout, how the listing looks and which mails they want.
     * Personal, not the company's: a colleague keeps their own. A buyer who never
     * saved any is answered an empty object, and the storefront applies its own
     * defaults.
     *
     * @throws RevenexxException
     * @return array
     */
    public function customersMyPreferencesGet(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/my/preferences'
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
     * Replaces the whole set: a key left out is a preference the buyer no longer
     * holds. Stored on the buyer's own contact, so the same preferences are there
     * on every device they sign in on. Checked against the declared shape before
     * anything is written.
     *
     * @param array $preferences
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersMyPreferencesReplace(array $preferences, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/my/preferences'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['preferences'] = $preferences;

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
     * Same row as the contact route, reached from the organization. With
     * 'contact_id' the entry is filed under that person, who must belong to THIS
     * organization — the picker offering the contacts is not filtered, so the
     * membership check here is what stops a call with one company being filed
     * under someone else's person. Without 'contact_id' the entry is on the
     * company alone and names no person: a message to a whole company, for
     * instance (7.1.0). A SALES USER needs `revenexx.customers.activities.manage`
     * and reaches only the people, companies and entries of the organizations in
     * their data scope for that key, and the people they own (`owner_id` is their
     * code) with their entries: any other one is a 404, and nothing is written.
     *
     * @param string $organizationId
     * @param string $subject
     * @param string|\Revenexx\Omitted|null $actor
     * @param string|\Revenexx\Omitted|null $assignee
     * @param string|\Revenexx\Omitted|null $contactId
     * @param string|\Revenexx\Omitted|null $dueAt
     * @param ?ContactActivityKind $kind
     * @param string|\Revenexx\Omitted|null $note
     * @param string|\Revenexx\Omitted|null $occurredAt
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersOrganizationsEventsCreate(string $organizationId, string $subject, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $assignee = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $contactId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dueAt = \Revenexx\Omitted::Value, ?ContactActivityKind $kind = null, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $occurredAt = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{organization_id}'],
            [\rawurlencode(Client::simpleValue($organizationId, false, false))],
            '/v1/customers/organizations/{organization_id}/events'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        if ($assignee !== \Revenexx\Omitted::Value) {
            $apiParams['assignee'] = $assignee;
        }
        if ($contactId !== \Revenexx\Omitted::Value) {
            $apiParams['contact_id'] = $contactId;
        }
        if ($dueAt !== \Revenexx\Omitted::Value) {
            $apiParams['due_at'] = $dueAt;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        if ($occurredAt !== \Revenexx\Omitted::Value) {
            $apiParams['occurred_at'] = $occurredAt;
        }
        $apiParams['subject'] = $subject;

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
