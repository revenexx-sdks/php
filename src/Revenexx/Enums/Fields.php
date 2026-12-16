<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Fields implements JsonSerializable
{
    private static Fields $SUMMARY;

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

    public static function SUMMARY(): Fields
    {
        if (!isset(self::$SUMMARY)) {
            self::$SUMMARY = new Fields('summary');
        }
        return self::$SUMMARY;
    }
}
