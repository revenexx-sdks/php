<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderCheckoutNoteCode implements JsonSerializable
{
    private static OrderCheckoutNoteCode $CHARGESINCOMPLETE;
    private static OrderCheckoutNoteCode $PROMOTIONNOTICE;
    private static OrderCheckoutNoteCode $FREEARTICLEMISSING;
    private static OrderCheckoutNoteCode $SHIPPINGONREQUEST;
    private static OrderCheckoutNoteCode $QUOTEWITHOUTSHIPPING;
    private static OrderCheckoutNoteCode $ORDEREDBEFORE;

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

    public static function CHARGESINCOMPLETE(): OrderCheckoutNoteCode
    {
        if (!isset(self::$CHARGESINCOMPLETE)) {
            self::$CHARGESINCOMPLETE = new OrderCheckoutNoteCode('charges_incomplete');
        }
        return self::$CHARGESINCOMPLETE;
    }
    public static function PROMOTIONNOTICE(): OrderCheckoutNoteCode
    {
        if (!isset(self::$PROMOTIONNOTICE)) {
            self::$PROMOTIONNOTICE = new OrderCheckoutNoteCode('promotion_notice');
        }
        return self::$PROMOTIONNOTICE;
    }
    public static function FREEARTICLEMISSING(): OrderCheckoutNoteCode
    {
        if (!isset(self::$FREEARTICLEMISSING)) {
            self::$FREEARTICLEMISSING = new OrderCheckoutNoteCode('free_article_missing');
        }
        return self::$FREEARTICLEMISSING;
    }
    public static function SHIPPINGONREQUEST(): OrderCheckoutNoteCode
    {
        if (!isset(self::$SHIPPINGONREQUEST)) {
            self::$SHIPPINGONREQUEST = new OrderCheckoutNoteCode('shipping_on_request');
        }
        return self::$SHIPPINGONREQUEST;
    }
    public static function QUOTEWITHOUTSHIPPING(): OrderCheckoutNoteCode
    {
        if (!isset(self::$QUOTEWITHOUTSHIPPING)) {
            self::$QUOTEWITHOUTSHIPPING = new OrderCheckoutNoteCode('quote_without_shipping');
        }
        return self::$QUOTEWITHOUTSHIPPING;
    }
    public static function ORDEREDBEFORE(): OrderCheckoutNoteCode
    {
        if (!isset(self::$ORDEREDBEFORE)) {
            self::$ORDEREDBEFORE = new OrderCheckoutNoteCode('ordered_before');
        }
        return self::$ORDEREDBEFORE;
    }
}
