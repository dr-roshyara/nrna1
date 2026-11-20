# Forum release 1: ARB brief (AF-11, AF-12, guard mechanism) and Principal decision brief (P-1, P-2, P-3, P-6)

| | |
|---|---|
| **Date** | 2026-11-20 |
| **Kind** | decision package. **Proposes; decides nothing.** No code, test, plan, backlog, decision or status record is changed by it. |
| **Responds to** | the Principal's architect analysis of the blueprint (2026-11-20), recommendation: "(1) an ARB decision on AF-11/AF-12 (ARCH-03) and the per-consumer allow-list, (2) a plan amendment resolving X-6 (P-2), and (3) your decisions on P-1, P-3 and P-6" |
| **Builds on** | blueprint `docs/publicdigit/proposals/2026-11-20-forum-delivery-story-and-architecture-direction.md` (PROPOSED, uncommitted); review `…/2026-11-20-geographic-membership-forum-delivery-and-architecture-fitness-review.md` |
| **Author** | Claude (Opus 5.5). Same model family as the blueprint's author (itself): **not an independent review** (QA-11). |
| **Labels** | [V] verified in the repository this session · [I] inferred · [P] proposed · [U] unverified · [PD] Principal decision |

---

## 0. Disagreements with the analysis (written first)

I agree with the analysis's verdict: sound, decision-ready, not authorisable as-is, and not a backlog. I disagree on five points.

| # | The analysis says | My position, with evidence |
|---|---|---|
| **Y-1** | Order: (1) ARB, (2) plan amendment for X-6, (3) Principal decisions | **The amendment's content is P-2's answer**, so P-2 must come **before** the amendment. Proposed order: **P-2 and the ARB brief in parallel → the amendment drafted for the chosen option → P-3.** §3 gives draft amendment text for each option, so nothing waits on drafting. |
| **Y-2** | "AF-11 and AF-12 must be specified before S4 and S5 plans" | **Too coarse, and it misses S3-1d.** The accepted T-1 contract is `OfficeCoverageAsAt(organisationId, office: moderator, forumId, at d, asKnownAt τ) → Covered{…, via: direct \| containingForum}` [V] blueprint D-216 §T-1, and gate **T1-7** "containing-forum coverage only where the rules allow" [V]. **So T-1 cannot be specified, let alone built, without knowing what a `forumId` is and how forums contain each other.** AF-11 blocks the **S3-1d** plan and S5. AF-12 blocks the **S4** plan (Organisation is its producer) and S5. |
| **Y-3** | The per-consumer allow-list mechanism goes to the ARB | **Its semantics are already accepted:** C1/C2 spec §7 and §9 (Organisation consumes C2 through its own port and an ACL adapter; no Organisation code references Membership tables or domain classes) and D-210 §4 [V]. **Only the mechanism is open, and that is an engineering choice for the S4 plan.** An ARB act is needed only if the meaning of ratchet rule A-3 changes. |
| **Y-4** | RK-3: "imported-without-term = lapsed … may invert the cost/benefit of the import route" | **Overstated; verified in code.** `Member::decideAdmit(…, ?TimePoint $initialTermUntil, Provenance $provenance, …)` accepts **any** provenance, including `Provenance::attested(...)`, **with** a finite term or `TimePoint::infinity()` (open-ended) [V] `app/Contexts/Membership/Domain/Organisational/Member.php:180-198`, `TimePoint.php:24`. **An imported member is lapsed only if their register row has no term.** RK-3 is therefore **a data-quality requirement on the register** (each row carries a term or "open-ended"), not a reason to avoid the import route. *Not verified:* whether the application-layer handler enforces "release-1 admission requires an explicit term" for attested provenance too. |
| **Y-5** | RK-6 (members of an ended unit) is unverified | **Partly answered.** The Governance tactical model states, for "Close unit U": the decision may place U's members; otherwise "only members whom no rule or act places are flagged 'awaiting placement', with interim effective belonging at the nearest active higher unit (C-2, D-121)" [V] `docs/publicdigit/reviews/2026-11-08-strategic-context-map-and-governance-tactical-model.md:1445`. **D-121 is accepted** ("'Awaiting placement' means only that no rule or act places the member (they sit in the fallback unit)") [V] decision record :906. **The model document itself is PROPOSED, not ratified** [V] its status line. So: the *meaning of the flag* is decided (D-121); *the fallback = nearest active higher unit* rests on a proposed text. **[PD]** confirm for release 1. |

