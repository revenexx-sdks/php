<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\SalesUserMembershipScope;
use Revenexx\Enums\SalesRepsRolesListScope;
use Revenexx\Enums\SalesRoleCreateRequestScope;
use Revenexx\Enums\SalesRoleUpdateRequestScope;

class SalesRepsRights extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The active sales users who hold one permission key, through an active role,
     * with a data scope that covers one customer: `all`, or `own` when they carry
     * the customer themselves, or `team` when they or a member of their team
     * carry it (only their own without a team). An app asks it to find whom to
     * tell when something about a customer needs a person with that right; the
     * quotes app asks it for `revenexx.quotes.release`, to tell the people who
     * may release a discount on a quote of that customer. A key in its old name,
     * before it carried its vendor and app, means its new name. Sales users are
     * not let in: the capability does not list `rep`, so the gateway refuses one
     * before this app runs. Unpaged: a tenant has a handful of people per right
     * and customer.
     *
     * @param string $permission
     * @param string $organizationId
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsPrincipalHolders(string $permission, string $organizationId): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/principal/holders'
        );

        $apiQuery = [];
        Client::appendQuery($apiQuery, 'permission', $permission, 'form', true, false);
        Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);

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
     * The capability the API gateway calls for `GET /v1/scope/{dimension}`
     * (`provides_roles.membership`, ADR-0148 §24a), and keeps the answer for 30
     * seconds. Apps never call it. Sent `{rep_code, dimension, scope}`, it
     * answers `{ids}`: for `customers` the organization ids the person carries
     * (`own`) or every member of their team carries (`team`; only their own
     * without a team), for `owners` the principal references `rep:<code>` of the
     * person or of their team's members.
     *
     * @param string $dimension
     * @param string $repCode
     * @param SalesUserMembershipScope $scope
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsPrincipalMembership(string $dimension, string $repCode, SalesUserMembershipScope $scope, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/principal/membership'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['dimension'] = $dimension;
        $apiParams['rep_code'] = $repCode;
        $apiParams['scope'] = $scope;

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
     * A role is a set of rights a tenant gives its sales users: the permission
     * keys it grants, how far they reach (`own`, `team` or `all`) and the limits
     * it states. A sales user holds several roles, and the union is what they may
     * do. Four are built in — `read_only`, `field_sales`, `inside_sales`,
     * `sales_management` — and a sales user's record stores the keys. The rows,
     * filterable and paged. A tenant that was never seeded reads an empty list
     * here; the seed runs on install and upgrade, on POST
     * /sales-reps/roles/defaults, and whenever a sales user's rights are read.
     *
     * @param ?string $id
     * @param ?string $key
     * @param ?string $title
     * @param ?string $description
     * @param ?SalesRepsRolesListScope $scope
     * @param ?bool $active
     * @param ?bool $isSystem
     * @param ?int $position
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesList(?string $id = null, ?string $key = null, ?string $title = null, ?string $description = null, ?SalesRepsRolesListScope $scope = null, ?bool $active = null, ?bool $isSystem = null, ?int $position = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/roles'
        );

        $apiQuery = [];
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($key)) {
            Client::appendQuery($apiQuery, 'key', $key, 'form', true, false);
        }
        if (!is_null($title)) {
            Client::appendQuery($apiQuery, 'title', $title, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($scope)) {
            Client::appendQuery($apiQuery, 'scope', $scope, 'form', true, false);
        }
        if (!is_null($active)) {
            Client::appendQuery($apiQuery, 'active', $active, 'form', true, false);
        }
        if (!is_null($isSystem)) {
            Client::appendQuery($apiQuery, 'is_system', $isSystem, 'form', true, false);
        }
        if (!is_null($position)) {
            Client::appendQuery($apiQuery, 'position', $position, 'form', true, false);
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
     * A role is a set of rights a tenant gives its sales users: the permission
     * keys it grants, how far they reach (`own`, `team` or `all`) and the limits
     * it states. A sales user holds several roles, and the union is what they may
     * do. Four are built in — `read_only`, `field_sales`, `inside_sales`,
     * `sales_management` — and a sales user's record stores the keys. `title`
     * is owed; the key is made from it when left out. A new role grants nothing
     * until it is given keys, and nobody holds it until a sales user's `roles`
     * names it.
     *
     * @param string $title
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?string $key
     * @param array|\Revenexx\Omitted|null $labels
     * @param array|\Revenexx\Omitted|null $limits
     * @param ?array $permissions
     * @param ?int $position
     * @param ?SalesRoleCreateRequestScope $scope
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesCreate(string $title, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?string $key = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $limits = \Revenexx\Omitted::Value, ?array $permissions = null, ?int $position = null, ?SalesRoleCreateRequestScope $scope = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/roles'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($limits !== \Revenexx\Omitted::Value) {
            $apiParams['limits'] = $limits;
        }
        if (!is_null($permissions)) {
            $apiParams['permissions'] = $permissions;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($scope)) {
            $apiParams['scope'] = $scope;
        }
        $apiParams['title'] = $title;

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
     * Puts Read-only, Field sales, Inside sales and Sales management into a
     * tenant that does not have them, and leaves the scope, limits and title of
     * every one it does alone — idempotent by key. First it moves roles that
     * still hold permission keys in their old names (without vendor and app) to
     * the new names, and gives every built-in role the catalogue keys it lacks,
     * on every call: a built-in role always holds at least its catalogue keys, so
     * a catalogue key a tenant took from one comes back, and a tenant withholds a
     * key with a role of its own. It never takes a key away and never touches a
     * tenant's own role. The install and upgrade announcements run the same.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesDefaults(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/roles/defaults'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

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
     * A role is a set of rights a tenant gives its sales users: the permission
     * keys it grants, how far they reach (`own`, `team` or `all`) and the limits
     * it states. A sales user holds several roles, and the union is what they may
     * do. Four are built in — `read_only`, `field_sales`, `inside_sales`,
     * `sales_management` — and a sales user's record stores the keys. Refused
     * for a built-in role, which is switched off instead (the next upgrade would
     * seed it again), and for a role a sales user still holds, whose list would
     * then name nothing.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/roles/{id}'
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
     * A role is a set of rights a tenant gives its sales users: the permission
     * keys it grants, how far they reach (`own`, `team` or `all`) and the limits
     * it states. A sales user holds several roles, and the union is what they may
     * do. Four are built in — `read_only`, `field_sales`, `inside_sales`,
     * `sales_management` — and a sales user's record stores the keys. One role
     * by its row id. A caller holding a key filters the list with `?key=`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/roles/{id}'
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
     * A role is a set of rights a tenant gives its sales users: the permission
     * keys it grants, how far they reach (`own`, `team` or `all`) and the limits
     * it states. A sales user holds several roles, and the union is what they may
     * do. Four are built in — `read_only`, `field_sales`, `inside_sales`,
     * `sales_management` — and a sales user's record stores the keys. A partial
     * update. A change of keys, scope or limits reaches every sales user holding
     * the role within 30 seconds, without a new sign-in, because the gateway asks
     * on every call. A built-in role is changed like any other. `active: false`
     * switches the role off: it then grants nothing, and is not given anew. The
     * key is fixed. `permissions`, when sent, replaces the whole key set.
     *
     * @param string $id
     * @param ?bool $active
     * @param string|\Revenexx\Omitted|null $description
     * @param array|\Revenexx\Omitted|null $descriptions
     * @param ?string $key
     * @param array|\Revenexx\Omitted|null $labels
     * @param array|\Revenexx\Omitted|null $limits
     * @param ?array $permissions
     * @param ?int $position
     * @param ?SalesRoleUpdateRequestScope $scope
     * @param ?string $title
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesUpdate(string $id, ?bool $active = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $descriptions = \Revenexx\Omitted::Value, ?string $key = null, array|\Revenexx\Omitted|null $labels = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $limits = \Revenexx\Omitted::Value, ?array $permissions = null, ?int $position = null, ?SalesRoleUpdateRequestScope $scope = null, ?string $title = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/roles/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($descriptions !== \Revenexx\Omitted::Value) {
            $apiParams['descriptions'] = $descriptions;
        }
        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        if ($labels !== \Revenexx\Omitted::Value) {
            $apiParams['labels'] = $labels;
        }
        if ($limits !== \Revenexx\Omitted::Value) {
            $apiParams['limits'] = $limits;
        }
        if (!is_null($permissions)) {
            $apiParams['permissions'] = $permissions;
        }
        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }
        if (!is_null($scope)) {
            $apiParams['scope'] = $scope;
        }
        if (!is_null($title)) {
            $apiParams['title'] = $title;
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
     * A role is a set of rights a tenant gives its sales users: the permission
     * keys it grants, how far they reach (`own`, `team` or `all`) and the limits
     * it states. A sales user holds several roles, and the union is what they may
     * do. Four are built in — `read_only`, `field_sales`, `inside_sales`,
     * `sales_management` — and a sales user's record stores the keys. The new
     * role starts with the keys, scope and limits of this one, active and not
     * built in, under the title sent and a key made from it (or the one sent).
     *
     * @param string $id
     * @param string $title
     * @param ?string $key
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesCopy(string $id, string $title, ?string $key = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/roles/{id}/copy'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        $apiParams['title'] = $title;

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
     * A role is a set of rights a tenant gives its sales users: the permission
     * keys it grants, how far they reach (`own`, `team` or `all`) and the limits
     * it states. A sales user holds several roles, and the union is what they may
     * do. Four are built in — `read_only`, `field_sales`, `inside_sales`,
     * `sales_management` — and a sales user's record stores the keys. The save
     * of the Cockpit role editor, in the shape the customers app set for its
     * roles: `{ permissions }` is the whole set, so a key left out is taken away.
     * It reaches every holder within 30 seconds, without a new sign-in. The keys
     * are kept as rows of `role_permissions`, which the editor reads.
     *
     * @param string $id
     * @param array $permissions
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesPermissions(string $id, array $permissions, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/roles/{id}/permissions'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['permissions'] = $permissions;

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
     * A team groups sales users: a sales user belongs to at most one (`team_code`
     * on their record), and the scope `team` reaches the customers every member
     * carries. The members are the sales users whose `team_code` names the team:
     * GET /sales-reps/reps?team_code=….
     *
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $description
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsTeamsList(?string $id = null, ?string $code = null, ?string $name = null, ?string $description = null, ?string $createdAt = null, ?string $updatedAt = null, ?int $limit = null, ?int $offset = null, ?string $order = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/teams'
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
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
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
     * A team groups sales users: a sales user belongs to at most one (`team_code`
     * on their record), and the scope `team` reaches the customers every member
     * carries. `code` and `name` are owed; the code is fixed once created.
     *
     * @param string $code
     * @param string $name
     * @param string|\Revenexx\Omitted|null $description
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsTeamsCreate(string $code, string $name, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/teams'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['code'] = $code;
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        $apiParams['name'] = $name;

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
     * A team groups sales users: a sales user belongs to at most one (`team_code`
     * on their record), and the scope `team` reaches the customers every member
     * carries. Refused while a sales user still belongs to it: move them to
     * another team, or to none, first.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsTeamsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/teams/{id}'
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
     * A team groups sales users: a sales user belongs to at most one (`team_code`
     * on their record), and the scope `team` reaches the customers every member
     * carries.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsTeamsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/teams/{id}'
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
     * A team groups sales users: a sales user belongs to at most one (`team_code`
     * on their record), and the scope `team` reaches the customers every member
     * carries. A partial update of `name` and `description`. The code is fixed.
     *
     * @param string $id
     * @param ?string $code
     * @param string|\Revenexx\Omitted|null $description
     * @param ?string $name
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsTeamsUpdate(string $id, ?string $code = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?string $name = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/sales-reps/teams/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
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
}
