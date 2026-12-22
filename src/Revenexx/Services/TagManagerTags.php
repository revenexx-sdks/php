<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\TagManagerMarketingTagInputKind;
use Revenexx\Enums\TagManagerMarketingTagInputLoad;
use Revenexx\Enums\TagManagerTriggerInputKind;
use Revenexx\Enums\TagManagerVariableInputKind;
use Revenexx\Enums\TagManagerVocabulariesGetName;

class TagManagerTags extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every registry key a marketing tag may name, with its label, category, the
     * consent catalogue vendor code it usually discloses as (`vendor`, repeated
     * as `vendor_key` for looking up the catalogue logo), its hosts, the JSON
     * Schema of its configuration and its default event map. Every configuration
     * property carries `title` and `description` as English strings and `x-title`
     * / `x-description` as { de, en } for the tag form.
     *
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerRegistryList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/registry'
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
     * Every marketing tag of this tenant visible in the requested market, paged.
     * Equality filters on plain columns; jsonb columns are answered but not
     * filterable.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $description
     * @param ?string $kind
     * @param ?string $registryKey
     * @param ?string $scriptUrl
     * @param ?string $vendorCode
     * @param ?string $purposeCode
     * @param ?string $load
     * @param ?bool $isActive
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTagsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $name = null, ?string $description = null, ?string $kind = null, ?string $registryKey = null, ?string $scriptUrl = null, ?string $vendorCode = null, ?string $purposeCode = null, ?string $load = null, ?bool $isActive = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/tags'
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
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($registryKey)) {
            Client::appendQuery($apiQuery, 'registry_key', $registryKey, 'form', true, false);
        }
        if (!is_null($scriptUrl)) {
            Client::appendQuery($apiQuery, 'script_url', $scriptUrl, 'form', true, false);
        }
        if (!is_null($vendorCode)) {
            Client::appendQuery($apiQuery, 'vendor_code', $vendorCode, 'form', true, false);
        }
        if (!is_null($purposeCode)) {
            Client::appendQuery($apiQuery, 'purpose_code', $purposeCode, 'form', true, false);
        }
        if (!is_null($load)) {
            Client::appendQuery($apiQuery, 'load', $load, 'form', true, false);
        }
        if (!is_null($isActive)) {
            Client::appendQuery($apiQuery, 'is_active', $isActive, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * Create one marketing tag. Every rule is checked and every broken one is
     * named in the 422.
     *
     * @param ?array $chainedVendorCodes
     * @param ?string $code
     * @param ?array $config
     * @param string|\Revenexx\Omitted|null $description
     * @param ?array $eventMap
     * @param ?bool $isActive
     * @param ?TagManagerMarketingTagInputKind $kind
     * @param ?TagManagerMarketingTagInputLoad $load
     * @param ?string $name
     * @param ?string $purposeCode
     * @param string|\Revenexx\Omitted|null $registryKey
     * @param string|\Revenexx\Omitted|null $scriptUrl
     * @param ?string $vendorCode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTagsCreate(?array $chainedVendorCodes = null, ?string $code = null, ?array $config = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?array $eventMap = null, ?bool $isActive = null, ?TagManagerMarketingTagInputKind $kind = null, ?TagManagerMarketingTagInputLoad $load = null, ?string $name = null, ?string $purposeCode = null, string|\Revenexx\Omitted|null $registryKey = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $scriptUrl = \Revenexx\Omitted::Value, ?string $vendorCode = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/tags'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($chainedVendorCodes)) {
            $apiParams['chained_vendor_codes'] = $chainedVendorCodes;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($config)) {
            $apiParams['config'] = $config;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if (!is_null($eventMap)) {
            $apiParams['event_map'] = $eventMap;
        }
        if (!is_null($isActive)) {
            $apiParams['is_active'] = $isActive;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($load)) {
            $apiParams['load'] = $load;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($purposeCode)) {
            $apiParams['purpose_code'] = $purposeCode;
        }
        if ($registryKey !== \Revenexx\Omitted::Value) {
            $apiParams['registry_key'] = $registryKey;
        }
        if ($scriptUrl !== \Revenexx\Omitted::Value) {
            $apiParams['script_url'] = $scriptUrl;
        }
        if (!is_null($vendorCode)) {
            $apiParams['vendor_code'] = $vendorCode;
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
     * Delete one marketing tag.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTagsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/tags/{id}'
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
     * One marketing tag by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTagsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/tags/{id}'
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
     * Edit one marketing tag. The row it would leave is checked whole.
     *
     * @param string $id
     * @param ?array $chainedVendorCodes
     * @param ?string $code
     * @param ?array $config
     * @param string|\Revenexx\Omitted|null $description
     * @param ?array $eventMap
     * @param ?bool $isActive
     * @param ?TagManagerMarketingTagInputKind $kind
     * @param ?TagManagerMarketingTagInputLoad $load
     * @param ?string $name
     * @param ?string $purposeCode
     * @param string|\Revenexx\Omitted|null $registryKey
     * @param string|\Revenexx\Omitted|null $scriptUrl
     * @param ?string $vendorCode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTagsUpdate(string $id, ?array $chainedVendorCodes = null, ?string $code = null, ?array $config = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, ?array $eventMap = null, ?bool $isActive = null, ?TagManagerMarketingTagInputKind $kind = null, ?TagManagerMarketingTagInputLoad $load = null, ?string $name = null, ?string $purposeCode = null, string|\Revenexx\Omitted|null $registryKey = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $scriptUrl = \Revenexx\Omitted::Value, ?string $vendorCode = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/tags/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($chainedVendorCodes)) {
            $apiParams['chained_vendor_codes'] = $chainedVendorCodes;
        }
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($config)) {
            $apiParams['config'] = $config;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if (!is_null($eventMap)) {
            $apiParams['event_map'] = $eventMap;
        }
        if (!is_null($isActive)) {
            $apiParams['is_active'] = $isActive;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($load)) {
            $apiParams['load'] = $load;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($purposeCode)) {
            $apiParams['purpose_code'] = $purposeCode;
        }
        if ($registryKey !== \Revenexx\Omitted::Value) {
            $apiParams['registry_key'] = $registryKey;
        }
        if ($scriptUrl !== \Revenexx\Omitted::Value) {
            $apiParams['script_url'] = $scriptUrl;
        }
        if (!is_null($vendorCode)) {
            $apiParams['vendor_code'] = $vendorCode;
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
     * The triggers attached to one marketing tag. A tag with none loads on every
     * page.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTagsTriggersList(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/tags/{id}/triggers'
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
     * Attach one trigger to one marketing tag. A pair is attached once.
     *
     * @param string $id
     * @param string $triggerId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTagsTriggersAttach(string $id, string $triggerId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/tags/{id}/triggers'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['trigger_id'] = $triggerId;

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
     * Remove one trigger from one marketing tag.
     *
     * @param string $id
     * @param string $triggerId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTagsTriggersDetach(string $id, string $triggerId, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}', '{trigger_id}'],
            [\rawurlencode(Client::simpleValue($id, false, false)), \rawurlencode(Client::simpleValue($triggerId, false, false))],
            '/v1/tag-manager/tags/{id}/triggers/{trigger_id}'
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
     * The theme event contract version this app speaks (theme-events/1), its
     * event names in the contract's order, which a trigger and an event map may
     * name, and the page types a page view names.
     *
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerThemeEventsList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/theme-events'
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
     * Every trigger of this tenant visible in the requested market, paged.
     * Equality filters on plain columns; jsonb columns are answered but not
     * filterable.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $kind
     * @param ?string $eventName
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTriggersList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $name = null, ?string $kind = null, ?string $eventName = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/triggers'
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
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($eventName)) {
            Client::appendQuery($apiQuery, 'event_name', $eventName, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * Create one trigger. Every rule is checked and every broken one is named in
     * the 422.
     *
     * @param ?string $code
     * @param ?array $conditions
     * @param string|\Revenexx\Omitted|null $eventName
     * @param ?TagManagerTriggerInputKind $kind
     * @param ?string $name
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTriggersCreate(?string $code = null, ?array $conditions = null, string|\Revenexx\Omitted|null $eventName = \Revenexx\Omitted::Value, ?TagManagerTriggerInputKind $kind = null, ?string $name = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/triggers'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($conditions)) {
            $apiParams['conditions'] = $conditions;
        }
        if ($eventName !== \Revenexx\Omitted::Value) {
            $apiParams['event_name'] = $eventName;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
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
     * Delete one trigger.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTriggersDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/triggers/{id}'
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
     * One trigger by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTriggersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/triggers/{id}'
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
     * Edit one trigger. The row it would leave is checked whole.
     *
     * @param string $id
     * @param ?string $code
     * @param ?array $conditions
     * @param string|\Revenexx\Omitted|null $eventName
     * @param ?TagManagerTriggerInputKind $kind
     * @param ?string $name
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerTriggersUpdate(string $id, ?string $code = null, ?array $conditions = null, string|\Revenexx\Omitted|null $eventName = \Revenexx\Omitted::Value, ?TagManagerTriggerInputKind $kind = null, ?string $name = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/triggers/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($conditions)) {
            $apiParams['conditions'] = $conditions;
        }
        if ($eventName !== \Revenexx\Omitted::Value) {
            $apiParams['event_name'] = $eventName;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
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

    /**
     * Every variable of this tenant visible in the requested market, paged.
     * Equality filters on plain columns; jsonb columns are answered but not
     * filterable.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $code
     * @param ?string $name
     * @param ?string $kind
     * @param ?string $xpath
     * @param ?string $createdAt
     * @param ?string $updatedAt
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerVariablesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $code = null, ?string $name = null, ?string $kind = null, ?string $xpath = null, ?string $createdAt = null, ?string $updatedAt = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/variables'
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
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($xpath)) {
            Client::appendQuery($apiQuery, 'path', $xpath, 'form', true, false);
        }
        if (!is_null($createdAt)) {
            Client::appendQuery($apiQuery, 'created_at', $createdAt, 'form', true, false);
        }
        if (!is_null($updatedAt)) {
            Client::appendQuery($apiQuery, 'updated_at', $updatedAt, 'form', true, false);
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
     * Create one variable. Every rule is checked and every broken one is named in
     * the 422.
     *
     * @param ?string $code
     * @param ?mixed $constantValue
     * @param ?TagManagerVariableInputKind $kind
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $xpath
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerVariablesCreate(?string $code = null, mixed $constantValue = null, ?TagManagerVariableInputKind $kind = null, ?string $name = null, string|\Revenexx\Omitted|null $xpath = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/variables'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($constantValue)) {
            $apiParams['constant_value'] = $constantValue;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($xpath !== \Revenexx\Omitted::Value) {
            $apiParams['path'] = $xpath;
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
     * Delete one variable.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerVariablesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/variables/{id}'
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
     * One variable by id.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerVariablesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/variables/{id}'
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
     * Edit one variable. The row it would leave is checked whole.
     *
     * @param string $id
     * @param ?string $code
     * @param ?mixed $constantValue
     * @param ?TagManagerVariableInputKind $kind
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $xpath
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerVariablesUpdate(string $id, ?string $code = null, mixed $constantValue = null, ?TagManagerVariableInputKind $kind = null, ?string $name = null, string|\Revenexx\Omitted|null $xpath = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/tag-manager/variables/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        if (!is_null($constantValue)) {
            $apiParams['constant_value'] = $constantValue;
        }
        if (!is_null($kind)) {
            $apiParams['kind'] = $kind;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($xpath !== \Revenexx\Omitted::Value) {
            $apiParams['path'] = $xpath;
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
     * The value sets this app publishes, without their values: tag-kinds,
     * load-timings, trigger-kinds, variable-kinds, page-types, check-reasons.
     * Read one with GET /tag-manager/vocabularies/{name}, and the theme event
     * names with GET /tag-manager/theme-events. The flat fields after
     * `vocabularies` are the earlier shape of this answer, kept as deprecated
     * aliases until 2.0.
     *
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerVocabulariesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/tag-manager/vocabularies'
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
     * One value set with every value and its German and English label. The sets
     * are closed: a value outside one is refused by the routes that take it.
     *
     * @param TagManagerVocabulariesGetName $name
     * @throws RevenexxException
     * @return array
     */
    public function tagManagerVocabulariesGet(TagManagerVocabulariesGetName $name): array
    {
        $apiPath = str_replace(
            ['{name}'],
            [\rawurlencode(Client::simpleValue($name, false, false))],
            '/v1/tag-manager/vocabularies/{name}'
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
