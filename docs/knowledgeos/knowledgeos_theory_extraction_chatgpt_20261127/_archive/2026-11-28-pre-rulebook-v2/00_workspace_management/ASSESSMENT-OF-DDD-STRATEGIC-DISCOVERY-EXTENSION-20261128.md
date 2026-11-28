# Assessment of the adviser's "Strategic DDD Discovery" extension (2026-11-28)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's assessment.** The adviser's text (ChatGPT; advisory) was pasted by the Principal with the words **"udpate the proposal first"**. That instruction authorises updating the workspace proposal. **It does not adopt the adviser's text.** Under the working agreement on pasted adviser output, the GE applies the parts it agrees with and writes its disagreements first |
| Input | The adviser's extension: a new `08_ddd_strategic_discovery/` area, renumbered `09_reference_material/` and `10_archived/`, a revised roles table, and a revised setup task. **Not saved.** Its diagram arrived as unreadable style code, so §1 rests on its prose |
| Companions | `ASSESSMENT-OF-ASSISTED-INTELLECTUAL-READING-VERIFICATION-20261128.md` (**AIR**) and `ASSESSMENT-OF-DIVISION-OF-RESPONSIBILITIES-20261128.md` (**DOR**), both in this folder |
| Labels | **[V]** checked in the records · **[I]** interpretation · **[P]** proposal · **[U]** unknown |

## 0. Verdict

**[I] I agree with the extension's central rule:** a theoretical idea from a book never becomes a domain model, bounded context, ubiquitous language or architecture decision by itself. Discovery is evidence-driven and specific to its domain. I apply the extension.

**I disagree on three points (§2).** All are about **authority and duplication**: this repository already governs strategic DDD for its own products.

## 1. What I agree with (applied)

| # | Adviser point | Applied as |
|---|---|---|
| A1 | Reading, theory development and strategic discovery are three activities with three questions | README, "Activities" |
| A2 | The intellectual material informs discovery, but theoretical relevance is not business evidence | README discovery boundary, rule 1 |
| A3 | Findings distinguish evidence, observation, interpretation, hypothesis, validated finding and unresolved question | README discovery boundary, rule 2 |
| A4 | Four kinds of traceability: source influence, analytical application, discovery hypothesis, validated finding | README discovery boundary, rule 3 |
| A5 | The relationship is iterative, not a pipeline: discovery can send work back to theory or reading | README, "How the activities relate" |
| A6 | Discovery cases hold only the documents a case needs; the suggested list is not a template to fill | README discovery section |
| A7 | Renumbering: `08_ddd_strategic_discovery/`, `09_reference_material/`, `10_archived/` | README layout. Nothing needed moving: no folder from 01 to 10 exists yet |

## 2. Where I disagree

**D1. A discovery case about a product governed in this repository must not become a second home for that product's strategic model.**
- [V] PublicDigit already governs strategic DDD in its own records:
  - its Operating Loop, Phase 2 "Strategic DDD" and Phase 3 "Canonical Discovery" (`.claude/CLAUDE.md`);
  - its ADRs and decision log;
  - the EKS context-map work (for example `docs/eks/architecture/brainstorming/20261128-1500-pks-context-map-correction-proposal.md`);
  - ES-005.4, "Never a Copy": "One rule → one home; everything else points" (`engineering/governance/ES-005-Repository.md`).
- [I] The adviser's boundary ("must not modify existing governed product repositories") prevents *editing*. It does not prevent *duplication*: a `CASE…` folder here holding a competing bounded-context map or core-domain classification for PublicDigit or KnowledgeOS.
- [P] **Rule:**
  - a case whose domain is governed in this repository **points to** that domain's governed records for anything already decided;
  - it holds only **new** hypotheses and findings;
  - those are proposed to the governed home, as AIR D2 does for the lane's book;
  - nothing in a case overrides or restates a governed decision.

**D2. "Validated finding" needs a named validator, and it is not an accepted architecture decision.**
- [V] The adviser defines a validated finding as "accepted under the discovery process", but names no one who accepts.
- [P] **Rule:**
  - a finding is **Validated** only when it cites its evidence and the Principal's acceptance is recorded in their own words (DOR D2; protocol §6);
  - for a domain governed elsewhere, a validated finding here is **still only a proposal** to that domain's governance: an ADR, the decision log, or the ARB.
- [V] Nothing here is an architecture decision. The adviser says the same ("must not automatically produce accepted architectural decisions").

**D3. `discovery_methodology/` must not grow into a second DDD methodology.**
- [V] The repository already has:
  - `engineering/knowledge/methodology/DDD_Tactical_Governance_Principles.md` (ADOPTED);
  - `docs/architecture/governance/DDD_PRINCIPLES.md`;
  - the frozen Operating Loop.
- [V] The methodology freeze (`.claude/CLAUDE.md`, 2026-08-01) bars new methodology proposals. Whether it applies to this personal workspace is already open for the Principal (AIR §3 Q1).
- [P] **Rule:** `discovery_methodology/` holds **working notes on how this workspace runs discovery**, citing existing methods. It holds no competing principle or standard. If a method developed here proves itself, it is proposed to its governed home, and only once there is evidence (ES-006.1: never promote from a single occurrence).

**Structural points (same reasoning as before; see `workspace_status.md`):**
- **One home per thing.** The adviser puts "domain classification" both inside each case (`domain_classification.md`) and in `strategic_artifacts/`. Here:
  - a case holds its own drafts;
  - `strategic_artifacts/` holds only artifacts the Principal has accepted, linked back to their case by ID;
  - `discovery_synthesis/` holds only what spans more than one case.
- **Folders are created on first use,** including `08_ddd_strategic_discovery/README.md`. Its boundary rules are in the main README until the folder is first needed.
- **IDs:** `DS001` (discovery session), `CASE001` (discovery case), `SA001` (strategic artifact), `TR001` (traceability record). None of them collides with the lane's IDs or with this workspace's other IDs.

## 3. Open for the Principal (new)

1. **Domain evidence and outside services.** The roles table makes ChatGPT the "discovery partner and analyst". If a case uses PublicDigit material (code, documents, organisation or member data), what may be given to ChatGPT? Personal data of members or voters must never go out. The rest is the Principal's decision.
2. **Which domains first?** Products governed here (PublicDigit, KnowledgeOS), or outside domains? D1 applies to the first kind.

## 4. Copy-ready, if the Principal adopts it

> "The workspace adds strategic DDD discovery as its own activity. Theory informs discovery but is never business evidence. A case about a domain governed in this repository points to that domain's records, holds only new hypotheses and findings, and proposes them there; nothing here is an architecture decision. A finding is Validated only with its evidence and my acceptance in my own words. `discovery_methodology/` holds working notes citing existing methods, never a competing methodology."
