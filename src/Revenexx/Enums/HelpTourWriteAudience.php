<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpTourWriteAudience implements JsonSerializable
{
    private static HelpTourWriteAudience $EVERYONE;
    private static HelpTourWriteAudience $SIGNEDIN;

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

    public static function EVERYONE(): HelpTourWriteAudience
    {
        if (!isset(self::$EVERYONE)) {
            self::$EVERYONE = new HelpTourWriteAudience('everyone');
        }
        return self::$EVERYONE;
    }
    public static function SIGNEDIN(): HelpTourWriteAudience
    {
        if (!isset(self::$SIGNEDIN)) {
            self::$SIGNEDIN = new HelpTourWriteAudience('signed_in');
        }
        return self::$SIGNEDIN;
    }
}
