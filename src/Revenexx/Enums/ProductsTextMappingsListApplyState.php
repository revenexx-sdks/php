<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ProductsTextMappingsListApplyState implements JsonSerializable
{
    private static ProductsTextMappingsListApplyState $PENDING;
    private static ProductsTextMappingsListApplyState $RUNNING;
    private static ProductsTextMappingsListApplyState $DONE;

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

    public static function PENDING(): ProductsTextMappingsListApplyState
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new ProductsTextMappingsListApplyState('pending');
        }
        return self::$PENDING;
    }
    public static function RUNNING(): ProductsTextMappingsListApplyState
    {
        if (!isset(self::$RUNNING)) {
            self::$RUNNING = new ProductsTextMappingsListApplyState('running');
        }
        return self::$RUNNING;
    }
    public static function DONE(): ProductsTextMappingsListApplyState
    {
        if (!isset(self::$DONE)) {
            self::$DONE = new ProductsTextMappingsListApplyState('done');
        }
        return self::$DONE;
    }
}
