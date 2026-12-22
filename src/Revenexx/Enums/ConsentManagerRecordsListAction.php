<?php

namespace Revenexx\Enums;

use JsonSerializable;

class ConsentManagerRecordsListAction implements JsonSerializable
{
    private static ConsentManagerRecordsListAction $ACCEPTALL;
    private static ConsentManagerRecordsListAction $REJECTALL;
    private static ConsentManagerRecordsListAction $CUSTOM;
    private static ConsentManagerRecordsListAction $VENDORGRANT;
    private static ConsentManagerRecordsListAction $WITHDRAW;
    private static ConsentManagerRecordsListAction $RENEW;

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

    public static function ACCEPTALL(): ConsentManagerRecordsListAction
    {
        if (!isset(self::$ACCEPTALL)) {
            self::$ACCEPTALL = new ConsentManagerRecordsListAction('accept_all');
        }
        return self::$ACCEPTALL;
    }
    public static function REJECTALL(): ConsentManagerRecordsListAction
    {
        if (!isset(self::$REJECTALL)) {
            self::$REJECTALL = new ConsentManagerRecordsListAction('reject_all');
        }
        return self::$REJECTALL;
    }
    public static function CUSTOM(): ConsentManagerRecordsListAction
    {
        if (!isset(self::$CUSTOM)) {
            self::$CUSTOM = new ConsentManagerRecordsListAction('custom');
        }
        return self::$CUSTOM;
    }
    public static function VENDORGRANT(): ConsentManagerRecordsListAction
    {
        if (!isset(self::$VENDORGRANT)) {
            self::$VENDORGRANT = new ConsentManagerRecordsListAction('vendor_grant');
        }
        return self::$VENDORGRANT;
    }
    public static function WITHDRAW(): ConsentManagerRecordsListAction
    {
        if (!isset(self::$WITHDRAW)) {
            self::$WITHDRAW = new ConsentManagerRecordsListAction('withdraw');
        }
        return self::$WITHDRAW;
    }
    public static function RENEW(): ConsentManagerRecordsListAction
    {
        if (!isset(self::$RENEW)) {
            self::$RENEW = new ConsentManagerRecordsListAction('renew');
        }
        return self::$RENEW;
    }
}
