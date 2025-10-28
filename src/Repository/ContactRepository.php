<?php

declare(strict_types=1);

namespace Akipe\DirectoryWays\Repository;

use Akipe\DirectoryWays\ContactBuilder;
use Akipe\DirectoryWays\LDAP\LDAPConnection;
use Akipe\DirectoryWays\LDAP\LDAPAttributes;
use Akipe\DirectoryWays\Contact;

final class ContactRepository
{
    private ContactBuilder $contactBuilder;

    public function __construct(
        private LDAPConnection $ldapConnection,
        private string $baseDC,
    ) {
        $this->contactBuilder = new ContactBuilder();
    }

    /**
     * @return null|Contact[]
     */
    public function getContacts(): ?array
    {
        $entries = $this->ldapConnection->search(
            $this->baseDC,
            '(objectClass=' . LDAPAttributes::OBJECT_PERSON . ')',
        );

        if (!$entries) {
            return null;
        }

        return $this->contactBuilder->entriesFromLdap($entries);
    }

    public function getContactByCN(string $cn): ?Contact
    {
        $entries = $this->ldapConnection->search(
            $this->baseDC,
            '(&(objectClass=' . LDAPAttributes::OBJECT_PERSON . ')(cn=' . $cn . '))',
        );

        if (!$entries) {
            return null;
        }

        return $this->contactBuilder->entriesFromLdap($entries)[0];
    }

    public function getContactByEntryDN(string $dn): mixed
    {
        $entries = $this->ldapConnection->search(
            $dn,
            '(objectClass=' . LDAPAttributes::OBJECT_PERSON . ')',
        );

        if (!$entries) {
            return null;
        }

        return $this->contactBuilder->entriesFromLdap($entries)[0];
    }
}
