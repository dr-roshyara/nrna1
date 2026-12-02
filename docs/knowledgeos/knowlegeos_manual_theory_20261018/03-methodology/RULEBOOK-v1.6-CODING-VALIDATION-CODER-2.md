## 1. Disclosure

I started with the commission and the system context (the project CLAUDE.md files and the git status snapshot), none of which I used for coding. I opened only the four listed files and used nothing else.

- The Rulebook draft is truncated in my view: I read lines 1-239 of 368. That covers §0-§7, §10 (including "coded measurements" and "Codes for findings") and the start of §12. I did not read lines 240-368 (the rest of §12 and §13 onward), so any §13 rule is not applied.
- I did not look for the other coder's work.
- I did not use the rejected-finding dispositions in the set's last column as codes. In a few cases I note where a finding's own text conflicts with a rule.
- I recorded no model-independence claim ([P3]).

## 2. Codes

Abbreviations:
- Class: ot = other; dq = dropped qualifier; mh = missed home; hm = home misapplied or source narrowed.
- Location: cl = claims; rec = reconstruction or coverage; ro = restatements only; tail = tail (.4-.6); anch = anchors or quotations; recs = records; role = role tags.
- Consequence: sq = scope or qualifier; fid = fidelity only; ha = home added or corrected; ca = content added; ls = lineage or standing; none = none (record or tag).
- Detected by: PR = paired reader; CR = concordance reader; IR = integration review.
- Severity: N = normal; H = high.
- The two reconstruction-miss locus phrases are written out in full.

