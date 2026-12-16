<?php

namespace Revenexx\Enums;

use JsonSerializable;

class RepMfaApprovalStatus implements JsonSerializable
{
    private static RepMfaApprovalStatus $PENDING;
    private static RepMfaApprovalStatus $APPROVED;
    private static RepMfaApprovalStatus $DENIED;
    private static RepMfaApprovalStatus $EXPIRED;
    private static RepMfaApprovalStatus $WRONGNUMBER;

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

    public static function PENDING(): RepMfaApprovalStatus
    {
        if (!isset(self::$PENDING)) {
            self::$PENDING = new RepMfaApprovalStatus('pending');
        }
        return self::$PENDING;
    }
    public static function APPROVED(): RepMfaApprovalStatus
    {
        if (!isset(self::$APPROVED)) {
            self::$APPROVED = new RepMfaApprovalStatus('approved');
        }
        return self::$APPROVED;
    }
    public static function DENIED(): RepMfaApprovalStatus
    {
        if (!isset(self::$DENIED)) {
            self::$DENIED = new RepMfaApprovalStatus('denied');
        }
        return self::$DENIED;
    }
    public static function EXPIRED(): RepMfaApprovalStatus
    {
        if (!isset(self::$EXPIRED)) {
            self::$EXPIRED = new RepMfaApprovalStatus('expired');
        }
        return self::$EXPIRED;
    }
    public static function WRONGNUMBER(): RepMfaApprovalStatus
    {
        if (!isset(self::$WRONGNUMBER)) {
            self::$WRONGNUMBER = new RepMfaApprovalStatus('wrong_number');
        }
        return self::$WRONGNUMBER;
    }
}
