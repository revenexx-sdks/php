<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpArticlesListAudience implements JsonSerializable
{
    private static HelpArticlesListAudience $EVERYONE;
    private static HelpArticlesListAudience $SIGNEDIN;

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

    public static function EVERYONE(): HelpArticlesListAudience
    {
        if (!isset(self::$EVERYONE)) {
            self::$EVERYONE = new HelpArticlesListAudience('everyone');
        }
        return self::$EVERYONE;
    }
    public static function SIGNEDIN(): HelpArticlesListAudience
    {
        if (!isset(self::$SIGNEDIN)) {
            self::$SIGNEDIN = new HelpArticlesListAudience('signed_in');
        }
        return self::$SIGNEDIN;
    }
}