**RK-5 verified:** D-118 "Platform default: **one geographic member belonging per member per date**; wing belongings and staff, guest or other non-member capacities are additional. An organisation's written rules may allow more" [V] decision record :903. **Several geographic belongings are not an open question; the default is decided.** Whether wings exist in release 1 is [U].

**Process note.** This analysis carries no specific restriction, so your standing instruction applies: **this package is committed.** The blueprint stays **uncommitted**, because its own commission said "Do not commit the proposal"; I will not override that again (X-1). Say if you want it committed. **No developer guide is written:** this step changes no code and fixes no contract, and a guide must be grounded in committed code. Guide `architecture/03` stays as it is. **No administrator instructions** are needed.

---

## Part A: ARB brief (ARCH-03 and the guard mechanism)

### A.1 AF-11: what is a `forumId`?

**Facts [V]:**
- Governance: `PositionKind::forumModerator(string $forumRef)`; the editor office names `seriesRef` + `UnitRef` (`PositionKind.php`).
- **T-1 (accepted, D-216):** keyed by `forumId`; returns `via: direct | containingForum`; **T1-7:** containing-forum coverage only where the rules allow; no holder identity.
- Forum design (D-158) §3.3: "**Forum: one per active unit** (created when Organisation reports the unit)"; committee forums deferred (D-56; M-TDD-01 §8).
- Direction (D-210 §4): Governance is upstream of Deliberation, and Governance never reads the map.

**Requirement that follows [I]:** to answer `containingForum`, **Governance must know, from its own upstream sources, which forum is above which.** The only upstream hierarchy Governance may read is Organisation's units (`UnitsAsAt`, D-276).

| Option | What `forumId` is | Direction rules | Containment for T1-7 | Changes accepted text? | Future committee forums |
|---|---|---|---|---|---|
| (a) derived hash `UUIDv5(ns, unitRef)` (as in my blueprint) | opaque, computed | Governance must know Deliberation's derivation rule: **a hidden contract from downstream** | computable, via the hidden rule | no | needs another rule |
| (b) minted by Deliberation | opaque, random | Governance needs Deliberation to validate it or to compute containment: **reverse dependency** | **not computable** without asking Deliberation | no | natural |
| (c) moderator office scoped by `UnitRef` | — (unit, not forum) | clean | from `UnitsAsAt` | **yes:** S3-1a `PositionKind` (D-295) and T-1's `forumId` (D-216) | needs an amendment again |
| **(e) natural key: a unit forum is identified by the unit it serves**, e.g. `ForumRef = unit-forum:{unitRef}` (a Governance-side value object, parsing the string Position already stores) | **business identity, owned by nobody's random generator** | clean: Governance reads only `UnitsAsAt` to validate the unit and to walk up the hierarchy | from `UnitsAsAt` | **no** (`forumRef` stays a string; T-1 keeps `forumId`) | `committee-forum:{organId}` later, Governance-native |

**Recommendation [P]: (e).**
- It is the only option that satisfies T1-7 without a reverse dependency and without amending D-216 or D-295.
- It matches the business language: a committee appoints "the moderator **of the Ward 4 forum**".
- **This corrects my blueprint's §8.4 recommendation (a)**, which overlooked T-1's `containingForum`.

**Consequences:**
- Deliberation keys its `Forum` aggregate for unit forums by `(organisationId, unitRef)` and owns its state (read-only / open / archived).
- Governance validates at `CreatePosition` that the unit is active (`UnitsAsAt`) and refuses otherwise.
- **Interim (before S4):** only the root unit exists (D-276), so only the root forum can get a moderator.

**For the ARB to decide:**
1. accept (e) or another option;
2. the exact string format and its value object;
3. whether "containing forum where the rules allow" needs a Governance-side rule record (RuleProvision is out of S3-1, plan §3) or is "no containment" by default in release 1.

### A.2 AF-11b: `seriesRef` (Newsletter, S6; not on F1's path)

**Facts [V]:**
- A series "exists only by a recorded committee decision" (D-58; design §2.2).
- The editor office names `seriesRef` + `UnitRef`.

