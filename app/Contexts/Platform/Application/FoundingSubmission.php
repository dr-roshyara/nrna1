<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application;

/**
 * PBDIGIT-419 S-6c-1 (I-TDD-02 §9.2 step 6a, B2; D-166; D-433 Q-5): what the counterparty, as messenger, submits for
 * founding step 6 — the founding documents (category B: the statutes and the competent body's decision naming the
 * registrar, each with the fingerprint the application was made with) and the registrar's delivery address
 * (category A). It is held IN MEMORY only: never stored centrally, never logged, never printed.
 *
 * Review S6c1-3: the document bytes and the address are NOT properties of this object. They live in a private static
 * WeakMap keyed by it, so var_dump, var_export, print_r, an array cast, get_object_vars and json_encode cannot show them
 * (only references, office and date are properties), and serialising it is refused. They are read through
 * `documents()` and `registrarAddress()` only.
 *
 * `registrarOffice` and `registrarFrom` come from the founding decision (the office it names and the day the registrar
 * takes it up); they are recorded by Governance as evidence (D-148), not decided here.
 */
final class FoundingSubmission implements \JsonSerializable
{
    /** @var \WeakMap<self, array{documents: list<array{ref: string, mediaType: string, bytes: string, expectedFingerprint: string}>, address: string}>|null */
    private static ?\WeakMap $secrets = null;

    /** @param list<string> $refs */
    private function __construct(
        public readonly array $refs,
        public readonly string $statutesRef,
        public readonly string $namingDecisionRef,
        public readonly string $registrarOffice,
        public readonly string $registrarFrom,
    ) {
    }

    /**
     * @param list<array{ref: string, mediaType: string, bytes: string, expectedFingerprint: string}> $documents
     */
    public static function of(#[\SensitiveParameter] array $documents, string $statutesRef, string $namingDecisionRef, string $registrarOffice,
        string $registrarFrom, #[\SensitiveParameter] string $registrarAddress): self
    {
        $refs = [];
        foreach ($documents as $d) {
            foreach (['ref', 'mediaType', 'bytes', 'expectedFingerprint'] as $field) {
                if (!isset($d[$field]) || !is_string($d[$field]) || $d[$field] === '') {
                    throw new \InvalidArgumentException("A submitted founding document needs a non-empty {$field}.");
                }
            }
            if (in_array($d['ref'], $refs, true)) {
                throw new \InvalidArgumentException('Each submitted founding document has its own reference.');
            }
            $refs[] = $d['ref'];
        }
        foreach (['statutes' => $statutesRef, 'naming decision' => $namingDecisionRef] as $what => $ref) {
            if (!in_array($ref, $refs, true)) {
                throw new \InvalidArgumentException("The {$what} must be among the submitted documents.");
            }
        }
        if (trim($registrarOffice) === '') {
            throw new \InvalidArgumentException('The founding decision names the registrar\'s office.');
        }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $registrarFrom);
        if ($date === false || $date->format('Y-m-d') !== $registrarFrom || (int) $date->format('Y') < 1) {
            // review S6c1-10: Governance's Day starts at 0001-01-01 (D-412), so year 0 is refused here
            throw new \InvalidArgumentException('The registrar\'s start is a calendar date from 0001-01-01, YYYY-MM-DD.');
        }
        if (filter_var($registrarAddress, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('The registrar\'s delivery address is not an e-mail address.');
        }

        $s = new self($refs, $statutesRef, $namingDecisionRef, $registrarOffice, $registrarFrom);
        self::$secrets ??= new \WeakMap();
        self::$secrets[$s] = ['documents' => array_values($documents), 'address' => $registrarAddress];

        return $s;
    }

    /** @return list<array{ref: string, mediaType: string, bytes: string, expectedFingerprint: string}> */
    public function documents(): array
    {
        return self::$secrets[$this]['documents'];
    }

    public function registrarAddress(): string
    {
        return self::$secrets[$this]['address'];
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
            'documents' => $this->refs,
            'statutesRef' => $this->statutesRef,
            'namingDecisionRef' => $this->namingDecisionRef,
            'registrarOffice' => $this->registrarOffice,
            'registrarFrom' => $this->registrarFrom,
        ];
    }

    /** @return never */
    public function __serialize(): array
    {
        throw new \LogicException('A founding submission is held in memory only; it is never serialised (D-166).');
    }

    public function __clone()
    {
        throw new \LogicException('A founding submission is not cloned.');
    }
}
