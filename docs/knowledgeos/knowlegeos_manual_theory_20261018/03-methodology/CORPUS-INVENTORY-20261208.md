# Corpus inventory (2026-12-08)

*Governance Engineer (nrna1-ba), written at the Principal's instruction recorded at 2026-12-08T21:24:27Z (§3). Mechanical and read-only. Every figure in code is printed by `03-methodology/checks/corpus_inventory.py`, and `--check` compares this report with a fresh run. Labels: [V] computed from the files; [I] the GE's reading. No source was opened, the reading commitment is unchanged, and no count from one index is added to a count from another.*

## 1. The lists, and what each is for [V]

| List | Purpose | Rows | Distinct |
|---|---|---|---|
| `02-FILES.jsonl` | **The index.** It sets the reading order and the S-IDs; `close_source.py` loads it | `index rows = 2779` | `index distinct S-IDs = 2779`, from `index first = S0001` to `index last = S2926` (the IDs have gaps) |
| `knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` | **The allowed list.** Only listed files are read; `close_source.py` loads it | `allowed rows = 2734` | `allowed distinct paths = 2734`, `allowed distinct S-IDs = 2734` |
| `knowledgeos_theory_extraction_chatgpt_20261127/batches/CORPUS-ALLOWED.tsv` | a copy of the allowed list | — | byte-identical: `allowed second copy identical = 1` |
| `EXCLUDED-CORPUS.tsv` | the Principal's exclusions (2026-12-02); `close_source.py` subtracts them from the allowed list | `excluded rows = 368` | `excluded distinct = 368`, all of them on the allowed list: `excluded also allowed = 368` |
| `INCLUDED-CORPUS.tsv` | **a record only.** It lists the F-series files under their F-numbers and changes no tool (addendum 2026-12-02T16:11:00Z) | `included rows = 516` | `included distinct F-IDs = 516`: `included S-series sources = 480`, `included identical copies = 36`; of the sources, `included S-IDs in governing set = 472` |
| `tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv` | the read log | `read-log rows = 908` | `read-log distinct S-IDs = 758`; `read-log S-IDs not in index = 3` |

**How the lists relate:**
- The index and the allowed list overlap but differ: `allowed paths not in index = 13` and `index paths not allowed = 58`.
- Index status: `index status CONTENT = 2767`, `index status FIREWALL-LIMITED = 12`.
- On the allowed list, `allowed disk not match = 2` (the disk bytes differ from the listed hash; `close_source.py` refuses these without a ruling).

## 2. The governing set [V]

The full-coverage rule applies to the files that `close_source.py` will open: **the allowed list minus the excluded list, taken in index order.**

- That is `governing set (allowed minus excluded, in index) = 2353` sources.
- Read in full: `governing read full = 706`.
- Read only at another depth (scan, skim, topic): `governing read other depth only = 48`.

The reading position is S0786, the last source of the held window; S0787 is closed.

| | Sources | Read in full | Not read in full |
|---|---|---|---|
| up to S0786 | `governing up to S0786 = 713` | 706 | `governing up to S0786 not read full = 7` |
| after S0786 | `governing after S0786 = 1640` | `governing after S0786 read full (out of order) = 0` | `governing after S0786 remaining = 1640` |

**The seven up to S0786 not read in full** are logged as "skim": S0123, S0125, S0147 (a .png), S0149, S0536 (a .gitkeep), S0639 (.remaining.txt) and S0640 (.corpus-cutoff…txt). Whether a skim satisfied the rule for each is a matter for its own record; this inventory does not decide it.

## 2a. Reconciliation of the 13 (2026-12-08T21:38:28Z) [V]

