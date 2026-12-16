<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\PromotionsBatchesCreateStatus;

class PromotionsVouchers extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * The unit a mailing is accounted for by. "How many of the spring codes have
     * been used" is a question about a batch, not about fifty thousand rows.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $promotionId
     * @param ?string $name
     * @param ?string $pattern
     * @param ?string $alphabet
     * @param ?string $requested
     * @param ?string $createdCount
     * @param ?string $redeemedCount
     * @param ?string $status
     * @param ?string $requestRef
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $promotionId = null, ?string $name = null, ?string $pattern = null, ?string $alphabet = null, ?string $requested = null, ?string $createdCount = null, ?string $redeemedCount = null, ?string $status = null, ?string $requestRef = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/batches'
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
        if (!is_null($promotionId)) {
            Client::appendQuery($apiQuery, 'promotion_id', $promotionId, 'form', true, false);
        }
        if (!is_null($name)) {
            Client::appendQuery($apiQuery, 'name', $name, 'form', true, false);
        }
        if (!is_null($pattern)) {
            Client::appendQuery($apiQuery, 'pattern', $pattern, 'form', true, false);
        }
        if (!is_null($alphabet)) {
            Client::appendQuery($apiQuery, 'alphabet', $alphabet, 'form', true, false);
        }
        if (!is_null($requested)) {
            Client::appendQuery($apiQuery, 'requested', $requested, 'form', true, false);
        }
        if (!is_null($createdCount)) {
            Client::appendQuery($apiQuery, 'created_count', $createdCount, 'form', true, false);
        }
        if (!is_null($redeemedCount)) {
            Client::appendQuery($apiQuery, 'redeemed_count', $redeemedCount, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($requestRef)) {
            Client::appendQuery($apiQuery, 'request_ref', $requestRef, 'form', true, false);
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
     * @param string $name
     * @param string $promotionId
     * @param ?string $alphabet
     * @param ?mixed $metadata
     * @param ?string $pattern
     * @param ?string $requestRef
     * @param ?int $requested
     * @param ?PromotionsBatchesCreateStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesCreate(string $name, string $promotionId, ?string $alphabet = null, mixed $metadata = null, ?string $pattern = null, ?string $requestRef = null, ?int $requested = null, ?PromotionsBatchesCreateStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/batches'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['alphabet'] = $alphabet;

        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['name'] = $name;
        $apiParams['pattern'] = $pattern;
        $apiParams['promotion_id'] = $promotionId;
        $apiParams['request_ref'] = $requestRef;

        if (!is_null($requested)) {
            $apiParams['requested'] = $requested;
        }

        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/batches/{id}'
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
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/batches/{id}'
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
     * @param string $id
     * @param ?string $alphabet
     * @param ?mixed $metadata
     * @param ?string $name
     * @param ?string $pattern
     * @param ?string $promotionId
     * @param ?string $requestRef
     * @param ?int $requested
     * @param ?PromotionsBatchesCreateStatus $status
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesUpdate(string $id, ?string $alphabet = null, mixed $metadata = null, ?string $name = null, ?string $pattern = null, ?string $promotionId = null, ?string $requestRef = null, ?int $requested = null, ?PromotionsBatchesCreateStatus $status = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/batches/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['alphabet'] = $alphabet;

        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }

        if (!is_null($name)) {
            $apiParams['name'] = $name;
        }
        $apiParams['pattern'] = $pattern;

        if (!is_null($promotionId)) {
            $apiParams['promotion_id'] = $promotionId;
        }
        $apiParams['request_ref'] = $requestRef;

        if (!is_null($requested)) {
            $apiParams['requested'] = $requested;
        }

        if (!is_null($status)) {
            $apiParams['status'] = $status;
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
     * Switching a batch off reaches every code it generated, which is the point
     * of generating them as a batch: the batch and each of its active codes
     * become `disabled`. Redemptions already committed stay; new ones are
     * refused. Answers the batch with `disabled_codes`.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesDisable(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/batches/{id}/disable'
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
     * The codes are only useful once they are out of this system and in a mailing
     * tool, so a batch that cannot leave was made for nobody.
     *
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesExport(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/batches/{id}/export'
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
     * The same codes as the GET, as a file the Cockpit downloads as it is:
     * `filename`, `content_type` (`text/csv`) and `content`, one code per line
     * with its status, its limit, its uses and its end date.
     *
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesExportFile(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/batches/{id}/export'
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
     * Fifty thousand codes from one pattern, in one call, accounted for as one
     * batch. The alphabet omits the characters people confuse reading a code off
     * paper. A request carrying a reference makes no second batch when it is
     * retried — a retry that doubled a mailing is discovered when the codes are
     * in the post.
     *
     * @param string $id
     * @param int $count
     * @param ?string $alphabet
     * @param ?string $pattern
     * @param ?string $requestRef
     * @param ?int $usageLimit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesGenerate(string $id, int $count, ?string $alphabet = null, ?string $pattern = null, ?string $requestRef = null, ?int $usageLimit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/batches/{id}/generate'
        );

        $apiQuery = [];

        $apiParams = [];

        if (!is_null($alphabet)) {
            $apiParams['alphabet'] = $alphabet;
        }
        $apiParams['count'] = $count;

        if (!is_null($pattern)) {
            $apiParams['pattern'] = $pattern;
        }

        if (!is_null($requestRef)) {
            $apiParams['request_ref'] = $requestRef;
        }

        if (!is_null($usageLimit)) {
            $apiParams['usage_limit'] = $usageLimit;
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
     * A personalised mailing needs one code per recipient, issued to them alone.
     * Generating them separately would turn one campaign into ten thousand calls.
     *
     * @param string $id
     * @param array $recipients
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesGenerateFor(string $id, array $recipients, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/batches/{id}/generate-for'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['recipients'] = $recipients;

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
     * A migrated shop has codes already printed on cards, and a code the new
     * system rewrote is a card in somebody wallet that no longer works. Every
     * collision is named rather than silently skipped — an import that quietly
     * dropped duplicates leaves a merchant believing they issued codes they did
     * not.
     *
     * @param string $id
     * @param array $codes
     * @param ?int $usageLimit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsBatchesImport(string $id, array $codes, ?int $usageLimit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/batches/{id}/import'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['codes'] = $codes;

        if (!is_null($usageLimit)) {
            $apiParams['usage_limit'] = $usageLimit;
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
     * A code held FOR a buyer without being given to them — which is what a
     * shop handing a limited code to the first hundred who ask actually needs. An
     * expired reservation stops counting when the code is next looked at.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $voucherId
     * @param ?string $contactId
     * @param ?string $organizationId
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVoucherReservationsList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $voucherId = null, ?string $contactId = null, ?string $organizationId = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/voucher-reservations'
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
        if (!is_null($voucherId)) {
            Client::appendQuery($apiQuery, 'voucher_id', $voucherId, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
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
     * @param string $voucherId
     * @param ?string $contactId
     * @param ?string $expiresAt
     * @param ?string $organizationId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVoucherReservationsCreate(string $voucherId, ?string $contactId = null, ?string $expiresAt = null, ?string $organizationId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/voucher-reservations'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;
        $apiParams['expires_at'] = $expiresAt;
        $apiParams['organization_id'] = $organizationId;
        $apiParams['voucher_id'] = $voucherId;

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
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVoucherReservationsDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/voucher-reservations/{id}'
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
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVoucherReservationsGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/voucher-reservations/{id}'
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
     * @param string $id
     * @param ?string $contactId
     * @param ?string $expiresAt
     * @param ?string $organizationId
     * @param ?string $voucherId
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVoucherReservationsUpdate(string $id, ?string $contactId = null, ?string $expiresAt = null, ?string $organizationId = null, ?string $voucherId = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/voucher-reservations/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['contact_id'] = $contactId;
        $apiParams['expires_at'] = $expiresAt;
        $apiParams['organization_id'] = $organizationId;

        if (!is_null($voucherId)) {
            $apiParams['voucher_id'] = $voucherId;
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
     * The codes buyers type. A voucher belongs to exactly one promotion and
     * carries four independent limits — how often it may be redeemed, an amount
     * spent down rather than used up, the buyer it was issued to, and its own
     * validity window.
     *
     * @param ?int $limit
     * @param ?int $offset
     * @param ?string $order
     * @param ?string $id
     * @param ?string $promotionId
     * @param ?string $batchId
     * @param ?string $code
     * @param ?string $codeKey
     * @param ?string $status
     * @param ?string $usageLimit
     * @param ?string $usageCount
     * @param ?string $currency
     * @param ?string $contactId
     * @param ?string $organizationId
     * @param ?string $reservationRequired
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVouchersList(?int $limit = null, ?int $offset = null, ?string $order = null, ?string $id = null, ?string $promotionId = null, ?string $batchId = null, ?string $code = null, ?string $codeKey = null, ?string $status = null, ?string $usageLimit = null, ?string $usageCount = null, ?string $currency = null, ?string $contactId = null, ?string $organizationId = null, ?string $reservationRequired = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/vouchers'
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
        if (!is_null($promotionId)) {
            Client::appendQuery($apiQuery, 'promotion_id', $promotionId, 'form', true, false);
        }
        if (!is_null($batchId)) {
            Client::appendQuery($apiQuery, 'batch_id', $batchId, 'form', true, false);
        }
        if (!is_null($code)) {
            Client::appendQuery($apiQuery, 'code', $code, 'form', true, false);
        }
        if (!is_null($codeKey)) {
            Client::appendQuery($apiQuery, 'code_key', $codeKey, 'form', true, false);
        }
        if (!is_null($status)) {
            Client::appendQuery($apiQuery, 'status', $status, 'form', true, false);
        }
        if (!is_null($usageLimit)) {
            Client::appendQuery($apiQuery, 'usage_limit', $usageLimit, 'form', true, false);
        }
        if (!is_null($usageCount)) {
            Client::appendQuery($apiQuery, 'usage_count', $usageCount, 'form', true, false);
        }
        if (!is_null($currency)) {
            Client::appendQuery($apiQuery, 'currency', $currency, 'form', true, false);
        }
        if (!is_null($contactId)) {
            Client::appendQuery($apiQuery, 'contact_id', $contactId, 'form', true, false);
        }
        if (!is_null($organizationId)) {
            Client::appendQuery($apiQuery, 'organization_id', $organizationId, 'form', true, false);
        }
        if (!is_null($reservationRequired)) {
            Client::appendQuery($apiQuery, 'reservation_required', $reservationRequired, 'form', true, false);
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
     * @param string $code
     * @param string $promotionId
     * @param ?string $batchId
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?string $endsAt
     * @param ?mixed $metadata
     * @param ?string $organizationId
     * @param ?int $reservationLimit
     * @param ?bool $reservationRequired
     * @param ?float $residualValue
     * @param ?string $startsAt
     * @param ?PromotionsBatchesCreateStatus $status
     * @param ?int $usageLimit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVouchersCreate(string $code, string $promotionId, ?string $batchId = null, ?string $contactId = null, ?string $currency = null, ?string $endsAt = null, mixed $metadata = null, ?string $organizationId = null, ?int $reservationLimit = null, ?bool $reservationRequired = null, ?float $residualValue = null, ?string $startsAt = null, ?PromotionsBatchesCreateStatus $status = null, ?int $usageLimit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/promotions/vouchers'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['batch_id'] = $batchId;
        $apiParams['code'] = $code;
        $apiParams['contact_id'] = $contactId;
        $apiParams['currency'] = $currency;
        $apiParams['ends_at'] = $endsAt;

        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['organization_id'] = $organizationId;
        $apiParams['promotion_id'] = $promotionId;
        $apiParams['reservation_limit'] = $reservationLimit;

        if (!is_null($reservationRequired)) {
            $apiParams['reservation_required'] = $reservationRequired;
        }
        $apiParams['residual_value'] = $residualValue;
        $apiParams['starts_at'] = $startsAt;

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }

        if (!is_null($usageLimit)) {
            $apiParams['usage_limit'] = $usageLimit;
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
     * @param string $id
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVouchersDelete(string $id, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/vouchers/{id}'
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
     * @param string $id
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVouchersGet(string $id): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/vouchers/{id}'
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
     * @param string $id
     * @param ?string $batchId
     * @param ?string $code
     * @param ?string $contactId
     * @param ?string $currency
     * @param ?string $endsAt
     * @param ?mixed $metadata
     * @param ?string $organizationId
     * @param ?string $promotionId
     * @param ?int $reservationLimit
     * @param ?bool $reservationRequired
     * @param ?float $residualValue
     * @param ?string $startsAt
     * @param ?PromotionsBatchesCreateStatus $status
     * @param ?int $usageLimit
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function promotionsVouchersUpdate(string $id, ?string $batchId = null, ?string $code = null, ?string $contactId = null, ?string $currency = null, ?string $endsAt = null, mixed $metadata = null, ?string $organizationId = null, ?string $promotionId = null, ?int $reservationLimit = null, ?bool $reservationRequired = null, ?float $residualValue = null, ?string $startsAt = null, ?PromotionsBatchesCreateStatus $status = null, ?int $usageLimit = null, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{id}'],
            [\rawurlencode(Client::simpleValue($id, false, false))],
            '/v1/promotions/vouchers/{id}'
        );

        $apiQuery = [];

        $apiParams = [];
        $apiParams['batch_id'] = $batchId;

        if (!is_null($code)) {
            $apiParams['code'] = $code;
        }
        $apiParams['contact_id'] = $contactId;
        $apiParams['currency'] = $currency;
        $apiParams['ends_at'] = $endsAt;

        if (!is_null($metadata)) {
            $apiParams['metadata'] = $metadata;
        }
        $apiParams['organization_id'] = $organizationId;

        if (!is_null($promotionId)) {
            $apiParams['promotion_id'] = $promotionId;
        }
        $apiParams['reservation_limit'] = $reservationLimit;

        if (!is_null($reservationRequired)) {
            $apiParams['reservation_required'] = $reservationRequired;
        }
        $apiParams['residual_value'] = $residualValue;
        $apiParams['starts_at'] = $startsAt;

        if (!is_null($status)) {
            $apiParams['status'] = $status;
        }

        if (!is_null($usageLimit)) {
            $apiParams['usage_limit'] = $usageLimit;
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
