<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpTourChangeAudience implements JsonSerializable
{
    private static HelpTourChangeAudience $EVERYONE;
    private static HelpTourChangeAudience $SIGNEDIN;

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

    public static function EVERYONE(): HelpTourChangeAudience
    {
        if (!isset(self::$EVERYONE)) {
            self::$EVERYONE = new HelpTourChangeAudience('everyone');
        }
        return self::$EVERYONE;
    }
    public static function SIGNEDIN(): HelpTourChangeAudience
    {
        if (!isset(self::$SIGNEDIN)) {
            self::$SIGNEDIN = new HelpTourChangeAudience('signed_in');
        }
        return self::$SIGNEDIN;
    }
}
