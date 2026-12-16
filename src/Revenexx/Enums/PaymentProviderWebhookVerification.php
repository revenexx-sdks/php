<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PaymentProviderWebhookVerification implements JsonSerializable
{
    private static PaymentProviderWebhookVerification $PRISM;
    private static PaymentProviderWebhookVerification $STRIPE;
    private static PaymentProviderWebhookVerification $PAYPAL;
    private static PaymentProviderWebhookVerification $REFETCH;
    private static PaymentProviderWebhookVerification $NONE;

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

    public static function PRISM(): PaymentProviderWebhookVerification
    {
        if (!isset(self::$PRISM)) {
            self::$PRISM = new PaymentProviderWebhookVerification('prism');
        }
        return self::$PRISM;
    }
    public static function STRIPE(): PaymentProviderWebhookVerification
    {
        if (!isset(self::$STRIPE)) {
            self::$STRIPE = new PaymentProviderWebhookVerification('stripe');
        }
        return self::$STRIPE;
    }
    public static function PAYPAL(): PaymentProviderWebhookVerification
    {
        if (!isset(self::$PAYPAL)) {
            self::$PAYPAL = new PaymentProviderWebhookVerification('paypal');
        }
        return self::$PAYPAL;
    }
    public static function REFETCH(): PaymentProviderWebhookVerification
    {
        if (!isset(self::$REFETCH)) {
            self::$REFETCH = new PaymentProviderWebhookVerification('refetch');
        }
        return self::$REFETCH;
    }
    public static function NONE(): PaymentProviderWebhookVerification
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new PaymentProviderWebhookVerification('none');
        }
        return self::$NONE;
    }
}
