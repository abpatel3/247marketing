<?php

namespace App\Models\Concerns;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

trait HasEncryptedRouteKey
{
    public function getRouteKey(): mixed
    {
        $key = $this->getAttribute($this->getRouteKeyName());

        if ($key === null || $key === '') {
            return $key;
        }

        return static::encryptRouteKey((string) $key);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field !== null) {
            return parent::resolveRouteBinding($value, $field);
        }

        $decrypted = static::decryptRouteKey((string) $value);

        if ($decrypted === null) {
            return null;
        }

        return $this->where($this->getRouteKeyName(), $decrypted)->first();
    }

    public static function encryptRouteKey(string $value): string
    {
        $encrypted = Crypt::encryptString($value);

        return rtrim(strtr(base64_encode($encrypted), '+/', '-_'), '=');
    }

    public static function decryptRouteKey(string $token): ?string
    {
        try {
            $padded = strtr($token, '-_', '+/');
            $remainder = strlen($padded) % 4;

            if ($remainder > 0) {
                $padded .= str_repeat('=', 4 - $remainder);
            }

            $decoded = base64_decode($padded, true);

            if ($decoded === false || $decoded === '') {
                return null;
            }

            return Crypt::decryptString($decoded);
        } catch (DecryptException) {
            return null;
        }
    }
}
