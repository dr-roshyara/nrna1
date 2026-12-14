# Consolidated working line `e17fb29bd` (C-1a + G-1b + O-1): architecture conformance (PD-Architect assessment)

**Status:** read-only assessment, 2026-12-14. PD-Architect (AST-024), under the Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-architect.md`.
- **Requested by** PDGE, after D-625 and D-626.
- **It accepts nothing and decides nothing.** The questions in §4 are for the Principal.
- **Out of scope** (as PDGE set it): `main`, publication, and C-2's acceptance.
- **Test first:** the checks in Appendix A failed before this file existed, and pass now.

**Inputs:**

| Input | Commit | SHA-256 |
|---|---|---|
| Integration register §3a (PDGE's verification of the merges) | `a67a29ae4` | `20eed635ba2b240d533761188b90c284e77b2676ba5da60ca75935f5f1dcd0df` |
| Communication ADR (ACCEPTED, D-548) | working tree | `f303d124a2c8e215184c40b384bf62719fd4f8aaf000db0102f050913fdb15df` |
| The consolidated line: merges `b9d0d4b94` (C-1a), `84f3b3800` (G-1b), `e17fb29bd` (O-1) | `e17fb29bd`; read at `a67a29ae4`, which adds only the register | — |

**What I read** (code, read only):
- Communication:
  - `app/Contexts/Communication/` (it holds only `README.md`);
  - `tests/Architecture/CommunicationBoundaryTest.php` (`CONSUMER_ALLOWLIST`, `GOVERNANCE_ADMISSION`);
  - `tests/Architecture/Support/CommunicationDependencyScan.php` (L1, L3, L4);
  - `tests/Architecture/baselines/published-language.json`.
- Governance:
  - `NewsletterParticipationRule`, `ParticipationRuleAsAt`;
  - `PublishedLanguage/{ParticipationRuleAnswer, ParticipationVerdict, GovernanceDays}`;
  - `tests/Architecture/GovernanceNewsletterPublishedTypesTest.php`.
- Organisation, `Application/Published/`:
  - `OrganisationCalendarQuery`, `OrganisationNowAnswer`, `CalendarRefusal`, `LocalDateAnswer`;
  - `MembersOfScopeAsAt`, `MembersOfScopeAnswer`, `MemberOfScope`, `ScopeInterval`.
- Stories PBDIGIT-446, 447 and 450; the S7 plan §4; `docs/knowledge/schema/bounded-contexts.yaml`.

---

## 0 · In short, for the Principal

**What has been merged conforms.**
- Each building block stays inside its own context.
- Each publishes only plain-value answers.
- The three fit together on time: one moment of the organisation's clock gives one local date.

**C-2 cannot yet be built on this line.** Four things are missing; none of them is a defect of the merged work:
1. **The shared list of contracts other contexts may use is out of date.** None of the 15 types C-2 must use is on it, so Communication's own guard would refuse every one of them.
2. **Admitting Governance is switched off.** Communication's guard still refuses every Governance type, and nothing says whether accepting G-1b is enough to switch it on.
3. **The editor's permission check does not exist yet.** It is G-1a, which is blocked behind PBDIGIT-450, and that is not authorised.
4. **Communication has no domain model yet** (C-1b, paused).

There is also a small consistency point: one date is written three ways across the three contracts.

---

## 1 · Facts

**Verified** (read-only reads of the files listed above, at `a67a29ae4`):

| # | Fact |
|---|---|
| V-1 | `app/Contexts/Communication/` contains **only `README.md`**. C-1a added a guard (tests and their support code) and no product code |
| V-2 | `CommunicationBoundaryTest::CONSUMER_ALLOWLIST = []` and `GOVERNANCE_ADMISSION = null`. The docblock: "the eleven Organisation types of ADR §2 item 2 are pending admission in C-2 after their A-3 listing … Governance types only after G-1" |
| V-3 | The scan admits another context's type **only in Communication Infrastructure**, only if it is in the allowlist **and** in `published-language.json` (L1), only if it is an Application contract (L3), and a Governance type only when `GOVERNANCE_ADMISSION` is set (L4). The Membership namespace is prohibited whatever is published |
| V-4 | `published-language.json` (38 entries; last changed by `aa07431e0`, PBDIGIT-445) lists `GovernanceDays` and `AuthorityAnswer`. It lists **none of:** `NewsletterParticipationRule`, `ParticipationRuleAnswer`, `ParticipationVerdict`; `OrganisationCalendarQuery`, `OrganisationNowAnswer`, `CalendarRefusal`, `LocalDateAnswer`; `MembersOfScopeAsAt`, `MembersOfScopeAnswer`, `MemberOfScope`, `ScopeInterval`, `MembersOfScopeRefusal`; `PersonContactQuery`, `ContactAnswer`, `ContactStatus`. Of Organisation's published types, only `RootUnitIdentity` is listed |
| V-5 | Organisation's `Application/Published/` now holds 15 types. Apart from `RootUnitIdentity`, `ExistenceBasis` and `EstablishedExistenceAnswer`, the ones C-2 needs are **twelve: the eleven of V-2 plus O-1's `OrganisationNowAnswer`**, which is newer than that count |
| V-6 | **G-1b:**<br>- `NewsletterParticipationRule::forDay(TenantId, int $day)` takes a Governance day ordinal and delegates to K-7 (`ParticipationRuleAsAt`).<br>- `ParticipationRuleAnswer` carries an explicit `verdict` (`answered` / `refused`), the day asked, `closedThrough`, and the standings as D-161 strings.<br>- Its factory validates them against `Governance\Domain\Organisational\StandingRequirement`, an import inside the published class, not on its surface.<br>- G-T5 asserts that no Domain type crosses the surface |
| V-7 | **O-1:** `now(TenantId): OrganisationNowAnswer`:<br>- it gives an instant in epoch µs, or a refusal (`NotEstablished` / `Unavailable`), and never `BeforeCalendar`;<br>- the time-zone history is read first, so routing is checked before the clock is read;<br>- no Domain type crosses |
| V-8 | **The date chain:**<br>- `MembersOfScopeAsAt::membersOf(…, $tauMicros)` computes d by `OrganisationCalendarQuery::localDateAt` and returns it as `'YYYY-MM-DD'`;<br>- `ScopeInterval` uses `'YYYY-MM-DD'`;<br>- `LocalDateAnswer` returns year, month, day as integers;<br>- `GovernanceDays::dayOf(y, m, d)` gives the Governance ordinal that K-7 takes |
| V-9 | **G-1a** (`NewsletterSendAuthority::check`, the K-5 send check) and **G-1c** (the series-authority answer) are **not started**. Their prerequisite **PBDIGIT-450** has an accepted plan but **no implementation GO** (GO-4 (ii) not given) |
| V-10 | `bounded-contexts.yaml` lists `communication` with `code_path: app/Contexts/Communication` |

**Not verified:**
- Session A's test evidence, which rests on its own scratch folder (register §3a (c)).
- Whether any accepted plan assigns the A-3 listing of the K-4, O-1 or G-1b types to a named slice. I found no such assignment, but did not search every plan.
- Runtime behaviour. I ran no tests.

---

## 2 · Conformance by context

### Communication (C-1a)

| ID | Rule | Conforms? |
|---|---|---|
| CF-1 | ADR §2 item 3 and D-210: never reads Membership; the first test is a boundary guard | **yes**. The guard is default-deny, and the whole Membership namespace is prohibited even when published (V-3) |
| CF-2 | ADR §2 item 2: other contexts are reached only through published Application contracts, imported only by Infrastructure adapters behind Communication ports | **yes, as enforced**. L1, L3 and Infrastructure-only are exactly this rule (V-3). There is no product code yet to break it (V-1) |

### Governance (G-1b)

| ID | Rule | Conforms? |
|---|---|---|
| CF-3 | D-408: primitive-typed published entries; no Governance Domain type crosses | **yes** (V-6; G-T5). Note GA-5 |
| CF-4 | D-368 F5/F6: an explicit verdict; a refusal carries the day; standing only, with belonging and scope applied by the consumer through K-4 | **yes** (V-6). This matches ADR §2 item 6: K-4's members, filtered by K-7 at d |
| CF-5 | Contract ownership: K-5 and K-7 belong to Governance | **yes**, for K-7. K-5 is absent (GA-3) |

### Organisation (O-1)

| ID | Rule | Conforms? |
|---|---|---|
| CF-6 | D-418 (3) and ADR §2 item 4: one τ per send from Organisation's published `now()`; Organisation's clock adapter is the single reader | **yes** (V-7) |
| CF-7 | It reuses the calendar's published vocabulary as an additive change | **yes**. `CalendarRefusal` is unchanged, and `today()`, `localDateAt()` and `establishedExistence()` are unchanged (V-7) |
| CF-8 | Contract ownership: K-4 belongs to Organisation | **yes**. K-4 uses the same `localDateAt` as O-1 (V-8) |

### Together

| ID | Point | Conforms? |
|---|---|---|
| CF-9 | **Time composes:** τ = `now()` → d = `localDateAt(τ)`, which is the same computation K-4 performs → `GovernanceDays::dayOf(d)` → K-7 `forDay`. One τ gives one d across all three answers | **yes**, in value. The encodings differ (GA-4) |
| CF-10 | No new bounded context; Communication was registered by D-548 (V-10) | **yes** |

---

## 3 · What is missing or inconsistent now that the three sit together

| ID | Gap | Effect on C-2 | Class |
|---|---|---|---|
| **GA-1** | **The A-3 listing is missing for every type C-2 must consume** (V-4):<br>- the twelve Organisation types (K-4, the calendar including O-1's `now()`, contact);<br>- the three G-1b types.<br>The admission procedure says "the providing context lists the type (A-3)" (V-2), but G-1b and O-1 were accepted without listing theirs. The docblock still counts **eleven** Organisation types; O-1 has made it **twelve** (V-5). The ratchet also counts any cross-context reference that is not listed as a violation (`ArchitectureRatchet.php:201`) | Under **L1**, C-2 cannot put any of them on the allowlist, so every C-2 adapter would fail Communication's guard and the ratchet | **essential before C-2**. Not a defect of the merged slices: the procedure places the listing before admission, but no slice owns it (Not verified, §1) |
| **GA-2** | **`GOVERNANCE_ADMISSION` is `null`** (V-2): "G-1's decision ID once it records its published answers". G-1b is accepted (D-553), but G-1a and G-1c are not started. It is unstated whether D-553 is enough to admit the K-7 types, or whether admission waits for the whole of G-1 | Every Governance type is refused under **L4**. Even C-2's audience part (K-7) cannot be wired | **essential before C-2** |
| **GA-3** | **K-5 `sendNewsletter` (G-1a) and the series-authority answer (G-1c) do not exist** (V-9). PBDIGIT-450 is their prerequisite and has no implementation GO | C-2 is "series, draft, send" (PBDIGIT-446 :20). **Its first step (the editor's authority) and the K-5 re-check at send** (S7 plan §4, `SendIssue` step 3) have nothing to call. Only the audience part (K-4, K-7, τ, d) is supported by this line | **essential**: C-2 as defined cannot be complete |
| **GA-4** | **One local date, three encodings** (V-8):<br>- K-4: `'YYYY-MM-DD'` strings;<br>- `LocalDateAnswer`: integers;<br>- K-7: a `GovernanceDays` ordinal.<br>The values agree, because all three come from the same `localDateAt(τ)`. But C-2's adapters must convert. K-4 also computes d **itself**, so Communication's d and K-4's d come from two calendar reads. They could differ only if the zone history changed between the reads | Conversion in each adapter, and a narrow consistency risk | **optional** (see the options) |
| **GA-5** | `ParticipationRuleAnswer`, a published class, imports `Governance\Domain\Organisational\StandingRequirement` to validate its strings (V-6). Nothing crosses the surface, and G-T5 passes. But loading the published class loads a Governance Domain enum | No effect on C-2's guard, which scans only Communication's files. A coupling noted for D-408's next reading | **optional** |
| **GA-6** | **Communication has no domain** (V-1): Series, Issue and SendSnapshot are C-1b, which is paused while the MEM-07 revision is open (D-588 (1)) | C-2's use cases have no aggregates to act on | **essential before C-2** (a known sequencing fact, not new) |

Also noted, and already recorded by PDGE (D-624 (4)): the status lines of PBDIGIT-447 and PBDIGIT-448 are stale.

### Options for GA-4 (no decision; my recommendation is marked)

| | Option | Trade-off |
|---|---|---|
| **A** | C-2 takes d once, from `localDateAt(τ)`, and **refuses the send if K-4's `localDate()` differs** | one d, proven equal, with one comparison. **Recommended** |
| B | C-2 uses K-4's `localDate()` as d and derives the K-7 day from it | one read fewer, but d then comes from the audience answer, not from the calendar read the ADR names (§2 item 4) |
| C | Organisation publishes one date encoding for all its contracts | the cleanest, but it is a change to published contracts, and Organisation's call |

---

## 4 · Questions for the Principal

| ID | Question | Class | My recommendation |
|---|---|---|---|
| Q-1 (GA-1) | Who lists the twelve Organisation types and the three G-1b types in `published-language.json`, and when: each providing context in its own small item, or C-2's first slice? | **essential** before C-2 | **the providing contexts**, as the procedure says (V-2). One small item each for Organisation and Governance, before C-2 |
| Q-2 (GA-2) | Does D-553 (G-1b accepted) admit the K-7 types now, or does `GOVERNANCE_ADMISSION` wait for G-1a and G-1c? | **essential** | **admit per accepted slice**. Record D-553 for K-7 only; K-5 is admitted when G-1a is accepted. That lets C-2's audience part go ahead |
| Q-3 (GA-3) | Should C-2 be split, so that the audience part (τ, d, K-4, K-7, snapshot) can proceed while G-1a waits for PBDIGIT-450? | essential, for sequencing | **yes**, provided C-1b is done first. Otherwise C-2 waits for PBDIGIT-450's GO |
| Q-4 (GA-6) | When does C-1b resume? (paused by D-588 (1)) | essential before C-2 | none: it follows the MEM-07 rulings |
| Q-5 (GA-4) | How is one d guaranteed? | optional | option A |
| Q-6 (GA-5) | Is a Domain import inside a published class acceptable under D-408? | optional | yes, as long as G-T5 holds. Note it for D-408's next reading |

---

## 5 · Review requirement

**Artefacts:** this file (path and SHA-256 sent to PDGE); the inputs table; the files listed in "What I read".

**A reviewer should challenge:**
1. Is V-4 complete? Check every type C-2 needs against `published-language.json`.
2. Is GA-1 a missing step or a slice defect? Does any accepted plan already assign the listing?
3. Does L4's wording ("G-1's decision ID") support Q-2's per-slice admission?
4. Is CF-9 right that one τ gives one d, and is GA-4's two-reads risk real?
5. Is anything here a decision? None is intended.

## What this document is not

Not a review under RB-17. Not acceptance of the merges or of C-2. It says nothing about `main` or publication. No file was changed except this one.

## Appendix A · The acceptance checks (written before this assessment)

```python
"""Acceptance checks for the consolidated-line conformance assessment (written BEFORE it)."""
import re, sys
try: t=open(sys.argv[1]).read().split("## Appendix A")[0]
except FileNotFoundError: print("FAIL: assessment does not exist"); sys.exit(1)
f=[]
def need(c,m):
    if not c: f.append(m)
