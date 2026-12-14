# Q-461-1 and Q-462-1: the published-language listing and per-slice Governance admission (PD-Architect assessment)

**Status:** read-only design assessment, 2026-12-14. PD-Architect (AST-024), under the Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-architect.md`.
- **Requested by** PDGE, before the two questions go to the Principal.
- **Planning only; it decides nothing.** The options and recommendations are for the Principal.
- **Test first:** the checks in Appendix A failed before this file existed, and pass now.

**Inputs:**

| Input | Commit | SHA-256 |
|---|---|---|
| PBDIGIT-461 plan Rev 1.0 (`docs/plans/20261214-1415-pbdigit461-organisation-published-language-listing-plan.md`) | `86a80482c` | `19c483be3c9d176ca3be44311d017ea4090c5f5a2b0348884df7debd53c046d9` |
| PBDIGIT-462 plan Rev 1.0 (`docs/plans/20261214-1415-pbdigit462-governance-published-language-listing-and-admission-plan.md`) | `e597b903f` | `18186216b4a3fa75d9d06fe724806132d40b423b3f1526ed09bdf67dffff5ed9` |
| My conformance assessment (GA-1, GA-2) | `6567ccf91` | `b75e02860313cb2b94aa4c797b8d7d88d0f38a5476549b4ed11d36a5fd570a51` |
| D-628 (register §11.398), the Communication ADR §2 (D-548), the S7 plan §Q-2 | working tree | — |

**Code read** (read only):
- `OrganisationCalendarQuery.php`, `EstablishedExistenceAnswer.php`;
- `CommunicationDependencyScanTest.php` (N8 :179, the ROOT_UNIT cases :542, :548, :1124–1126, test_L1 :1393);
- `CommunicationDependencyScan.php` (`allowlistProblems`);
- the callers of `establishedExistence` (a search of `app/` and `tests/`).

---

## 0 · In short, for the Principal

- **PBDIGIT-461 (Organisation): sound as planned.**
  - The twelve types are exactly the set I meant.
  - Leaving the two "existence" types unlisted is right for now, with one observation recorded.
  - The test-fixture switch is sound; existing tests already cover what it might seem to lose.
- **PBDIGIT-462 (Governance): option (b), a per-type admission list, is the one that conforms. With one gap:**
  - C-2 must also use `GovernanceDays`, Governance's published date converter.
  - That is how the participation-rule question is put: the S7 plan, Q-2, says so.
  - The plan's test T2 says "exactly the three types", which would refuse it.
  - So the list needs a fourth entry, or C-2's audience part still can't be wired. **That is a question for you.**

---

## 1 · Q-461-1 (PBDIGIT-461)

### 1a · Is the set of twelve the one GA-1 meant?

**Yes, exactly.** GA-1 meant Organisation's `Application/Published/` types, less `RootUnitIdentity` (already listed), `ExistenceBasis` and `EstablishedExistenceAnswer`:

| Contract | Types |
|---|---|
| K-4 (the audience at τ) | `MembersOfScopeAsAt`, `MembersOfScopeAnswer`, `MemberOfScope`, `ScopeInterval`, `MembersOfScopeRefusal` |
| The calendar (τ and d; O-1) | `OrganisationCalendarQuery`, `OrganisationNowAnswer`, `LocalDateAnswer`, `CalendarRefusal` |
| Contact at delivery (T-4) | `PersonContactQuery`, `ContactAnswer`, `ContactStatus` |

These are the ADR §2 item 2 dependencies (K-4, `OrganisationCalendarQuery` with `now()`, `PersonContactQuery`) together with their answer and refusal types. That is twelve, and plan F-2 says the same.

### 1b · Should `ExistenceBasis` and `EstablishedExistenceAnswer` stay unlisted?

**Fact:** both are PL-13 published language (D-371). They are returned by `OrganisationCalendarQuery::establishedExistence()`. **Outside Organisation, only Organisation's own tests call it.** No other context and no C-2 step uses it.

**Observation (not a gap):** PBDIGIT-461 lists `OrganisationCalendarQuery`. Its public surface then includes `establishedExistence()`, which returns a type that is **not listed**. Communication's scan checks the names a file writes, so a consumer could call the method without ever naming the type, and nothing would flag it. That is harmless today, because C-2 has no reason to call it. But the listed surface is not closed.

| | Option | Trade-off |
|---|---|---|
| **A** | **Leave both unlisted** (the plan). Record the observation in the guide: "`establishedExistence()` is not part of what Communication consumes" | within D-628 (1)'s scope; nothing listed without a consumer. **Recommended** |
| B | List both now | closes the surface, but lists types no consumer needs, which goes wider than D-628 (1) named |
| C | A, plus a scan rule refusing calls to `establishedExistence` in Communication | enforces the observation, but changes C-1a's guard for a risk nobody has |

**List them when a consumer appears** (for example the P3b "before the organisation existed" protection), in that consumer's item.

### 1c · The fixture switch

**Sound.** I would add one small guard (optional).
- After listing, `MembersOfScopeAsAt` can no longer stand for "unlisted". Keeping it would make test_L1's planted case pass silently. The plan's PF-4 shows this.
- **Nothing is lost by replacing N8.** The other half of the rule, a type that is listed but not on Communication's allowlist, is already covered with `RootUnitIdentity`:
  - `CommunicationDependencyScanTest.php:1126` (rule 4, flagged without the allowlist);
  - `:542` and `:548` (accepted with it).
- **A synthetic name under `Organisation\Application\Published\` is the right choice.** L3 still passes (it is an Application contract), so only L1 can fire, and that is what the test means.
- **It is also protected against later listing.** If anyone ever listed `NeverListedFixture`, `ArchitectureRatchetTest` (plan F-7) would fail, because every listed type must exist.
- **Optional:** one assertion that `class_exists(NeverListedFixture, false)` is false. That keeps the fixture from ever being created by accident.

---

## 2 · Q-462-1 (PBDIGIT-462)

### 2a · What conforms to the ADR and to D-628 (2)?

**The standards:**
- **ADR §2 item 2:** Communication consumes only "primitive-typed published entries for K-5 and K-7, and the authority answer(s) for series operations, to be published by G-1". The ADR names no other Governance type.
- **D-628 (2):** admission per accepted slice: "K-7 is admitted on D-553; K-5 is admitted on G-1a's acceptance".

| | Option | Against the ADR and D-628 (2) |
|---|---|---|
| **(a)** keep the scalar `'D-553'` | **Does not conform.** It admits every listed Governance type: the 12 already listed, including `AuthorityAnswer`, `FoundingRegistrarQuery` and the attestation types, plus the three of K-7. That is wider than D-628 (2), and wider than the ADR's list. Per-entry review of `CONSUMER_ALLOWLIST` would then be the only barrier, which is a process control instead of the guard D-628 (2) placed |
| **(b)** a per-type map `FQCN ⇒ decision`, refusing anything not in it | **Conforms.** Admission is per accepted slice, recorded per type with the decision that admits it. It narrows L4. It needs the accepted C-1a guard changed (`allowlistProblems`'s second parameter, test_L4), which needs your ruling, since this is a change to accepted work. **Recommended, with the GovernanceDays addition (2b) and two small rules (2c)** |
| **(c)** per-slice tags | **Conforms**, but needs a second table (type to slice) to answer the same question. With two slices it is more structure than the rule requires. Not recommended |

### 2b · The gap: `GovernanceDays`

**Facts:**
- `NewsletterParticipationRule::forDay(TenantId, int $day)` takes "a Governance day ordinal … obtained through `GovernanceDays`" (its own docblock).
- The S7 plan, Q-2, names `GovernanceDays` (D-438) as how d becomes "an integer day" for K-5 and K-7, with "K-4's `localDate()` asserted equal".
- `GovernanceDays` is listed already. **It is not a G-1b type, so D-553 does not admit it by its letter.**

**Consequence:** under (b) as written, T2 says "**exactly** the three", so `GovernanceDays` is refused under L4. **C-2's K-7 adapter then has no permitted way to form the day.** The audience part, which D-628 (3) puts first, could not be wired. The plan would meet its tests and miss its objective.

| | Option | Trade-off |
|---|---|---|
| **(i)** | Put **`GovernanceDays ⇒ 'D-553'`** in the map as K-7's day vocabulary, and change T2 to four entries | K-7 cannot be asked without it, so it is part of K-7's input. One extra entry, with the reason in the guide. **Recommended**, if you accept that reading of "K-7 on D-553" |
| (ii) | Admit `GovernanceDays` on a separate, explicit decision | the strictest record, at the cost of one more ruling |
| (iii) | C-2 computes the ordinal itself | **not recommended:** it copies Governance's day algorithm (D-438), the kind of copy ES-005.4 forbids, and two implementations could drift apart |

**K-5 later:** G-1a's `NewsletterSendAuthority::check(…): AuthorityAnswer` returns `AuthorityAnswer` (and its `AuthorityVerdict`). When G-1a is accepted, those two are admitted with `NewsletterSendAuthority`. The planted refusal of `AuthorityAnswer` in T3 holds **until then**, and the guide should say so.

### 2c · Two small rules for (b) (my design suggestions)
- **R-1:** every map key must also be **listed** in `published-language.json` and be a **Governance** type. Otherwise a non-Governance or unlisted key is flagged. This stops the map drifting away from the listing.
- **R-2:** every map value must be a **decision ID** (a `D-nnn` pattern), not free text. That keeps it traceable.

Both fit in T2 or in `allowlistProblems`. Neither widens the plan's scope.

**A wording point in plan §3 (a):** it says "admits all 15 listed Governance types". With F-1's 12 plus the 3 being added, that is right after the listing, but F-3 says "the 12". Not material.

---

## 3 · Questions for the Principal

| ID | Question | Class | My recommendation |
|---|---|---|---|
| Q-461-1 | Do `ExistenceBasis` and `EstablishedExistenceAnswer` stay unlisted? | optional | **A:** leave them unlisted; record the observation; list them in their first consumer's item |
| Q-462-1 | How is per-slice admission recorded? | **essential** (it changes an accepted guard) | **(b)** the per-type map, with R-1 and R-2 |
| Q-462-2 (new) | Is `GovernanceDays` admitted with K-7 on D-553? | **essential**: without it C-2's audience part cannot be wired | **(i)** yes, as K-7's day vocabulary |

---

## 4 · Review requirement

**Artefacts:** this file (path and SHA-256 to PDGE); the two plans; `CommunicationDependencyScanTest.php` (:179, :542, :548, :1124–1126, :1393); `NewsletterParticipationRule.php`; the S7 plan Q-2 row.

**A reviewer should challenge:**
1. Does `:1126` really keep "listed but not allowlisted" covered once N8 is changed?
2. Is `GovernanceDays` truly needed by C-2, or can the day reach K-7 in some other permitted way?
3. Is (b) the narrowest conforming form? Are R-1 and R-2 worth their cost?
4. Is the 1b observation correctly classed as not a gap?

## What this document is not

Not a ruling. Not a review of either plan under RB-17. No file was changed except this one.

## Appendix A · The acceptance checks (written before this assessment)

```python
"""Acceptance checks for the PD-Architect assessment of Q-461-1 and Q-462-1 (written BEFORE it)."""
import re, sys
try: t=open(sys.argv[1]).read().split("## Appendix A")[0]
except FileNotFoundError: print("FAIL: assessment does not exist"); sys.exit(1)
f=[]
def need(c,m):
    if not c: f.append(m)
