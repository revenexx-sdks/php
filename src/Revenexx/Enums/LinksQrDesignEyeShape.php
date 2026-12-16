<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksQrDesignEyeShape implements JsonSerializable
{
    private static LinksQrDesignEyeShape $SQUARE;
    private static LinksQrDesignEyeShape $ROUNDED;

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

    public static function SQUARE(): LinksQrDesignEyeShape
    {
        if (!isset(self::$SQUARE)) {
            self::$SQUARE = new LinksQrDesignEyeShape('square');
        }
        return self::$SQUARE;
    }
    public static function ROUNDED(): LinksQrDesignEyeShape
    {
        if (!isset(self::$ROUNDED)) {
            self::$ROUNDED = new LinksQrDesignEyeShape('rounded');
        }
        return self::$ROUNDED;
    }
}
