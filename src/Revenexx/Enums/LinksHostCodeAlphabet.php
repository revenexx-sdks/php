<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksHostCodeAlphabet implements JsonSerializable
{
    private static LinksHostCodeAlphabet $PRINTSAFE;
    private static LinksHostCodeAlphabet $ALPHANUMERIC;
    private static LinksHostCodeAlphabet $DIGITS;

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

    public static function PRINTSAFE(): LinksHostCodeAlphabet
    {
        if (!isset(self::$PRINTSAFE)) {
            self::$PRINTSAFE = new LinksHostCodeAlphabet('print_safe');
        }
        return self::$PRINTSAFE;
    }
    public static function ALPHANUMERIC(): LinksHostCodeAlphabet
    {
        if (!isset(self::$ALPHANUMERIC)) {
            self::$ALPHANUMERIC = new LinksHostCodeAlphabet('alphanumeric');
        }
        return self::$ALPHANUMERIC;
    }
    public static function DIGITS(): LinksHostCodeAlphabet
    {
        if (!isset(self::$DIGITS)) {
            self::$DIGITS = new LinksHostCodeAlphabet('digits');
        }
        return self::$DIGITS;
    }
}
