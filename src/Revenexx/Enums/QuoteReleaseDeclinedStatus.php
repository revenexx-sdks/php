<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuoteReleaseDeclinedStatus implements JsonSerializable
{
    private static QuoteReleaseDeclinedStatus $REQUESTED;
    private static QuoteReleaseDeclinedStatus $RELEASED;
    private static QuoteReleaseDeclinedStatus $DECLINED;
    private static QuoteReleaseDeclinedStatus $LAPSED;
    private static QuoteReleaseDeclinedStatus $USED;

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

    public static function REQUESTED(): QuoteReleaseDeclinedStatus
    {
        if (!isset(self::$REQUESTED)) {
            self::$REQUESTED = new QuoteReleaseDeclinedStatus('requested');
        }
        return self::$REQUESTED;
    }
    public static function RELEASED(): QuoteReleaseDeclinedStatus
    {
        if (!isset(self::$RELEASED)) {
            self::$RELEASED = new QuoteReleaseDeclinedStatus('released');
        }
        return self::$RELEASED;
    }
    public static function DECLINED(): QuoteReleaseDeclinedStatus
    {
        if (!isset(self::$DECLINED)) {
            self::$DECLINED = new QuoteReleaseDeclinedStatus('declined');
        }
        return self::$DECLINED;
    }
    public static function LAPSED(): QuoteReleaseDeclinedStatus
    {
        if (!isset(self::$LAPSED)) {
            self::$LAPSED = new QuoteReleaseDeclinedStatus('lapsed');
        }
        return self::$LAPSED;
    }
    public static function USED(): QuoteReleaseDeclinedStatus
    {
        if (!isset(self::$USED)) {
            self::$USED = new QuoteReleaseDeclinedStatus('used');
        }
        return self::$USED;
    }
}
