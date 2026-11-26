# Architecture for Flow review, Round 3: Gall's Law, strategic investment and incremental evolution (Session C)

| | |
|---|---|
| **Date** | 2026-11-26 |
| **Commission** | Principal Instruction "Session C Round 3: Architecture for Flow, Gall's Law, Strategic Investment and Incremental Evolution", with the Principal's response on decisions (defer the transition position; treat acceptance as a hypothesis; CI safety assessment, read-only; research the legal fit of secret ballots and Geography licensing) |
| **Kind** | Architectural analysis, research and documentation. **Decides nothing; reopens nothing (D-211, D-214, D-351 unchanged); no backlog item, plan, migration design, sequence change or code change; authorises nothing.** |
| **Annex A** | `2026-11-26-architecture-for-flow-round-3-investment-flow-cognitive-load.md` (the first Round 3 draft, now this report's evidence annex; findings F3-01 … F3-23 cited from there) |
| **Builds on** | Round 1 (`fa4892033`), Round 2 (`c573d48be`) |
| **Reviewer** | Claude (Opus 5.5), Session C, with six read-only research sub-agents of the **same model family** (book; cutover gate; Geography, Identity and duplicates; market; secret-ballot law; Geography licensing). Key claims were spot-checked against the files. **Not a human, legal or external review.** |
| **Repository** | `election-flow-updated`, HEAD `c573d48be`; I-4 on `identity/pbdigit-349-i4` (not touched) |
| **Labels** | **FACT** (repository or record, with location) · **INFERENCE** · **ASSUMPTION** · **EXTERNAL** (web research with source; vendor and secondary claims unverified beyond the page) · **PROPOSAL** (for Principal consideration only) · **[BOOK p.n]** Kaiser, *Architecture for Flow*, 1st ed., printed page *n*, read this round (PDF page = printed + 33) |
| **Confidence** | H · M · L |

---

## 0. Disagreements and corrections (written first)

1. **No commit.** The standing instruction says to commit at each step; this commission authorises no staging or commit. The commission prevails. Commands are in §20.
2. **One Round 3 report, not two.** I had drafted Round 3 under the earlier prompt. To avoid two competing reports (ES-005.4), **this document governs**, and the draft is Annex A.
3. **The constraint is a hypothesis.** Annex A called the decision and acceptance queue "the binding constraint". **That was stronger than the evidence.** It is a well-supported **hypothesis** (§11), as the Principal asked.
4. **Small attribution correction.** The instruction attributes "one database per organisation" to **D-222**. D-222 is the technical connection factory ("one connection name per organisation"). The per-organisation database comes from **D-164** together with **D-219 (4)** [FACT: register D-164, D-219, D-222].
5. **Gall's Law is a heuristic, not a law of nature** (John Gall, *Systemantics*, 1975 [EXTERNAL, general knowledge]). It is used here as the Principal defined it: **simple scope per increment, never simplified integrity.**
6. **The book is about teams of five to nine.** It does not discuss solo developers [BOOK p.32, p.124]. Its application to a solo Principal with AI sessions is INFERENCE throughout.

---

## 1. Executive summary

**Central question:** is PublicDigit evolving its accepted architecture toward a working platform through small, complete, verifiable increments, or accumulating components faster than it demonstrates value?

**Answer: both, with the balance now shifting toward increments.**

- **Until mid-November, the new architecture was built mostly by layers and by context:**
  - Governance S3-1 as a (domain) → b (application) → c (persistence) → d (queries);
  - Membership S2 as the lifecycle *after* admission, without admission;
  - Reference Geography as G-0 … G-8, complete before any consumer or licensed data.

  These are well-made components, but **no new-model user journey works end to end yet**. The only new-model route a user can reach is a read-only geography explorer without real data.
- **Since D-351 and D-354 (2026-11-23), the work is demand-pulled:**
  - S3-1d-2 delivered exactly the editor-office check that Newsletter Release 1 needs;
  - D-354 cuts the thinnest Organisation capability before S4;
  - I-4 is a true vertical cut: Identity, the Platform adapter and the real HTTP entry tests.

  That is Gall's Law applied correctly: **simple scope, full integrity.**
- **The gap Gall's Law exposes is specific.** The working simple system that exists is the **legacy** product. The accepted architecture deliberately does not evolve it (D-160: no interim adapter; D-219: no legacy organisation in release 1). **So the new model must grow its own first simple system that works**, starting with *a new organisation, its first officer, its first member*. That journey is identifiable (§8), is consistent with D-351, and depends on a small number of items. **One of them, the first officer's bootstrap claim (I-6), is not explicit in D-351** (an observation, §8).
- **Investment is mostly aligned with D-211.** Reference Geography is sized by its ratified requirements, but was built ahead of demand. Research also shows its data blocker (P-3) is more tractable than recorded (§10).
- **The flow hypothesis holds up against the evidence:**
  - decisions and acceptance queue in front of one person;
  - automated verification does **not** cover the new contexts (CI runs only Architecture, Deptrac, PHPStan-greenfield, and a "GreenfieldCore" suite limited to Contestation, Adjudication, Election and Shared);
  - more implementation capacity would not raise throughput.
- **CI is safe to run** on the evidence: test, lint and static analysis only; no deployment; no `secrets.*`; ephemeral database containers. **But a plaintext database password is committed in three workflow files** (§15, L-0). Whether it is reused anywhere real was not checked.
- **Research (not conclusions):**
  - secret online ballots for internal party elections are lawful in Germany since 5 March 2024 under PartG § 15 (2a), on a board decision and at the "state of the art"; nominations for public elections are stricter;
  - **diaspora organisations are not German parties** (PartG § 2 (3)) and fall under association law;
  - Geography: the CLDR region tree is commercially usable, and the Nepal sources are partly open.

**Recommendation in one line (the Principal's own words, supported by the evidence):** *preserve the architecture; limit the scope of each increment; deliver complete value; verify it; learn; evolve.* **No redesign.**

---

## 2. Purpose and scope

Analyse, with repository evidence and the book as a lens:
- whether PublicDigit evolves through complete, verifiable increments;
- investment alignment;
- build / buy / reuse / keep-thin options;
- flow constraints;
- transition coherence;
- cognitive load and ownership;
- leverage points and validation gaps.

**Out of scope:** decisions, designs, plans, sequence changes, migration, code.

## 3. Architectural baseline verified

| Baseline element | Verified where | Status |
|---|---|---|
| DDD with 13 canonical contexts; six product areas are delivery groupings | D-214; baseline §3 | FACT, H |
| Subdomain classes (core, supporting, generic) | D-211; baseline §2 | FACT, H |
| Hexagonal layering; framework-free Domain (and Application where accepted) | CLAUDE.md layer rules; `tests/Architecture/*` guards; architecture ratchet (PBDIGIT-348); `deptrac.yaml` | FACT, H. **Deptrac covers four contexts only** (Contestation, Adjudication, Election, Shared) |
| Explicit ports and adapters; Platform reaches Identity only through named adapters | `PlatformIdentityBoundaryTest`; ratchet `A-3` rows | FACT, H |
| No cross-context database access; consumer-owned ports | baseline §5; ratchet | FACT, H (guarded per pair, not universally) |
| No implicit authority; organisation-owned governance | D-1a, D-167, D-291; Governance AuthorityCheck (D-362) | FACT, H |
| Canonical Person, organisation-specific references and bindings | D-75, D-113, D-200; I-1 … I-3 (D-327); I-4 on a branch | FACT, H |
| Authoritative membership ledger | D-163, D-177, D-287 | FACT, H |
| Anonymous voting; Contestation and Adjudication | D-211 [DEF]; election path only | FACT, H |
| Tenancy: one central database plus one per organisation | D-164, D-219 (4), D-222, D-235 | FACT, H |
| Evidence and history "at t as known at τ"; forward-only corrections | D-287; Reference Geography v3.11; Governance DecisionLog | FACT, H |
| Modular monolith | D-173; repository layout | FACT, H |
| Delivery order | D-266 amended by D-351 | FACT, H |

**Not assumed:** that an accepted architecture means a working capability (§7), or that every capability must be complete before a journey works (§8).

## 4. Source and evidence methodology

- **Repository:**
  - the decision register;
  - the baseline;
  - DEVELOPMENT-STATUS;
  - `docs/publicdigit/implementation-roadmap.md` (status counts);
  - plans in `docs/plans/`;
  - `.github/workflows/*`, `composer.json` scripts and `phpunit.xml` suites;
  - the code tree (inventories, imports, routes);
  - the original cutover gate document.
- **Book:** chapters 2, 5, 6, 7 and 8, read this round.
- **External:** market, legal and licensing research with sources (§10, §12; Annex A §5).
- **Not done:** no interviews (the canvas starts with them [BOOK p.153]); no tests run; no `.env` or credential read (one check was refused by the environment and not retried).

## 5. Architecture for Flow principles applied

See Annex A §4 for the table. Used here in particular:
- user-need journeys as streams of change [BOOK p.115];
- dependency types: architecture, expertise, activity [BOOK p.119];
- the five focusing steps, and "Any improvement made anywhere besides the bottleneck is an illusion" [BOOK p.120];
- long queues point to the constraint after them [BOOK p.121];
- cognitive-load remedies [BOOK p.106];
- build or buy is "sometimes not either build or buy" [BOOK p.49];
- the thinnest viable platform [BOOK p.134];
- enabling help should not become "a permanent, executing part" of delivery [BOOK p.148].

## 6. Gall's Law applied

| Gall's Law reading for PublicDigit | Evidence | Class |
|---|---|---|
| **There is a simple system that works: the legacy product** (elections, membership, manual fees) | D-289: "Election is the live production system"; CLAUDE.md | FACT, H |
| **The architecture deliberately does not evolve that system.** New organisations start on the ledger; no interim adapter; no legacy organisation in release 1 | D-160, D-219 (1); `FoundOrganisation.php:44-45` (L-2) | FACT, H |
| **This choice has stated reasons:** the legacy membership store has structural defects (two fee vocabularies, a regenerated `membership_number`, a guard filtering on a value no writer sets, differing eligibility predicates) | cutover gate document :140-144 | FACT, H |
| **So the new model must produce its own "simple system that works".** It has not yet: no new-model journey is user-reachable | §7 | FACT, H |
| **Simplicity must be in scope, not integrity:** D-114 (root unit only), D-146 (minimum package), D-351 step 3 (root-unit newsletter) and D-354 (thin contact capability) already narrow **scope** while keeping legitimacy, history and tenancy intact | register | FACT, H |

**G-01 (INFERENCE, M-H):** Gall's Law does not argue for weakening the architecture. It argues for making the new model work **once, end to end, for one new organisation**, before widening any context's scope. §8 shows that this journey exists and is consistent with D-351.

---

## 7. Current working-system and user-value assessment

| Question | Answer | Evidence | Class |
|---|---|---|---|
| What works end to end today? | **Legacy:** elections and voting, legacy membership, manual fees. **New model:** nothing a user can complete. The read-only geography explorer has no licensed data | D-289; `routes/reference-geography.php`; Annex A F3-08 | FACT, H |
| What is only designed? | admission journey (MEM-07; decisions pending), Organisation S4, Communication context, Deliberation, non-election challenges, new Election and Voting | DEVELOPMENT-STATUS §C; roadmap | FACT, H |
| Implemented but not reachable by users | Membership ledger (S2), Governance S3-1a … S3-1d-2, Identity I-1 … I-3 (production refuses), Platform routing (entry answers "not bound" until I-4), Reference Geography write side | no route reaches the ledger; `NoIdentityBindingsYet` | FACT, H |
| Implemented, depending on another context | I-4 (needs merge and acceptance; then claims still need Governance evidence); S3-1d-2 (needs an editor designation recorded, a Communication consumer) | D-364; D-362 | FACT, H |
| Accepted but not operational | every accepted new-model slice (dev/test only; production gates O-1, D-288, PBDIGIT-351) | DEVELOPMENT-STATUS §E | FACT, H |
| Evidence of a working system | **tests of components** (e.g. 1,266 database-free tests; PostgreSQL clusters) and **one cross-context HTTP proof** (PBDIGIT-345 T-1, T-15 with doubles; I-4 re-ran them with the real adapter on its branch [R]) | DEVELOPMENT-STATUS; I-4 report [R] | FACT / R |
| Architectural inventory without a user outcome | Reference Geography write side and feed; Contestation's full state machine beyond what the election path uses; Membership S2 lifecycle commands without an admission path | Annex A F3-08; readiness review 2026-11-23 | FACT, H |

**User-reachable and validated stages are recorded nowhere** (an evidence gap, reported as such, as instructed).

---

## 8. Complete value-stream analysis: the smallest complete journeys

Four candidate journeys, grounded in accepted decisions. **None is selected or authorised here.**

| | **SJ-A: a new organisation is founded on the new model and its first officer enters it** | **SJ-B: the officer admits (or imports) a member, who then sees their standing** | **SJ-C: the designated editor sends a newsletter to members in good standing (dev/test)** | **SJ-D: a challenge to a decision is determined** |
|---|---|---|---|---|
| User / need | founding registrar, officer: "we can start" | officer and member: "membership is legitimate and visible" | editor and members: "authorised communication" | member and reviewer |
| Contexts | Platform, Identity, Governance (founding authority) | Membership, Governance (S3-1e), Identity (R-1), Organisation (interim root unit) | Communication, Governance (editor office), Membership (standing), Organisation (contact profile, D-354) | Contestation, Adjudication, Governance |
| Minimum scope | one organisation, root unit only (D-114), one founding officer | one admission (or one import), one member, read of own standing (MEM-12) | one series at root scope, one issue, recipients frozen at sending, per-series opt-out (D-351 (3)) | — |
| Essential invariants | registry isolation; R-1 never mints; bootstrap authority under INV-CLM-2 / INV-CLM-4 | authority basis for admission; ledger history; standing "as known at τ" | D-58 / D-352 (designated editor only); D-161 audience; D-354 address source | PG-1 … G-34 |
| Current state | registry and routing accepted (D-235); founding (`FoundOrganisation`); I-4 on a branch; **founding registrar's bootstrap claim is I-6, outside I-4** (I-4 plan §3 "Out") | ledger accepted (D-287); admission **not designed**; S3-1e not started; MEM-12 not designed | editor check accepted (D-362); Communication not built; contact capability not built | ARB items open |
| What prevents use | I-4 acceptance and merge; **I-6**; Owner O-1 for production | SJ-A; admission decisions (A-1, B-1, B-2, C-2, A-3 / Q-207) or import policies | SJ-B (there are no members without it); counsel for production (D-353) | ARB; not in D-351 |
| Consistent with D-351? | yes (step 1 I-4). **Where I-6 sits in D-351 is not explicit** (step 2 names "identity integration") | yes (step 2) | yes (step 3) | outside D-351 |

**G-02 (INFERENCE, M):** SJ-A → SJ-B → SJ-C is **already the shape of D-351 steps 1–3**. What D-351 does not make visible:
1. **the journey dependency.** SJ-C has no recipients until SJ-B works, so Newsletter Release 1 cannot be demonstrated before admission or import;
2. **the bootstrap claim (I-6)** that SJ-A needs.

**These are observations for Principal consideration, not a sequence change.**

**G-03 (PROPOSAL, for consideration):** judge progress on D-351 by **journey reachability** (SJ-A, then SJ-B, then SJ-C), in addition to slice acceptance. This uses the existing status vocabulary, adding only the two missing stages (Round 2 §0 item 3).

---

## 9. Strategic investment alignment

**Detail:** Annex A §5, findings F3-01 … F3-13.

| Class | Assessment | Key evidence |
|---|---|---|
| **Core:** Governance competence | **aligned**; built where no market product was found [EXTERNAL, M]; now demand-pulled (S3-1d-2) | Annex A F3-01; D-362 |
| **Core:** anonymous voting | **insufficient evidence** for the new model ([DEF]); the legal path is now clearer (§10.2) | §10.2 |
| **Core:** Contestation, Adjudication | **designed ahead of demand** for non-election use; election path built; ARB items open | readiness review 2026-11-23 |
| **Supporting:** Membership | **mostly aligned**; the ledger's rigour is required (D-211 note); **its first user path (admission) is not designed**, so the investment is unreachable | D-287; MEM-07 |
| **Supporting:** Organisation, Communication | **aligned and thin** (D-354, D-351 (3)) | — |
| **Supporting:** Deliberation | not started; credible keep-thin option (Annex A F3-04) | — |
| **Generic:** Identity | **aligned**; the custom part is small and required | Annex A F3-11 |
| **Generic:** Platform | **aligned** | — |
| **Generic:** Reference Geography | **potentially misaligned in timing**, not in design: sized by ratified requirements, but built ahead of every consumer and dataset; release 1 runs on legacy Geography; classification tension (D-211 Generic vs the consolidation design's proposed "Supporting") | Annex A F3-07 … F3-10 |
| **Generic:** mail delivery | **aligned** (bought) | D-211 |

**Conclusion: mostly aligned.** One potential misalignment is in **timing** (Reference Geography, and to a lesser degree non-election Contestation). The larger issue is **reachability**: aligned investment that users cannot yet use.

---

## 10. Build, buy, reuse and keep thin

### 10.1 Summary table

Detail in Annex A §5; market sources there.

| Candidate | Evolution (market) | Domain coupling | Today | Option for consideration | Confidence |
|---|---|---|---|---|---|
| Mail delivery | commodity | low (the audience is domain, delivery is not) | to be bought (D-211) | buy, EU-resident; check sub-processors | H |
| Forum mechanics | commodity | medium (standing-gated access; moderation acts are recorded facts) | not built | **keep thin**: own the access decision and the moderation record; evaluate an engine with external group sync | M |
| Payments | commodity (SEPA direct debit) | medium (fee vs donation under PartG § 27) | manual | buy when Finance is in scope | H |
| Authentication | commodity | low | framework | keep | H |
| Organisation-specific references and bindings | custom (no market equivalent) | high (D-75, D-113) | built | keep | H |
| **Geographic data** | commodity data, licence-constrained | medium (provenance, editions) | custom software, **no licensed data** | **source data, not software** (§10.3) | M-H |
| Hosting, monitoring, backup | commodity | low | **not evidenced** | buy or reuse; EU-resident, encrypted backups | M |
| Audit and evidence | product (generic logs) / custom (domain evidence) | high for evidence | per context | keep domain evidence; generic logging could be bought | L |

### 10.2 Research: secret online ballots (research, not legal advice) [EXTERNAL]

| Point | Finding | Source | Conf. |
|---|---|---|---|
| German parties | **PartG § 15 (2a), in force since 5 March 2024:** the board may allow electronic voting in elections and resolutions if voters' rights are safeguarded and security, including data protection, is at the **state of the art**. The party's statutes may provide otherwise. Board and delegate elections must still be **secret** (§ 15 (2)) | gesetze-im-internet.de/partg/__15.html; BT-Drs. 20/9147 | H |
| Meaning of "state of the art" | per the bill's reasoning: the GDPR Art. 32 standard (proven, available measures), not the best technology that exists. Art. 38 GG voting principles apply to party elections only "in reduced form" | BT-Drs. 20/9147, pp. 12-13 | H |
| **Nominations for public elections** | **stricter.** BWahlG § 21: secret ballot plus sworn declarations. The bill's reasoning excludes nominations (§ 17 PartG) from § 15 (2a). The former electronic option (BWahlG § 52 (4)) kept the final vote offline and is now repealed | gesetze-im-internet.de/bwahlg/__21.html, __52.html | H |
| Certification | **not required** by PartG or BGB. Required only where a statute says so (e.g. social-insurance elections, § 47 SVWO). The BSI profile **PP-0121-2024** is titled for "**non-political**" elections | bsi.bund.de PP-0121; SVWO § 47 | H (law), L (whether certification would evidence the state of the art) |
| Associations | BGB § 32 (2) (since 21 March 2023) permits hybrid and virtual meetings. **Secrecy is required only if the statutes or a resolution require it** | gesetze-im-internet.de/bgb/__32.html | H / M |
| **Diaspora organisations** | a political group whose members or board are mostly foreigners, or whose seat is abroad, **is not a German party** (PartG § 2 (3)). It is an association under BGB § 32 and its statutes; associations with mostly non-EU members fall under VereinsG § 14 | gesetze-im-internet.de/partg/__2.html; vereinsg/__14.html | H |
| GDPR | membership and voter rolls reveal political opinions (Art. 9). Art. 9 (2)(d) covers the organisation itself; the platform then needs an Art. 28 processor contract; a **DPIA is likely** (Art. 35) | eur-lex GDPR | H / M |
| Nepal | Constitution Art. 269 (4) requires periodic internal elections; the Political Parties Act text was not retrieved; **no evidence** on electronic voting | secondary | L |

**G-04 (INFERENCE, M):** the voting differentiator is legally plausible for **internal** party elections and for associations. Two of its conditions are **legitimacy facts PublicDigit already models**:
- whether the board decided to use electronic voting;
- whether the statutes permit it.

Those are Governance competence questions, a natural link between two core differentiators. Nominations for public office are a **different legal class**. None of this is a legal conclusion.

### 10.3 Research: Geographic data licensing [EXTERNAL]

| Source | Commercial use | Versions | Fit |
|---|---|---|---|
| **Unicode CLDR** (Unicode License V3) | yes | about two releases a year, tagged | **contains the M49 containment tree, ISO-based territory identifiers and multilingual names**; filter out CLDR's own groupings (EU, UN …) |
| UN M49 directly | **no stated terms** (UNdata's general terms allow free copying with citation, but say nothing on commercial use) | undated | authority reference only |
| ISO 3166-1 codes | free use of the codes in practice; the purchased data files may not be redistributed | — | codes as identifiers (with CLDR or Wikidata as the carrier) |
| Wikidata | yes (CC0) | dumps only | crosswalks |
| Nepal: HDX / OCHA COD-AB, geoBoundaries (CC BY 4.0) | likely or yes; **COD-AB licence field unverified**; the government's own redistribution terms unverified | v02 (2024); 2020 data | usable fallback, but **counts disagree (753 / 754 / 777)**; reconcile against the Nepal Gazette |
| Germany: BKG VG250 | yes (dl-de/by-2-0, attribution and change notice) | yearly reference dates | good |
| Eurostat GISCO geometries | **non-commercial by default** | NUTS versioned | codes only |
| GADM | no | — | avoid |
| OSM | yes, but **ODbL share-alike** for a derivative database | dumps | risky inside the reference database |

**G-05 (INFERENCE, M):** P-3 (source permissions) is recorded as blocked on M49 and ISO terms. **CLDR, already used for names (D-87, D-231), carries the M49 tree and ISO-based identifiers under a licence that permits commercial use.** Whether it may serve as the *evidenced source* under D-82 ("competent official sources") is a **Principal question, not a conclusion** (Q-R1). Nepal remains the weak point.

Sources: unicode.org/license.txt; unicode.org/cldr/charts/48/supplemental; unstats.un.org/unsd/methodology/m49; data.un.org (UNdata terms); iso.org (ISO 3166); data.humdata.org (COD-AB NPL); geoboundaries.org; sg.geodatenzentrum.de (VG250 terms); ec.europa.eu/eurostat/web/gisco; gadm.org/license.html; osmfoundation.org (geocoding guideline).

---

## 11. Flow constraints

### 11.1 Four kinds of work (Principal's framing, applied)

| Kind of work | Rule | Examples now |
|---|---|---|
| needs a Principal decision | waits | admission journey; import policies; transition position (deferred) |
| needs architectural acceptance | follows the acceptance process | I-4; MEM-04 / PBDIGIT-355; COM-05; GEO-01 |
| independent, authorised, low risk | may continue | Session C research; documentation consolidation |
| depends on unresolved decisions | do not start | S3-1e details tied to admission; Deliberation |

### 11.2 The hypothesis and its evidence

**Hypothesis H-1:** the system's constraint is Principal **decision and acceptance throughput**, not implementation capacity.

| Evidence | Supports H-1? | Strength |
|---|---|---|
| roadmap: **25** rows `NEEDS_BUSINESS_DECISION`; **9** `TESTED_AWAITING_REVIEW` + **3** `REVIEWED_AWAITING_ACCEPTANCE` against **12** `ACCEPTED` | yes: the longest queues sit before decisions and acceptance [BOOK p.121] | strong (counts) |
| queue ages: MEM-04 tested 2026-11-18, still **uncommitted** in the shared tree; COM-05 tested 2026-11-18, awaiting acceptance; ID-02 / ID-03 status drift | yes | moderate |
| every value stream's first blocker is a decision, a review or an external party (Annex A §6.2) | yes | strong |
| **counter-evidence:** some waits are **external** (counsel, licensors) or **operational** (O-1, D-288), not Principal throughput | partly | strong |
| **counter-evidence:** automated verification is thin for new contexts (§11.3), which **raises** the review effort per item; part of the queue may be a symptom of missing automation, not of decision capacity | refines H-1 | moderate |

**Refined reading (INFERENCE, M):** the queue is real, but **part of its cost is self-inflicted**. Each review starts from scratch because evidence is local, packaged differently each time, and not covered by CI. **Reducing the work per acceptance** (standard evidence packages, CI coverage) is a lever that does not delegate any authority. That matches "exploit the constraint" before "elevate" [BOOK p.120].

**Would more implementation capacity help?** **No, on this evidence.** Upstream improvement feeds a queue [BOOK p.120].

**How to test H-1 (PROPOSAL):** record, for two or three weeks, the dates each item reaches *tested*, *reviewed* and *accepted*, and the decisions taken per week. That gives lead time versus cycle time [BOOK pp.120-121].

### 11.3 CI safety and coverage assessment (read-only)

| Workflow | Triggers | What it runs | Side effects | Secrets |
|---|---|---|---|---|
| `architecture-ratchet` | **any push**, any PR, manual | ratchet test only (no DB) | none | none |
| `greenfield-merge-gate` | any PR; push to `main`, `postgressql`; manual | Architecture suite, Deptrac, PHPStan-greenfield, **GreenfieldCore** | ephemeral `postgres:15` service | **plaintext password in the file** |
| `role-permission-verification` | any PR; push to `main`; manual | `migrate --force` and seeding **against the ephemeral container**; role check | none outside the runner | **plaintext password in the file** |
| `greenfield-quality-tier` | weekly schedule; manual | coverage and mutation; uploads an artifact to GitHub | artifact only | plaintext password; **references a Windows xdebug DLL on an Ubuntu runner** (likely non-functional [I]) |
| `frontend-quality` | push and PR to `main`, `postgressql` | frontend checks; `permissions: contents: read` | none | none |
| `membership-architecture` | push to `main`, `postgressql`, `phase-*`; PR to those | legacy-era "Constitutional Membership" and "Phase C" tests; **2 `|| true`** (failures masked) | none | none |
| `regression-detector` | push to `main`, `postgressql`; daily | legacy-era suites; **3 `|| true`** | none | none |
| `knowledge-lint` | docs paths | knowledge lint | none | none |

**Findings:**
- **G-06 (FACT, H): safety.**
  - no workflow deploys, uses `secrets.*`, requests write permissions or calls external services (beyond package installs);
  - all databases are ephemeral service containers;
  - **pushing `election-flow-updated` would trigger only `architecture-ratchet`**; the other workflows need a pull request or the main branches;
  - pushing also **publishes** 218 commits of code and records to the remote (an outward-facing act; repository visibility not checked).
- **G-07 (FACT, H): coverage gap.**
  - `GreenfieldCore` covers only Contestation, Adjudication, Election and Shared (`phpunit.xml`);
  - **no workflow runs the Identity, Platform, Governance S3, Membership ledger or Reference Geography unit or PostgreSQL suites** (`phpunit.membership-pg.xml`, `phpunit-pgsql.xml` appear in no workflow);
  - the workflows with the broadest triggers test legacy-era properties and mask failures.

  CI therefore protects the **old** architecture and the greenfield core, not the contexts currently being built.
- **G-08 (FACT, H): security.** A plaintext database password is committed in three workflow files (`greenfield-merge-gate.yml:33`, `greenfield-quality-tier.yml:33`, `role-permission-verification.yml:35`, `:52`; since commit `208675a69`, 2026-07-26).
  - It appears in five tracked files in total.
  - For an ephemeral CI container it is harmless **only if it is not reused anywhere real.** It looks like a human-chosen password. **Not reproduced here; reuse not checked** (reading local environment files is outside this round).

---

## 12. Legacy / new-model transition analysis (position deferred, as instructed)

**Detail:** Annex A §7, findings F3-17 … F3-21; original gate read this round.

| Element | Status | Class |
|---|---|---|
| Cutover gate C-1 … C-10 (2026-10-09) | **plan and decision request, never adopted**; cited by D-160 and "held" | FACT, H |
| Its assumptions | one shared database; legacy `members` as a live derived read model (C-5); write guard by trigger and session marker (C-4); rollback by flag (C-8); Election Full mode reads `members` | FACT, H |
| Later decisions | D-164 and D-219 (4): business data in each organisation's own database. **D-219 (1): no legacy organisation in release 1; cutover outside release 1.** D-160: "existing organisations join release 1 after their cutover", **not reconciled** with D-219 | FACT, H |
| What exists in code | C-1 in its D-219 form only (registry routing; `MembershipSourceOfTruthPort`, `RegistryRoutedLedgerSource`); L-2 refusal in founding. **Nothing for C-0, C-2 … C-8, C-10** | FACT, H |
| Outdated assumptions | C-4, C-5 and C-8 presume one database; "copy into its own database" is named only | INFERENCE, M-H |
| Election-running customers | Full mode reads `members`; Election-Only organisations are excluded by C-9; **no record gives either a path to the new membership** | FACT, H |
| Legacy duplicates | legacy Geography (used by release 1 member geography), three committee implementations, three election homes; no retirement plan (D-284 "harden now, retire later") | FACT, H |
| Identity | the bridge for people exists: a legacy `users` row *is* the Account (D-226); account recovery and social sign-in removal are open (ID-08, ID-07) | FACT, H |

**What would need reconciling before any Principal position** (research items, no design):
1. D-160 versus D-219 (1), and whether the gate is revived, revised or replaced;
2. how a live Full-mode election would read membership that has moved to another database, given D-160's no-adapter rule;
3. what "rollback" means after a copy into a new database;
4. whether importing a historical register counts as "data migration" under D-160 (gap audit AG-4).

**The transition is outside D-351 entirely** (D-351 orders the new model's work only).

---

## 13. Cognitive-load analysis

**Detail:** Annex A §8.

| Kind | Items | Treatment |
|---|---|---|
| **Inherent domain complexity** | legitimacy and competence; no default authority; anonymity; standing and history "at t as known at τ"; correction and adjudication; privacy-preserving references; party law (§10.2) | **keep** |
| **Justified architectural complexity** | 13 contexts with explicit ownership; ports, adapters and guards; per-organisation databases; ledger and DecisionLog | **keep**; it localises change (I-4 ran in its own worktree) |
| **Avoidable architectural complexity** | three election homes (one "outside every bounded context"); three committee implementations; two geography models; a Governance legacy committee module importing Membership types ("misplaced ownership"); Deptrac and CI coverage limited to the older greenfield contexts | **reduce over time**; needs a retirement view (L-8) |
| **Process complexity** | about 365 decisions (about 250 in November); 258 review documents this month; several status sources that drift; same-model-family AI reviews as a fixed step; a shared working tree with long-lived uncommitted work | **reduce the cost per item** (L-1, L-5, L-6) |
| **Operational complexity** | no evidenced hosting, monitoring or backup; production gates open | Milestone 2 |
| **Evidence gaps** | no lead-time data; no user validation | H-1 test (§11.2); §16 |

**G-09 (INFERENCE, M):** the extraneous load comes from **duplicates and process volume**, not from the bounded contexts. One person owns all 13 contexts plus the legacy product. Against [BOOK p.129]'s small-team heuristic (2–3 clear domains, at most one complex one), this is far beyond capacity, so **reducing the cost per item matters more than adding parallel work** (an extrapolation).

---

## 14. Architectural ownership and boundary analysis

**Detail:** Annex A §9.
- Responsibilities and ownership are explicit (baseline §3–§4).
- Contracts are stable where tested (Platform ↔ Identity guard; Governance published answers).
- Change isolates well by context (I-4, S3-1d-2).

**Weak points:**
- boundary verification is **partial** (Deptrac four contexts; per-pair guards elsewhere);
- the legacy modules sit outside the boundary model.

**G-10 (INFERENCE, M):** no evidence of a material problem with D-214's boundaries. **No restructuring is indicated.** The leverage lies in **verifying** the boundaries automatically for all contexts (L-2), not in changing them.

---

## 15. Capability gaps and leverage points

| # | Leverage point | Problem | Evidence | Flow | Load | Category | Conf. | Principal decision? |
|---|---|---|---|---|---|---|---|---|
| **L-0** | **check whether the committed CI password is reused anywhere real; if so, rotate it** and move it to CI secrets | credential exposure | G-08 | — | — | security / operational | H (exposure), unknown (reuse) | yes (owner action) |
| L-1 | **standard acceptance evidence package** (same sections, commands and outputs for every slice) | review effort per item | §11.2 | high | high | process | M-H | no (process); its use is yours |
| L-2 | **CI coverage of the new contexts** (their unit suites; PostgreSQL suites on the existing service container; Deptrac for all contexts) | verification only local; boundaries partly verified | G-07; `deptrac.yaml` | high | medium | technical / architectural | H | yes (CI execution and push, §18) |
| L-3 | **remove `|| true` failure masking** in legacy workflows, or retire those workflows | false confidence | G-07 | low | low | technical | H | later |
| L-4 | **journey tests** (SJ-A first) once a journey is reachable | no end-to-end evidence | §7 | medium | low | architectural verification | M | no |
| L-5 | **record "user-reachable" and "validated"** in the existing status vocabulary | stages collapse | §7 | medium | low | process | H | yes (status owner) |
| L-6 | **one status source of truth**, others generated | drift (ID-02, ID-03) | Annex A | low | medium | documentation | M | no |
| L-7 | **stakeholder loop** (§16) | Unvalidated needs | R1-6 | high (direction) | low | product | H (gap) | yes (who conducts it) |
| L-8 | **legacy retirement view** (which duplicate is replaced by what, when) | extraneous load; transition | §12, §13 | medium | high | architectural | M | later, with the transition position |
| L-9 | **Geography data-source question** (CLDR as carrier of M49 and ISO; Nepal sources) before more Geography work | built ahead of data | §10.3 | low (now) | medium | product / legal | M | yes (Q-R1) |
| L-10 | **reproducible worktree test environment** (a test-only settings template, no credentials) | unrun tests in worktrees (I-4) | I-4 report [R] | medium | medium | technical | M | no |

---

## 16. Stakeholder validation gaps

| Kind of requirement | Examples | Status |
|---|---|---|
| established by accepted decisions | legitimacy, no default authority (D-167), minimum package (D-146), the editor rule (D-352) | decided; **not validated with customers** |
| inferred from organisational practice | admission by a competent body; delegate elections; regional structures | Inferred |
| assumptions about user needs | AS-1 … AS-4 (Round 2 §6) | Unvalidated |
| product hypotheses | "organisations want membership, newsletter and forum first"; "existing customers value elections most" | Unvalidated |
| market hypotheses | competence checking has no product equivalent (§9); voting is a product market | EXTERNAL, M |
| user validation | none recorded | **gap** |

**Additional questions for future conversations** (to add to Round 2 §7; these come from §10.2):
1. Do your statutes permit electronic voting, and who decides to use it (the board, the congress)?
2. Which of your votes are nominations for public office (stricter rules), and which are internal?
3. Is your organisation a registered party, an association, or a diaspora association? (The legal regime differs.)
4. Would you accept a platform as data processor for membership and voting data, and what would you need to see (processor contract, DPIA, EU hosting)?

---

## 17. Consolidated findings

| ID | Finding | Class | Source | Conf. | Consequence | Next analytical action |
|---|---|---|---|---|---|---|
| G-01 | Gall's Law here means: make the new model work once end to end for one new organisation; the legacy system is deliberately not evolved | INFERENCE | §6; D-160, D-219 | M-H | first-journey focus | — |
| G-02 | SJ-A → SJ-B → SJ-C matches D-351 steps 1–3; SJ-C cannot be shown before SJ-B; I-6's place in D-351 is not explicit | INFERENCE | §8 | M | possible hidden dependency | Principal consideration |
| G-03 | measure progress by journey reachability as well as slice acceptance | PROPOSAL | §8 | — | visibility | — |
| G-04 | the voting differentiator is legally plausible for internal elections and associations; it depends on board and statute facts Governance models; nominations differ | EXTERNAL / INFERENCE | §10.2 | M | links two core capabilities | legal review if pursued |
| G-05 | CLDR may unblock the M49 and ISO part of P-3 | EXTERNAL / INFERENCE | §10.3 | M | Geography data path | Q-R1 |
| G-06 | CI is test-only and safe on the evidence; a push triggers only the ratchet | FACT | §11.3 | H | safe to run | §18 Q-D1 |
| G-07 | CI does not cover the new contexts; legacy workflows mask failures | FACT | §11.3 | H | verification is local only | L-2, L-3 |
| G-08 | plaintext DB password committed in workflows | FACT | §11.3 | H | possible credential exposure | L-0 |
| G-09 | extraneous load from duplicates and process volume, not from boundaries | INFERENCE | §13 | M | lower the cost per item | L-1, L-6, L-8 |
| G-10 | D-214 boundaries are sound; verification is partial | INFERENCE | §14 | M | verify, don't restructure | L-2 |
| H-1 | the decision and acceptance queue is the constraint (refined: partly a symptom of the cost per review) | INFERENCE (hypothesis) | §11.2 | M | exploit before elevate | measure (§11.2) |
| F3-01 … F3-23 | investment, build/buy, transition, cognitive load | see Annex A | Annex A | as stated | — | — |

---

## 18. Principal questions

**Requiring a decision:**
- **Q-D1 (CI):** after this safety assessment (G-06), do you authorise (a) pushing the branch, which triggers only the ratchet and publishes 218 commits, and/or (b) running the existing workflows manually? Extending CI to the new contexts (L-2) would be a separate change.
- **Q-D2 (credential):** will you, or someone you choose, check whether the committed CI database password (G-08) is used anywhere real? Session C did not read any environment file.

**Requiring research** (not decisions):
- **Q-R1:** may CLDR serve as the evidenced source for the M49 tree and ISO-based identifiers under D-82? (A Principal judgement on "competent official source", supported by research.)
- Q-R2: the Nepal administrative unit source and its terms (753 / 754 / 777).
- Q-R3: whether the platform's role needs a DPIA and which processor terms apply (counsel).

**Requiring stakeholder validation:** §16, questions 1–4, and Round 2 §7.

**Requiring implementation evidence:** I-4's unrun tests (Session A's independent review); the first journey test once SJ-A is reachable.

**Not yet relevant:** the transition position (deferred by the Principal; §12 lists what to reconcile first); forum keep-thin (until S5 design); payments (until Finance).

---

## 19. Possible future review directions (not commissioned)

- **Flow measurement** (H-1): two or three weeks of dated stage transitions.
- **Transition reconciliation** (research only): D-160 / D-219, the gate's fit with per-organisation databases, election-running customers. Only when the Principal wants the position prepared.
- **Canvas final step:** the to-be working arrangement for one Principal and AI sessions (review, acceptance and evidence packages).

## 20. Traceability, evidence and proposed commands

**Book:** Kaiser, *Architecture for Flow*, pp.19, 32, 42-50, 103-112, 115-136, 139-150, 151-162 (printed).

**Repository:**
- register D-1a, D-58, D-75, D-82, D-87, D-113, D-114, D-146, D-160, D-161, D-164, D-167, D-173, D-211, D-214, D-219, D-222, D-226, D-231, D-284, D-287, D-289, D-291, D-351 … D-354, D-362 … D-364;
- baseline §2 … §6;
- DEVELOPMENT-STATUS §C … §E;
- `docs/publicdigit/implementation-roadmap.md`;
- `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md` (S3-1a … d);
- `docs/plans/20261118-2036-identity-i4-acting-reference-and-identity-bindings-plan.md` §3;
- cutover gate document;
- `.github/workflows/*.yml`, `composer.json` (`merge-gate`, `quality-gate`), `phpunit.xml`, `deptrac.yaml`;
- `app/Contexts/Platform/Application/FoundOrganisation.php:44-45`;
- Annex A.

**External:** see §10.2, §10.3, and Annex A §15.

**No decision, backlog item, plan, design or code change.** Developer guide and administrator instructions: **not applicable**. The one operational item (L-0) is for the credential's owner.

**Proposed (NOT executed; no commit authorised):**
```
git add docs/publicdigit/architecture/reviews/2026-11-26-architecture-for-flow-round-3-gall-investment-flow.md docs/publicdigit/architecture/reviews/2026-11-26-architecture-for-flow-round-3-investment-flow-cognitive-load.md .claude/sessions/2026-11-26.md
git diff --cached --check
git commit -m "docs(architecture): Architecture for Flow review Round 3, Gall's Law, investment and incremental evolution (smallest complete journeys SJ-A to SJ-D, flow hypothesis H-1, CI safety and coverage assessment, secret-ballot and geography-licensing research; earlier Round 3 draft kept as Annex A); no decision, no backlog item

No story applies: an architecture review commissioned by the Principal outside any backlog item."
```
