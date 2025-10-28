<?php

declare(strict_types=1);

namespace Akipe\DirectoryWays\WebDAV;

use Sabre\CardDAV\AddressBookRoot;
use Sabre\DAV\Server;
use Sabre\DAVACL\PrincipalCollection;
use Sabre\DAV\Auth\Plugin as AuthPlugin;
use Sabre\DAV\Browser\Plugin as BrowserPlugin;
use Sabre\CardDAV\Plugin as CardDAVPlugin;
use Sabre\DAVACL\Plugin as DAVACLPlugin;
use Sabre\DAV\Sync\Plugin as SyncPlugin;
use Akipe\DirectoryWays\Contact;
use Akipe\DirectoryWays\WebDAV\LDAPBackend\ACLBackend;
use Akipe\DirectoryWays\WebDAV\LDAPBackend\AuthBackend;
use Akipe\DirectoryWays\WebDAV\LDAPBackend\CardDAVBackend;

final class ServerDAV
{
    public const BASE_URI = '/';

    private Server $server;

    /**
     * @param  Contact[] $listContacts
     * @return void
     */
    public function __construct(array $listContacts)
    {
        $authBackend = new AuthBackend();
        $principalBackend = new ACLBackend();
        $carddavBackend = new CardDAVBackend($listContacts);

        $nodes = [
            new PrincipalCollection($principalBackend),
            new AddressBookRoot($principalBackend, $carddavBackend),
        ];

        $this->server = new Server($nodes);
        $this->server->setBaseUri(self::BASE_URI);

        $this->server->addPlugin(new AuthPlugin($authBackend));
        $this->server->addPlugin(new BrowserPlugin());
        $this->server->addPlugin(new CardDAVPlugin());
        $this->server->addPlugin(new DAVACLPlugin());
        $this->server->addPlugin(new SyncPlugin());
    }

    public function start(): void
    {
        $this->server->start();
    }
}
