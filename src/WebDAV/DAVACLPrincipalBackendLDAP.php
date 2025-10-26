<?php

declare(strict_types=1);

namespace Akipe\LdapCarddavNew\WebDAV;

use Sabre\DAV;
use Sabre\DAV\MkCol;
use Sabre\DAVACL\PrincipalBackend\AbstractBackend;

final class DAVACLPrincipalBackendLDAP extends AbstractBackend
{
    protected $fieldMap = [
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
    ): void {
    }

    public function findByUri($uri, $principalPrefix): void
    {
    }

    public function getGroupMemberSet($principal): void
    {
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

    public function setGroupMemberSet($principal, array $members): void
    {
    }

    public function createPrincipal($path, MkCol $mkCol): void
    {
    }
}
