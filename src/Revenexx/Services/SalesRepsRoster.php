<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class SalesRepsRoster extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * A rep is one field sales person, as a record this platform owns. They are
     * identified by a `code` an ERP already holds — never by their email
     * address, which is an ordinary nullable attribute here — and that code is
     * fixed once created, because every assignment and every impersonation entry
     * stores it. This is the roster: `?code=` resolves the one rep an ERP or a
     * customer record names, `?active=false` is the list of the ones who have
     * left, and `?territory=` groups a patch. Nothing in the answer is narrowed
     * by who is asking: an operator and a storefront caller read the same rows,
     * deliberately. A rep does not call this list — a rep reads their own
     * customers at GET /sales-reps/my/customers, and a buyer the reps who carry
     * them at GET /sales-reps/my/reps.
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $email
     * @param ?string $phone
     * @param ?string $territory
     * @param ?bool $active
     * @param ?string $teamCode
     * @param ?bool $showsEmail
     * @param ?bool $showsPhone
     * @param ?string $platformUserId
     * @param ?bool $hasLogin
     * @param ?int $customerCount
     * @param ?int $primaryCount
     * @param ?string $externalId
     * @param ?string $sourceSyncedAt
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsList(?string $id = null, ?string $code = null, ?string $name = null, ?string $email = null, ?string $phone = null, ?string $territory = null, ?bool $active = null, ?string $teamCode = null, ?bool $showsEmail = null, ?bool $showsPhone = null, ?string $platformUserId = null, ?bool $hasLogin = null, ?int $customerCount = null, ?int $primaryCount = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/reps'
        );

        $apiParams = [];

        if (!is_null($id)) {
            $apiParams['id'] = $id;
        }

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }

        if (!is_null($email)) {
            $apiParams['email'] = $email;
        }

        if (!is_null($phone)) {
            $apiParams['phone'] = $phone;
        }

        if (!is_null($territory)) {
            $apiParams['territory'] = $territory;
        }

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }

        if (!is_null($teamCode)) {
            $apiParams['team_code'] = $teamCode;
        }

        if (!is_null($showsEmail)) {
            $apiParams['shows_email'] = $showsEmail;
        }

        if (!is_null($showsPhone)) {
            $apiParams['shows_phone'] = $showsPhone;
        }

        if (!is_null($platformUserId)) {
            $apiParams['platform_user_id'] = $platformUserId;
        }

        if (!is_null($hasLogin)) {
            $apiParams['has_login'] = $hasLogin;
        }

        if (!is_null($customerCount)) {
            $apiParams['customer_count'] = $customerCount;
        }

        if (!is_null($primaryCount)) {
            $apiParams['primary_count'] = $primaryCount;
        }

        if (!is_null($externalId)) {
            $apiParams['external_id'] = $externalId;
        }

        if (!is_null($sourceSyncedAt)) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }

        if (!is_null($createdAt)) {
            $apiParams['created_at'] = $createdAt;
        }

        if (!is_null($updatedAt)) {
            $apiParams['updated_at'] = $updatedAt;
        }

        if (!is_null($limit)) {
            $apiParams['limit'] = $limit;
        }

        if (!is_null($offset)) {
            $apiParams['offset'] = $offset;
        }

        if (!is_null($order)) {
            $apiParams['order'] = $order;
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
     * A rep is one field sales person, as a record this platform owns. They are
     * identified by a `code` an ERP already holds — never by their email
     * address, which is an ordinary nullable attribute here — and that code is
     * fixed once created, because every assignment and every impersonation entry
     * stores it. Two fields are owed and no more: `code` and `name`. That is
     * deliberate and it is the whole difference from the package this replaces
     * — an import that knows only a salesperson code and a name records a
     * usable rep, where an app keyed on the email address would have had to
     * invent one. A code this tenant already holds is refused with 409 rather
     * than merged into: the unique index `(tenant_id, code)` is the guard, the
     * pre-flight read only makes the refusal readable, and two simultaneous
     * creates are separated by the index rather than by that read. Nothing is
     * mailed and nobody is told — creating a rep grants no access at all.
     * Access is the invitation's: POST /sales-reps/reps/{id}/invite.
     *
     * @param string $code
     * @param string $name
     * @param ?bool $active
     * @param ?string $email
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?array $metadata
     * @param ?string $phone
     * @param ?string $platformUserId
     * @param ?array $roles
     * @param ?bool $showsEmail
     * @param ?bool $showsPhone
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $teamCode
     * @param ?string $territory
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsCreate(string $code, string $name, ?bool $active = null, ?string $email = null, ?string $externalId = null, ?array $externalRefs = null, ?array $metadata = null, ?string $phone = null, ?string $platformUserId = null, ?array $roles = null, ?bool $showsEmail = null, ?bool $showsPhone = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $teamCode = null, ?string $territory = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/reps'
        );

        $apiParams = [];
        $apiParams['code'] = $code;
        $apiParams['name'] = $name;

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['email'] = $email;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;
        $apiParams['metadata'] = $metadata;
        $apiParams['phone'] = $phone;
        $apiParams['platform_user_id'] = $platformUserId;

        if (!is_null($roles)) {
            $apiParams['roles'] = $roles;
        }

        if (!is_null($showsEmail)) {
            $apiParams['shows_email'] = $showsEmail;
        }

        if (!is_null($showsPhone)) {
            $apiParams['shows_phone'] = $showsPhone;
        }
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;
        $apiParams['team_code'] = $teamCode;
        $apiParams['territory'] = $territory;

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
     * A rep is one field sales person, as a record this platform owns. They are
     * identified by a `code` an ERP already holds — never by their email
     * address, which is an ordinary nullable attribute here — and that code is
     * fixed once created, because every assignment and every impersonation entry
     * stores it. `customer_count` and `primary_count` on a rep follow every
     * coverage write this app makes. Coverage that arrived another way — an
     * import straight into the table — is not seen by those writes, so this
     * call recounts every rep of the tenant from the coverage as it stands.
     * Writing only the reps whose counts changed, it is free to repeat. It is
     * also what fills the counts once after the columns arrive.
     *
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsRecount(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/reps/recount'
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
     * A rep is one field sales person, as a record this platform owns. They are
     * identified by a `code` an ERP already holds — never by their email
     * address, which is an ordinary nullable attribute here — and that code is
     * fixed once created, because every assignment and every impersonation entry
     * stores it. Almost always the wrong call, and the refusals say so. A rep who
     * still carries customers is a 409 naming how many, and a rep who has ever
     * acted for a buyer is a 409 too — the log references them by code and has
     * no reference this app could cascade, so deleting them would leave the only
     * record that a person acted for a buyer pointing at nobody. `PUT` with
     * `active: false` is what "this person has left" means, and it keeps
     * everything the history needs. What this route is for is a row created by
     * mistake: a typo in a code, a duplicate an import filed before it was fixed.
     * A rep with a login takes it along when no contact of the customers app uses
     * it: the login is deleted, sessions and all, and the answer carries `login`.
     * A login a shop buyer shares is left as it is. When that cannot be settled
     * — the customers app unreachable, the identity service refusing the delete
     * — nothing is removed and the answer is a 502, so the call can simply be
     * repeated.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/reps/{id}'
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
     * A rep is one field sales person, as a record this platform owns. They are
     * identified by a `code` an ERP already holds — never by their email
     * address, which is an ordinary nullable attribute here — and that code is
     * fixed once created, because every assignment and every impersonation entry
     * stores it. The route that turns an id back into a rep. Note which handle
     * goes where: this path takes the row's own `id`, while `assignments` and
     * `impersonations` reference the rep by `code` — so a caller holding a code
     * reads GET /sales-reps/reps?code=… instead of putting it here, where it
     * would fail the uuid cast.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/reps/{id}'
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
     * A rep is one field sales person, as a record this platform owns. They are
     * identified by a `code` an ERP already holds — never by their email
     * address, which is an ordinary nullable attribute here — and that code is
     * fixed once created, because every assignment and every impersonation entry
     * stores it. A partial update: omitted fields keep their value, and a body
     * carrying no field at all is refused rather than answered as a no-op. ⚠
     * This is where a rep is DEACTIVATED, with `active: false`, and that is what
     * "this person has left" means here — the record stays, the assignments
     * stay, and the impersonation entries naming their code keep pointing at
     * somebody, so the history stays answerable. `code` may be sent only
     * unchanged: both other tables store it and neither has a reference this app
     * could follow, so a rename would silently orphan every one of them. The
     * provenance columns are the other ones to leave alone — `source_data`
     * holds the ETag a write-back to the ERP has to return, and an edit here does
     * not touch it. Deactivating ends the rep's access at once — every sign-in
     * and `me` ask for an active rep — and when the rep has a login the answer
     * carries `login`: it is switched off and its sessions deleted only when no
     * contact of the customers app uses it, because a buyer sharing it keeps the
     * shop. Reactivating switches it back on under the same rule.
     *
     * @param string $id
     * @param ?bool $active
     * @param ?string $code
     * @param ?string $email
     * @param ?string $externalId
     * @param ?array $externalRefs
     * @param ?array $metadata
     * @param ?string $name
     * @param ?string $phone
     * @param ?string $platformUserId
     * @param ?array $roles
     * @param ?bool $showsEmail
     * @param ?bool $showsPhone
     * @param ?array $sourceData
     * @param ?string $sourceSyncedAt
     * @param ?string $teamCode
     * @param ?string $territory
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRepsUpdate(string $id, ?bool $active = null, ?string $code = null, ?string $email = null, ?string $externalId = null, ?array $externalRefs = null, ?array $metadata = null, ?string $name = null, ?string $phone = null, ?string $platformUserId = null, ?array $roles = null, ?bool $showsEmail = null, ?bool $showsPhone = null, ?array $sourceData = null, ?string $sourceSyncedAt = null, ?string $teamCode = null, ?string $territory = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/reps/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        $apiParams['email'] = $email;
        $apiParams['external_id'] = $externalId;
        $apiParams['external_refs'] = $externalRefs;
        $apiParams['metadata'] = $metadata;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['phone'] = $phone;
        $apiParams['platform_user_id'] = $platformUserId;

        if (!is_null($roles)) {
            $apiParams['roles'] = $roles;
        }

        if (!is_null($showsEmail)) {
            $apiParams['shows_email'] = $showsEmail;
        }

        if (!is_null($showsPhone)) {
            $apiParams['shows_phone'] = $showsPhone;
        }
        $apiParams['source_data'] = $sourceData;
        $apiParams['source_synced_at'] = $sourceSyncedAt;
        $apiParams['team_code'] = $teamCode;
        $apiParams['territory'] = $territory;

        $apiHeaders = [];
        $apiHeaders['content-type'] = 'application/json';

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
    }
}
