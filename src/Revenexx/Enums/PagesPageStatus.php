<?php

namespace Revenexx\Enums;

use JsonSerializable;

class PagesPageStatus implements JsonSerializable
{
    private static PagesPageStatus $DRAFT;
    private static PagesPageStatus $PUBLISHED;
    private static PagesPageStatus $ARCHIVED;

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

    public static function DRAFT(): PagesPageStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new PagesPageStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function PUBLISHED(): PagesPageStatus
    {
        if (!isset(self::$PUBLISHED)) {
            self::$PUBLISHED = new PagesPageStatus('published');
        }
        return self::$PUBLISHED;
    }
    public static function ARCHIVED(): PagesPageStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new PagesPageStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
