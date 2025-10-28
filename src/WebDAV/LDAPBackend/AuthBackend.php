<?php

declare(strict_types=1);

namespace Akipe\DirectoryWays\WebDAV\LDAPBackend;

use Sabre\DAV\Auth\Backend\AbstractDigest;

// https://github.com/sabre-io/dav/blob/master/lib/DAV/Auth/Backend/BackendInterface.php
// https://github.com/sabre-io/dav/blob/master/lib/DAV/Auth/Backend/AbstractDigest.php
final class AuthBackend extends AbstractDigest
{
    public function __construct()
    {
    }

    /**
     * Returns the digest hash for a user.
     *
     * @param string $realm
     * @param string $username
     *
     * @return string|null
     *                     md5('admin:SabreDAV:admin'); // user: admin ; pass: admin
     */
    public function getDigestHash($realm, $username)
    {
        if (empty($realm) || empty($username)) {
            return null;
        }

        return md5('admin:SabreDAV:admin');
    }
}
