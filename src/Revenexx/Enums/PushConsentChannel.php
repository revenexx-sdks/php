<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PushConsentChannel implements JsonSerializable
{
    private static PushConsentChannel $PUSH;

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

    public static function PUSH(): PushConsentChannel
    {
        if (!isset(self::$PUSH)) {
            self::$PUSH = new PushConsentChannel('push');
        }
        return self::$PUSH;
    }
}
