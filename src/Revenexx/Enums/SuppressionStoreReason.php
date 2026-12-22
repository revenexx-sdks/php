<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SuppressionStoreReason implements JsonSerializable
{
    private static SuppressionStoreReason $HARDBOUNCE;
    private static SuppressionStoreReason $COMPLAINT;
    private static SuppressionStoreReason $UNSUBSCRIBE;
    private static SuppressionStoreReason $MANUAL;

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

    public static function HARDBOUNCE(): SuppressionStoreReason
    {
        if (!isset(self::$HARDBOUNCE)) {
            self::$HARDBOUNCE = new SuppressionStoreReason('hard_bounce');
        }
        return self::$HARDBOUNCE;
    }
    public static function COMPLAINT(): SuppressionStoreReason
    {
        if (!isset(self::$COMPLAINT)) {
            self::$COMPLAINT = new SuppressionStoreReason('complaint');
        }
        return self::$COMPLAINT;
    }
    public static function UNSUBSCRIBE(): SuppressionStoreReason
    {
        if (!isset(self::$UNSUBSCRIBE)) {
            self::$UNSUBSCRIBE = new SuppressionStoreReason('unsubscribe');
        }
        return self::$UNSUBSCRIBE;
    }
    public static function MANUAL(): SuppressionStoreReason
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new SuppressionStoreReason('manual');
        }
        return self::$MANUAL;
    }
}
