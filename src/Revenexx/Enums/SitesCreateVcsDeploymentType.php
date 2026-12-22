<?php

namespace Revenexx\Enums;

use JsonSerializable;

class SitesCreateVcsDeploymentType implements JsonSerializable
{
    private static SitesCreateVcsDeploymentType $BRANCH;
    private static SitesCreateVcsDeploymentType $COMMIT;
    private static SitesCreateVcsDeploymentType $TAG;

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

    public static function BRANCH(): SitesCreateVcsDeploymentType
    {
        if (!isset(self::$BRANCH)) {
            self::$BRANCH = new SitesCreateVcsDeploymentType('branch');
        }
        return self::$BRANCH;
    }
    public static function COMMIT(): SitesCreateVcsDeploymentType
    {
        if (!isset(self::$COMMIT)) {
            self::$COMMIT = new SitesCreateVcsDeploymentType('commit');
        }
        return self::$COMMIT;
    }
    public static function TAG(): SitesCreateVcsDeploymentType
    {
        if (!isset(self::$TAG)) {
            self::$TAG = new SitesCreateVcsDeploymentType('tag');
        }
        return self::$TAG;
    }
}
