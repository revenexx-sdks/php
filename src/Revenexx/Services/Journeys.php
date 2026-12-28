<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\JourneyWriteTriggerKind;
use Revenexx\Enums\JourneyPatchTriggerKind;
use Revenexx\Enums\Lang;

class Journeys extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every journey of this tenant, without the trash unless `trashed` asks for
     * it. Filter `?status=live`, `?campaign_ref=` for the journeys a campaign
     * claimed (the calendar reads `live_from`/`live_until`),
     * `running_from`/`running_to` for the journeys live at some moment of a
     * period, `created_from`/`created_to` for those created in it, `audience_id`
     * and `audience_code` for those that name an audience. These are read from at
     * most 1000 candidate rows, newest change first; `capped: true` in the answer
     * says the read was cut and the oldest may be missing.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?Trashed $trashed
     * @param ?string $runningFrom
     * @param ?string $runningTo
     * @param ?string $createdFrom
     * @param ?string $createdTo
     * @param ?string $audienceId
     * @param ?string $audienceCode
     * @param ?string $id
     * @param ?string $name
     * @param ?string $description
     * @param ?string $status
     * @param ?string $triggerKind
     * @param ?string $reenrol
     * @param ?string $reenrolGapDays
     * @param ?string $campaignRef
     * @param ?string $templateCode
     * @param ?string $currentVersion
     * @param ?string $draftVersion
     * @param ?string $triggerRanOn
     * @param ?string $enrolledCount
     * @param ?string $activeCount
     * @throws RevenexxException
     * @return array
     */
    public function journeysList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $runningFrom = null, ?string $runningTo = null, ?string $createdFrom = null, ?string $createdTo = null, ?string $audienceId = null, ?string $audienceCode = null, ?string $id = null, ?string $name = null, ?string $description = null, ?string $status = null, ?string $triggerKind = null, ?string $reenrol = null, ?string $reenrolGapDays = null, ?string $campaignRef = null, ?string $templateCode = null, ?string $currentVersion = null, ?string $draftVersion = null, ?string $triggerRanOn = null, ?string $enrolledCount = null, ?string $activeCount = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/journeys'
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
        if (!is_null($trashed)) {
            Client::appendQuery($apiQuery, 'trashed', $trashed, 'form', true, false);
        }
        if (!is_null($runningFrom)) {
            Client::appendQuery($apiQuery, 'running_from', $runningFrom, 'form', true, false);
        }
        if (!is_null($runningTo)) {
            Client::appendQuery($apiQuery, 'running_to', $runningTo, 'form', true, false);
        }
        if (!is_null($createdFrom)) {
            Client::appendQuery($apiQuery, 'created_from', $createdFrom, 'form', true, false);
        }
        if (!is_null($createdTo)) {
            Client::appendQuery($apiQuery, 'created_to', $createdTo, 'form', true, false);
        }
        if (!is_null($audienceId)) {
            Client::appendQuery($apiQuery, 'audience_id', $audienceId, 'form', true, false);
        }
        if (!is_null($audienceCode)) {
            Client::appendQuery($apiQuery, 'audience_code', $audienceCode, 'form', true, false);
        }
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($description)) {
            Client::appendQuery($apiQuery, 'description', $description, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($triggerKind)) {
            Client::appendQuery($apiQuery, 'trigger_kind', $triggerKind, 'form', true, false);
        }
        if (!is_null($reenrol)) {
            Client::appendQuery($apiQuery, 'reenrol', $reenrol, 'form', true, false);
        }
        if (!is_null($reenrolGapDays)) {
            Client::appendQuery($apiQuery, 'reenrol_gap_days', $reenrolGapDays, 'form', true, false);
        }
        if (!is_null($campaignRef)) {
            Client::appendQuery($apiQuery, 'campaign_ref', $campaignRef, 'form', true, false);
        }
        if (!is_null($templateCode)) {
            Client::appendQuery($apiQuery, 'template_code', $templateCode, 'form', true, false);
        }
        if (!is_null($currentVersion)) {
            Client::appendQuery($apiQuery, 'current_version', $currentVersion, 'form', true, false);
        }
        if (!is_null($draftVersion)) {
            Client::appendQuery($apiQuery, 'draft_version', $draftVersion, 'form', true, false);
        }
        if (!is_null($triggerRanOn)) {
            Client::appendQuery($apiQuery, 'trigger_ran_on', $triggerRanOn, 'form', true, false);
        }
        if (!is_null($enrolledCount)) {
            Client::appendQuery($apiQuery, 'enrolled_count', $enrolledCount, 'form', true, false);
        }
        if (!is_null($activeCount)) {
            Client::appendQuery($apiQuery, 'active_count', $activeCount, 'form', true, false);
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
     * Creates the journey as a draft with version 1. `steps` and `entry` may come
     * along; otherwise the draft starts empty. The answer carries `problems` —
     * what stands between the draft and going live.
     *
     * @param string $name
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $description
     * @param string|\Revenexx\Omitted|null $entry
     * @param ?mixed $goalConfig
     * @param ?mixed $metadata
     * @param ?bool $reenrol
     * @param int|\Revenexx\Omitted|null $reenrolGapDays
     * @param ?array $steps
     * @param ?mixed $triggerConfig
     * @param ?JourneyWriteTriggerKind $triggerKind
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysCreate(string $name, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, ?string $currency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $entry = \Revenexx\Omitted::Value, mixed $goalConfig = null, mixed $metadata = null, ?bool $reenrol = null, int|\Revenexx\Omitted|null $reenrolGapDays = \Revenexx\Omitted::Value, ?array $steps = null, mixed $triggerConfig = null, ?JourneyWriteTriggerKind $triggerKind = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/journeys'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if ($entry !== \Revenexx\Omitted::Value) {
            $apiParams['entry'] = $entry;
        }
        if (!is_null($goalConfig)) {
            $apiParams['goal_config'] = $goalConfig;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if (!is_null($reenrol)) {
            $apiParams['reenrol'] = $reenrol;
        }
        if ($reenrolGapDays !== \Revenexx\Omitted::Value) {
            $apiParams['reenrol_gap_days'] = $reenrolGapDays;
        }
        if (!is_null($steps)) {
            $apiParams['steps'] = $steps;
        }
        if (!is_null($triggerConfig)) {
            $apiParams['trigger_config'] = $triggerConfig;
        }
        if (!is_null($triggerKind)) {
            $apiParams['trigger_kind'] = $triggerKind;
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
     * Every journey in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. Not for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/journeys/trash/empty'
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
     * What the nightly purge does, callable by hand: every journey in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/journeys/trash/purge'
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
     * The first DELETE moves the journey into the trash: it stays, with
     * everything hanging off it, and counts nowhere until it is restored. Only a
     * draft that never went live goes into the trash; a journey people have been
     * through is refused (`trash_blocked`, blocker `journey_published`) —
     * archive it instead. A DELETE on a journey already in the trash deletes it
     * for good — refused while something still needs it, and not for a
     * storefront contact.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}'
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
     * Returns one journey with its status, trigger, goal, version numbers and
     * counters. A journey in the trash is returned too, with `deleted_at` set.
     * The steps are not included; read them from the graph of the journey. An
     * unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function journeysGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}'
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
     * Name, description, re-enrolment, campaign. The trigger and the goal change
     * only while the journey is not live. Status changes go through publish,
     * pause, resume and archive.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param ?string $currency
     * @param string|\Revenexx\Omitted|null $description
     * @param ?mixed $goalConfig
     * @param ?mixed $metadata
     * @param ?string $name
     * @param ?bool $reenrol
     * @param int|\Revenexx\Omitted|null $reenrolGapDays
     * @param ?mixed $triggerConfig
     * @param ?JourneyPatchTriggerKind $triggerKind
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysUpdate(string $id, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, ?string $currency = null, string|\Revenexx\Omitted|null $description = \Revenexx\Omitted::Value, mixed $goalConfig = null, mixed $metadata = null, ?string $name = null, ?bool $reenrol = null, int|\Revenexx\Omitted|null $reenrolGapDays = \Revenexx\Omitted::Value, mixed $triggerConfig = null, ?JourneyPatchTriggerKind $triggerKind = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($description !== \Revenexx\Omitted::Value) {
            $apiParams['description'] = $description;
        }
        if (!is_null($goalConfig)) {
            $apiParams['goal_config'] = $goalConfig;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if (!is_null($reenrol)) {
            $apiParams['reenrol'] = $reenrol;
        }
        if ($reenrolGapDays !== \Revenexx\Omitted::Value) {
            $apiParams['reenrol_gap_days'] = $reenrolGapDays;
        }
        if (!is_null($triggerConfig)) {
            $apiParams['trigger_config'] = $triggerConfig;
        }
        if (!is_null($triggerKind)) {
            $apiParams['trigger_kind'] = $triggerKind;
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
     * Nobody enters again; everyone still inside leaves with the reason
     * journey_archived (up to 500 at once, the rest with the next runs).
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysArchive(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/archive'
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
     * For a test or for support: the person enters the live version now, under
     * the same re-enrolment rules as a trigger.
     *
     * @param string $id
     * @param ?string $contactId
     * @param ?array $data
     * @param ?string $email
     * @param ?string $key
     * @param ?string $market
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysEnrol(string $id, ?string $contactId = null, ?array $data = null, ?string $email = null, ?string $key = null, ?string $market = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/enrol'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($data)) {
            $apiParams['data'] = $data;
        }
        if (!is_null($email)) {
            $apiParams['email'] = $email;
        }
        if (!is_null($key)) {
            $apiParams['key'] = $key;
        }
        if (!is_null($market)) {
            $apiParams['market'] = $market;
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
     * What the canvas draws: the steps and edges of one version, the trigger, the
     * goal, and the problems that would refuse publishing.
     *
     * @param string $id
     * @param ?string $version
     * @throws RevenexxException
     * @return array
     */
    public function journeysGraph(string $id, ?string $version = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/graph'
        );

        $apiQuery = [];
        if (!is_null($version)) {
            Client::appendQuery($apiQuery, 'version', $version, 'form', true, false);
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
     * Writes the draft, creating it as the next version when the journey has none
     * — a live version is never edited. A graph with problems is saved;
     * publishing refuses it.
     *
     * @param string $id
     * @param array $steps
     * @param string|\Revenexx\Omitted|null $entry
     * @param ?string $notes
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysSaveGraph(string $id, array $steps, string|\Revenexx\Omitted|null $entry = \Revenexx\Omitted::Value, ?string $notes = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/graph'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($entry !== \Revenexx\Omitted::Value) {
            $apiParams['entry'] = $entry;
        }
        if (!is_null($notes)) {
            $apiParams['notes'] = $notes;
        }
        $apiParams['steps'] = $steps;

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
     * Nobody enters, nobody moves; everyone stays at their step. Waits that pass
     * during the pause run after resume, in the job's budgeted chunks.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysPause(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/pause'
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
     * Checks the draft, the trigger and the goal; makes the draft the live
     * version and retires the one before. Running enrollments finish on their own
     * version. A paused journey stays paused.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysPublish(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/publish'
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
     * Per step: waiting now, entered, passed, sent, skipped and why, failed,
     * exited and why, clicked, goal reached, revenue. Per version: enrolled,
     * active, completed, goal reached, exited, failed, conversion. `step_bars`
     * and `exit_bars` are the same figures as bar-list rows in the language of
     * Accept-Language: who entered each step with the drop-off, and why people
     * left.
     *
     * @param string $id
     * @param ?string $version
     * @throws RevenexxException
     * @return array
     */
    public function journeysReport(string $id, ?string $version = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/report'
        );

        $apiQuery = [];
        if (!is_null($version)) {
            Client::appendQuery($apiQuery, 'version', $version, 'form', true, false);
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
     * Clears the trash marks on the journey. Its parts were never touched, so
     * they come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/restore'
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
     * Sets a paused journey live again. Everyone stays at the step they were at,
     * and whatever fell due during the pause is worked by the next runs of the
     * step job. A journey that is not paused is refused with 409 `not_paused`,
     * and one in the trash with 409 `in_trash`.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysResume(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/resume'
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
     * The step job, limited to one live journey — what the Cockpit offers on a
     * test journey instead of waiting for the next five-minute tick.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function journeysRun(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/run'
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
     * The trigger, every step in travel order and the goal as sentences
     * ("Startet, wenn …", "Dann warten: 90 Tage"), each with the gaps it still
     * has and the action that fills them; a Startklar checklist (label, state
     * ok/warning/error, message, action) and a count of what is done and open;
     * and `lines` for a list without a canvas. Worded in the caller language.
     * Decides nothing — publishing refuses on the same problems.
     *
     * @param string $id
     * @param ?string $version
     * @throws RevenexxException
     * @return array
     */
    public function journeysStory(string $id, ?string $version = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/story'
        );

        $apiQuery = [];
        if (!is_null($version)) {
            Client::appendQuery($apiQuery, 'version', $version, 'form', true, false);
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
     * Entries and reached goals per day over all versions, in the tenant time
     * zone, from the first entry to the last with every day between, at most the
     * latest 60 days.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function journeysTimeline(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/journeys/journeys/{id}/timeline'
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
     * For the Cockpit's marketing start page „Was steht an?“: running
     * automations and the people inside as a KPI, paused automations that still
     * hold people as something that needs attention, the busiest running
     * automations as ongoing items. Plain strings in the language of `lang` or
     * Accept-Language (de unless en). The `from`/`to` window the start page sends
     * is accepted and has no effect: an automation has no date to plan.
     *
     * @param ?Lang $lang
     * @param ?string $from
     * @param ?string $to
     * @throws RevenexxException
     * @return array
     */
    public function journeysSummary(?Lang $lang = null, ?string $from = null, ?string $to = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/journeys/summary'
        );

        $apiQuery = [];
        if (!is_null($lang)) {
            Client::appendQuery($apiQuery, 'lang', $lang, 'form', true, false);
        }
        if (!is_null($from)) {
            Client::appendQuery($apiQuery, 'from', $from, 'form', true, false);
        }
        if (!is_null($to)) {
            Client::appendQuery($apiQuery, 'to', $to, 'form', true, false);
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
}
