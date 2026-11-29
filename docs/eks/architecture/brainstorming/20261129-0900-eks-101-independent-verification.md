# EKS-101 / D-S3-4 proposal: independent verification (verbatim)

- **Recorded by:** the author, verbatim from the verifier's returned text. The verifier was read-only (scratch only in `/tmp/eks101-verify/`).
- **Verifier:** a fresh-context `kos-theory-reviewer` subagent; the same model family as the author; not human (not an R-34 human-independent review).
- **Subject:** `20261128-1900-eks-d-s3-4-canonical-lcom4-decision-proposal.md` at `878c36dc3`; measurements pinned to `ada132dfe`.
- **Verdict:** **ACCEPT WITH CHANGES.**
  - All measurements reproduced exactly. Q-1, Q-2 and decision-study-only were complied with.
  - **3 MAJOR text defects:**
    - LV-1: the authority is cited as OQ-4 but comes from the conformance-method ruling;
    - LV-2: the artifact-update grant already exists, so P-3 should route through it;
    - LV-3: the proposal never checks "C target" against the Python and product-independence constraints.
  - Several MINOR and NIT findings. No BLOCKER.
- **Author's spot-checks** (confirmed):
  - LV-1: `…-oq2-oq4-conformance-registration.md` l.15 "OQ-4 … NOT APPLICABLE TO CURRENT SCOPE; DEFERRED"; l.22 "CONFORMANCE METHOD — ADOPTED"; l.32 the quote.
  - LV-4: `FeeState.php` l.25 `public static function default()`.
- **The author's disagreements:** none.
- **Not enacted:** revising the proposal for LV-1 … LV-15 needs the Principal's go (commission §13: "Do not repair findings within the independent review session. Report findings").

---

## EKS-101 / D-S3-4 proposal: independent read-only verification

**Subject:** `docs/eks/architecture/brainstorming/20261128-1900-eks-d-s3-4-canonical-lcom4-decision-proposal.md`, at commit 878c36dc3. Measurements were pinned to ada132dfe. No app, scripts or tests path changed between ada132dfe and 878c36dc3, so the working tree matched the baseline.

### Verdict: ACCEPT WITH CHANGES

- **Measurements:** every measurement reproduced exactly: fixtures, the 273-class universe, A equal to B, C's 6 divergences and both causes, and the 241/17/16 registry reconciliation.
- **Commission rules:** Q-1, Q-2 and decision-study-only were complied with. Nothing was implemented, nothing was pushed, and no ratification is claimed.
- **Recommendation O-4:** it holds up in substance. The PO/ARB-ADOPTED conformance method does make "declared contract + expected evidence" the normative authority.
- **What needs fixing before Principal review:** three MAJOR text defects:
  - a wrong authority label (it cites OQ-4, but the authority is the conformance method);
  - a misstated artifact-update gate, so P-3 asks for authority that already exists as a standing grant;
  - no check of "C = target" against the Principal's Python / product-independent constraint.
- **Also:** several MINOR precision fixes. None of them needs a new measurement. Once the changes are made, the proposal is ready for Principal review.

### Q-1 / Q-2 compliance
| Rule | Finding |
|---|---|
| Safety inspection before every run | Complied. Each target was inspected (see below) |
| Run only what is demonstrably read-only | Complied. `lcom4-observer.php` always appends to `lcom4.jsonl` (l.72, `FILE_APPEND`; it has no dry-run mode) and was correctly not run. Plan §4 wrongly said it "writes no stream unless told to"; the author caught this at inspection |
| Nothing altered to enable execution | Complied. `--no-configuration` and `python3 -B` are invocation flags, not changes |
| Universe = Membership Domain + registry classes, reconciled, no silent expansion | Complied: 340 + `app/Models/Election.php` = 341 files. Interfaces are excluded with a reason; TermPeriod is recorded as gone |
| Registry not treated as authoritative | Complied. One precision gap: LV-9 |
| No implementation / collector / test / fixture / hook / CLAUDE.md / EKS-100 change; no push | Complied. Commit 878c36dc3 adds exactly one file (226 lines) |
| No claimed ratification | Complied ("NOT RATIFIED"; "This proposal ratifies nothing") |

