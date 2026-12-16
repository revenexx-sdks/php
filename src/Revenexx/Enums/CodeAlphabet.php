<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CodeAlphabet implements JsonSerializable
{
    private static CodeAlphabet $PRINTSAFE;
    private static CodeAlphabet $ALPHANUMERIC;
    private static CodeAlphabet $DIGITS;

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

    public static function PRINTSAFE(): CodeAlphabet
    {
        if (!isset(self::$PRINTSAFE)) {
            self::$PRINTSAFE = new CodeAlphabet('print_safe');
        }
        return self::$PRINTSAFE;
    }
    public static function ALPHANUMERIC(): CodeAlphabet
    {
        if (!isset(self::$ALPHANUMERIC)) {
            self::$ALPHANUMERIC = new CodeAlphabet('alphanumeric');
        }
        return self::$ALPHANUMERIC;
    }
    public static function DIGITS(): CodeAlphabet
    {
        if (!isset(self::$DIGITS)) {
            self::$DIGITS = new CodeAlphabet('digits');
        }
        return self::$DIGITS;
    }
}
