<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\Trashed;
use Revenexx\Enums\MailingWriteAbWinnerRule;
use Revenexx\Enums\MailingWriteStarter;
use Revenexx\Enums\MailingWriteTimezoneMode;
use Revenexx\Enums\MailingPatchAbWinnerRule;
use Revenexx\Enums\MailingPatchStarter;
use Revenexx\Enums\MailingPatchTimezoneMode;
use Revenexx\Enums\MailingPreviewRequestDevice;
use Revenexx\Enums\MailingScheduleRequestTimezoneMode;

class Mailings extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * Every mailing of this tenant. Filter
     * `?folder=drafts|scheduled|sent|archived` for the four views,
     * `?campaign_ref=` for the mailings a campaign claimed, `?state=` for one
     * state. `?sent_from=`/`?sent_to=` keep the mailings whose send started in a
     * period, `?scheduled_from=`/`?scheduled_to=` those planned for one; a date
     * alone is the whole day (UTC), and a period holding more than 150 mailings
     * is refused with `period_too_wide`.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?Trashed $trashed
     * @param ?string $id
     * @param ?string $state
     * @param ?string $folder
     * @param ?string $campaignRef
     * @param ?string $audienceId
     * @param ?string $subscriptionType
     * @param ?string $templateKey
     * @param ?string $starter
     * @param ?string $timezoneMode
     * @param ?string $duplicatedFromId
     * @param ?string $abStatus
     * @param ?string $sentFrom
     * @param ?string $sentTo
     * @param ?string $scheduledFrom
     * @param ?string $scheduledTo
     * @throws RevenexxException
     * @return array
     */
    public function mailingsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?Trashed $trashed = null, ?string $id = null, ?string $state = null, ?string $folder = null, ?string $campaignRef = null, ?string $audienceId = null, ?string $subscriptionType = null, ?string $templateKey = null, ?string $starter = null, ?string $timezoneMode = null, ?string $duplicatedFromId = null, ?string $abStatus = null, ?string $sentFrom = null, ?string $sentTo = null, ?string $scheduledFrom = null, ?string $scheduledTo = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/mailings'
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
        if (!is_null($id)) {
            Client::appendQuery($apiQuery, 'id', $id, 'form', true, false);
        }
        if (!is_null($state)) {
            Client::appendQuery($apiQuery, 'state', $state, 'form', true, false);
        }
        if (!is_null($folder)) {
            Client::appendQuery($apiQuery, 'folder', $folder, 'form', true, false);
        }
        if (!is_null($campaignRef)) {
            Client::appendQuery($apiQuery, 'campaign_ref', $campaignRef, 'form', true, false);
        }
        if (!is_null($audienceId)) {
            Client::appendQuery($apiQuery, 'audience_id', $audienceId, 'form', true, false);
        }
        if (!is_null($subscriptionType)) {
            Client::appendQuery($apiQuery, 'subscription_type', $subscriptionType, 'form', true, false);
        }
        if (!is_null($templateKey)) {
            Client::appendQuery($apiQuery, 'template_key', $templateKey, 'form', true, false);
        }
        if (!is_null($starter)) {
            Client::appendQuery($apiQuery, 'starter', $starter, 'form', true, false);
        }
        if (!is_null($timezoneMode)) {
            Client::appendQuery($apiQuery, 'timezone_mode', $timezoneMode, 'form', true, false);
        }
        if (!is_null($duplicatedFromId)) {
            Client::appendQuery($apiQuery, 'duplicated_from_id', $duplicatedFromId, 'form', true, false);
        }
        if (!is_null($abStatus)) {
            Client::appendQuery($apiQuery, 'ab_status', $abStatus, 'form', true, false);
        }
        if (!is_null($sentFrom)) {
            Client::appendQuery($apiQuery, 'sent_from', $sentFrom, 'form', true, false);
        }
        if (!is_null($sentTo)) {
            Client::appendQuery($apiQuery, 'sent_to', $sentTo, 'form', true, false);
        }
        if (!is_null($scheduledFrom)) {
            Client::appendQuery($apiQuery, 'scheduled_from', $scheduledFrom, 'form', true, false);
        }
        if (!is_null($scheduledTo)) {
            Client::appendQuery($apiQuery, 'scheduled_to', $scheduledTo, 'form', true, false);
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
     * A new draft. The sender and its name default to the market settings when
     * not given.
     *
     * @param string $name
     * @param ?int $abTestShare
     * @param ?int $abWaitHours
     * @param ?MailingWriteAbWinnerRule $abWinnerRule
     * @param string|\Revenexx\Omitted|null $audienceId
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param ?string $currency
     * @param array|\Revenexx\Omitted|null $excludeAudienceIds
     * @param ?bool $graymail
     * @param int|\Revenexx\Omitted|null $graymailSends
     * @param ?mixed $metadata
     * @param string|\Revenexx\Omitted|null $previewText
     * @param string|\Revenexx\Omitted|null $replyTo
     * @param string|\Revenexx\Omitted|null $sendAt
     * @param string|\Revenexx\Omitted|null $sender
     * @param string|\Revenexx\Omitted|null $senderName
     * @param ?MailingWriteStarter $starter
     * @param string|\Revenexx\Omitted|null $subject
     * @param string|\Revenexx\Omitted|null $subscriptionType
     * @param string|\Revenexx\Omitted|null $templateKey
     * @param ?MailingWriteTimezoneMode $timezoneMode
     * @param string|\Revenexx\Omitted|null $voucherBatchId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsCreate(string $name, ?int $abTestShare = null, ?int $abWaitHours = null, ?MailingWriteAbWinnerRule $abWinnerRule = null, string|\Revenexx\Omitted|null $audienceId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, ?string $currency = null, array|\Revenexx\Omitted|null $excludeAudienceIds = \Revenexx\Omitted::Value, ?bool $graymail = null, int|\Revenexx\Omitted|null $graymailSends = \Revenexx\Omitted::Value, mixed $metadata = null, string|\Revenexx\Omitted|null $previewText = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $replyTo = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sendAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sender = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $senderName = \Revenexx\Omitted::Value, ?MailingWriteStarter $starter = null, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subscriptionType = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $templateKey = \Revenexx\Omitted::Value, ?MailingWriteTimezoneMode $timezoneMode = null, string|\Revenexx\Omitted|null $voucherBatchId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/mailings'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($abTestShare)) {
            $apiParams['ab_test_share'] = $abTestShare;
        }
        if (!is_null($abWaitHours)) {
            $apiParams['ab_wait_hours'] = $abWaitHours;
        }
        if (!is_null($abWinnerRule)) {
            $apiParams['ab_winner_rule'] = $abWinnerRule;
        }
        if ($audienceId !== \Revenexx\Omitted::Value) {
            $apiParams['audience_id'] = $audienceId;
        }
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($excludeAudienceIds !== \Revenexx\Omitted::Value) {
            $apiParams['exclude_audience_ids'] = $excludeAudienceIds;
        }
        if (!is_null($graymail)) {
            $apiParams['graymail'] = $graymail;
        }
        if ($graymailSends !== \Revenexx\Omitted::Value) {
            $apiParams['graymail_sends'] = $graymailSends;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        if ($previewText !== \Revenexx\Omitted::Value) {
            $apiParams['preview_text'] = $previewText;
        }
        if ($replyTo !== \Revenexx\Omitted::Value) {
            $apiParams['reply_to'] = $replyTo;
        }
        if ($sendAt !== \Revenexx\Omitted::Value) {
            $apiParams['send_at'] = $sendAt;
        }
        if ($sender !== \Revenexx\Omitted::Value) {
            $apiParams['sender'] = $sender;
        }
        if ($senderName !== \Revenexx\Omitted::Value) {
            $apiParams['sender_name'] = $senderName;
        }
        if (!is_null($starter)) {
            $apiParams['starter'] = $starter;
        }
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
        }
        if ($subscriptionType !== \Revenexx\Omitted::Value) {
            $apiParams['subscription_type'] = $subscriptionType;
        }
        if ($templateKey !== \Revenexx\Omitted::Value) {
            $apiParams['template_key'] = $templateKey;
        }
        if (!is_null($timezoneMode)) {
            $apiParams['timezone_mode'] = $timezoneMode;
        }
        if ($voucherBatchId !== \Revenexx\Omitted::Value) {
            $apiParams['voucher_batch_id'] = $voucherBatchId;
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
     * Every mailing in the trash is deleted for good on its own terms. One that
     * something still blocks stays in the trash and is named with its reason, so
     * a partial success says exactly what remained. Not for a storefront contact.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsEmptyTrash(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/mailings/trash/empty'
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
     * What the nightly purge does, callable by hand: every mailing in the trash
     * for longer than the tenant trash retention (90 days unless the tenant set
     * another) is deleted for good through the same rules as a second delete. A
     * blocked one stays and carries its reason. When the retention cannot be
     * read, nothing is deleted. Also the cron schedule.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsPurge(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/mailings/mailings/trash/purge'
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
     * The first DELETE moves the mailing into the trash: it stays, with
     * everything hanging off it, and counts nowhere until it is restored. Only a
     * mailing nobody received goes into the trash; a scheduled, sending or sent
     * one is refused (`trash_blocked`, blocker `mailing_sent`) — cancel or
     * archive it instead. A DELETE on a mailing already in the trash deletes it
     * for good — refused while something still needs it, and not for a
     * storefront contact.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}'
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
     * Returns one mailing with its content, audience, send time, `state`,
     * `folder` and recipient counts. A mailing in the trash is returned too, with
     * `deleted_at` set. An unknown id answers 404.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}'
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
     * A draft (or a cancelled or failed mailing nobody received) changes freely.
     * In every other state only `name`, `campaign_ref` and `metadata` change —
     * the campaigns app claims a mailing in any state.
     *
     * @param string $id
     * @param ?int $abTestShare
     * @param ?int $abWaitHours
     * @param ?MailingPatchAbWinnerRule $abWinnerRule
     * @param string|\Revenexx\Omitted|null $audienceId
     * @param string|\Revenexx\Omitted|null $campaignRef
     * @param ?string $currency
     * @param array|\Revenexx\Omitted|null $excludeAudienceIds
     * @param ?bool $graymail
     * @param int|\Revenexx\Omitted|null $graymailSends
     * @param ?mixed $metadata
     * @param ?string $name
     * @param string|\Revenexx\Omitted|null $previewText
     * @param string|\Revenexx\Omitted|null $replyTo
     * @param string|\Revenexx\Omitted|null $sendAt
     * @param string|\Revenexx\Omitted|null $sender
     * @param string|\Revenexx\Omitted|null $senderName
     * @param ?MailingPatchStarter $starter
     * @param string|\Revenexx\Omitted|null $subject
     * @param string|\Revenexx\Omitted|null $subscriptionType
     * @param string|\Revenexx\Omitted|null $templateKey
     * @param ?MailingPatchTimezoneMode $timezoneMode
     * @param string|\Revenexx\Omitted|null $voucherBatchId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsUpdate(string $id, ?int $abTestShare = null, ?int $abWaitHours = null, ?MailingPatchAbWinnerRule $abWinnerRule = null, string|\Revenexx\Omitted|null $audienceId = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $campaignRef = \Revenexx\Omitted::Value, ?string $currency = null, array|\Revenexx\Omitted|null $excludeAudienceIds = \Revenexx\Omitted::Value, ?bool $graymail = null, int|\Revenexx\Omitted|null $graymailSends = \Revenexx\Omitted::Value, mixed $metadata = null, ?string $name = null, string|\Revenexx\Omitted|null $previewText = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $replyTo = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sendAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $sender = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $senderName = \Revenexx\Omitted::Value, ?MailingPatchStarter $starter = null, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subscriptionType = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $templateKey = \Revenexx\Omitted::Value, ?MailingPatchTimezoneMode $timezoneMode = null, string|\Revenexx\Omitted|null $voucherBatchId = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($abTestShare)) {
            $apiParams['ab_test_share'] = $abTestShare;
        }
        if (!is_null($abWaitHours)) {
            $apiParams['ab_wait_hours'] = $abWaitHours;
        }
        if (!is_null($abWinnerRule)) {
            $apiParams['ab_winner_rule'] = $abWinnerRule;
        }
        if ($audienceId !== \Revenexx\Omitted::Value) {
            $apiParams['audience_id'] = $audienceId;
        }
        if ($campaignRef !== \Revenexx\Omitted::Value) {
            $apiParams['campaign_ref'] = $campaignRef;
        }
        if (!is_null($currency)) {
            $apiParams['currency'] = $currency;
        }
        if ($excludeAudienceIds !== \Revenexx\Omitted::Value) {
            $apiParams['exclude_audience_ids'] = $excludeAudienceIds;
        }
        if (!is_null($graymail)) {
            $apiParams['graymail'] = $graymail;
        }
        if ($graymailSends !== \Revenexx\Omitted::Value) {
            $apiParams['graymail_sends'] = $graymailSends;
        }
        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        if ($previewText !== \Revenexx\Omitted::Value) {
            $apiParams['preview_text'] = $previewText;
        }
        if ($replyTo !== \Revenexx\Omitted::Value) {
            $apiParams['reply_to'] = $replyTo;
        }
        if ($sendAt !== \Revenexx\Omitted::Value) {
            $apiParams['send_at'] = $sendAt;
        }
        if ($sender !== \Revenexx\Omitted::Value) {
            $apiParams['sender'] = $sender;
        }
        if ($senderName !== \Revenexx\Omitted::Value) {
            $apiParams['sender_name'] = $senderName;
        }
        if (!is_null($starter)) {
            $apiParams['starter'] = $starter;
        }
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
        }
        if ($subscriptionType !== \Revenexx\Omitted::Value) {
            $apiParams['subscription_type'] = $subscriptionType;
        }
        if ($templateKey !== \Revenexx\Omitted::Value) {
            $apiParams['template_key'] = $templateKey;
        }
        if (!is_null($timezoneMode)) {
            $apiParams['timezone_mode'] = $timezoneMode;
        }
        if ($voucherBatchId !== \Revenexx\Omitted::Value) {
            $apiParams['voucher_batch_id'] = $voucherBatchId;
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
     * The counts under the test-group slider: every variant at the given share
     * (two when the mailing has none yet), how many contacts the test group and
     * the rest reach, as one sentence and as two parts. Reads only; the share is
     * saved on the mailing.
     *
     * @param string $id
     * @param ?int $share
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAbSplit(string $id, ?int $share = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/ab-split'
        );

        $apiQuery = [];
        if (!is_null($share)) {
            Client::appendQuery($apiQuery, 'share', $share, 'form', true, false);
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
     * The rule as one sentence with how many contacts each variant and the rest
     * reach, the split of test group and rest, the variants side by side with
     * click rate, orders and revenue so far, and whether the difference can still
     * be chance. Worded in the caller language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsAbTest(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/ab-test'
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
     * Moves a mailing to the `archived` folder; its `state` stays as it is.
     * Archiving an archived mailing answers with it unchanged. A scheduled or
     * sending mailing is refused with 409 `mailing_active` (cancel it first), and
     * one in the trash with 409 `in_trash`.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsArchive(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/archive'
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
     * Nothing more is handed to the sequencer. Recipients already handed over
     * keep their mail.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsCancel(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/cancel'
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
     * Every item with ok, severity (error or warning), state (ok, warning or
     * error), its label and the problem as a sentence in the caller language
     * (Accept-Language; German unless English is asked for), and where to put it
     * right (action: route and label); errors first, then warnings: subject,
     * preview text, sender, audience, subscription type, marketing template,
     * footer address, unsubscribe link, links, image descriptions, voucher batch
     * (only when there is something to check), send time (a warning while none is
     * set), and the A/B variants when the mailing has any. `ready` is true when
     * no error stands; `summary` counts what is done and open.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsChecklist(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/checklist'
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
     * Any mailing, sent ones included. The copy keeps content, audience and
     * settings, and drops the send time and the campaign.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsDuplicate(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/duplicate'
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
     * Sender name and address (the mailing's own or the default of the settings),
     * subject and preview text as a mail client shows them before the mail is
     * opened, and what is still missing.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsInbox(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/inbox'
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
     * Products priced for the market named, the footer of that market, a sample
     * voucher code. No code is drawn and nothing is sent.
     *
     * @param string $id
     * @param ?string $contactId
     * @param ?MailingPreviewRequestDevice $device
     * @param ?string $email
     * @param ?string $firstName
     * @param ?string $lastName
     * @param ?string $locale
     * @param ?string $market
     * @param ?string $variantId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsPreview(string $id, ?string $contactId = null, ?MailingPreviewRequestDevice $device = null, ?string $email = null, ?string $firstName = null, ?string $lastName = null, ?string $locale = null, ?string $market = null, ?string $variantId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/preview'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($contactId)) {
            $apiParams['contact_id'] = $contactId;
        }
        if (!is_null($device)) {
            $apiParams['device'] = $device;
        }
        if (!is_null($email)) {
            $apiParams['email'] = $email;
        }
        if (!is_null($firstName)) {
            $apiParams['first_name'] = $firstName;
        }
        if (!is_null($lastName)) {
            $apiParams['last_name'] = $lastName;
        }
        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }
        if (!is_null($variantId)) {
            $apiParams['variant_id'] = $variantId;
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
     * The audience member and eligible counts, the excluded audiences, and at
     * most how many addresses graymail protection would hold back. `bars` carries
     * the same counts as rows of label and value, worded in the caller language.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function mailingsReach(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/reach'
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
     * Clears the trash marks on the mailing. Its parts were never touched, so
     * they come back with it, in the state it was in. The same right as deleting.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsRestore(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/restore'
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
     * Runs the checklist and refuses while an error stands. `send_at` empty or
     * `now` sends at once (the first chunk is prepared in this call); a time
     * sends then, in the shop or recipient time zone.
     *
     * @param string $id
     * @param string|\Revenexx\Omitted|null $sendAt
     * @param ?bool $start
     * @param ?MailingScheduleRequestTimezoneMode $timezoneMode
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsSchedule(string $id, string|\Revenexx\Omitted|null $sendAt = \Revenexx\Omitted::Value, ?bool $start = null, ?MailingScheduleRequestTimezoneMode $timezoneMode = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/schedule'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($sendAt !== \Revenexx\Omitted::Value) {
            $apiParams['send_at'] = $sendAt;
        }
        if (!is_null($start)) {
            $apiParams['start'] = $start;
        }
        if (!is_null($timezoneMode)) {
            $apiParams['timezone_mode'] = $timezoneMode;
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
     * At most ten addresses, from the request or the test recipients setting.
     * Marked as a test, with a sample voucher code; counts in no figure.
     *
     * @param string $id
     * @param ?string $locale
     * @param ?string $market
     * @param ?array $recipients
     * @param ?string $variantId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsTest(string $id, ?string $locale = null, ?string $market = null, ?array $recipients = null, ?string $variantId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/test'
        );

        $apiQuery = [];

        $apiParams = [];
        if (!is_null($locale)) {
            $apiParams['locale'] = $locale;
        }
        if (!is_null($market)) {
            $apiParams['market'] = $market;
        }
        if (!is_null($recipients)) {
            $apiParams['recipients'] = $recipients;
        }
        if (!is_null($variantId)) {
            $apiParams['variant_id'] = $variantId;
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
     * Takes a mailing out of the archive and puts it back into the folder that
     * fits its `state`. A mailing that is not archived is answered unchanged. One
     * in the trash is refused with 409 `in_trash`.
     *
     * @param string $id
     * @param array $data
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function mailingsUnarchive(string $id, array $data, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/mailings/mailings/{id}/unarchive'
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
}
