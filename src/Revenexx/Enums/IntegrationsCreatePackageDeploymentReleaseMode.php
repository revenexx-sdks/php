<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsCreatePackageDeploymentReleaseMode implements JsonSerializable
{
    private static IntegrationsCreatePackageDeploymentReleaseMode $DEPLOY;
    private static IntegrationsCreatePackageDeploymentReleaseMode $PREVIEW;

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

    public static function DEPLOY(): IntegrationsCreatePackageDeploymentReleaseMode
    {
        if (!isset(self::$DEPLOY)) {
            self::$DEPLOY = new IntegrationsCreatePackageDeploymentReleaseMode('deploy');
        }
        return self::$DEPLOY;
    }
    public static function PREVIEW(): IntegrationsCreatePackageDeploymentReleaseMode
    {
        if (!isset(self::$PREVIEW)) {
            self::$PREVIEW = new IntegrationsCreatePackageDeploymentReleaseMode('preview');
        }
        return self::$PREVIEW;
    }
}
