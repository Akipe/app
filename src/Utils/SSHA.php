<?php

declare(strict_types=1);

namespace Akipe\LdapCarddavNew\Utils;

// https://gitlab.adullact.net/prodige/bdl_prodige_core/-/blob/5.0.121/Services/PasswordEncoder.php
final class SSHA
{
    public const SALT_ALLOWED_CHARACTERS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    public const SALT_MULTIPLIER_CHAR_PATTERN = 4;
    public const SALT_SIZE = 4;

    public function encode(string $password): string
    {
        $salt = self::generateSalt();

        return self::hashPasswordWithSalt($password, $salt);
    }

    public static function check(string $plainTextPassword, string $hashedPassword): bool
    {
        $salt = self::extractSaltFrom($hashedPassword);
        $plainTextPasswordHashed = self::hashPasswordWithSalt(
            $plainTextPassword,
            $salt
        );

        return $plainTextPasswordHashed === $hashedPassword;
    }

    private static function generateSalt(): string
    {
        return substr(
            str_shuffle(
                str_repeat(
                    self::SALT_ALLOWED_CHARACTERS,
                    self::SALT_MULTIPLIER_CHAR_PATTERN
                )
            ),
            0,
            self::SALT_SIZE
        );
    }

    private static function extractSaltFrom(string $hashedPassword): string
    {
        if (empty($hashedPassword)) {
            return '';
        }

        $passwordSaltBase64Decode = base64_decode(
            substr($hashedPassword, 6),
            true
        );

        if (empty($passwordSaltBase64Decode)) {
            return '';
        }

        return substr(
            $passwordSaltBase64Decode,
            20
        );
    }

    private static function hashPasswordWithSalt(string $password, string $salt): string
    {
        return '{SSHA}' .
            base64_encode(
                sha1($password . $salt, true) . $salt
            );
    }
}
