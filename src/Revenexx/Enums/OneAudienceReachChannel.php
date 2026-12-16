<?php

namespace Revenexx\Enums;

use JsonSerializable;

class OneAudienceReachChannel implements JsonSerializable
{
    private static OneAudienceReachChannel $EMAIL;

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

    public static function EMAIL(): OneAudienceReachChannel
    {
        if (!isset(self::$EMAIL)) {
            self::$EMAIL = new OneAudienceReachChannel('email');
        }
        return self::$EMAIL;
    }
}
