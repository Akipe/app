<?php

declare(strict_types=1);

namespace Akipe\LdapCarddavNew\Utils;

final class DotEnv
{
    private string $path;

    public function __construct(string $path)
    {
        $this->path = $path;
    }

    public function load(): void
    {
        foreach (
            parse_ini_file($this->path) as $key => $value
        ) {
            $_ENV[$key] = $value;
        }
    }
}
