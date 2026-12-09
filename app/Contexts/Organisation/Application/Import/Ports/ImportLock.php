<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460 F5; plan Rev 2.1 §6.2 "Guard"): the exclusive right to run one package of one
 * organisation. THE INVARIANT: a protected operation runs only when the backend executing it owns the (O, P) lock.
 */
interface ImportLock
{
    /** The lock, or null when any session — including this one — already holds it ("run-in-progress"). */
    public function acquire(TenantId $organisation, string $package): ?ImportLease;

    /**
     * Runs $operation in ONE transaction whose FIRST statement proves, on the executing backend, that the lease's lock is
     * held. Not proven → ImportLockLost and $operation never runs. An exception from $operation rolls the transaction
     * back and propagates unchanged.
     *
     * **The operation must leave exactly its own proven transaction open and must never manage transactions itself**
     * (no commit, rollback or begin). Only the PROVEN transaction — the same backend and transaction id captured with
     * the proof, still holding the exclusive lock — is committed. Anything else is refused (LogicException) and nothing
     * is reported as done. What an operation committed by itself cannot be undone (S5S3G-1, D-461, D-463, D-464).
     *
     * @template T
     * @param \Closure(): T $operation
     * @return T
     * @throws ImportLockLost
     */
    public function protect(ImportLease $lease, \Closure $operation): mixed;

    /** Never throws; never reports an unverified release as Released. */
    public function release(ImportLease $lease): LockRelease;
}
