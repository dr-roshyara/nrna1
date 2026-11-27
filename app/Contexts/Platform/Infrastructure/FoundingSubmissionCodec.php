<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure;

use App\Contexts\Platform\Application\FoundingSubmission;

/**
 * PBDIGIT-419 S-6c-1 (D-433 Q-4; I-TDD-02 §9.4): how a founding submission travels to the dedicated provisioning
 * process — JSON on the child's STANDARD INPUT (bytes base64-encoded), in memory only: never a file, a queue payload,
 * a command-line argument or an environment variable (those are visible to other processes and logs).
 * Decoding re-validates through FoundingSubmission::of.
 */
final class FoundingSubmissionCodec
{
    public static function encode(FoundingSubmission $s): string
    {
        return json_encode([
            'documents' => array_map(static fn (array $d): array => [
                'ref' => $d['ref'], 'mediaType' => $d['mediaType'], 'bytes' => base64_encode($d['bytes']), 'expectedFingerprint' => $d['expectedFingerprint'],
            ], $s->documents()),
            'statutesRef' => $s->statutesRef,
            'namingDecisionRef' => $s->namingDecisionRef,
            'registrarOffice' => $s->registrarOffice,
            'registrarFrom' => $s->registrarFrom,
            'registrarAddress' => $s->registrarAddress(),
        ], JSON_THROW_ON_ERROR);
    }

    public static function decode(string $json): FoundingSubmission
    {
        try {
            $v = json_decode($json, true, 8, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new \InvalidArgumentException('The founding submission on standard input is not valid JSON.');
        }
        if (!is_array($v) || !is_array($v['documents'] ?? null)) {
            throw new \InvalidArgumentException('The founding submission on standard input is malformed.');
        }
        $documents = [];
        foreach ($v['documents'] as $d) {
            $bytes = is_array($d) && is_string($d['bytes'] ?? null) ? base64_decode($d['bytes'], true) : false;
            if ($bytes === false) {
                throw new \InvalidArgumentException('A founding document on standard input is malformed.');
            }
            $documents[] = ['ref' => (string) ($d['ref'] ?? ''), 'mediaType' => (string) ($d['mediaType'] ?? ''), 'bytes' => $bytes,
                'expectedFingerprint' => (string) ($d['expectedFingerprint'] ?? '')];
        }

        return FoundingSubmission::of($documents, (string) ($v['statutesRef'] ?? ''), (string) ($v['namingDecisionRef'] ?? ''),
            (string) ($v['registrarOffice'] ?? ''), (string) ($v['registrarFrom'] ?? ''), (string) ($v['registrarAddress'] ?? ''));
    }
}
