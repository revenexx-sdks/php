<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksQrDesignModuleShape implements JsonSerializable
{
    private static LinksQrDesignModuleShape $SQUARE;
    private static LinksQrDesignModuleShape $ROUNDED;
    private static LinksQrDesignModuleShape $DOTS;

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

    public static function SQUARE(): LinksQrDesignModuleShape
    {
        if (!isset(self::$SQUARE)) {
            self::$SQUARE = new LinksQrDesignModuleShape('square');
        }
        return self::$SQUARE;
    }
    public static function ROUNDED(): LinksQrDesignModuleShape
    {
        if (!isset(self::$ROUNDED)) {
            self::$ROUNDED = new LinksQrDesignModuleShape('rounded');
        }
        return self::$ROUNDED;
    }
    public static function DOTS(): LinksQrDesignModuleShape
    {
        if (!isset(self::$DOTS)) {
            self::$DOTS = new LinksQrDesignModuleShape('dots');
        }
        return self::$DOTS;
    }
}
