<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MessageWritePriority implements JsonSerializable
{
    private static MessageWritePriority $NORMAL;
    private static MessageWritePriority $HIGH;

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

    public static function NORMAL(): MessageWritePriority
    {
        if (!isset(self::$NORMAL)) {
            self::$NORMAL = new MessageWritePriority('normal');
        }
        return self::$NORMAL;
    }
    public static function HIGH(): MessageWritePriority
    {
        if (!isset(self::$HIGH)) {
            self::$HIGH = new MessageWritePriority('high');
        }
        return self::$HIGH;
    }
}
