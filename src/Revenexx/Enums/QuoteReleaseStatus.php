<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuoteReleaseStatus implements JsonSerializable
{
    private static QuoteReleaseStatus $REQUESTED;
    private static QuoteReleaseStatus $RELEASED;
    private static QuoteReleaseStatus $DECLINED;
    private static QuoteReleaseStatus $LAPSED;
    private static QuoteReleaseStatus $USED;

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

    public static function REQUESTED(): QuoteReleaseStatus
    {
        if (!isset(self::$REQUESTED)) {
            self::$REQUESTED = new QuoteReleaseStatus('requested');
        }
        return self::$REQUESTED;
    }
    public static function RELEASED(): QuoteReleaseStatus
    {
        if (!isset(self::$RELEASED)) {
            self::$RELEASED = new QuoteReleaseStatus('released');
        }
        return self::$RELEASED;
    }
    public static function DECLINED(): QuoteReleaseStatus
    {
        if (!isset(self::$DECLINED)) {
            self::$DECLINED = new QuoteReleaseStatus('declined');
        }
        return self::$DECLINED;
    }
    public static function LAPSED(): QuoteReleaseStatus
    {
        if (!isset(self::$LAPSED)) {
            self::$LAPSED = new QuoteReleaseStatus('lapsed');
        }
        return self::$LAPSED;
    }
    public static function USED(): QuoteReleaseStatus
    {
        if (!isset(self::$USED)) {
            self::$USED = new QuoteReleaseStatus('used');
        }
        return self::$USED;
    }
}
