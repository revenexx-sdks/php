<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MailingAbWinnerRule implements JsonSerializable
{
    private static MailingAbWinnerRule $OPENRATE;
    private static MailingAbWinnerRule $CLICKRATE;
    private static MailingAbWinnerRule $REVENUE;
    private static MailingAbWinnerRule $MANUAL;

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

    public static function OPENRATE(): MailingAbWinnerRule
    {
        if (!isset(self::$OPENRATE)) {
            self::$OPENRATE = new MailingAbWinnerRule('open_rate');
        }
        return self::$OPENRATE;
    }
    public static function CLICKRATE(): MailingAbWinnerRule
    {
        if (!isset(self::$CLICKRATE)) {
            self::$CLICKRATE = new MailingAbWinnerRule('click_rate');
        }
        return self::$CLICKRATE;
    }
    public static function REVENUE(): MailingAbWinnerRule
    {
        if (!isset(self::$REVENUE)) {
            self::$REVENUE = new MailingAbWinnerRule('revenue');
        }
        return self::$REVENUE;
    }
    public static function MANUAL(): MailingAbWinnerRule
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new MailingAbWinnerRule('manual');
        }
        return self::$MANUAL;
    }
}
