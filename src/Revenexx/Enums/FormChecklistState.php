<?php

namespace Revenexx\Enums;

use JsonSerializable;

class FormChecklistState implements JsonSerializable
{
    private static FormChecklistState $OK;
    private static FormChecklistState $WARNING;
    private static FormChecklistState $ERROR;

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

    public static function OK(): FormChecklistState
    {
        if (!isset(self::$OK)) {
            self::$OK = new FormChecklistState('ok');
        }
        return self::$OK;
    }
    public static function WARNING(): FormChecklistState
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new FormChecklistState('warning');
        }
        return self::$WARNING;
    }
    public static function ERROR(): FormChecklistState
    {
        if (!isset(self::$ERROR)) {
            self::$ERROR = new FormChecklistState('error');
        }
        return self::$ERROR;
    }
}
