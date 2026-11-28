# D-S3-4: the canonical LCOM4 measurement contract: decision study and proposal (EKS-101)

| Field | Value |
|---|---|
| **Status** | **DECISION PROPOSAL · NOT RATIFIED.** Under "Principal DDD Architect Commission — EKS-101 Canonical LCOM4 Decision (D-S3-4)" (2026-11-28; plan Q-1 and Q-2 approved). A decision study only: nothing implemented, changed or retired |
| **Story / plan** | `docs/knowledgeos/backlog/EKS-101-d-s3-4-canonical-lcom4-decision.md` · `docs/plans/20261128-1130-d-s3-4-canonical-lcom4-decision-plan.md` |
| **Prepared by** | Claude Code (Opus 5.5), the EKS session; not independent. Governance evidence was gathered by a read-only subagent; the author spot-checked Decision 13.7, the Track-1 acceptance, AMD1 and OQ-4 |
| **Labels** | [V] verified · [I] inference · [H] hypothesis · [P] Principal decision · [R] recommendation |
| **Baseline** | measurements at HEAD **`ada132dfe`**; registry comparison against `55a31cdd5` |
| **Placement** | EKS proposal convention; `doc-placement` exit 2 |

## A. Executive verdict

**[V]** The LCOM4 contract **already exists and is largely decided**: KOS-LCOM4-CONTRACT-001 (PO/ARB D-1 … D-4, 2026-08-16) and the KOS-CONTRACT-NEUTRALITY-001 decisions 2, 13.1, 13.3, 13.5, 13.7, OQ-2/OQ-4 and D-1 (2026-09-28).

**[V]** The PO/ARB already fixed *what* is canonical: "**The normative authority is the declared contract + expected evidence**", and "Implementation agreement is diagnostic only and is not a conformance authority" (OQ-2/OQ-4 conformance registration, ADOPTED).

**[I] So D-S3-4 should not crown an implementation.** It should:
1. confirm that **the contract plus declared expected evidence is canonical**;
2. assign each implementation a **role**;
3. name the gaps that stop any implementation from being shown conformant today.

**[V] The study's main measurements:**
- **Fixtures:** all three pipelines agree with `expected.json` on all 10 fixtures (scalars only).
- **Pipelines A and B:** identical on **273 of 273** classes in the candidate universe.
- **Pipeline C:** differs on **6 of 273**, for two distinct reasons:
  - an **extraction defect**: methods named `empty()` are silently dropped;
  - an **unpinned contract question**: whether calls inside nested closures count, which C answers differently under OWD-5.
- **The registry:** 16 of 17 value changes since August come from **collector changes** (the 2026-08-16 contract application), not code changes. The registry records no contract version.

**[R] Recommendation:** contract-canonical (§J, option O-4). Pipeline A is the **interim production reference**, pipeline C the **target architecture**, and pipeline B is **diagnostic only**. Six Principal decisions follow (§M). **None of this is ratified until the Principal accepts it.**

## B. Q-1 and Q-2 compliance
| Item | Done |
|---|---|
| Safety inspection before every run | yes (§C) |
| Only demonstrably read-only executions | yes. `lcom4-observer.php` was **not** run (it appends to `lcom4.jsonl`) |
| Nothing altered to enable execution | yes. Tests were run with `--no-configuration` (an invocation flag, not a change) |
| Candidate universe enumerated and reconciled | yes (§D) |
| No scope expansion | yes. The universe is Membership Domain plus the one registry entry outside it (`app/Models/Election.php`), as Q-2 approved |
| Pipeline C's own 38 unit tests | **not run**: Q-1 approved only the two named tests |

