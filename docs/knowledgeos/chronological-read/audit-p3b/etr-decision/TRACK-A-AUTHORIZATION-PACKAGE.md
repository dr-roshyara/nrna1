# Decision package: early theory recovery from the corpus ("Track A")

> Prepared 2026-10-11 by the orchestrating session. **Decides and authorizes nothing.** No corpus content was read to prepare it: only governance, architecture and protocol documents. FACT = cited. INFERENCE = judgement. The canonical discovery behind it was a read-only agent run, reported in this session.

## 1. Question

Should agents be authorized to read corpus content **now**, through the existing discovery-population channel, to recover the theory the corpus states, as an early Phase-2 activity? The alternative is to wait for the S5 Reconstruction Package.

## 2. Verified state (FACT)

| Fact | Source |
|---|---|
| **No corpus-read path is open.** Every entry from G-LOG-0110 to 0117 lists "corpus reads" as not authorized. The protocol says builders and reviewers "read no corpus bytes … unless a human act authorizes it" | P3B-GOVERNANCE-LOG.md:1715-1718, 1729…1908; S-SERIES-OPERATING-PROTOCOL.md:226 |
| **Standing channel:** once the hold-out is sealed, exploratory reading happens "only through the discovery population". The hold-out stays invisible until the authorized unseal. It is enforced by the seal lists, the discovery-derived files and the `ContentResolver` seal check | GL:391 (G-LOG-0016) |
| Hold-out H-19: 26 components / 45 labels / 33 files (2.2 % of 2,020 S5-eligible labels), **SEALED**; S5c PROHIBITED | GL:388; repeated in every later State row |
| Agents' only corpus reader: `scripts/p3b_read_source.py` via `discovery_resolver()`, logged to READ-LOG | GL:431 (G-LOG-0019) |
| **The architecture already exists.** It is frozen v1.2 with two bounded contexts: Phase 1, *Historical Reconstruction & Evidence*, and Phase 2, *Theory Recovery, Construction & Validation* (2A/2B/2C; validation is 2C, not a third context) | KNOWLEDGEOS-RESEARCH-ARCHITECTURE.md:52-73, 113, 357-361 |
| **RA-13:** "Phase 2 does not require Phase 1 completion"; a blocked obligation blocks its thread, never the phase | ARCH:304 |
| **RA-15:** four epistemic statuses that are never collapsed: SOURCE-SUPPORTED · RECONSTRUCTION-VALID · THEORY-CONSISTENT · INDEPENDENTLY CORROBORATED; "repetition never raises maturity" | ARCH:306 |
| Theory-candidate registry and status path OBSERVED → … → CANONICAL (exits COUNTEREXAMPLE-FOUND, REJECTED, OPEN) | research/RESEARCH-LEDGER.md:43-56 |
| **Decision A** (does v1.2 govern the S-lane; A1–A7) is **HUMAN-UNDECIDED** | GL:1380; 20260925-S-SERIES-ARCHITECTURE-DECISION-PACKAGE.md:265-281 |
| S5 reconstructs **per-label layer-A records** (timelines, statuses, FOUND dimensions). It does not extract cross-label theory claims | P3b protocol v1.7:131-140, 1557-1570 |

## 3. What Track A would be (mapped, not new)

- **It is Phase 2A** (theory recovery) of the frozen v1.2 architecture, running early under RA-13. It introduces **no new bounded context and no new status vocabulary**: it uses RA-15 statuses and the RESEARCH-LEDGER registry.
- **It extracts cross-label theory claims** (layer B/C: concepts, definitions, relations, invariants, decisions, contradictions). It does not repeat S5's per-label layer-A reconstruction.
- **Output:** a versioned claim set with claim → source passage (source id, sha256, anchor) → formal-model traceability. Then 2C: formalisation, consistency and counterexample search (SAT/SMT, enumeration).

## 4. Decisions required (separate; each needs your act)

