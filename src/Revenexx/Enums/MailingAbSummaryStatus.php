<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MailingAbSummaryStatus implements JsonSerializable
{
    private static MailingAbSummaryStatus $OFF;
    private static MailingAbSummaryStatus $TESTING;
    private static MailingAbSummaryStatus $WAITING;
    private static MailingAbSummaryStatus $DECIDED;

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

    public static function OFF(): MailingAbSummaryStatus
    {
        if (!isset(self::$OFF)) {
            self::$OFF = new MailingAbSummaryStatus('off');
        }
        return self::$OFF;
    }
    public static function TESTING(): MailingAbSummaryStatus
    {
        if (!isset(self::$TESTING)) {
            self::$TESTING = new MailingAbSummaryStatus('testing');
        }
        return self::$TESTING;
    }
    public static function WAITING(): MailingAbSummaryStatus
    {
        if (!isset(self::$WAITING)) {
            self::$WAITING = new MailingAbSummaryStatus('waiting');
        }
        return self::$WAITING;
    }
    public static function DECIDED(): MailingAbSummaryStatus
    {
        if (!isset(self::$DECIDED)) {
            self::$DECIDED = new MailingAbSummaryStatus('decided');
        }
        return self::$DECIDED;
    }
}
