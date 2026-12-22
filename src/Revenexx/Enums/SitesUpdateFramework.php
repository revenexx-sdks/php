<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesUpdateFramework implements JsonSerializable
{
    private static SitesUpdateFramework $ANALOG;
    private static SitesUpdateFramework $ANGULAR;
    private static SitesUpdateFramework $NEXTJS;
    private static SitesUpdateFramework $REACT;
    private static SitesUpdateFramework $NUXT;
    private static SitesUpdateFramework $VUE;
    private static SitesUpdateFramework $SVELTEKIT;
    private static SitesUpdateFramework $ASTRO;
    private static SitesUpdateFramework $TANSTACKSTART;
    private static SitesUpdateFramework $REMIX;
    private static SitesUpdateFramework $LYNX;
    private static SitesUpdateFramework $FLUTTER;
    private static SitesUpdateFramework $REACTNATIVE;
    private static SitesUpdateFramework $VITE;
    private static SitesUpdateFramework $OTHER;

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

    public static function ANALOG(): SitesUpdateFramework
    {
        if (!isset(self::$ANALOG)) {
            self::$ANALOG = new SitesUpdateFramework('analog');
        }
        return self::$ANALOG;
    }
    public static function ANGULAR(): SitesUpdateFramework
    {
        if (!isset(self::$ANGULAR)) {
            self::$ANGULAR = new SitesUpdateFramework('angular');
        }
        return self::$ANGULAR;
    }
    public static function NEXTJS(): SitesUpdateFramework
    {
        if (!isset(self::$NEXTJS)) {
            self::$NEXTJS = new SitesUpdateFramework('nextjs');
        }
        return self::$NEXTJS;
    }
    public static function REACT(): SitesUpdateFramework
    {
        if (!isset(self::$REACT)) {
            self::$REACT = new SitesUpdateFramework('react');
        }
        return self::$REACT;
    }
    public static function NUXT(): SitesUpdateFramework
    {
        if (!isset(self::$NUXT)) {
            self::$NUXT = new SitesUpdateFramework('nuxt');
        }
        return self::$NUXT;
    }
    public static function VUE(): SitesUpdateFramework
    {
        if (!isset(self::$VUE)) {
            self::$VUE = new SitesUpdateFramework('vue');
        }
        return self::$VUE;
    }
    public static function SVELTEKIT(): SitesUpdateFramework
    {
        if (!isset(self::$SVELTEKIT)) {
            self::$SVELTEKIT = new SitesUpdateFramework('sveltekit');
        }
        return self::$SVELTEKIT;
    }
    public static function ASTRO(): SitesUpdateFramework
    {
        if (!isset(self::$ASTRO)) {
            self::$ASTRO = new SitesUpdateFramework('astro');
        }
        return self::$ASTRO;
    }
    public static function TANSTACKSTART(): SitesUpdateFramework
    {
        if (!isset(self::$TANSTACKSTART)) {
            self::$TANSTACKSTART = new SitesUpdateFramework('tanstack-start');
        }
        return self::$TANSTACKSTART;
    }
    public static function REMIX(): SitesUpdateFramework
    {
        if (!isset(self::$REMIX)) {
            self::$REMIX = new SitesUpdateFramework('remix');
        }
        return self::$REMIX;
    }
    public static function LYNX(): SitesUpdateFramework
    {
        if (!isset(self::$LYNX)) {
            self::$LYNX = new SitesUpdateFramework('lynx');
        }
        return self::$LYNX;
    }
    public static function FLUTTER(): SitesUpdateFramework
    {
        if (!isset(self::$FLUTTER)) {
            self::$FLUTTER = new SitesUpdateFramework('flutter');
        }
        return self::$FLUTTER;
    }
    public static function REACTNATIVE(): SitesUpdateFramework
    {
        if (!isset(self::$REACTNATIVE)) {
            self::$REACTNATIVE = new SitesUpdateFramework('react-native');
        }
        return self::$REACTNATIVE;
    }
    public static function VITE(): SitesUpdateFramework
    {
        if (!isset(self::$VITE)) {
            self::$VITE = new SitesUpdateFramework('vite');
        }
        return self::$VITE;
    }
    public static function OTHER(): SitesUpdateFramework
    {
        if (!isset(self::$OTHER)) {
            self::$OTHER = new SitesUpdateFramework('other');
        }
        return self::$OTHER;
    }
}
