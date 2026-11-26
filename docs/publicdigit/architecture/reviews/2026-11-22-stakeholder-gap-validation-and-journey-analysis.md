# Stakeholder gap validation and end-to-end journey analysis (Session C)

| | |
|---|---|
| **Date** | 2026-11-22 |
| **Commission** | "Session C — Stakeholder Architecture Gap Validation and End-to-End Journey Analysis" (the Principal) |
| **Follow-on review** | `docs/publicdigit/architecture/reviews/2026-11-23-contestation-adjudication-readiness-review.md`: code-level readiness of Contestation and Adjudication for the decided challenge policy; decision briefs for G-33, G-34 with recommendations (both decided 2026-11-23, §4.8). |
| **Principal clarification (2026-11-22; confirmation of existing direction, not a new decision)** | **D-214 stays: 13 canonical bounded contexts.** The six product areas (Identity, Geography, Organisational, Membership, Membership Forum, Newsletter) are **delivery groupings**, not replacement contexts. **D-266 stays:** Membership S2 → Governance S3 → Organisation S4 → Forum S5 → Newsletter S6. Identity may proceed independently where authorised; Geography prerequisites in parallel where safe and authorised. No accepted decision is reopened; nothing is authorised by this. |
| **Principal decisions recorded** | **PG-1 … PG-4 [PA], 2026-11-22** (§4.5); awaiting formal D-numbers (Session A, PBDIGIT-400). **PG-13 = Option A [PA], 2026-11-22 (later instruction): the challenge waits** (§4.5, "PG-13 decided"). **G-30 = Option B [PA], 2026-11-23: a later independent reviewer may hear a pending challenge; no retrospective self-review** (§4.6). **G-31 = Option C and G-32 = Option A [PA], 2026-11-23** (§4.7). **G-33 = Option B and G-34 = Option A [PA], 2026-11-23** (§4.8). **G-26a = hybrid vocabulary [PA], 2026-11-26** (§4.9). All await their D-numbers. |
| **Principal direction applied** | **D-Q1 = Option B:** each organisation defines, by its own written rules, which decisions may be challenged and which competent body reviews them (2026-11-22; not yet a D-number) |
| **Reviewer** | Claude (Opus 5.5), Session C, as Principal DDD architect and requirements analyst. **Self-review** of the earlier stakeholder review (`…/2026-11-22-stakeholder-needs-and-architecture-sufficiency-review.md`). |
| **Provenance and change history** | **(1) Original analysis (2026-11-22):** read-only; created this report only; no other file changed.<br>**(2) Recording PG-1 … PG-4 (2026-11-22):** added §4.5, PG-13, PG-14 and G-24 … G-28 to this report, and **modified two backlog documents**: `docs/publicdigit/backlog/PBDIGIT-400-…` (second handover to Session A) and `docs/publicdigit/backlog/PBDIGIT-405-…` (story S5-f).<br>**(3) Correction pass (2026-11-22):** corrected this report (provenance; non-challengeable versus uncovered categories; the D-53 / PG-4 relationship; the G-02 history; the G-26 split; the risk list), PBDIGIT-400 (D-Q1 kept separate) and PBDIGIT-405 (scope and D-53).<br>**(4) Final integrity pass (2026-11-22):** this report only (risk 1, single G-29 entry, §12a decision brief, the Principal's clarification). PBDIGIT-400 and PBDIGIT-405 were checked and needed no further change in that phase.<br>**(5) PG-13 recorded and Principal corrections A–D (2026-11-22):** this report (PG-13 = A and its implications, new gap G-30; §12 old rows marked historical; §15 dependency wording; risk 1 split; §1 status counts), PBDIGIT-400 (PG-13 handed over) and PBDIGIT-405 (S5-f dependency). Committed as `1bce2989e`.<br>**(6) G-30 recorded (2026-11-23):** this report (§4.6 decision and consistency review; G-31, G-32), PBDIGIT-400 (B6 and a ready-to-record text), PBDIGIT-405 (S5-f). The formal decision record was **not** edited (Session A's file, holding uncommitted D-350). Committed as `63b758b6d`.<br>**(7) G-31 and G-32 recorded (2026-11-23):** this report (§4.7; G-33), PBDIGIT-400 (B7, B8), PBDIGIT-405 (S5-f). Formal decision record again **not** edited: D-350 still uncommitted (stop condition). Committed as `25fa09330`.<br>**(8) Principal review of (7) (2026-11-23):** G-33 options added; Session C's inference about G-32 withdrawn and opened as G-34 (§4.7, §12a); PBDIGIT-400 caution. Not committed (no commit authorised by that prompt).<br>**(9) G-33 and G-34 recorded (2026-11-23):** this report (§4.8; gap rows; §4.7 notes; §12a; dependencies), PBDIGIT-400 (B9, B10, rows D-nnn+4, D-nnn+5), the three 2026-11-23 Contestation/Adjudication reviews. Formal decision record **not** edited: D-350 still uncommitted. Not committed (commission forbids it); committed later on the Principal's approval as `e7611ef0a`.<br>**(10) G-26a recorded (2026-11-26):** this report (§4.9; gap row; §12a; dependencies), PBDIGIT-400 (B11, row D-nnn+6, numbering note), the three 2026-11-23 Contestation/Adjudication reviews.<br>**Never changed in any phase:** code, migrations, contracts, the decision record, register rows, Git history. **No commit. No test run.** |
| **Labels** | [V] verified this session (path:line) · [R] reported by a record · [I] inferred · [P] proposed · **NE** = not evidenced in the reviewed repository · **NFV** = not fully verified, further inspection required |
| **Knowledge classes** | **Established** (accepted decision or requirement) · **Inferred** (architecture analysis) · **Unvalidated** (needs real stakeholders) |

---

## 1. Repository baseline [V]

- Branch `election-flow-updated`; HEAD `991d878f8` (unchanged since the previous review).
- `git status`: 24 entries. Six are new since the previous review, and **all belong to Session A's PBDIGIT-399 work or session logs**:
  - `app/…/PostgresGovernanceStore.php`;
  - `tests/Feature/…/PostgresCommitFailureTest.php`;
  - `docs/publicdigit/governance/evidence/2026-11-22-pbdigit399/`;
  - `developer_guide/governance/16_…`;
  - the decision record (modified again);
  - `.claude/sessions/2026-11-22.md`.
- The previous Session C report is untracked. **None of these files was touched.**
- **Status counts are point-in-time** (Principal correction D): 24 entries at the original analysis; **27 entries at the final integrity pass and at phase (5)** (same branch, same HEAD `991d878f8`). The three-entry difference was not itemised. **Any implementation session must first establish the branch, HEAD, full `git status` and the exact changed-file list itself;** these counts are not a substitute.
- The `.claude/runtime/2026-11-22-files.log` mentioned in the Principal's review **does not appear in `git status`** at this inspection (ignored or removed). It is not attributable to Session C.

---

## 2. Executive summary

**The architecture supports all three stakeholder journeys in its design.** The gaps are:
- tactical language and contract gaps;
- unbuilt capabilities;
- a handful of real business decisions.

**One structural correction comes first: D-214 has 13 bounded contexts, not nine (C-1).** The two contexts that matter most for Option B, **Contestation** and **Adjudication**, are canonical contexts. They already own "the Challenge" and "the determination".

**Three dimensions, kept separate:**

| Dimension | Verdict |
|---|---|
| **Conceptual sufficiency** (domain model and boundaries) | **sufficient**, with one known tactical extension (Contestation beyond elections, U-6) and one missing rule representation (review competence) |
| **Specification** (business rules, contracts) | **partly sufficient:** challenge rules, silent-rule handling, organisation exit, account recovery, retention and member read contracts are not specified |
| **Implementation and readiness** | **largely missing** for member, organisation-onboarding and operator journeys; **not production-ready** |

**Option B can be represented cleanly.**
- It is already the direction of D-65, D-70, D-71, D-53 (as amended by D-167) and D-212.
- What is missing:
  - a way to **record review competence as a rule**;
  - Contestation's challenge target beyond elections (U-6);
  - a decision on **what members can expect when the rules are silent** (today D-167: the challenge waits).

---

## 3. Validation of the previous stakeholder review

