<?php

namespace Revenexx\Enums;

use JsonSerializable;

class InboxEntryPriority implements JsonSerializable
{
    private static InboxEntryPriority $NORMAL;
    private static InboxEntryPriority $HIGH;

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

    public static function NORMAL(): InboxEntryPriority
    {
        if (!isset(self::$NORMAL)) {
            self::$NORMAL = new InboxEntryPriority('normal');
        }
        return self::$NORMAL;
    }
    public static function HIGH(): InboxEntryPriority
    {
        if (!isset(self::$HIGH)) {
            self::$HIGH = new InboxEntryPriority('high');
        }
        return self::$HIGH;
    }
}
