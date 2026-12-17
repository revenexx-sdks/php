<?php

namespace Revenexx\Enums;

use JsonSerializable;

class InboxEntryType implements JsonSerializable
{
    private static InboxEntryType $EVENT;
    private static InboxEntryType $ANNOUNCEMENT;
    private static InboxEntryType $MESSAGE;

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

    public static function EVENT(): InboxEntryType
    {
        if (!isset(self::$EVENT)) {
            self::$EVENT = new InboxEntryType('event');
        }
        return self::$EVENT;
    }
    public static function ANNOUNCEMENT(): InboxEntryType
    {
        if (!isset(self::$ANNOUNCEMENT)) {
            self::$ANNOUNCEMENT = new InboxEntryType('announcement');
        }
        return self::$ANNOUNCEMENT;
    }
    public static function MESSAGE(): InboxEntryType
    {
        if (!isset(self::$MESSAGE)) {
            self::$MESSAGE = new InboxEntryType('message');
        }
        return self::$MESSAGE;
    }
}
