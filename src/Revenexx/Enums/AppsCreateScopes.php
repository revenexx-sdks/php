<?php

namespace Revenexx\Enums;

use JsonSerializable;

class AppsCreateScopes implements JsonSerializable
{
    private static AppsCreateScopes $SESSIONSWRITE;
    private static AppsCreateScopes $USERSREAD;
    private static AppsCreateScopes $USERSWRITE;
    private static AppsCreateScopes $TEAMSREAD;
    private static AppsCreateScopes $TEAMSWRITE;
    private static AppsCreateScopes $DATABASESREAD;
    private static AppsCreateScopes $DATABASESWRITE;
    private static AppsCreateScopes $COLLECTIONSREAD;
    private static AppsCreateScopes $COLLECTIONSWRITE;
    private static AppsCreateScopes $TABLESREAD;
    private static AppsCreateScopes $TABLESWRITE;
    private static AppsCreateScopes $ATTRIBUTESREAD;
    private static AppsCreateScopes $ATTRIBUTESWRITE;
    private static AppsCreateScopes $COLUMNSREAD;
    private static AppsCreateScopes $COLUMNSWRITE;
    private static AppsCreateScopes $INDEXESREAD;
    private static AppsCreateScopes $INDEXESWRITE;
    private static AppsCreateScopes $DOCUMENTSREAD;
    private static AppsCreateScopes $DOCUMENTSWRITE;
    private static AppsCreateScopes $ROWSREAD;
    private static AppsCreateScopes $ROWSWRITE;
    private static AppsCreateScopes $FILESREAD;
    private static AppsCreateScopes $FILESWRITE;
    private static AppsCreateScopes $BUCKETSREAD;
    private static AppsCreateScopes $BUCKETSWRITE;
    private static AppsCreateScopes $FUNCTIONSREAD;
    private static AppsCreateScopes $FUNCTIONSWRITE;
    private static AppsCreateScopes $SITESREAD;
    private static AppsCreateScopes $SITESWRITE;
    private static AppsCreateScopes $INTEGRATIONSREAD;
    private static AppsCreateScopes $INTEGRATIONSWRITE;
    private static AppsCreateScopes $CUBESREAD;
    private static AppsCreateScopes $CUBESWRITE;
    private static AppsCreateScopes $LOGREAD;
    private static AppsCreateScopes $LOGWRITE;
    private static AppsCreateScopes $EXECUTIONREAD;
    private static AppsCreateScopes $EXECUTIONWRITE;
    private static AppsCreateScopes $LOCALEREAD;
    private static AppsCreateScopes $AVATARSREAD;
    private static AppsCreateScopes $HEALTHREAD;
    private static AppsCreateScopes $PROVIDERSREAD;
    private static AppsCreateScopes $PROVIDERSWRITE;
    private static AppsCreateScopes $MESSAGESREAD;
    private static AppsCreateScopes $MESSAGESWRITE;
    private static AppsCreateScopes $TOPICSREAD;
    private static AppsCreateScopes $TOPICSWRITE;
    private static AppsCreateScopes $SUBSCRIBERSREAD;
    private static AppsCreateScopes $SUBSCRIBERSWRITE;
    private static AppsCreateScopes $TARGETSREAD;
    private static AppsCreateScopes $TARGETSWRITE;
    private static AppsCreateScopes $RULESREAD;
    private static AppsCreateScopes $RULESWRITE;
    private static AppsCreateScopes $MIGRATIONSREAD;
    private static AppsCreateScopes $MIGRATIONSWRITE;
    private static AppsCreateScopes $VCSREAD;
    private static AppsCreateScopes $VCSWRITE;
    private static AppsCreateScopes $ASSISTANTREAD;
    private static AppsCreateScopes $TOKENSREAD;
    private static AppsCreateScopes $TOKENSWRITE;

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