| # | Previous claim | Result | Evidence |
|---|---|---|---|
| **C-1** | "nine canonical bounded contexts (D-214)" (also in my gap audit and my backlog prompts) | **CORRECTED: wrong.** D-214's table lists **13**: Identity, Platform, Reference Geography, Organisation, Membership, Governance, Deliberation, Communication, **Contestation, Adjudication, Election, Voting**, Finance. The "nine" is the product-delivery list in `DEVELOPMENT-STATUS.md` §B, which omits the election contexts. **The error was mine** (an incomplete grep of the table); the Principal's later prompts inherited it | `publicdigit-strategic-ddd-baseline.md:83-95` [V]; `DEVELOPMENT-STATUS.md:35` [V] |
| C-2 | SN-07 / SN-23: "no general challenge route … architectural gap" | **QUALIFIED.** Challenges beyond elections are **already in Contestation's accepted scope**; only the Challenge target must be extended (a **tactical** change before any non-election challenge is offered: baseline U-6). Not an architectural gap. Its **store** (central or per organisation) is open (U-1) | baseline :230 (U-6), :228 (U-1) [V]; D-53, D-65, D-70, D-71, D-212 [V] |
| C-3 | SN-13: "account recovery: not analysed (NE)" | **CORRECTED in part.** A **password-reset journey exists** in the legacy login. What is unanalysed is recovery **beyond** it: compromised accounts, recovery's effect on identity bindings (I-3), evidence for recovery | `routes/web.php:152-155` [V]; register ID-08 [V] |
| C-4 | SN-12: organisation lifecycle and exit NE | **CONFIRMED and sharpened.** Platform models only `Pending`, `Provisioning`, `Operational`: **no suspended, closed or exiting state**. Export and portability NE | `app/Contexts/Platform/Domain/PlatformStatus.php:12-19` [V]; register PL-12 [V] |
| C-5 | SN-11: per-case content grants (D-166 (2)) not found | **STRENGTHENED, NFV.** Searched all of `app/` for `CaseGrant`, `case.grant`, and all `Grant` classes in Platform: only `ServiceOperationGrant` (technical operations, D-166 (1)) and its use in `OperateTechnically`. A content case grant is **not found**; other naming is not excluded | `app/Contexts/Platform/Domain/ServiceOperationGrant.php`, `Application/OperateTechnically.php` [V] |
| C-6 | SN-16: monitoring NE | **CONFIRMED (NFV).** No monitoring package or health route found (config, routes and composer searched for horizon, sentry, health, pulse, telescope) | search [V] |
| C-7 | SN-20: "members cannot see their own membership; members can do nothing" | **QUALIFIED.** **No route reaches the new ledger** (no `Organisational` in `routes/`) [V]. But **legacy membership screens exist** (frozen for new features, D-331). The correct finding: *the reviewed evidence shows no member-facing journey in the new model*; legacy flows were not inspected | `routes/` search [V]; D-331 [V] |
| C-8 | "sufficient in principle, insufficient in fact" | **REFINED** into the three dimensions of §2 | — |
| C-9 | SN-30 (moderator names hidden) | **CONFIRMED** as a product question: T-1 returns no holder identity (T1-7); whether members see moderator names is not decided | blueprint T1-7 [R] |
| — | the other SN rows | **unchanged** as findings; the knowledge class is now labelled in §10 | — |

---

## 4. D-Q1 Option B: architectural implications

### 4.1 What the accepted record already provides [V]

| Rule | Text (short) | Bearing on Option B |
|---|---|---|
| **D-65** | competence undeterminable → **the organisation's rules decide**; default: effective until challenged | rules first |
| **D-70** | contradictory competence rules → the rules decide precedence; else effective until challenged; **the contradiction goes to the rule-making organ** | contradictions have an owner |
| **D-71** | a challenged decision **stays effective** unless the rules provide otherwise; **only the tribunal can suspend it** (interim measure); applies to D-65 / D-70 decisions, moderation (D-53), election results | the effect pending review |
| **D-53 as amended by D-167** | a moderation challenge is **recorded and waits** until the rules or a designation name the reviewing body; recusal of moderators in their own matters | the silent-rule case for moderation |
| **D-167** | **PublicDigit never assigns authority by default**; where rules are silent the act **waits** until a competent body designates someone | the general silent-rule principle |
| **D-212** | exclusion **by a tribunal when the rules give it to one**; Governance applies the determination; Membership records the End | the tribunal route for one decision kind |
| **D-338** | rule-making competence is a recorded rule type; Q-RC-2 … 5 open | who may make and amend review rules |
| Baseline **§3** | Contestation owns the Challenge (routes, does not decide); Adjudication owns the determination; Governance applies it | ownership already split correctly |

**Conclusion:** Option B is **consistent with, and largely already expressed by, the accepted record.** No accepted decision needs reopening.

### 4.2 What Option B needs that does not exist

| Need | Status | Owner | Class |
|---|---|---|---|
| **Record "decision kind X may be challenged; body Y reviews"** as a filed rule, with its validity period and adopting authority | **no rule type for review competence** in the five-type catalogue (appointment; removal and ending; delegation; approval requirement; rule-making competence) [V]; PBDIGIT-395 discovery | Governance (rules on file) | **Requirements gap → ARB (rule representation)** |
| **The rule in force at the decision's date** | the rule model is time-based (D-12 competence at decision date) [R]; review rules need the same | Governance | specification gap |
| **Challenge target beyond elections** | U-6 (tactical) | Contestation | **Contract / tactical gap** |
| **Where challenges and determinations are stored** | U-1 | Contestation, Adjudication | **ARB** |
| **Link: challenge → original decision → authorising rule → review rule → determination → applied fact** | parts exist (DecisionLog bases; `DeterminationIssued`; applied determinations in Governance) | Governance, Contestation, Adjudication | contract gap (published language for non-election targets) |
| **Member-visible status of a challenge** | NE | Contestation (read contract) | contract gap |

### 4.3 When the rules are silent or incomplete (each case separately)

| Situation | What the architecture can establish | What it cannot | Relevant decisions | Class | Possible behaviours (not chosen) |
|---|---|---|---|---|---|
| no filed review rules | that no reviewing body exists; the challenge is **recorded and waits** (D-167, by its general principle; explicit for moderation via D-53) | when, if ever, it will be reviewed | D-167, D-53, D-71 | **Unresolved Principal decision** (is indefinite waiting acceptable?) | (a) wait (today); (b) require review bodies to be named at joining, as D-174 requires platform contacts; (c) wait, with the member told and the organisation reminded |
| rules don't cover this decision kind | same as above | same | D-65, D-167 | as above | as above |
| rules name no body | same | same | D-167 | as above | as above |
| the named body no longer exists | the body's end is a recorded Governance fact (D-145); the challenge waits | succession of review competence | D-145, D-167 | **Unresolved decision** | successor named by the closing act (D-145 "named successor") / wait |
| the reviewer has a conflict of interest | recusal is established **for moderators** (D-53) | recusal for other reviewers | D-53 | **Unresolved decision** | extend recusal by rule / organisation's rules decide / wait |
| the reviewer made the challenged decision | AuthorityCheck can see it is the same organ | whether that is allowed | D-53 (recusal), D-167 | **Unresolved decision** | as above |
| rules contradict each other | the contradiction **goes to the rule-making organ**; the decision stays effective (D-70) | — | D-70 | **settled** | — |
| rules changed after the decision | the time-based rule model can find the rule in force at the date [I] | which review rule applies: at the decision date, or at the challenge date | D-12 [R] | **Unresolved decision** | decision date / challenge date |
| the member disputes the rule's legitimacy | D-338: rule-making competence is recorded; a rule adopted without competence is identifiable [I] | whether a member may challenge a rule itself, and who reviews it | D-338, D-70 | **Unresolved decision** | challengeable to the rule-making organ / to the tribunal / not challengeable |

**Not done here:** no default reviewer, no appeal body, no escalation and no minimum right is introduced. **A platform role never resolves an organisational dispute** (D-311 (4), D-166).

### 4.4 Proposed responsibility model (a proposal only; not accepted)

| Element | Owner |
|---|---|
| the original decision and its basis | the deciding context (Governance resolutions; Membership facts by authority; Deliberation moderation acts) |
| the review rule (what may be challenged; who reviews; validity) | **Governance** (rules on file) |
| the challenge, its admission and routing | **Contestation** (target extended per U-6) |
| the determination (tribunal) | **Adjudication** |
| an organ's own review decision (non-tribunal) | **Governance** (a Resolution by the competent organ) |
| applying the outcome | Governance applies it (D-202 item 8); Membership records membership effects (D-212 pattern); Deliberation applies moderation outcomes |
| who the claimant and reviewer are | Identity (PersonRef); competence by AuthorityCheck (Governance) |

**Common across decision kinds:** the challenge lifecycle and routing. **Election-specific:** the election target and its timing rules. **No generic shared "challenge" abstraction across contexts is proposed:** the challenge stays in Contestation.

### 4.5 Principal decisions PG-1 … PG-4 ([PA], 2026-11-22; awaiting formal D-numbers from Session A)

| ID | Decision, as given | What it means | What it does **not** mean |
|---|---|---|---|
| **PG-1** [PA] | **Option B with Option C as the minimum notification behaviour.** **Additionally: an organisation cannot complete onboarding without recording its review arrangements; onboarding is blocked until they are recorded.** | The organisation, through its competent body:<br>- decides which categories of its decisions may be challenged;<br>- names the reviewing body for each challengeable category;<br>- may record categories as **not challengeable**.<br>If a named body later ceases to exist, or a challenge falls outside the recorded arrangements: **the challenge waits, the member is told why, and the organisation is reminded.** | PublicDigit does **not** choose categories, does **not** appoint reviewers, sets **no** minimum set of challengeable categories, and acquires **no** review authority. A category recorded as not challengeable is **not** a missing arrangement. **The block is a decision, not a warning.** |
| **PG-2** [PA] | **Option A.** | A challenge is assessed under **the rules in force when the original decision was made**. Later amendments do not change the applicable version (consistent with D-12, competence at the decision date). | No rule is set for when the applicable historical version **cannot be established** (see gap G-24 below). |
| **PG-3** [PA] | **Option B.** | A member **may** challenge the legitimacy of a rule itself. **Where the written rules designate a tribunal or arbitration body for this, that body reviews it; otherwise the rule-making body does.** | No further appeal level, default tribunal or external reviewer. |
| **PG-4** [PA] | **Option B.** | The body that made a decision may review that same decision **only where the organisation's written rules expressly permit it.** Otherwise it cannot be its own reviewer. | Neither a universal prohibition nor a default permission. |

**Two situations under PG-1 that are not the same (correction pass):**

| Situation | What PG-1 says | Open |
|---|---|---|
| **A. The organisation has explicitly recorded the decision's category as not challengeable** | the organisation may record this (PG-1); it is **not** a missing arrangement, so PG-1's "waits, member informed, organisation reminded" behaviour does **not** apply to it | **G-29:** what a member is told, and what happens to a challenge they try to file, is **not specified**. No appeal route is implied and none is invented |
| **B. No recorded arrangement covers the decision** (no category matches, or the named body no longer exists) | **the challenge waits; the member is informed of the reason; the organisation is reminded** (PG-1, Option C) | the channel and record of the notification (G-28) |

