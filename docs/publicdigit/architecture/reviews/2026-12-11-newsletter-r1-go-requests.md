# Newsletter R1 — four separate GO requests after D-551 (C-1a, O-1, G-1b, PBDIGIT-450)

- **Prepared by:** Session A, 2026-12-11, under the Principal's instruction "D-551 and Newsletter R1 next gates" (Parts A–F).
- **Nature:** requests only. **Nothing here is a GO.** Each request is granted, refused or changed by the Principal separately. A GO to prepare or review a plan is not an implementation GO.
- **Source revisions:** listed in §1 with SHA-256 checksums. A GO refers to exactly these revisions; a later change to a plan needs the request to be renewed.

## 1. Exact source revisions (at the commit carrying this document)
| Plan | Revision | SHA-256 of the committed file |
|---|---|---|
| C-1 `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` | Rev 2.4.11 | `960818bff3b8480be5d0977913f8861745a4c075067bc46440775ed112615d30` |
| O-1 `docs/plans/20261210-1830-pbdigit448-o1-organisation-published-now-plan.md` | Rev 1.5.2 | `3a221319b8028b6f9b05a134bd7e1104fbe971ff80c2cb8ce70eb37ed3a7c9f2` |
| G-1 `docs/plans/20261210-1830-pbdigit447-g1-governance-newsletter-authority-and-participation-plan.md` | Rev 2.8 | `65b24962d1eb198f726c9a212ca7aabbee33dcbeebfbc635e6fcd5673c582669` |
| PBDIGIT-450 `docs/plans/20261211-1549-pbdigit450-governance-newsletter-series-establishment-plan.md` | **Rev 1.4** | `328944dbcd13cb6ee83b1c703857df1db045e697a4d98a04e0b6c2047d91ccc8` |

The architectural rulings are D-551. **Common rules for every GO:**
- strict TDD first, with a recorded behavioural RED before production code; no class-existence test as a RED;
- the minimum GREEN, and refactoring only while green;
- positive and negative controls; planted faults; regression by test name;
- a dedicated worktree and branch; never test in the main tree; PostgreSQL only through the isolated harness; never `migrate:fresh`/`migrate:refresh` on a development database;
- restore `bootstrap/cache/services.php` after runs; synthetic data only;
- explicit `git add` paths only; other sessions' changes preserved;
- no push, no merge (a separate GO), no production, no cleanup;
- each slice ends with an independent read-only review, then the Principal's acceptance.

## 2. GO-1 — C-1a: the name-resolving Communication guard (PBDIGIT-446)
- **Requested:** an implementation GO for **C-1a only**, per C-1 Rev 2.4.11: §5–§7, §10 (C-1a rows), §11 A1–A7, §12, §13, the §14.0 freeze, and Appendices A and B.
- **Worktree and branch:** `communication/pbdigit446-c1a`, from the then-current `election-flow-updated` HEAD.
- **The first RED:**
  - the C-1a matrix (N-, F-N-, CE-, P-, F-P- and L-cases) runs against the **existing C-0 guard**;
  - each new case fails for its stated reason, and the RED record classifies every failing and every inverted assertion;
  - the 67 earlier planted cases are mapped;
  - `php -v`, `php -m` and `locale -a` are recorded.
- **D-551-specific content:**
  - the exact 129-function allowlist (L6);
  - no date class (F10 (b));
  - F10 (i) with the conversion set `b c d o s u x X F h H`, **refusing `e E f g G`** and any other character;
  - L7 (`mb_*` `'UTF-8'`);
  - L8 (`F`/`h`/`H` byte-identical under `C`, `de_DE.UTF-8` and `de_DE.ISO-8859-1`; a missing locale fails);
  - CE-12 negative cases assert the reported rule.
- **Acceptance:** A1–A7; Architecture failures compared by name with the K-4a-3 baseline; planted faults against the real tree.
- **Not authorised by GO-1:** C-1b (blocked until C-1a is accepted), any Communication Domain code, merging.

