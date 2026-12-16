<?php

namespace Revenexx\Enums;

use JsonSerializable;

class FormKpiKey implements JsonSerializable
{
    private static FormKpiKey $SUBMISSIONS;
    private static FormKpiKey $WITHCONSENT;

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

    public static function SUBMISSIONS(): FormKpiKey
    {
        if (!isset(self::$SUBMISSIONS)) {
            self::$SUBMISSIONS = new FormKpiKey('submissions');
        }
        return self::$SUBMISSIONS;
    }
    public static function WITHCONSENT(): FormKpiKey
    {
        if (!isset(self::$WITHCONSENT)) {
            self::$WITHCONSENT = new FormKpiKey('with_consent');
        }
        return self::$WITHCONSENT;
    }
}
