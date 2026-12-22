<?php

namespace Revenexx\Services;

use Revenexx\RevenexxException;
use Revenexx\Client;
use Revenexx\Service;
use Revenexx\InputFile;
use Revenexx\Enums\LeadSource;

class CustomersLeads extends Service
{
    public function __construct(Client $client)
    {
        parent::__construct($client);
    }

    /**
     * `consent_marketing` on a contact is a mirror of the consent app
     * (revenexx/marketing-consents): true while the person holds at least one
     * confirmed email subscription there. This reads the email subscriptions the
     * consent app changed in the last three hours and sets each person's flag to
     * what the consent app answers now. The hourly schedule
     * `mirror-marketing-consents` runs the same code, and so does each
     * subscription event the platform delivers. A person the consent app does not
     * answer for keeps the flag. Only a change is written.
     *
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersConsentMirrorRun(?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            [],
            [],
            '/v1/customers/consent-mirror/run'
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
     * Names the sales rep who owns the person (`owner_id`, a rep CODE of the
     * sales-reps app) and files a task for that rep on the person's timeline —
     * the Cockpit's "An Vertrieb übergeben". The stage is left alone: accepting
     * the lead is the rep's own step (sql). Publishes `contact.handed_over` on
     * the person's channel with the new and the previous owner and the task. A
     * code the sales-reps app does not know is refused; where that app is not
     * installed, the code is taken as given. A SALES USER needs
     * `revenexx.customers.leads.manage` and reaches only the people of the
     * organizations in their data scope for that key, and the people they own
     * (`owner_id` is their code), with or without a company: any other person is
     * a 404, and nothing is written.
     *
     * @param string $contactId
     * @param string $ownerId
     * @param string|\Revenexx\Omitted|null $actor
     * @param string|\Revenexx\Omitted|null $dueAt
     * @param string|\Revenexx\Omitted|null $note
     * @param string|\Revenexx\Omitted|null $subject
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsHandover(string $contactId, string $ownerId, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $dueAt = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $note = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $subject = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/handover'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        if ($dueAt !== \Revenexx\Omitted::Value) {
            $apiParams['due_at'] = $dueAt;
        }
        if ($note !== \Revenexx\Omitted::Value) {
            $apiParams['note'] = $note;
        }
        $apiParams['owner_id'] = $ownerId;
        if ($subject !== \Revenexx\Omitted::Value) {
            $apiParams['subject'] = $subject;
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
     * Sets the PERSON's lifecycle stage (subscriber, lead, mql, sql, opportunity,
     * customer, or a stage of the tenant's own) and announces it once as
     * `contact.lifecycle_changed` on the person's channel. A repeat of the stage
     * the person already holds changes nothing, announces nothing and answers
     * `changed: false`. A person without a lead source yet takes `lead_source` /
     * `lead_source_ref` from the body; one that has a source keeps it. The
     * journeys step `set_lifecycle_stage`, the Cockpit's Qualifizieren action and
     * a form listener all call this. A SALES USER needs
     * `revenexx.customers.leads.manage` and reaches only the people of the
     * organizations in their data scope for that key, and the people they own
     * (`owner_id` is their code), with or without a company: any other person is
     * a 404, and nothing is written.
     *
     * @param string $contactId
     * @param string $stage
     * @param string|\Revenexx\Omitted|null $actor
     * @param LeadSource|\Revenexx\Omitted|null $leadSource
     * @param string|\Revenexx\Omitted|null $leadSourceRef
     * @param string|\Revenexx\Omitted|null $reason
     * @param ?string $idempotencyKey
     * @throws RevenexxException
     * @return array
     */
    public function customersContactsLifecycle(string $contactId, string $stage, string|\Revenexx\Omitted|null $actor = \Revenexx\Omitted::Value, LeadSource|\Revenexx\Omitted|null $leadSource = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $leadSourceRef = \Revenexx\Omitted::Value, string|\Revenexx\Omitted|null $reason = \Revenexx\Omitted::Value, ?string $idempotencyKey = null): array
    {
        $apiPath = str_replace(
            ['{contact_id}'],
            [\rawurlencode(Client::simpleValue($contactId, false, false))],
            '/v1/customers/contacts/{contact_id}/lifecycle'
        );

        $apiQuery = [];

        $apiParams = [];
        if ($actor !== \Revenexx\Omitted::Value) {
            $apiParams['actor'] = $actor;
        }
        if ($leadSource !== \Revenexx\Omitted::Value) {
            $apiParams['lead_source'] = $leadSource;
        }
        if ($leadSourceRef !== \Revenexx\Omitted::Value) {
            $apiParams['lead_source_ref'] = $leadSourceRef;
        }
        if ($reason !== \Revenexx\Omitted::Value) {
            $apiParams['reason'] = $reason;
        }
        $apiParams['stage'] = $stage;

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
