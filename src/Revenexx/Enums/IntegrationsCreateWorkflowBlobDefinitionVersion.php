<?php

namespace Revenexx\Enums;

use JsonSerializable;

class IntegrationsCreateWorkflowBlobDefinitionVersion implements JsonSerializable
{
    private static IntegrationsCreateWorkflowBlobDefinitionVersion $V0DRAFT;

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

    public static function V0DRAFT(): IntegrationsCreateWorkflowBlobDefinitionVersion
    {
        if (!isset(self::$V0DRAFT)) {
            self::$V0DRAFT = new IntegrationsCreateWorkflowBlobDefinitionVersion('v0-draft');
        }
        return self::$V0DRAFT;
    }
}
