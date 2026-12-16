<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AcceptResultReleaseStatus implements JsonSerializable
{
    private static AcceptResultReleaseStatus $REQUESTED;
    private static AcceptResultReleaseStatus $RELEASED;
    private static AcceptResultReleaseStatus $DECLINED;
    private static AcceptResultReleaseStatus $LAPSED;
    private static AcceptResultReleaseStatus $USED;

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

    public static function REQUESTED(): AcceptResultReleaseStatus
    {
        if (!isset(self::$REQUESTED)) {
            self::$REQUESTED = new AcceptResultReleaseStatus('requested');
        }
        return self::$REQUESTED;
    }
    public static function RELEASED(): AcceptResultReleaseStatus
    {
        if (!isset(self::$RELEASED)) {
            self::$RELEASED = new AcceptResultReleaseStatus('released');
        }
        return self::$RELEASED;
    }
    public static function DECLINED(): AcceptResultReleaseStatus
    {
        if (!isset(self::$DECLINED)) {
            self::$DECLINED = new AcceptResultReleaseStatus('declined');
        }
        return self::$DECLINED;
    }
    public static function LAPSED(): AcceptResultReleaseStatus
    {
        if (!isset(self::$LAPSED)) {
            self::$LAPSED = new AcceptResultReleaseStatus('lapsed');
        }
        return self::$LAPSED;
    }
    public static function USED(): AcceptResultReleaseStatus
    {
        if (!isset(self::$USED)) {
            self::$USED = new AcceptResultReleaseStatus('used');
        }
        return self::$USED;
    }
}
