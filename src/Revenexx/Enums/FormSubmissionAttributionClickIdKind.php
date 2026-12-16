<?php

namespace Revenexx\Enums;

use JsonSerializable;

class FormSubmissionAttributionClickIdKind implements JsonSerializable
{
    private static FormSubmissionAttributionClickIdKind $GCLID;
    private static FormSubmissionAttributionClickIdKind $FBCLID;
    private static FormSubmissionAttributionClickIdKind $LIFATID;
    private static FormSubmissionAttributionClickIdKind $MSCLKID;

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

    public static function GCLID(): FormSubmissionAttributionClickIdKind
    {
        if (!isset(self::$GCLID)) {
            self::$GCLID = new FormSubmissionAttributionClickIdKind('gclid');
        }
        return self::$GCLID;
    }
    public static function FBCLID(): FormSubmissionAttributionClickIdKind
    {
        if (!isset(self::$FBCLID)) {
            self::$FBCLID = new FormSubmissionAttributionClickIdKind('fbclid');
        }
        return self::$FBCLID;
    }
    public static function LIFATID(): FormSubmissionAttributionClickIdKind
    {
        if (!isset(self::$LIFATID)) {
            self::$LIFATID = new FormSubmissionAttributionClickIdKind('li_fat_id');
        }
        return self::$LIFATID;
    }
    public static function MSCLKID(): FormSubmissionAttributionClickIdKind
    {
        if (!isset(self::$MSCLKID)) {
            self::$MSCLKID = new FormSubmissionAttributionClickIdKind('msclkid');
        }
        return self::$MSCLKID;
    }
}