The Principal's reviewer pointed out that 2,734 − 368 = 2,366, not 2,353. Compared as sets of S-IDs:
- All 368 exclusions are on the allowed list and in the index: `excluded S-IDs on allowed list = 368`, `excluded S-IDs in index = 368`.
- Every allowed S-ID is in the index: `allowed S-IDs in index = 2734`.
- But `allowed S-IDs with another index path = 13`: `allowed S-IDs with another index path, list = S2870 S2888 S2889 S2890 S2891 S2892 S2893 S2894 S2895 S2896 S2897 S2920 S2921`. For each of them the index names an old file name that no longer exists (`allowed renamed: index path exists on disk = 0`), while the allowed list names the current file (`allowed renamed: allowed path exists on disk = 13`).

**Which count is which:**
- By S-ID, the rule's set is `rule set by S-ID (allowed minus excluded) = 2366`, with `rule set by S-ID, read full = 706` and `rule set by S-ID after S0786 = 1653` remaining.
- 2,353 is what the **tools** would open. `close_source.py` matches the index path against the allowed list, so it would treat these 13 renamed files as not allowed and skip them in order.

**The 2,366 governs the rule; 2,353 was a tool-level count [I].** This finding is operational and not urgent: the 13 lie at S2870–S2921, far beyond the reading position. Changing the tool or the index is not authorised here; it is recorded as an open item for the Principal.

**The seven skims, individually** [V from the read log; status as required: **unresolved against full coverage**] (`skim-only up to S0786, list = S0123 S0125 S0147 S0149 S0536 S0639 S0640`):

| S-ID | Lines | Logged | What the log says |
|---|---|---|---|
| S0123 | 49 | 2026-10-23, 14 s, window C23 | "repeats §8.13 C5 … and S0122's …" |
| S0125 | 74 | 2026-10-23, 13 s, window C23 | "registers S0122's Flag-O resolution … content already in §8.16 C4" |
| S0147 | 184 | 2026-10-23, 19 s, window C28 | "PNG role diagram; restates known roles" |
| S0149 | 822 | 2026-10-23, 35 s, window C28 | "DDD v3 proposal; all distinctions in the book" |
| S0536 | 0 | 2026-11-30, 2 s | "an empty placeholder file (0 bytes); no content" |
| S0639 | 144 | 2026-12-02, 10 s, window C180 | no note |
| S0640 | 158 | 2026-12-02, 13 s, window C180 | no note |

None of the seven has a ruling in the decision record that a skim satisfies full coverage (searched by S-ID: no hit). Until one is shown, none is counted as read in full.

[I] S0536 has no content to read. S0149, 822 lines logged in 35 seconds, is the clearest candidate for a full re-read.

## 3. The figures discussed earlier [I]

- **"About 2,700" matches the index (2,779) and the allowed list (2,734).** My revised proposal said the lane's records do not confirm it. That was wrong: I had counted only `INCLUDED-CORPUS.tsv`, which is the F-series record, not the corpus. Earlier lane records already cite 2,734 allowed sources (`MILESTONE-NOTE-20261128.md`).
- **"Another 1,500" appears in no lane list as a separate collection.** The closest figure is the **1,640 governing sources still to read after S0786**. Whether that is what was meant is the Principal's to say. If the 1,500 is a different, new collection, it is not yet in any of these lists and not under the coverage rule.
- **What full coverage means now.** Under the current lists it means 2,366 sources by S-ID (§2a), 706 of them read in full (30%) and 1,653 remaining after S0786. The seven skims are unresolved. The 368 exclusions stand by the Principal's decision of 2026-12-02.

## Correction history

- **First version, `b0a332e89`:** governing set 2,353, remaining 1,640, computed by path match.
- **Corrected 2026-12-08, after the Principal's instruction of 21:38:28Z:** 2,366 by S-ID, remaining 1,653. The 13 renamed sources explain the difference (§2a). The earlier figures are kept in §2 as the tool-level count.

## 4. Trial note: S0732 [V]

S0732 is **not in the index**: it is one of the ID gaps, so no file carries that number. §8.196's set, S0731 and S0733–S0736, therefore has no gap in the index's order.
