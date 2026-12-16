<?php

namespace Revenexx\Enums;

use JsonSerializable;

class FormAfterSubmitState implements JsonSerializable
{
    private static FormAfterSubmitState $OK;
    private static FormAfterSubmitState $WARNING;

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

    public static function OK(): FormAfterSubmitState
    {
        if (!isset(self::$OK)) {
            self::$OK = new FormAfterSubmitState('ok');
        }
        return self::$OK;
    }
    public static function WARNING(): FormAfterSubmitState
    {
        if (!isset(self::$WARNING)) {
            self::$WARNING = new FormAfterSubmitState('warning');
        }
        return self::$WARNING;
    }
}
