<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HelpArticlesListStatus implements JsonSerializable
{
    private static HelpArticlesListStatus $DRAFT;
    private static HelpArticlesListStatus $LIVE;
    private static HelpArticlesListStatus $ARCHIVED;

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

    public static function DRAFT(): HelpArticlesListStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new HelpArticlesListStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function LIVE(): HelpArticlesListStatus
    {
        if (!isset(self::$LIVE)) {
            self::$LIVE = new HelpArticlesListStatus('live');
        }
        return self::$LIVE;
    }
    public static function ARCHIVED(): HelpArticlesListStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new HelpArticlesListStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
