<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesCreateDeploymentReleaseMode implements JsonSerializable
{
    private static SitesCreateDeploymentReleaseMode $DEPLOY;
    private static SitesCreateDeploymentReleaseMode $PREVIEW;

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

    public static function DEPLOY(): SitesCreateDeploymentReleaseMode
    {
        if (!isset(self::$DEPLOY)) {
            self::$DEPLOY = new SitesCreateDeploymentReleaseMode('deploy');
        }
        return self::$DEPLOY;
    }
    public static function PREVIEW(): SitesCreateDeploymentReleaseMode
    {
        if (!isset(self::$PREVIEW)) {
            self::$PREVIEW = new SitesCreateDeploymentReleaseMode('preview');
        }
        return self::$PREVIEW;
    }
}
