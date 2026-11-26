# Contestation and Adjudication readiness review (Session C)

| | |
|---|---|
| **Date** | 2026-11-23 |
| **Commission** | "Session C — Principal DDD architecture review: Contestation and Adjudication readiness" (the Principal) |
| **Kind** | Architecture review and gap preparation. **Not an implementation authorisation. Not a decision record.** |
| **Reviewer** | Claude (Opus 5.5), Session C. Partly a **self-review**: it reuses Session C's validation report `2026-11-22-stakeholder-gap-validation-and-journey-analysis.md` and corrects it (§9). |
| **Repository** | branch `election-flow-updated`, HEAD `25fa09330`; 28 status entries before this review (24 other sessions' entries, including a newly modified `…/2026-11-20-governance-s3-1c-f01-independent-re-review.md` that is not Session C's; Session C's 3 uncommitted files; nothing staged). Session A's D-350 is still **uncommitted** in the decision record. |
| **Labels** | [V] verified in code or record (path:line) · [R] reported by a record · [I] inferred · [P] proposed · **PA** = Principal answer not yet numbered |
| **Changed by this review** | this file (new); validation report §4.6 corrected (§9). No code, test, migration, contract, decision record or Session A file touched. **Nothing staged or committed.** |
| **Revision 2 (2026-11-23, Principal instruction "Architecture Preparation and Evidence Clarification")** | Evidence re-verified in code. **Corrections:** (1) T-3 is a **documented, deferred** persistence requirement, not an accidental defect, and there is **no production path that raises a challenge** today (§12); (2) routing does **not** transfer the contested outcome to Adjudication, and the earlier T-3 wording implying it did was wrong (§14); (3) event terms made precise (§13); (4) G-33 and G-34 briefs reassessed (§6, revised). **Added:** §12–§15. The ARB evidence package, visibility requirements, revised readiness matrix and backlog proposals are in `2026-11-23-contestation-adjudication-arb-evidence-package.md`. HEAD `25fa09330`; a new untracked `docs/publicdigit/backlog/PBDIGIT-409-…` (another session) noted, not touched. |
| **Revision 4 (2026-11-26, Principal decision G-26a)** | **G-26a = hybrid vocabulary ACCEPTED [PA], 2026-11-26** (validation report §4.9; PBDIGIT-400 B11). Updated only §2, §5 C, §6.3, §7, §8. **No implementation authorised.** |
| **Revision 3 (2026-11-23, Principal instruction "Record Principal Decisions G-33 and G-34")** | **G-33 = Option B and G-34 = Option A ACCEPTED [PA], 2026-11-23** (recorded in validation report §4.8 and PBDIGIT-400 B9, B10; no D-number yet, D-350 still uncommitted). Updated only: §1 item 3, §2, §4 (T-2, T-5, T-7), §5 A/B, §6.1/§6.2 status, §7, §8. The briefs are kept as the text decided on. **No implementation authorised.** |

---

## 1. Principal summary (plain language)

1. **The policy is largely settled; the software is not ready for it.** The Principal has decided how challenges outside elections should behave (PG-1 … PG-4, PG-13, G-30, G-31, G-32). The existing Contestation and Adjudication code was built for **election** challenges and cannot yet represent any of this.
2. **Four code facts matter most [V]:**
   - a challenge can only target an **election** result or a determination;
   - there is **no "waiting for a reviewer" state**, and the existing `Lapsed` is a timeout that must not be used for it;
   - the facts given when a challenge is raised (who raised it, against what, and the content) are **not saved** by the current persistence. *(Revision 2: this is documented deferred work, and no production path raises a challenge today, §12);*
   - the reviewer is a **free-text** routing label. Nothing records competence, its basis, its adoption date, or independence.
3. **Two Principal questions blocked the design: G-33 and G-34** (§6). *Revision 3: both decided on 2026-11-23 (G-33 = B, G-34 = A).* Several other open questions and the ARB items still block parts of it (§5, §7).
4. **Recommendation: STOP the design of non-election Contestation and Adjudication; GO for preparation work** that needs no new decision (§8).
5. **Nothing here touches D-214 or D-266**, and nothing here blocks Membership S2, Governance S3-1d, Identity I-4, Geography, Organisation S4 or Newsletter (§7).

---

## 2. Baseline: what is accepted, open, authorised

| Category | Items |
|---|---|
| **Accepted Principal decisions (numbered)** | D-53, D-65, D-70, D-71, D-145, D-161, D-166, D-167, D-185, D-212, D-214, D-266, D-311, D-338, D-341 … D-350 (D-350 uncommitted) [V: decision record] |
| **Accepted Principal answers, not yet numbered (PA)** | D-Q1 = B; PG-1 = B + C with a mandatory onboarding block; PG-2 = A; PG-3 = B; PG-4 = B; PG-13 = A; G-30 = B; G-31 = C; G-32 = A; **G-33 = B; G-34 = A** (revision 3) [R: validation report §4.5–4.8; PBDIGIT-400 A, B1–B10] |
| **Approved architecture** | 13 contexts (D-214): **Contestation** raises and carries a challenge and routes it; **Adjudication** issues the independent determination; Governance owns organisational authority [V: baseline :91-92] |
| **Unresolved architecture (baseline)** | **U-1** storage of Contestation and Adjudication data; **U-6** the challenge is scoped to one Election, while accepted decisions require more [V: baseline :228, :230] |
| **Unresolved business questions** | PG-14, PG-15, G-24, G-28 (with N-1, N-2), G-29, "no challengeable category" (G-26a decided 2026-11-26) [R: validation report §12a] |
| **Proposals only (not accepted)** | the Governance rule catalogue (five types; type 5 accepted by D-338, the rest a proposal) [V: `2026-11-20-governance-rule-catalogue-proposal.md:1`]; X-4 (where a forum challenge is recorded) |
| **Implementation authorisation** | **none** for non-election Contestation or Adjudication; **none** for S3-1d yet (DEVELOPMENT-STATUS §F item 1) |
| **Implemented and verified** | the election challenge path: raise → admit → route; `ChallengeRouted` published; Adjudication process with horizon and expiry; determination issuance [V: code; R: developer_guide/contestation, /adjudication] |

**No contradiction found** between the repository and any accepted decision. One **latent conflict** exists (§4, T-2): `Lapsed` is a timeout, and a waiting challenge must not lapse.

---

## 3. Policy-to-code traceability matrix

| Policy | What it requires of the software | Code today [V] | Status |
|---|---|---|---|
| D-Q1 = B, PG-1 | challengeable categories and reviewing bodies come from the organisation's recorded arrangements | no representation of review arrangements in Governance; rule catalogue is a proposal | **missing** (G-01, G-26b) |
| PG-1 (onboarding block) | onboarding cannot complete without recorded arrangements | `PlatformStatus` Pending / Provisioning / Operational; no arrangement precondition | **missing** (G-27) |
| PG-1 C, PG-13 | a challenge with no competent reviewer is recorded and **waits**, with a reason visible to the member | `ChallengeState`: no waiting state (`ChallengeState.php:15-22`); `lapse()` is a "system-initiated timeout" allowed from Raised / Admitted (`Challenge.php:124-133`) | **missing; latent conflict** if a timeout were ever wired |
| D-71 | the challenged act or rule stays in force | Contestation never writes another context's facts (TP-2, `Challenge.php:28`) | **consistent** |
| PG-2 | assessment under the rules at the **original decision date** | the challenge carries no decision date and no rule-version reference; Determination has no rule-version field | **missing** |
| PG-3 | a **rule** can be challenged | `TargetType` closed set: `ElectionResult`, `Determination` (`TargetType.php:10-18`); `ContestedOutcomeRef` requires an `ElectionId` (`ContestedOutcomeRef.php`) | **missing** (U-6; needs ADR-UL) |
| PG-4, G-30 | self-review only with express authority **already in force when the challenge was submitted** | `route(string $routedTo)` (`Challenge.php:94`); `IssuedByAuthority`, `Jurisdiction` opaque strings | **missing** (no competence basis, no adoption date) |
| G-30, G-32 | a waiting challenge proceeds **without resubmission** when a competent reviewer appears | no transition out of a waiting state; no trigger from Governance | **missing** |
| G-31 | silent rules on independence → the challenge keeps waiting | no independence basis anywhere | **missing** (and must not be invented) |
| D-311, D-166 | PublicDigit never appoints or certifies a reviewer | no code appoints reviewers; `routedTo` is supplied by the caller | **consistent**, but the caller is unspecified |
| Audit (G-30 history) | challenge history, reviewer availability changes and the determination are preserved | `raise()` and `admit()` publish nothing (`CoordinatesContestation.php:34`); `Lapsed` emits no event (`Challenge.php:124-128`); **raise-time attributes are not persisted**: the mapper writes only `id`, `state`, `determination_id` (`ChallengeMapper.php:28-35`); the columns exist but are "owned by a later backlog item" (migration `2026_07_09_000001`, :28-33) | **gap** |
| G-28 minimum | the member can see the status | no route, page or read contract reaches Contestation (search of `routes/`, `resources/js/Pages`: none) | **missing** |
| Election behaviour | must stay unchanged | untouched by this review | **unchanged** |

---

## 4. Tactical design gaps (found in the code; not designed here)

| ID | Gap | Evidence [V] | Owner | Needs first |
|---|---|---|---|---|
| **T-1** | non-election targets cannot be represented; the challenge is election-scoped by construction | `TargetType.php:10-18`; `ContestedOutcomeRef` (`ElectionId` mandatory) | Contestation (published language) | ADR-UL evolution (U-6); G-26a |
| **T-2** | no waiting state. `Lapsed` is a decision-window timeout and must never mean "waiting" (PG-13: no deadline) | `ChallengeState.php:15-22`; `Challenge.php:124-133`; `lapse()` has no production caller today (only `tests/Unit/Contexts/Contestation/ChallengeTest.php:142`) | Contestation | policy is settled (PG-13; G-34 = A, revision 3); the state design waits for the ARB (U-6, ARB question 4) |
| **T-3** | raise-time facts (raiser, contested target, content, raise time) are held neither as aggregate state nor in the row; they exist only in the transient `ChallengeRaised` event. *Corrected in revision 2: the earlier sentence "Adjudication keeps the contested outcome once a challenge is routed" was wrong. Routing carries only `challengeId`, `routedTo`, `occurredAt`; Adjudication stores a contested outcome only via `admitIssuanceContext`, which has no production caller (§14).* | `ChallengeMapper.php:28-35`; migration :28-33; `ChallengeModel.php:37-41` (fillable, never written); `Challenge.php:38-42` (no such properties) | Contestation | **Classification (§12): B, a known, documented, deferred requirement**; it becomes a business-integrity risk (C) once any raise path is wired, for election and non-election challenges alike. *QA (2026-11-23): **already owned by PBDIGIT-181** (BLOCKED, contradictory record R-75 vs ADR-UL / ADR-PL), consumed by **PBDIGIT-196** (no filing entry point); found earlier as "T-2" in the 2026-10-09 remediation gate (`docs/publicdigit/reviews/2026-10-09-adjudication-remediation-gate.md:47-54`). No new story; the identifier "T-3" in this review is unrelated to that gate's "T-3".* |
| **T-4** | no original-decision date or applicable rule version on the challenge or the determination | `Challenge.php`; `Determination` value objects | Contestation, Adjudication; Governance supplies versions (`RuleValidity`, proposal §2) | G-24, G-26b |
| **T-5** | the reviewer is a free-text label; no competence basis, adoption date, or independence basis | `Challenge.php:94`; `IssuedByAuthority.php`; `Jurisdiction.php` | Governance answers; Contestation records the answer | G-26b, S3-1d (AuthorityCheck); G-33, G-34 decided (revision 3) |
| **T-6** | no Governance published-language query "is this decision challengeable, and who may review it now?" | no such port in `app/Contexts/Governance/Application` | Governance | G-01 / G-26b (ARB question 4), S3-1d |
| **T-7** | no resume path (waiting → routed) and no signal that a reviewer became available | no event or query | Contestation, triggered by Governance facts | G-32, G-34 (settled); ARB question 4 |
| **T-8** | no member status contract; no organisation view of waiting cases that carries **no** authority to decide | no routes or pages | Contestation (read model) | G-28, G-29 |
| **T-9** | the waiting period must not sit inside the Adjudication **process**: its horizon expires processes (`Opened` onwards) | `AdjudicationProcessStatus.php` (`Expired`); developer_guide/adjudication/05 | Adjudication | design rule [P]: route only when a competent reviewer exists |
| **T-10** | `Legitimacy` and `Determination` are shaped for election legitimacy; remedies for a rule challenge (e.g. a rule found not properly adopted) are unmodelled | `Legitimacy.php`; `Determination.php` | Adjudication; effects applied by Governance (baseline :92) | ARB; D-212 change request |
| **T-11** | storage location of challenges and determinations (central or per organisation) | baseline U-1 (:228); `challenges.organisation_id` exists | Platform / ARB | U-1 |

**Not to do (prompt and policy):** no new state or target type merely because it is missing; no reuse of `Lapsed`; no default independence test; no platform reviewer.

---

## 5. Policy-to-architecture gap analysis

### A. G-33: independence at onboarding — **DECIDED: Option B, 2026-11-23** (revision 3)
See §6.1. **Data consequence of Option B:** the independence waiting reason applies only to reviewers who become available **after** a challenge exists. Governance's answer must therefore say whether the competent body was already recorded before the challenge (onboarding arrangement: no independence precondition) or became available later (independence must be defined by the organisation's rules, G-31). A recorded arrangement **may** carry an independence provision, but for onboarding bodies it is not a precondition. Contestation is told "later reviewer, independence undefined → wait"; it never interprets rules itself. PG-4 (no self-review without express authority) applies to both kinds.

