<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CustomersVocabulariesGetName implements JsonSerializable
{
    private static CustomersVocabulariesGetName $ADDRESSTYPES;
    private static CustomersVocabulariesGetName $CONTACTEVENTKINDS;
    private static CustomersVocabulariesGetName $CONTACTLIFECYCLESTAGES;
    private static CustomersVocabulariesGetName $CONTACTPOINTKINDS;
    private static CustomersVocabulariesGetName $CONTACTSTATUSES;
    private static CustomersVocabulariesGetName $CREDITLIMITMODES;
    private static CustomersVocabulariesGetName $CUSTOMERGROUPS;
    private static CustomersVocabulariesGetName $LEADSOURCES;
    private static CustomersVocabulariesGetName $LEGALFORMS;
    private static CustomersVocabulariesGetName $LIFECYCLESTAGES;
    private static CustomersVocabulariesGetName $LOCALES;
    private static CustomersVocabulariesGetName $ORDERAPPROVALMODES;
    private static CustomersVocabulariesGetName $ORGANIZATIONSTATUSES;
    private static CustomersVocabulariesGetName $PAYMENTTERMS;
    private static CustomersVocabulariesGetName $PERMISSIONS;
    private static CustomersVocabulariesGetName $REGISTRATIONSTATUSES;
    private static CustomersVocabulariesGetName $ROLES;
    private static CustomersVocabulariesGetName $RULEMATCHES;
    private static CustomersVocabulariesGetName $SEGMENTMEMBERTYPES;
    private static CustomersVocabulariesGetName $SEGMENTSOURCES;
    private static CustomersVocabulariesGetName $SHIPPINGADVICE;
    private static CustomersVocabulariesGetName $SHOPACCESS;

    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public function __toString(): string
    {
        return (string) $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public static function ADDRESSTYPES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$ADDRESSTYPES)) {
            self::$ADDRESSTYPES = new CustomersVocabulariesGetName('address-types');
        }
        return self::$ADDRESSTYPES;
    }
    public static function CONTACTEVENTKINDS(): CustomersVocabulariesGetName
    {
        if (!isset(self::$CONTACTEVENTKINDS)) {
            self::$CONTACTEVENTKINDS = new CustomersVocabulariesGetName('contact-event-kinds');
        }
        return self::$CONTACTEVENTKINDS;
    }
    public static function CONTACTLIFECYCLESTAGES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$CONTACTLIFECYCLESTAGES)) {
            self::$CONTACTLIFECYCLESTAGES = new CustomersVocabulariesGetName('contact-lifecycle-stages');
        }
        return self::$CONTACTLIFECYCLESTAGES;
    }
    public static function CONTACTPOINTKINDS(): CustomersVocabulariesGetName
    {
        if (!isset(self::$CONTACTPOINTKINDS)) {
            self::$CONTACTPOINTKINDS = new CustomersVocabulariesGetName('contact-point-kinds');
        }
        return self::$CONTACTPOINTKINDS;
    }
    public static function CONTACTSTATUSES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$CONTACTSTATUSES)) {
            self::$CONTACTSTATUSES = new CustomersVocabulariesGetName('contact-statuses');
        }
        return self::$CONTACTSTATUSES;
    }
    public static function CREDITLIMITMODES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$CREDITLIMITMODES)) {
            self::$CREDITLIMITMODES = new CustomersVocabulariesGetName('credit-limit-modes');
        }
        return self::$CREDITLIMITMODES;
    }
    public static function CUSTOMERGROUPS(): CustomersVocabulariesGetName
    {
        if (!isset(self::$CUSTOMERGROUPS)) {
            self::$CUSTOMERGROUPS = new CustomersVocabulariesGetName('customer-groups');
        }
        return self::$CUSTOMERGROUPS;
    }
    public static function LEADSOURCES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$LEADSOURCES)) {
            self::$LEADSOURCES = new CustomersVocabulariesGetName('lead-sources');
        }
        return self::$LEADSOURCES;
    }
    public static function LEGALFORMS(): CustomersVocabulariesGetName
    {
        if (!isset(self::$LEGALFORMS)) {
            self::$LEGALFORMS = new CustomersVocabulariesGetName('legal-forms');
        }
        return self::$LEGALFORMS;
    }
    public static function LIFECYCLESTAGES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$LIFECYCLESTAGES)) {
            self::$LIFECYCLESTAGES = new CustomersVocabulariesGetName('lifecycle-stages');
        }
        return self::$LIFECYCLESTAGES;
    }
    public static function LOCALES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$LOCALES)) {
            self::$LOCALES = new CustomersVocabulariesGetName('locales');
        }
        return self::$LOCALES;
    }
    public static function ORDERAPPROVALMODES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$ORDERAPPROVALMODES)) {
            self::$ORDERAPPROVALMODES = new CustomersVocabulariesGetName('order-approval-modes');
        }
        return self::$ORDERAPPROVALMODES;
    }
    public static function ORGANIZATIONSTATUSES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$ORGANIZATIONSTATUSES)) {
            self::$ORGANIZATIONSTATUSES = new CustomersVocabulariesGetName('organization-statuses');
        }
        return self::$ORGANIZATIONSTATUSES;
    }
    public static function PAYMENTTERMS(): CustomersVocabulariesGetName
    {
        if (!isset(self::$PAYMENTTERMS)) {
            self::$PAYMENTTERMS = new CustomersVocabulariesGetName('payment-terms');
        }
        return self::$PAYMENTTERMS;
    }
    public static function PERMISSIONS(): CustomersVocabulariesGetName
    {
        if (!isset(self::$PERMISSIONS)) {
            self::$PERMISSIONS = new CustomersVocabulariesGetName('permissions');
        }
        return self::$PERMISSIONS;
    }
    public static function REGISTRATIONSTATUSES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$REGISTRATIONSTATUSES)) {
            self::$REGISTRATIONSTATUSES = new CustomersVocabulariesGetName('registration-statuses');
        }
        return self::$REGISTRATIONSTATUSES;
    }
    public static function ROLES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$ROLES)) {
            self::$ROLES = new CustomersVocabulariesGetName('roles');
        }
        return self::$ROLES;
    }
    public static function RULEMATCHES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$RULEMATCHES)) {
            self::$RULEMATCHES = new CustomersVocabulariesGetName('rule-matches');
        }
        return self::$RULEMATCHES;
    }
    public static function SEGMENTMEMBERTYPES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$SEGMENTMEMBERTYPES)) {
            self::$SEGMENTMEMBERTYPES = new CustomersVocabulariesGetName('segment-member-types');
        }
        return self::$SEGMENTMEMBERTYPES;
    }
    public static function SEGMENTSOURCES(): CustomersVocabulariesGetName
    {
        if (!isset(self::$SEGMENTSOURCES)) {
            self::$SEGMENTSOURCES = new CustomersVocabulariesGetName('segment-sources');
        }
        return self::$SEGMENTSOURCES;
    }
    public static function SHIPPINGADVICE(): CustomersVocabulariesGetName
    {
        if (!isset(self::$SHIPPINGADVICE)) {
            self::$SHIPPINGADVICE = new CustomersVocabulariesGetName('shipping-advice');
        }
        return self::$SHIPPINGADVICE;
    }
    public static function SHOPACCESS(): CustomersVocabulariesGetName
    {
        if (!isset(self::$SHOPACCESS)) {
            self::$SHOPACCESS = new CustomersVocabulariesGetName('shop-access');
        }
        return self::$SHOPACCESS;
    }
}
