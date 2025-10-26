<?php

declare(strict_types=1);

namespace Akipe\LdapCarddavNew\WebDAV;

use Sabre\DAV;
use Sabre\DAV\MkCol;
use Sabre\DAVACL\PrincipalBackend\AbstractBackend;

final class DAVACLPrincipalBackendLDAP extends AbstractBackend
{
    protected array $fieldMap = [
        '{DAV:}displayname' => [
            'dbField' => 'displayname',
        ],
        '{http://sabredav.org/ns}email-address' => [
            'dbField' => 'email',
        ],
    ];

    public function __construct()
    {
    }

    public function getPrincipalsByPrefix($prefixPath)
    {
        return  [
            0 => [
                'uri' => 'principals/admin',
                '{DAV:}displayname' => 'Administrator',
                '{http://sabredav.org/ns}email-address' => 'admin@example.org',
            ],
        ];
    }

    public function getPrincipalByPath($path)
    {
        return  [
            'id' => '1',
            'uri' => 'principals/admin',
            '{DAV:}displayname' => 'Administrator',
            '{http://sabredav.org/ns}email-address' => 'admin@example.org',
        ];
    }

    public function updatePrincipal($path, DAV\PropPatch $propPatch): void
    {
    }

    public function searchPrincipals(
        $prefixPath,
        array $searchProperties,
        $test = 'allof'
    ) {
        return [];
    }

    public function findByUri($uri, $principalPrefix)
    {
        return null;
    }

    public function getGroupMemberSet($principal)
    {
        return [];
    }

    public function getGroupMembership($principal)
    {
        return  [
            'id' => '1',
            'uri' => 'principals/admin',
            '{DAV:}displayname' => 'Administrator',
            '{http://sabredav.org/ns}email-address' => 'admin@example.org',
        ];
    }

    public function setGroupMemberSet(mixed $principal, array $members): void
    {
    }

    public function createPrincipal(string $path, MkCol $mkCol): void
    {
    }
}