### B. G-34: retrospective self-review — **DECIDED: Option A, 2026-11-23** (revision 3)
See §6.2. **Lifecycle consequence:** Governance's answer about a reviewer must include **when the competence was adopted** and **whether the reviewer is the body that made the challenged decision**, so the rule "not adopted after the challenge was submitted" is applied in **every** category. The comparison needs the domain submission time (§15), never `created_at`.

### C. G-26a / G-26b: categories and review arrangements
- **Strategic ownership [V: baseline :91-92; D-Q1 = B]:** the **content** (which categories, which reviewer) is the organisation's rule, so **Governance** owns it. Contestation **consumes** an answer; it never reads Governance's rules.
- **Authoritative source:** a recorded provision with the catalogue's shared parts `RuleScope`, `RuleValidity` (`effectiveFrom`, `effectiveUntil`, `recordedAt`) and `RuleSource` [V: rule catalogue proposal §2]. These already give **versioning** (PG-2) and **adoption date** (G-30).
- **Query direction:** Contestation → Governance (published language, ARB question 4), answered **as at a date**, refused beyond `governanceClosedThrough` as the S3-1 plan specifies for S3-1d queries [R: GQ-2, D-347; not implemented].
- **Representation options (G-26b, ARB):** a form of an existing rule type (appointment, type 1; delegation, type 3), or a new type. **No sixth rule type is created here.** That needs an architecture decision (PBDIGIT-395 / D-338 line).
- **Vocabulary (G-26a, Principal):** **DECIDED 2026-11-26: hybrid** (a small standard PublicDigit vocabulary plus organisation additions; revision 4). The recommendation was hybrid, consistent with PBDIGIT-395 Option C (developers define the types; organisations adopt their own rules).

