<?php

declare(strict_types=1);

namespace Akipe\LdapCarddavNew;

class DotEnv
{
    private string $path;

    function __construct($path)
    {
        $this->path = $path;
    }

    public function load()
    {
        foreach (parse_ini_file($this->path) as $key => $value) {
            $_ENV[$key] = $value;
        }
    }
}
