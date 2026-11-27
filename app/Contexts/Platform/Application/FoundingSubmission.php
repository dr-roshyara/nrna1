<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application;

/**
 * PBDIGIT-419 S-6c-1 (I-TDD-02 §9.2 step 6a, B2; D-166; D-433 Q-5): what the counterparty, as messenger, submits for
 * founding step 6 — the founding documents (category B: the statutes and the competent body's decision naming the
 * registrar, each with the fingerprint the application was made with) and the registrar's delivery address
 * (category A). It is held IN MEMORY only: never stored centrally, never logged, never printed (`__debugInfo`,
 * `jsonSerialize` show references only). The address is used once, to deliver the registrar's code (§9.2 6d).
 *
 * `registrarOffice` and `registrarFrom` come from the founding decision (the office it names and the day the registrar
 * takes it up); they are recorded by Governance as evidence (D-148), not decided here.
 */
final readonly class FoundingSubmission implements \JsonSerializable
{
    /**
     * @param list<array{ref: string, mediaType: string, bytes: string, expectedFingerprint: string}> $documents
     */
    private function __construct(
        public array $documents,
        public string $statutesRef,
        public string $namingDecisionRef,
        public string $registrarOffice,
        public string $registrarFrom,
        public string $registrarAddress,
    ) {
    }

    /**
     * @param list<array{ref: string, mediaType: string, bytes: string, expectedFingerprint: string}> $documents
     */
    public static function of(array $documents, string $statutesRef, string $namingDecisionRef, string $registrarOffice, string $registrarFrom, string $registrarAddress): self
    {
        $refs = [];
        foreach ($documents as $d) {
            foreach (['ref', 'mediaType', 'bytes', 'expectedFingerprint'] as $field) {
                if (!isset($d[$field]) || !is_string($d[$field]) || $d[$field] === '') {
                    throw new \InvalidArgumentException("A submitted founding document needs a non-empty {$field}.");
                }
            }
            if (isset($refs[$d['ref']])) {
                throw new \InvalidArgumentException('Each submitted founding document has its own reference.');
            }
            $refs[$d['ref']] = true;
        }
        foreach (['statutes' => $statutesRef, 'naming decision' => $namingDecisionRef] as $what => $ref) {
            if (!isset($refs[$ref])) {
                throw new \InvalidArgumentException("The {$what} must be among the submitted documents.");
            }
        }
        if (trim($registrarOffice) === '') {
            throw new \InvalidArgumentException('The founding decision names the registrar\'s office.');
        }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $registrarFrom);
        if ($date === false || $date->format('Y-m-d') !== $registrarFrom) {
            throw new \InvalidArgumentException('The registrar\'s start is a calendar date, YYYY-MM-DD.');
        }
        if (filter_var($registrarAddress, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('The registrar\'s delivery address is not an e-mail address.');
        }

        return new self(array_values($documents), $statutesRef, $namingDecisionRef, $registrarOffice, $registrarFrom, $registrarAddress);
    }

    /** @return array<string, mixed> references only: no bytes, no address */
    public function __debugInfo(): array
    {
        return $this->jsonSerialize();
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return [
            'documents' => array_map(static fn (array $d): string => $d['ref'], $this->documents),
            'statutesRef' => $this->statutesRef,
            'namingDecisionRef' => $this->namingDecisionRef,
            'registrarOffice' => $this->registrarOffice,
            'registrarFrom' => $this->registrarFrom,
        ];
    }
}
