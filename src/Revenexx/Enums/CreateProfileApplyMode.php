<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CreateProfileApplyMode implements JsonSerializable
{
    private static CreateProfileApplyMode $UPSERT;
    private static CreateProfileApplyMode $FULLSYNC;
    private static CreateProfileApplyMode $APPEND;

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

    public static function UPSERT(): CreateProfileApplyMode
    {
        if (!isset(self::$UPSERT)) {
            self::$UPSERT = new CreateProfileApplyMode('upsert');
        }
        return self::$UPSERT;
    }
    public static function FULLSYNC(): CreateProfileApplyMode
    {
        if (!isset(self::$FULLSYNC)) {
            self::$FULLSYNC = new CreateProfileApplyMode('full-sync');
        }
        return self::$FULLSYNC;
    }
    public static function APPEND(): CreateProfileApplyMode
    {
        if (!isset(self::$APPEND)) {
            self::$APPEND = new CreateProfileApplyMode('append');
        }
        return self::$APPEND;
    }
}
