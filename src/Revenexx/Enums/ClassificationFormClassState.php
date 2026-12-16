<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ClassificationFormClassState implements JsonSerializable
{
    private static ClassificationFormClassState $OK;
    private static ClassificationFormClassState $MISSING;
    private static ClassificationFormClassState $UNREACHABLE;
    private static ClassificationFormClassState $ABSENT;
    private static ClassificationFormClassState $NONE;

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

    public static function OK(): ClassificationFormClassState
    {
        if (!isset(self::$OK)) {
            self::$OK = new ClassificationFormClassState('ok');
        }
        return self::$OK;
    }
    public static function MISSING(): ClassificationFormClassState
    {
        if (!isset(self::$MISSING)) {
            self::$MISSING = new ClassificationFormClassState('missing');
        }
        return self::$MISSING;
    }
    public static function UNREACHABLE(): ClassificationFormClassState
    {
        if (!isset(self::$UNREACHABLE)) {
            self::$UNREACHABLE = new ClassificationFormClassState('unreachable');
        }
        return self::$UNREACHABLE;
    }
    public static function ABSENT(): ClassificationFormClassState
    {
        if (!isset(self::$ABSENT)) {
            self::$ABSENT = new ClassificationFormClassState('absent');
        }
        return self::$ABSENT;
    }
    public static function NONE(): ClassificationFormClassState
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new ClassificationFormClassState('none');
        }
        return self::$NONE;
    }
}
