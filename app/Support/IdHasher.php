<?php

namespace App\Support;

use InvalidArgumentException;

class IdHasher
{
    private const ALPHABET = '0123456789abcdefghijklmnopqrstuvwxyz';

    private const HASH_LENGTH = 11;

    private const MAX_PAYLOAD_INT = 0x00FFFFFFFFFFFFFF;

    public static function encode(int $id, string $scope = 'default'): string
    {
        if ($id <= 0 || $id > 0xFFFFFFFF) {
            throw new InvalidArgumentException('ID must be between 1 and 4294967295.');
        }

        $key = self::signingKey();
        $tag = substr(hash_hmac('sha256', "tag:{$scope}:{$id}", $key, true), 0, 3);
        $mask = substr(hash_hmac('sha256', "stream:{$scope}:{$tag}", $key, true), 0, 4);
        $payload = $tag . (pack('N', $id) ^ $mask);

        $number = unpack('J', "\x00" . $payload)[1];

        return self::encodeBase36($number);
    }

    public static function decode(string $hash, string $scope = 'default'): ?int
    {
        if (preg_match('/^[0-9a-z]{' . self::HASH_LENGTH . '}$/', $hash) !== 1) {
            return null;
        }

        $number = self::decodeBase36($hash);
        if ($number === null || $number > self::MAX_PAYLOAD_INT) {
            return null;
        }

        $payload = substr(pack('J', $number), 1, 7);
        $tag = substr($payload, 0, 3);
        $obfuscated = substr($payload, 3, 4);

        $key = self::signingKey();
        $mask = substr(hash_hmac('sha256', "stream:{$scope}:{$tag}", $key, true), 0, 4);
        $id = unpack('N', $obfuscated ^ $mask)[1];

        if ($id <= 0) {
            return null;
        }

        $expectedTag = substr(hash_hmac('sha256', "tag:{$scope}:{$id}", $key, true), 0, 3);

        return hash_equals($expectedTag, $tag) ? $id : null;
    }

    private static function encodeBase36(int $number): string
    {
        $chars = array_fill(0, self::HASH_LENGTH, '0');

        for ($i = self::HASH_LENGTH - 1; $i >= 0; $i--) {
            $chars[$i] = self::ALPHABET[$number % 36];
            $number = intdiv($number, 36);
        }

        return implode('', $chars);
    }

    private static function decodeBase36(string $hash): ?int
    {
        $number = 0;

        for ($i = 0; $i < self::HASH_LENGTH; $i++) {
            $digit = strpos(self::ALPHABET, $hash[$i]);
            if ($digit === false) {
                return null;
            }

            if ($number > intdiv(self::MAX_PAYLOAD_INT - $digit, 36)) {
                return null;
            }

            $number = ($number * 36) + $digit;
        }

        return $number;
    }

    private static function signingKey(): string
    {
        $rawKey = (string) config('app.key');

        if ($rawKey === '') {
            return (string) config('app.name', 'laravel');
        }

        if (str_starts_with($rawKey, 'base64:')) {
            $decoded = base64_decode(substr($rawKey, 7), true);
            if ($decoded !== false && $decoded !== '') {
                return $decoded;
            }
        }

        return $rawKey;
    }
}