### D. G-27: onboarding enforcement
- **Platform** owns the registry status (`pending` → `provisioning` → operational, D-185) and the founding application.
- **Governance** owns the arrangements' content.
- **Recommendation [P]:** Platform holds a **precondition flag** ("review arrangements declared") that it **receives** from Governance (an event or a published query answer), never by inspecting rule content. Platform then gains no review competence. ARB to confirm the direction (event vs. query) and whether Governance exists for an organisation before `operational`.
- **Dependency:** PG-14 (existing organisations), the "no challengeable category" question.

### E. G-28 and G-29: waiting communication; non-challengeable categories
- **Minimum member-visible status** (PG-13 requires the member be informed): a **pull** status on the member's challenge ("waiting: no authorised reviewer", or "waiting: independence not defined by the organisation's rules", G-31) with the date raised. **No e-mail, reminder or channel is assumed** (N-1, N-2 open).
- **Organisation visibility:** a list of waiting cases for the organisation's authorised representatives, **read-only**: seeing a case grants no authority to decide it (D-311 logic applied inside the organisation; authority comes only from Governance).
- **Status visibility ≠ notification.** Notifications (push) need N-1, N-2; a reminder to the organisation is **not** part of PG-13 (G-28).
- **Explicit non-challengeable category (G-29):** the organisation's recorded rule says no review exists. That is **not** a missing arrangement (validation report §4.5, situations A/B). The member-facing handling is open (G-29).
- **"No challengeable category" satisfying the block:** open Principal question. PG-1 allows declaring categories non-challengeable; declaring **all** leaves no route. PublicDigit may **not** invent a minimum review right (standing instruction), so only the Principal can set a floor.

