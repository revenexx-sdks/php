<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinkStatus implements JsonSerializable
{
    private static LinkStatus $ACTIVE;
    private static LinkStatus $PAUSED;
    private static LinkStatus $DISABLED;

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

    public static function ACTIVE(): LinkStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new LinkStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function PAUSED(): LinkStatus
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new LinkStatus('paused');
        }
        return self::$PAUSED;
    }
    public static function DISABLED(): LinkStatus
    {
        if (!isset(self::$DISABLED)) {
            self::$DISABLED = new LinkStatus('disabled');
        }
        return self::$DISABLED;
    }
}
