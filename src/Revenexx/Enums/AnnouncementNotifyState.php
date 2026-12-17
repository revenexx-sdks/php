<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AnnouncementNotifyState implements JsonSerializable
{
    private static AnnouncementNotifyState $NONE;
    private static AnnouncementNotifyState $PENDING;
    private static AnnouncementNotifyState $DONE;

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

    public static function NONE(): AnnouncementNotifyState
    {
        if (!isset(self::$NONE)) {
            self::$NONE = new AnnouncementNotifyState('none');
        }
        return self::$NONE;
    }
    public static function PENDING(): AnnouncementNotifyState
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new AnnouncementNotifyState('pending');
        }
        return self::$PENDING;
    }
    public static function DONE(): AnnouncementNotifyState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new AnnouncementNotifyState('done');
        }
        return self::$DONE;
    }
}
