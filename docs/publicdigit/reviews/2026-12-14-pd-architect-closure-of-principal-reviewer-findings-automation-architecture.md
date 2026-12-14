# PD-Architect: closure of the principal reviewer's findings on the engineering-governance automation architecture, and confirmation of AC-19b (PBDIGIT-455 plan Rev 3.3)

**Author:** PD-Architect (AST-024). **Date:** 2026-12-14. **Status:** report. It recommends; it decides, accepts and authorises nothing.

**Input:** the principal reviewer's review, verdict ACCEPT WITH FINDINGS (advisory). It is filed as received at `docs/publicdigit/governance/2026-12-14-principal-reviewer-review-of-automation-architecture-INPUT.md`.

**Requests:**
- the Principal: *"If you agree, follow the suggestions … If you dont agree, then write your disagreement first …"*;
- PDGE's two relays: findings 2, 3 and 5; confirmation of AC-19b (plan Rev 3.3 §13.4 (8)); the EKS observation.

**Plan, written first:** `docs/plans/20261214-1035-engineering-governance-automation-architecture-findings-closure-plan.md`.

**Test first:** the acceptance checks (Appendix A) failed on all 16 points before the edits, and pass after them. One check was tightened after the RED run, before any report text existed: it now cites plan Rev 3.3 and the EKS observation, which arrived in PDGE's second relay. The original document checks still pass against Rev 1.1, as a regression check.

**Subjects:**
- the DRAFT Rev 1.1 (`docs/publicdigit/governance/2026-12-14-engineering-governance-automation-architecture-DRAFT.md`); Rev 1.0 was sha256 `e2d85fa867c8…3a53`, `60a82eb66`, the hash pinned by RV-20261214-07 Amendment 1;
- the pointer;
- the PBDIGIT-455 plan **Rev 3.3** (`f790660f0`, sha256 `af626a826592…512b`).

---

## 1 · Disagreements (written first)

I agree with the review's verdict, with all of its accepted-in-principle points, and with findings 1, 2, 3 and 5 **in substance**. I differ on five points, all matters of fact or scope. None of them changes the architecture.

| # | The review says | My disagreement | Evidence |
|---|---|---|---|
| DB-1 | Finding 4: the commission needs an explicit scope; "do not silently enlarge" RV-20261214-07 | **Already done before this review arrived.** D-607 recorded the ruling, and **RV-20261214-07 Amendment 1** formally added question 19 with the DRAFT's fingerprint. **New consequence:** my Rev 1.1 changes that fingerprint, so the pinned hash `e2d85fa8…` is now stale. Re-pinning or a fresh scope is for PDGE and the Principal. | `e3d2c3dfc` (D-607, Amendment 1) |
| DB-2 | "it also refers to `60a82eb66` for the diagrams/document work" | The **diagrams** came in `92730a871`. `60a82eb66` added the ruling annotation and §5a (the reverse-test specification). Both commits are mine, and each contains only the files named in it. | `git show --stat 92730a871` (3 files); `git show --stat 60a82eb66` (1 file) |
| DB-3 | §5: the pointer's "path, contents and commit evidence" were not reported, so completion cannot be verified | They were reported: `docs/publicdigit/architecture/engineering-governance-automation-pointer.md`, `81a790196`. PDGE has since verified all five required statements. **One line had gone stale** (fixed; §2.3). | `81a790196`; PDGE's relay |
| DB-4 | the work "protects the business strategy: **Membership → Newsletter Release 1 → Forum**" | As a business goal, agreed. **But the business journey is not the delivery sequence:** delivery order comes only from the accepted roadmap (**D-351**) and the authorising decisions (D-605 (2)). Nothing in this architecture derives order from the journey. | D-351; D-605 (2) |
| DB-5 | Finding 3: "Render both diagrams" | Agreed as a **requirement**, but rendering proves only syntax and layout. **Meaning** is proved by checking every edge, which I did (§2.2). **I could not render:** installing the renderer was refused by this session's permission check, and I obtained none another way. Rendering therefore stays **open**. | §2.2 |

**Also noted:** the review's §7 headings ("To PDGE", "To PD-Architect") arrived **empty**. PDGE's relays served instead.

## 2 · Closure of the agreed findings

### 2.1 Finding 2: the Hexagonal boundary. **Closed in the DRAFT** (§3.2, Rev 1.1)
- The pure replay **does not import or call `RecordsRepository`**. It touches no filesystem, git, process or clock.
- An **application service** reads the records through the port and passes them in.
- Adapters implement the port.
- **Direction:** adapters → port ← application service → pure replay.
- A third Mermaid diagram shows this, with the two forbidden dependencies crossed out.
- §4 of the DRAFT now says Rev 1.0's "behind the port" was imprecise.
- **Not closed by wording alone:** no test yet pins the replay's purity. See condition **C-4** below.

