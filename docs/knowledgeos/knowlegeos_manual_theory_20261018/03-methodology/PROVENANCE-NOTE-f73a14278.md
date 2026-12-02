# Provenance note: commit f73a14278 carries three files of this lane

| Field | Value |
|---|---|
| Prepared | the Governance Engineer, 2026-12-02 (decision 4 at the S0622–S0647 gate, addendum 2026-12-02T13:01:12Z) |
| Reported by | the Professor, in its gate report (HANDOVER-S0648 period) |
| Action | this note only: **no history rewrite**. The Principal communicates with the other session's owner |

## The commit [V]

- `f73a14278`, 2026-12-02T11:19:45Z, subject beginning "docs(organisation): S-5 Step 4 slice 4.2 AUTHORISED (D-476), test-first — …" (PublicDigit story PBDIGIT-433).
- Among its files, three belong to this lane, window C183 (S0644):
  - `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C183-S0644/SHA256-STEP1-W1.txt`
  - `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C183-S0644/STAGE-EVENTS.tsv`
  - `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/review/C183-S0644/STEP1-INVENTORY-W1.md`

## Correct provenance

The three files are records of the KnowledgeOS manual-theory lane: window C183's step-1 inventory, its hash, and its stage events, written by the Professor's session for S0622–S0647. The story ID in the commit subject **does not represent** their cause or their ownership; PBDIGIT-433 did not produce them. For this lane, their provenance is the window C183 record, and their content is as committed.

## Mechanism

**A hypothesis, not established:** another session's `git add` or commit swept in files that were untracked at that moment, through the shared working tree and index (compare OBS-S41-IDX in the PublicDigit records). Not verified: the other session's commands were not inspected.

## What follows

- No history rewrite, no revert: the commit is shared history and not this lane's to change.
- Anyone tracing C183's records by commit should read this note.
