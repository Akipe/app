<?php

declare(strict_types=1);

namespace Akipe\DirectoryWays\LDAP;

use DateTimeImmutable;

final class LDAPAttributes
{
    public const ID = 'dn';
    public const FIRST_NAME = 'givenname';
    public const CN = 'cn';
    public const LAST_NAME = 'sn';
    public const DESCRIPTION = 'description';
    public const TITLE = 'title';
    public const EMAIL = 'mail';
    public const PHOTO = 'jpegphoto';
    public const OBJECT_CLASS = 'objectclass';
    public const DISPLAY_NAME = 'displayname';
    public const EMPLOYEE_TYPE = 'employeetype';
    public const OU = 'ou';
    public const UID = 'uid';
    public const UUID = 'entryuuid';
    public const PASSWORD = 'userpassword';
    public const DATE_CREATION = 'createtimestamp';
    public const DATE_MODIFICATION = 'modifytimestamp';
    public const OBJECT_PERSON = 'person';

    public static function getId(array $ldapEntry): ?string
    {
        if (!is_string($ldapEntry[self::ID])) {
            return null;
        }

        return (string) ($ldapEntry[self::ID]);
    }

    public static function getValue(array $ldapEntry, string $attribute): ?string
    {
        if (
            !is_array($ldapEntry[$attribute]) ||
            empty($ldapEntry[$attribute][0])
        ) {
            return null;
        }

        if (!is_string($ldapEntry[$attribute][0])) {
            return null;
        }

        return (string) $ldapEntry[$attribute][0];
    }

    public static function castTimestampToDateTime(
        string $timestamp
    ): DateTimeImmutable|false {
        // 20251025203840Z
        return DateTimeImmutable::createFromFormat(
            'YmjHis',
            str_replace('Z', '', $timestamp)
        );
    }
}