### 2.2 Finding 3: the diagrams. **Edges checked and corrected; rendering open**
**Method.** A script (`edges.py`) parses the Mermaid source of the DRAFT and lists every edge as *from → (style; label) → to*. It is **not** a renderer. Every edge parsed (no unparsed line). Each edge was then read for direction and meaning.

**Diagram A, the dependency direction (new, §3.2), 6 edges:** all correct.
- implements; reads through; passes to; returns;
- two forbidden dependencies, both crossed out: replay ⇢ port; replay ⇢ adapters.

**Diagram B, the responsibility map (§3.2), 17 edges.** Four were corrected:

| Edge (Rev 1.0) | Problem | Rev 1.1 |
|---|---|---|
| PD-Architect ⇢ Backlog "designs" | contradicted **DA-7**: designs are not backlog content | PD-Architect → **Designs and reviews** (a new record node); Backlog ⇢ Designs "**cites**" |
| Principal → PDGE "decides" | could read as "decides about PDGE" | "**decision, to be recorded**" |
| Check → Apply (unlabelled) | could read as "the check triggers apply", which contradicts D-603 (2) | dotted, "**same rules, never triggers apply**" |
| Harness ⇢ Product "never reads" | ambiguous | "**never reads product code or database**" |

The remaining 12 edges are unchanged and correct:
- PDGE → register (records verbatim, with effect);
- PDGE → blocker records;
- Implementation Engineer → start records;
- five record sources → check;
- PDGE → apply (runs deliberately);
- apply → views;
- PD-Reviewer ⇢ records (verifies);
- product ⇢ harness (never depends on, crossed).

**Automation as decider:** no edge from the check or the apply step reaches a decision, the register, a start record or a blocker record. Decisions enter only through the Principal → PDGE edge.

**Diagram C, the flow (§3.6), 14 edges.** One was corrected and two added:
- **Corrected:** the STOP branch claimed the harness detects "judgement". A machine cannot, so the branch now reads "missing evidence, unsafe state, conflict".
- **Added:** "Reviewer → STOP: findings".
- **Added:** "STOP → step 3: the Principal decides". Every stop now returns to a human decision.
- The other 11 edges are the linear steps 1 → 12 and are correct.

**Product context map:** unchanged. This work makes no commit to `docs/publicdigit/architecture/context-map.md`.