### F. PG-14 and PG-15 (kept separate)
- **PG-14 (existing organisations):** decision needed: whether, and by when, organisations already served must record arrangements; and what happens to challenges raised before that.
- **PG-15 (moderator recusal):** decision needed: is D-53's recusal an independent protection (applies even where the rules allow self-review) or a default for silent rules (consistent with PG-4)? Only affects the moderation-challenge design (S5-f).

---

## 6. Decision briefs (recommendations are not decisions)

### 6.1 G-33 decision brief (revised, revision 2) — **DECIDED: Option B [PA], 2026-11-23** (revision 3; brief kept as the text decided on)

> **Decision (Principal, 2026-11-23):** the special independence requirement of G-31 applies to reviewers who become available after a challenge exists. A competent review body recorded at onboarding may hear a challenge even if the rules do not separately define reviewer independence. PG-4 unchanged. Reason: organisations can use arrangements established in advance; the stronger safeguard stays for reviewers appointed after a dispute arises. The scope condition in the recommendation below is thereby answered: G-31 is confined to later reviewers.

**Exact question:** Does the G-31 independence requirement also apply to review bodies recorded during organisational onboarding (PG-1), or only to reviewers who become available later (G-30, G-32)?

**Existing accepted policy:**
- PG-1: the organisation records its review arrangements at onboarding.
- PG-4: self-review only with express written authority.
- G-30 B: a later **genuinely independent** and competent reviewer may hear a pending challenge.
- G-31 C: where the applicable rules are silent about reviewer independence, the challenge waits until the organisation's rules define it; separate membership, different structure or prior designation are **not** proof of independence.
- G-32 A: later availability applies to all waiting challenges, without overriding G-31.

**Scope note [I]:** G-31 was asked in the context of later reviewers (G-30), but the Principal's explanatory example ("rules name a review body but say nothing about reviewer independence … the challenge waits") is general. **G-33 is therefore a question about the scope of G-31, which only the Principal can set.** Option A is the literal, general reading of G-31; Option B confines G-31's waiting rule to later reviewers.

| | **Option A: independence required at onboarding as well** | **Option B: only for later reviewers** |
|---|---|---|
| Constitutional principle | every reviewer must meet a written independence standard; no reviewer is presumed independent | a reviewer chosen **before** any dispute is accepted as the organisation recorded it; the independence safeguard targets reviewers chosen **after** a dispute exists |
| Newly onboarding organisations | must record an independence provision with each review body, or their challenges will wait | record review bodies as now; independence only if their own rules require it |
| Existing organisations | same requirement once they record arrangements (timing: PG-14) | unchanged by G-33 |
| Challenges already waiting | still wait until both a reviewer and an independence definition exist | a waiting challenge proceeds to an onboarding body as soon as one is competent; a later reviewer still needs G-31 |
| Organisation must define independence in its written rules? | **yes, for every review body** | **only** if it wants a later reviewer to hear waiting challenges (or its own rules require it) |
| Risk of different standards | none: one standard | **initial and later reviewers judged differently**; an organisation could prefer to record bodies at onboarding to avoid defining independence |
| Main risk | many challenges wait in organisations whose statutes name a body but not an independence standard | an onboarding body controlled by the body whose decision is challenged can hear the case (PG-4 still forbids the same body reviewing itself) |
| Evidence that would support it | organisations' statutes routinely lack composition rules for review bodies; stakeholder evidence that members distrust named bodies | organisations' statutes routinely fix the composition of their review bodies in advance (for German parties, the Party Act requires arbitration bodies whose members are not on the executive [external knowledge, not verified in the repository]); discovery questions in the validation report §14 |

**Recommendation [P], a recommendation only: Option B**, on the condition that the Principal intended G-31 to address reviewers chosen after a dispute. If G-31 was meant as a general standard, Option A follows from it. **The designation at onboarding is not treated as proof of independence under either option**; Option B simply does not require a separate independence test for onboarding bodies.