### Safety verification
- **The two tests:** both extend plain `PHPUnit\Framework\TestCase`, `require_once` the collector, and only read the fixtures and `expected.json`.
- **`tests/bootstrap-test-database.php`:** 73 lines; it only sets environment variables (database targeting) and loads the autoloader. It is bypassed anyway with `--no-configuration --bootstrap vendor/autoload.php`.
- **`.phpunit.result.cache`:** gitignored, and its mtime stayed at 14:36:53 (not written).
- **`Lcom4Collector.php` (A):** a pure `collect(string)`; no writes. It contains 0 nullsafe node types, as the proposal says.
- **`lcom4_collector.py` (B):** prints only. `scripts/observations/__pycache__/lcom4_collector.cpython-313.pyc` is **tracked** (`git ls-files` confirms), so `-B` was necessary. After my runs the `.pyc` is unchanged.
- **Cohesion (C):**
  - `AnalyseCohesion::observe` and `PhpFactExtractor` contain no writes.
  - The only process or write site in the capability is `PythonSemanticFactProvider` (`proc_open python3`). It is not on the path used here.

### Reproduction results (my numbers, all in /tmp/eks101-verify/)
I ran only the commission's (a), (b) and (c), plus one scratch nikic-parser variant that prints only, to test the closure cause.

- **(a) The two PHPUnit tests:** OK, 10 tests, 56 assertions.
- **Fixtures against `expected.json`:**
  - A: 10/10.
  - B: 10/10.
  - C: 10/10 on class units only. On `trait-user.php`, C also emits a `TraitUnit SomeBehavior` (correct under 13.5), so a raw element-wise comparison of C's output would fail 1 of 10 (LV-5).
- **Universe (341 files):**
  - A: 273 classes. B: 273 classes. No parse errors.
  - A equals B on all 273 `(file, class)` keys.
  - C: 273 ClassUnit, 31 EnumUnit and 1 TraitUnit (analysed), and 36 InterfaceUnit (`analysed:false`). The key sets of A and C are identical.
  - A against C: **6 differences**, exactly as listed in the proposal (the five `empty()` classes, and Election 32 vs 36).
- **The `empty()` cause:**
  - `token_get_all` gives `T_EMPTY` for `function empty`, and `PhpFactExtractor.php` l.425 requires `T_STRING`.
  - In C's output, `InvalidCommitteeSlugException` keeps only the node `reserved`, and nothing is recorded under `excluded` for the dropped method.
  - New: `function default()` in the `FeeState` enum (`app/Contexts/Membership/Domain/Member/ValueObjects/FeeState.php`) is dropped the same way (LV-4).
