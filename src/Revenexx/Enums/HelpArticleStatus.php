<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpArticleStatus implements JsonSerializable
{
    private static HelpArticleStatus $DRAFT;
    private static HelpArticleStatus $LIVE;
    private static HelpArticleStatus $ARCHIVED;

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

    public static function DRAFT(): HelpArticleStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new HelpArticleStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function LIVE(): HelpArticleStatus
    {
        if (!isset(self::$LIVE)) {
            self::$LIVE = new HelpArticleStatus('live');
        }
        return self::$LIVE;
    }
    public static function ARCHIVED(): HelpArticleStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new HelpArticleStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