**Recommendation [P]:** the series' identity is **the identifier of the Governance decision part that created it**, a Governance-owned identity. Communication's `Series` aggregate stores it as its origin key. No circularity, no reverse dependency. **Decide at the S6 plan**; not needed for F1.

### A.3 AF-12: how Deliberation and Communication learn that units begin and end

**Facts [V]:**
- Blueprint §9: "Deliberation: CreateForum (on `UnitEstablished`)".
- Design §3.4: forum archived when its unit ends; §2.2: a series ends when its scope unit ends.
- Neither event is in K-1 … K-9, T-1, T-2, T-4 or the Context Map (D-214 §5).
- D-333: at-least-once delivery, idempotent receivers.

| Option | Consequences |
|---|---|
| **(a) Organisation publishes `UnitEstablished` and `UnitEnded`** (outbox in the same transaction as the unit change; at least once; idempotent by `eventId`) | the forum's state exists before first access; archiving is explicit; same pattern as C1 and the Governance relay |
| (b) lazy: Deliberation resolves the forum from a unit query at each access | no event contract, but archive state, settings (D-52, D-55) and "created read-only" need a home anyway; a second query contract instead |

**Recommendation [P]: (a).** **Proposed minimum schema** (for ARB refinement):
- `eventId`, `schemaVersion`, `organisationId`, `unitRef`, `parentUnitRef` (null for the root);
- `effectiveFrom` or `effectiveTo` (organisation business date, PL-13 calendar), `recordedAt`.

**Consumers:** Deliberation (create, archive), Communication (end series), later others.

**Open for the ARB [I]:** whether a re-parent (blueprint ORG-04, deferred) is a third event or `UnitEnded` + `UnitEstablished`. And whether Governance needs the event for D-145 (committee ends with its unit), or whether `UnitsAsAt` already suffices. Today attachments require active units on every date (G-I7).

### A.4 The guard mechanism (Y-3: not an ARB matter unless A-3's meaning changes)

**Recommendation [P] for the S4 plan:**
- an exact per-consumer map `consumer path prefix → allowed fully qualified names`, checked in addition to the global A-3 list;
- rules O-1 … O-3, D-1, C-1 and planted cases PC-1 … PC-11 as in blueprint §8.3.

---

## Part B: Principal decision brief (plain language)

Order proposed: **P-2 → P-3 → P-1 → P-6.** P-4 (privacy, counsel) and P-5 (moderation audit scope) are needed before launch and before FOR-05's extended audit, **not now**.

### B.1 P-2: where the "who may post" rule (K-7) is built

**Why it matters:** without K-7, nobody can post in any forum.