| # | Decision | Options |
|---|---|---|
| **T-1** | Decision A1 (prerequisite): does v1.2 govern the S-lane? | DEFER (then Track A has no governing architecture → **do not authorize T-2**) · A · B · C (as in the 2025-09-25 package) |
| **T-2** | Authorize agent corpus reads for Phase-2A early theory recovery | REJECT · AUTHORIZE, bounded as in §5 |
| **T-3** | Sequencing against pre-registration | (i) **P1–P3 frozen first, then Track A reads** · (ii) in parallel with a firewall · (iii) Track A first |

## 5. Bounds proposed for T-2 (if authorized)

1. **Discovery population only.** Every read goes through `p3b_read_source.py` / `discovery_resolver()` with the `ContentResolver` seal check and READ-LOG. **H-19 stays sealed**; any seal-check refusal is a stop.
2. **A corpus manifest first:** a reproducible list of authorized source ids with sha256, frozen and reviewed before any extraction.
3. **Read budget and scope:** a stated page and file budget per pass; the first pass is a bounded pilot (e.g. one theory thread), followed by a review before expansion.
4. **Provenance per claim:** id · source id + sha256 + anchor · faithful extract · claim type (observation / proposal / decision / definition / assumption / inference / contradiction) · chronology · RA-15 status · falsifier or the reason none exists.
5. **No source rewriting:** extraction is append-only; contradictions are kept, never resolved silently.
6. **Worker / independent reviewer** for every pass; the reviewer re-checks extracts against sources through the same reader.
7. **Isolation:** run outside PROD's `.git` (separate clone or non-repo directory); the S5 rehearsal environments are not touched.
8. **Not authorized by T-2:** the hold-out, S5 data, production state, any S5c action, or changes to frozen pre-registration.

## 6. Risks and consequences

| Risk | Why it matters | Mitigation |
|---|---|---|
| **Forking paths / contamination of pre-registration** (INFERENCE, highest) | Reading the corpus for theory content before P1–P3 are frozen could shape how H1–H5 are reworded: a researcher degree of freedom on the same material S5 will measure | T-3 (i): freeze P1–P3 **before** Track A reads |
| **Circularity** | The corpus already contains the theory's own vocabulary; "recovering" it can reproduce the authors' framing | Classify claim types; record competing formulations; corroboration needs independent evidence (RA-15 4th status) |
| Agent interpretation passed off as source | The confusion RA-15 exists to prevent | Faithful extracts + reviewer re-check through the reader |
| **Hold-out leakage** | H-19 must stay unseen until its predictions are persisted | Discovery resolver + seal check; stop on refusal |
| Duplicating S5 | S5 already reconstructs per-label records | Track A is layer B/C only |
| Effort competes with PublicDigit delivery and run-3 | CLAUDE.md names PublicDigit as primary | A bounded pilot first; expand only on reviewed value |

**If REJECTED:** theory recovery waits for the S5 Reconstruction Package (after G5). The theory then rests only on per-label reconstructions and the H1–H5 statistics.

## 7. Recommendation (INFERENCE)

1. **T-1:** decide Decision A before anything else. Track A should not run without a governing architecture.
2. **T-3 (i):** freeze P1–P3 first. P1 is reviewed; P2 is running; P3 is not yet started.
3. **T-2:** AUTHORIZE, bounded as in §5, **starting with a manifest plus a one-thread pilot**, then a review before any expansion.

This order gives the fastest route to the stated theory without compromising the confirmatory S5 test.

## 8. Exact text for an act (if you agree)

> "T-1: Decision A1 = <A/B/C>. T-3: (i) — Track A reads start only after the P1–P3 amendments are frozen. T-2: AUTHORIZED — agent corpus reads for Phase-2A early theory recovery (RA-13), discovery population only via `p3b_read_source.py`/`discovery_resolver()` with the seal check and READ-LOG; H-19 stays sealed; a frozen and reviewed manifest first; a one-thread pilot, then review before expansion; RA-15 statuses; outside PROD's `.git`. Does not authorize the hold-out, S5 data, S5c, production changes or pre-registration changes."
