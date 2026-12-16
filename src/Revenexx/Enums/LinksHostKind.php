<?php

namespace Revenexx\Enums;

use JsonSerializable;

class LinksHostKind implements JsonSerializable
{
    private static LinksHostKind $PLATFORM;
    private static LinksHostKind $SUBDOMAIN;
    private static LinksHostKind $CUSTOM;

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

    public static function PLATFORM(): LinksHostKind
    {
        if (!isset(self::$PLATFORM)) {
            self::$PLATFORM = new LinksHostKind('platform');
        }
        return self::$PLATFORM;
    }
    public static function SUBDOMAIN(): LinksHostKind
    {
        if (!isset(self::$SUBDOMAIN)) {
            self::$SUBDOMAIN = new LinksHostKind('subdomain');
        }
        return self::$SUBDOMAIN;
    }
    public static function CUSTOM(): LinksHostKind
    {
        if (!isset(self::$CUSTOM)) {
            self::$CUSTOM = new LinksHostKind('custom');
        }
        return self::$CUSTOM;
    }
}
