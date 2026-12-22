<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsCreateTemplateDeploymentType implements JsonSerializable
{
    private static AppsCreateTemplateDeploymentType $COMMIT;
    private static AppsCreateTemplateDeploymentType $BRANCH;
    private static AppsCreateTemplateDeploymentType $TAG;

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

    public static function COMMIT(): AppsCreateTemplateDeploymentType
    {
        if (!isset(self::$COMMIT)) {
            self::$COMMIT = new AppsCreateTemplateDeploymentType('commit');
        }
        return self::$COMMIT;
    }
    public static function BRANCH(): AppsCreateTemplateDeploymentType
    {
        if (!isset(self::$BRANCH)) {
            self::$BRANCH = new AppsCreateTemplateDeploymentType('branch');
        }
        return self::$BRANCH;
    }
    public static function TAG(): AppsCreateTemplateDeploymentType
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new AppsCreateTemplateDeploymentType('tag');
        }
        return self::$TAG;
    }
}
