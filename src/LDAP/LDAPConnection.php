<?php

declare(strict_types=1);

namespace Akipe\LdapCarddavNew\LDAP;

use Exception;
use LDAP\Connection;

use const LDAP_OPT_PROTOCOL_VERSION;
use const LDAP_OPT_REFERRALS;

final class LDAPConnection
{
    public const OPTION_PROTOCOL_VERSION = 3;
    public const OPTION_FOLLOW_SERVER_REFERRALS = 0;
    public const ATTRIBUTES_SEARCHED = [
        'samaccountname',
        'sn',
        'cn',
        'userAccountControl',
        'ProtectedFromAccidentalDeletion',
        'dn',
        'givenname',
        'description',
        'title',
        'mail',
        'createTimestamp',
        'modifyTimestamp',
        'entryUUID',
        'entryDN',
        'entryCSN',
        'jpegphoto',
        'objectclass',
        'displayname',
        'employeetype',
        'ou',
        'uid',
        'userpassword',
    ];
    private Connection|false $connection;

    public function __construct(
        string $uri,
        string $dnBind,
        string $passwordBind
    ) {
        $this->connection = false;

        $this->connect(
            $uri,
            $dnBind,
            $passwordBind,
        );
    }

    public function __destruct()
    {
        $this->disconnect();
    }

    public function connect(
        string $uri,
        string $dnBind,
        string $passwordBind,
    ): self {
        $connection = ldap_connect($uri);

        if (!$connection) {
            throw new Exception('No connection');
        }

        ldap_set_option(
            $connection,
            LDAP_OPT_PROTOCOL_VERSION,
            self::OPTION_PROTOCOL_VERSION,
        );
        ldap_set_option(
            $connection,
            LDAP_OPT_REFERRALS,
            self::OPTION_FOLLOW_SERVER_REFERRALS,
        );

        $ldap_bind = ldap_bind(
            $connection,
            $dnBind,
            $passwordBind,
        )
            || exit('Could not bind the LDAP server');

        $this->connection = $connection;

        return $this;
    }

    public function search(
        string $base,
        string $filter,
        array $attributes = self::ATTRIBUTES_SEARCHED
    ): array|false {
        $result = ldap_search(
            $this->connection,
            $base,
            $filter,
            $attributes,
        );

        if (!$result) {
            echo 'Error';

            ldap_error($this->connection);
            ldap_unbind($this->connection);

            exit;
        }

        $entries = ldap_get_entries(
            $this->connection,
            $result,
        );

        if ($entries['count'] <= 0) {
            return false;
        }

        return $entries;
    }

    public function disconnect(): void
    {
        ldap_unbind($this->connection);
        $this->connection = false;
    }
}