## 3. GO-2 — O-1: Organisation's published `now()` (PBDIGIT-448)
- **Requested:** an implementation GO for O-1, per Rev 1.5.2: §4/§4a design, §6 O-T1 … O-T11, the §7 allowlist (with **no `published-language.json` change**, Q-O1-2 (b)), §8 and §9.
- **Worktree and branch:** `organisation/pbdigit448-o1`.
- **The first RED:** O-T1/O-T4 — `now()` is missing, so the behaviour assertions fail (a fake clock far from real time; no stored zone → `NotEstablished` **and the clock is not read**).
- **PostgreSQL** (O-T7, O-T7b) runs only through the isolated harness.
- **Acceptance:** O-T1 … O-T11 (O-T8 does not apply under (b)); timezone-first behaviour, the routed clock, tenant isolation and the explicit failure semantics; no fallback.
- **Not authorised by GO-2:** any Communication or Governance file; changes to `today()`/`localDateAt()`; listing the types.

## 4. GO-3 — G-1b: the participation answer (PBDIGIT-447, part b only)
- **Requested:** an implementation GO for **G-1b only**, per G-1 Rev 2.8 §4 (G-1b; **Rev 2.8 changes only G-1a/G-1c — the G-1b scope is unchanged from Rev 2.7**), §4a (F5/F6, the two factory signatures), §8a (the G-1b subset), Q-G1-2 (a) and Q-G1-5 (c).
- **Worktree and branch:** `governance/pbdigit447-g1b`.
- **Files (the G-1b subset of §8):**
  - `NewsletterParticipationRule.php` (new);
  - `PublishedLanguage/ParticipationRuleAnswer.php` (F5/F6 and F7's wording);
  - `PublishedLanguage/ParticipationVerdict.php` (new);
  - `ParticipationRuleAsAt.php` (the new factories; the day kept in a refusal);
  - tests: `NewsletterParticipationRuleTest.php` (new), `ParticipationRuleAsAtTest.php` and `PostgresParticipationRuleTest.php` (extended; inverted assertions declared; F2/F3 wording), and the G-T5 architecture test **for the G-1b entry and answer only**;
  - the Governance guide (the next number) and index; evidence; records.
- **Tests:**
  - G-T2 (malformed `$day` throws before reads);
  - G-T3 (the answer equals `ParticipationRuleAsAt`'s; a refusal states its verdict and keeps the day);
  - G-T4 (D-161 labels; the documented mapping; belonging/scope is the consumer's);
  - G-T5 (no Domain type exposed);
  - G-T6 (K-7 per tenant).

  **Before the RED,** the only caller of the two changed factories is `ParticipationRuleAsAt.php` (re-verified at the GO).
- **Not authorised by GO-3:** G-1a, G-1c, the root-unit port, the (a1) extraction, any `FunctionalOfficeAuthorityCheck` change, the publication list.

## 5. GO-4 — PBDIGIT-450: plan acceptance, then a separate implementation GO (corrected 2026-12-11)
- **State:**
  - **The review history:**
    - Rev 1 was independently reviewed: REVISE (→ Rev 1.1).
    - Rev 1.2 answered the Principal's review: the temporal semantics were verified in code, and Q-450-7 was added.
    - **Rev 1.2 was then independently reviewed** — the first review of the revised plan. It **confirmed the temporal diagnosis from the code** and returned **REVISE (R12-1 … R12-10)**.
    - Rev 1.3 applied all ten (plan §16).
    - **Rev 1.3 was independently reviewed** (the Principal's review of 2026-12-11 commissioned it, with Findings A–E): **REVISE (R13-1 … R13-10)**, all applied in **Rev 1.4** (plan §17), together with **G-1 Rev 2.8** (the head re-check specified as G-T12).
    - **A focused independent re-check of the Rev 1.4 and G-1 Rev 2.8 changes: ACCEPT WITH CONDITIONS (F1–F8), all applied before this commit** (plan §18). Record: `2026-12-10-pbdigit446-447-448-plan-reviews.md`.
  - **Correction (the Principal's review PR3-1):** the earlier version of this section asked for rulings on Q-450-1 … Q-450-5 only. Q-450-6 (added in Rev 1.1) and Q-450-7 (added in Rev 1.2) were missing.
- **Requested now: (i) the Principal's acceptance of the plan and rulings on all seven open questions** (the plan's §10; Session A recommends, and decides none):

  | # | Question (exact, from the plan) | Options | Session A recommends |
  |---|---|---|---|
  | Q-450-1 | Refuse a `designate-editor` part at recording when its series has no establishment? | (a) no — answer-time composition; D-361 unchanged; (b) yes — changes D-361's rules | (a) |
  | Q-450-2 | Capacities in R1 | (a) refuse a present, non-empty `capacities` at recording; (b) record without interpreting; (c) model now | (a) |
  | Q-450-3 | Keeping R1 root-only (D-351 (3)) | (a) record any unit id — contradicts D-351 (3), not recommended; (b) "unit active on the decision day" through `UnitsAsAt`; (c) a recording-time root check through the `OrganisationRootUnit` port, moved forward from G-1 | (c) |
  | Q-450-4 | Several establishments of the same series and unit | (a) all kept; existential answer; the cited witness is the earliest by (`effectiveOn`, `resolutionRef`, `partRef`) — not D-397's forbidden selection, *to be confirmed by the Principal*; (b) refuse a second at recording | (a) |
  | Q-450-5 | Must the deciding organ be a committee specifically? | (a) the part's competence evaluation is the test, as for designations; (b) an organ-kind check — a new authority rule | (a) |
  | **Q-450-6** | **`create-office` also names a series and unit (it creates the `newsletter-editor(seriesRef, unitScope)` office). Must it be preceded by, or combined with, an establishment?** | **(a) no — creating the office is a separate act; G-1's composed answer already requires the establishment for any authority; (b) refuse `create-office` for a newsletter-editor office whose series has no establishment — a new rule on `create-office`** | (a) |
  | **Q-450-7** | **Temporal semantics (§4.2a): may an answer include evidence recorded between the knowledge-boundary close and the read?** (Verified in code, independently twice: yes today, for K-5 and every Governance query; T-6c pins it for this evaluation. Under (c): strict `>` on the caller's integer `closedThrough`; per organisation; Organisation's reads not covered after S4.) | **(a) accept and state; (b) a per-resolution recording time (migration) and bounded reads, Governance-wide (PBDIGIT-451); (c) no migration: the closing caller re-reads the decision-log head after its evidence reads and answers Unknown (`knowledge-moved-during-read`) if anything was recorded after `closedThrough` — in G-1a/G-1c for Newsletter R1; Governance-wide via PBDIGIT-451** | **(c) for G-1a/G-1c**; PBDIGIT-450's evaluation is unchanged under every option |

- **(ii) A separate implementation GO,** requested only after (i).
- **When granted, the implementation:**
  - follows the plan's §5 (Step 0, then T-1 … T-7 with T-4b, T-6b and T-6c, R-1 and the planted faults), in `governance/pbdigit450`, from a recorded base commit;
  - uses the §8 allowlist exactly;
  - observes the §7 stop conditions.
- **Not authorised by (i):** any code or test.

## 5a. Pre-implementation conditions raised by the Principal's review of `66e83a88d` (recorded 2026-12-11; no ruling made by Session A)
The plans are **not** changed by this section, so the checksums in §1 still identify the plans submitted for acceptance.

**(1) Q-450-5 — can a non-committee organ establish a series? Verified read-only at `66e83a88d`: YES. This is a discrepancy for the Principal; Session A has stopped on it and decides nothing.**
- **The organisational record has no organ kind.** `Organ` (`app/Contexts/Governance/Domain/Organisational/Organ.php:30-38`) carries an id, the organisation, `establishedOn`, unit attachments and `endedOn`. There is no attribute saying "committee", "board" or "assembly" (no `kind` anywhere in the file).
  - The "committee" classes under `app/Contexts/Governance/API/V1/` and `Application/Handlers/` (e.g. `GovernanceCommitteeController`, `RemoveCommitteeMemberHandler`) belong to the older committee-management API, not to the organisational record that resolutions use.
- **The competence test is not an organ-kind test.** `CompetenceEvaluation::isAuthorising()` (`CompetenceEvaluation.php:71-74`) is true for `WorkedOut` or `Asserted`: a recorded evaluation that the deciding organ is competent under a cited provision.
  - `Resolution::record` checks the organ's existence and activity (`Resolution.php:56-58`) and the evaluation's consistency, never its kind.
  - So, under Q-450-5 (a), **any** organ whose part carries an authorising competence evaluation can establish a series. This is exactly how `designate-editor` (D-361) works today.
- **The accepted texts differ in wording:**
  - **D-58** (accepted, direct): "until **a competent Governance organ** designates an editor";
  - **D-158**'s design (`2026-11-10-newsletter-and-forum-design-minimum-package.md:55`): "Exists only by a recorded **committee** decision (**D-58**)" — the invariant cites D-58 for its authority;
  - D-158's narrative (`:27`): "a committee decides to publish a series".
- **Session A's reading, not a ruling:** D-158 uses "committee" for D-58's "competent Governance organ". Under that reading Q-450-5 (a) is faithful, and no organ-kind rule exists to enforce. Under the stricter reading, a series needs an organ *of committee kind*; that is a new concept (an organ kind) which Governance does not model, so Q-450-5 (b) would be a new authority rule and a model change, outside PBDIGIT-450.
- **Decision required (with Q-450-5):**
  - **(i)** record that "committee" in D-158 means D-58's competent Governance organ, so the competence evaluation is the test → Q-450-5 (a) stands;
  - **(ii)** require a committee-kind organ → a separate modelling story (organ kinds); PBDIGIT-450 is blocked until it is decided.

  Session A recommends (i), because D-158's invariant itself cites D-58.

**(2) The Step 0 skeleton and the TDD rule (before GO-4 (ii)).** Proposed wording for the plan, applied **after** GO-4 (i) as a revision that is reviewed again, never silently:
- the T-1 … T-7 test files are authored first;
- Step 0 adds only declarations: the enum case, the classes and signatures, the port method returning `[]` in every implementer, and the evaluation returning the `Unknown/skeleton` sentinel;
- Step 0 carries no condition, no read and no validation;
- every behaviour (validation, refusal, reading, verdicts, the boundary check) first appears in a GREEN that follows its recorded assertion RED;
- this is a narrow, recorded exception for this slice only (a new aggregate-facing port and a new enum case would otherwise make the first RED a missing-class error); it does not change the TDD rule for any other slice.

**(3) Organisation-wide poisoning made operationally visible (before GO-4 (ii)).** Proposed:
- the reason `establishment-unreadable` stays distinct from every refusal reason (already planned);
- in addition, the Infrastructure store logs one structured warning (organisation id, resolution id and part id; no content, no personal data) when it returns a non-string or absent `series`, so that monitoring sees it as corruption, not as an ordinary refusal;
- one T-6 assertion covers the log entry;
- an allowlist addition, so it is part of the same reviewed revision as (2).

**(4) G-1 Rev 2.8 is conditional.** Accepting it applies only if Q-450-7 (c) is ruled. Under any other ruling, G-T12 and the `recordedSince` method are re-planned rather than implemented.

**(5) After Organisation S4.** If `UnitsAsAt` or the root-unit reads become database-backed, the G-1a/G-1c consistency claim must be reviewed again before it is relied on (the Governance head re-check does not cover Organisation's reads).

## 6. Dependency and sequencing table
| Slice | Depends on | Gate | State |
|---|---|---|---|
| C-1a | D-551 | GO-1 | ready for GO |
| C-1b | C-1a accepted | its own GO | **blocked** |
| O-1 | D-551 | GO-2 | ready for GO |
| G-1b | D-551 | GO-3 | ready for GO |
| PBDIGIT-450 plan | D-551 | GO-4 (i): plan acceptance and Q-450-1 … 7, **including the Q-450-5 reading (§5a (1))** | Rev 1.4; Rev 1, 1.2 and 1.3 independently reviewed (REVISE, applied) and the Rev 1.4 changes re-checked (conditions applied); awaiting the Principal |
| PBDIGIT-450 implementation | GO-4 (i) | GO-4 (ii) | **blocked** |
| G-1a (send authority) | PBDIGIT-450 accepted; G-1 Rev 2.8 (head re-check, G-T12) reviewed and, under Q-450-7 (c), accepted | its own GO | **blocked** |
| G-1c (editor designation; drafting) | PBDIGIT-450 accepted; G-1 Rev 2.8 (head re-check, G-T12) reviewed and, under Q-450-7 (c), accepted | its own GO | **blocked** |
| C-2 | O-1, G-1a, G-1b, G-1c and PBDIGIT-450 accepted | its own plan and GO | **blocked** |
| Worktree cleanup | — | a separate decision | not requested here |

C-1a, O-1 and G-1b are independent and may run in parallel, but **only with three separate GOs**.

*Naming note:* in G-1, **G-1a is the send authority** and **G-1c is the editor designation**. The diagram in the Principal's review shows them the other way round; this table uses the plan's names.

## 6a. Base commits for parallel slices (the Principal's review)
Each slice records its **exact base commit** (the `election-flow-updated` HEAD at branch creation) in its evidence `base-commit.txt` before the first command. A slice is reviewed and accepted against its own base commit. Integrating one slice (a separately authorised merge) does **not** move another slice's authorised baseline. Rebasing or merging another slice in is itself a change that needs the Principal's decision and a fresh regression baseline.

## 7. Strict TDD acceptance criteria (every implementation slice — enforced as acceptance gates)
0. **Baseline:** the exact base commit, a clean dedicated worktree and the existing regression results, recorded before the RED. A failure caused by a missing class, the environment, an unrelated database problem or the harness is **not** a valid RED.
1. **A behavioural RED before production code.** Record the exact command, the commit (HEAD, plus "uncommitted changes"), the exit status and the failing assertion. The failure must be for the intended reason; a RED for any other reason stops the slice.
2. **The minimum GREEN;** refactoring only while green.
3. **Controls:** positive and negative cases; negative cases assert the specific rule or verdict, not merely "fails".
4. **Planted faults** where live R1 cannot reach a future state (for example a series ending: PBDIGIT-450 T-4 through the `UnitsAsAt` port; G-1's G-T11 through the real composition).
5. **Regression** compared by test name against a baseline taken before the RED.
6. **Runtime and PostgreSQL evidence** where the plan requires it (C-1 L5–L8; O-1 O-T7; PBDIGIT-450 T-6; G-1b `PostgresParticipationRuleTest`).
7. **An exact changed-file inventory,** equal to or within the plan's allowlist.
8. **The developer guide** with the step.
9. **An independent read-only review,** then the Principal's acceptance.

## 8. Unresolved risks and stop conditions
- **PBDIGIT-450:** Q-450-1 … Q-450-7 are open; Q-450-7 (temporal semantics) also shapes G-1a/G-1c. In particular, whether a designation without an establishment is refused at recording (recommended: no; answer time only) and how capacities are handled (recommended: refuse).
- **G-1a/G-1c:** the single knowledge-boundary close (G-1 Rev 2.7 §4), and under Q-450-7 (c) the head re-check after the last Governance read (G-1 Rev 2.8, G-T12; K-5 unchanged; Communication never consumes K-5) means G-1a uses the (a1) designation evaluation rather than calling K-5's self-closing `check`. G-T1 must still prove that the K-5 part equals K-5's answer.
- **C-2 must never admit K-5** (`FunctionalOfficeAuthorityCheck`) to `CONSUMER_ALLOWLIST` (D-551). C-1a's L1 machinery makes any admission explicit, but the prohibition itself is C-2's to state and test.
- **Environment:** L8 needs the `de_DE.UTF-8` and `de_DE.ISO-8859-1` locales (present today; a missing locale fails loudly). The `/tmp` quota previously blocked the shell; worktrees and evidence go under `/home`.
- **Stop conditions:** as each plan states. In common: any file outside the allowlist; a change to an accepted decision (D-158, D-361, D-408, S-7, the ADR); a needed publication or admission not decided; a RED failing for another reason; cross-context Domain imports; unexpected side effects.
- **Worktrees:** four stale `/tmp` entries (prunable) and two M-1 worktrees remain. **No cleanup** without a separate decision.
