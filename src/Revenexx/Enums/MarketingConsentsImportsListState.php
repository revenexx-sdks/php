<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MarketingConsentsImportsListState implements JsonSerializable
{
    private static MarketingConsentsImportsListState $RUNNING;
    private static MarketingConsentsImportsListState $COMPLETED;
    private static MarketingConsentsImportsListState $FAILED;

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

    public static function RUNNING(): MarketingConsentsImportsListState
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new MarketingConsentsImportsListState('running');
        }
        return self::$RUNNING;
    }
    public static function COMPLETED(): MarketingConsentsImportsListState
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new MarketingConsentsImportsListState('completed');
        }
        return self::$COMPLETED;
    }
    public static function FAILED(): MarketingConsentsImportsListState
    {
        if (!isset(self::$FAILED)) {
            self::$FAILED = new MarketingConsentsImportsListState('failed');
        }
        return self::$FAILED;
    }
}
