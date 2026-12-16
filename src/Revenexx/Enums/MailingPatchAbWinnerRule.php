<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MailingPatchAbWinnerRule implements JsonSerializable
{
    private static MailingPatchAbWinnerRule $OPENRATE;
    private static MailingPatchAbWinnerRule $CLICKRATE;
    private static MailingPatchAbWinnerRule $REVENUE;
    private static MailingPatchAbWinnerRule $MANUAL;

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

    public static function OPENRATE(): MailingPatchAbWinnerRule
    {
        if (!isset(self::$OPENRATE)) {
            self::$OPENRATE = new MailingPatchAbWinnerRule('open_rate');
        }
        return self::$OPENRATE;
    }
    public static function CLICKRATE(): MailingPatchAbWinnerRule
    {
        if (!isset(self::$CLICKRATE)) {
            self::$CLICKRATE = new MailingPatchAbWinnerRule('click_rate');
        }
        return self::$CLICKRATE;
    }
    public static function REVENUE(): MailingPatchAbWinnerRule
    {
        if (!isset(self::$REVENUE)) {
            self::$REVENUE = new MailingPatchAbWinnerRule('revenue');
        }
        return self::$REVENUE;
    }
    public static function MANUAL(): MailingPatchAbWinnerRule
    {
        if (!isset(self::$MANUAL)) {
            self::$MANUAL = new MailingPatchAbWinnerRule('manual');
        }
        return self::$MANUAL;
    }
}