| ID | class | rm_class | rm_locus | location | consequence | responsibility | aspects | detected_by | first_detector | severity | reason |
|---|---|---|---|---|---|---|---|---|---|---|---|
| I1 | ot | — | — | ro | ls | D | EV | PR | C | N | The map line states a lineage ("one reviewer's voice") that the body lacks. No class fits: it is not a drop, and "overstated lineage" is about claims. The class and consequence rules did not decide it. |
| I2 | ot | — | — | cl | sq | D | SU | PR | C | N | A false statement about the source's results, with the source row-by-row contradicting it. No rm class fits (the central mechanism is not misread), so the rm rule did not decide it. |
| I3 | ot | — | — | ro | fid | D | EV | PR | C | N | A reading, not a closed-set qualifier, was dropped at the index and map. "Other, naming what was lost" applies. |
| I4 | ot | — | — | tail | sq | D | SU | PR | C | N | The .6 entry contradicts its body about the source's "explicitly typed". The rm rule did not decide it. |
| I5 | dq | — | — | tail | sq | D | EV | PR | C2 | N | The source's condition was dropped (the extension "on condition"). |
| I6 | ot | — | — | anch | fid | D | EV | PR | C2 | N | The anchor cites the recommended text. The only defect is the anchor, so anchors or quotations applies. |
| I7 | ot | — | — | role | none | D | PI | PR | C2 | N | A role-tag error. The "known gap" label is a role issue, not a finding in the rulebook's own scheme. |
| I8 | dq | — | — | cl | sq | D | EV | PR | C | N | The header drops "for a named purpose". The claim itself is defective, so cl applies even though the index and map carry it too. |
| I9 | ot | — | — | tail | sq | D | DR | PR | C2 | N | A .6 entry overstates a deduction. The consequence list has no "status label" item; I used sq. |
| I10 | dq | — | — | cl | sq | D | EV | CR | G | N | "With only its invariant half" is dropped. "Only" is in the closed set. |
| I11 | ot | — | — | role | none | D | PI | PR | C2 | N | Same as I7. |
| I12 | ot | — | — | anch | fid | D | EV | PR | C2 | N | A wrong anchor line. |
| I13 | ot | — | — | cl | sq | D | DR | PR | C2 | N | An overstatement ("for each") that is not a closed-set qualifier. The class rule did not decide it. |
| I14 | ot | — | — | cl | sq | D | SU, EV | PR | C | N | A quotation is mislabelled as the source's own requirement, and an identification is left unstated. No class fits. |
| I15 | dq | — | — | tail | sq | D | EV | PR | C2 | N | The source's hedge "Possibly" was dropped (conditionally or not shown). |
| I16 | dq | — | — | cl | sq | D | EV | PR | C2 | N | "In direction" is dropped. I coded .1 as claims, but the rulebook never says what .1 is, so the location rule did not decide it. |
| I17 | ot | — | — | role | none | D | PI | PR | C2 | N | Same as I7. |
| I18 | ot | — | — | recs | none | R | AE | PR | C | N | A header pointer error. |
| I19 | ot | — | — | cl | fid | D | AE | PR | C2 | N | Unbalanced italics, an editorial defect. The finding does not say where L36 sits, so the location rule did not decide it. |
| I20 | dq | — | — | cl | sq | D | EV | PR | C2 | N | "For standing" and the procedural horn were dropped. The location of .1 is not decided (as I16). |
| I21 | ot | contribution not integrated | in the reconstruction, missing from the claims | cl | ca | D | PI, SU | PR | C | N | The conflict is in .2 and absent from the claims. The class rule did not decide it: it is not a qualifier or home issue. |
| I22 | mh | — | — | cl | ha | D | PI | CR | G | N | §8.88 C5 is a settled home that the claim does not cite. The .1 location is not decided. |
| I23 | ot | — | — | recs | none | R | AE | PR, IR | C | N | Drafting history sits in status lines and .2 over eleven sections. The location rule did not decide it (records and reconstruction both), and the first-detector order is by the finding's reviewer list. |
| I24 | ot | relationship missed | missing from the reconstruction | rec | ca | D | SU, RA | PR | C | N | A tension within the source was not recorded. The rm list has no code for an intra-source contradiction; I used the nearest, relationship missed, so the rm rule did not decide it. |
| I25 | dq | — | — | cl | sq | D | EV | PR | C2 | N | "In direction" is dropped. The .1 location is not decided. |
| I26 | dq | — | — | cl | sq | D | EV | CR | H | N | "In form" is dropped at many sites, including claim headers. The severity rules do not discriminate between breadth and local scope. |
| I27 | hm | — | — | cl | ha | D | PI | PR, CR | H | N | A home (§8.14 C3) was misapplied, with wording from H. rm rule gap: "home misapplied" is also an rm class, but the finding is not about the source's content, and the locus is undefined. I coded no rm. |
| I28 | ot | — | — | cl | fid | D | AE | PR, CR | H | N | The same sentence appears twice. The "(H)" in the reviewer list is read as H raising it too (first detector H). That is an assumption, so the first-detector rule did not decide it cleanly. |
| I29 | dq | — | — | tail | sq | D | EV | PR | C | N | A conditionally-stated proposal was written as unconditional ("conditionally"). |
| I30 | dq | — | — | cl | sq | D | EV | PR | C2 | N | Premises and "for standing only" are dropped. The .1 location is not decided. |
| I31 | dq | — | — | cl | sq | D | EV | CR | H | N | The "where time-indexed" condition (the extension "on condition") is dropped at the header, index and map. |
| I32 | dq | — | — | cl | sq | D | EV | PR | D | N | "Candidate" (not yet adopted) was written as placement. The class rule says a status word such as CANDIDATE counts, but it does not clearly cover a status turned into placement. |
| I33 | ot | — | — | cl | sq | D | SU | PR | D2 | N | The book says "(A) does not name" the predicates when (A) does. rm rule gap: source content stated wrongly fits no rm class. |
| I34 | dq | — | — | ro | fid | D | EV | PR, CR | G | N | "Not shown" (closed-set extension) was omitted. The finding text says "not dropped qualifiers", which conflicts with the rule as written; I followed the rule. |
| I35 | ot | — | — | ro | fid | D | EV | PR, CR | G | N | "Over D" was dropped from the summary. It is a scope restriction not in the closed set, so the class rule did not decide it. |
| I36 | dq | — | — | cl | sq | D | EV | CR | H | N | "Compatible, not neutral [Int]" was dropped (the Int label and "not shown"). |
| I37 | ot | — | — | cl | sq | D | EV | PR | D2 | N | Two counting rules are mixed. No class, aspect or consequence fits a counting inconsistency cleanly. |
| I38 | ot | — | — | cl | fid | D | AE | PR | D2 | N | "Draft" marks stand in settled text. Origin not shown (S or O not shown). The location rule did not decide it (claims or records). |
| I39 | dq | — | — | cl | sq | D | EV | PR, CR | H | N | Premise (iv), a condition, was dropped in the header, .6 and summary. |
| I40 | ot | — | — | anch | fid | D | EV | PR | D | N | A stale pointer (§8.97 vs §8.97.3). Missed home does not apply: the content exists. |
| I41 | ot | relationship missed | missing from the reconstruction | rec | ca | D | SU, RA | PR | D | N | The distinction from withdrawal was omitted from .2. It is not a "limitation", so the rm rule did not decide it. |
| I42 | ot | — | — | role | none | D | PI | IR | integration | N | A role tag. |
| I43 | ot | — | — | anch | fid | D | EV | PR | D2 | N | A quotation that is not found. |
| I44 | dq | — | — | ro | fid | D | EV | PR | D | N | "In form" is dropped at the index and map, where the claim already carries it. |
| I45 | dq | — | — | ro | fid | D | EV | PR, CR | G | N | "Not yet adopted" was dropped from the summary. |
| I46 | ot | — | — | ro | fid | D | EV | PR | D | N | A label is attached to the wrong thing. No class covers a misattached label. |
| I47 | ot | — | — | anch | fid | D | EV | PR | D | N | A references row omits a line range. |
| I48 | ot | — | — | cl | sq | D | DR | PR | D2 | H | "Not necessary" was labelled Ded without derivation. High under "unsupported" in the severity text. |
| I49 | mh | — | — | cl | sq | D | PI, EV | PR | D | N | The caveat of §8.40 C1 is a settled home, uncited. The rule gives no sure choice between mh and ot. |
| I50 | ot | — | — | cl | fid | D | EV | CR | H | N | An ambiguous pronoun. No aspect clearly fits. |

