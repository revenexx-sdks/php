<?php

namespace Revenexx\Enums;

use JsonSerializable;

class FormAfterSubmitHintKey implements JsonSerializable
{
    private static FormAfterSubmitHintKey $AUDIENCES;
    private static FormAfterSubmitHintKey $JOURNEYS;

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

    public static function AUDIENCES(): FormAfterSubmitHintKey
    {
        if (!isset(self::$AUDIENCES)) {
            self::$AUDIENCES = new FormAfterSubmitHintKey('audiences');
        }
        return self::$AUDIENCES;
    }
    public static function JOURNEYS(): FormAfterSubmitHintKey
    {
        if (!isset(self::$JOURNEYS)) {
            self::$JOURNEYS = new FormAfterSubmitHintKey('journeys');
        }
        return self::$JOURNEYS;
    }
}
