<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuoteReleaseDecidedStatus implements JsonSerializable
{
    private static QuoteReleaseDecidedStatus $REQUESTED;
    private static QuoteReleaseDecidedStatus $RELEASED;
    private static QuoteReleaseDecidedStatus $DECLINED;
    private static QuoteReleaseDecidedStatus $LAPSED;
    private static QuoteReleaseDecidedStatus $USED;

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

    public static function REQUESTED(): QuoteReleaseDecidedStatus
    {
        if (!isset(self::$REQUESTED)) {
            self::$REQUESTED = new QuoteReleaseDecidedStatus('requested');
        }
        return self::$REQUESTED;
    }
    public static function RELEASED(): QuoteReleaseDecidedStatus
    {
        if (!isset(self::$RELEASED)) {
            self::$RELEASED = new QuoteReleaseDecidedStatus('released');
        }
        return self::$RELEASED;
    }
    public static function DECLINED(): QuoteReleaseDecidedStatus
    {
        if (!isset(self::$DECLINED)) {
            self::$DECLINED = new QuoteReleaseDecidedStatus('declined');
        }
        return self::$DECLINED;
    }
    public static function LAPSED(): QuoteReleaseDecidedStatus
    {
        if (!isset(self::$LAPSED)) {
            self::$LAPSED = new QuoteReleaseDecidedStatus('lapsed');
        }
        return self::$LAPSED;
    }
    public static function USED(): QuoteReleaseDecidedStatus
    {
        if (!isset(self::$USED)) {
            self::$USED = new QuoteReleaseDecidedStatus('used');
        }
        return self::$USED;
    }
}
