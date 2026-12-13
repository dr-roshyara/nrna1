# ROLE ACTIVATION ACT — PD-Implementation-Engineer

**Status: ISSUED.** The recorded human act Rule B requires. **This is the last role of the four.**

---

## 1 · The act

| Requirement | Record |
|---|---|
| **Issuer** | **the Principal**, as product authority |
| **Exact wording (verbatim)** | ***"activate PD-Implementation-Engineer"*** |
| **Date** | **2026-12-13** |
| **Role** | **PD-Implementation-Engineer — Full-stack Developer** (Role 4 of four) |
| **Scope** | **the role may operate** — implementing specified, authorised slices. ⚠ **It authorises no slice** (see §3) |
| **Source** | `PRINCIPAL INSTRUCTION — SOURCE IDENTIFIED IN CONVERSATION; REPOSITORY PROVENANCE LINK NOT ESTABLISHED` |

---

## 2 · Preconditions

| Rule B step | Condition | Evidence |
|---|---|---|
| 1 | Mandate reviewed and accepted | `docs/publicdigit/roles/pd-implementation-engineer.md` — ACCEPTED AS A DOCUMENT, 2026-12-13 |
| 2 | Registry and architecture approvals | `AST-025` — entry approved; `CMP-004` / `CAP-05` / `ADR-AIP-01`, with the trace weakness recorded |
| 3 | Runtime asset created | `.claude/skills/role-pd-implementation/SKILL.md` — installed |
| 4 | Contract tests pass | `tests/Architecture/PdImplementationContractTest.php` — I1–I9, **9 tests, 40 assertions, OK** |
| 5 | **The Principal issues the act** | **this document** |
| 6 | Recorded | **this document** |

**State advance, same act:** `AST-025` `adoption: planned` → **`verify`**; **adoption not claimed**.

---

## 3 · Scope — and the distinction this act exists to preserve

**The role may operate.** It may implement what has been **specified and authorised**.

> ⚠ **This act authorises no work.** It creates no Build Authorisation and names no slice. **Every slice needs its own Build Authorisation**, naming the scope.

**Three different things, and only the third permits code:**

| | What it is | Enough to code? |
|---|---|---|
| An approved plan | what the work is intended to be | **No** |
| A GO for a slice | the Principal has said to do it | **No** |
| **A Build Authorisation naming the slice** | the specific permission, with its scope | **Yes** — and only within it |

**This is the role where that distinction has consequences in `app/`.** For the other three the confusion produces a bad document; here it produces unauthorised code.

---

## 4 · What this act authorises — and does not

**Authorised:** operating as the implementation role within an authorised slice; running the test suite; producing evidence; raising design questions.

**Not authorised:**
- **any slice** — no Build Authorisation exists;
- inventing business rules, or resolving an ambiguity by choosing;
- changing the accepted design;
- expanding scope beyond an authorised slice;
- rewriting a test to make it pass;
- touching another product;
- reviewing or accepting its own work;
- routing around a denied command.

**And no structural guarantee attaches to this role** — not read-only, not scope-bounded, not design-conforming. **Every boundary it keeps is kept by instruction and by review**; the controls are the plan, the Build Authorisation, the accepted design, the RB-17 review and the suite.

---

## 5 · The four-role set is now complete

| Role | Operative | Scope |
|---|---|---|
| **PDGE** | ✅ | Stages 1–2 |
| **PD-Reviewer** | ✅ | Stage 1, reliance permitted under RB-17 |
| **PD-Architect** | ✅ | analysis, specification and design |
| **PD-Implementation-Engineer** | ✅ | operating; **no slice authorised** |

**No governance role remains unbuilt or unactivated.** What remains is not more governance — it is **MEM-07**, then a **Build Authorisation** for the first slice.

---

## 6 · Limits and provenance

1. **Conversation-borne**; no repository record links the instruction to this document — RB-26 unchanged.
2. **The ARB and the product authority are the same person.**
3. **Revocable** by a later recorded Principal act naming the role and the date.
4. **It does not extend** any other role's activation.
