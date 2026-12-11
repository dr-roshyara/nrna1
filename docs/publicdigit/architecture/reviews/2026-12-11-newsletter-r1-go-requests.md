# Newsletter R1 — four separate GO requests after D-551 (C-1a, O-1, G-1b, PBDIGIT-450)

- **Prepared by:** Session A, 2026-12-11, under the Principal's instruction "D-551 and Newsletter R1 next gates" (Parts A–F).
- **Nature:** requests only. **Nothing here is a GO.** Each request is granted, refused or changed by the Principal separately. A GO to prepare or review a plan is not an implementation GO.
- **Source revisions:** listed in §1 with SHA-256 checksums. A GO refers to exactly these revisions; a later change to a plan needs the request to be renewed.

## 1. Exact source revisions (at the commit carrying this document)
| Plan | Revision | SHA-256 of the committed file |
|---|---|---|
| C-1 `docs/plans/20261210-1553-pbdigit446-c1-communication-guard-and-domain-plan.md` | Rev 2.4.11 | `960818bff3b8480be5d0977913f8861745a4c075067bc46440775ed112615d30` |
| O-1 `docs/plans/20261210-1830-pbdigit448-o1-organisation-published-now-plan.md` | Rev 1.5.2 | `3a221319b8028b6f9b05a134bd7e1104fbe971ff80c2cb8ce70eb37ed3a7c9f2` |
| G-1 `docs/plans/20261210-1830-pbdigit447-g1-governance-newsletter-authority-and-participation-plan.md` | Rev 2.7 | `3bbb3cf159c6ca637777c1c13c38b5acc3637058b4f81e612561e0a7615336da` |
| PBDIGIT-450 `docs/plans/20261211-1549-pbdigit450-governance-newsletter-series-establishment-plan.md` | Rev 1.1 | `3c973b93c254832ec1c8baa89bd0da05a905e55fae974179799ba2e6769d9b85` |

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
- **Requested:** an implementation GO for **G-1b only**, per G-1 Rev 2.7 §4 (G-1b), §4a (F5/F6, the two factory signatures), §8a (the G-1b subset), Q-G1-2 (a) and Q-G1-5 (c).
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

## 5. GO-4 — PBDIGIT-450: plan review, then a separate implementation GO
- **State:** the plan exists (Rev 1.1, §1). It was prepared under Part C of the Principal's instruction and **has been independently reviewed once**; the review and its application are recorded in the plan's §14.
- **Requested now:**
  - **(i)** the Principal's acceptance of the plan, including rulings on its open questions Q-450-1 … Q-450-5;
  - **(ii)** a **separate implementation GO**, to be requested only after (i).
- **When granted, the implementation:**
  - follows the plan's §5 TDD rows T-1 … T-7, R-1 and its planted faults, in `governance/pbdigit450`;
  - uses the §8 allowlist exactly;
  - observes the §7 stop conditions.
- **Not authorised by GO-4 (i):** any code or test.

## 6. Dependency and sequencing table
| Slice | Depends on | Gate | State |
|---|---|---|---|
| C-1a | D-551 | GO-1 | ready for GO |
| C-1b | C-1a accepted | its own GO | **blocked** |
| O-1 | D-551 | GO-2 | ready for GO |
| G-1b | D-551 | GO-3 | ready for GO |
| PBDIGIT-450 plan | D-551 | GO-4 (i): plan acceptance | reviewed once; awaiting the Principal |
| PBDIGIT-450 implementation | GO-4 (i) | GO-4 (ii) | **blocked** |
| G-1a (send authority) | PBDIGIT-450 accepted; G-1 Rev 2.7 | its own GO | **blocked** |
| G-1c (editor designation; drafting) | PBDIGIT-450 accepted; G-1 Rev 2.7 | its own GO | **blocked** |
| C-2 | O-1, G-1a, G-1b, G-1c and PBDIGIT-450 accepted | its own plan and GO | **blocked** |
| Worktree cleanup | — | a separate decision | not requested here |

C-1a, O-1 and G-1b are independent and may run in parallel, but **only with three separate GOs**.

*Naming note:* in G-1, **G-1a is the send authority** and **G-1c is the editor designation**. The diagram in the Principal's review shows them the other way round; this table uses the plan's names.

## 7. Strict TDD acceptance criteria (every implementation slice)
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
- **PBDIGIT-450:** Q-450-1 … Q-450-5 are open. In particular, whether a designation without an establishment is refused at recording (recommended: no; answer time only) and how capacities are handled (recommended: refuse).
- **G-1a/G-1c:** the single knowledge-boundary close (G-1 Rev 2.7 §4) means G-1a uses the (a1) designation evaluation rather than calling K-5's self-closing `check`. G-T1 must still prove that the K-5 part equals K-5's answer.
- **C-2 must never admit K-5** (`FunctionalOfficeAuthorityCheck`) to `CONSUMER_ALLOWLIST` (D-551). C-1a's L1 machinery makes any admission explicit, but the prohibition itself is C-2's to state and test.
- **Environment:** L8 needs the `de_DE.UTF-8` and `de_DE.ISO-8859-1` locales (present today; a missing locale fails loudly). The `/tmp` quota previously blocked the shell; worktrees and evidence go under `/home`.
- **Stop conditions:** as each plan states. In common: any file outside the allowlist; a change to an accepted decision (D-158, D-361, D-408, S-7, the ADR); a needed publication or admission not decided; a RED failing for another reason; cross-context Domain imports; unexpected side effects.
- **Worktrees:** four stale `/tmp` entries (prunable) and two M-1 worktrees remain. **No cleanup** without a separate decision.