need("19c483be" in t and "18186216" in t and "b75e0286" in t, "inputs pinned")
need("Q-461-1" in t and "Q-462-1" in t, "both questions answered")
for ty in ["CalendarRefusal","ContactAnswer","ContactStatus","LocalDateAnswer","MemberOfScope","MembersOfScopeAnswer","MembersOfScopeAsAt","MembersOfScopeRefusal","OrganisationCalendarQuery","OrganisationNowAnswer","PersonContactQuery","ScopeInterval"]:
    need(ty in t, f"twelve: {ty}")
need("establishedExistence()" in t, "surface observation on the listed query")
need("NeverListedFixture" in t and ":1126" in t, "fixture switch judged with the existing coverage")
need("GovernanceDays" in t and "S7" in t, "GovernanceDays gap found")
need("(a)" in t and "(b)" in t and "(c)" in t, "options a/b/c assessed")
need("Recommended" in t, "a recommendation is given")
need("ADR" in t and "D-628 (2)" in t, "conformance to ADR and D-628 (2)")
need("essential" in t and "optional" in t, "questions classified")
need("Review requirement" in t, "review requirement")
need(not re.search(r"\b(is|are) (hereby )?(ruled|decided)\b", t), "decides nothing")
print("\n".join("FAIL: "+x for x in f) if f else "PASS: all checks"); sys.exit(1 if f else 0)
```
