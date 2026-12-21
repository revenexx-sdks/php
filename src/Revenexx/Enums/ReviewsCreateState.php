<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ReviewsCreateState implements JsonSerializable
{
    private static ReviewsCreateState $PENDING;
    private static ReviewsCreateState $PUBLISHED;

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

    public static function PENDING(): ReviewsCreateState
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new ReviewsCreateState('pending');
        }
        return self::$PENDING;
    }
    public static function PUBLISHED(): ReviewsCreateState
    {
        if (!isset(self::$PUBLISHED)) {
            self::$PUBLISHED = new ReviewsCreateState('published');
        }
        return self::$PUBLISHED;
    }
}