**Exact Principal decision required:** "G-33 = A" or "G-33 = B" (and, implicitly, whether G-31 is general or confined to later reviewers).

### 6.2 G-34 decision brief (revised, revision 2) — **DECIDED: Option A [PA], 2026-11-23** (revision 3; brief kept as the text decided on)

> **Decision (Principal, 2026-11-23):** the prohibition on retrospective self-review applies to every challenge category. A body that made the challenged decision cannot obtain authority to review that challenge through a rule adopted after the challenge was submitted. A later-authorised reviewer from another body may hear it, subject to G-30 … G-33. Reason: an organisation cannot change its rules after a dispute has begun to make the challenged body the judge of its own decision. Accepted as a restriction on organisational autonomy. In the table below, row 2 under G-32 is now **forbidden**.

**Exact question:** Under G-32, does G-30's prohibition on **retrospective self-review** (a body gaining, by a rule change after a challenge was submitted, authority to review its own challenged decision) apply to **every** waiting challenge category, or only to rule challenges (PG-13)?

**Existing accepted policy:** PG-2 (substantive rules at the original decision date); PG-4 (self-review only with express written authority); G-30 B (for rule challenges: later independent reviewer may hear; no retrospective self-review); G-32 A (later availability for all waiting challenges; G-31 not overridden).

**Four things kept apart:**

| | Under G-30 (rule challenges) | Under G-32 (all categories) | Changed by G-34? |
|---|---|---|---|
| 1. later **availability** of a competent reviewer | allowed | allowed | no |
| 2. later adoption of competence **by the challenged body itself** | **forbidden** | **undecided** | **this is G-34** |
| 3. later adoption of competence **by another authorised body** (e.g. the congress designates a tribunal) | allowed, if independent (G-31) | allowed (G-32), subject to G-31 | no |
| 4. substantive rules for the original decision | original decision date (PG-2) | original decision date (PG-2) | no |

| | **Option A: extend the full G-30 safeguard** | **Option B: availability only** |
|---|---|---|
| What it does | row 2 becomes "forbidden" for every category | row 2 stays undecided for non-rule categories; each needs its own analysis |
| Extends or adds? | **extends an existing safeguard to new categories.** For those categories it is a **new constraint on organisations**: they can no longer authorise a body to review its own earlier decision by a later rule change | adds nothing |
| Challenge lifecycle | one resume rule for every waiting challenge | rule challenges have one resume rule; others are blocked from design until analysed |
| Rule versions | needs the **adoption date** of the reviewer's competence, compared with the **challenge submission time** (temporal facts §15) | same facts, used only for rule challenges |
| Reviewer appointment | the challenged body cannot become its own later reviewer in any category | unchanged for non-rule categories |
| Risk | restricts organisational autonomy beyond what was decided for rules | a body that, for example, suspended a member could later authorise itself to hear the challenge (subject to PG-4 and the then-applicable rules) |

**Recommendation [P], a recommendation only: Option A.** The risk G-30 addresses (a body making itself judge in its own cause after the dispute exists) does not depend on the category, and one rule is easier for members to understand. It **is** a broader constraint than G-30 as decided, which is why it needs the Principal's explicit decision.

**Exact Principal decision required:** "G-34 = A" or "G-34 = B".

*History:* the first versions of §6.1 and §6.2 (2026-11-23, revision 1) recommended the same options with shorter reasoning, and cited the German Party Act without marking it as external knowledge. They are replaced by the above.

### 6.3 Other open questions (brief; full options in the validation report §12a)

| Question | Recommendation [P] | Why |
|---|---|---|
| G-26a categories | hybrid vocabulary: **decided as recommended, 2026-11-26** | matches PBDIGIT-395 Option C |
| G-27 enforcement | Platform receives a flag from Governance | Platform gains no review competence (ARB to confirm) |
| G-28 minimum | pull status only, until N-1, N-2 | PG-13 requires informing; no channel decided |
| G-29 | transparent refusal showing the recorded basis | honest; implies no review right |
| "no challengeable category" | Principal decision only | a floor would be a platform constitutional standard |
| PG-14 | transition period, never blocking a live election | avoids disrupting existing customers |
| PG-15 | default only (consistent with PG-4) | organisational autonomy, as in G-31 |
| G-24 | record the evidentiary gap; the reviewer decides on available evidence | review still happens; nothing invented |

---

## 7. Dependency and readiness matrix

