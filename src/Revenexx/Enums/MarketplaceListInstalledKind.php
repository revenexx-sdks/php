<?php

namespace Revenexx\Enums;

use JsonSerializable;

class MarketplaceListInstalledKind implements JsonSerializable
{
    private static MarketplaceListInstalledKind $APPS;
    private static MarketplaceListInstalledKind $CUBES;
    private static MarketplaceListInstalledKind $INTEGRATIONS;
    private static MarketplaceListInstalledKind $THEMES;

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

    public static function APPS(): MarketplaceListInstalledKind
    {
        if (!isset(self::$APPS)) {
            self::$APPS = new MarketplaceListInstalledKind('apps');
        }
        return self::$APPS;
    }
    public static function CUBES(): MarketplaceListInstalledKind
    {
        if (!isset(self::$CUBES)) {
            self::$CUBES = new MarketplaceListInstalledKind('cubes');
        }
        return self::$CUBES;
    }
    public static function INTEGRATIONS(): MarketplaceListInstalledKind
    {
        if (!isset(self::$INTEGRATIONS)) {
            self::$INTEGRATIONS = new MarketplaceListInstalledKind('integrations');
        }
        return self::$INTEGRATIONS;
    }
    public static function THEMES(): MarketplaceListInstalledKind
    {
        if (!isset(self::$THEMES)) {
            self::$THEMES = new MarketplaceListInstalledKind('themes');
        }
        return self::$THEMES;
    }
}
