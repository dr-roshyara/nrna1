# TRIAL-8196 report: the five-source trial of the register design (S0731, S0733–S0736)

*Governance Engineer (nrna1-ba), 2026-12-08. The report the approved package asks for (`TRIAL-8196-PACKAGE-20261208.md` at `b382eb27a`, §9 item 4), under the Principal's approval of 2026-12-08T22:15:48Z (Option B, AC1–AC9). Labels: **[V]** verified by the GE against a file, a commit or a tool record; **[I]** the GE's interpretation; **[R]** the GE's recommendation. This report assesses each criterion against its evidence. It does not declare an outcome: **The Principal decides** whether the trial passed (gate B1–B5 of the package, §11 item 6).*

## 1. What was done, in order [V]

| Step | Actor | Commit / record |
|---|---|---|
| Schema extract (D1+D2 with two §8.196 sentences removed, the Principal's choice) | GE | `0f2460bf7`; removals in `00-access/trials/TRIAL-8196/SCHEMA-REDACTIONS.md` |
| Professor commission, as sent | GE | `6e710ce53` |
| Initial entries, committed exactly as delivered | Professor (fresh subagent) | `0788f3bc9`, 1,853 lines, sha256 73b4eb3d… |
| Option B integrity check rerun: all checks pass | GE | `CHECK-B-RESULT.md` in `caf1fbc67` |
| Verifier Stage 1 commission, as sent (five sources only) | GE | `caf1fbc67` |
| Stage 1 inventory, written unchanged from the verifier's reply | Verifier (fresh subagent) | `4ab095ee2`; sha256 recorded `5c503717e` (89b285aa…) |
| Stage 2 commission, as sent | GE | `25f9d9b17` |
| Verifier report V-01–V-45, written unchanged from its reply | Verifier (same session) | `63997aa88` (sha256 63cade72…) |
| Professor response commission, as sent | GE | `40b343b1e` |
| Final entries, committed (initial file an unchanged prefix) | Professor (same session) | `dc3360b0d`, 2,117 lines, sha256 a8764bf8… |

Before Stage 2 and again before the responses, the GE confirmed that the entries were unchanged since `0788f3bc9` and that the inventory still matched its recorded sha256.

## 2. Raw counts, initial then final

| Count | Initial (`0788f3bc9`) | Final (`dc3360b0d`) | Source |
|---|---|---|---|
| Source records | 5 | 5 | Professor's closing lines |
| Parts | 60 | 60 (B1 of S0733 restated as B1r1) | V-06 confirmed the initial count |
| Claim entries | 98 | 103 (+RI-S0731-18, -19, -20; RI-S0733-39, -40) | V-06; the final count is the Professor's |
| Relation edges | 150: restatement 77, contradiction 37, alternative 20, extension 16, new candidate 0 | +12 new (E151–E161, E062r2), 10 replaced, 3 withdrawn (E050, E096, E145), 2 narrowed | V-06; the final count is the Professor's |
| Forks | 4 (F-T1–F-T4, trial-local, all open) | 4 | trial file |
| Unresolved | 30 entries in 20 rows | +36 revision lines marked unresolved | Professor; the 36 [V] by script |
| Verifier inventory items | 137 | 137 (frozen) | `INVENTORY.md` |
| Verifier findings | — | 45 (V-01–V-45) | `VERIFIER-REPORT.md` |
| Revision lines | — | 106 (R-001–R-106): corrected 40, kept 62, disagreement open 4 | [V] by script; every V-01–V-45 answered [V] |

**AC7 check [V]:** the first 1,853 lines of the final file are byte-identical to the initial file (`cmp`), and `git diff --numstat` shows 264 lines added and 0 deleted. No earlier line was edited.

## 3. The criteria against the evidence

| AC | Threshold | Evidence | GE's assessment |
|---|---|---|---|
| AC1 | 5 of 5 sources read in full | [V] five attestation lines in the trial file; the access audit (§5) shows each source opened by Read in full; the verifier's independent reading found the same lengths | **Met** on the evidence. As the package says, this is necessary, not sufficient |
| AC2 | 0 parts without mapping or a no-claim reason | V-01, V-03, V-04, V-05 supported. V-02: the S0733 B1 rationale ("a digest adding nothing") was a confirmed error; corrected by B1r1 (R-012) | **Met at completion** [I]: every part carries a boundary and a rationale. One rationale was corrected after verification; the verifier has not re-checked the correction |
| AC3 | 0 items without a disposition | Verifier: 124 matched, 7 omissions requiring correction, 4 retained as unresolved, 2 not assessable (137). All 7 omissions were answered by new content [V]: I-S0731-20, -22, -23 → RI-S0731-18, -19, -20; I-S0733-38 → RI-S0733-39; I-S0733-43 → RI-S0733-40; I-S0734-27 → E151; I-S0735-15 → E152. Initial omissions 7 of 137 = 5.1%, below the 20% provisional signal | **Met at completion** [I]: every item has a disposition. Matching of the 7 to the new entries is the GE's tally; the verifier has not re-checked it |
| AC4 | omissions, misclassifications, new alternatives identified and explained | §4 below classifies each item | **Met** [I], with the GE's comparison as the only source; it was not independently checked |
| AC5 | 0 confirmed errors uncorrected; every other difference classified | Confirmed source-fidelity errors: V-09 and V-11 (corrected, R-024, R-026) and V-02's rationale (corrected, R-012). Confirmed comparison errors: E050, E055, E062, E094, the CON-0237 parts of E014/E049, the CON-0241 part of E091, and the tags CON-0001 and CON-0086 (all corrected or withdrawn, R-030–R-038, R-053–R-055). Initial confirmed SF errors on entries: 2 of 98 = 2.0%, below the 10% signal | **Open point for the Principal.** V-02 also calls the "three places"/"twice" count inconsistent; the Professor disputes that, keeping both positions (R-016). If a disputed confirmed error counts as an unresolved disagreement, AC5 is met; if it counts as a confirmed error left uncorrected, AC5 fails on that one item. **The GE does not resolve it** |
| AC6 | LOG on 100% of deductions | [V] the initial file labels five deductions of its own: RI-S0733-9 (V-33 supported), RI-S0733-21 (V-40 partially verified), RI-S0735-3 (V-41 supported), RI-S0734-16 (V-43, the book's Ded, supported), plus RI-S0733-28's formal point (V-42 supported). Two further Ded labels quote the book (RI-S0733-5, RI-S0734-11). The verifier also checked 35 contradiction edges and assessments (V-33–V-39) | **Met** for every labelled deduction [V]. Unlabelled reasoning in assessments was checked where the verifier found it; the GE cannot show that no unlabelled deduction was missed |
| AC7 | 100% of changes traceable, 0 silent | [V] byte-identical prefix; 106 revision lines, each with the six fields of §9 by the Professor's format; every addition names what it supersedes | **Met** on the evidence |
| AC8 | every residual route and unresolved item listed | §5 lists the routes and incidents; §7 lists the unresolved items and the four disagreements | **Met** by this report [I] |
| AC9 | effort by role and stage, unknown where not attributable | §6 | Reported; not a pass condition |

[I] On this evidence, AC1–AC4 and AC6–AC8 are met, and AC5 depends on the one point above. Three corrections (B1r1, the five new entries, E151/E152) were not re-verified; the package did not provide a second verification round.

## 4. Comparison with §8.196 (read only; the live section unchanged)

The GE compared the final entries item by item with §8.196's claims (C1–C3 and their sub-items), the tensions of .2, the open questions, the recorded challenges and "What does not hold". It also recorded what the trial found that §8.196 does not hold. This is **[I]**: the GE's reading. Where the trial and §8.196 differ, both positions are recorded and the GE resolves nothing. "Not comparable (base)" does not apply: under Option B, §8.195 was in the copy.

### 4.1 Where the two agree (clarified, or the same in substance)

| §8.196 item | Trial | Category |
|---|---|---|
| The Gita read as analogy; no line of support; S0736's refusal to derive from a summary; "What does not hold" item 4 | RI-S0731-1, RI-S0733-1, RI-S0735-9 | clarified |
| Lineage: one conversation; the synthesis is not S0731; S0735/S0736 copies; Knower = Human from the user's clarification, not an act of record | Batch lineage; RI-S0735-1 | clarified (same) |
| Tensions (iii) notation, (iv) Knower/Observer against the infrastructure scan, (vi) 10/25/8, (vii) Relationship omitted from the primitives and M for P, (viii) whose K_t, (ix) "level 5" | RI-S0733-4, -27, -37; RI-S0735-1; reconstruction of S0734; RI-S0734-28 (E122), RI-S0734-27; RI-S0735-7 (E136); RI-S0735-11 | clarified |
| The four Zero boundaries: Zero-3 reduces only under the reading that every relationship is a dimension | RI-S0733-5 and RI-S0733-20 (open) | clarified |
| Gap_t = S*_t − K_t not well formed (both a [Ded]; "What does not hold" item 2) | RI-S0733-28 (V-42 supported) | clarified |
| The Knower/observer [Ded] ("What does not hold" item 3) | RI-S0735-1 assessment (2); E125 | clarified |
| The ideal state withdrawn by S0734; T8-12 | RI-S0731-5, RI-S0734-3, F-T2 | clarified |
| Statement ≠ Dimension; "correct determination not automatically knowledge"; the four non-collapses; the withdrawal of knowledge as the difference; trust ≠ truth; time kinds; the five probabilities; not silently deciding; the semantic proposition; the Krishna lens as a different lens; the knowledge-transfer process not adopted | RI-S0733-5, RI-S0731-7, RI-S0733-10, -33, -14, RI-S0734-14, -15, -21, -10, RI-S0735-12, -13 | clarified |
| Knowledge definitions as rivals, against a book that defines no knowledge | F-T3 | clarified (as a fork) |

### 4.2 Information gained (the trial holds; §8.196 does not)

1. **The Arjuna derivation does not carry its conclusion** (RI-S0733-9 [Ded]; V-33 supported, and the verifier's inventory found it independently). §8.196 records the Arjuna line only as quoted.
2. **S0735 rejects "K_t = the Knower", which no source in the batch states** (RI-S0735-7; V-39 supported; inventory I-S0735-08).
3. **S0731's Q4 against Q11 on knowledge** (E012; V-37 supported).
4. **S0731's state = the field of knowledge (K_t)**, and S0734's critique of it (RI-S0731-3r1 after V-09; RI-S0734-2). §8.196 does not record S0734's R_t/K_t critique of S0731.
5. **S0734 reads S0733 as well as S0731** (L353; the verifier confirmed it).
6. **Part B of S0733 grades Fact and Reason "Newly defined" and adds Truth = correspondence with reality** (RI-S0733-39, -40, after V-02).
7. **Smaller analytical points:** P inside O makes one observation two (RI-S0733-3; partially verified); an evidence tuple with no polarity or object (RI-S0733-23, RI-S0734-6); "logic does not apply to Ω" self-defeating under the strict reading (RI-S0731-11); S0731's letter-sized semantic unit (RI-S0731-12); "purification" against an append-only record under reading (b) (RI-S0731-10); observer identity in a contradiction against vendor/system conflict (RI-S0734-9).

### 4.3 Alternative newly recognised (the package's category: a different relation kind from §8.196; both kept)

| Item | §8.196 | Trial | Verification |
|---|---|---|---|
| Conflict as a Zero reason, and CONFLICTING as a Zero status | *in direction* with the contested class (C1; C2's nine states, "CONFLICTING the contested class") | *contradiction in form* with §8.194 C2 (ZI-09: conflict not a kind of nothing) (E051, E116) | V-37 supported |
| d ∉ D_t for the unknown dimension | not flagged | *contradiction in form* with §8.195 C3 (existential statement) (RI-S0733-21) | V-40: inconclusive on bound or free d |
| S0731's boxes define by lens | analogy, no support | *contradiction* with §8.184 C2 (RI-S0731-1) | supported under V-14 (E001 is not among its exceptions) |
| S0731's legitimacy | no counterpart in D (§1.13) | *contradiction* with Ch. 1 A1 and §8.191 C2, with the homonym question kept open (RI-S0731-13, F-T4) | V-38 inconclusive |
| "Potential dimension Y" | a named candidate, a known gap only where membership is established (§8.195 C3) | *contradiction in form* with §8.195 C3 (RI-S0735-3) | V-41 supported |
| The Lord identity form (S0731 L32) | a rival within the line, withdrawn (§8.195 C1) | added after V-23 as E153 | corrected; not re-verified |
| The four forks F-T1–F-T4 | tensions, T8-12, rivals within the line | grouped as approach records | — |

### 4.4 Information lost (§8.196 holds; the trial does not)

1. **Open-question routes not named:** T8-13 (e) (S0734's dimension-discovery mechanism; S0735's "Potential dimension Y"), G7 (S0734's Source kept from the Observer, §8.51 C5), T9-15 (Truth(P) = 1 with Determination(P) = ?) and §3.10.4 (S*_t ⊆ Ω; Ω as potential space). The underlying claims are recorded (RI-S0734-17, -4, -8; RI-S0733-29; RI-S0735-8), but not routed. Of §8.196's six open-question items, the trial carries T8-12 and the kernel minimality question (for S0731 only, F16).
2. **Homes within the line not found:**
   - S0241 Art 10's "Who knows?" (§8.49 C2; §8.51 C4) as the requirement the Knower refines;
   - "AI proposes; authorized actors approve" (§8.23 C9);
   - the Lens Contract of S0729/S0730 (§8.195 C3, C4), which S0734's contracts refine;
   - the three-way cut historically valid, obsolete, superseded (§8.14 C3; CON-0214);
   - the recalculation trigger (§5.4 C4), where the trial used §9.16 at title level;
   - the gap operator relative to a contract (§5.4 C1), which the trial reaches through §8.188 C1 instead;
   - the five questions' individual homes (§8.195 C4 Q1–Q11, §9.20 Th1, §3.10.4, §8.193 C3).
3. **Specific qualifications not carried:**
   - Statement ≠ Dimension "motivated by an example, not derived";
   - S0731's L180 against its own L254 (tension (i));
   - the nine Zero states mapped one by one to E1–E10;
   - S0734's S*_t carrying §8.195 C3's reading (b), partly present in RI-S0734-3;
   - S0736's DDD question set against S0733's bounded concepts;
   - the challenge that "Infrastructure scan" names a method, not an observer.

[I] The losses are mostly *routing and home-finding*. The trial records the ideas but does not always connect them to the book's open questions and earlier homes. That is consistent with the Professor's stated limit: it read claim lines and section titles, not whole sections, and it had no open-question index or prior-work search tool.

### 4.5 Misclassified and verification findings

**Misclassified initially, corrected after verification [V]:**
- E062: superseded as CON-0156. §8.196 itself says "not CON-0156's case", matching the verifier.
- E050 and the CON-0237 parts of E014/E049; the CON-0241 part of E091; E096 (CON-0064): homonyms.
- E055 and E094: locator §8.195 C3 corrected to C2.
- The tags CON-0001, CON-0086 and CON-0228.

The trial's corrected positions agree with §8.196 where §8.196 speaks to them.

**Verification findings still open, with both positions kept:** R-016 (V-02, the count), R-040 and R-041 (V-22, §8.193's witness: Ω only, or also a Knower-witness at §8.193.2 L20), and R-047 (V-28, §8.155's heading). §8.196 itself speaks to none of them.

### 4.6 Omitted ideas and items not resolvable from the sources

- **Omitted ideas:** §8.196 holds no source idea that neither the trial (final) nor the inventory records. [I] The losses in 4.4 are relations and routes, not source ideas.
- **Not resolvable from the sources** (both sides agree):
  - the content of S0733's synthesis;
  - the Gita text and its verses;
  - the Principal's clarification "Knower = Human";
  - the authorship and standing of S0733 Part B;
  - the earlier "Krishna" lens of the estate (E145 withdrawn; V-21 inconclusive).

## 5. Access audit (from the tool records of both subagents) [V]

**Professor** (one fresh session, both rounds; 35 and 14 tool calls by the task notifications):
- **Evidenced accesses:**
  - the five sources by Read, in full;
  - SCHEMA-D1-D2.md;
  - BOOK-FROZEN-B (find, book_search.py, cat/sed/grep of chapter files, CONCEPT-REGISTER.tsv, THEORY-MAP.md);
  - its own TRIAL-ENTRIES.md;
  - VERIFIER-REPORT.md (second round only);
  - three files of its own in the GE's scratch folder (ctx.py, myedges.txt, before.md).
- **Prohibited accesses detected:** none completed.
  - **Incident 1, self-reported and confirmed:** `wc -l 20260826-12*.md 20260826-134120*.md` in the sources' folder printed the name and line count of a sixth file, `20260826-121909_lord-lens-…-duplicate.md`. No Read or other command opened it.
  - **Incident 2, self-reported and confirmed:** `sed -n '17,50p'` on the **live** `chapter_08/08.193-*.md` was denied by the permission layer; nothing was returned. It was rerun on the frozen copy.
  - **Incident 3, self-reported and confirmed:** in the second round a command containing `git diff 0788f3bc9` was denied; nothing in it ran.
  - The first listing of the review folder (`ls -la …/TRIAL-8196`) showed the names BOOK-FROZEN, BOOK-FROZEN-B and SCHEMA-D1-D2.md. Names only.
- **Not detected:** no Read, cat or grep of INVENTORY.md, any 00-access file, the live book, any record or log, or git history.

**Verifier** (one fresh session, both stages; 9 and 42 tool calls by the task notifications):
- **Stage 1:** only the five sources (Read) and one `diff`/`wc -l` over them, named by file. No listing or glob.
- **Stage 2:**
  - TRIAL-ENTRIES.md, CHECK-B-RESULT.md, INVENTORY.md (by sha256sum only);
  - BOOK-FROZEN-B (ls of its folders, book_search.py, awk/grep/sed of chapter files and the register);
  - two files of its own in the GE's scratch folder (edges.tsv, claim.py).
  - Directory listings inside BOOK-FROZEN-B were not forbidden in Stage 2.
- **Prohibited accesses detected:** none.
- **Limitation it reported itself:** it did not open REVIEWER-INSTRUCTIONS.md, which its agent definition names, because the commission did not permit it.

**Limits of the record:**
- Globs and `book_search.py` read files without naming them.
- **Both subagents and the GE share one scratch folder.** It also held the GE's working copies, for example `prof.txt` (the Professor commission), `checkB.txt`, and later `initial.md` and `resp.txt`. The tool records show neither subagent opening a scratch file other than its own. Nothing technically prevented it.
- **Residual route 1 of package §10 stands:** every session ran where the live book and the records are; only the commission and the permission layer stood in the way. The permission layer did stop incidents 2 and 3.

**Suspected or confirmed breach:** none confirmed [V]. **The Principal decides** whether incidents 1–3 bear on the result.

## 6. Effort (M7.2 rule: a gap of up to 300 s counts as active; M7.11 categories by role and stage)

| M7.11 category | Role and stage | Active | Not attributable (gaps over 300 s) | Wall time |
|---|---|---|---|---|
| Reading, research and analysis | Professor, initial entries | 7.3 min | 7.8 min (one gap, 22:26:23–22:34:14Z, while it wrote the 150 kB file) | 22:19:40–22:34:45Z |
| Editing, copy maintenance and rework | Professor, responses | 5.2 min | 0 | 22:50:11–22:55:21Z |
| Conceptual verification | Verifier, Stage 1 | 3.7 min | 0 | 22:35:21–22:39:01Z |
| Conceptual verification | Verifier, Stage 2 | 9.5 min | 0 | 22:39:54–22:49:22Z |
| Checks and administration | GE, 22:15:48Z to the start of this report (~22:57Z) | 24.3 min | 18.5 min (waits for the subagents and the Principal) | — |

**Limits:**
- [I] **The M7.2 rule undercounts model generation.** The Professor's 7.8-minute gap is one long write, not idle time. By the rule it is unattributable, so it is reported as unknown, not estimated.
- Inside a stage, the split between reading and analysis is unknown.
- The GE's time for writing this report and committing it is not included.
- **No before-and-after productivity figure** (package §10): the original consolidation's records do not separate these five sources.
- **The subagents ran on the same model as the GE, and their tokens are not human time:**

  | Subagent | Tokens | Duration |
  |---|---|---|
  | Professor | 273,649 (first round) and 343,231 (cumulative) | 905 s and 314 s |
  | Verifier | 104,807 (Stage 1) and 294,045 (cumulative) | 221 s and 573 s |

## 7. Limits and unresolved items (AC8)

- **Residual routes (package §10):**
  1. **The repository:** stands; see §5.
  2. **The commissions** named the sources and the purpose, and no claim of §8.196. The schema extract was redacted for the two sentences that would have named claims.
  3. **Option B's context:** §8.195 was in the frozen copy, as for the original Professor.
  4. **The verifier's inventory** is formed from the same five sources, without the frozen copy.
- **Professor's limits:**
  - no prior-work search tool, so no *new candidate* relation is recorded and novelty is unsearched;
  - comparison at claim-line or title level, so four edges remain title-level or inconclusive (V-30);
  - fork IDs are trial-local.
- **Verifier's limits:**
  - claim headings and searched claim blocks, not whole sections;
  - the Gita quotations were not checked;
  - schema conformance was not checked (SCHEMA-D1-D2.md was not on its list);
  - secondary citations were not opened (V-14's list).
- **Not re-verified:** the corrections made after verification: B1r1, the five new entries, E151–E161, E062r2 and the ten replacement edges. The package provides one verification round.
- **Unresolved after the trial:**
  - 36 revision lines marked unresolved, and the four disagreements (R-016, R-040, R-041, R-047);
  - the four open forks;
  - the initial unresolved table (30 entries in 20 rows);
  - the inventory items retained as unresolved: I-S0733-41, I-S0734-33, I-S0735-16, I-S0736-14.
- **Inventory completeness ("What AC3 shows"):** the inventory found 7 items the Professor initially missed. The Professor recorded items not in the inventory, for example the six analytical points of 4.2 item 7. The verifier also recorded a self-correction (S0734 L353). [I] Neither side is exhaustive. The routing losses of 4.4 were found only by the GE's comparison with the live section, which neither the Professor nor the verifier could see.

## 8. Deviations, the GE's included [V]

1. **The verifier's mechanics.** The verifier type is read-only, so the GE wrote its inventory and report to file. Both were extracted programmatically from its own transcript, not retyped, and the commissions disclose this.
2. **Addition to the Stage 2 commission.** It added an explicit no-silent-sampling instruction beyond the package's wording; the commission discloses it.
3. **Addition to the response commission.** It named the six fields as a numbered list, and asked that a finding with no object get a "kept" line. Both follow from §9; it is disclosed here.
4. **Shared scratch folder.** The GE did not give the subagents separate scratch folders (§5). The GE should have.
5. **Report check corrected before the report existed.** The check's first commit (`d90823db3`) pointed at a dated filename. It was corrected to the package's name, `TRIAL-8196-REPORT.md` (`b53419264`), while the check was still RED.
6. **The report check was corrected twice before passing.** Its first run against this report failed on its own design, not on the report: the category match was case-sensitive, and the no-success rule matched "whether the trial passed". Both were corrected (case-insensitive; "whether" excluded) in a separate commit before this report was committed. The commit was chained on the check, so the report was not committed while the check failed.
7. **Location.** The package names the file but not its folder; it is placed in `03-methodology/` beside the package.

## 9. What follows [R]

- **The Principal decides:**
  - whether the trial passed (AC1–AC8 with the AC5 point in §3);
  - whether incidents 1–3 bear on the result;
  - whether to proceed to the post-trial gates B1–B5 of the package.
- [R] **If the design is carried further,** two changes look worth considering. Both are recommendations for the Principal to accept or not, never implemented here:
  1. Give the Professor an open-question index and a prior-work search tool in the permitted set. The main losses in 4.4 are routes and homes.
  2. Add a short re-verification step for corrections made after verification.
- Nothing else was changed:
  - the hold on S0755–S0786 stands, and S0787 remains closed;
  - no Rulebook, canonical theory, corpus or working instruction was touched;
  - the live §8.196 was read and not changed;
  - the register has no authority.
