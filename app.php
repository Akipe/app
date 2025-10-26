<?php

declare(strict_types=1);

use Akipe\LdapCarddavNew\ContactBuilder;
use Akipe\LdapCarddavNew\LDAP\LDAPConnection;
use Akipe\LdapCarddavNew\Utils\DotEnv;
use Akipe\LdapCarddavNew\WebDAV\WebDAVServer;

require __DIR__ . '/vendor/autoload.php';

date_default_timezone_set('Europe/Paris');

$dotEnv = new DotEnv(__DIR__ . '/config/.env');
$dotEnv->load();

$ldapConnection = new LDAPConnection(
    $_ENV['APP_LDAP_URI'],
    $_ENV['APP_LDAP_DN'],
    $_ENV['APP_LDAP_PASSWORD'],
);

$entries = $ldapConnection->search(
    'dc=planetexpress,dc=com',
    '(objectClass=inetOrgPerson)',
);

if (!$entries) {
    echo 'pas de résultat';
}

$listContacts = new ContactBuilder()->entriesFromLdap($entries);

$webDavServer = new WebDAVServer($listContacts);
$webDavServer->start();
