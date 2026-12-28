<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;

class Signals extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Permanently deletes hints that were done, dismissed or resolved longer ago
     * than the tenant setting `retention_days` (default 90), and briefings of
     * that age. Open and snoozed hints are kept. Once a hint is deleted, the same
     * cause can raise it again. One call deletes at most 5000 hints of each
     * closed state. A sales user is refused with 403 `operators_only`.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsCleanup(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/cleanup'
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
     * Returns the open and snoozed hints of all customers, by priority and then
     * newest first. `unassigned=true` keeps only the hints nobody has been given.
     * `page.total` is the number of hints that match; at most 5000 are read. A
     * sales user is refused with 403 `operators_only`.
     *
     * @param ?bool $unassigned
     * @param ?int $limit
     * @param ?int $offset
     * @throws RevenexxException
     * @return array
     */
    public function signalsHintsList(?bool $unassigned = null, ?int $limit = null, ?int $offset = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/hints'
        );

        $apiQuery = [];
        if (!is_null($unassigned)) {
            Client::appendQuery($apiQuery, 'unassigned', $unassigned, 'form', true, false);
        }
        if (!is_null($limit)) {
            Client::appendQuery($apiQuery, 'limit', $limit, 'form', true, false);
        }
        if (!is_null($offset)) {
            Client::appendQuery($apiQuery, 'offset', $offset, 'form', true, false);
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
     * Makes the Cockpit user the recipient of an unassigned hint, so it appears
     * among their own hints. A hint that is closed or unknown answers 404, and
     * one that already has a recipient 409 `not_unassigned`. A sales user is
     * refused with 403 `operators_only`.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsHintsTake(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/signals/hints/{id}/take'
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
     * Off until the tenant switches the setting briefing_enabled on. Without the
     * switch or a model the text is null and the list stands alone; status says
     * why.
     *
     * @param ?string $locale
     * @throws RevenexxException
     * @return array
     */
    public function signalsMyBriefingGet(?string $locale = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/my/briefing'
        );

        $apiQuery = [];
        if (!is_null($locale)) {
            Client::appendQuery($apiQuery, 'locale', $locale, 'form', true, false);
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
     * Answers a signed-in sales user, or a Cockpit user the gateway names; anyone
     * else is refused with 403 person_unknown.
     *
     * @throws RevenexxException
     * @return array
     */
    public function signalsMyHintsList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/my/hints'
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
     * Returns one hint of the caller with the figures that caused it in `facts`,
     * closed hints included. An unknown id and another person's hint both answer
     * 404. A call that names no person is refused with 403 `person_unknown`.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function signalsMyHintsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/signals/my/hints/{id}'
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
     * Closes the hint with state `dismissed`, for a hint the caller will not act
     * on. The same cause does not raise a new hint for the caller while the
     * closed one is kept. A hint that is already closed is refused with 409
     * `hint_closed`, and another person's hint answers 404.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsMyHintsDismiss(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/signals/my/hints/{id}/dismiss'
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
     * Closes the hint with state `done`. The same cause does not raise a new hint
     * for the caller while the closed one is kept. A hint that is already closed
     * is refused with 409 `hint_closed`, and another person's hint answers 404.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsMyHintsDone(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/signals/my/hints/{id}/done'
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
     * Hides the hint from the caller's list until the given moment; send `until`
     * or `hours`, and `until` wins when both are sent. A missing, past or more
     * than 30 days distant moment is refused with 400 `invalid_value`. Snoozing a
     * snoozed hint replaces the moment. A closed hint is refused with 409
     * `hint_closed`, and another person's hint answers 404.
     *
     * @param string $id
     * @param ?int $hours
     * @param ?string $until
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsMyHintsSnooze(string $id, ?int $hours = null, ?string $until = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/signals/my/hints/{id}/snooze'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($hours)) {
            $apiParams['hours'] = $hours;
        }
        if (!is_null($until)) {
            $apiParams['until'] = $until;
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
     * Returns the keys of the rules the caller has muted, in rule order; the list
     * is empty when none is muted. A call that names no person is refused with
     * 403 `person_unknown`.
     *
     * @throws RevenexxException
     * @return array
     */
    public function signalsMyMutesGet(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/my/mutes'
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
     * Replaces the caller's muted rules with the list sent, so send every rule
     * that should stay muted; an empty list unmutes all. A muted rule creates no
     * new hint for the caller, and hints already open stay. A missing list or an
     * unknown key is refused with 400 `invalid_value`, and a call that names no
     * person with 403 `person_unknown`.
     *
     * @param array $rules
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsMyMutesUpdate(array $rules, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/my/mutes'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['rules'] = $rules;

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
     * Seeds the ten rules when the tenant has none. A rule whose app is not
     * installed, or whose read the tenant did not consent to, is answered as
     * unavailable with the app it needs.
     *
     * @throws RevenexxException
     * @return array
     */
    public function signalsRulesList(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/rules'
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
     * Creates the rows of the rules the tenant does not have yet, with the
     * shipped thresholds and priority, and switched on. A rule that already has a
     * row stays untouched, so a repeat answers `seeded` 0. A sales user is
     * refused with 403 `operators_only`.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsRulesDefaults(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/rules/defaults'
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
     * The write of the Cockpit form Signals › Rules › one rule. A null for a
     * threshold the rule does not have is dropped (the form nulls the fields it
     * hides); a value for one is refused (400 not_a_threshold_of_this_rule), so
     * is one out of range (400 invalid_threshold) and a rule other than the row's
     * (400 rule_mismatch). Answers the row as stored.
     *
     * @param string $id
     * @param ?int $days
     * @param ?bool $enabled
     * @param ?float $factor
     * @param ?int $minOrders
     * @param ?float $minValue
     * @param ?float $percent
     * @param ?int $priority
     * @param ?string $rule
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsRulesSettingsUpdate(string $id, ?int $days = null, ?bool $enabled = null, ?float $factor = null, ?int $minOrders = null, ?float $minValue = null, ?float $percent = null, ?int $priority = null, ?string $rule = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/signals/rules/{id}/settings'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($days)) {
            $apiParams['days'] = $days;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($factor)) {
            $apiParams['factor'] = $factor;
        }
        if (!is_null($minOrders)) {
            $apiParams['min_orders'] = $minOrders;
        }
        if (!is_null($minValue)) {
            $apiParams['min_value'] = $minValue;
        }
        if (!is_null($percent)) {
            $apiParams['percent'] = $percent;
        }
        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
        }
        if (!is_null($rule)) {
            $apiParams['rule'] = $rule;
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
     * Returns one rule with its switch, priority, current and shipped thresholds,
     * and whether the apps it reads can be read now. Like the list, it first
     * creates any missing rule rows. A key that is not one of the ten rules
     * answers 404 `unknown_rule`.
     *
     * @param string $rule
     * @throws RevenexxException
     * @return array
     */
    public function signalsRulesGet(string $rule): array
    {
        $apiPath = str_replace(
            ['{rule}'],
            [\rawurlencode(Client::simpleValue($rule, false, false))],
            '/v1/signals/rules/{rule}'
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
     * A threshold the rule does not have is refused (400
     * not_a_threshold_of_this_rule), and so is one out of range (400
     * invalid_threshold).
     *
     * @param string $rule
     * @param ?int $days
     * @param ?bool $enabled
     * @param ?float $factor
     * @param ?int $minOrders
     * @param ?float $minValue
     * @param ?float $percent
     * @param ?int $priority
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsRulesUpdate(string $rule, ?int $days = null, ?bool $enabled = null, ?float $factor = null, ?int $minOrders = null, ?float $minValue = null, ?float $percent = null, ?int $priority = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{rule}'],
            [\rawurlencode(Client::simpleValue($rule, false, false))],
            '/v1/signals/rules/{rule}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($days)) {
            $apiParams['days'] = $days;
        }
        if (!is_null($enabled)) {
            $apiParams['enabled'] = $enabled;
        }
        if (!is_null($factor)) {
            $apiParams['factor'] = $factor;
        }
        if (!is_null($minOrders)) {
            $apiParams['min_orders'] = $minOrders;
        }
        if (!is_null($minValue)) {
            $apiParams['min_value'] = $minValue;
        }
        if (!is_null($percent)) {
            $apiParams['percent'] = $percent;
        }
        if (!is_null($priority)) {
            $apiParams['priority'] = $priority;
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
     * Tries the stored rule with the thresholds in the body, also when the rule
     * is off. `count` leaves out hints that already exist for the same cause and
     * person, and for `promotion_fits` it covers only promotions no run has
     * looked at yet. `count` is null for a rule that fires on events or cannot be
     * read. A threshold the rule does not have is refused with 400
     * `not_a_threshold_of_this_rule`, one out of range with 400
     * `invalid_threshold`.
     *
     * @param string $rule
     * @param ?int $days
     * @param ?float $factor
     * @param ?int $minOrders
     * @param ?float $minValue
     * @param ?float $percent
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsRulesDryRun(string $rule, ?int $days = null, ?float $factor = null, ?int $minOrders = null, ?float $minValue = null, ?float $percent = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{rule}'],
            [\rawurlencode(Client::simpleValue($rule, false, false))],
            '/v1/signals/rules/{rule}/dry-run'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($days)) {
            $apiParams['days'] = $days;
        }
        if (!is_null($factor)) {
            $apiParams['factor'] = $factor;
        }
        if (!is_null($minOrders)) {
            $apiParams['min_orders'] = $minOrders;
        }
        if (!is_null($minValue)) {
            $apiParams['min_value'] = $minValue;
        }
        if (!is_null($percent)) {
            $apiParams['percent'] = $percent;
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
     * Does what the hourly schedule does: opens snoozed hints whose time has
     * passed, creates hints for new causes of the hourly rules and sends the
     * notices that go with them. Open hints whose cause is gone are closed as
     * `resolved`. A rule that is off, unavailable or unreadable is skipped. A
     * sales user is refused with 403 `operators_only`.
     *
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function signalsRun(array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/run'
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
     * A sales user needs revenexx.signals.team.read: at the level all every team
     * is answered, below it only their own team. An operator reads every team and
     * the unassigned count.
     *
     * @throws RevenexxException
     * @return array
     */
    public function signalsTeamCounts(): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/signals/team/counts'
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