## C. Safety verification [V]
| Target | Inspection | Executed? |
|---|---|---|
| `tests/Unit/Lcom4CollectorTest.php`, `tests/Unit/Lcom4VerificationSuiteTest.php` | extend plain `PHPUnit\Framework\TestCase`; read fixtures and `expected.json`; call the pure `Lcom4Collector::collect()`. `phpunit.xml`'s bootstrap `tests/bootstrap-test-database.php` (73 lines) only sets environment variables; still bypassed with `--no-configuration --bootstrap vendor/autoload.php` | **yes**: 10 tests, 56 assertions, OK. `git status` unchanged |
| `scripts/observations/Lcom4Collector.php` (A) | pure `collect(string): array`; `require`s the vendor autoloader; no writes | yes, through a scratch runner |
| `scripts/observations/lcom4-observer.php` | **appends to `lcom4.jsonl` (l.72)** | **no**: not read-only |
| `scripts/observations/lcom4_collector.py` (B) | prints only. **Importing it would rewrite the tracked `__pycache__/lcom4_collector.cpython-313.pyc`** | yes, with `python3 -B` (no bytecode). `git status` unchanged |
| `Capabilities/Cohesion` (C): `AnalyseCohesion::observe(PhpFactExtractor::extract($src))` | pure; token-based; no writes | yes, through a scratch runner |

All runners and outputs are in the session scratchpad, not in the repository. `git status` was identical before and after every run.