    public static function SESSIONSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$SESSIONSWRITE)) {
            self::$SESSIONSWRITE = new AppsCreateScopes('sessions.write');
        }
        return self::$SESSIONSWRITE;
    }
    public static function USERSREAD(): AppsCreateScopes
    {
        if (!isset(self::$USERSREAD)) {
            self::$USERSREAD = new AppsCreateScopes('users.read');
        }
        return self::$USERSREAD;
    }
    public static function USERSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$USERSWRITE)) {
            self::$USERSWRITE = new AppsCreateScopes('users.write');
        }
        return self::$USERSWRITE;
    }
    public static function TEAMSREAD(): AppsCreateScopes
    {
        if (!isset(self::$TEAMSREAD)) {
            self::$TEAMSREAD = new AppsCreateScopes('teams.read');
        }
        return self::$TEAMSREAD;
    }
    public static function TEAMSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$TEAMSWRITE)) {
            self::$TEAMSWRITE = new AppsCreateScopes('teams.write');
        }
        return self::$TEAMSWRITE;
    }
    public static function DATABASESREAD(): AppsCreateScopes
    {
        if (!isset(self::$DATABASESREAD)) {
            self::$DATABASESREAD = new AppsCreateScopes('databases.read');
        }
        return self::$DATABASESREAD;
    }
    public static function DATABASESWRITE(): AppsCreateScopes
    {
        if (!isset(self::$DATABASESWRITE)) {
            self::$DATABASESWRITE = new AppsCreateScopes('databases.write');
        }
        return self::$DATABASESWRITE;
    }
    public static function COLLECTIONSREAD(): AppsCreateScopes
    {
        if (!isset(self::$COLLECTIONSREAD)) {
            self::$COLLECTIONSREAD = new AppsCreateScopes('collections.read');
        }
        return self::$COLLECTIONSREAD;
    }
    public static function COLLECTIONSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$COLLECTIONSWRITE)) {
            self::$COLLECTIONSWRITE = new AppsCreateScopes('collections.write');
        }
        return self::$COLLECTIONSWRITE;
    }
    public static function TABLESREAD(): AppsCreateScopes
    {
        if (!isset(self::$TABLESREAD)) {
            self::$TABLESREAD = new AppsCreateScopes('tables.read');
        }
        return self::$TABLESREAD;
    }
    public static function TABLESWRITE(): AppsCreateScopes
    {
        if (!isset(self::$TABLESWRITE)) {
            self::$TABLESWRITE = new AppsCreateScopes('tables.write');
        }
        return self::$TABLESWRITE;
    }
    public static function ATTRIBUTESREAD(): AppsCreateScopes
    {
        if (!isset(self::$ATTRIBUTESREAD)) {
            self::$ATTRIBUTESREAD = new AppsCreateScopes('attributes.read');
        }
        return self::$ATTRIBUTESREAD;
    }
    public static function ATTRIBUTESWRITE(): AppsCreateScopes
    {
        if (!isset(self::$ATTRIBUTESWRITE)) {
            self::$ATTRIBUTESWRITE = new AppsCreateScopes('attributes.write');
        }
        return self::$ATTRIBUTESWRITE;
    }
    public static function COLUMNSREAD(): AppsCreateScopes
    {
        if (!isset(self::$COLUMNSREAD)) {
            self::$COLUMNSREAD = new AppsCreateScopes('columns.read');
        }
        return self::$COLUMNSREAD;
    }
    public static function COLUMNSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$COLUMNSWRITE)) {
            self::$COLUMNSWRITE = new AppsCreateScopes('columns.write');
        }
        return self::$COLUMNSWRITE;
    }
    public static function INDEXESREAD(): AppsCreateScopes
    {
        if (!isset(self::$INDEXESREAD)) {
            self::$INDEXESREAD = new AppsCreateScopes('indexes.read');
        }
        return self::$INDEXESREAD;
    }
    public static function INDEXESWRITE(): AppsCreateScopes
    {
        if (!isset(self::$INDEXESWRITE)) {
            self::$INDEXESWRITE = new AppsCreateScopes('indexes.write');
        }
        return self::$INDEXESWRITE;
    }
    public static function DOCUMENTSREAD(): AppsCreateScopes
    {
        if (!isset(self::$DOCUMENTSREAD)) {
            self::$DOCUMENTSREAD = new AppsCreateScopes('documents.read');
        }
        return self::$DOCUMENTSREAD;
    }
    public static function DOCUMENTSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$DOCUMENTSWRITE)) {
            self::$DOCUMENTSWRITE = new AppsCreateScopes('documents.write');
        }
        return self::$DOCUMENTSWRITE;
    }
    public static function ROWSREAD(): AppsCreateScopes
    {
        if (!isset(self::$ROWSREAD)) {
            self::$ROWSREAD = new AppsCreateScopes('rows.read');
        }
        return self::$ROWSREAD;
    }
    public static function ROWSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$ROWSWRITE)) {
            self::$ROWSWRITE = new AppsCreateScopes('rows.write');
        }
        return self::$ROWSWRITE;
    }
    public static function FILESREAD(): AppsCreateScopes
    {
        if (!isset(self::$FILESREAD)) {
            self::$FILESREAD = new AppsCreateScopes('files.read');
        }
        return self::$FILESREAD;
    }
    public static function FILESWRITE(): AppsCreateScopes
    {
        if (!isset(self::$FILESWRITE)) {
            self::$FILESWRITE = new AppsCreateScopes('files.write');
        }
        return self::$FILESWRITE;
    }
    public static function BUCKETSREAD(): AppsCreateScopes
    {
        if (!isset(self::$BUCKETSREAD)) {
            self::$BUCKETSREAD = new AppsCreateScopes('buckets.read');
        }
        return self::$BUCKETSREAD;
    }
    public static function BUCKETSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$BUCKETSWRITE)) {
            self::$BUCKETSWRITE = new AppsCreateScopes('buckets.write');
        }
        return self::$BUCKETSWRITE;
    }
    public static function FUNCTIONSREAD(): AppsCreateScopes
    {
        if (!isset(self::$FUNCTIONSREAD)) {
            self::$FUNCTIONSREAD = new AppsCreateScopes('functions.read');
        }
        return self::$FUNCTIONSREAD;
    }
    public static function FUNCTIONSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$FUNCTIONSWRITE)) {
            self::$FUNCTIONSWRITE = new AppsCreateScopes('functions.write');
        }
        return self::$FUNCTIONSWRITE;
    }
    public static function SITESREAD(): AppsCreateScopes
    {
        if (!isset(self::$SITESREAD)) {
            self::$SITESREAD = new AppsCreateScopes('sites.read');
        }
        return self::$SITESREAD;
    }
    public static function SITESWRITE(): AppsCreateScopes
    {
        if (!isset(self::$SITESWRITE)) {
            self::$SITESWRITE = new AppsCreateScopes('sites.write');
        }
        return self::$SITESWRITE;
    }
    public static function INTEGRATIONSREAD(): AppsCreateScopes
    {
        if (!isset(self::$INTEGRATIONSREAD)) {
            self::$INTEGRATIONSREAD = new AppsCreateScopes('integrations.read');
        }
        return self::$INTEGRATIONSREAD;
    }
    public static function INTEGRATIONSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$INTEGRATIONSWRITE)) {
            self::$INTEGRATIONSWRITE = new AppsCreateScopes('integrations.write');
        }
        return self::$INTEGRATIONSWRITE;
    }
    public static function CUBESREAD(): AppsCreateScopes
    {
        if (!isset(self::$CUBESREAD)) {
            self::$CUBESREAD = new AppsCreateScopes('cubes.read');
        }
        return self::$CUBESREAD;
    }
    public static function CUBESWRITE(): AppsCreateScopes
    {
        if (!isset(self::$CUBESWRITE)) {
            self::$CUBESWRITE = new AppsCreateScopes('cubes.write');
        }
        return self::$CUBESWRITE;
    }
    public static function LOGREAD(): AppsCreateScopes
    {
        if (!isset(self::$LOGREAD)) {
            self::$LOGREAD = new AppsCreateScopes('log.read');
        }
        return self::$LOGREAD;
    }
    public static function LOGWRITE(): AppsCreateScopes
    {
        if (!isset(self::$LOGWRITE)) {
            self::$LOGWRITE = new AppsCreateScopes('log.write');
        }
        return self::$LOGWRITE;
    }
    public static function EXECUTIONREAD(): AppsCreateScopes
    {
        if (!isset(self::$EXECUTIONREAD)) {
            self::$EXECUTIONREAD = new AppsCreateScopes('execution.read');
        }
        return self::$EXECUTIONREAD;
    }
    public static function EXECUTIONWRITE(): AppsCreateScopes
    {
        if (!isset(self::$EXECUTIONWRITE)) {
            self::$EXECUTIONWRITE = new AppsCreateScopes('execution.write');
        }
        return self::$EXECUTIONWRITE;
    }
    public static function LOCALEREAD(): AppsCreateScopes
    {
        if (!isset(self::$LOCALEREAD)) {
            self::$LOCALEREAD = new AppsCreateScopes('locale.read');
        }
        return self::$LOCALEREAD;
    }
    public static function AVATARSREAD(): AppsCreateScopes
    {
        if (!isset(self::$AVATARSREAD)) {
            self::$AVATARSREAD = new AppsCreateScopes('avatars.read');
        }
        return self::$AVATARSREAD;
    }
    public static function HEALTHREAD(): AppsCreateScopes
    {
        if (!isset(self::$HEALTHREAD)) {
            self::$HEALTHREAD = new AppsCreateScopes('health.read');
        }
        return self::$HEALTHREAD;
    }
    public static function PROVIDERSREAD(): AppsCreateScopes
    {
        if (!isset(self::$PROVIDERSREAD)) {
            self::$PROVIDERSREAD = new AppsCreateScopes('providers.read');
        }
        return self::$PROVIDERSREAD;
    }
    public static function PROVIDERSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$PROVIDERSWRITE)) {
            self::$PROVIDERSWRITE = new AppsCreateScopes('providers.write');
        }
        return self::$PROVIDERSWRITE;
    }
    public static function MESSAGESREAD(): AppsCreateScopes
    {
        if (!isset(self::$MESSAGESREAD)) {
            self::$MESSAGESREAD = new AppsCreateScopes('messages.read');
        }
        return self::$MESSAGESREAD;
    }
    public static function MESSAGESWRITE(): AppsCreateScopes
    {
        if (!isset(self::$MESSAGESWRITE)) {
            self::$MESSAGESWRITE = new AppsCreateScopes('messages.write');
        }
        return self::$MESSAGESWRITE;
    }
    public static function TOPICSREAD(): AppsCreateScopes
    {
        if (!isset(self::$TOPICSREAD)) {
            self::$TOPICSREAD = new AppsCreateScopes('topics.read');
        }
        return self::$TOPICSREAD;
    }
    public static function TOPICSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$TOPICSWRITE)) {
            self::$TOPICSWRITE = new AppsCreateScopes('topics.write');
        }
        return self::$TOPICSWRITE;
    }
    public static function SUBSCRIBERSREAD(): AppsCreateScopes
    {
        if (!isset(self::$SUBSCRIBERSREAD)) {
            self::$SUBSCRIBERSREAD = new AppsCreateScopes('subscribers.read');
        }
        return self::$SUBSCRIBERSREAD;
    }
    public static function SUBSCRIBERSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$SUBSCRIBERSWRITE)) {
            self::$SUBSCRIBERSWRITE = new AppsCreateScopes('subscribers.write');
        }
        return self::$SUBSCRIBERSWRITE;
    }
    public static function TARGETSREAD(): AppsCreateScopes
    {
        if (!isset(self::$TARGETSREAD)) {
            self::$TARGETSREAD = new AppsCreateScopes('targets.read');
        }
        return self::$TARGETSREAD;
    }
    public static function TARGETSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$TARGETSWRITE)) {
            self::$TARGETSWRITE = new AppsCreateScopes('targets.write');
        }
        return self::$TARGETSWRITE;
    }
    public static function RULESREAD(): AppsCreateScopes
    {
        if (!isset(self::$RULESREAD)) {
            self::$RULESREAD = new AppsCreateScopes('rules.read');
        }
        return self::$RULESREAD;
    }
    public static function RULESWRITE(): AppsCreateScopes
    {
        if (!isset(self::$RULESWRITE)) {
            self::$RULESWRITE = new AppsCreateScopes('rules.write');
        }
        return self::$RULESWRITE;
    }
    public static function MIGRATIONSREAD(): AppsCreateScopes
    {
        if (!isset(self::$MIGRATIONSREAD)) {
            self::$MIGRATIONSREAD = new AppsCreateScopes('migrations.read');
        }
        return self::$MIGRATIONSREAD;
    }
    public static function MIGRATIONSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$MIGRATIONSWRITE)) {
            self::$MIGRATIONSWRITE = new AppsCreateScopes('migrations.write');
        }
        return self::$MIGRATIONSWRITE;
    }
    public static function VCSREAD(): AppsCreateScopes
    {
        if (!isset(self::$VCSREAD)) {
            self::$VCSREAD = new AppsCreateScopes('vcs.read');
        }
        return self::$VCSREAD;
    }
    public static function VCSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$VCSWRITE)) {
            self::$VCSWRITE = new AppsCreateScopes('vcs.write');
        }
        return self::$VCSWRITE;
    }
    public static function ASSISTANTREAD(): AppsCreateScopes
    {
        if (!isset(self::$ASSISTANTREAD)) {
            self::$ASSISTANTREAD = new AppsCreateScopes('assistant.read');
        }
        return self::$ASSISTANTREAD;
    }
    public static function TOKENSREAD(): AppsCreateScopes
    {
        if (!isset(self::$TOKENSREAD)) {
            self::$TOKENSREAD = new AppsCreateScopes('tokens.read');
        }
        return self::$TOKENSREAD;
    }
    public static function TOKENSWRITE(): AppsCreateScopes
    {
        if (!isset(self::$TOKENSWRITE)) {
            self::$TOKENSWRITE = new AppsCreateScopes('tokens.write');
        }
        return self::$TOKENSWRITE;
    }
}
