<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PaymentProviderCheckWebhookVerification implements JsonSerializable
{
    private static PaymentProviderCheckWebhookVerification $PRISM;
    private static PaymentProviderCheckWebhookVerification $STRIPE;
    private static PaymentProviderCheckWebhookVerification $PAYPAL;
    private static PaymentProviderCheckWebhookVerification $REFETCH;
    private static PaymentProviderCheckWebhookVerification $NONE;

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

    public static function PRISM(): PaymentProviderCheckWebhookVerification
    {
        if (!isset(self::$PRISM)) {
            self::$PRISM = new PaymentProviderCheckWebhookVerification('prism');
        }
        return self::$PRISM;
    }
    public static function STRIPE(): PaymentProviderCheckWebhookVerification
    {
        if (!isset(self::$STRIPE)) {
            self::$STRIPE = new PaymentProviderCheckWebhookVerification('stripe');
        }
        return self::$STRIPE;
    }
    public static function PAYPAL(): PaymentProviderCheckWebhookVerification
    {
        if (!isset(self::$PAYPAL)) {
            self::$PAYPAL = new PaymentProviderCheckWebhookVerification('paypal');
        }
        return self::$PAYPAL;
    }
    public static function REFETCH(): PaymentProviderCheckWebhookVerification
    {
        if (!isset(self::$REFETCH)) {
            self::$REFETCH = new PaymentProviderCheckWebhookVerification('refetch');
        }
        return self::$REFETCH;
    }
    public static function NONE(): PaymentProviderCheckWebhookVerification
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new PaymentProviderCheckWebhookVerification('none');
        }
        return self::$NONE;
    }
}
