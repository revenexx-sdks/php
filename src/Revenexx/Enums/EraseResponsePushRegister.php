<?php

namespace Revenexx\Enums;

use JsonSerializable;

class EraseResponsePushRegister implements JsonSerializable
{
    private static EraseResponsePushRegister $WITHDRAWN;
    private static EraseResponsePushRegister $PENDING;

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

    public static function WITHDRAWN(): EraseResponsePushRegister
    {
        if (!isset(self::$WITHDRAWN)) {
            self::$WITHDRAWN = new EraseResponsePushRegister('withdrawn');
        }
        return self::$WITHDRAWN;
    }
    public static function PENDING(): EraseResponsePushRegister
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new EraseResponsePushRegister('pending');
        }
        return self::$PENDING;
    }
}