## 3. Rule gaps, per field

- **class:**
  - A defect that adds an unsupported statement (I1, I2, I4, I9, I13, I14, I33, I37, I48, I49) has no class. Dropped qualifier only covers loss.
  - A closed-set-adjacent loss ("over D", a reading, a premise list) is not decided (I3, I35).
  - A misattached label (I46) and a stale citation (I40) have no clear class.
  - A claim that states a status as something else ("candidate" as placement, I32) is unclear.
  - The finding text for I34 says "not dropped qualifiers", contradicting the closed set ("not shown").
- **rm_class and rm_locus:**
  - There is no code for a source tension or a distinction omitted (I24, I41; I used relationship missed).
  - Wrongly stated source content is not covered, and "central mechanism" is the only wrong-statement code (I2, I4, I33).
  - Home misapplied is both a class and an rm class, with no locus (I27).
  - I applied a locus only where the finding named one, and left it unset elsewhere.
- **location:**
  - .1 is not defined in §10 (I16, I20, I22, I25, I30).
  - Defects spanning body, header and .2 are not decided (I23, I38).
  - An editorial typo has no location (I19).
- **consequence:**
  - A change of status label with no verdict word has no item (I9, I48).
  - A numeric or counting correction has no item (I37).
  - An added pointer is only partly covered (I1).
- **responsibility:** S and O were not checkable without the change logs, so D or R applied, with "origin not shown" noted for I38. A responsibility of R for a multi-site status-line issue (I23) is uncertain.
- **aspects:** AE and EV overlap for editorial slips (I19, I28, I50). Citations and pointers (I37, I40) are not clearly EV.
- **detected_by:** The reviewer-list notation "(H)" is ambiguous (I28). An integration "(+ integration)" is coded as an independent detector (I23).
- **first_detector:** Only I28 was ambiguous. All others follow the report commit order.
- **severity:** I coded everything normal except I48 (high). The high/normal boundary (A6) is not in force, so I applied the high/normal definitions as written. Whether widespread qualifier drops (I26) or claim-level overstatements (I13) are high is not decided by the text.

## 4. Files opened, commands and searches

Files opened (all by Read):
1. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION-COMMISSION.md`
2. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION-SET.md`
3. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT.md` (lines 1-239 only; I did not read lines 240-368)
4. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`

Commands and searches: none beyond these four reads.
