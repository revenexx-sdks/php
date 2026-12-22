<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsUpdateScopes implements JsonSerializable
{
    private static AppsUpdateScopes $SESSIONSWRITE;
    private static AppsUpdateScopes $USERSREAD;
    private static AppsUpdateScopes $USERSWRITE;
    private static AppsUpdateScopes $TEAMSREAD;
    private static AppsUpdateScopes $TEAMSWRITE;
    private static AppsUpdateScopes $DATABASESREAD;
    private static AppsUpdateScopes $DATABASESWRITE;
    private static AppsUpdateScopes $COLLECTIONSREAD;
    private static AppsUpdateScopes $COLLECTIONSWRITE;
    private static AppsUpdateScopes $TABLESREAD;
    private static AppsUpdateScopes $TABLESWRITE;
    private static AppsUpdateScopes $ATTRIBUTESREAD;
    private static AppsUpdateScopes $ATTRIBUTESWRITE;
    private static AppsUpdateScopes $COLUMNSREAD;
    private static AppsUpdateScopes $COLUMNSWRITE;
    private static AppsUpdateScopes $INDEXESREAD;
    private static AppsUpdateScopes $INDEXESWRITE;
    private static AppsUpdateScopes $DOCUMENTSREAD;
    private static AppsUpdateScopes $DOCUMENTSWRITE;
    private static AppsUpdateScopes $ROWSREAD;
    private static AppsUpdateScopes $ROWSWRITE;
    private static AppsUpdateScopes $FILESREAD;
    private static AppsUpdateScopes $FILESWRITE;
    private static AppsUpdateScopes $BUCKETSREAD;
    private static AppsUpdateScopes $BUCKETSWRITE;
    private static AppsUpdateScopes $FUNCTIONSREAD;
    private static AppsUpdateScopes $FUNCTIONSWRITE;
    private static AppsUpdateScopes $SITESREAD;
    private static AppsUpdateScopes $SITESWRITE;
    private static AppsUpdateScopes $INTEGRATIONSREAD;
    private static AppsUpdateScopes $INTEGRATIONSWRITE;
    private static AppsUpdateScopes $CUBESREAD;
    private static AppsUpdateScopes $CUBESWRITE;
    private static AppsUpdateScopes $LOGREAD;
    private static AppsUpdateScopes $LOGWRITE;
    private static AppsUpdateScopes $EXECUTIONREAD;
    private static AppsUpdateScopes $EXECUTIONWRITE;
    private static AppsUpdateScopes $LOCALEREAD;
    private static AppsUpdateScopes $AVATARSREAD;
    private static AppsUpdateScopes $HEALTHREAD;
    private static AppsUpdateScopes $PROVIDERSREAD;
    private static AppsUpdateScopes $PROVIDERSWRITE;
    private static AppsUpdateScopes $MESSAGESREAD;
    private static AppsUpdateScopes $MESSAGESWRITE;
    private static AppsUpdateScopes $TOPICSREAD;
    private static AppsUpdateScopes $TOPICSWRITE;
    private static AppsUpdateScopes $SUBSCRIBERSREAD;
    private static AppsUpdateScopes $SUBSCRIBERSWRITE;
    private static AppsUpdateScopes $TARGETSREAD;
    private static AppsUpdateScopes $TARGETSWRITE;
    private static AppsUpdateScopes $RULESREAD;
    private static AppsUpdateScopes $RULESWRITE;
    private static AppsUpdateScopes $MIGRATIONSREAD;
    private static AppsUpdateScopes $MIGRATIONSWRITE;
    private static AppsUpdateScopes $VCSREAD;
    private static AppsUpdateScopes $VCSWRITE;
    private static AppsUpdateScopes $ASSISTANTREAD;
    private static AppsUpdateScopes $TOKENSREAD;
    private static AppsUpdateScopes $TOKENSWRITE;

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

    public static function SESSIONSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$SESSIONSWRITE)) {
            self::$SESSIONSWRITE = new AppsUpdateScopes('sessions.write');
        }
        return self::$SESSIONSWRITE;
    }
    public static function USERSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$USERSREAD)) {
            self::$USERSREAD = new AppsUpdateScopes('users.read');
        }
        return self::$USERSREAD;
    }
    public static function USERSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$USERSWRITE)) {
            self::$USERSWRITE = new AppsUpdateScopes('users.write');
        }
        return self::$USERSWRITE;
    }
    public static function TEAMSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$TEAMSREAD)) {
            self::$TEAMSREAD = new AppsUpdateScopes('teams.read');
        }
        return self::$TEAMSREAD;
    }
    public static function TEAMSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$TEAMSWRITE)) {
            self::$TEAMSWRITE = new AppsUpdateScopes('teams.write');
        }
        return self::$TEAMSWRITE;
    }
    public static function DATABASESREAD(): AppsUpdateScopes
    {
        if (!isset(self::$DATABASESREAD)) {
            self::$DATABASESREAD = new AppsUpdateScopes('databases.read');
        }
        return self::$DATABASESREAD;
    }
    public static function DATABASESWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$DATABASESWRITE)) {
            self::$DATABASESWRITE = new AppsUpdateScopes('databases.write');
        }
        return self::$DATABASESWRITE;
    }
    public static function COLLECTIONSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$COLLECTIONSREAD)) {
            self::$COLLECTIONSREAD = new AppsUpdateScopes('collections.read');
        }
        return self::$COLLECTIONSREAD;
    }
    public static function COLLECTIONSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$COLLECTIONSWRITE)) {
            self::$COLLECTIONSWRITE = new AppsUpdateScopes('collections.write');
        }
        return self::$COLLECTIONSWRITE;
    }
    public static function TABLESREAD(): AppsUpdateScopes
    {
        if (!isset(self::$TABLESREAD)) {
            self::$TABLESREAD = new AppsUpdateScopes('tables.read');
        }
        return self::$TABLESREAD;
    }
    public static function TABLESWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$TABLESWRITE)) {
            self::$TABLESWRITE = new AppsUpdateScopes('tables.write');
        }
        return self::$TABLESWRITE;
    }
    public static function ATTRIBUTESREAD(): AppsUpdateScopes
    {
        if (!isset(self::$ATTRIBUTESREAD)) {
            self::$ATTRIBUTESREAD = new AppsUpdateScopes('attributes.read');
        }
        return self::$ATTRIBUTESREAD;
    }
    public static function ATTRIBUTESWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$ATTRIBUTESWRITE)) {
            self::$ATTRIBUTESWRITE = new AppsUpdateScopes('attributes.write');
        }
        return self::$ATTRIBUTESWRITE;
    }
    public static function COLUMNSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$COLUMNSREAD)) {
            self::$COLUMNSREAD = new AppsUpdateScopes('columns.read');
        }
        return self::$COLUMNSREAD;
    }
    public static function COLUMNSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$COLUMNSWRITE)) {
            self::$COLUMNSWRITE = new AppsUpdateScopes('columns.write');
        }
        return self::$COLUMNSWRITE;
    }
    public static function INDEXESREAD(): AppsUpdateScopes
    {
        if (!isset(self::$INDEXESREAD)) {
            self::$INDEXESREAD = new AppsUpdateScopes('indexes.read');
        }
        return self::$INDEXESREAD;
    }
    public static function INDEXESWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$INDEXESWRITE)) {
            self::$INDEXESWRITE = new AppsUpdateScopes('indexes.write');
        }
        return self::$INDEXESWRITE;
    }
    public static function DOCUMENTSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$DOCUMENTSREAD)) {
            self::$DOCUMENTSREAD = new AppsUpdateScopes('documents.read');
        }
        return self::$DOCUMENTSREAD;
    }
    public static function DOCUMENTSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$DOCUMENTSWRITE)) {
            self::$DOCUMENTSWRITE = new AppsUpdateScopes('documents.write');
        }
        return self::$DOCUMENTSWRITE;
    }
    public static function ROWSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$ROWSREAD)) {
            self::$ROWSREAD = new AppsUpdateScopes('rows.read');
        }
        return self::$ROWSREAD;
    }
    public static function ROWSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$ROWSWRITE)) {
            self::$ROWSWRITE = new AppsUpdateScopes('rows.write');
        }
        return self::$ROWSWRITE;
    }
    public static function FILESREAD(): AppsUpdateScopes
    {
        if (!isset(self::$FILESREAD)) {
            self::$FILESREAD = new AppsUpdateScopes('files.read');
        }
        return self::$FILESREAD;
    }
    public static function FILESWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$FILESWRITE)) {
            self::$FILESWRITE = new AppsUpdateScopes('files.write');
        }
        return self::$FILESWRITE;
    }
    public static function BUCKETSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$BUCKETSREAD)) {
            self::$BUCKETSREAD = new AppsUpdateScopes('buckets.read');
        }
        return self::$BUCKETSREAD;
    }
    public static function BUCKETSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$BUCKETSWRITE)) {
            self::$BUCKETSWRITE = new AppsUpdateScopes('buckets.write');
        }
        return self::$BUCKETSWRITE;
    }
    public static function FUNCTIONSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$FUNCTIONSREAD)) {
            self::$FUNCTIONSREAD = new AppsUpdateScopes('functions.read');
        }
        return self::$FUNCTIONSREAD;
    }
    public static function FUNCTIONSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$FUNCTIONSWRITE)) {
            self::$FUNCTIONSWRITE = new AppsUpdateScopes('functions.write');
        }
        return self::$FUNCTIONSWRITE;
    }
    public static function SITESREAD(): AppsUpdateScopes
    {
        if (!isset(self::$SITESREAD)) {
            self::$SITESREAD = new AppsUpdateScopes('sites.read');
        }
        return self::$SITESREAD;
    }
    public static function SITESWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$SITESWRITE)) {
            self::$SITESWRITE = new AppsUpdateScopes('sites.write');
        }
        return self::$SITESWRITE;
    }
    public static function INTEGRATIONSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$INTEGRATIONSREAD)) {
            self::$INTEGRATIONSREAD = new AppsUpdateScopes('integrations.read');
        }
        return self::$INTEGRATIONSREAD;
    }
    public static function INTEGRATIONSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$INTEGRATIONSWRITE)) {
            self::$INTEGRATIONSWRITE = new AppsUpdateScopes('integrations.write');
        }
        return self::$INTEGRATIONSWRITE;
    }
    public static function CUBESREAD(): AppsUpdateScopes
    {
        if (!isset(self::$CUBESREAD)) {
            self::$CUBESREAD = new AppsUpdateScopes('cubes.read');
        }
        return self::$CUBESREAD;
    }
    public static function CUBESWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$CUBESWRITE)) {
            self::$CUBESWRITE = new AppsUpdateScopes('cubes.write');
        }
        return self::$CUBESWRITE;
    }
    public static function LOGREAD(): AppsUpdateScopes
    {
        if (!isset(self::$LOGREAD)) {
            self::$LOGREAD = new AppsUpdateScopes('log.read');
        }
        return self::$LOGREAD;
    }
    public static function LOGWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$LOGWRITE)) {
            self::$LOGWRITE = new AppsUpdateScopes('log.write');
        }
        return self::$LOGWRITE;
    }
    public static function EXECUTIONREAD(): AppsUpdateScopes
    {
        if (!isset(self::$EXECUTIONREAD)) {
            self::$EXECUTIONREAD = new AppsUpdateScopes('execution.read');
        }
        return self::$EXECUTIONREAD;
    }
    public static function EXECUTIONWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$EXECUTIONWRITE)) {
            self::$EXECUTIONWRITE = new AppsUpdateScopes('execution.write');
        }
        return self::$EXECUTIONWRITE;
    }
    public static function LOCALEREAD(): AppsUpdateScopes
    {
        if (!isset(self::$LOCALEREAD)) {
            self::$LOCALEREAD = new AppsUpdateScopes('locale.read');
        }
        return self::$LOCALEREAD;
    }
    public static function AVATARSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$AVATARSREAD)) {
            self::$AVATARSREAD = new AppsUpdateScopes('avatars.read');
        }
        return self::$AVATARSREAD;
    }
    public static function HEALTHREAD(): AppsUpdateScopes
    {
        if (!isset(self::$HEALTHREAD)) {
            self::$HEALTHREAD = new AppsUpdateScopes('health.read');
        }
        return self::$HEALTHREAD;
    }
    public static function PROVIDERSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$PROVIDERSREAD)) {
            self::$PROVIDERSREAD = new AppsUpdateScopes('providers.read');
        }
        return self::$PROVIDERSREAD;
    }
    public static function PROVIDERSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$PROVIDERSWRITE)) {
            self::$PROVIDERSWRITE = new AppsUpdateScopes('providers.write');
        }
        return self::$PROVIDERSWRITE;
    }
    public static function MESSAGESREAD(): AppsUpdateScopes
    {
        if (!isset(self::$MESSAGESREAD)) {
            self::$MESSAGESREAD = new AppsUpdateScopes('messages.read');
        }
        return self::$MESSAGESREAD;
    }
    public static function MESSAGESWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$MESSAGESWRITE)) {
            self::$MESSAGESWRITE = new AppsUpdateScopes('messages.write');
        }
        return self::$MESSAGESWRITE;
    }
    public static function TOPICSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$TOPICSREAD)) {
            self::$TOPICSREAD = new AppsUpdateScopes('topics.read');
        }
        return self::$TOPICSREAD;
    }
    public static function TOPICSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$TOPICSWRITE)) {
            self::$TOPICSWRITE = new AppsUpdateScopes('topics.write');
        }
        return self::$TOPICSWRITE;
    }
    public static function SUBSCRIBERSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$SUBSCRIBERSREAD)) {
            self::$SUBSCRIBERSREAD = new AppsUpdateScopes('subscribers.read');
        }
        return self::$SUBSCRIBERSREAD;
    }
    public static function SUBSCRIBERSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$SUBSCRIBERSWRITE)) {
            self::$SUBSCRIBERSWRITE = new AppsUpdateScopes('subscribers.write');
        }
        return self::$SUBSCRIBERSWRITE;
    }
    public static function TARGETSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$TARGETSREAD)) {
            self::$TARGETSREAD = new AppsUpdateScopes('targets.read');
        }
        return self::$TARGETSREAD;
    }
    public static function TARGETSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$TARGETSWRITE)) {
            self::$TARGETSWRITE = new AppsUpdateScopes('targets.write');
        }
        return self::$TARGETSWRITE;
    }
    public static function RULESREAD(): AppsUpdateScopes
    {
        if (!isset(self::$RULESREAD)) {
            self::$RULESREAD = new AppsUpdateScopes('rules.read');
        }
        return self::$RULESREAD;
    }
    public static function RULESWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$RULESWRITE)) {
            self::$RULESWRITE = new AppsUpdateScopes('rules.write');
        }
        return self::$RULESWRITE;
    }
    public static function MIGRATIONSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$MIGRATIONSREAD)) {
            self::$MIGRATIONSREAD = new AppsUpdateScopes('migrations.read');
        }
        return self::$MIGRATIONSREAD;
    }
    public static function MIGRATIONSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$MIGRATIONSWRITE)) {
            self::$MIGRATIONSWRITE = new AppsUpdateScopes('migrations.write');
        }
        return self::$MIGRATIONSWRITE;
    }
    public static function VCSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$VCSREAD)) {
            self::$VCSREAD = new AppsUpdateScopes('vcs.read');
        }
        return self::$VCSREAD;
    }
    public static function VCSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$VCSWRITE)) {
            self::$VCSWRITE = new AppsUpdateScopes('vcs.write');
        }
        return self::$VCSWRITE;
    }
    public static function ASSISTANTREAD(): AppsUpdateScopes
    {
        if (!isset(self::$ASSISTANTREAD)) {
            self::$ASSISTANTREAD = new AppsUpdateScopes('assistant.read');
        }
        return self::$ASSISTANTREAD;
    }
    public static function TOKENSREAD(): AppsUpdateScopes
    {
        if (!isset(self::$TOKENSREAD)) {
            self::$TOKENSREAD = new AppsUpdateScopes('tokens.read');
        }
        return self::$TOKENSREAD;
    }
    public static function TOKENSWRITE(): AppsUpdateScopes
    {
        if (!isset(self::$TOKENSWRITE)) {
            self::$TOKENSWRITE = new AppsUpdateScopes('tokens.write');
        }
        return self::$TOKENSWRITE;
    }
}
