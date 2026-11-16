<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

use InvalidArgumentException;

/**
 * PBDIGIT-359 (D-252): Ed25519 over the manifest's EXACT bytes, with PHP's built-in sodium. Signing happens only on the
 * Human Arb Chief's machine (`platform:migrations:sign`); the deployed application only verifies. Keys and signatures
 * travel as base64. Error messages never contain key material.
 */
final class ManifestSigner
{
    public static function sign(string $bytes, string $secretKeyBase64): string
    {
        $secret = base64_decode(trim($secretKeyBase64), true);
        if ($secret === false || strlen($secret) !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES) {
            throw new InvalidArgumentException('the signing key is not a base64 Ed25519 secret key');
        }
        try {
            return base64_encode(sodium_crypto_sign_detached($bytes, $secret));
        } finally {
            sodium_memzero($secret);
        }
    }

    public static function verify(string $bytes, string $signatureBase64, string $publicKeyBase64): bool
    {
        $public = base64_decode(trim($publicKeyBase64), true);
        $signature = base64_decode(trim($signatureBase64), true);
        if ($public === false || strlen($public) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
            || $signature === false || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) {
            return false;
        }

        return sodium_crypto_sign_verify_detached($signature, $bytes, $public);
    }

    public static function isPublicKey(?string $publicKeyBase64): bool
    {
        if ($publicKeyBase64 === null) {
            return false;
        }
        $public = base64_decode(trim($publicKeyBase64), true);

        return $public !== false && strlen($public) === SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES;
    }
}
