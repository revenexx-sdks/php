<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpAudience implements JsonSerializable
{
    private static HelpAudience $EVERYONE;
    private static HelpAudience $SIGNEDIN;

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

    public static function EVERYONE(): HelpAudience
    {
        if (!isset(self::$EVERYONE)) {
            self::$EVERYONE = new HelpAudience('everyone');
        }
        return self::$EVERYONE;
    }
    public static function SIGNEDIN(): HelpAudience
    {
        if (!isset(self::$SIGNEDIN)) {
            self::$SIGNEDIN = new HelpAudience('signed_in');
        }
        return self::$SIGNEDIN;
    }
}
