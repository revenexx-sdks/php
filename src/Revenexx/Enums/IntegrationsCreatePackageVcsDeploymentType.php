<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsCreatePackageVcsDeploymentType implements JsonSerializable
{
    private static IntegrationsCreatePackageVcsDeploymentType $BRANCH;
    private static IntegrationsCreatePackageVcsDeploymentType $COMMIT;
    private static IntegrationsCreatePackageVcsDeploymentType $TAG;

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

    public static function BRANCH(): IntegrationsCreatePackageVcsDeploymentType
    {
        if (!isset(self::$BRANCH)) {
            self::$BRANCH = new IntegrationsCreatePackageVcsDeploymentType('branch');
        }
        return self::$BRANCH;
    }
    public static function COMMIT(): IntegrationsCreatePackageVcsDeploymentType
    {
        if (!isset(self::$COMMIT)) {
            self::$COMMIT = new IntegrationsCreatePackageVcsDeploymentType('commit');
        }
        return self::$COMMIT;
    }
    public static function TAG(): IntegrationsCreatePackageVcsDeploymentType
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new IntegrationsCreatePackageVcsDeploymentType('tag');
        }
        return self::$TAG;
    }
}
