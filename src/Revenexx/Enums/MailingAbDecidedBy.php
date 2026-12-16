<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MailingAbDecidedBy implements JsonSerializable
{
    private static MailingAbDecidedBy $RULE;
    private static MailingAbDecidedBy $TIE;
    private static MailingAbDecidedBy $MANUAL;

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

    public static function RULE(): MailingAbDecidedBy
    {
        if (!isset(self::$RULE)) {
            self::$RULE = new MailingAbDecidedBy('rule');
        }
        return self::$RULE;
    }
    public static function TIE(): MailingAbDecidedBy
    {
        if (!isset(self::$TIE)) {
            self::$TIE = new MailingAbDecidedBy('tie');
        }
        return self::$TIE;
    }
    public static function MANUAL(): MailingAbDecidedBy
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new MailingAbDecidedBy('manual');
        }
        return self::$MANUAL;
    }
}
