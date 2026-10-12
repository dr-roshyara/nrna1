# Theory-track protocol: independent review record

> **Provenance.** The orchestrator condensed this record from one fresh-context, read-only reviewer subagent's two reports (2026-10-13). The reviewer read protocol and governance text only; no corpus, jsonl, ledger or seal file was opened and no script was run.
>
> Written under G-LOG-0138 (draft only). **It authorizes nothing.** O1 (G-LOG-0125) and OMQ-14 (G-LOG-0017) stay in force.
>
> Versions: v0 sha256 `c430993931c376fb00276d782db32df15faadd7cfa9cd3651e71ac97e7a49c07` (reviewed); v1 sha256 `07401d1ccb6b7750bed7b302f2a8ccdcc0eb8732b0c37e42984e06acb558ac57` (re-reviewed).

## Review of v0: PASS WITH REQUIRED CORRECTIONS (no fatal flaw)

The reviewer spot-checked about 45 citations and found all of them accurate.

Required corrections:
1. **O1 supersession.** O1's own act text (GL l.2010) covers this activity, so the act must replace or carve out O1.
2. **O3a controls.** O3a's §9E.1/§9E.2 controls were dropped silently.
3. **H-19 route vs firewall.** The H-19 route contradicted the firewall unless S5b may consume track records (option ii).
4. **Reading order.** The reading order depended on a reading result.
5. **Refutability.** Proposals were treated as refutable claims. The PRIMARY class must come from a frozen field.
6. **Pilot.** The pilot had no pre-registered decision rule, no blind matching procedure and no denominators.
7. **Reviewer reads.** These need a human act (OP l.226).
8. **D-ETR-4.** "Infeasible" is true only before S5a. Channel 2 is closed by session separation only. Overlap with hold-out terms must be handled.

Smaller items: the "reproduction" wording; G-LOG-0138's corroboration premise cannot be met; L2 size bounds; a check on the formalisation; the seal-filter wording; a miscount in §1.

**Ceiling, accepted as a limitation.** At best the track yields the authors' proposals, faithfully extracted and checked for internal coherence. It cannot reach RA-15 status D or SUPPORTED-IN-CORPUS. S5 reading the same sources gives reproduction, not independent corroboration.

## Re-review of v1: RESOLVED WITH NOTES

- All 8 corrections are resolved. Correction 7 is resolved only in part (note D).
- 12 new citations were checked and are correct. GL l.2010 is the O1 act text; the reviewer's own v0 report had cited l.2008, wrongly.

Open notes, to fix in v1.1 if the human chooses a track route. Per the reviewer, none blocks T-0; A and D must be fixed before T-5 and T-7:
- **A. Decision rule.** Under T-3(b) (no attack), the §8 decision rule cannot be applied. Rows 2 and 4 overlap and need a precedence rule.
- **B. `assertion_type`.** It gates refutability and is set by the worker. Suggested tie-break: if the replicates or the reviewer disagree, the claim is treated as DESCRIPTIVE/EMPIRICAL. This extends HUMAN #12.
- **C. Matching.** Its inputs are agent-assigned. Also report Jaccard without the `claim_form` condition.
- **D. Attack-stage reads.** These are unauthorized or undefined. Either restrict the attack to persisted records and already-logged pages, or name an attack reader in T-7.
- **E. HUMAN #11.** It is the T-7 act itself.
