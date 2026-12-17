<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CatalogAccess implements JsonSerializable
{
    private static CatalogAccess $PUBLIC;
    private static CatalogAccess $SIGNEDIN;
    private static CatalogAccess $GROUPS;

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

    public static function PUBLIC(): CatalogAccess
    {
        if (!isset(self::$PUBLIC)) {
            self::$PUBLIC = new CatalogAccess('public');
        }
        return self::$PUBLIC;
    }
    public static function SIGNEDIN(): CatalogAccess
    {
        if (!isset(self::$SIGNEDIN)) {
            self::$SIGNEDIN = new CatalogAccess('signed_in');
        }
        return self::$SIGNEDIN;
    }
    public static function GROUPS(): CatalogAccess
    {
        if (!isset(self::$GROUPS)) {
            self::$GROUPS = new CatalogAccess('groups');
        }
        return self::$GROUPS;
    }
}
