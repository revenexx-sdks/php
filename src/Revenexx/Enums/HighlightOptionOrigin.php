<?php

namespace Revenexx\Enums;

use JsonSerializable;

class HighlightOptionOrigin implements JsonSerializable
{
    private static HighlightOptionOrigin $FAMILY;
    private static HighlightOptionOrigin $PRODUCT;
    private static HighlightOptionOrigin $CHOSEN;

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

    public static function FAMILY(): HighlightOptionOrigin
    {
        if (!isset(self::$FAMILY)) {
            self::$FAMILY = new HighlightOptionOrigin('family');
        }
        return self::$FAMILY;
    }
    public static function PRODUCT(): HighlightOptionOrigin
    {
        if (!isset(self::$PRODUCT)) {
            self::$PRODUCT = new HighlightOptionOrigin('product');
        }
        return self::$PRODUCT;
    }
    public static function CHOSEN(): HighlightOptionOrigin
    {
        if (!isset(self::$CHOSEN)) {
            self::$CHOSEN = new HighlightOptionOrigin('chosen');
        }
        return self::$CHOSEN;
    }
}