**What is already decided:** the rule itself (D-168: the organisation's written rule, else "platform default (D-161)": in force and not suspended) and its refusal behaviour (GQ-2, GQ-3).

**The problem found [V]:** the approved S3-1 plan says K-7 is out of scope (line 47) but requires K-7 tests in S3-1d (line 71).

| Option | Plain meaning | Effect |
|---|---|---|
| **A** | a small separate step for K-7 before the Forum | the S3-1d checklist drops GQ-2 and restates GQ-3 without K-7; K-7 brings them back |
| **B** | wait for the whole S3-2 package (participation rules, mandate events, delegation) | the Forum starts later; the S3-1d checklist must still be corrected |
| **C** | build K-7 inside S3-1d (answering "default" when no written rule exists) | S3-1d grows by one query; the plan becomes consistent as it stands |

**My recommendation (analysis, not a decision):** **C.** It is the smallest change that makes the approved plan true, and recording *written* participation rules can stay in S3-2. **Your choice.**

### B.2 P-3: authorise the S3-1d and I-4 plans

- **Precondition:** S3-1c accepted after its re-review (Session A).
- **S3-1d** (Governance answers "may act", "is the forum covered", and K-7 if P-2 = C) also needs **ARB A.1** (what a forum id is).
- **I-4** (Identity answers "who is signed in, as which member"). Its plan exists and is independent.
- **Recommendation:** authorise both **plans for preparation** now, and their **implementation** separately after S3-1c's acceptance. Your choice.

### B.3 P-1: how members first enter the new register

**Two routes:**
- **Online application (MEM-07):** a person applies; a body designated by the organisation decides. **Nobody can decide until that body exists** (D-149). Open first: A-1, B-1, B-2, C-2, Q-207.
- **Import of an existing register (MEM-16):** the organisation brings its member list; each entry is recorded as attested history.
  - **Correction (Y-4):** imported members are **in good standing if their row carries a term, or "open-ended"**. Only rows without any term start lapsed: they can read, but cannot post or receive newsletters.
  - **Open first:** who may attest (no such authority exists in the records); what evidence is required; how duplicates are handled; whether a bad row stops the whole import or only itself; counsel on transferring a party's register (special-category data).
- **Staged:** import for existing organisations, application for new joiners.

**What decides it:** **who the first organisations are.** Existing parties with registers → import. New organisations → application. The records do not say who they are.

**From practice (not a decision):** parties usually treat their register as the authoritative history and do not want members to re-apply. Branch secretaries usually hold the most current lists. The attestation authority is therefore often a national or state body certifying branch lists. That is exactly the authority question PublicDigit must not assume (D-167).

### B.4 P-6: placement rules (needed before the S4 plan, not before S3-1d)

| Question | Already decided | Open |
|---|---|---|
| how many geographic units at once | **one per date by default; written rules may allow more** (D-118) [V] | — |
| who places at admission | the admitting body, only where its designation includes placement; else root (D-172, D-154 (2)) | **C-2** (automatic placement as a designation template?), **G-3** (keep the requested unit when placement is undetermined?) |
| who transfers | a designated body; one write; same date (D-154 (2), M-TDD-01 §6) | **A-4** (does Organisation or Membership own the request?), **A-8** (future-dated transfers or same-date only?) |
| unit closed: members? | "awaiting placement" means only that no act places them (D-121) [V] | **confirm the fallback "nearest active higher unit"** (proposed text, Y-5) |
| the admission message's content | the mechanism (D-210 §6) | **G-1, G-2** (an S4 design item; no decision needed from you unless Q-207 applies) |

---

## Part C: draft amendment text for the S3-1 plan (not applied; for the option you choose)

**File:** `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md`. **Session A owns it and has it open; any edit waits for your go and for Session A.**

- **If P-2 = C:**
  - in §3 "Out", replace "**K-7 participation rule** (S3-2, proposed next)" with "**recording written participation rules** (S3-2). **K-7 `ParticipationRuleAsAt` is in S3-1d** as a query answering 'platform default (D-161)' when no written rule is recorded (D-168), refused beyond `governanceClosedThrough` (GQ-2)."
  - In §5 S3-1d, add "`ParticipationRuleAsAt`".
- **If P-2 = A:**
  - in §5 S3-1d, replace "GQ-1 … GQ-3" with "**GQ-1; GQ-3 for T-1 and AuthorityCheck** (K-7 joins GQ-3 in the K-7 step)";
  - add a row "**S3-1d′: K-7** (GQ-2, GQ-3 complete)" before S5.
- **If P-2 = B:** the same S3-1d correction as A; K-7 stays in S3-2. Record in register FOR-01 / COM-01 that S5 / S6 wait for S3-2.
- **In every case:** S3-1d's T-1 uses the forum identity the ARB accepts in A.1.

---

## Part D: changes made to the (uncommitted) blueprint in this step

The analysis's minor observations, and the corrections above, are applied to the blueprint file. That file stays uncommitted (see §0). The changes:
- ID-01 / ID-02 sequenced;
- S3-1e made explicit on the critical path;
- ARCH-01 shown before ORG-08 in the story map;
- F1 item 7 named the first end-to-end test;
- §8.4's recommendation for `forumRef` replaced by option (e), pointing here;
- RK-3, RK-5, RK-6 updated with the verified facts.

## Traceability

D-56, D-58, D-118, D-121, D-145, D-149, D-154, D-158, D-161, D-167, D-168, D-172, D-210 §4 and §6, D-216 (T-1, T1-7, GQ-1 … GQ-3), D-276, D-295, D-333 · S3-1 plan lines 36–72 · C1/C2 spec §7, §9 · `Member.php:180-198`, `TimePoint.php:24`, `PositionKind.php` · Governance tactical model :1445 (PROPOSED) · blueprint §8.3, §8.4, §11, §14.
