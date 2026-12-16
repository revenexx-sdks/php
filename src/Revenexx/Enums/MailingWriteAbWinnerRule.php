<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MailingWriteAbWinnerRule implements JsonSerializable
{
    private static MailingWriteAbWinnerRule $OPENRATE;
    private static MailingWriteAbWinnerRule $CLICKRATE;
    private static MailingWriteAbWinnerRule $REVENUE;
    private static MailingWriteAbWinnerRule $MANUAL;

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

    public static function OPENRATE(): MailingWriteAbWinnerRule
    {
        if (!isset(self::$OPENRATE)) {
            self::$OPENRATE = new MailingWriteAbWinnerRule('open_rate');
        }
        return self::$OPENRATE;
    }
    public static function CLICKRATE(): MailingWriteAbWinnerRule
    {
        if (!isset(self::$CLICKRATE)) {
            self::$CLICKRATE = new MailingWriteAbWinnerRule('click_rate');
        }
        return self::$CLICKRATE;
    }
    public static function REVENUE(): MailingWriteAbWinnerRule
    {
        if (!isset(self::$REVENUE)) {
            self::$REVENUE = new MailingWriteAbWinnerRule('revenue');
        }
        return self::$REVENUE;
    }
    public static function MANUAL(): MailingWriteAbWinnerRule
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new MailingWriteAbWinnerRule('manual');
        }
        return self::$MANUAL;
    }
}
