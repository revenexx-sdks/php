<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinkInputStatus implements JsonSerializable
{
    private static LinkInputStatus $ACTIVE;
    private static LinkInputStatus $PAUSED;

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

    public static function ACTIVE(): LinkInputStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new LinkInputStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function PAUSED(): LinkInputStatus
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new LinkInputStatus('paused');
        }
        return self::$PAUSED;
    }
}
