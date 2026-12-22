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
     * @param ?string $photoPath
     * @param ?string $photoAssetId
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsList(?string $id = null, ?string $code = null, ?string $name = null, ?string $email = null, ?string $phone = null, ?string $territory = null, ?bool $active = null, ?string $teamCode = null, ?bool $showsEmail = null, ?bool $showsPhone = null, ?string $platformUserId = null, ?bool $hasLogin = null, ?int $customerCount = null, ?int $primaryCount = null, ?string $externalId = null, ?string $sourceSyncedAt = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null, ?string $photoPath = null, ?string $photoAssetId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/reps'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($email)) {
            Client::appendQuery($apiQuery, 'email', $email, 'form', true, false);
        }
        if (!is_null($phone)) {
            Client::appendQuery($apiQuery, 'phone', $phone, 'form', true, false);
        }
        if (!is_null($territory)) {
            Client::appendQuery($apiQuery, 'territory', $territory, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($teamCode)) {
            Client::appendQuery($apiQuery, 'team_code', $teamCode, 'form', true, false);
        }
        if (!is_null($showsEmail)) {
            Client::appendQuery($apiQuery, 'shows_email', $showsEmail, 'form', true, false);
        }
        if (!is_null($showsPhone)) {
            Client::appendQuery($apiQuery, 'shows_phone', $showsPhone, 'form', true, false);
        }
        if (!is_null($photoPath)) {
            Client::appendQuery($apiQuery, 'photo_path', $photoPath, 'form', true, false);
        }
        if (!is_null($photoAssetId)) {
            Client::appendQuery($apiQuery, 'photo_asset_id', $photoAssetId, 'form', true, false);
        }
        if (!is_null($platformUserId)) {
            Client::appendQuery($apiQuery, 'platform_user_id', $platformUserId, 'form', true, false);
        }
        if (!is_null($hasLogin)) {
            Client::appendQuery($apiQuery, 'has_login', $hasLogin, 'form', true, false);
        }
        if (!is_null($customerCount)) {
            Client::appendQuery($apiQuery, 'customer_count', $customerCount, 'form', true, false);
        }
        if (!is_null($primaryCount)) {
            Client::appendQuery($apiQuery, 'primary_count', $primaryCount, 'form', true, false);
        }
        if (!is_null($externalId)) {
            Client::appendQuery($apiQuery, 'external_id', $externalId, 'form', true, false);
        }
        if (!is_null($sourceSyncedAt)) {
            Client::appendQuery($apiQuery, 'source_synced_at', $sourceSyncedAt, 'form', true, false);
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
     * @param string|\Revenexx\Omitted|null $email
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param array|\Revenexx\Omitted|null $metadata
     * @param string|\Revenexx\Omitted|null $phone
     * @param string|\Revenexx\Omitted|null $platformUserId
     * @param ?array $roles
     * @param ?bool $showsEmail
     * @param ?bool $showsPhone
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $teamCode
     * @param string|\Revenexx\Omitted|null $territory
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsCreate(string $code, string $name, ?bool $active = null, string|\Revenexx\Omitted|null $email = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $phone = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $platformUserId = \Revenexx\Omitted::Value, ?array $roles = null, ?bool $showsEmail = null, ?bool $showsPhone = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $teamCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $territory = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/reps'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['code'] = $code;
        if ($email !== \Revenexx\Omitted::Value) {
            $apiParams['email'] = $email;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if ($phone !== \Revenexx\Omitted::Value) {
            $apiParams['phone'] = $phone;
        }
        if ($platformUserId !== \Revenexx\Omitted::Value) {
            $apiParams['platform_user_id'] = $platformUserId;
        }
        if (!is_null($roles)) {
            $apiParams['roles'] = $roles;
        }
        if (!is_null($showsEmail)) {
            $apiParams['shows_email'] = $showsEmail;
        }
        if (!is_null($showsPhone)) {
            $apiParams['shows_phone'] = $showsPhone;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($teamCode !== \Revenexx\Omitted::Value) {
            $apiParams['team_code'] = $teamCode;
        }
        if ($territory !== \Revenexx\Omitted::Value) {
            $apiParams['territory'] = $territory;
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
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRecount(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/reps/recount'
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
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/reps/{id}'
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
    public function salesRepsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/reps/{id}'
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
     * @param string|\Revenexx\Omitted|null $email
     * @param string|\Revenexx\Omitted|null $externalId
     * @param array|\Revenexx\Omitted|null $externalRefs
     * @param array|\Revenexx\Omitted|null $metadata
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $phone
     * @param string|\Revenexx\Omitted|null $platformUserId
     * @param ?array $roles
     * @param ?bool $showsEmail
     * @param ?bool $showsPhone
     * @param array|\Revenexx\Omitted|null $sourceData
     * @param string|\Revenexx\Omitted|null $sourceSyncedAt
     * @param string|\Revenexx\Omitted|null $teamCode
     * @param string|\Revenexx\Omitted|null $territory
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsUpdate(string $id, ?bool $active = null, ?string $code = null, string|\Revenexx\Omitted|null $email = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $externalId = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $externalRefs = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $metadata = \Revenexx\Omitted::Value, ?string $name = null, string|\Revenexx\Omitted|null $phone = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $platformUserId = \Revenexx\Omitted::Value, ?array $roles = null, ?bool $showsEmail = null, ?bool $showsPhone = null, array|\Revenexx\Omitted|null $sourceData = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sourceSyncedAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $teamCode = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $territory = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/reps/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($email !== \Revenexx\Omitted::Value) {
            $apiParams['email'] = $email;
        }
        if ($externalId !== \Revenexx\Omitted::Value) {
            $apiParams['external_id'] = $externalId;
        }
        if ($externalRefs !== \Revenexx\Omitted::Value) {
            $apiParams['external_refs'] = $externalRefs;
        }
        if ($metadata !== \Revenexx\Omitted::Value) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($phone !== \Revenexx\Omitted::Value) {
            $apiParams['phone'] = $phone;
        }
        if ($platformUserId !== \Revenexx\Omitted::Value) {
            $apiParams['platform_user_id'] = $platformUserId;
        }
        if (!is_null($roles)) {
            $apiParams['roles'] = $roles;
        }
        if (!is_null($showsEmail)) {
            $apiParams['shows_email'] = $showsEmail;
        }
        if (!is_null($showsPhone)) {
            $apiParams['shows_phone'] = $showsPhone;
        }
        if ($sourceData !== \Revenexx\Omitted::Value) {
            $apiParams['source_data'] = $sourceData;
        }
        if ($sourceSyncedAt !== \Revenexx\Omitted::Value) {
            $apiParams['source_synced_at'] = $sourceSyncedAt;
        }
        if ($teamCode !== \Revenexx\Omitted::Value) {
            $apiParams['team_code'] = $teamCode;
        }
        if ($territory !== \Revenexx\Omitted::Value) {
            $apiParams['territory'] = $territory;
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
     * An administrator removes the photo of any rep, for instance when the person
     * asks. A rep is not let in: this capability does not list `rep`. The file is
     * removed first and the rep's record cleared after, so a removal the media
     * storage did not confirm is a 502 and the photo stays. Removing a photo
     * nobody has answers the same, without error. A browser or the edge may still
     * show a removed picture from its cache for up to an hour; the path is never
     * answered again.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsPhotoDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/reps/{id}/photo'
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
     * An administrator sets the photo of any rep — a wrong one replaced, or one
     * the rep asked for. A rep is not let in: this capability does not list
     * `rep`, and a rep sets their own at PUT /sales-reps/my/photo. The file is
     * stored as a public image of the merchant in the platform's media storage,
     * under a name of this app's choosing that carries no part of the rep's code
     * or name, tagged `sales-reps` and `sales-user-photo`. It is answered as a
     * path under `/cdn/` on the merchant's own domain, never as a storage
     * address. A new photo replaces the old one: the new file is stored first,
     * the rep then points at it — only if their photo did not change meanwhile,
     * else 409 `photo_changed` and the new file is removed again — and the old
     * file is removed last. When the media storage refuses that last removal, the
     * new photo stands and the old file stays in the merchant's media library.
     * The rep's record changes, so the ordinary `rep.updated` event goes out.
     *
     * @param string $id
     * @param string $content
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsPhotoSet(string $id, string $content, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/reps/{id}/photo'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['content'] = $content;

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
}
