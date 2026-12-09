# K-4a.2 evidence (PBDIGIT-445; plan Rev 2.2 §7 K-4a.2; D-536, D-542)

- **Authority:** D-542, the Principal's GO for K-4a.2 (R2), with `Published/MemberOfScope.php` and `Published/ScopeInterval.php` added to §8.
- **Branch / worktree:** `organisation/pbdigit445-k4a2`, worktree `../nrna1-pbdigit445-k4a2`, base **`7362e9470`** (D-542's records commit). Code commit **`ee096b456`**; this evidence follows as a paired docs commit. The main tree was never edited, staged or checked out.
- **Synthetic data only.** No `.env` read. PostgreSQL only through `scripts/testing/membership-pg.sh` (pinned image; throwaway cluster; identity gate).

## Redaction
Absolute paths in run outputs → `<k4a2-worktree>`, `<invk-fault-worktree>`, `<scratch>`. The harness's inner `SHA256SUMS` predate the redaction; the root `SHA256SUMS` covers every file except itself and those.

## 1. Scope (`git diff 7362e9470..ee096b456`)
| Kind | Files |
|---|---|
| Production, new (R2) | `Application/Published/{MembersOfScopeAsAt, MembersOfScopeAnswer, MembersOfScopeRefusal, MemberOfScope, ScopeInterval}.php` |
| Guards | `tests/Architecture/OrganisationMembershipInventoryTest.php` (new: INV-K (i)–(vii)) |
| Tests | `tests/Unit/Contexts/Organisation/Audience/Published/{MembersOfScopeAsAtContract (abstract), MembersOfScopeAsAtTest}.php`; `tests/Feature/Contexts/Organisation/Published/MembersOfScopeAsAtPostgresTest.php` |
| Records | guide 14 part 2 + index; plan progress; PBDIGIT-445; DEVELOPMENT-STATUS; CONTEXT |

No provider change (the query autowires from K-4a.1's bindings). No Membership code, migration, config, or other guard change.

## 2. RED (`red/`)
| Run | Result |
|---|---|
| `MembersOfScopeAsAtTest` before any production code | 15 tests, **15 errors and 1 failure** (corrected in K-4a.2b, K42R-6): 14 errors `MembersOfScopeAsAt` / the refusal enum not found; 1 error `InvalidPersonValue` (the non-hex test bug, §6); 1 failure (the routing test). The test count is lower than GREEN's because the refusal data provider could not load |
| `OrganisationMembershipInventoryTest` | **OK at once** (7 tests): a characterisation of today's sets, like M-1's — its sensitivity is shown by the planted faults (§4) |

## 3. GREEN
| Run | Result |
|---|---|
| `MembersOfScopeAsAtTest` (the contract's 11 + K-4a's 11) | **OK, 22 tests** (after two test-side fixes, §5) |
| PostgreSQL end to end, `MembersOfScopeAsAtPostgresTest` | **OK, 3 tests, 30 assertions** (`green/pg-end-to-end/`; its `run.txt` names the base `7362e9470`: the uncommitted tree before the commit — the committed re-run is in §5; K42R-6); the first run failed on two set-up errors (`green/pg-first-run-setup-errors/`, §6) |

**What the end-to-end test pins** (Europe/Berlin; τ pinned by a scripted ledger clock): on 2026-11-24 the members are Ada (in force; suspended 2026-11-20 … 2026-12-05), Bea (lapsed: coverage `[2019-01-01, 2026-11-25)`, in force to 2025-12-31) and Cy (termless: covered, not in force, D-390); Di (R without a membership) is not. On 2026-11-25 Bea is out (her end day). Four R, no record without R (O-3). A non-root unit is `unit-not-supported`; τ beyond the ledger's boundary is `boundary-not-closed` carrying the boundary reached.

## 4. Planted faults (`faults/`)
**On the query** — scratch copies loaded before the autoloader; the worktree file never edited (`query-before-after.sha256` OK):
| Fault | Caught by |
|---|---|
| Q1 members by in force, not coverage | 3 failures (the contract's membership rule; the chunk test; the local-date test) |
| Q2 the end day counted as inside (`d <= to`) | the contract's membership rule |
| Q3 a different τ per chunk | the chunk test |
| Q4 the largest boundary kept | the chunk test |
| Q5 a refused chunk skipped | 5 failures (contract refusals; the later-chunk refusal; the mapping test) |
| Q6 a person-store failure read as an empty audience | the contract's "a refusal is never an empty list" |

**On INV-K** — in a temporary detached worktree (`../nrna1-k4a2-invk-faults`, base `7362e9470` + the inventory test), each fault undone before the next; GREEN before (`I0`) and after (`I7`):
| Fault | Caught by (1 failure each) |
|---|---|
| I1 a new file naming `org_memberships` | (iii) |
| I2 a new file naming `org_person_records` | (iv) |
| I3 a new `MemberRepositoryPort` + `->create(` path | (i) |
| I4 a new caller of `RecordAttestedMembershipHandler` | (ii) |
| I5 a `removePersonRef` method on `PersonRecord` | (v) |
| I6 the no-delete trigger dropped from the migration | (vi) |

## 5. Regression (failing names compared with `baseline/`)
| Run | Result | Failing names |
|---|---|---|
| Organisation unit | **OK, 766 tests** (744 + 22) | — |
| Architecture | 558 tests (551 + 7), 72 errors (08006) | **identical** |
| Membership unit | 928 tests, 69 errors (legacy) | **identical** |
| Organisation PostgreSQL, **on committed `ee096b456`** (`regression/committed-org-pg/`) | **OK, 256 tests** (253 + 3), exit 0 | — |
| Full harness, **on committed `ee096b456`** (`regression/committed-fullpg/`; `phpunit.membership-pg.xml`, which has **no** Organisation suite) | 816 tests, 15 failures, 0 errors | **identical** |

**Arguments (K42R-6):** the harness's `run.txt` does not record the PHPUnit arguments. The Organisation run named `tests/Feature/Contexts/Organisation` explicitly; that it includes the three new tests is inferred from 253 + 3 = 256. Each PostgreSQL run reports one deprecation, as every baseline run does.

**No new failures beyond the known pre-existing set.** The suites are not green: the named pre-existing failures remain. The two PostgreSQL runs name `ee096b456` in `run.txt` (the K41R-4 lesson applied).

## 5a. Review and fix-up K-4a.2b
- **Independent review:** ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a2-independent-review.md`); no blocker or major.
- **The Principal (D-543):** fix-up K-4a.2b (tests and docs), then close. **K42R-1:** `person-store-unavailable` moved out of the S4 contract into K-4a's own test (`test_k4a2_an_unavailable_person_store_is_refused_never_an_empty_audience`); fault **Q6 re-run against the new tests: still caught**, now by that K-4a test (`faults/query/Q6-store-down-is-empty/red-after-k4a2b.txt`). **K42R-2, K42R-3:** the contract's hook docs state closedThrough and the τ of a refusal; new contract tests: the boundary refusal carries the boundary reached; a gap between coverage spans is not membership. **K42R-8:** a K-4a test that any other person-store failure propagates; INV-K's unscanned roots named. **K42R-7:** `MembersOfScopeAnswer::members()` documents that order is not part of the contract (a docblock: the only production-file change, no behaviour change). **K42R-4, K42R-5, K42R-6, K42R-9:** wording (the test docblock, the guide, this README, plan §12).
- **Results after K-4a.2b**, on the committed `9813dc5f0` (`regression/fixup-*`): the query test **OK, 25 tests** (22 − 1 contract row + 2 contract tests + 2 K-4a tests); Organisation unit **OK, 769**; Architecture 558, the same 72 failing names; Organisation PostgreSQL **OK, 256**, exit 0, `run.txt` naming `9813dc5f0`. The full harness was not re-run: K-4a.2b changes no code except a docblock, and that suite has no Organisation directory.

## 6. Disclosures
- **The PostgreSQL end-to-end test was written after unit GREEN**: it is integration evidence, not test-first RED.
- **Two test-side bugs fixed before GREEN:** the contract used non-hex references (`g`, `h`) — replaced by `0`, `1`, and the member comparison made order-free (the contract fixes *who*, not the order); a refusal-mapping test reused one fake across iterations — a fresh fake per iteration.
- **Ada carries two of §7's expectations at once** (in force and suspended on d); no member in force and never suspended is shown end to end, and "ended excluded" is shown for d = `to` only (d > `to` is in the unit contract) (K42R-4).
- **Fixtures (K42R-5):** instance-bound are the scripted ledger clock, the registry (production class on `platform_central`) and the test's connection factory; End and Suspend use `FakeAuthority` (authority not exercised).
- **Two set-up errors in the first PostgreSQL run:** the End command used a decision date before its effective date (`Member::decideEnd` refuses it) — fixed to equal dates; Membership's real source-of-truth check answered `source-not-ledger` because the Organisation test base registers no served organisation — fixed by registering A as operational in Platform's central registry (the M-1 and S-6e precedent), **not** by a stub.
- **INV-K faults I5 and I6 were applied by a small script** inside the throwaway fault worktree only (never branch code). That worktree is left in place for the Principal's cleanup decision.
- **INV-K's detection is textual and static** (stated limits in the test and guide): a handler named only in a string, operational SQL, a migration that drops the triggers, a non-routed binding.
- **K41R-5 is not resolved:** the adapter's fail-closed checks remain unreachable through the real C2. **K41R-7 is pinned:** the in-memory double's ascending order is asserted in `test_k4a2_keys_are_every_r_carried_ascending_and_asked_at_one_tau`.

**Traceability:** PBDIGIT-445 · plan Rev 2.2 §5, §7, §8 (amended by D-542), §9 · D-536, D-542, D-490, D-390, D-354 · guide `developer_guide/organisation/14_k4a_root_members_of_scope.md` part 2.