| Gap | Question / decision | Owner | Evidence | Missing contract | Depends on | Blocks | Prep without Principal? | Principal decision needed |
|---|---|---|---|---|---|---|---|---|
| G-33 | independence at onboarding | Governance (content) | none | "onboarding body or later reviewer" and, for later reviewers, independence defined, in the competence answer | ARB question 4, G-26b | design | yes | **decided: B** (rev. 3) |
| G-34 | self-review ban scope | Contestation guard; Governance date | none | adoption date and "same body as the decider" in the competence answer | ARB question 4; submission time (PBDIGIT-181) | design | yes | **decided: A** (rev. 3) |
| G-26a | category meaning | Governance | proposal only | final list wording (with G-26b) | — | design | yes | **decided: hybrid** (rev. 4) |
| G-26b / G-01 | representation | Governance | rule catalogue proposal | provision form | ARB (G-26a decided) | design | **yes (ARB package)** | none (ARB) |
| G-27 | onboarding enforcement | Platform ↔ Governance | `PlatformStatus` | flag event or query | PG-14, ARB | implementation | yes (ARB package) | PG-14 |
| G-28 | communication | Contestation read model; Communication | none | status contract | N-1, N-2 | production | yes (status contract) | N-1, N-2 |
| G-29 | non-challengeable | Contestation | none | refusal contract | — (G-26a decided) | design | yes | option |
| PG-14 | existing organisations | Platform / Principal | none | — | — | production | no | **yes** |
| PG-15 | recusal | Governance / Deliberation | D-53 | — | — | S5-f design | no | **yes** |
| G-24 | missing historical rules | Governance | `RuleValidity` (proposal) | "version unknown" answer | — | design | yes | option |
| T-1 / U-6 | non-election target | Contestation | `TargetType.php` | ADR-UL | ARB (G-26a decided; category ≠ target type) | design | **yes (ADR-UL draft)** | none (ARB) |
| T-2, T-7 | waiting / resume | Contestation | `ChallengeState.php` | state and transitions | U-6, ARB question 4 (G-34 decided) | design | partly | none (policy settled) |
| T-3 | raise facts not persisted | Contestation | `ChallengeMapper.php:28-35` | mapper extension | — | correctness (also election) | **yes (story)** | authorisation only |
| T-4 | decision date / version | Contestation, Adjudication | none | fields | G-24, G-26b | design | yes | — |
| T-5, T-6 | reviewer competence answer | Governance | no port | published query | S3-1d, G-26b | implementation | yes (ARB question) | S3-1d go |
| T-8 | member / organisation views | Contestation | none | read contracts | G-28, G-29 | production | yes | — |
| T-10 | non-election remedies | Adjudication → Governance | `Legitimacy.php` | remedy model | D-212 change request | design | yes (ARB) | — |
| T-11 / U-1 | storage | Platform / ARB | baseline :228 | — | — | design | yes (ARB) | — |

**Grouped:**
- **Prepare now (no new Principal decision):** an ARB package covering U-1, U-6 / ADR-UL, G-26b, G-27 direction, ARB question 4 (the Governance competence query with adoption date) and T-10; a backlog story for T-3; draft member-status and organisation-view contracts (read-only).
- **Waited for G-33 / G-34 (decided 2026-11-23, revision 3):** the waiting/resume state design (T-2, T-7) and the reviewer-competence answer's shape (T-5) are **unblocked at policy level**; they still wait for the ARB (U-1, U-6, G-26b, ARB question 4).
- **Wait for other open questions:** ~~G-26a (vocabulary)~~ (decided 2026-11-26); PG-14 and "no challengeable category" (onboarding); PG-15 (S5-f); G-24; G-28 with N-1, N-2 (notifications); G-29.
- **Unrelated, must not be delayed:** Membership S2 acceptance items and MEM-12; **Governance S3-1d** (its go is pending with the Principal); Identity I-4; Reference Geography readiness; Organisation S4 (G-06); Forum S5 except S5-f; Newsletter S6; election challenge behaviour.

**D-214 / D-266:** not affected. Ownership stays: Contestation routes, Adjudication determines, Governance owns authority. The non-election challenge capability is not in D-266's S2 … S6; **placing it is a Principal decision** (validation report §15).

---

## 8. Stop / go recommendation

