<?php

namespace Revenexx\Enums;

use JsonSerializable;

class CampaignsCreateStatus implements JsonSerializable
{
    private static CampaignsCreateStatus $DRAFT;
    private static CampaignsCreateStatus $ACTIVE;
    private static CampaignsCreateStatus $COMPLETED;
    private static CampaignsCreateStatus $ARCHIVED;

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

    public static function DRAFT(): CampaignsCreateStatus
    {
        if (!isset(self::$DRAFT)) {
            self::$DRAFT = new CampaignsCreateStatus('draft');
        }
        return self::$DRAFT;
    }
    public static function ACTIVE(): CampaignsCreateStatus
    {
        if (!isset(self::$ACTIVE)) {
            self::$ACTIVE = new CampaignsCreateStatus('active');
        }
        return self::$ACTIVE;
    }
    public static function COMPLETED(): CampaignsCreateStatus
    {
        if (!isset(self::$COMPLETED)) {
            self::$COMPLETED = new CampaignsCreateStatus('completed');
        }
        return self::$COMPLETED;
    }
    public static function ARCHIVED(): CampaignsCreateStatus
    {
        if (!isset(self::$ARCHIVED)) {
            self::$ARCHIVED = new CampaignsCreateStatus('archived');
        }
        return self::$ARCHIVED;
    }
}
