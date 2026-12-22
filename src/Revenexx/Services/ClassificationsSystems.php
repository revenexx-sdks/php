<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\ClassificationsSystemsOptionsKind;

class ClassificationsSystems extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The classes of the release in use that match, with the tenant's labels laid
     * over and its hidden classes left out. Own classes that match come first, on
     * the first page only; `page.total` counts both. A page may hold fewer than
     * `per_page` standard classes when some were hidden (`page.hidden` says how
     * many). When the service cannot be reached, the classes in the lookup table
     * and the own classes answer, marked `standards_reachable: false`; a `parent`
     * filter then finds own classes only.
     *
     * @param string $system
     * @param ?string $q
     * @param ?string $parent
     * @param ?string $kind
     * @param ?string $release
     * @param ?string $lang
     * @param ?int $page
     * @param ?int $perPage
     * @param ?bool $includeHidden
     * @throws RevenexxException
     * @return array
     */
    public function classificationsSystemsClasses(string $system, ?string $q = null, ?string $parent = null, ?string $kind = null, ?string $release = null, ?string $lang = null, ?int $page = null, ?int $perPage = null, ?bool $includeHidden = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/systems/{system}/classes'
        );

        $apiQuery = [];
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($parent)) {
            Client::appendQuery($apiQuery, 'parent', $parent, 'form', true, false);
        }
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($release)) {
            Client::appendQuery($apiQuery, 'release', $release, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($page)) {
            Client::appendQuery($apiQuery, 'page', $page, 'form', true, false);
        }
        if (!is_null($perPage)) {
            Client::appendQuery($apiQuery, 'per_page', $perPage, 'form', true, false);
        }
        if (!is_null($includeHidden)) {
            Client::appendQuery($apiQuery, 'include_hidden', $includeHidden, 'form', true, false);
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
     * Up to 500 classes in one call, each as the single class read answers it
     * (the tenant's labels laid over, hidden features and values left out, own
     * features after the standard's, own classes with their own features) —
     * without the class it hangs under. The standard is read once for all of them
     * and each kind of adaptation once. `missing` names the codes neither the
     * release nor the own classes hold. `adaptations_version` changes when an own
     * label or a hidden entry of the standard does: a caller that keeps classes
     * for a while (an import, from chunk to chunk) reads them again when it
     * changes. An empty `codes` answers the version alone. Reads only.
     *
     * @param string $system
     * @param ?array $codes
     * @param bool|\Revenexx\Omitted|null $includeHidden
     * @param array|\Revenexx\Omitted|null $languages
     * @param string|\Revenexx\Omitted|null $release
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsSystemsClassesBatch(string $system, ?array $codes = null, bool|\Revenexx\Omitted|null $includeHidden = \Revenexx\Omitted::Value, array|\Revenexx\Omitted|null $languages = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $release = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/systems/{system}/classes/batch'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($codes)) {
            $apiParams['codes'] = $codes;
        }
        if ($includeHidden !== \Revenexx\Omitted::Value) {
            $apiParams['include_hidden'] = $includeHidden;
        }
        if ($languages !== \Revenexx\Omitted::Value) {
            $apiParams['languages'] = $languages;
        }
        if ($release !== \Revenexx\Omitted::Value) {
            $apiParams['release'] = $release;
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
     * A class and the features it asks for in the release, each with its data
     * type, unit and allowed values — the form a product is classified in. The
     * tenant's labels are laid over, hidden features and values removed, and the
     * tenant's own features follow the standard's, ordered by their `sort`. An
     * own class answers with its own features only. A hidden class read directly
     * is answered, marked `hidden`.
     *
     * @param string $system
     * @param string $classCode
     * @param ?string $release
     * @param ?string $lang
     * @param ?bool $includeHidden
     * @throws RevenexxException
     * @return array
     */
    public function classificationsSystemsClass(string $system, string $classCode, ?string $release = null, ?string $lang = null, ?bool $includeHidden = null): array
    {
        $apiPath = str_replace(
            ['{system}', '{class_code}'],
            [\rawurlencode(Client::simpleValue($system, false, false)), \rawurlencode(Client::simpleValue($classCode, false, false))],
            '/v1/classifications/systems/{system}/classes/{class_code}'
        );

        $apiQuery = [];
        if (!is_null($release)) {
            Client::appendQuery($apiQuery, 'release', $release, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($includeHidden)) {
            Client::appendQuery($apiQuery, 'include_hidden', $includeHidden, 'form', true, false);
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
     * The allowed values of one feature in one class, adapted like the class
     * read, for a select that loads its options as the user types.
     *
     * @param string $system
     * @param string $classCode
     * @param string $featureCode
     * @param ?string $q
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $release
     * @param ?string $lang
     * @param ?bool $includeHidden
     * @throws RevenexxException
     * @return array
     */
    public function classificationsSystemsValues(string $system, string $classCode, string $featureCode, ?string $q = null, ?int $limit = null, ?int $offset = null, ?string $release = null, ?string $lang = null, ?bool $includeHidden = null): array
    {
        $apiPath = str_replace(
            ['{system}', '{class_code}', '{feature_code}'],
            [\rawurlencode(Client::simpleValue($system, false, false)), \rawurlencode(Client::simpleValue($classCode, false, false)), \rawurlencode(Client::simpleValue($featureCode, false, false))],
            '/v1/classifications/systems/{system}/classes/{class_code}/features/{feature_code}/values'
        );

        $apiQuery = [];
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
        }
        if (!is_null($release)) {
            Client::appendQuery($apiQuery, 'release', $release, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($includeHidden)) {
            Client::appendQuery($apiQuery, 'include_hidden', $includeHidden, 'form', true, false);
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
     * The codes of the release in use as choices for a picker that searches as
     * the operator types: `code`, `label` (per language, the tenant's own labels
     * laid over) and `description` (the code again, for the line beside the
     * name). Own classes, features and values come with the standard's, marked
     * `origin: own`. Hidden entries are offered too, marked. During an outage
     * classes answer from the lookup table and the own classes
     * (`standards_reachable: false`); the other kinds are a 503.
     *
     * @param string $system
     * @param ?ClassificationsSystemsOptionsKind $kind
     * @param ?string $q
     * @param ?string $xclass
     * @param ?string $feature
     * @param ?int $limit
     * @param ?string $lang
     * @throws RevenexxException
     * @return array
     */
    public function classificationsSystemsOptions(string $system, ?ClassificationsSystemsOptionsKind $kind = null, ?string $q = null, ?string $xclass = null, ?string $feature = null, ?int $limit = null, ?string $lang = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/systems/{system}/options'
        );

        $apiQuery = [];
        if (!is_null($kind)) {
            Client::appendQuery($apiQuery, 'kind', $kind, 'form', true, false);
        }
        if (!is_null($q)) {
            Client::appendQuery($apiQuery, 'q', $q, 'form', true, false);
        }
        if (!is_null($xclass)) {
            Client::appendQuery($apiQuery, 'class', $xclass, 'form', true, false);
        }
        if (!is_null($feature)) {
            Client::appendQuery($apiQuery, 'feature', $feature, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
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
     * Up to 5000 codes of classes, features, values and units in one call — for
     * an import, and for the products app checking a value. Each code is answered
     * found (with its adapted label, `origin`, `verified`, and `hidden` when the
     * tenant hid it), missing (the release does not hold it), or unverified (the
     * service could not be reached and the lookup table did not know it). Own
     * classes, features and values are answered by this app. Every found code is
     * recorded in the lookup table; a code that arrives during an outage is
     * recorded as not verified rather than refused. Nothing is changed in the
     * standard.
     *
     * @param string $system
     * @param ?array $classes
     * @param ?array $features
     * @param array|\Revenexx\Omitted|null $languages
     * @param string|\Revenexx\Omitted|null $release
     * @param ?array $units
     * @param ?array $values
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function classificationsSystemsResolve(string $system, ?array $classes = null, ?array $features = null, array|\Revenexx\Omitted|null $languages = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $release = \Revenexx\Omitted::Value, ?array $units = null, ?array $values = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{system}'],
            [\rawurlencode(Client::simpleValue($system, false, false))],
            '/v1/classifications/systems/{system}/resolve'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($classes)) {
            $apiParams['classes'] = $classes;
        }
        if (!is_null($features)) {
            $apiParams['features'] = $features;
        }
        if ($languages !== \Revenexx\Omitted::Value) {
            $apiParams['languages'] = $languages;
        }
        if ($release !== \Revenexx\Omitted::Value) {
            $apiParams['release'] = $release;
        }
        if (!is_null($units)) {
            $apiParams['units'] = $units;
        }
        if (!is_null($values)) {
            $apiParams['values'] = $values;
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
