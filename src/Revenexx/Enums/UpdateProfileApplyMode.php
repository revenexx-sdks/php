<?php

namespace Revenexx\Enums;

use JsonSerializable;

class UpdateProfileApplyMode implements JsonSerializable
{
    private static UpdateProfileApplyMode $UPSERT;
    private static UpdateProfileApplyMode $FULLSYNC;
    private static UpdateProfileApplyMode $APPEND;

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

    public static function UPSERT(): UpdateProfileApplyMode
    {
        if (!isset(self::$UPSERT)) {
            self::$UPSERT = new UpdateProfileApplyMode('upsert');
        }
        return self::$UPSERT;
    }
    public static function FULLSYNC(): UpdateProfileApplyMode
    {
        if (!isset(self::$FULLSYNC)) {
            self::$FULLSYNC = new UpdateProfileApplyMode('full-sync');
        }
        return self::$FULLSYNC;
    }
    public static function APPEND(): UpdateProfileApplyMode
    {
        if (!isset(self::$APPEND)) {
            self::$APPEND = new UpdateProfileApplyMode('append');
        }
        return self::$APPEND;
    }
}
