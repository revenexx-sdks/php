<?php

namespace Revenexx\Enums;

use JsonSerializable;

class Channel implements JsonSerializable
{
    private static Channel $EMAIL;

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

    public static function EMAIL(): Channel
    {
        if (!isset(self::$EMAIL)) {
            self::$EMAIL = new Channel('email');
        }
        return self::$EMAIL;
    }
}
