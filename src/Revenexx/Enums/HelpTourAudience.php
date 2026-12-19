<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpTourAudience implements JsonSerializable
{
    private static HelpTourAudience $EVERYONE;
    private static HelpTourAudience $SIGNEDIN;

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

    public static function EVERYONE(): HelpTourAudience
    {
        if (!isset(self::$EVERYONE)) {
            self::$EVERYONE = new HelpTourAudience('everyone');
        }
        return self::$EVERYONE;
    }
    public static function SIGNEDIN(): HelpTourAudience
    {
        if (!isset(self::$SIGNEDIN)) {
            self::$SIGNEDIN = new HelpTourAudience('signed_in');
        }
        return self::$SIGNEDIN;
    }
}
