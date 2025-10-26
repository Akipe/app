<?php

declare(strict_types=1);

namespace Akipe\LdapCarddavNewTest\Utils;

use Akipe\LdapCarddavNew\Utils\SSHA;
use PHPUnit\Framework\TestCase;

final class SSHATest extends TestCase
{
    public function testIsPasswordCorrect(): void
    {
        $plainTextPassword = '&2test0IfSSHAisWorking!';
        $hashedPassword = '{SSHA}Y99lAOIO/JSaXa2SeTe/ZYzv74C2IyyL';

        $ssha = new SSHA();

        $this->assertTrue($ssha->check($plainTextPassword, $hashedPassword));
    }

    public function testIsPasswordIncorrect(): void
    {
        $plainTextPassword = '&2test0If';
        $hashedPassword = '{SSHA}Y99lAOIO/JSaXa2SeTe/ZYzv74C2IyyL';

        $ssha = new SSHA();

        $this->assertFalse($ssha->check($plainTextPassword, $hashedPassword));
    }
}
