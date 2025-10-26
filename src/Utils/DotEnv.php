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
        $parsedEnvFile = parse_ini_file($this->path);

        if (!empty($parsedEnvFile)) {
            foreach ($parsedEnvFile as $key => $value) {
                $_ENV[$key] = $value;
            }
        }
    }
}