**Open:** rendering, which is syntax and layout only. Any viewer that renders Mermaid (the Principal's viewer, GitHub, or an authorised renderer) closes it.

### 2.3 Finding 5: the pointer. **Closed**
The stale line ("not yet recorded in the decision register") now reads: recorded as **D-607**; DRAFT Rev 1.1; final acceptance with the Principal after review. All five required statements remain, including that `context-map.md` is unchanged.

## 3 · Finding 1: confirmation of AC-19b (plan Rev 3.3 §13.4, `f790660f0`)

**Question 1: does the scope satisfy the dependency rule (product → records tooling, never)?** **Yes, subject to C-1 to C-3.** Session A's specification answers all six of the reviewer's questions:

| Reviewer's question | Plan Rev 3.3 | PD-Architect |
|---|---|---|
| scan set | tracked files only; product source, config, bootstrap, both manifests, plus root entry points and build configs | **confirmed**; the root additions are confirmed below (C-1) |
| exclusions | stated with reasons: generated, third-party, tests, the tooling itself, documentation, `storage/` and `.env*` by policy | **confirmed**; name two more (C-1) |
| indirect references and include/require | Layer A (derived identifiers, so new tooling functions are covered automatically); Layer B (PHP tokens: includes and non-comment strings); Layer C (composer: autoload, files, scripts, providers); Layer D (npm: scripts, main, bin, exports) | **confirmed**; Layer B must name every string-token kind (C-2) |
| false positive control | comment tokens ignored; only the tooling's names refused, never the bare word; generic constants not derived; real and planted negative cases | **confirmed** |
| RED from a planted dependency | one planted fault per layer (PF-23, PF-25 … PF-28); PF-24 proves that widening the scan to the bare word fails; the base is a control, not RED | **confirmed** |
| an unrelated `.claude` reference permitted | the two real comment mentions plus a planted `.claude/sessions` comment pass; an `include` of any `.claude/` file is still refused | **confirmed**, and the last point is right: the product may depend on nothing under `.claude/` |
| honest claims | limits L-1 … L-5 stated; runtime evidence once, for exercised paths only | **confirmed**; this is the language the reviewer asked for ("not a word search claiming isolation"). Add L-6 (C-3) |

**Question 2: the proposed root additions.** **Confirmed, all eight:** `artisan`, `public/index.php`, `server.php`, `vite.config.js`, `webpack.config.js`, `webpack.mix.js`, `tailwind.config.js`, `tsconfig.json`.
- They are product runtime entry points or build inputs, as much as `composer.json` is.
- All eight exist today, and none mentions `.claude` (checked 2026-12-14).

**Conditions (recommendations to Session A; the plan stays Session A's):**
- **C-1, scope completeness:**
  - (a) a listed root file that is missing at test time is **reported and fails non-vacuity**, never skipped silently;
  - (b) add two named exclusions with reasons: **`.github/workflows/`** (CI is an *adapter around* the product and may legitimately invoke the tooling, as the responsibility map shows) and **`phpunit.xml`** (test configuration, like `tests/`).
- **C-2, Layer B token kinds:** name the string-token kinds checked. They are `T_CONSTANT_ENCAPSED_STRING` and `T_ENCAPSED_AND_WHITESPACE` (interpolated strings, heredoc and nowdoc). Otherwise a heredoc path would pass silently. Add one planted fault for it (a heredoc containing `.claude/scripts/…`).
- **C-3, front-end limit, as L-6:**
  - JS, TS and Vue files are covered by Layer A only (the tooling's paths and names). An import of a **non-tooling** `.claude/` file from front-end code is not refused, whereas PHP refuses it.
  - Either state this as L-6 or add an import check. **Recommendation: state it**, because the records tooling is PHP and shell, and the rule is about the records tooling.

**The Hexagonal boundary. Not yet satisfied, and not by AC-19b.** AC-19b is a **dependency** test between the product and the tooling. The plan rightly says the product's internal layering is Deptrac's job. But the **Hexagonal boundary inside the tooling** (finding 2) is a different rule, and no test in the plan pins it.
- **C-4:** add a purity check to slice **455-2** (where the replay is built):
  - the replay unit references no `RecordsRepository` and calls no filesystem, process, git or clock function (a token scan of the replay code);
  - its tests use plain values only;
  - **one planted fault:** a call to `RecordsRepository` inside the replay → RED;
  - also add one sentence to plan §7: "the replay does not import or call `RecordsRepository`; an application service reads through the port and passes the records in".
- *Recommendation:* make C-4 a criterion (for example, AC-19c), so the Hexagonal rule is tested and not only stated, as AC-19b does for the dependency rule.

**Confirmation verdict:** **dependency rule: CONFIRMED WITH CONDITIONS C-1 to C-3** (minor). **Hexagonal boundary: NOT YET; needs C-4.** This is PD-Architect's design confirmation, not a review verdict and not an acceptance.

## 4 · The EKS observation (composer autoload), PDGE's question: does it matter architecturally?

**Facts (verified 2026-12-14):**
- `composer.json` **`autoload`** (production, not `autoload-dev`) maps `EngineeringKnowledge\` → `scripts/lib/EngineeringKnowledge/`.
- **No product file** (`app/`, `routes/`, `config/`, `bootstrap/`, `database/`, `resources/`) references `EngineeringKnowledge`.
- 162 PHP files under `tests/` and `scripts/` do.

**Architectural view: yes, it matters, but mildly.** It is a **packaging coupling, not a runtime dependency.**
- The product's production build manifest declares an engineering-harness namespace. A production install therefore makes harness code loadable from the product.
- A product class could start using `EngineeringKnowledge\…` and nothing would fail.
- This sits against the responsibility map's rule that the harness is outside the product (§3.2, adopted by D-607 (1)), even though D-607 (2)'s **test** covers only the records tooling.
- Nothing is broken today.

**Options (the Principal decides, with the EKS lane's steward):**
- **A. Record it as a known, accepted exception.** No change. Risk: the coupling stays untested.
- **B. Move the mapping to `autoload-dev`.** Tests and dev scripts still load it; a production `--no-dev` install does not. Before doing this, confirm that no production-time process (deploy, scheduler, a product artisan command) runs EKS code; none of the product files references it.
- **C. Give the tooling its own composer project.** Strongest separation, at the most cost.

**Recommendation: B**, as its own work item in the EKS lane (not PBDIGIT-455, and not by me). If it is adopted, a later extension of the reverse test could refuse `EngineeringKnowledge` in product files the same way.

## 5 · Files, hashes and commits
Listed in the commit that carries this report, and sent to PDGE.

## 6 · Review requirement
- **Artefacts:** this report; the DRAFT Rev 1.1 (diff against `60a82eb66`); the pointer (diff against `81a790196`); the INPUT; plan Rev 3.3 §13.4; `composer.json` lines 42–48.
- **Challenge points:**
  1. Is each of DB-1 … DB-5 factually right?
  2. Is every diagram correction justified, and is any edge still misleading?
  3. Are C-1 … C-4 necessary and sufficient?
  4. Is the Hexagonal verdict ("not yet") correct?
  5. Is the EKS analysis right that no product file uses `EngineeringKnowledge`?
  6. Does Rev 1.1 change anything beyond what its revision note claims?
- **Route:** for PDGE and the Principal. Re-pinning Amendment 1 (DB-1) is theirs.

## Addendum (2026-12-14): rendering done
- **The Principal ran the install command** in this session.
- `@mermaid-js/mermaid-cli` **11.17.1**, installed in the scratch folder only, rendered all three diagrams with the local Chrome. **No errors** (exit 0 each).
- **Inspected:** the rendered arrows and crossed markers match §2.2's edge list one for one. The STOP → "the Principal decides" loop, the "findings" branch and the forbidden dependencies are all legible.
- **Cosmetic only:** in the map, two lines into "Check" pass behind the "Designs and reviews" box. Layout only; no edge is wrong.
- **Finding 3 is closed.**
- The images were not committed: the Mermaid source in the DRAFT is canonical, and any viewer renders it.

## Appendix A · The acceptance checks (written before the edits)
Usage: `python3 -I check_f.py <DRAFT> <pointer> <this report>`.

```python
"""Acceptance checks for closing the principal reviewer's findings (PD-Architect). Written BEFORE the edits."""
import sys
draft, pointer, report = sys.argv[1:4]
fails = []
def rd(p):
    try: return open(p).read()
    except FileNotFoundError: fails.append(f"missing: {p}"); return ""
d, p, r = rd(draft), rd(pointer), rd(report)
d_body = d.split("## Appendix A")[0]
def need(c, m):
    if not c: fails.append(m)
# F2: Hexagonal wording
need("does not import or call `RecordsRepository`" in d_body, "F2 replay independent of the port")
need("application service" in d_body, "F2 application service named")
need(d_body.count("```mermaid") >= 3, "F2 dependency diagram added")
need("Rev 1.1" in d_body, "DRAFT revision recorded")
# F3: rendering evidence
need("mermaid-cli" in d_body or "not rendered" in d_body, "F3 rendering evidence or honest non-rendering")
# F5: pointer
need("D-607" in p and "not yet recorded" not in p, "F5 pointer current")
need("context-map.md" in p, "F5 pointer still says the product map is unchanged")
# Report: disagreements first; F1 confirmation coverage
i_d, i_c = r.find("## 1 · Disagreements"), r.find("## 2 · Closure")
need(i_d != -1 and i_c != -1 and i_d < i_c, "report: disagreements precede closure")
for k in ["scan set", "exclusions", "indirect", "false positive", "RED", "negative", "Hexagonal"]:
    need(k in r, f"report F1 covers: {k}")
need("f790660f0" in r and "e2d85fa8" in r and "EngineeringKnowledge" in r, "report cites plan Rev 3.3, the pinned hash and the EKS observation")
need("## " in r and "Review requirement" in r, "report names its review requirement")
print("\n".join("FAIL: "+f for f in fails) if fails else "PASS: all checks"); sys.exit(1 if fails else 0)
```

### The edge lister used for finding 3 (not a renderer)

```python
"""List every Mermaid node and edge in a Markdown file, so each edge can be reviewed. Not a renderer."""
import re, sys
t = open(sys.argv[1]).read()
blocks = re.findall(r"```mermaid\n(.*?)```", t, re.S)
edge = re.compile(r'^\s*(\w+)\s*(-->|-\.->|-\.-x|--x|==>)?\s*(?:-\.\s*"?([^".]*?)"?\s*\.-x|-\.\s*([^.]+?)\s*\.->|\|"?([^|"]*)"?\|)?\s*(\w+)\s*$')
for i, b in enumerate(blocks, 1):
    nodes = dict(re.findall(r'(\w+)\["([^"]+)"\]', b))
    print(f"== diagram {i}: {len(nodes)} labelled nodes")
    for line in b.splitlines():
        s = line.strip()
        if not s or s.startswith(("flowchart","subgraph","end")) or '["' in s and not re.search(r"-->|\.->|\.-x", s): continue
        m = re.match(r'^(\w+)(?:\[".*?"\])?\s*(-->|-\.)\s*(?:\|"?(.*?)"?\|)?\s*(?:"?(.*?)"?\s*(\.->|\.-x))?\s*(\w+)(?:\[".*?"\])?$', s)
        if m:
            a, arr, lab1, lab2, arr2, b2 = m.groups()
            kind = {".-x":"dotted, crossed (forbidden)", ".->":"dotted"}.get(arr2, "solid")
            print(f"  {nodes.get(a,a)!s:55.55} --[{kind}; {lab1 or lab2 or ''}]--> {nodes.get(b2,b2)}")
        else:
            print(f"  UNPARSED: {s}")
```