**Relationship of PG-4 to D-53 (correction pass; evidence, not a decision):**
- **D-53** (record :604) [V]: "Whether and by whom a moderation decision is reviewed is decided by **the organisation's rules**; **default**: the independent tribunal through Contestation and Adjudication, **with recusal of moderators in their own matters**."
- **D-167** (record :1124) [V] amends D-53: "the default 'the independent tribunal' no longer applies; a moderation challenge is **recorded and waits** until the rules or a designation name the reviewing body."

**Reading:**
- In D-53's wording, recusal is part of the **default**, the case where the rules are silent. D-167 removes the tribunal from that default and **does not mention recusal**.
- **Rules silent:** under D-53 the moderator recuses. Under PG-4 a body may not review its own decision without express permission. **The outcome is the same.**
- **Rules expressly permit moderator self-review:** D-53's main rule ("decided by the organisation's rules") lets the rules decide, and PG-4 allows it. **The outcome is the same.**
- **No conflict is demonstrated. D-53 is unchanged and preserved; PG-4 does not override it.**
- **Residual ambiguity:** whether D-53's recusal survives D-167 as a separate rule is not stated. It would matter only if recusal were meant to apply **even where the rules expressly permit self-review**. The wording does not say so [I]. Recorded as **PG-15** for Principal confirmation; not resolved here.

**Unresolved interaction: PG-3 × PG-4 (recorded as found; not resolved here).**
1. A rule-making body adopts a rule.
2. A member challenges the rule's legitimacy.
3. The organisation has no designated tribunal.
4. **PG-3** sends the challenge to the rule-making body.
5. **PG-4** lets a body review its own decision only if the written rules expressly allow it.

**If the written rules do not expressly allow self-review, there is no complete review route.**
- **Practical consequence:** the challenge to the rule cannot be heard by anyone the decisions permit.
- **Observation, not a resolution:** PG-1's minimum behaviour ("falls outside the recorded arrangements → waits, member informed, organisation reminded") *might* be read to cover this case. Whether it does is **for the Principal to decide**, because applying it would leave such challenges waiting indefinitely.
- **Nothing is invented:** no substitute reviewer, default tribunal, external authority, escalation, minimum review right or exception to PG-4. Question **PG-13** (§12), now decided (below).

**PG-13 decided: Option A [PA], 2026-11-22 — the challenge waits.** The Principal's words: "My Principal decision for PG-13 is Option A — the challenge waits." Content: the challenged rule **stays in force**; the member is **informed that no authorised reviewer exists**; the challenge **waits until the organisation provides a competent reviewer**. Awaiting a D-number (Session A, PBDIGIT-400).

*Implications (analysis; [I] unless cited):*

