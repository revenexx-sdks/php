<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\AudienceReachRequestChannel;

class AudiencesMembers extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Members per market (largest first, at most eight named, the rest summed,
     * members without a market last — they are reached in every market, which
     * is no error) and per source (rule, import, by hand), each with its share.
     * Labels follow Accept-Language (de or en).
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMembersComposition(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/composition'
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
     * Each row names a contact id or a mail address of an existing contact. A row
     * that matches nobody is refused with its reason rather than creating a
     * person. At most 1000 rows per call.
     *
     * @param string $id
     * @param ?string $emails
     * @param ?string $filename
     * @param ?array $rows
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesImport(string $id, ?string $emails = null, ?string $filename = null, ?array $rows = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/import'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($emails)) {
            $apiParams['emails'] = $emails;
        }
        if (!is_null($filename)) {
            $apiParams['filename'] = $filename;
        }
        if (!is_null($rows)) {
            $apiParams['rows'] = $rows;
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
     * The page a send reads: members in contact-id order after `cursor`. Hand
     * `next_cursor` back until `done`. Stable while a recompute runs — a page
     * never repeats or skips a member who stays.
     *
     * @param string $id
     * @param ?string $cursor
     * @param ?int $limit
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMembersRead(string $id, ?string $cursor = null, ?int $limit = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/members'
        );

        $apiQuery = [];
        if (!is_null($cursor)) {
            Client::appendQuery($apiQuery, 'cursor', $cursor, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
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
     * Hand-picked members — also what a journey's "add to audience" step calls.
     * At most 500 contacts per call; a contact that does not exist is refused
     * with its reason.
     *
     * @param string $id
     * @param ?string $contactId
     * @param ?array $contactIds
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMembersAdd(string $id, ?string $contactId = null, ?array $contactIds = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/members'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($contactIds)) {
            $apiParams['contact_ids'] = $contactIds;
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
     * Takes one contact out of a static audience. The contact itself is not
     * deleted. The removal is recorded in the join and leave history with reason
     * `manual`, the member counts are updated and a removal event is sent. An
     * active audience is refused with 409 `active_audience`, and an audience in
     * the trash with 409 `in_trash`.
     *
     * @param string $id
     * @param string $contactId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMembersRemove(string $id, string $contactId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{contact_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/audiences/audiences/{id}/members/{contact_id}'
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
     * Joins and leaves per day in Europe/Berlin, from the first change to the
     * last with every day between, at most the latest 90 days. Counted from the
     * join/leave history; `capped` says the history was longer than one read
     * covers.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMembersTimeline(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/audiences/{id}/timeline'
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
     * Every import into a static audience, with its counts and refused rows.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $audienceId
     * @param ?string $filename
     * @param ?string $rows
     * @param ?string $accepted
     * @param ?string $rejected
     * @param ?string $state
     * @throws RevenexxException
     * @return array
     */
    public function audiencesImportsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $audienceId = null, ?string $filename = null, ?string $rows = null, ?string $accepted = null, ?string $rejected = null, ?string $state = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/imports'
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
        if (!is_null($audienceId)) {
            Client::appendQuery($apiQuery, 'audience_id', $audienceId, 'form', true, false);
        }
        if (!is_null($filename)) {
            Client::appendQuery($apiQuery, 'filename', $filename, 'form', true, false);
        }
        if (!is_null($rows)) {
            Client::appendQuery($apiQuery, 'rows', $rows, 'form', true, false);
        }
        if (!is_null($accepted)) {
            Client::appendQuery($apiQuery, 'accepted', $accepted, 'form', true, false);
        }
        if (!is_null($rejected)) {
            Client::appendQuery($apiQuery, 'rejected', $rejected, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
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
     * Returns the record of one import into a static audience: how many rows it
     * carried, how many were accepted and rejected, and each rejected row with
     * its reason. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function audiencesImportsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/imports/{id}'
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
     * The join/leave history; filter `?audience_id=` or `?contact_id=`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $audienceId
     * @param ?string $contactId
     * @param ?string $kind
     * @param ?string $source
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMemberEventsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $audienceId = null, ?string $contactId = null, ?string $kind = null, ?string $source = null, ?string $reason = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/member-events'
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
        if (!is_null($audienceId)) {
            Client::appendQuery($apiQuery, 'audience_id', $audienceId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
        }
        if (!is_null($reason)) {
            Client::appendQuery($apiQuery, 'reason', $reason, 'form', true, false);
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
     * Returns one entry of the join and leave history: which contact joined or
     * left which audience, when, from which source and, for a leave, why. An
     * unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMemberEventsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/member-events/{id}'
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
     * Membership rows across audiences; filter `?audience_id=` or `?contact_id=`.
     * For a send, read GET /audiences/audiences/{id}/members instead.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $audienceId
     * @param ?string $audienceCode
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $email
     * @param ?string $locale
     * @param ?string $market
     * @param ?string $eligible
     * @param ?string $source
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMembersList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $audienceId = null, ?string $audienceCode = null, ?string $contactId = null, ?string $organizationId = null, ?string $email = null, ?string $locale = null, ?string $market = null, ?string $eligible = null, ?string $source = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/members'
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
        if (!is_null($audienceId)) {
            Client::appendQuery($apiQuery, 'audience_id', $audienceId, 'form', true, false);
        }
        if (!is_null($audienceCode)) {
            Client::appendQuery($apiQuery, 'audience_code', $audienceCode, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($email)) {
            Client::appendQuery($apiQuery, 'email', $email, 'form', true, false);
        }
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
        }
        if (!is_null($market)) {
            Client::appendQuery($apiQuery, 'market', $market, 'form', true, false);
        }
        if (!is_null($eligible)) {
            Client::appendQuery($apiQuery, 'eligible', $eligible, 'form', true, false);
        }
        if (!is_null($source)) {
            Client::appendQuery($apiQuery, 'source', $source, 'form', true, false);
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
     * Returns one membership row: the audience, the contact, how and when the
     * contact joined, and the email, locale and market copied from it. The `id`
     * is that of the row, not of the contact. The row is deleted when the contact
     * leaves, and the call then answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMembersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/audiences/members/{id}'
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
     * For the storefront's personalisation: the active audiences one logged-in
     * contact belongs to, by id and by code.
     *
     * @param string $contactId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMembersMemberships(string $contactId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/memberships'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;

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
     * The union of 1 to 50 audiences without duplicates: `members` are distinct
     * contacts, `reachable` those among them whose member row says they may get
     * marketing mail (customers' consent flag at each audience's last recompute).
     * A person in two audiences counts once — the reachable size of a campaign
     * with several equal-ranked audiences. An audience in the trash counts nobody
     * and says `in_trash`; an unknown id is listed in `missing`. When nobody is
     * reachable, `reason` says why (`no_audiences`, `no_members`,
     * `consents_without_contact` with `count` and a `link` to the consent list
     * „Ohne Kontakt“, `no_consents`, `members_without_consent`,
     * `consents_unknown`), in the language of Accept-Language. A planning figure:
     * whoever sends still asks marketing-consents per batch. Each audience is
     * counted in full; the union of several reads at most 100,000 member rows in
     * all, and says `capped` when it stopped there.
     *
     * @param array $audienceIds
     * @param ?AudienceReachRequestChannel $channel
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function audiencesMembersReach(array $audienceIds, ?AudienceReachRequestChannel $channel = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/audiences/reach'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['audience_ids'] = $audienceIds;
        if (!is_null($channel)) {
            $apiParams['channel'] = $channel;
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
}
