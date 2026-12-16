<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ReviewsProductsGetSort implements JsonSerializable
{
    private static ReviewsProductsGetSort $NEWEST;
    private static ReviewsProductsGetSort $OLDEST;
    private static ReviewsProductsGetSort $RATINGDESC;
    private static ReviewsProductsGetSort $RATINGASC;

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

    public static function NEWEST(): ReviewsProductsGetSort
    {
        if (!isset(self::$NEWEST)) {
            self::$NEWEST = new ReviewsProductsGetSort('newest');
        }
        return self::$NEWEST;
    }
    public static function OLDEST(): ReviewsProductsGetSort
    {
        if (!isset(self::$OLDEST)) {
            self::$OLDEST = new ReviewsProductsGetSort('oldest');
        }
        return self::$OLDEST;
    }
    public static function RATINGDESC(): ReviewsProductsGetSort
    {
        if (!isset(self::$RATINGDESC)) {
            self::$RATINGDESC = new ReviewsProductsGetSort('rating_desc');
        }
        return self::$RATINGDESC;
    }
    public static function RATINGASC(): ReviewsProductsGetSort
    {
        if (!isset(self::$RATINGASC)) {
            self::$RATINGASC = new ReviewsProductsGetSort('rating_asc');
        }
        return self::$RATINGASC;
    }
}