| # | Implication | Basis |
|---|---|---|
| 1 | The rule keeps binding, and decisions taken under it stay effective while the challenge waits; there is **no time limit and no automatic escalation** | D-71; PG-13 A; nothing invented |
| 2 | PublicDigit never hears the challenge and never appoints a reviewer | D-311, D-166, PG-1 |
| 3 | Only the **organisation** can unblock it: by designating a competent reviewer (e.g. a tribunal), or by its rules expressly allowing the rule-making body to review (PG-4) | PG-3, PG-4, PG-13 A |
| 4 | **Consistency:** the outcome matches PG-1 C for challenges outside the recorded arrangements (waits, member informed), so one behaviour, "waiting: no competent reviewer", serves both cases | PG-1 C; [I] |
| 5 | PG-13 A names the **member's** information only. **Whether the organisation is also reminded** (as in PG-1 C) is **not stated**; it is treated as part of G-28 (notification), not assumed | PG-13 wording; G-28 |
| 6 | **Accepted consequence of autonomy:** an organisation that never designates a reviewer leaves rule challenges unheard indefinitely. The only safeguard is **transparency**: the waiting status and its reason stay visible to the member (and, if G-16 is decided, to the organisation's audit view) | PG-13 A; G-16 |
| 7 | **Tactical consequences for later design (not authorised):** Contestation must accept a **rule** (D-338) as a challenge target, beyond `ElectionId` (G-03, U-6), and record a waiting state with a reason; Adjudication is not involved until a reviewer exists | U-6; D-65 |
| 8 | **Does not block** Membership S2, Governance S3 (incl. S3-1d), Identity I-4, Geography or Organisation S4. Forum S5-f (moderation challenges) is unaffected, except where a member challenges a written forum participation rule itself, which is a rule challenge under PG-3 / PG-13 | D-266; [I] |

**New gap arising: G-30** (*decided 2026-11-23, Option B, §4.6; the question as first framed follows*). If, after a challenge was made, the organisation designates a reviewer, or **amends its rules so that the rule-making body may review its own rule**, may that new arrangement hear the **pending** challenge? PG-2 applies the rules in force at the decision date to the assessment; whether that also fixes **who is competent to review** is not decided. The second case raises a legitimacy concern: a body could grant itself review power over a challenge against itself. **Principal decision; no option is proposed here** (§12a).

**Further gaps arising from the decisions** (separate from them; none decided):

| ID | Gap | Arises from | Class | Owner |
|---|---|---|---|---|
| **G-24** | the rule version in force at the decision date **cannot be established** (e.g. decisions before the organisation joined; rules on file incomplete) | PG-2 | **Unresolved Principal decision** (what happens then) + requirements gap (how versions are evidenced) | Principal; then ARB |
| **G-25** | **organisations already served** today (e.g. live election customers) did not complete onboarding under PG-1. **Whether and when they must record review arrangements is undecided.** They are **neither exempt nor immediately blocked** by anything recorded so far | PG-1 | **Unresolved Principal decision** (PG-14) | Principal |
| **G-26a** | the **business meaning** of a "category of decisions": who defines categories and at what granularity (e.g. "suspension", "exclusion", "moderation act", "placement") | PG-1 | **DECIDED: hybrid [PA], 2026-11-26**: a small standard PublicDigit vocabulary plus organisation-specific additions (§4.9). Final list wording and matching: G-26b | — (policy); design (wording) |
| **G-26b** | the **technical representation**: how a recorded category is stored and how a concrete decision (Resolution, Membership fact, moderation act) is matched to it | PG-1 | Architecture / tactical design question (rule representation, G-01) | ARB, after G-26a |
| **G-27** | where the onboarding block is **enforced** (Platform's founding application or registry status, D-185; or Governance's rules on file) without Platform gaining organisational authority | PG-1 | Architecture question | ARB |
| **G-28** | the **notification** in PG-1 (member and organisation) needs a channel and a record; notifications are undecided (N-1, N-2, A-5) | PG-1 | Requirements gap (depends on Principal decisions N-1, N-2) | Principal, then design |
| **G-30** | a reviewer designated, or self-review permitted, **after** a challenge was made: may it hear the **pending** challenge? (PG-13 A × PG-2) | PG-13, PG-2 | **DECIDED: Option B [PA], 2026-11-23** (§4.6) | — |
| **G-31** | **what makes a later reviewer "independent"** (G-30 B) when the organisation's rules do not say, e.g. a tribunal whose members are appointed by, or overlap with, the challenged rule-making body | G-30 | **DECIDED (policy): Option C [PA], 2026-11-23**: the challenge waits until the organisation's rules define independence (§4.7). **Design open** (how a definition is recorded: G-26b, ARB) | — (policy); ARB (design) |
| **G-32** | **scope of G-30:** it was decided for challenges waiting under PG-13 (rule challenges). Does it also govern other waiting challenges (PG-1 C: outside the arrangements, or the named body ceased to exist)? | G-30, PG-1 | **DECIDED (policy): Option A [PA], 2026-11-23**: the later-reviewer principle applies to all waiting challenges (§4.7). **Design open** (Contestation waiting state, G-03) | — (policy); ARB (design) |
| **G-33** | **when is independence required?** (a) only for a reviewer appointed **later** to hear a waiting challenge (G-30, G-32); or (b) also for the review bodies an organisation **records at onboarding** (PG-1), so that, under G-31, any challenge waits where the rules name a body but say nothing about independence | G-31, G-32, PG-1 | **DECIDED (policy): Option B [PA], 2026-11-23**: the independence waiting requirement applies to reviewers who become available after a challenge exists, not to bodies recorded at onboarding (§4.8). **Design open** (G-26b, ARB question 4) | — (policy); ARB (design) |
| **G-34** | **scope of G-30's self-review ban under G-32:** when G-32 extends later-reviewer availability to all waiting challenges, does G-30's ban on a body gaining review power over its own challenged decision by a later rule change extend too, or stay limited to rule challenges? | G-30, G-32 | **DECIDED (policy): Option A [PA], 2026-11-23**: no retrospective self-review in any challenge category (§4.8). **Design open** (adoption date in the Governance answer, ARB question 4) | — (policy); ARB (design) |
| **G-29** | situation A above: **what a member is told when the decision's category is explicitly not challengeable**, and what happens to an attempted challenge | PG-1 | Requirements gap (member-facing behaviour unspecified) | Principal (product) |

### 4.6 G-30 decided (Option B) and the PG-13 + G-30 architectural consistency review (2026-11-23)

**G-30 decided: Option B [PA], 2026-11-23.** *A newly appointed independent reviewer may hear an already-pending challenge, but retrospective self-review authority is not permitted.* Content:
1. if the organisation later appoints a genuinely independent and competent reviewer, that reviewer may hear the pending challenge;
2. the member is **not** required to submit the challenge again;
3. a rule-making body **cannot** acquire authority to review its own challenged rule by changing its rules after the challenge was submitted;
4. the later appointment does **not** change the substantive rules applicable to the original decision (PG-2).

Awaiting a D-number (PBDIGIT-400, B6). **PG-13 and G-30 are read together.**

**Two dimensions kept apart (Principal's framing):** **substantive authority** (which rules assess the original decision: those at the decision date, PG-2) and **reviewer availability** (whether a competent, independent reviewer exists *now*). G-30 lets the second change over time; it never changes the first.

**Consistency with accepted decisions [V: decision record]:**

| Decision | Consistent? | Note |
|---|---|---|
| D-214 (13 contexts), D-266 (sequence) | yes | nothing here changes ownership or order |
| PG-2 | yes | substantive rules stay those at the decision date; G-30 governs only who may hear it |
| PG-3 | yes | rule legitimacy remains challengeable |
| PG-4 | yes | self-review still needs express authority, and G-30 adds: **that authority must already exist when the challenge is submitted** |
| PG-13 | yes | the waiting period ends when an independent reviewer appears, not otherwise |
| **D-167** | **yes, and already pointing the same way** | D-167 already says a moderation challenge is "recorded and waits **until the rules or a designation name the reviewing body**", so a later designation was already accepted for moderation challenges. G-30 adds the exclusion of retrospective self-review |
| D-53 | unchanged | moderator recusal is not affected (PG-15 still open) |
| D-71 | yes | the challenged rule stays in force throughout |
| D-311, D-166 | yes | PublicDigit appoints no reviewer and judges no independence |

**No conflict found.** No stop condition triggered on content.

**Architectural consistency review (analysis only; nothing designed or implemented):**

| Area | What PG-13 + G-30 require | Current code [V] | Gap / owner |
|---|---|---|---|
| **Contestation** (records and manages challenges) | a challenge against a **rule**; a **waiting** status with its reason ("no competent reviewer"); the original submission time and the challenged-decision reference kept unchanged; later **routing** to a reviewer that appears | `TargetType` is a **closed set** (`ElectionResult`, `Determination`; a new case needs an ADR-UL, `TargetType.php:10-18`). `ChallengeState` has `Raised, Admitted, Investigating, Routed, Adjudicated, Resolved, Dismissed, Lapsed` and **no waiting-for-reviewer state** (`ChallengeState.php:15-22`) | G-03 / U-6 (ARB, ADR-UL). **`Lapsed` must not be reused for "waiting"**: a waiting challenge has not lapsed. New state or reason: ARB |
| **Adjudication** (determinations) | no determination without an authorised reviewer; a pending challenge can later be **routed** to a newly appointed independent reviewer; no automatic determination | `ChallengeRoutedReactionHandler` exists (routing is the existing hand-off) | the routing target must be a reviewer **established by the organisation's rules** (Governance answer), never chosen by PublicDigit |
| **Governance** (authority and review arrangements) | answers "who is competent to review this challenge **now**", and whether that body is the challenged rule-making body; refuses a self-review authority **adopted after the challenge's submission date** | review arrangements are not representable yet (G-01, G-26b; PBDIGIT-395) | a published-language query (ARB question 4) must carry the **adoption date** of the competence, so Contestation can apply G-30 point 3 without judging it itself |
| **Audit / history** | keep the challenge history, every change of reviewer availability or designation, and the eventual determination; never overwrite the original decision or challenge facts | *Corrected 2026-11-23 (readiness review §9; the earlier text "Contestation emits events … consistent with append-only practice" was inaccurate):* `ChallengeRaised` is created and collected in the aggregate's in-memory list but **never persisted or published** (`raise()` and `admit()` publish nothing); only `ChallengeRouted` is published, as an outbox delivery row, not an audit log; `Lapsed` emits no event; **raise-time facts are not persisted** on the challenge (`ChallengeMapper.php:28-35`; documented deferred work). Precise lifecycle: readiness review §13 *(wording made precise, revision 2)* | **gap** (readiness review T-3, T-9); the "became reviewable" moment needs a recorded fact (ARB) |

**What must not happen in later design:** the waiting state becoming an implicit determination; PublicDigit selecting or validating a reviewer; Contestation deciding independence itself (G-31 belongs to the organisation's rules, and failing them, to the Principal).

**New gaps from G-30 (not decided):** **G-31** (what counts as "independent" when the rules are silent) and **G-32** (whether G-30 also covers challenges waiting under PG-1 C). For moderation challenges, D-167 already accepts a later designation. *(Both decided 2026-11-23: §4.7.)*

### 4.7 G-31 and G-32 decided (2026-11-23)

**G-31 decided: Option C [PA], 2026-11-23 — independence must be defined by the organisation.** Where the applicable rules are silent about reviewer independence, **the challenge stays waiting until the organisation's rules define the independence requirement.**
- PublicDigit imposes **no** default constitutional test of independence.
- A separate body, different membership or no member overlap does **not** by itself establish independence.
- PublicDigit never appoints, certifies or selects an independent reviewer (D-311, D-166).
- Waiting may continue until the organisation clarifies its rules: a deliberate consequence of organisational autonomy.

**G-32 decided: Option A [PA], 2026-11-23 — later reviewer availability applies to all waiting challenges.** The later-reviewer principle of G-30 is not limited to rule challenges under PG-13; it covers **every waiting category**, including PG-1 C cases (a challenge outside the recorded arrangements; a named reviewing body that ceased to exist).
- A waiting challenge proceeds when a competent and authorised reviewer becomes available; **no resubmission**.
- The reviewer must meet the applicable competence and authorisation requirements, **and any applicable independence requirement: G-32 does not override G-31.**
- **Whether G-30's ban on retrospective self-review (G-30 B, point 3) is extended with it is NOT decided (G-34).** *Session C first read it as included; that was an inference, withdrawn as a statement of policy on the Principal's review of 2026-11-23.* **Later decided: it is extended (G-34 = A, §4.8).**
- D-167 (later designation for moderation challenges) is preserved and consistent.

**How the decisions fit together** (Principal's table, 2026-11-23):

| Decision | Principle |
|---|---|
| PG-2 | substantive review rules are those at the original decision date |
| PG-13 | with no authorised reviewer, a rule challenge waits; the rule stays in force |
| G-30 B | a genuinely independent, competent reviewer appointed later may hear a PG-13 challenge; no retrospective self-review authority |
| G-31 C | rules silent about independence → the challenge waits until the organisation defines it |
| G-32 A | the later-reviewer principle applies to all waiting challenges |

**Consistency check:** PG-2 ↔ G-30 consistent (rules fixed at the decision date; only availability changes). PG-13 ↔ G-32 consistent (G-32 generalises PG-13's ending of the wait). D-167 ↔ G-32 consistent (same principle for moderation). D-71 (the act or rule stays effective while waiting), D-53 (PG-15 open), D-214 and D-266: unchanged. **No conflict found.**

**One clarification needed (G-33, not decided):** the Principal's explanatory example for G-31 ("the organisation's rules name a review body but say nothing about reviewer independence … the challenge waits") reaches **beyond later reviewers**: it would also stop challenges heard by a body the organisation recorded at onboarding (PG-1). If that is intended, PG-1's onboarding arrangements would in practice also need an independence definition, or most challenges would wait. If not, independence is required only where the rules or G-30 require it. **Session C has recorded G-31 in the Principal's words and assumes neither reading.** **Settled by G-33 = B (§4.8): the waiting requirement applies to later reviewers only.**

**Implementation:** none authorised. The challenge state machine, target types, routing and reviewer logic are unchanged (§4.6 review stands).

### 4.8 G-33 and G-34 decided (2026-11-23)

**G-33 decided: Option B [PA], 2026-11-23.** The special independence requirement of G-31 applies to reviewers who become available **after a challenge exists**. It imposes no additional independence-definition requirement on review bodies already recorded by the organisation at onboarding: such a competent body may hear a challenge even if the organisation's rules do not separately define reviewer independence. **PG-4 is unchanged:** a body may not review its own decision unless the applicable rules expressly permit it.
- *Business reason (Principal):* organisations can use review arrangements established in advance without an additional independence definition; the stronger safeguard remains for reviewers appointed after a dispute arises.
- *Consequences:* being recorded at onboarding does **not** prove independence; it only removes the separate independence definition as a precondition. The G-31 waiting reason ("rules silent about independence") is never applied to an onboarding body. Initial and later reviewers are deliberately held to different standards (accepted).

**G-34 decided: Option A [PA], 2026-11-23.** The prohibition on retrospective self-review (G-30 B, point 3) applies to **every challenge category**. A body that made the challenged decision cannot obtain authority to review that challenge through a rule adopted after the challenge was submitted. A later-authorised reviewer from another body may hear the challenge, subject to G-30, G-31, G-32 and G-33.
- *Business reason (Principal):* an organisation cannot change its rules after a dispute has begun to make the challenged body the judge of its own decision.
- *Consequences:* an accepted restriction on organisational autonomy beyond rule challenges. Self-review competence under rules adopted **before** submission is untouched by G-34 (PG-4 still requires express permission).

**Consistency check [V: this report §4.5–§4.7; PBDIGIT-400 B1–B8]:**

| Decision | Consistent? | Note |
|---|---|---|
| PG-1 | yes | onboarding arrangements usable without a separate independence definition (G-33) |
| PG-2 | yes | substantive rules still those at the original decision date |
| PG-4 | yes | unchanged by both; G-34 adds that express self-review authority must predate submission, in every category |
| PG-13, G-30 | yes | G-34 generalises G-30 point 3; G-30's other points unchanged |
| G-31 | yes, **scope narrowed by the Principal** | G-31's example ("rules name a body but say nothing about independence") now applies only to later reviewers |
| G-32 | yes | G-32's availability rule and G-34's ban now have the same scope (all waiting categories) |
| D-167, D-53, D-71, D-311, D-166, D-214, D-266 | unchanged | PG-15 still open |

**No conflict found.** **One reading to confirm [I], not a new decision:** the operative test in the Principal's G-33 wording is *time* ("available after a challenge exists"), while the label is "recorded at onboarding". A body added by amendment **after onboarding but before a given challenge** fits the time test (no G-31 waiting), but not the label. Session C applies the Principal's operative wording and flags the reading for confirmation; it matters only once G-26b models amendments and PG-14 decides existing organisations.

**Design questions now unblocked at policy level** (still need ARB): the waiting/resume lifecycle rule; which facts the Governance reviewer-competence answer must carry (competence adoption date; whether the body made the challenged decision; whether it is an onboarding body or a later reviewer; for later reviewers, whether independence is defined). **Implementation:** none authorised.

### 4.9 G-26a decided (2026-11-26)

**G-26a decided: hybrid vocabulary [PA], 2026-11-26.** A "category of decisions" in an organisation's review arrangements comes from **a small standard PublicDigit vocabulary, to which an organisation may add its own categories**. The candidate standard categories are those named in the decision brief (§12a): admission, suspension, exclusion, placement, moderation act, election matter.
- *Business reason:* members see consistent words across organisations, while statutes with unusual decision kinds still fit.
- *What it does **not** decide:*
  - the **final wording** of the standard list (a design matter with G-26b; the six names are the starting candidates);
  - how an organisation's own category is stored or matched to a concrete decision (**G-26b, ARB**);
  - **which** categories are challengeable and **who** reviews them: that stays the organisation's own rule (D-Q1 = B, PG-1).

**Consistency check:**

| Decision | Consistent? | Note |
|---|---|---|
| D-Q1 = B, PG-1 | yes | the vocabulary names categories; the organisation still decides challengeability, the reviewer and the non-challengeable categories |
| D-311, D-166 | yes, **with one caution** | a standard category is **not** a minimum review right: an organisation may record any standard category as not challengeable. Whether recording **none** as challengeable satisfies the onboarding block stays open (§12a) |
| PBDIGIT-395 Option C [R] | yes | same pattern: PublicDigit defines the types; organisations adopt their own rules |
| G-29 | unchanged | an explicitly non-challengeable category is still a recorded rule, not a missing arrangement |
| U-6 / ADR-UL | kept separate | a **category** (what kind of decision, the organisation's rule language, Governance) is not a challenge **target type** (what the challenge points at, Contestation's published language). The ARB decides how they relate |
| D-214, D-266 | unchanged | — |

**No conflict found.** **Now unblocked for the ARB:** G-26b (representation), and the category dimension of the Governance reviewer-competence query (Q1). **Implementation:** none authorised.

---

## 5. Journey A: the organisation's competent bodies and officers

Legend for Status:
- **D** = accepted design;
- **S** = specified;
- **A** = implementation authorised;
- **I** = implemented;
- **T** = test verified;
- **R** = independently reviewed;
- **P** = Principal accepted;
- **X** = production authorised;
- **—** = none.

| # | Step | Goal | Owner context | Decision-maker | Input contract | Output fact | Status | Missing / failure |
|---|---|---|---|---|---|---|---|---|
| A1 | register and verify | become a served organisation | Platform | Owner-side verification (D-175) | founding application | `ServedOrganisation` pending → provisioning | D, I (slice) [V] | X missing; Owner bootstrap (O-1) |
| A2 | identity and scope | name and scope | Platform / Organisation | the organisation | — | registry entry | D, I partly | scope = units (D-147) |
| A3 | structure | wards, districts | Organisation | P-14 (open) / designated body (D-154 (1)) | — | units, `UnitsAsAt` | D | **not built**; existing-tree registration undecided |
| A4 | filed rules | statutes on file | Governance | registrar records from evidence (D-148) | rules document | rules on file | D partly (D-338) | **rule representation incl. review competence** (§4.2) |
| A5 | competent authorities | who may do what | Governance | rules / designation | — | competence (AuthorityCheck) | D, S | AuthorityCheck not built (S3-1d, D-347) |
| A6 | offices, mandates | appoint holders | Governance | competent organ | commands (S3-1b) | tenures | D, S, A, I, T, R, P (dev/test) | X |
| A7 | import or register members | bring the register | Membership | attester (open) | import (PBDIGIT-401) | memberships | D (D-341 … D-346) | **no import use case**; policies open |
| A8 | official placement | members in wards | Organisation | placing body (D-172) | `SuppliedPlacementInformation` (proposed, D-343) | belongings | D | S4; schema (ARB) |
| A9 | decisions | govern | Governance | competent organ | `RecordResolution` | Resolutions + basis | D … P (dev/test) | — |
| A10 | record basis | legitimacy | Governance | — | — | DecisionLog | I, T, R, P (dev/test) | organisation-facing audit view NE; Q-BR5 |
| A11 | publish | newsletters | Communication | editor office (D-58) | K-4, K-7, T-2, T-4, K-5 | issues, dispatch | D | S6 |
| A12 | deliberate | forums | Deliberation | moderator office (D-150) | K-4, K-7, T-1, K-5 | forums, posts | D | S5 |
| A13 | handle challenges | per own rules (Option B) | Contestation / Adjudication / Governance | the body the rules name | challenge (U-6) | determination / resolution | D (scope); **S missing** | §4.2, §4.3 |
| A14 | change | restructure | Organisation | designated body | — | unit changes | D (creation) | closing deferred (D-349); re-parenting (P-10) |
| A15 | accountability | history | all | — | — | append-only facts | D, I (parts) | audit view; retention (counsel) |

## 6. Journey B: service-provider roles (Owner, Administrators, Governance Engineers)

| # | Step | Owner context | Authority kind | Status | Missing / failure |
|---|---|---|---|---|---|
| B1 | establish the service | Platform | technical | I (routing D-235) | X (D-288 baseline unsigned) |
| B2 | initial Owner | Platform | **platform service governance** | D (D-313, D-316, D-322) | **O-1 open; not implemented** (PL-14) |
| B3 | onboard an organisation | Platform | technical + verification | D, I (slice) | existing structure and members (A3, A7) |
| B4 | provision | Platform | technical (service grant) | D, I [V `ServiceOperationGrant`] | X |
| B5 | manage Administrators and Governance Engineers | Platform | platform service governance | D (D-311, D-315, D-323) | not implemented |
| B6 | support without authority | Platform | **none over organisations** (D-311 (4)) | D | — |
| B7 | per-case content grant | Platform + the organisation (grantor, D-174) | **organisation constitutional authority grants it** | D (D-166 (2), D-174) | **not found in code (NFV)** |
| B8 | identity and account recovery | Identity | technical | legacy password reset I [V] | compromised accounts; effect on bindings (ID-08) |
| B9 | detect incidents | Platform | technical | NE | procedure and tooling |
| B10 | restore | Platform | technical | — (PBDIGIT-351 not authorised) | drills |
| B11 | monitor | Platform | technical | NE [V search] | QA-09 |
| B12 | organisation ↔ platform disputes | Platform | platform service governance | NE (Owner-only disputes D-318 … D-326) | requirements |
| B13 | suspend or close the service | Platform | platform service governance | **not modelled** [V `PlatformStatus`] | requirements |
| B14 | exit and portability | Platform + Organisation | the organisation's decision | NE | requirements; counsel |
| B15 | retention and deletion | all | legal | — | counsel (L-3, L-4, P-4 Q6) |

**The four authorities stay distinct:**
- **platform technical** (B1, B4, B9 … B11);
- **platform service governance** (B2, B5, B12, B13);
- **organisation constitutional** (B7 grantor, B14);
- **member rights and privacy** (B7 reporting to the organisation, B15).

## 7. Journey C: members

| # | Step | Owner context | Decision-maker | Status | Can the member understand what, who, which rule, evidence, challengeable, reviewer, effect? | Missing |
|---|---|---|---|---|---|---|
| C1 | discover or be invited | Organisation (affiliation, PL-10) | — | D partly (PL-10 discovery) | — | design |
| C2 | apply | Membership | — | — (MEM-07) | — | A-1, B-1, B-2 |
| C3 | identity and evidence | Identity | — | — (ID-09) | — | requirements |
| C4 | acknowledgement | Membership | — | NE | — | with C2 |
| C5 | become a member | Membership | admitting body (D-149) | D, I (kernel) | the basis is stored (decision provenance) | read contract |
| C6 | link the account | Identity | the member (claim code, I-3) | I-3 I, P (dev/test, D-327); I-4 D (D-348) | — | I-4 |
| C7 | see status and history | Membership | — | **no route to the new ledger** [V] | **no** | MEM-12 |
| C8 | understand placement | Organisation | — | D (two dimensions, D-341, D-344) | not yet | S4-f |
| C9 | rights and duties | Governance (K-7), Organisation (K-4) | — | D | not yet | read contracts with basis |
| C10 | deliberate | Deliberation | — | D | — | S5 |
| C11 | receive communication | Communication | — | D; legacy frozen | — | S6; counsel |
| C12 | request a correction | Organisation (profile, D-101); Membership (Correct by recorder, D-206) | the recorder | D partly | — | **member-initiated request NE** |
| C13 | challenge under the rules | Contestation | the reviewing body (Option B) | D (scope, U-6) | **partly:** rule and reviewer unknown when rules are silent | §4.2, §4.3 |
| C14 | track the challenge | Contestation | — | NE | no | read contract |
| C15 | leave or lose membership | Membership | the member (resignation) / competent body | D, I | the basis is stored | read contract |
| C16 | history afterwards | Membership | — | — (MEM-11, X-7) | — | decision |

---

## 8. Context interaction maps (abridged; all 13 contexts considered)

| Journey step | Source → target | Information or command | Contract status | Authority owner | Evidence | Gap |
|---|---|---|---|---|---|---|
| A7 / C5 | Membership → Organisation | supplied placement information | approved in principle (D-343); schema open | Membership (source) / Organisation (placement) | D-343 | ARB schema |
| A8 / C8 | Organisation → Deliberation, Communication | K-4 belonging and standing | D (D-210) | Organisation / Membership | M-TDD-01 §4 | not built |
| A5, A11, A12 | Governance → all | K-5, T-1, K-7 | D (D-216, D-347) | Governance | plan :71 | S3-1d |
| A13 / C13 | deciding context → Contestation | a challenge of decision X | **target limited to Election** | Contestation (routes) | baseline U-6 | **tactical extension** |
| A13 | Contestation → Adjudication | `ChallengeRouted` | D (published language) | Contestation | baseline §5 | non-election targets |
| A13 | Adjudication → Governance | `DeterminationIssued` → applied fact | D (D-202 item 8, D-212) | Adjudication / Governance | baseline §5 | not built |
| A13 | Governance → Membership | applied exclusion (push, K-6) | D (D-208, D-212) | Governance | baseline §5 | D-212 outstanding |
| A4 / A13 | Governance (rules) → Contestation | "is X challengeable; who reviews" | **NE** | Governance | — | **new published language needed** |
| C6 | Identity → all | K-8 `ActingRef` | D (D-348) | Identity | I-4 plan | not built |
| B7 | Organisation contact → Platform | content case grant | D (D-166, D-174) | the organisation | record | NE in code |
| B13 / B14 | Platform ↔ Organisation | suspension, closure, exit | **NE** | — | `PlatformStatus` | requirements |

**Checked:**
- **no direct cross-context table access in the new model** (ratchet A-3, ledger isolation; earlier verified);
- **no shared domain entities**;
- the weak spots are **missing published language** (rows marked NE) and **one tactical extension** (U-6).

---

## 9. Capability coverage matrix (compressed)

Columns: Design · Specified · Authorised · Implemented · Tested · Reviewed · Principal-accepted · Production. ✓ = present; — = absent; (d) = development and test only.

| Capability | Stakeholder | Context | D | S | A | I | T | R | P | X |
|---|---|---|---|---|---|---|---|---|---|---|
| Organs, offices, tenures, resolutions | A | Governance | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓(d) | — |
| AuthorityCheck, T-1, K-7 | A, C | Governance | ✓ | ✓ | — | — | — | — | — | — |
| Review-competence rules (Option B) | A, C | Governance | partly | — | — | — | — | — | — | — |
| Membership ledger after admission | A, C | Membership | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ | ✓(d, conditions) | — |
| Register import | A | Membership | ✓ (D-341 … D-346) | partly | — | — | — | — | — | — |
| Application journey | C | Membership | partly | — | — | — | — | — | — | — |
| Units, placement, K-4 | A, C | Organisation | ✓ | partly | — | — | — | — | — | — |
| Challenge beyond elections | A, C | Contestation | ✓ (scope) | — | — | — | — | — | — | — |
| Tribunal determination | A, C | Adjudication | ✓ | partly | — | — | — | — | — | — |
| Forum | C | Deliberation | ✓ | ✓ | — | — | — | — | — | — |
| Newsletter (new) | A, C | Communication | ✓ | ✓ | — | — | — | — | — | — |
| Claims and binding I-1 … I-3 | C | Identity | ✓ | ✓ | ✓ | ✓ | ✓ | ✓ (I-3 package) | ✓(d) | — |
| Acting reference I-4 | C | Identity | ✓ | ✓ | — (plan approved, D-348) | — | — | — | — | — |
| Password reset (legacy) | C, B | Identity (legacy) | — | — | — | ✓ | NFV | — | — | live (legacy) |
| Service-operation grant | B | Platform | ✓ | ✓ | ✓ | ✓ | NFV | ✓ (Platform reviews) | ✓ (D-235) | — |
| Content case grant | B, A, C | Platform | ✓ | partly | — | NE | — | — | — | — |
| Organisation suspension / closure / exit | A, B | Platform | — | — | — | — (not modelled) | — | — | — | — |
| Monitoring, restore, incident | B | Platform | — | — | — | — | — | — | — | — |
| Owner and role model | B | Platform | ✓ | partly (rev 8) | — | — | — | — | — | — |
| Reference Geography | A | Reference Geography | ✓ | ✓ | ✓ | ✓ | ✓ | partly | stages | — |

---

## 10. Consolidated gap register (validated)

| ID | Stakeholder | Gap | Class | Knowledge class | Validation | Priority | Existing item | Decision needed |
|---|---|---|---|---|---|---|---|---|
| **G-01** | A, C | review-competence rules cannot be recorded (Option B) | Requirements gap | Established need (Option B) | new | **High** | PBDIGIT-395 (discovery) | ARB (representation) |
| **G-02** (current) | A, C | silent, incomplete or conflicted review rules (§4.3) | **Decided in substance by PG-1 … PG-4 [PA] (§4.5).** **PG-13 decided (A, the challenge waits); G-30 (B), G-31 (C), G-32 (A) decided.** **Still open:** PG-14 (existing organisations), PG-15 (D-53 recusal confirmation); **separate gaps:** G-24 … G-29 (G-33 = B and G-34 = A decided, §4.8). **No further policy is implied** | Established | new | **High** | — | **Principal** (open items) |

*G-02 history:* first recorded (original analysis) as "**Unresolved business decision**, Critical, Principal". **Superseded** by the current entry above after PG-1 … PG-4. This is one identifier with one current entry.
| G-03 | A, C | Challenge target limited to elections | Tactical / contract gap | Established (U-6) | corrects SN-07 | High | — | ARB |
| G-04 | A, C | where challenges and determinations are stored | Architecture question | Established (U-1) | new | Medium | — | ARB |
| G-05 | C | member sees challenge status and outcome | Contract gap | Inferred | new | Medium | — | ARB (read contract) |
| G-06 | A | existing ward tree onboarding | Unresolved Principal decision | Established (P-14) | confirms SN-01 | High | PBDIGIT-403 S4-c | Principal |
| G-07 | A, C | register import and application | Decision + implementation gap | Established | confirms SN-04 | High | PBDIGIT-401, 402 | Principal (policies) |
| G-08 | C | no member-facing journey in the new model | Implementation / contract gap | Established (P-14 rule) | **qualifies** SN-20 (legacy exists) | High | MEM-12, PBDIGIT-349 | — |
| G-09 | C | read contracts must expose basis, rule and reviewer | Contract gap | Established (D-218) | confirms SN-21 | High | — | ARB |
| G-10 | B, C | account recovery beyond legacy reset | Requirements gap | Inferred | **corrects** SN-13 | High (production) | ID-08 | Principal → ARB |
| G-11 | A, B | organisation suspension, closure, exit, portability not modelled | Requirements gap | Inferred | **confirms** SN-12 with code evidence | High | PL-12 | Principal |
| G-12 | B, A, C | content case grants not found (NFV) | Implementation / verification gap | Established (D-166) | strengthens SN-11 | High | — | planning |
| G-13 | B | monitoring, incident, restore | Operational readiness | Inferred / Established (PBDIGIT-351) | confirms | Critical (production) | PBDIGIT-351, 408 | Principal |
| G-14 | all | retention, erasure, special-category data | Legal / Principal | Established (L-1 … L-4) | confirms | Critical (launch) | PBDIGIT-408 O-6 | counsel + Principal |
| G-15 | B | Owner bootstrap | Principal decision | Established (O-1) | confirms | Critical (production) | PBDIGIT-360 | Principal |
| G-16 | A | organisation-facing audit view | Requirements gap | Inferred | confirms SN-09 | Medium | QA-07 | Principal |
| G-17 | C | member-initiated corrections | Requirements gap | Inferred | confirms SN-22 | Medium | — | Principal |
| G-18 | C | former members' history | Principal decision | Established (X-7) | confirms | Medium | MEM-11 | Principal |
| G-19 | C | identity verification | Requirements gap | Inferred | confirms | Medium | ID-09 | Principal |
| G-20 | C | moderator names visible? | Product decision | Inferred | confirms SN-30 | Medium | — | Principal |
| G-21 | B, A | organisation ↔ platform disputes; policy changes | Requirements gap | Inferred | confirms SN-18, SN-19 | Medium | — | Principal |
| G-22 | C | accessibility and mobile per journey | Verification gap | Established target (WCAG 2.2 AA) | confirms | Medium | — | Session B |
| G-23 | A | finance | Requirements gap | Established (FIN-01) | confirms | Medium | FIN-01 | Principal |

**Planned capabilities are not counted as newly discovered gaps:** S3-1d, S4, S5, S6 and I-4 are roadmap items (D-266, D-347, D-348).

## 11. Prioritised risks

1. **High, legitimacy** (Critical before PG-1 … PG-4): onboarding now requires review arrangements (PG-1). Three distinct risks remain (Principal correction C):
   - **(a) A challenge with no competent reviewer waits indefinitely — decided, accepted consequence:** a challenge outside the recorded arrangements (PG-1 C), or a rule challenge with no tribunal and no permitted self-review (PG-13 = A). A later independent reviewer may hear it (G-30 = B), for every waiting category (G-32 = A); where the rules do not define independence, it keeps waiting (G-31 = C), which applies to later reviewers only (G-33 = B); no body may give itself review power after submission, in any category (G-34 = A).
   - **(b) Existing-customer transition risk — undecided (PG-14):** organisations already served have **no recorded review arrangements at all**. This is not a particular challenge case; it is the absence of the arrangements every challenge depends on, for every member of those organisations, until PG-14 is decided.
   - **(c) Moderator-recusal uncertainty — undecided (PG-15):** whether a moderator must step aside even where the rules allow self-review.

   In case (a), and in (b) when a member challenges, the challenge waits; while it waits, the challenged decision **stays in force** (D-71): e.g. a suspended member stays unable to post or receive newsletters (D-161). The platform still cannot step in (D-311).

   *Historical wording (original analysis, superseded):* "a member's challenge waits indefinitely when the rules are silent (G-02)".
2. **Critical, production:**
   - no Owner (G-15);
   - no monitoring, restore or incident handling (G-13);
   - unsigned baseline (D-288);
   - legal answers missing (G-14).
3. **High, journey:** onboarding and members (G-06 … G-09); exit (G-11); recovery (G-10); case grants (G-12).

## 12. Principal decision gates (plain language)

| ID | Question | Why it matters | If undecided | Options | Recommendation (analysis) | Can continue meanwhile | Must wait |
|---|---|---|---|---|---|---|---|
| *Answered 2026-11-22 [PA]* | **PG-1 = B + C, with a mandatory onboarding block; PG-2 = A; PG-3 = B; PG-4 = B; PG-13 = A** (§4.5). **The PG-1 … PG-4 rows further down are HISTORICAL** (the questions as first asked, with the analysis recommendations of that time). **They are superseded by §4.5 and are not current proposals.** | | | | | | |
| **PG-13** *(decided: A, §4.5)* | **A rule's legitimacy is challenged, there is no tribunal, and the rule-making body may not review its own rule (PG-3 × PG-4):** who hears it, or does it wait? | — | — | **Decided: the challenge waits** (§4.5) | — | everything | — (G-30 B, G-31 C, G-32 A, G-33 B, G-34 A decided, §4.6–4.8) |
| **PG-14 (new)** | **G-25:** do organisations **already served** have to record review arrangements, and by when? (Nothing recorded so far exempts them or blocks them) | existing customers would otherwise sit outside PG-1 | inconsistent protection between organisations | to be framed by the Principal | — | everything except the challenge design | the challenge design |
| **PG-15 (new)** | **Does D-53's recusal of moderators in their own matters survive D-167 as a rule of its own,** i.e. apply even where the rules expressly permit self-review? (§4.5: no conflict with PG-4 is demonstrated; outcomes coincide on the current wording) | moderator accountability | the current reading stands: recusal is D-53's default for silent rules | confirm the reading / recusal always applies | — | everything | the moderation-challenge design (S5-f) |
| *(decision on G-29; the gap itself is entered once, in §4.5)* | what a member is told when a category is **explicitly not challengeable**: see §12a | honest information | unspecified | §12a | — | everything except the challenge design | the challenge design |
| ~~PG-1~~ *HISTORICAL — superseded by §4.5* | When an organisation's rules **don't say who reviews** a challenge, what may a member expect? | today the challenge simply waits (D-167), possibly forever | members have no effective review | (a) **wait** (today, D-167); (b) **every organisation must name its review bodies when it joins**, as it already names platform contacts (D-174); (c) wait, but **tell the member and remind the organisation** | **(b), with (c) as the floor** (no platform authority; consistent with D-167 and D-174) | all of S2 … S4 | the non-election challenge design |
| ~~PG-2~~ *HISTORICAL — superseded by §4.5* | **Which review rule applies** if the rules changed after the decision: those at the decision date, or at the challenge date? | fairness and predictability | design cannot finish | decision date / challenge date | decision date (consistent with D-12) | — | challenge design |
| ~~PG-3~~ *HISTORICAL — superseded by §4.5* | **May a member challenge a rule itself** as illegitimate? | rule legitimacy (D-338) | open loophole | to the rule-making organ / to the tribunal / no | — | — | challenge design |
| ~~PG-4~~ *HISTORICAL — superseded by §4.5* | **Conflicts of interest:** may a body review its own decision? Recusal beyond moderators? | trust | inconsistency | the rules decide / recusal always / wait | — | — | challenge design |
| PG-5 | **Account recovery:** who may restore access, with what evidence, and what happens to identity bindings? | takeover vs lockout | unsafe production | to be discovered | discovery first | development | production |
| PG-6 | **Organisation exit:** what leaves with the organisation, in what format, and what is deleted when? | lock-in, legal | no exit path | to be discovered (with counsel) | discovery | development | production |
| PG-7 | **Organisation-facing audit view** (with Q-BR5) | proving legitimacy | disputes unresolvable | to be discovered | — | development | release with admin experience |
| PG-8 | **Former members' history** (X-7) | members' access to their own past | — | as Revision 1.3 §10.5 | — | — | MEM-11 |
| PG-9 | **Initial Owner** (O-1) | platform legitimacy | no production | — | — | development | production |
| PG-10 | **Retention and erasure** (counsel, P-4 Q3, Q6) | legal | — | — | commission counsel | development | launch |
| PG-11 | **Identity verification** requirements | impersonation | — | — | — | development | production |
| PG-12 | **Show moderator names to members?** | trust vs moderator safety | — | show / hide / organisation decides | — | S3-1d | S5 read contract |

**Not asked (already settled):** contradictions between rules (D-70); a challenged decision stays effective pending review (D-71); exclusion by tribunal where the rules say so (D-212); platform staff never decide organisational disputes (D-311, D-166).

## 12a. Principal decision brief: six open questions (final integrity pass, 2026-11-22)

**Status:** PG-13 **decided** (Option A, 2026-11-22); G-30 **decided** (Option B, 2026-11-23); G-31 **decided** (Option C) and G-32 **decided** (Option A), 2026-11-23; G-33 **decided** (Option B) and G-34 **decided** (Option A), 2026-11-23 (§4.8); G-26a **decided** (hybrid), 2026-11-26 (§4.9). **No other option below is approved.** Each remaining item is a question for the Principal, in plain words, with its consequences.

### PG-13: a rule is challenged and nobody may hear it — **DECIDED: Option A, the challenge waits** (§4.5). The table is kept as the brief the Principal decided on.
*Situation:* a member challenges whether a rule was adopted properly. There is no tribunal, so PG-3 sends it to the body that made the rule, but PG-4 forbids that body from reviewing its own decision unless the rules expressly allow it, and they don't.

| Option | Consequence |
|---|---|
| **The challenge waits** (as other uncovered challenges do, PG-1 C) | consistent with D-167; the member is told why; **the rule stays in force** (D-71), possibly forever |
| **The organisation must designate another competent reviewer** for rule challenges (e.g. as part of the onboarding arrangements) | members always have a route; adds a requirement to onboarding |
| **Another route, only if the organisation's own constitution provides one** (e.g. a congress or general assembly) | respects autonomy; depends on each statute |

### PG-14: organisations already using PublicDigit
*Situation:* the onboarding block applies when onboarding is completed. Organisations already served never passed it.

| Option | Consequence |
|---|---|
| **Apply immediately** | equal protection at once; existing customers could be blocked mid-operation (e.g. during an election) |
| **Transition period** (deadline to be set by the Principal) | orderly; members of existing organisations lack recorded arrangements until the deadline |
| **Do not apply to existing organisations** | no disruption; **unequal protection** between organisations |

### PG-15: must a moderator always step aside?
*Situation:* D-53 includes "recusal of moderators in their own matters" in its default (rules silent). PG-4 allows self-review where the rules expressly permit it. Do the rules' express permission and D-53 recusal collide?

| Meaning | Consequence |
|---|---|
| **Independent protection:** recusal always applies, even if the rules allow self-review | stronger member protection in forums; limits organisational autonomy for moderation only |
| **Default only:** recusal applies when the rules are silent; express rules prevail (consistent with PG-4) | full autonomy; members of an organisation that allows self-review have weaker protection |

### G-24: the rules in force at the time cannot be found
*Situation:* PG-2 assesses a challenge under the rules in force at the decision date, but that version is not on file (e.g. a decision before the organisation joined).

| Option | Consequence |
|---|---|
| **Refuse the challenge** with the reason "applicable rules not established" | nothing invented; members of poorly documented organisations lose review |
| **Record the evidentiary gap and let the reviewing body decide on the evidence available** | review still happens; the reviewer works without the exact rule text |
| **Another explicitly authorised approach** (e.g. the organisation must first file the historical version) | depends on the organisation's records |

### G-26a: what a "category of decisions" means — **DECIDED: hybrid, 2026-11-26** (§4.9). The table is kept as the brief the Principal decided on.
| Option | Consequence |
|---|---|
| **A standard PublicDigit vocabulary** (e.g. admission, suspension, exclusion, placement, moderation act, election matter) | consistent and easy to understand and compare; less fitting for unusual statutes |
| **Each organisation defines its own categories** | full autonomy; matching decisions to categories is harder, and members see different words everywhere |
| **A small standard vocabulary with organisation-specific additions** | balance; slightly more design work |

### G-29: a member tries to challenge a decision recorded as not challengeable
| Option | Consequence |
|---|---|
| **Transparent refusal, showing the organisation's recorded basis** (which rule says so, adopted by whom) | honest; no review right is implied |
| **Another handling the organisation's rules provide** (e.g. a petition to the congress) | autonomy; only where the statutes provide it |

### G-30 (from PG-13 A): a reviewer appears after the challenge was made — **DECIDED: Option B, 2026-11-23** (§4.6). The table is kept as the brief the Principal decided on.
*Situation:* a rule challenge waits (PG-13 A). Later the organisation designates a tribunal, or changes its rules so that the rule-making body may review its own rule. May the new arrangement hear the **pending** challenge?

| Option | Consequence |
|---|---|
| **Yes, any competent reviewer existing when the review takes place** | challenges get unblocked; a body could give itself power to judge a challenge against itself |
| **Yes for a newly designated other body; no for self-review permitted only after the challenge** | unblocks without letting a body grant itself review power; slightly more complex rule |
| **No: only arrangements in force at the decision date (extending PG-2 to competence)** | strictly predictable; such challenges may never be heard |

### G-31 (from G-30 B): who counts as an "independent" reviewer? — **DECIDED: Option C, 2026-11-23** (§4.7). The table is kept as the brief the Principal decided on.
*Situation:* G-30 lets a **later independent** reviewer hear a waiting challenge. The organisation's rules may not say what "independent" means, e.g. a tribunal whose members the challenged board appoints, or on which a board member sits.

| Option | Consequence |
|---|---|
| **Only the organisation's own rules decide; where they are silent, any body other than the challenged rule-making body counts** | simple; a body controlled by the challenged body could still hear it |
| **A minimal PublicDigit floor: no member of the challenged body may sit on the reviewing body** (rules may add more) | protects members; a platform-set constitutional standard, which needs the Principal's express decision (D-311 neutrality) |
| **Where the rules are silent, the challenge keeps waiting** until the rules define independence | no invented standard; challenges may wait longer |

### G-32 (from G-30 B): does G-30 apply to every waiting challenge? — **DECIDED: Option A, 2026-11-23** (§4.7). The table is kept as the brief the Principal decided on.
*Situation:* G-30 was decided for **rule challenges** waiting under PG-13. Other challenges also wait (PG-1 C: outside the recorded arrangements, or the named body ceased to exist). For **moderation** challenges, D-167 already accepts a later designation.

| Option | Consequence |
|---|---|
| **Yes, the same rule for every waiting challenge** | one behaviour for members and one design; simplest |
| **Only for rule challenges (PG-13)**; other waiting challenges handled by a separate decision | narrower; leaves PG-1 C cases undecided |

### G-33: is independence required of review bodies recorded at onboarding too? — **DECIDED: Option B, 2026-11-23** (§4.8). The table is kept as the brief the Principal decided on.
*Situation:* G-31 makes a challenge wait where the rules are silent about independence. Does that apply only to a reviewer appointed **later** (G-30, G-32), or also to the review bodies an organisation records when it **joins** (PG-1)?

| Option | Consequence |
|---|---|
| **A. Independence required at onboarding as well** | the organisation must define independence for its recorded arrangements; naming a body at onboarding does not make it independent; members get the same protection from initial and later reviewers; **many challenges may not proceed until organisations clarify their rules** |
| **B. Only when a later reviewer is appointed** | onboarding arrangements are not blocked by a missing independence definition (unless the organisation's own rules require one); a later reviewer must satisfy G-31; **initial and later reviewers may be held to different standards** |

### G-34: does G-30's self-review ban travel with G-32? — **DECIDED: Option A, 2026-11-23** (§4.8). The table is kept as the brief the Principal decided on.
*Situation:* G-32 extends later-reviewer availability to every waiting challenge. G-30 also forbids a body from gaining power, by a rule change after submission, to review its own challenged decision. That ban was decided for rule challenges.

| Option | Consequence |
|---|---|
| **A. Extend the complete G-30 safeguard** to every waiting category (later reviewer may hear it without resubmission; no retrospective self-review authority; substantive rules from the original decision date) | one rule for every challenge; members protected against a body changing the rules to judge its own decision |
| **B. Extend reviewer availability only**; the self-review ban stays limited to rule challenges | no constitutional restriction extended without an explicit decision; other categories would need their own analysis; **rules may differ between categories** |

**A related question, raised by Session A's note** (`.claude/sessions/2026-11-22.md`, "Session A's input"), **not decided:** may an organisation satisfy the onboarding block by recording that **none** of its decisions are challengeable? PG-1 allows recording categories as not challengeable. Recording **all** of them so would leave members with no review route at all.

### Dependencies

| Question | Blocks | Does **not** block |
|---|---|---|
| PG-15, G-24, G-29 (PG-13, G-30, G-31, G-32, G-33, G-34 decided; their behaviour is an input) | the **non-election challenge design** (Contestation / Adjudication); PG-15 also the Forum moderation-challenge story (S5-f) | Membership S2, Governance S3 (incl. S3-1d), Identity I-4, Geography, Organisation S4 |
| PG-14, the related "none challengeable" question | the **onboarding design** (where the block is enforced, G-27) and the transition for existing customers | as above |
| ~~G-26a~~ (decided, §4.9) | nothing further at policy level; G-26b (ARB) still blocks the representation and the onboarding form | as above |

---

## 13. ARB questions

1. **Rule representation for review competence** (G-01): a sixth rule type, or a form of "appointment / delegation"? (PBDIGIT-395, D-338)
2. **Contestation target beyond elections** (G-03, U-6): which decision references, as published language?
3. **Storage of Contestation and Adjudication** (G-04, U-1).
4. **Governance → Contestation:** the published language for "is X challengeable, who reviews" (G-01).
5. **Member read contracts** with basis, rule and reviewer (G-05, G-09).
6. **Platform lifecycle states** for suspension, closure and exit (G-11), once the Principal decides PG-6.
7. **Content case-grant mechanism** (G-12): verify, then design if absent.

## 14. Stakeholder discovery questions (each tied to an assumption)

| Group | Question | Validates |
|---|---|---|
| Organisation bodies | "Which of your decisions can a member contest today, and who hears it?" | G-01, PG-1 |
| | "What happens today when your statutes don't say who decides an appeal?" | PG-1 |
| | "Would you accept having to name your review bodies when joining PublicDigit?" | PG-1 (b) |
| | "Can a body review its own decision in your organisation?" | PG-4 |
| | "When your statutes change, which version applies to older decisions?" | PG-2 |
| | "What evidence do you show when someone claims a decision was illegitimate?" | G-16 |
| | "If you left PublicDigit, what must you take with you?" | PG-6 |
| Service providers | "What must you be able to do in an outage without seeing member data?" | G-13, D-166 |
| | "How would you verify someone who lost access to their account?" | PG-5 |
| | "When would you suspend an organisation's service, and who decides?" | G-11 |
| | "How should content-access requests from organisations reach you and be recorded?" | G-12 |
| Members | "If you disagreed with a decision about you, what would you expect to happen next?" | PG-1, G-05 |
| | "What would you need to see to understand why your status changed?" | G-09 |
| | "How long is an acceptable wait for a review?" | PG-1 |
| | "Would you want to know who moderates your forum?" | PG-12 |
| | "After leaving, what of your history do you want to see?" | PG-8 |
| | "On what device and in which language do you use organisational services?" | G-22 |

**No answers are implied.** The organisation-side questions should be asked of at least one party in Germany and one in Nepal, per Revision 1.3 §18.4.

## 15. Implications for D-266 (unchanged)

- **S3-1d** (Governance answers) and **I-4** can proceed when authorised. They are independent of every open gate here.
- **Corrected wording (Principal correction B; the earlier line "S4 and membership entry need G-06 and G-07 first" was ambiguous):**
  - **Organisation S4** (existing ward-tree onboarding, PBDIGIT-403 S4-c) needs **G-06** (P-14) first.
  - **Membership entry** means only the two **entry stories inside S2**: attested register import (**PBDIGIT-401**, MEM-16) and the admission journey for new members (**PBDIGIT-402**, MEM-07). They need **G-07** (the import and admission policies) first. **They do not wait for S4** (D-341, IR-P-04 Option A).
  - **The rest of Membership S2** (lifecycle after admission, accepted D-287; proof obligations; read contracts MEM-12) is **not blocked** by G-06, G-07 or any challenge question in §12a.
- **The non-election challenge capability (Contestation and Adjudication) is not in D-266's S2 … S6 list.** Under Option B it needs PG-1 … PG-4, PG-13, G-30, G-31, G-32, G-33, G-34 and G-26a (all decided), the open items PG-14, PG-15, G-24, G-29, and ARB items 1–4 before design.
  - **Placing it in the sequence is a Principal decision.** It would be an addition after S5 or alongside S4. **No change is recommended here.**
- **Operational readiness** (G-10 … G-15) runs in parallel under PBDIGIT-408 once authorised.

## 16. Limitations

- **Verified:**
  - D-214's context table;
  - U-1, U-6;
  - D-65, D-70, D-71, D-212, D-338;
  - `routes/web.php:152-155`;
  - `PlatformStatus.php`;
  - Platform `Grant` classes;
  - monitoring search;
  - absence of new-ledger routes.
- **Not inspected:**
  - legacy membership and fee screens;
  - frontend and runtime behaviour;
  - Contestation and Adjudication code beyond their structure and `ElectionId`;
  - Platform's proof-obligation register;
  - service terms;
  - any test run (results are reported).
- **NFV:** content case grants (other naming possible); monitoring (non-standard tooling possible).
- **No stakeholder research exists;** §14 prepares it.

---

## Report navigation (for the Principal)

| To see … | Read |
|---|---|
| what changed from the first review | §3 |
| what Option B means and what is missing | §4 (especially §4.3, the silent-rule table) |
| the three journeys | §5, §6, §7 |
| what is built versus only designed | §9 |
| decisions for you | §12 |
| questions for the architecture board | §13 |

Key evidence:
- `publicdigit-strategic-ddd-baseline.md:83-95` (contexts), :228-230 (U-1, U-6);
- the decision record D-65, D-70, D-71, D-167, D-212, D-338;
- `app/Contexts/Platform/Domain/PlatformStatus.php`;
- `routes/web.php:152-155`.
