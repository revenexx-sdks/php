<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksLinkStoreStatus implements JsonSerializable
{
    private static LinksLinkStoreStatus $ACTIVE;
    private static LinksLinkStoreStatus $PAUSED;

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

    public static function ACTIVE(): LinksLinkStoreStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new LinksLinkStoreStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function PAUSED(): LinksLinkStoreStatus
    {
        if (!isset(self::$PAUSED)) {
            self::$PAUSED = new LinksLinkStoreStatus('paused');
        }
        return self::$PAUSED;
    }
}
