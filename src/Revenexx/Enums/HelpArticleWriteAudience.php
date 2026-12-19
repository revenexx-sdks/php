<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpArticleWriteAudience implements JsonSerializable
{
    private static HelpArticleWriteAudience $EVERYONE;
    private static HelpArticleWriteAudience $SIGNEDIN;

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

    public static function EVERYONE(): HelpArticleWriteAudience
    {
        if (!isset(self::$EVERYONE)) {
            self::$EVERYONE = new HelpArticleWriteAudience('everyone');
        }
        return self::$EVERYONE;
    }
    public static function SIGNEDIN(): HelpArticleWriteAudience
    {
        if (!isset(self::$SIGNEDIN)) {
            self::$SIGNEDIN = new HelpArticleWriteAudience('signed_in');
        }
        return self::$SIGNEDIN;
    }
}
