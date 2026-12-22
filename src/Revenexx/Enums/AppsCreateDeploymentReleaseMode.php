<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsCreateDeploymentReleaseMode implements JsonSerializable
{
    private static AppsCreateDeploymentReleaseMode $DEPLOY;
    private static AppsCreateDeploymentReleaseMode $PREVIEW;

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

    public static function DEPLOY(): AppsCreateDeploymentReleaseMode
    {
        if (!isset(self::$DEPLOY)) {
            self::$DEPLOY = new AppsCreateDeploymentReleaseMode('deploy');
        }
        return self::$DEPLOY;
    }
    public static function PREVIEW(): AppsCreateDeploymentReleaseMode
    {
        if (!isset(self::$PREVIEW)) {
            self::$PREVIEW = new AppsCreateDeploymentReleaseMode('preview');
        }
        return self::$PREVIEW;
    }
}
