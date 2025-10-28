<?php

declare(strict_types=1);

namespace Akipe\DirectoryWays;

use Akipe\DirectoryWays\LDAP\LDAPAttributes;

final class ContactBuilder
{
    public function entryFromLdap(array $entry): Contact
    {
        $contact = new Contact(
            LDAPAttributes::getId($entry) ?? 'id',
            LDAPAttributes::getValue($entry, LDAPAttributes::FIRST_NAME) ?? 'firstname',
            LDAPAttributes::getValue($entry, LDAPAttributes::LAST_NAME) ?? 'lastname',
            LDAPAttributes::getValue($entry, LDAPAttributes::EMAIL),
            LDAPAttributes::getValue($entry, LDAPAttributes::PHOTO),
            LDAPAttributes::getValue($entry, LDAPAttributes::TITLE),
            LDAPAttributes::getValue($entry, LDAPAttributes::DESCRIPTION),
            LDAPAttributes::getValue($entry, LDAPAttributes::DISPLAY_NAME),
            LDAPAttributes::getValue($entry, LDAPAttributes::OBJECT_CLASS),
            LDAPAttributes::getValue($entry, LDAPAttributes::EMPLOYEE_TYPE),
            LDAPAttributes::getValue($entry, LDAPAttributes::OU),
            LDAPAttributes::getValue($entry, LDAPAttributes::UID),
            LDAPAttributes::getValue($entry, LDAPAttributes::UUID),
            LDAPAttributes::getValue($entry, LDAPAttributes::PASSWORD),
            LDAPAttributes::getValue($entry, LDAPAttributes::DATE_CREATION),
            LDAPAttributes::getValue($entry, LDAPAttributes::DATE_MODIFICATION),
        );

        return $contact;
    }

    /**
     * @param  array     $entries
     * @return Contact[]
     */
    public function entriesFromLdap(array $entries): array
    {
        /** @var Contact[] $listContacts */
        $listContacts = [];

        foreach ($entries as $entry) {
            if (is_array($entry)) {
                array_push($listContacts, $this->entryFromLdap($entry));
            }
        }

        return $listContacts;
    }
}
