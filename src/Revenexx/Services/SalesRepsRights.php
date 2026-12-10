<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\SalesUserMembershipScope;
use Revenexx\Enums\SalesRepsRolesListScope;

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

        $apiParams = [];
        $apiParams['permission'] = $permission;
        $apiParams['organization_id'] = $organizationId;

        $apiHeaders = [];

        return $this->client->call(
            Client::METHOD_GET,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsPrincipalMembership(string $dimension, string $repCode, SalesUserMembershipScope $scope): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/principal/membership'
        );

        $apiParams = [];
        $apiParams['dimension'] = $dimension;
        $apiParams['rep_code'] = $repCode;
        $apiParams['scope'] = $scope;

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

        $apiParams = [];

        if (!is_null($id)) {
            $apiParams['id'] = $id;
        }

        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }

        if (!is_null($title)) {
            $apiParams['title'] = $title;
        }

        if (!is_null($description)) {
            $apiParams['description'] = $description;
        }

        if (!is_null($scope)) {
            $apiParams['scope'] = $scope;
        }

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }

        if (!is_null($isSystem)) {
            $apiParams['is_system'] = $isSystem;
        }

        if (!is_null($position)) {
            $apiParams['position'] = $position;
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
     * @param ?string $description
     * @param ?array $descriptions
     * @param ?string $key
     * @param ?array $labels
     * @param ?array $limits
     * @param ?array $permissions
     * @param ?int $position
     * @param ?SalesRepsRolesListScope $scope
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesCreate(string $title, ?bool $active = null, ?string $description = null, ?array $descriptions = null, ?string $key = null, ?array $labels = null, ?array $limits = null, ?array $permissions = null, ?int $position = null, ?SalesRepsRolesListScope $scope = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/roles'
        );

        $apiParams = [];
        $apiParams['title'] = $title;

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['description'] = $description;
        $apiParams['descriptions'] = $descriptions;

        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        $apiParams['labels'] = $labels;
        $apiParams['limits'] = $limits;

        if (!is_null($permissions)) {
            $apiParams['permissions'] = $permissions;
        }

        if (!is_null($position)) {
            $apiParams['position'] = $position;
        }

        if (!is_null($scope)) {
            $apiParams['scope'] = $scope;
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesDefaults(array $data): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/roles/defaults'
        );

        $apiParams = [];
        $apiParams = \array_merge($apiParams, $data);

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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/roles/{id}'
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
            [(string) $id],
            '/v1/sales-reps/roles/{id}'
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
     * @param ?string $description
     * @param ?array $descriptions
     * @param ?string $key
     * @param ?array $labels
     * @param ?array $limits
     * @param ?array $permissions
     * @param ?int $position
     * @param ?SalesRepsRolesListScope $scope
     * @param ?string $title
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesUpdate(string $id, ?bool $active = null, ?string $description = null, ?array $descriptions = null, ?string $key = null, ?array $labels = null, ?array $limits = null, ?array $permissions = null, ?int $position = null, ?SalesRepsRolesListScope $scope = null, ?string $title = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/roles/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($active)) {
            $apiParams['active'] = $active;
        }
        $apiParams['description'] = $description;
        $apiParams['descriptions'] = $descriptions;

        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        $apiParams['labels'] = $labels;
        $apiParams['limits'] = $limits;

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

        return $this->client->call(
            Client::METHOD_PUT,
            $apiPath,
            $apiHeaders,
            $apiParams
        );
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesCopy(string $id, string $title, ?string $key = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/roles/{id}/copy'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['title'] = $title;

        if (!is_null($key)) {
            $apiParams['key'] = $key;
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
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsRolesPermissions(string $id, array $permissions): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/roles/{id}/permissions'
        );

        $apiParams = [];
        $apiParams['id'] = $id;
        $apiParams['permissions'] = $permissions;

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

        if (!is_null($description)) {
            $apiParams['description'] = $description;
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
     * A team groups sales users: a sales user belongs to at most one (`team_code`
     * on their record), and the scope `team` reaches the customers every member
     * carries. `code` and `name` are owed; the code is fixed once created.
     *
     * @param string $code
     * @param string $name
     * @param ?string $description
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsTeamsCreate(string $code, string $name, ?string $description = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/sales-reps/teams'
        );

        $apiParams = [];
        $apiParams['code'] = $code;
        $apiParams['name'] = $name;
        $apiParams['description'] = $description;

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
     * A team groups sales users: a sales user belongs to at most one (`team_code`
     * on their record), and the scope `team` reaches the customers every member
     * carries. Refused while a sales user still belongs to it: move them to
     * another team, or to none, first.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsTeamsDelete(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/teams/{id}'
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
            [(string) $id],
            '/v1/sales-reps/teams/{id}'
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
     * A team groups sales users: a sales user belongs to at most one (`team_code`
     * on their record), and the scope `team` reaches the customers every member
     * carries. A partial update of `name` and `description`. The code is fixed.
     *
     * @param string $id
     * @param ?string $code
     * @param ?string $description
     * @param ?string $name
     * @throws RevenexxException
     * @return array
     */
    public function salesRepsTeamsUpdate(string $id, ?string $code = null, ?string $description = null, ?string $name = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [(string) $id],
            '/v1/sales-reps/teams/{id}'
        );

        $apiParams = [];
        $apiParams['id'] = $id;

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        $apiParams['description'] = $description;

        if (!is_null($name)) {
            $apiParams['name'] = $name;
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
}
