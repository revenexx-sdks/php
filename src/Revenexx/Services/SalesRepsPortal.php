<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class SalesRepsPortal extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Called by the shop's server when a handed-over buyer session ends — the
     * buyer signed out, or the session ran out. The id is the `acting` value the
     * shop received on the sign-in link. Only the buyer the entry names may end
     * it; ending one already closed answers it unchanged.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsActingEnd(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/acting/{id}/end'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Leave the buyer's shop: every open entry of the signed-in rep is closed
     * with this moment as its end. An entry already closed is left as it is, so a
     * second call answers an empty list.
     *
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsMyActingLeave(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/my/acting/leave'
        );

        $apiParams = [];

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_POST,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }

    /**
     * Every customer in the signed-in sales user's reach for
     * `revenexx.customers.organizations.read` (the narrowest scope of their roles
     * when they do not hold it): with `own` the customers they carry, in the
     * order the coverage was recorded; with `team` the customers every member of
     * their team carries (only their own without a team); with `all` every
     * customer, as the customers app lists them. Each item says whether the
     * person carries it themselves, the role they have there, whether they are
     * the responsible rep, and who the customer is as the customers app answers
     * it. A customer out of reach is absent rather than refused. `scope` says
     * which reach this page was read with. Paged 50 at a time at most.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsMyCustomersList(?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/my/customers'
        );

        $apiParams = [];

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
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
     * The contacts of one customer in the sales user's reach for
     * `revenexx.customers.contacts.read`, as the customers app answers them —
     * the list a sales user picks whom to act as from. A customer out of reach is
     * a 404, whether it exists or not.
     *
     * @param string $organizationId
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsMyCustomersContactsList(string $organizationId, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            ['{organization_id}'],
            [(string) $organizationId],
            '/v1/sales-reps/my/customers/{organization_id}/contacts'
        );

        $apiParams = [];
        $apiParams['organization_id'] = $organizationId;

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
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
     * Hand the signed-in rep a buyer session for one person of a customer they
     * carry, and answer the shop address that opens it. In this order: one of the
     * sales user's roles has to grant `revenexx.sales_reps.act_for_buyer`, the
     * customer has to be within that key's reach (the customers they carry, their
     * team's, or all), and the person has to belong to it; then the log entry is
     * recorded (rep, customer, person, start, reason), and only then is the buyer
     * session minted through the customers app's hand-off — so a session nobody
     * can attribute never exists. A refused mint closes the entry at once. One
     * handover per rep is open at a time: a new one ends the one before. The
     * answer's `url` is the sign-in link page of the storefront serving the
     * buyer's market (the tenant's storefronts in Experience Studio, at the page
     * their theme declares; the setting `act_link_url` overrides it) carrying the
     * sign-in secret, the landing the tenant chose (`act_landing`: `home` or
     * `quick_order`), the entry's id as `acting`, and the market, locale and
     * currency matching the buyer's language and country. ⚠ `url` is a
     * credential for one hour and one use: hand it to the rep's browser, never
     * log it.
     *
     * @param string $organizationId
     * @param string $contactId
     * @param ?string $reason
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsMyCustomersContactsAct(string $organizationId, string $contactId, ?string $reason = null): array
    {
        $apiPath = str_replace(
            ['{organization_id}', '{contact_id}'],
            [(string) $organizationId, (string) $contactId],
            '/v1/sales-reps/my/customers/{organization_id}/contacts/{contact_id}/act'
        );

        $apiParams = [];
        $apiParams['organization_id'] = $organizationId;
        $apiParams['contact_id'] = $contactId;
        $apiParams['reason'] = $reason;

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
     * The rep's own choice of whether the buyers they carry see their address and
     * their phone number. Only these two flags; anything else in the body is
     * refused.
     *
     * @param ?bool $showsEmail
     * @param ?bool $showsPhone
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsMyProfileUpdate(?bool $showsEmail = null, ?bool $showsPhone = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/my/profile'
        );

        $apiParams = [];

        if (!is_null($showsEmail)) {
            $apiParams['shows_email'] = $showsEmail;
        }

        if (!is_null($showsPhone)) {
            $apiParams['shows_phone'] = $showsPhone;
        }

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
     * Who looks after the buyer's company: every active rep carrying it, the
     * responsible one first, each with their name and only the contact details
     * the rep chose to show. A buyer with no company, or a company nobody
     * carries, gets an empty list.
     *
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsMyRepsList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/my/reps'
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
     * The capability the API gateway calls to turn `X-Revenexx-Principal:
     * rep:<code>` into the caller it forwards (this app is the role provider for
     * subject `sales_user`). Sent `{rep_code}`, it answers the person in the
     * shape every role provider answers (ADR-0148 §22): `active` is true only
     * for a sales user the merchant has not deactivated, and the gateway refuses
     * an inactive one before any app runs. `permissions` is the union of the keys
     * of the person's active roles; `roles` names those roles; `scope` maps each
     * key to how far it reaches (`own`, `team`, `all` — the widest among the
     * roles granting it), with `default` the narrowest of the person's roles and
     * `team` their team code; `limits` holds each limit at the highest value a
     * role states. The gateway asks on every call (30 seconds cached), so a
     * change takes effect within half a minute. An inactive sales user holds
     * nothing. The code is composed (Unicode NFC) before it is compared, as the
     * stored code is.
     *
     * @param string $repCode
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsPrincipalResolve(string $repCode): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/principal/resolve'
        );

        $apiParams = [];
        $apiParams['rep_code'] = $repCode;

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
