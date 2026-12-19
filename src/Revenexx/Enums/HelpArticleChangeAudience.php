<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpArticleChangeAudience implements JsonSerializable
{
    private static HelpArticleChangeAudience $EVERYONE;
    private static HelpArticleChangeAudience $SIGNEDIN;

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

    public static function EVERYONE(): HelpArticleChangeAudience
    {
        if (!isset(self::$EVERYONE)) {
            self::$EVERYONE = new HelpArticleChangeAudience('everyone');
        }
        return self::$EVERYONE;
    }
    public static function SIGNEDIN(): HelpArticleChangeAudience
    {
        if (!isset(self::$SIGNEDIN)) {
            self::$SIGNEDIN = new HelpArticleChangeAudience('signed_in');
        }
        return self::$SIGNEDIN;
    }
}
