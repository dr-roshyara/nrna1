# Review of the adviser's References convention and sample final document (2026-11-28)

| Field | Value |
|---|---|
| Authored by | Claude Code, as Senior DDD Architect, 2026-11-28 |
| Approved by the Principal | The convention is adopted. The Principal (verbatim): "I accept the recommendations written in the document". The document is ChatGPT's proposal: "every final KnowledgeOS extraction document ends with a dedicated `References` section listing the exact filenames", the per-type table, and the format rules. **This review itself is Proposed** |
| Status | Proposed |

## 1. Adopted [D], and applied

1. **Every Markdown document in the workspace ends with `## References`.** Its sub-groups are primary sources, related documents and workspace records. The contents depend on the document type, per the adviser's table.
2. **The format rules:**
   - filenames at the end;
   - record IDs together with filenames;
   - exact filenames rather than folder paths;
   - primary sources kept apart from related records, and source material from derived records;
   - **never cite a document that was not examined**;
   - no duplicate index or corpus bibliography;
   - the document must be navigable and auditable on its own.
3. **The body structure of the sample is the target shape for new reading analyses** (RA002 onward): metadata, purpose, source reconstruction, cross-source analysis, problem, propositions, open questions, critical assessment, recommendations, conclusion, references. It sits alongside the core of five (`READING_PROTOCOL.md` §3), which it contains.

## 2. Disagreements and corrections (written first; applied where noted)

**R1. The sample's references to the diagrams are wrong.**
- The sample lists them as "PlantUML diagram supplied inline by Principal".
- [V] They are corpus files on the allowed list: S0083–S0086 under `docs/knowledgeos/architecture/` (RA001 §0.3).
- The adviser's own rules prefer exact filenames and allow the inline form only "if a source … has no filename".
- **Applied:** references to corpus files give the **source ID, the repository path and the sha256 prefix**. The fingerprint matters because corpus files drift; three have changed on disk since the list was made (S0386, S0389, S2444).

**R2. The sample is a format, not a replacement for RA001.**
- The adviser calls it "a sample of the documentation format". [V] Taken as content, it would contradict decided points:
  - its metadata says "Proposed / Not approved", but RA001 is **Confirmed as a pilot record** (RA001 §J.2);
  - it names ChatGPT as the only author and drops Claude Code's documentation and verification;
  - it renumbers F1–F7 as Q01–Q09, which gives the same questions two ID schemes and breaks the stable-ID rule;
  - it drops the line references, the verification section (§I), the hypotheses H-F1a to H-F7 and the withdrawn mappings;
  - it adds one interpretation not in the source: §3.4's "independently of a specific downstream contract".
- **Applied:** RA001 is **not rewritten** (RA001 §J.2, item 4). It gets the References section, and the new format applies from RA002.

**R3. "Exact filenames" breaks with the current folder convention.**
- [V] Records were planned as `RA001_short-title/reading_analysis.md`, so every record's file would be called `reading_analysis.md`. A filename would then identify nothing.
- **Applied:** every record file has a **unique name that starts with its ID**, as in the adviser's sample: `<ID>-<slug>.md`.
  - RA001 is renamed to `02_reading_analyses/RA001-knowledgeos-architecture-reconstruction-and-critical-analysis.md`. The adviser's proposed name is used, without its content.
  - A folder is used only when a record has companion files.
  - The README ID table is updated.

**R4. Scope of "every document".**
- Machine files have no Markdown section: `CORPUS-ALLOWED.tsv`, future `.jsonl` ledgers, generated `batches/` packs.
- **Applied:** the rule covers **Markdown documents**. Machine files are referenced *from* documents.
- Existing documents get their References section **when they are next created or updated**, which is the adviser's own scope ("creates or updates"). There is no mass retrofit.

**R5. "Examined" needs an examiner.**
- In this workspace, ChatGPT reads some sources and Claude Code verifies others.
- **Applied:** a reference to a source carries **who examined it** when that differs from the document's author. For example, "S0066 · … · cited by ChatGPT; L1, L5, L49, L105 and L114 checked by Claude Code".

## 3. How this serves the extraction

- **References are the document-level provenance** that the final reconstruction (design §D1.4) depends on. Any claim can be followed back to a fingerprinted file without the workspace index.
- **Mechanical check (proposed, for `verify_batch.py`, design §B4):** every corpus path in a References section exists on `CORPUS-ALLOWED.tsv`, and its sha256 prefix matches the disk; every workspace record cited exists. It reports and never repairs.

## References

### Workspace records
- `00_workspace_management/DESIGN-CORPUS-THEORY-AND-ARCHITECTURE-EXTRACTION-20261128.md` (§B4, §D1.4)
- `02_reading_analyses/RA001-knowledgeos-architecture-reconstruction-and-critical-analysis.md` (RA001; §0.3, §J.2)
- `READING_PROTOCOL.md` (§3, §6, §7) · `README.md` (IDs; documents and references)

### Primary sources
- None examined for this review. It assesses the adviser's convention; the corpus facts it cites are those already verified in RA001.
