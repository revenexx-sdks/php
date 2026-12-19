<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpArticleAudience implements JsonSerializable
{
    private static HelpArticleAudience $EVERYONE;
    private static HelpArticleAudience $SIGNEDIN;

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

    public static function EVERYONE(): HelpArticleAudience
    {
        if (!isset(self::$EVERYONE)) {
            self::$EVERYONE = new HelpArticleAudience('everyone');
        }
        return self::$EVERYONE;
    }
    public static function SIGNEDIN(): HelpArticleAudience
    {
        if (!isset(self::$SIGNEDIN)) {
            self::$SIGNEDIN = new HelpArticleAudience('signed_in');
        }
        return self::$SIGNEDIN;
    }
}