| | Recommendation |
|---|---|
| **Non-election Contestation and Adjudication tactical design** | **STOP** until: ~~G-33 and G-34 are decided~~ (done, 2026-11-23); ~~G-26a is decided~~ (done, 2026-11-26); ARB has settled U-1, U-6 (ADR-UL), G-26b and ARB question 4; S3-1d provides the AuthorityCheck foundation |
| **Implementation** | **STOP** (not authorised; needs EP-01 plans and the Principal's go after the design) |
| **Preparation** | **GO** for: the ARB package (§7, "prepare now"); read-only contract drafts; Principal briefs (§6). All of it is Session C work, proposals only |
| **T-3 (raise facts not persisted)** | **Raise a backlog story** (Contestation; documented deferred work, §12; applies to election challenges too once a raise path exists); needs its own authorisation; not part of this track. *Proposal: ARB evidence package §8.* |

---

## 9. Correction to Session C's validation report (made transparently)

`2026-11-22-stakeholder-gap-validation-and-journey-analysis.md` §4.6, audit row, said: "Contestation emits events (`ChallengeRaised`, `ChallengeRouted`, …) | consistent with append-only practice".

**This was inaccurate:**
- `ChallengeRaised` is recorded but **not published** (`raise()` and `admit()` publish nothing);
- `Lapsed` emits no event;
- the raise-time attributes are **not persisted** (T-3).

The row is corrected in place, with a note pointing here.

## 10. Proposed updates to Session C's own files (not applied unless stated)

| File | Proposed change | Rationale | Applied? |
|---|---|---|---|
| `docs/publicdigit/architecture/reviews/2026-11-22-stakeholder-gap-validation-and-journey-analysis.md` §4.6 | correct the audit row (§9) | verified inaccuracy | **yes** |
| same file, header | pointer to this review | navigation | **yes** |
| `docs/publicdigit/backlog/PBDIGIT-405-deliberation-forum-s5-epic.md` S5-f | add T-1, T-2, T-5 as blockers of the moderation-challenge design | traceability | no (proposed) |
| new backlog item `PBDIGIT-nn` (Contestation) | **persist raise-time challenge facts** (T-3), with a RED test that reloads a raised challenge and reads its target and raiser | an existing gap; the "discovered work becomes backlog" rule | no (proposed; numbering and creation on the Principal's go) |
| new backlog item `PBDIGIT-nn` (ARB package) | non-election challenge architecture package (§7 "prepare now") | gives the preparation work a home | no (proposed) |

## 11. Limitations

- **Read:** Contestation and Adjudication domain, application and persistence code; their migrations; the test inventory (not run); developer guide titles; the baseline rows; the rule catalogue proposal §1–3; DEVELOPMENT-STATUS.
- **Not run:** any test. **Not read in full:** every developer guide; the Adjudication service internals beyond state and value objects; the election UI.
- **Assumption [I]:** no other code path writes the raise-time columns (search found none in `app/`).
- **Not done:** no state, target type, contract, story or decision was created.

---

## 12. T-3 investigation: challenge submission facts (revision 2)

| Question | Finding | Evidence |
|---|---|---|
| Attributes created at submission | `ChallengeId`, `RaiserStandingRef`, `ContestedOutcomeRef` (election, target type, target id), `SubmittedContent`, submission time `$at` | [V] `Challenge::raise`, `Challenge.php:60-71` |
| Held as aggregate **state** | only `id`, `state` (and later `determinationId`). Raiser, target, content and time are **not** properties of the aggregate; they exist only inside the `ChallengeRaised` event object | [V] `Challenge.php:36-42`, `:67-68` |
| In the database schema | `id`, `organisation_id`, `state`, `determination_id`, `raiser_standing_ref`, `contested_election_id`, `contested_target_type`, `contested_target_id`, `submitted_content`, `created_at`, `updated_at`. **No submission-time column** (only the infrastructure `created_at`) | [V] migration `2026_07_09_000001_create_challenges_table.php:20-35` |
| Mapped when saving | `id`, `state`, `determination_id` | [V] `ChallengeMapper.php:28-35` |
| Restored on reconstitution | `id`, `state`, `determination_id` | [V] `ChallengeMapper.php:37-48`; `Challenge::reconstitute`, `Challenge.php:49-58` |
| Any other writer of the raise-time columns | **none** in `app/` (search for the column names: only the model's fillable list) | [V] `ChallengeModel.php:37-41`; search |
| Previously documented as deferred? | **yes**: "maps only the reaction-relevant columns … a later backlog item extends this mapper (additively) to own them"; developer guide "Don't add raise-time columns to the mapper in this slice; they are owned by a later ticket" | [V] `ChallengeMapper.php` docblock :18-21; `developer_guide/contestation/03_persistence.md:17, :39`; migration comment :28 |
| Is there a production path that raises a challenge? | **no**: `ContestationService` is bound in Contestation's provider, but no route, controller, console command or other context calls `raise()` | [V] search of `app/` outside `app/Contexts/Contestation`, and of `routes/` |
| Affects election challenges? | yes, in the same way **once** a raise path exists: the model is shared | [V] same code path |

**Classification:** **B, a known, documented, deferred persistence requirement.** Not A: the omission is deliberate and written down. **Not yet C in production:** with no raise path, no user's submission can currently be lost. **It becomes C** (a data-loss and business-integrity risk) the moment a raise path is wired: a reloaded challenge would no longer say who raised it, what it contests, what it says, or when it was submitted. For a **waiting** challenge (PG-13, G-32) that is exactly the information the later reviewer needs. "No resubmission" would then be unfulfillable.

**Business consequence (once wired):** a member's challenge could be "waiting" with no record of its subject or its author; a later reviewer could not hear it without resubmission (contrary to G-32); PG-2 and G-30 date comparisons would have no submission time.

**Minimum evidence to prove it:** a feature test that raises a challenge through `ContestationService`, reloads it through the Eloquent repository in a fresh unit of work, and asserts that the raiser, the contested target, the content and the submission time are retrievable. It is expected to fail (RED) today. **Not written** (no tests in this assignment). Backlog proposal: ARB evidence package §8.1.

## 13. Domain-event and audit lifecycle (revision 2)

**Terms used strictly:**
- **created**: the event object is constructed;
- **collected**: appended to the aggregate's in-memory list (`recordedEvents`);
- **persisted**: written to durable storage;
- **published**: handed to the outbox for cross-context delivery;
- **consumed**: handled by another context's inbox;
- **audit history**: a durable record intended to be kept as evidence.

| Event / transition | Created | Collected | Persisted | Published | Consumed | Durable audit history |
|---|---|---|---|---|---|---|
| `ChallengeRaised` | yes, in `Challenge::raise` (`Challenge.php:68`) | yes | **no**: `raise()` saves the row via the mapper and never pulls events (`CoordinatesContestation.php` `raise`, :69-83) | **no**: policy "raise() and admit() publish NOTHING" (`CoordinatesContestation.php:34-38`); no hydrator | **no** consumer | **none**: discarded at the end of the request |
| `ChallengeAdmitted` (for completeness) | yes (`Challenge.php:77`) | yes | no | no | no | none |
| `ChallengeRouted` | yes, in `route()` (`Challenge.php:98`) | yes | **yes, as an outbox row**: the service selects it by type and the adapter writes `outbox_events` with status `pending` (`ChallengeOutboxAdapter.php:51-70`); the challenge row's state becomes `routed` | **yes**: the relay hydrates it (`ChallengeRoutedHydrator.php:44-57`), payload `schema_version 1`, `challengeId`, `routedTo`, `occurredAt` | **yes**: Adjudication's `ChallengeRoutedReactionHandler` opens a process from `challengeId` only (`ChallengeRoutedReactionHandler.php:68-73`) | **partial**: the outbox row is a **delivery record**, not an audit log. *QA (2026-11-23):* rows move `pending` → `completed`, or are retried every 5 minutes and set `failed` after 5 attempts; "the original row is always kept"; no code deleting or pruning `outbox_events` was found [V: `OutboxEvent.php:47-72`, `OutboxEventProcessor.php:12-13`, `ConnectionOutboxProcessor.php:26-31`; search]. So rows **persist indefinitely by default**, but **no retention policy** governs them: **NOT VERIFIED as audit**. The Adjudication process row is durable for Adjudication |
| `Lapsed` (a transition, not an event) | **no event** (`Challenge.php:124-133`) | — | the state `lapsed` would be saved by the mapper | no | no | the docblock names a "decision-window timeout log"; **no implementation found** [V: search]. `lapse()` has no production caller |

**Consequence for G-30 / G-32:** no durable history exists today of when a challenge was raised or how it waited. A waiting/resume design must make those facts durable deliberately; it cannot rely on unpublished internal events. **Which mechanism** (aggregate state, an event store, an audit context) is an ARB question, not decided here.

## 14. Facts before, during and after routing (revision 2)

| Stage | Facts held | Where | Evidence |
|---|---|---|---|
| Contestation, before routing (Raised, Admitted) | id, organisation, state, infrastructure timestamps. **Not** raiser, target, content or submission time | `challenges` row | [V] §12 |
| Transferred at routing | `challengeId`, `routedTo` (free text), `occurredAt` | `ChallengeRouted` payload v1 | [V] `ChallengeOutboxAdapter.php:61-66` |
| Adjudication, after routing | the process (challenge reference, status, timestamps, horizon). The **contested outcome and evidence envelope** arrive only through `AdjudicationProcessManager::admitIssuanceContext`, which "names WHERE those facts land, never WHO delivers them" and **has no production caller** (only `ConcludeToIssuanceSeamTest`) | `adjudication_processes`; `determinations` (contested outcome stored when a determination is issued, `DeterminationMapper.php:43`) | [V] `AdjudicationProcessManager.php:85-107`; search |
| A challenge that waits and is never routed | only Contestation's pre-routing facts (first row) | — | [V] |

**Adjudication's post-routing persistence does not solve Contestation's pre-routing gap.** Routing does not even carry the contested outcome. *(Revision 1's T-3 wording implied otherwise; corrected in §4.)*

## 15. Temporal-facts inventory (revision 2; no field names or schema proposed)

| Fact | Meaning | Who holds it today | Policy that uses it |
|---|---|---|---|
| **Original challenged-decision date** | the date the challenged decision (resolution, membership act, moderation act, rule adoption) was taken | Governance: a Resolution's decision date [V `Resolution.php:32`]; Membership acts carry their own dates [R]; moderation acts: no Deliberation context yet [V absent]. **Contestation holds none** | **PG-2** (selects the substantive rules) |
| **Challenge submission time** | when the member submitted the challenge | passed into `Challenge::raise` and `ChallengeRaised`, **not persisted** (§12); the row's `created_at` is an infrastructure timestamp, not a domain fact | **G-30** (the comparison point "after the challenge was submitted"); **G-32** ("no resubmission" keeps the original) |
| **Applicable substantive rule version and its effective date** | the provision in force on the original decision date | proposed `RuleValidity` (`effectiveFrom`, `effectiveUntil`) [V: rule catalogue proposal §2, not implemented] | **PG-2** |
| **Rule adoption date** | when the competent body adopted a provision | the adopting Resolution's decision date via the proposed `RuleSource` [proposal] | **G-30** (a rule adopted after submission cannot give the challenged body review power); PG-3 (legitimacy of adoption) |
| **Rule recording date** | when the adoption was recorded on the platform (may be later than adoption) | proposed `RuleValidity.recordedAt` [proposal]; Governance already distinguishes recording from deciding (decision log, `governanceClosedThrough`) [V] | completeness boundary for any "as at" answer; **not** a substitute for the adoption date |
| **Reviewer competence adoption date** | when the provision making a body competent to review was adopted | **not representable**: review competence has no representation (G-01, G-26b) | **G-30**, and **G-34** (decided A: every category) |
| **Reviewer availability date** | when a competent (and, where required, independent) reviewer actually exists, e.g. the tribunal is constituted or its members' terms start | Governance tenures and positions exist [V S3-1a…c]; no answer tying them to review competence | **G-32** (the waiting challenge may proceed from then) |

**These six facts must stay distinct.** In particular:
- the adoption date ≠ the effective date ≠ the recording date;
- the submission time ≠ the row's `created_at`;
- the availability date ≠ the competence adoption date (a tribunal may be provided for in the rules long before it is constituted).
