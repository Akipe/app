<?php

declare(strict_types=1);

use Akipe\DirectoryWays\ContactBuilder;
use Akipe\DirectoryWays\LDAP\LDAPConnection;
use Akipe\DirectoryWays\Utils\DotEnv;
use Akipe\DirectoryWays\WebDAV\ServerDAV;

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

$webDavServer = new ServerDAV($listContacts);
$webDavServer->start();