need("e17fb29bd" in t and "20eed635" in t and "f303d124" in t, "inputs pinned")
for s in ["Communication","Governance","Organisation","C-2"]:
    need(f"### {s}" in t or f"## {s}" in t or s in t, f"covers {s}")
need("published-language.json" in t and "L1" in t, "A-3 listing gap stated")
need("OrganisationNowAnswer" in t and "eleven" in t, "twelfth type vs the eleven")
need("GOVERNANCE_ADMISSION" in t, "admission constant gap")
need("G-1a" in t and "PBDIGIT-450" in t, "K-5 absence stated")
need("C-1b" in t, "Communication domain absence stated")
need("GovernanceDays" in t and "YYYY-MM-DD" in t, "date encodings")
need("StandingRequirement" in t, "domain import note")
for k in ["CF-1","GA-1","GA-2","GA-3","GA-4","GA-5","GA-6"]:
    need(k in t, f"item {k}")
need("Verified" in t and "Not verified" in t, "evidence classes")
need("essential" in t and "optional" in t, "questions classified")
need("Review requirement" in t, "review requirement")
need("Out of scope" in t and "main" in t, "scope limits restated")
print("\n".join("FAIL: "+x for x in f) if f else "PASS: all checks"); sys.exit(1 if f else 0)
```
