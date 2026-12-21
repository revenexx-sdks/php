<?php

namespace Revenexx\Enums;

use JsonSerializable;

class DocumentsListSource implements JsonSerializable
{
    private static DocumentsListSource $STORAGE;
    private static DocumentsListSource $EXTERNAL;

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

    public static function STORAGE(): DocumentsListSource
    {
        if (!isset(self::$STORAGE)) {
            self::$STORAGE = new DocumentsListSource('storage');
        }
        return self::$STORAGE;
    }
    public static function EXTERNAL(): DocumentsListSource
    {
        if (!isset(self::$EXTERNAL)) {
            self::$EXTERNAL = new DocumentsListSource('external');
        }
        return self::$EXTERNAL;
    }
}
