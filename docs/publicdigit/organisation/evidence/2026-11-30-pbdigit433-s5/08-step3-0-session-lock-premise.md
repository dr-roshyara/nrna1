# 08 — Step 3.0: the session-lock premise, proven BEFORE any lock code (D-459; plan Rev 2.1 §6.2; caveat A)

**Gate result: PASSED.** Isolated harness run `08b-premise-run/` (fresh throwaway PostgreSQL 15 container on 127.0.0.1;
`system_identifier` recorded in `run.txt`; the test's own connection is identity-checked by `MembershipPostgresTestCase`):
`Tests: 3, Assertions: 17` — **0 skipped**, 1 known harness deprecation.

Test: `tests/Feature/Contexts/Organisation/Import/ImportLockSessionPremiseTest.php` — exercises PostgreSQL and Laravel
themselves on the routed organisation connection exactly as Platform's `OrganisationConnectionFactory` builds it (a
direct pgsql connection; no pooler in the harness). No S-5 code exists yet, so this is a premise proof, not RED/GREEN.

**Proven:**
1. a session-level `pg_try_advisory_lock(hashtextextended('organisation:s5-import:' || O || ':' || P, 0))` on the routed
   connection is held by that backend (`pg_locks`, `pid = pg_backend_pid()`, `objsubid = 1`);
2. **session continuity:** the backend pid is unchanged across a run's work — statements, a committed transaction and a
   rolled-back one (a TEMP table proves it is the same session) — and the session lock survives them;
3. a competing session cannot take the same key; a different key (another package) is independent;
4. `pg_advisory_unlock` frees it and the competitor then takes it;
5. **session loss:** after the backend is terminated, Laravel **silently reconnects** on the next statement (a NEW pid) —
   the connection "works" but does **not** hold the lock, and a competitor can take it. **Only** the check "this key is
   held by `pg_backend_pid()`" detects it → the lock implementation (Step 3.3) must run that check and fail closed
   before protected work;
6. closing the session (end of operation or a crashed worker) releases the lock — no lock outlives its session.

**Premise for deployment (recorded, plan §6.2 / S5V-5):** a direct or session-pooled connection; never transaction pooling.

**Not proven here (later steps):** the lock held across the real S-5 execution path (Step 5) and the two-connection race
through the S-5 code (Step 3.3 tests / Step 7 end to end).
