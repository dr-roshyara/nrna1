# Registry Admission Request — PDGE runtime assets

> **⛔ SUPERSEDED IN PART — 2026-12-13.** The ARB removed `AST-020` and `AST-021`: **the registry holds no entry for these assets.** The analysis below remains valid as a record of what would be required, but **nothing is admitted and nothing is planned**. Re-submission requires A5 to be resolved first.

> ## ✅ READY FOR ARB DETERMINATION — 2026-12-13, revised
> **Supersedes the deferred draft of the same date.** The three defects that made it unsendable are resolved:
> **(a) the plan is approved** — *"approve Rev 10"*, the Principal, 2026-12-13 (departure from DR-1's review condition recorded in the plan header);
> **(b) the admission authority is established** — the Principal states they hold the ARB authority, and has stated it **covers all ARB matters**;
> **(c) the request is addressed to a named authority in a named capacity** — the Principal, **as ARB**, not as product authority.
>
> **Still open, and put to the ARB rather than pre-empted:** A4 (which ADR governs) and A5 (`trace.decision`). **No identifier has been borrowed.**
>
> **Known weakening, stated:** the ARB and the product authority are the same person. The registry process assumes an independent second check; here there is none. This is recorded, not treated as compliance.
>
> **A1 is withdrawn as a question** (Principal review, Finding 2): the written rule is explicit. The operative question is *how the ARB wishes the existing rule applied to these assets, and how the eight pre-existing unregistered assets are reconciled.*

---

## 1 · The Principal acts this rests on

| Act | Wording (verbatim) | Date | Scope |
|---|---|---|---|
| **Document acceptance (4 roles)** | *"confirm the four role documents"* | 2026-12-13 | four role documents as documents |
| **Document acceptance (index)** | *"accept the index as well"* | 2026-12-13 | `00_index.md` — Rule A, Rule B, the acts, the write boundary |
| **Plan Approval** | *"approve Rev 10"* | 2026-12-13 | the plan, permitting this admission step. **Not** implementation |
| **ARB authority** | *"I hold the ARB authority"* · *"the ARB authority covers all ARB matters"* | 2026-12-13 | admission and all ARB matters |

**Provenance for all four:** `PRINCIPAL INSTRUCTION — SOURCE IDENTIFIED IN CONVERSATION; REPOSITORY PROVENANCE LINK NOT ESTABLISHED.` No register entry exists (DR-9). Recorded under the proposed evidence standard, whose requirement 5 remains unsatisfiable — disclosed, not concealed.

**Capacity, kept distinct (DR-10):** Plan Approval was given as **product authority**; this request is addressed to the Principal as **ARB**. Same person, different acts, recorded separately.

## 2 · What is requested

Admission of **two** runtime assets at `adoption: planned`, so that they may be created **after** the entry is reviewed:

| # | Intended path | What it would be | Exists? |
|---|---|---|---|
| 1 | `.claude/agents/pdge.md` | a delegated capability: the PDGE role, read-only in Stage 1 | **no** |
| 2 | `.claude/skills/role-pdge/SKILL.md` | the user-invoked entry point (`/role-pdge`), modelled on `role-governance-engineer` | **no** |

**Not requested:** admission of anything for PD-Architect, PD-Reviewer or PD-Implementation-Engineer. Those roles have **accepted documents but no plans and no runtime designs**; a request for them would be premature and is deliberately not bundled.

**Not requested, and not implied:** role activation, implementation authority, a D-number, or any change to `developer_guide/`, `engineering/` or `.claude/CLAUDE.md`.

---

## 3 · The decisive question the authority must settle first

**Do `.claude/agents/**` and `.claude/skills/**` fall within the binding registry-first rule?**

| Evidence | Content |
|---|---|
| `developer_guide/ai_platform/01_registry_first_workflow.md:5` | "the workflow every contributor (human or AI) must follow to add, change, or retire **any `.claude` artifact**" |
| `:16` | "**A `.claude` file that has no registry entry should not exist.**" |
| `00_ai_engineering_architecture.md:79` | never "**start by creating agents**"; never "**add runtime assets without registry entries**" |
| `.claude/platform/registry.yaml` | `AST-001` is `.claude/settings.json` — configuration **is** an asset in practice |
| **But** | **3 `.claude/agents/*.md` files and 5 `.claude/skills/role-*/SKILL.md` files exist unregistered**, all bound to KnowledgeOS or EKS |

**The estate's practice and its written rule disagree.** This session cannot resolve that; it is the authority's ruling. **If agent and skill files are not assets, this request has no subject and should be refused** — and the three existing unregistered agents and five skills become an unexplained gap that the authority should address separately.

---

## 4 · Five-question trace — candidates with evidence, **not assignments**

The registry requires `trace: capability · context · principle · decision · adr`. **None of these is decided here.** Each is offered with the evidence behind it, so the authority can accept, amend or reject.

| Question | Candidate | Evidence | Confidence |
|---|---|---|---|
| **Capability** | **CAP-05** *Implementation Planning & Progress Derivation* and **CAP-06** *Discipline Gating & Tripwires* | `Phase-02.5-Certification-Plan.md:42,43` — both realized by `CMP-004 workflow_engine`, `status: adopted` | **moderate** — the capabilities exist and are adopted; whether PDGE *realizes* them is the authority's judgement |
| **Bounded context** | `implementation-guidance` | `CMP-004`'s declared context (`registry.yaml:67-73`) | **high** — and note: **PDGE has no PublicDigit domain bounded context**; it is an engineering operating-model responsibility (six-role adoption §2: *role ≠ bounded context*) |
| **Architecture principle** | **AIP-12** *Decision Traceability* — ADR → Capability → Rule → Implementation, never Decision → Implementation | `Phase-02.5:73` | **moderate** |
| **Platform decision** | The six-role model adoption (**2026-08-19**) as the adopted operating model, plus the Principal's document acceptance (2026-12-13) | six-role adoption record §2; §1 of this request | **low** — the registry field expects a decision id; **no suitable id exists for this lane** (no D-number permitted) |
| **ADR** | **ADR-AIP-01** (Baseline v1.0, Accepted), by precedent: `AST-001` traces to it | `registry.yaml:115-130` | **moderate** — **whether a new ADR is required is a genuine open question** (AIP-12 demands ADR → Capability → Rule → Implementation) |

**The weak link, stated plainly: the platform-decision field has no adequate identifier.** The PublicDigit decision register is forbidden to this work by DR-9, and the estate's platform decisions (`PD-nn`) were not written for this lane. **The authority may need to admit the asset under a new or borrowed identifier, or to require a decision record first — and that is exactly the kind of ruling this request exists to obtain rather than to pre-empt.**

---

## 5 · What the authority is asked to decide

| # | Decision | Blocking? |
|---|---|---|
| ~~A1~~ | ~~Do agents and skills fall within the registry-first rule?~~ | **WITHDRAWN** — the written rule is explicit (`01_registry_first_workflow.md:5,16`). Replaced by: *how should the rule be applied to these assets, and how are the eight pre-existing unregistered assets reconciled?* |
| **A2** | Is `CMP-004` the right component, or a new one? | Yes |
| **A3** | `CAP-05`/`CAP-06` — does PDGE realize them, and does that conflict with `CAP-11`/`CMP-006` being **deferred**? | Yes |
| **A4** | ~~Which ADR governs?~~ | **RULED 2026-12-13 — the ARB: *"Rule A4: ADR-AIP-01 governs; add the entry"*.** Applied: `adr: ADR-AIP-01` on both entries. |
| **A5** | Which identifier fills `trace.decision`? | **STILL OPEN.** Both entries carry `decision: "UNSET — AWAITING ARB DETERMINATION (A5)"`. **No identifier was borrowed.** |
| **A6** | May the entry be created by this session acting under authority, or must the authority itself write it? DR-4 excludes `.claude/platform/registry.yaml` from the PublicDigit commission. | Yes |

---

## 6 · Evidence supplied with this request

| Item | Where |
|---|---|
| The four accepted role documents and their boundaries | `docs/publicdigit/roles/` (5 files) |
| The PDGE plan, Rev 10 (not approved) | `docs/plans/20261212-2125-…-role-plan.md` |
| Rule A, Rule B, the six acts, the write boundary | `00_index.md`; plan §2 |
| The read-only constraint and its honest limits (no per-agent enforcement; `Bash` is a residual write path) | `pdge.md` §5; plan §8.1.1 |
| Four independent review reports and the correction record | `docs/publicdigit/reviews/2026-12-12-*` |
| The provenance limitation | §1 above; `2026-12-13-authority-reconciliation.md` |

**No test evidence is supplied, because no test exists.** The 24 document-contract properties are **specifications**; they cannot be RED until the artefacts exist (plan §8.0). **The authority should not infer that the properties have been executed.**

---

## 7 · What happens if admission is granted

1. The entry is created at `adoption: planned` and **reviewed** — admission is not adoption.
2. Only then may the two files be written, by whoever the authority authorises (A6).
3. The contract properties are then written and made RED-by-absence.
4. **Activation remains a separate Principal act** (Rule B), recording scope and date.
5. Until activation, **the role must not be operated.**

## 7A · What was done on the ARB's instruction (2026-12-13)

**Ruling:** *"Rule A4: ADR-AIP-01 governs; add the entry"*.

**Added to `.claude/platform/registry.yaml`:** two entries, **`AST-020`** (`.claude/agents/pdge.md`) and **`AST-021`** (`.claude/skills/role-pdge/SKILL.md`), both `adoption: planned` and `governance_tier: 2`, with `adr: ADR-AIP-01`.

**What is ruled and what is not, recorded in the entries themselves:**

| Field | Value | Status |
|---|---|---|
| `adr` | `ADR-AIP-01` | **ruled by the ARB** |
| `component` | `CMP-004 workflow_engine` | **PROPOSED** — A2 not separately ruled |
| `capability` | `CAP-06 Discipline Gating & Tripwires` | **PROPOSED** — A3 not separately ruled |
| `context` | `implementation-guidance` | taken from `CMP-004`'s declared context |
| `principle` | `AIP-12` | derived from the registry's own requirement |
| `decision` | **`UNSET — AWAITING ARB DETERMINATION (A5)`** | **open, and deliberately not filled** |

**Admission is not adoption, and neither is activation.** `adoption: planned`, and the files **do not exist**. The registry-first sequence now requires this entry to be **reviewed and approved before either file may be created**.

**The A3 dependency question is carried in the entry, not hidden:** `CAP-11` *Adversarial Review Support* is realized by `CMP-006 review_engine`, which is **deferred**. PDGE is advisory and does not automate review, so it does not realize `CAP-11` and the deferral is not reversed.

## 8 · What this request is not

- Not an admission, and not a claim that the assets exist.
- Not a request for activation or implementation.
- Not a claim of independent verification: **every hash and every check in this work was generated by the session that wrote the files.**
- Not a decision about Roles 2, 3 or 4.
