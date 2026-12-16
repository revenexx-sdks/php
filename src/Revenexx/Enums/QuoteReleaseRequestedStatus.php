<?php

namespace Revenexx\Enums;

use JsonSerializable;

class QuoteReleaseRequestedStatus implements JsonSerializable
{
    private static QuoteReleaseRequestedStatus $REQUESTED;
    private static QuoteReleaseRequestedStatus $RELEASED;
    private static QuoteReleaseRequestedStatus $DECLINED;
    private static QuoteReleaseRequestedStatus $LAPSED;
    private static QuoteReleaseRequestedStatus $USED;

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

    public static function REQUESTED(): QuoteReleaseRequestedStatus
    {
        if (!isset(self::$REQUESTED)) {
            self::$REQUESTED = new QuoteReleaseRequestedStatus('requested');
        }
        return self::$REQUESTED;
    }
    public static function RELEASED(): QuoteReleaseRequestedStatus
    {
        if (!isset(self::$RELEASED)) {
            self::$RELEASED = new QuoteReleaseRequestedStatus('released');
        }
        return self::$RELEASED;
    }
    public static function DECLINED(): QuoteReleaseRequestedStatus
    {
        if (!isset(self::$DECLINED)) {
            self::$DECLINED = new QuoteReleaseRequestedStatus('declined');
        }
        return self::$DECLINED;
    }
    public static function LAPSED(): QuoteReleaseRequestedStatus
    {
        if (!isset(self::$LAPSED)) {
            self::$LAPSED = new QuoteReleaseRequestedStatus('lapsed');
        }
        return self::$LAPSED;
    }
    public static function USED(): QuoteReleaseRequestedStatus
    {
        if (!isset(self::$USED)) {
            self::$USED = new QuoteReleaseRequestedStatus('used');
        }
        return self::$USED;
    }
}
