<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CreateImportMode implements JsonSerializable
{
    private static CreateImportMode $UPSERT;
    private static CreateImportMode $FULLSYNC;
    private static CreateImportMode $APPEND;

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

    public static function UPSERT(): CreateImportMode
    {
        if (!isset(self::$UPSERT)) {
            self::$UPSERT = new CreateImportMode('upsert');
        }
        return self::$UPSERT;
    }
    public static function FULLSYNC(): CreateImportMode
    {
        if (!isset(self::$FULLSYNC)) {
            self::$FULLSYNC = new CreateImportMode('full-sync');
        }
        return self::$FULLSYNC;
    }
    public static function APPEND(): CreateImportMode
    {
        if (!isset(self::$APPEND)) {
            self::$APPEND = new CreateImportMode('append');
        }
        return self::$APPEND;
    }
}
