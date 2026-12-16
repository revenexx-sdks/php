<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ReviewsReviewRequestState implements JsonSerializable
{
    private static ReviewsReviewRequestState $ISSUED;
    private static ReviewsReviewRequestState $USED;
    private static ReviewsReviewRequestState $EXPIRED;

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

    public static function ISSUED(): ReviewsReviewRequestState
    {
        if (!isset(self::$ISSUED)) {
            self::$ISSUED = new ReviewsReviewRequestState('issued');
        }
        return self::$ISSUED;
    }
    public static function USED(): ReviewsReviewRequestState
    {
        if (!isset(self::$USED)) {
            self::$USED = new ReviewsReviewRequestState('used');
        }
        return self::$USED;
    }
    public static function EXPIRED(): ReviewsReviewRequestState
    {
        if (!isset(self::$EXPIRED)) {
            self::$EXPIRED = new ReviewsReviewRequestState('expired');
        }
        return self::$EXPIRED;
    }
}