## D. Canonical candidate set [V]
- **Source universe:** `git ls-files 'app/Contexts/Membership/Domain/*.php'` at `ada132dfe` gives **340 files**, plus `app/Models/Election.php` (the registry's only entry outside it) = 341 files.
- **Units found:**
  - A and B: **273 classes** each.
  - C: 273 classes, **31 enums and 1 trait** (analysed, per Decision 13.5), and **36 interfaces** (seen and excluded, `analysed: false`).
- **Registry** (`lcom4.jsonl`, pipeline A, 2026-08-03, commit `55a31cdd5`):
  - 241 entries: 240 still at the same path and class; 1 gone (`ValueObjects/TermPeriod.php`); 33 classes are new since.
  - **17 values changed:**

| Cause of change | Count | How established |
|---|---|---|
| **The collector changed**, source unchanged since `55a31cdd5` | **16** | today's pipeline A on the **old** source gives the **new** value; `git diff --quiet 55a31cdd5 HEAD -- <file>` shows no change |
| The source changed | 1 (Election: 29 → 32) | today's A on the old source gives 29 |

  **[I]** The registry values predate the contract's application (2026-08-16). Without a contract-version field they cannot be told apart from current values.
- **Identity caution:** nine short class names occur twice in the universe (e.g. `Member`, `MemberId`, `MemberStatus`). **[R]** Identity must be the file path plus the declared name; OQ-2's file unit already implies this.

## E. Contract semantics: decided vs open

**Decided [V] (sources and authority in §E references):**

| Aspect | Decision |
|---|---|
| Unit of analysis | one source file (OQ-2) |
| Analysed units | class, enum, trait, anonymous class; **not** interface (Decision 13.5) |
| Nodes | methods declared in the unit body; constructor and destructor excluded; statics included; inherited not included; trait methods not resolved into the user (pinned) |
| Edges | shared instance state, **or** an intra-unit behavioural relationship, "determined by the behavioural dependency, NOT by the syntax" (D-1, 2026-08-16): `$this->m()`, `self::m()`, `static::m()`, `OwnClass::m()`; nullsafe is an edge (13.5) |
| Exclusions, kept as distinct claims | out of frame (`parent::`); not determinable (dynamic targets; D-1 2026-09-28 representation `IndeterminateBehaviourReference`); callable not invocation (first-class callables, D-2); aliased spelling (a limitation). Qualifier table: Decision 13.3 |
| Calculation | connected components over the node/edge graph (Hitz & Montazeri variant) |
| Language neutrality | claimed **architecturally** at L3 → L5; parsing is a per-language binding (13.1; AMD1) |
| **Conformance** | element-wise at **three levels**: L3 facts, L4 node and edge sets, L5 value, against **declared** expected evidence. "Final metric equality alone is insufficient" (13.7; OQ-4) |
| Authority | the declared contract plus expected evidence; implementation agreement is diagnostic only (OQ-4) |

**Open [V]:**
1. **Declared expected node, edge and fact evidence does not exist.** `expected.json` holds only `(class, value)` scalars. The update grant (G-KOS-CONTRACT-ARTIFACT-UPDATE) is unexercised and gated on V-3.
2. `expected.json` is **not updated** for 13.3 or 13.5: no enum, trait or anonymous-class units and no nullsafe case. The `own_class_name_resolution` wording conflicts with the 13.3 qualifier table.
3. **Nested-closure attribution is not pinned.** OWD-5 itself states that no pinned decision addresses nested functions. Pipelines A and B attribute calls inside a closure to the enclosing method; C skips the closure body (OWD-5, adapter research, FROZEN branch). See §I.
4. Callable-array representation (no adopted representation).
5. V-1 … V-7 (Track-1 acceptance) remain unrepaired.
6. The neutrality verdict (Deliverable F) is "NOT YET DETERMINABLE".
7. The language of the future authoritative engine is not named (PO/ARB future-direction act).
8. No ratified threshold for agent use (only advisory rule R1 > 20).
9. No staleness rule.

## F. Pipeline A: PHP reference collector [V]
- **What it is:** nikic/php-parser AST; `Class_` units only; scalars `{class, value}`.
- **Status:**
  - LCOM4-CONTRACT-001 independent verification **PASS** on `(class, value)` pairs;
  - Track-1 acceptance: "do not retire the legacy calculator".
- **Production use:** the **only** pipeline in production. The commit hook (`.husky/post-commit` → `scripts/observations/git-hooks/post-commit` → `observe.php` → `ObservationRuntime`) computes it, but values are **not persisted** and are printed only when R1 (> 20) fires. `lcom4-observer.php` (manual) persists them.
- **Results:** fixtures 10/10; universe 273 classes; Election 32.
- **Gaps against the decided contract:**
  - no enum, trait or anonymous-class units (13.5);
  - **no nullsafe handling** (`Lcom4Collector.php` has 0 nullsafe node types);
  - **no node, edge or exclusion evidence**, so it **cannot** meet 13.7.

## G. Pipeline B: Python independent collector [V]
- **What it is:** its own scanner over PHP source, "implemented FROM THE CONTRACT TEXT, not by porting".
- **Status:**
  - Stage-2 independent verification **FAIL** (heredoc, nowdoc, same-line attribute);
  - breadth verification 54 agree / 22 diverge of 76 probes;
  - Deliverable E retired: Python "is not part of the current implementation/conformance obligation" (PO/ARB, 2026-09-04);
  - no tests.
- **Results:** fixtures 10/10; **273/273 identical to A** on this universe.
- **[I] Independence is qualified:**
  - its *parsing* is independent of A's (a scanner, not nikic);
  - its *semantics* share A's reading, including closure-body attribution, and both were shaped by the same `expected.json`;
  - full agreement here shows **parsing robustness on this corpus**, not contract neutrality (NEUTRALITY N-2: "10/10 AGREEMENT != CONTRACT NEUTRALITY").
  - It is a **common-mode** corroborator for semantics.

## H. Pipeline C: Capabilities/Cohesion (L3 → L4 → L5) [V]
- **What it is:** a language-neutral fact model (L3), graph building (L4) and the metric (L5), behind an application service and a `SemanticFactProvider` port, with PHP and Python adapters.
  - It is the **only** pipeline that emits the three evidence levels 13.7 requires: units with eligibility; nodes, edges and exclusions with reasons; value.
- **Status:** Track-1 ACCEPTED within its scope, but "Acceptance does NOT mean conformance has been established". No test asserts it against `expected.json`. **No production caller.**
- **Results:**
  - fixtures 10/10 on scalars;
  - universe: 273 classes plus 31 enums and 1 trait; interfaces seen and excluded;
  - **6 divergences** from A and B (§I).

## I. Discrepancies and their causes [V]

| Unit (file) | A | B | C | Cause | Class |
|---|---|---|---|---|---|
| `InvalidCommitteeSlugException` | 2 | 2 | 1 | method `empty()` dropped by C | **C extraction defect** |
| `AuthorityConflictCollection` | 4 | 4 | 3 | same | same |
| `AuthorityPrecedenceRanking` | 3 | 3 | 2 | same | same |
| `GeoPathChain` | 3 | 3 | 2 | same | same |
| `IntervalSet` | 2 | 2 | 1 | same | same |
| `app/Models/Election.php` `Election` | 32 | 32 | **36** | calls inside a `function () use (…) {}` closure (e.g. `transitionTo` → `applySideEffectsFor…()` inside `$lock->block(…)`) are attributed by A/B, skipped by C (OWD-5) | **unpinned contract question** |

- **Root cause of the `empty()` defect [V]:** PHP's lexer emits `T_EMPTY` (a keyword token) for a method named `empty`. `PhpFactExtractor.php` l.425 accepts only `T_STRING` after `function`, treats the method as an anonymous closure, and drops it **without** recording an exclusion. That contradicts C's own principle "SEEN-AND-EXCLUDED stays distinguishable from NEVER-SEEN".
  - **[I]** Any method whose name lexes as a keyword (e.g. `list`, `print`, `new`, `default`, `match`, `clone`) is likely affected. Only `empty` occurs in this universe.
- **The closure question:** `expected.json` and the pinned decisions are silent.
  - D-1's "behavioural dependency, not syntax" **[I]** arguably favours attribution (a PHP closure declared in a method binds `$this` to the same object).
  - OWD-5 argued the opposite from a Python idiom ("its own local scope").
  - **This is the Principal's decision (§M P-2), not the author's.**
- **Edge representation:** C records shared-state edges in a compact (non-pairwise) form, so edge sets are **not comparable** element-wise between pipelines. Component partitions are. **[R]** Declared expected evidence must pin the edge representation (or compare partitions).

## J. Decision proposal: D-S3-4

| # | Element | Proposed [R] |
|---|---|---|
| 1 | Contract identity and version | **KOS-LCOM4-CONTRACT-001 as amended by NEUTRALITY decisions 2, 13.1, 13.3, 13.5, 13.7, OQ-2/OQ-4 and D-1 (2026-09-28)**, with a **version identifier** to be assigned (none exists). Every measurement records it |
| 2 | Analysed unit | per 13.5. Identity = file path + declared name |
| 3 | Candidate universe (this study) | §D. Future universes are declared per delivery, never implied |
| 4 | Nodes | per §E (decided) |
| 5 | Edges | per §E, **plus** the closure-attribution rule (P-2) and a pinned edge representation |
| 6 | Calculation | connected components (§E) |
| 7 | Language-neutral fact model | the L3 model of pipeline C is the reference **design** (13.1; Architecture D) |
| 8 | PHP reference implementation | **A = interim production reference** (it is wired in, verified on scalars, and must not be retired). **not** automatically authoritative: NEUTRALITY Decision 1 (2026-08-18): "The current PHP implementation shall NOT be treated as automatically authoritative" |
| 9 | Independent corroboration | **B = diagnostic only** (common-mode semantics; outside the conformance obligation). C's PHP adapter vs A is the more informative comparison |
| 10 | Conformance evidence | 13.7 / OQ-4: three levels against **declared** expected evidence. **Not achievable until** the artifact update (§E open 1–2) is authorised and done |
| 11 | Reproducibility | deterministic given the source at a commit, the collector identity and the contract version. All three are recorded with every value |
| 12 | Limitations | §E open 3–9; the `empty()` defect in C; A's 13.5 and nullsafe gaps |
| 13 | Agent delivery | §K |
| 14 | Future implementation boundaries | the artifact update; the C defect fix; the closure-rule application; EKS-86 delivery: each a **separate** commission |
| 15 | Alternatives | §L |
| 16 | Risks | §N |
| 17 | Principal decisions | §M |

**[I] Effect on EKS-86:** its stop condition ("a canonical implementation cannot be chosen without migration work") is **not triggered**. Under O-4, EKS-86 could deliver pipeline A's value **stamped with the contract version and commit** without any migration. EKS-86 remains blocked by EKS-84 and by its own authorisation.

## K. Agent-delivery analysis (recommendation only; nothing built)

| Question | [R] |
|---|---|
| What the agent receives | an **observation**, never a verdict (`expected.json` `_caution`; "HEURISTIC, never a DDD authority"): unit identity, value, interpretation, **contract version, collector identity, commit**, scope |
| Scalar or graph | the scalar now (A). **Graph evidence (nodes, components, exclusions) once C is conformant.** The components are what make the number actionable ("these methods form a separate cluster") |
| Provenance | mandatory: commit, contract version, collector identity, file path |
| What it supports | locating candidate responsibility clusters for human review. **It does not** support "split this class", design verdicts or acceptance gates. **No threshold** (none is ratified; EKS-74: "Do not make the agent act on LCOM4 thresholds") |
| Staleness | **compute at the briefing's commit; never deliver stored registry values without their contract version.** §D shows 16 of 17 stored values would mislead today |
| Scope and freshness representation | the declared universe and the commit; "not measured" stated explicitly for units outside it |
| Future commission | EKS-86 (with EKS-84), plus the artifact update and the C fixes |

## L. Alternatives considered
| Option | For | Against | Verdict |
|---|---|---|---|
| **O-1** A is canonical (as the engine) | production-wired; verified on scalars | cannot meet 13.7; lacks 13.5 and nullsafe; Decision 1: "shall NOT be treated as automatically authoritative" | reject as *canonical*; keep as interim reference |
| **O-2** B is canonical | Python (DEC-1 "Python by default" for new code) | Stage-2 FAIL; 22/76 divergences; outside the obligation; no tests; common-mode semantics | reject |
| **O-3** C is canonical (as the engine) now | the only 13.7-capable design; language-neutral L3 | conformance never asserted; the `empty()` defect; the closure rule undecided; no production caller | not yet |
| **O-4** **contract-canonical** with roles: A interim reference, C target, B diagnostic | matches OQ-4 ("normative authority is the declared contract + expected evidence"); no migration; unblocks EKS-86's decision dependency | the conformance gaps remain until separate commissions close them | **[R] recommended** |

## M. Principal decisions required
- **P-1:** accept O-4: the contract plus declared expected evidence is canonical, and the roles are A interim reference, C target design, B diagnostic.
- **P-2:** the **nested-closure attribution rule**: (a) attribute calls inside closures to the enclosing method, as A and B do; or (b) skip closure bodies, as C does under OWD-5. **[I]** (a) aligns better with D-1's "behavioural dependency". The choice changes Election from 32 to 36.
- **P-3:** authorise a **separate** commission for the declared expected-evidence update (13.3, 13.5, node/edge/fact evidence, the edge representation, a contract version identifier), subject to the V-3 gate.
- **P-4:** record the pipeline-C **`empty()` extraction defect** as a backlog item. Owner (EKS or KnowledgeOS) is for the Principal to decide; it is not fixed here.
- **P-5:** adopt the §K delivery rules as **input to EKS-86** (not as implementation).
- **P-6:** treat the `lcom4.jsonl` registry as **historical** (pre-contract values; no version field). No rewrite.

## N. Risks
| Risk | Mitigation |
|---|---|
| Agents read LCOM4 as a design verdict | observation-only framing; no threshold; graph evidence later |
| Stale or pre-contract values are delivered | contract version + commit on every value; compute at HEAD |
| A is treated as automatically authoritative | Decision 1; O-4 names the contract as canonical |
| The C defect class (keyword method names) goes unseen | P-4; a fixture should be added in the artifact update |
| Edge-set comparison misleads | pin the representation or compare partitions |

## O. Scope and integrity statement
- Nothing implemented. No collector, test, fixture, application code, database, hook, MCP/API, CLAUDE.md/A′, EKS-100, schema or package change.
- No push.
- The observer was not run. The tests were run read-only with the configuration bypassed. Python was run without bytecode writes.
- `git status` was unchanged across every run.
- **This proposal ratifies nothing.**

## Traceability
- EKS-101; D-S3-4; EKS-74; EKS-86; EKS-84; DEC-1 §11; S3 draft P-5.
- KOS-LCOM4-CONTRACT-001 (`docs/publicdigit/reviews/2026-08-16-KOS-LCOM4-CONTRACT-001-*`).
- KOS-CONTRACT-NEUTRALITY-001 (`docs/publicdigit/reviews/2026-08-18-KOS-CONTRACT-NEUTRALITY-001-*`, `…-2026-09-04-*`, `…-2026-09-28-*`); `.claude/runtime/workflow/KOS-CONTRACT-NEUTRALITY-001.json`.
- `docs/publicdigit/reviews/2026-08-18-future-architectural-direction-common-cohesion-engine.md`.
- `docs/knowledgeos/architecture/adapter/2026-09-27-KOS-PYTHON-OWD5-nested-closure-attribution.md`.
- `scripts/observations/examples/lcom4/expected.json`.
