<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksHostSettingsCodeAlphabet implements JsonSerializable
{
    private static LinksHostSettingsCodeAlphabet $PRINTSAFE;
    private static LinksHostSettingsCodeAlphabet $ALPHANUMERIC;
    private static LinksHostSettingsCodeAlphabet $DIGITS;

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

    public static function PRINTSAFE(): LinksHostSettingsCodeAlphabet
    {
        if (!isset(self::$PRINTSAFE)) {
            self::$PRINTSAFE = new LinksHostSettingsCodeAlphabet('print_safe');
        }
        return self::$PRINTSAFE;
    }
    public static function ALPHANUMERIC(): LinksHostSettingsCodeAlphabet
    {
        if (!isset(self::$ALPHANUMERIC)) {
            self::$ALPHANUMERIC = new LinksHostSettingsCodeAlphabet('alphanumeric');
        }
        return self::$ALPHANUMERIC;
    }
    public static function DIGITS(): LinksHostSettingsCodeAlphabet
    {
        if (!isset(self::$DIGITS)) {
            self::$DIGITS = new LinksHostSettingsCodeAlphabet('digits');
        }
        return self::$DIGITS;
    }
}
