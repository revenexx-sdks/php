<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OrderVocabularySummaryName implements JsonSerializable
{
    private static OrderVocabularySummaryName $CANCELLATIONKINDS;
    private static OrderVocabularySummaryName $CANCELLATIONSCOPES;
    private static OrderVocabularySummaryName $CHECKOUTSTEPS;
    private static OrderVocabularySummaryName $COMMENTVISIBILITIES;
    private static OrderVocabularySummaryName $COMPAREREASONS;
    private static OrderVocabularySummaryName $DELIVERYSOURCES;
    private static OrderVocabularySummaryName $DELIVERYSTATUSES;
    private static OrderVocabularySummaryName $DISCOUNTAPPLIESTO;
    private static OrderVocabularySummaryName $DISCOUNTEFFECTKINDS;
    private static OrderVocabularySummaryName $DISCOUNTPLACEMENTS;
    private static OrderVocabularySummaryName $DISCOUNTSOURCES;
    private static OrderVocabularySummaryName $DISCOUNTVALUETYPES;
    private static OrderVocabularySummaryName $EVENTNAMES;
    private static OrderVocabularySummaryName $FULFILLMENTSTATUSES;
    private static OrderVocabularySummaryName $ITEMTYPES;
    private static OrderVocabularySummaryName $ORDERCANCELLATIONKINDS;
    private static OrderVocabularySummaryName $PAYMENTSTATUSES;
    private static OrderVocabularySummaryName $REFUNDMODES;
    private static OrderVocabularySummaryName $RETURNREASONTONES;
    private static OrderVocabularySummaryName $RETURNRESOLUTIONS;
    private static OrderVocabularySummaryName $RETURNSTATUSES;
    private static OrderVocabularySummaryName $STATUSES;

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

    public static function CANCELLATIONKINDS(): OrderVocabularySummaryName
    {
        if (!isset(self::$CANCELLATIONKINDS)) {
            self::$CANCELLATIONKINDS = new OrderVocabularySummaryName('cancellation-kinds');
        }
        return self::$CANCELLATIONKINDS;
    }
    public static function CANCELLATIONSCOPES(): OrderVocabularySummaryName
    {
        if (!isset(self::$CANCELLATIONSCOPES)) {
            self::$CANCELLATIONSCOPES = new OrderVocabularySummaryName('cancellation-scopes');
        }
        return self::$CANCELLATIONSCOPES;
    }
    public static function CHECKOUTSTEPS(): OrderVocabularySummaryName
    {
        if (!isset(self::$CHECKOUTSTEPS)) {
            self::$CHECKOUTSTEPS = new OrderVocabularySummaryName('checkout-steps');
        }
        return self::$CHECKOUTSTEPS;
    }
    public static function COMMENTVISIBILITIES(): OrderVocabularySummaryName
    {
        if (!isset(self::$COMMENTVISIBILITIES)) {
            self::$COMMENTVISIBILITIES = new OrderVocabularySummaryName('comment-visibilities');
        }
        return self::$COMMENTVISIBILITIES;
    }
    public static function COMPAREREASONS(): OrderVocabularySummaryName
    {
        if (!isset(self::$COMPAREREASONS)) {
            self::$COMPAREREASONS = new OrderVocabularySummaryName('compare-reasons');
        }
        return self::$COMPAREREASONS;
    }
    public static function DELIVERYSOURCES(): OrderVocabularySummaryName
    {
        if (!isset(self::$DELIVERYSOURCES)) {
            self::$DELIVERYSOURCES = new OrderVocabularySummaryName('delivery-sources');
        }
        return self::$DELIVERYSOURCES;
    }
    public static function DELIVERYSTATUSES(): OrderVocabularySummaryName
    {
        if (!isset(self::$DELIVERYSTATUSES)) {
            self::$DELIVERYSTATUSES = new OrderVocabularySummaryName('delivery-statuses');
        }
        return self::$DELIVERYSTATUSES;
    }
    public static function DISCOUNTAPPLIESTO(): OrderVocabularySummaryName
    {
        if (!isset(self::$DISCOUNTAPPLIESTO)) {
            self::$DISCOUNTAPPLIESTO = new OrderVocabularySummaryName('discount-applies-to');
        }
        return self::$DISCOUNTAPPLIESTO;
    }
    public static function DISCOUNTEFFECTKINDS(): OrderVocabularySummaryName
    {
        if (!isset(self::$DISCOUNTEFFECTKINDS)) {
            self::$DISCOUNTEFFECTKINDS = new OrderVocabularySummaryName('discount-effect-kinds');
        }
        return self::$DISCOUNTEFFECTKINDS;
    }
    public static function DISCOUNTPLACEMENTS(): OrderVocabularySummaryName
    {
        if (!isset(self::$DISCOUNTPLACEMENTS)) {
            self::$DISCOUNTPLACEMENTS = new OrderVocabularySummaryName('discount-placements');
        }
        return self::$DISCOUNTPLACEMENTS;
    }
    public static function DISCOUNTSOURCES(): OrderVocabularySummaryName
    {
        if (!isset(self::$DISCOUNTSOURCES)) {
            self::$DISCOUNTSOURCES = new OrderVocabularySummaryName('discount-sources');
        }
        return self::$DISCOUNTSOURCES;
    }
    public static function DISCOUNTVALUETYPES(): OrderVocabularySummaryName
    {
        if (!isset(self::$DISCOUNTVALUETYPES)) {
            self::$DISCOUNTVALUETYPES = new OrderVocabularySummaryName('discount-value-types');
        }
        return self::$DISCOUNTVALUETYPES;
    }
    public static function EVENTNAMES(): OrderVocabularySummaryName
    {
        if (!isset(self::$EVENTNAMES)) {
            self::$EVENTNAMES = new OrderVocabularySummaryName('event-names');
        }
        return self::$EVENTNAMES;
    }
    public static function FULFILLMENTSTATUSES(): OrderVocabularySummaryName
    {
        if (!isset(self::$FULFILLMENTSTATUSES)) {
            self::$FULFILLMENTSTATUSES = new OrderVocabularySummaryName('fulfillment-statuses');
        }
        return self::$FULFILLMENTSTATUSES;
    }
    public static function ITEMTYPES(): OrderVocabularySummaryName
    {
        if (!isset(self::$ITEMTYPES)) {
            self::$ITEMTYPES = new OrderVocabularySummaryName('item-types');
        }
        return self::$ITEMTYPES;
    }
    public static function ORDERCANCELLATIONKINDS(): OrderVocabularySummaryName
    {
        if (!isset(self::$ORDERCANCELLATIONKINDS)) {
            self::$ORDERCANCELLATIONKINDS = new OrderVocabularySummaryName('order-cancellation-kinds');
        }
        return self::$ORDERCANCELLATIONKINDS;
    }
    public static function PAYMENTSTATUSES(): OrderVocabularySummaryName
    {
        if (!isset(self::$PAYMENTSTATUSES)) {
            self::$PAYMENTSTATUSES = new OrderVocabularySummaryName('payment-statuses');
        }
        return self::$PAYMENTSTATUSES;
    }
    public static function REFUNDMODES(): OrderVocabularySummaryName
    {
        if (!isset(self::$REFUNDMODES)) {
            self::$REFUNDMODES = new OrderVocabularySummaryName('refund-modes');
        }
        return self::$REFUNDMODES;
    }
    public static function RETURNREASONTONES(): OrderVocabularySummaryName
    {
        if (!isset(self::$RETURNREASONTONES)) {
            self::$RETURNREASONTONES = new OrderVocabularySummaryName('return-reason-tones');
        }
        return self::$RETURNREASONTONES;
    }
    public static function RETURNRESOLUTIONS(): OrderVocabularySummaryName
    {
        if (!isset(self::$RETURNRESOLUTIONS)) {
            self::$RETURNRESOLUTIONS = new OrderVocabularySummaryName('return-resolutions');
        }
        return self::$RETURNRESOLUTIONS;
    }
    public static function RETURNSTATUSES(): OrderVocabularySummaryName
    {
        if (!isset(self::$RETURNSTATUSES)) {
            self::$RETURNSTATUSES = new OrderVocabularySummaryName('return-statuses');
        }
        return self::$RETURNSTATUSES;
    }
    public static function STATUSES(): OrderVocabularySummaryName
    {
        if (!isset(self::$STATUSES)) {
            self::$STATUSES = new OrderVocabularySummaryName('statuses');
        }
        return self::$STATUSES;
    }
}