- **The Election cause (scratch variant, with A's semantics reproduced: baseline 32):**

  | Variant | Election |
  |---|---|
  | Skip `function(){}` closure bodies | 36 |
  | Skip arrow functions only | 32 |
  | Skip both | 36 |

  So closures are the whole cause, as the proposal says. The rule C actually applies also covers arrow functions (OWD-10, LV-7).
- **Registry:**
  - `lcom4.jsonl` has 2 rows (snapshots) holding 241 observations.
  - 240 still present; 1 gone (TermPeriod, deleted in 3b4331ba3); 17 values changed.
  - For 16 of the 17, the file is unchanged between 55a31cdd5 and HEAD, and current A on the `git show 55a31cdd5:` source gives the new value.
  - Election: current A on the old source gives 29, so that change comes from the source.
  - Extra detail:
    - at 55a31cdd5, A finds 241 classes but the registry recorded 240; `VotingEligibilityResult` existed and was missed;
    - `Lcom4Collector.php` was untracked at 55a31cdd5 and was first committed in d61bf5e84 (LV-9).

### Governance-claim verification
| Claim | Result |
|---|---|
| LCOM4-CONTRACT-001 D-1 to D-4 approved 2026-08-16; D-1 "determined by the behavioural dependency, not by the syntax" | Verified (decision registration l.20–22) |
| "normative authority is the declared contract + expected evidence"; "diagnostic only" | The quotes are verbatim and ADOPTED, but they come from the **CONFORMANCE METHOD** ruling (IMPL-ARCH-AMD2), not OQ-4. OQ-4 = "PHP runtime dependency: NOT APPLICABLE; DEFERRED". **Misattributed** (LV-1) |
| Decision 1: "shall NOT be treated as automatically authoritative" | Verbatim. The decision's scope is NEW-5 (`\Fq::b()`), and the proposal generalises it (LV-12) |
| 13.1 (L3 to L5 neutrality); 13.5 (anonymous class, enum and trait analysed; interface not; nullsafe is an edge); 13.7 (node + edge + metric; "Final metric equality alone is insufficient") | Verified |
| Track-1: "Acceptance does NOT mean conformance has been established"; "do not retire the legacy calculator"; V-1 to V-7 | Verified (l.47, l.51) |
| Future direction: engine language not named | Verified (§3 explicitly removes "Python") |
| Deliverable E: "Python is not part of the current implementation/conformance obligation" | Verified |
| Stage-2 FAIL (heredoc, nowdoc, same-line attribute); breadth 54/22 of 76 | Verified |
| Deliverable F "NOT YET DETERMINABLE" | Verified (PASS-1 evidence determination l.72) |
| Artifact-update grant "unexercised and gated on V-3" | **Partly wrong.** AMD2/AMD3 (2026-08-19): ordinary existing-fixture evidence is **not blocked**; only dynamic-member / V-3 evidence is blocked; the assignment awaits PO/ARB ("Do NOT create the artifact-update assignment yet … Next actor: PO/ARB") (LV-2) |
| Closure attribution unpinned | **Verified.** `expected.json` pinned keys (9, including `d1_…`) contain 0 mentions of closure, nested, lambda or arrow. OWD-5 itself says no pinned decision addresses it. The OWD-5 implementation record cites no human authorization. It is genuinely unpinned |
| "OWD-5 argued … from a Python idiom ('its own local scope')" | Imprecise. The phrase comes from the `PhpFactExtractor` comment. OWD-5's argument is that a nested def is "genuinely deferred" (decorator factories) (LV-7) |
| N-2 quoted as "10/10 AGREEMENT != CONTRACT NEUTRALITY" | Not verbatim anywhere. The substance is real (N-2: "must never be quoted alone as neutrality evidence"; "agreement ≠ neutrality") (LV-10) |
| EKS-86 stop condition; EKS-74 "Do not make the agent act on LCOM4 thresholds"; "HEURISTIC, never a DDD authority" | Verified |
| Is "contract-canonical" (O-4) consistent with the record? | Yes, with the conformance-method ruling and the future-direction retirement condition. It is not an overreach in substance. But P-1 partly re-decides an already-ADOPTED PO/ARB ruling, and should be framed as acknowledging it (LV-15) |
| P-2's [I] leaning towards (a) | Labelled and deferred to the Principal, which is acceptable. The supporting argument does not discriminate between the options, and the counter-argument (deferred execution) is missing (LV-7) |

### Independence of B
"Common-mode semantics" is correct and could be stated more strongly:
- B shares A's closure attribution.
- B is also **nullsafe-blind**. My probe gave B = 3 and A = 3 against C = 2, and 13.5 names exactly this shared blindness.
- B does not analyse enums or traits.
- B was written by the same process that chose the contract wording (stage-2 verification completion: "a closed loop").
- The universe contains 0 `$this?->` and 0 anonymous classes, so 273/273 could not exercise the known divergence families.

The proposal's limit, "parsing robustness on this corpus, not neutrality", is fair.

### Findings register
| ID | Severity | Class | Finding and fix |
|---|---|---|---|
| LV-1 | MAJOR | Governance citation | "OQ-4" is cited as the source of the authority (§E Authority, §J row 10 "13.7 / OQ-4", §L O-4) and as an amendment to the contract (§A, §J row 1). OQ-4 was disposed / deferred and amends nothing. Cite "Conformance method (IMPL-ARCH-AMD2, PO/ARB 2026-08-18)" instead, and drop OQ-4 from the J-1 amendment list |
| LV-2 | MAJOR | Governance / canonical discovery | The gate is misstated, and P-3 asks the Principal to authorise a new commission. The standing grant G-KOS-CONTRACT-ARTIFACT-UPDATE (AUTHORIZED, UNEXERCISED, AMD1–3) already exists, with ordinary-fixture evidence unblocked and the next actor being PO/ARB. Recast P-3 as a request that PO/ARB create the assignment under the existing grant (ES-005.4), stating what is unblocked (ordinary fixtures, enum/trait, nullsafe, edge representation) and what is still blocked (dynamic members) |
| LV-3 | MAJOR | Missing analysis | The plan (§2, §7) promised to judge options against the Principal's constraints (Python for new EKS development; product-independent). The proposal never does. "C target" is ambiguous: C's L4/L5 is PHP, and the future-direction act leaves the engine language undecided. State that "target" means the L3/L4/L5 design (Architecture D) only, not C's implementation or language, and that retiring A requires the future-direction §4 condition |
| LV-4 | MINOR | Factual error | "Only `empty` occurs in this universe" is false. `FeeState::default()` (`T_DEFAULT`) is dropped too: C reports FeeState as 2 nodes, and `default()` touches no state, so the value is likely understated. Enums are outside the A/B cross-check, so the 6 divergences are a lower bound on C's defects. P-4 scope should say "keyword-named methods (at least `empty`, `default`)" |
| LV-5 | MINOR | Precision | C's 10/10 holds only when filtered to class units. Raw output adds a trait unit on `trait-user.php`. No test compares C to `expected.json` (only docblock mentions exist) |
| LV-6 | MINOR | Factual error | A **does** emit anonymous classes as `(anonymous)` (NodeFinder matches anonymous `Class_`; probe confirmed). Its gap is the lack of a stable unique identity (13.5), plus outer methods absorbing facts from the anonymous body. C's V-1 means C does not emit `AnonymousClass` either. Correct §F and §J row 12 |
| LV-7 | MINOR | Decision framing | P-2 covers only `function(){}`. C also skips `fn` (OWD-10, PHP-only), so the rule must cover both, and static closures too. Present the deferral argument fairly. Note that Election's cases are synchronous (`$lock->block`, `DB::transaction`), and that C's OWD-5/OWD-10 behaviour has no recorded human authorization |
| LV-8 | MINOR | Incomplete inventory | Caller missed: `scripts/observations/outcome-record.php` takes **baselines from `lcom4.jsonl`** and re-collects with A, so pre-contract registry values get compared with current values. That is exactly the 16/17 drift hazard. P-6 should cover this consumer |
| LV-9 | MINOR | Label precision | (a) "33 new since" should be 32 new plus 1 that existed but was missed (the registry is incomplete at its own commit). (b) The collector was untracked at 55a31cdd5, so the identity of the collector that produced the registry cannot be recovered. Attributing the 16 to "the 2026-08-16 contract application" is [I], not [V] (plausible from the 286cad1e1 diff, which adds the self/static/OwnClass edges). The [V] part is only "current A on old unchanged source gives the new value" |
| LV-10 | NIT | Quotation | Quote marks are placed around paraphrases: the N-2 quote, and "implemented FROM THE CONTRACT TEXT, not by porting" (the source docstring says "deliberately NOT a port"). Use the verbatim wording or drop the quotes |
| LV-11 | NIT | Counts | "38 unit tests" is 38 test files (about 177 test methods; 188 tests reported 2026-09-28). "Nine names occur twice" should be "nine names occur more than once" (MemberId ×4, Member ×3) |
| LV-12 | NIT | Scope of quote | Decision 1 is scoped to NEW-5; note the generalisation |
| LV-13 | MINOR | Completeness | §G does not list B's own gaps (nullsafe blind, no enum or trait units). Adding them strengthens the common-mode qualification |
| LV-14 | MINOR | Authority routing | A, B and C and their roles sit under KOS-CONTRACT-NEUTRALITY-001 (PO/ARB acts). The proposal does not say whether the EKS Principal decides as PO/ARB for that workflow, or whether P-1 is limited to EKS consumption, nor how the outcome gets registered in the KOS workflow |
| LV-15 | MINOR | Framing | P-1 "accept O-4" re-decides an ADOPTED ruling. Split it: (i) acknowledge the existing authority; (ii) decide the roles |

No BLOCKER findings. No scope breach, implementation or claimed ratification was found.

### Recommended Principal decisions (beyond P-1 to P-6, as amended)
1. Under which authority is D-S3-4 decided and registered: the EKS Principal alone, or PO/ARB in the KOS-CONTRACT-NEUTRALITY-001 workflow (LV-14)?
2. P-2 should cover closures **and** arrow functions, and say whether the deferred and synchronous cases are treated alike (LV-7).
3. P-3 should go through the existing grant and a PO/ARB assignment, not a new commission (LV-2).
4. Confirm that "C target" means design only, with the engine language still open, and reconcile it with the Python-by-default constraint (LV-3).
5. Under P-6: whether `outcome-record.php` may keep using registry baselines, since they predate the contract (LV-8).
6. Who owns and assigns the contract version identifier (J-1).

### Independence declaration
- I am Claude (Opus 5.5), the same model family as the author. I am not human, and this is not an R-34 human-independent review. I had fresh context and did not read the author's scratch files.
- Read-only: the only writes were scratch files in `/tmp/eks101-verify/`. I ran no state-changing git command, no artisan, no observer or `observe.php`, and no other tests.
- `git status --short`:
  - before: 33 lines at HEAD 878c36dc3;
  - after: HEAD 070641a39. A concurrent session committed "docs(knowledgeos): C137 settled …" at 14:58:08; its 12 files are all KnowledgeOS manuscript files.
  - The differences between my snapshots are limited to those manuscript paths. One of them, `08.131…md`, had an mtime of 14:56:30, from that same session.
  - `git diff --quiet 878c36dc3 HEAD -- docs/eks scripts app tests engineering` is clean. The tracked `.pyc` is unchanged, and the mtime of `.phpunit.result.cache` is unchanged.
- I did not read any forbidden path (`.env*`, keys, `storage`, hold-out or sealed lanes, transcripts).
