<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MailingAbStatus implements JsonSerializable
{
    private static MailingAbStatus $OFF;
    private static MailingAbStatus $TESTING;
    private static MailingAbStatus $WAITING;
    private static MailingAbStatus $DECIDED;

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

    public static function OFF(): MailingAbStatus
    {
        if (!isset(self::$OFF)) {
            self::$OFF = new MailingAbStatus('off');
        }
        return self::$OFF;
    }
    public static function TESTING(): MailingAbStatus
    {
        if (!isset(self::$TESTING)) {
            self::$TESTING = new MailingAbStatus('testing');
        }
        return self::$TESTING;
    }
    public static function WAITING(): MailingAbStatus
    {
        if (!isset(self::$WAITING)) {
            self::$WAITING = new MailingAbStatus('waiting');
        }
        return self::$WAITING;
    }
    public static function DECIDED(): MailingAbStatus
    {
        if (!isset(self::$DECIDED)) {
            self::$DECIDED = new MailingAbStatus('decided');
        }
        return self::$DECIDED;
    }
}
