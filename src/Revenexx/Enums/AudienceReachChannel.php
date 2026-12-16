<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AudienceReachChannel implements JsonSerializable
{
    private static AudienceReachChannel $EMAIL;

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

    public static function EMAIL(): AudienceReachChannel
    {
        if (!isset(self::$EMAIL)) {
            self::$EMAIL = new AudienceReachChannel('email');
        }
        return self::$EMAIL;
    }
}
