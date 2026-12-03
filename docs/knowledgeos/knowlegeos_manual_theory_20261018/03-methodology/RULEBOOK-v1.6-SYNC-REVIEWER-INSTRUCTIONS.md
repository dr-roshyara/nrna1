# Rulebook v1.6 synchronisation proposal: `REVIEWER-INSTRUCTIONS.md`

| Field | Value |
|---|---|
| Status | **Proposal only, not applied; unverified draft.** Prepared by the Governance Engineer on the decision 2026-12-03T08:04:21Z, item 3 (synchronisation preparation after the fifth round, on its corrected text). `REVIEWER-INSTRUCTIONS.md` is unchanged; this text is applied only after the Principal approves v1.6 and separately authorises synchronisation |
| Source text | `RULEBOOK-v1.6-DRAFT.md` and the A6 and A7 lists of `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md`, both as verified in verification 5 (`062168bff`) |
| Rule | The rulebook says **what** is required; `REVIEWER-INSTRUCTIONS.md` says **how** a reviewer does it. Each section drafts one A7 duty, names the rule line it implements and where it goes. It restates no rulebook definition: it points to the rulebook's one home |
| Open defects | Where an open fifth-round defect (verification 5, V5-n) bears on the text a section copies, the section is marked **[open: V5-n]**. The drafted wording follows the verified rule text as it stands; if the Principal's decision on the fifth-round submission changes that text, only the marked sentence changes |
| Labels | [V] checked in the records · [I] interpretation · [U] not established |

## A6. Severity boundary between high and normal

**Carried unchanged** from the amendments file (redrafted 2026-12-02T21:33:47Z). It is applied verbatim under **Severity** at synchronisation only if the Principal adopts it with v1.6; it stays **proposed and untested** until the S0651 coding test reports (decision 2026-12-02T22:19:11Z, §3). Nothing in this proposal changes it.

## S1. The settlement verifier's procedure

*Implements:* Rulebook v1.6 §6.5 control 2 (independent fidelity verification). A7 bullet 1.
*Placed in:* a new row in **Review modes**, and a new section **Settlement verification** after "Step 3".

> **Review modes**, new row: **Settlement verification** (one per settlement position, Rulebook §6.5 control 2) · the settlement's edits and non-edit dispositions, from its change record · judges fidelity, never the finding.
>
> **Settlement verification.** You are the verifier when your commission says so. You are not the editor, not the author of any wording you verify, and not a reviewer of the scope being settled; if any of these is not true, say so and stop. Your copy list holds the change record, every edit's source passage and home claim, the rejected findings and other non-edit dispositions, and every R3 location; read each **whole** (the paragraph or block, and every other passage of the same source the edit restates), not only the cited lines. For each edit, judge **faithful**, **faithful in part** or **not faithful**, quoting the phrase you read: does it represent the source or home accurately and keep its qualifications, scope, labels, conditions and relationships? Search for counter-evidence to each edit in the cited sources and in the homes the edit cites; record the terms or lines you searched and what you found, and say that the search is not exhaustive. Read or dispose of each R3 location with a reason. You judge whether the text is faithful; you do not decide whether the finding was right. Report in a table: edit · source or home read · judgement · phrase · counter-evidence search · reason. Your report is saved verbatim with its sha256.

*Second verifier:* the same text applies to a second verifier of a corrected edit; there is no third. [I] The rulebook's counter-evidence search reaches only the cited sources and homes; this section states its limit and does not widen it (verification 5, RES-3 "in part").

## S2. The integration review's disposition of every MISSING or DISTORTED row

*Implements:* Rulebook v1.6 §12, *missing coverage disposed of* (RQ-02). A7 bullet 2.
*Placed in:* **Consolidation integration review, additionally**, as a new first bullet.

> - Dispose of **every** coverage row that any reader marked **MISSING** or **DISTORTED**: a finding, or **JUSTIFIABLY EXCLUDED** with its reason. "No theory content" is such an exclusion and says why. A row one reader marked and the other did not is disposed of like any other; it is never dropped for that reason. Give the disposition table in the report: reader · row · mark · disposition · reason.

## S3. The targeted hand review of summary lines

*Implements:* Rulebook v1.6 §6.4, *targeted hand review where restatements sit* (RQ-10). A7 bullet 3.
*Placed in:* **Step 2**, after the paragraph "Qualifier step (Part B)".

> Part B also covers, by hand, the **chapter-summary and block-summary lines** that restate a qualified claim in scope, besides index rows and theory-map lines. Your judgement here is **authoritative**; the qualifier tool's flags are advisory, and a clean tool result removes none of these checks. Record the lines you checked.

## S4. The coding rules for any reviewer who codes findings

*Implements:* Rulebook v1.6 §10, *coded measurements* and the code definitions (RQ-09). A7 bullet 4.
*Placed in:* a new section **Coding findings** after "Report", applying only where a commission names you a coder.

> **Coding findings** (only where your commission names you a coder). Code each finding by the code definitions of Rulebook §10, which are their only home; do not redefine them. Class, reconstruction-miss class, location, consequence, responsibility and severity take one code; aspects, detected by and first detector take several where several apply. A code you cannot determine from what you have is coded as the rulebook says for that case (for example, responsibility D or R with "origin not shown"; detected by and first detector "unavailable" where the finding records no duty), never inferred. Give a reason for each code (S11). Report a coding table: finding ID · each field's code · reason.

*[open: V5-5]* Whether the reconstruction-miss **locus** is a coded field for agreement is unstated in the rule; the table carries it as a column, and its agreement is not reported until the Principal decides.
*[open: V5-3]* The first-detector placement of a detector that acts at any time, and of theory turns and milestone reviews, follows the rule's "stage current at the date of its report", which verification 5 found undefined in four cases; where it does not determine a stage, the coder codes the first detector **unavailable** and gives the reason.

## S5. The commissions of X-4 and X-5

*Implements:* Rulebook v1.6 §13, X-4 and X-5 (RQ-03, RQ-08, experiments). A7 bullet 5.
*Placed in:* **nothing is drafted.** X-4 and X-5 have no approval line (NEW-1, NEW-2, NEW-14 wait for them). Their reviewer text, with its confirming reviewers, is drafted only if those lines are issued. At synchronisation this section records "not applicable: no approval line".

## S6. The second coder's procedure

*Implements:* Rulebook v1.6 §10, *coded measurements*: blinding, agreement, reconciliation (RQ-09). A7 bullet 6.
*Placed in:* **Coding findings** (S4), as its second paragraph.

> **If you are the second coder.** You are separately commissioned for the figures; you are not the Governance Engineer, the Professor or the integration reviewer. You code from the finding texts with the recorded codes removed and do not see the first coder's codes. Agreement is computed before any reconciliation. In the one reconciliation round you see, for your own disagreements only, the other coder's code and its recorded reason (or the code only, where none is recorded), and you may change your own code once, with your reason. You do not decide the other coder's code. S and O codes are given from the change logs only where your commission supplies them; otherwise code D or R with "origin not shown".

*[open: V5-7]* The rule makes access to the change logs depend on "the Principal's grant (§7)" as a standing condition; whether that grant is standing is open. The drafted sentence says only "where your commission supplies them", which is true under either decision.

## S7. The settlement verifier's judgement on non-edit dispositions

*Implements:* Rulebook v1.6 §6.5 control 2, *Judgement* (non-edit dispositions). A7 bullet 7.
*Placed in:* **Settlement verification** (S1), as its second paragraph.

> For each rejected finding and other non-edit disposition, judge **supported** or **not supported** by the source and the home, with the phrase you read. You judge the disposition's support, not the finding. If you are the second verifier of a disposition revised to an edit, judge the edit as in the first paragraph; if you are the second verifier of a revised reason, judge it supported or not supported. What happens after your judgement (the Principal decides) is not yours to settle.

## S8. The raising reviewer records the duty under which it found a finding

*Implements:* Rulebook v1.6 §10, *detected by*. A7 bullet 8.
*Placed in:* **Report**, item 2 (Findings table): a new column.

> Findings table, new column **found under**: the duty or check under which you found it (for example, the step-2 completeness check, the Part B qualifier step, the concordance check, a coverage disposition). Name one; where two duties both raised it, name both.

*[open: V5-3]* The column records the duty; the stage it belongs to is the coder's (S4), not the reviewer's.

## S9. Perspective claims

*Implements:* Rulebook v1.6 §6.4 checklist, *perspective claims* (RQ-07). A7 bullet 9.
*Placed in:* **Step 2**, the checklist paragraph ("Check each claim for: …"), as an added item.

> …; **a perspective claim**: a result described as "verified" or "proved" by the Professor's own perspective or checks, rather than offered as a claim for review. It is a finding.

## S10. The raising reviewer gives the class of each finding

*Implements:* Rulebook v1.6 §6.4, *the class of each finding*; §10, per-window figures (RQ-09; decision 2026-12-03T08:04:21Z, item 2). A7 bullet 10.
*Placed in:* **Report**, item 2 (Findings table): a new column **class**, beside severity; and **Step 2**, the paragraph "Classify every finding", which gains a pointer.

> Findings table, new column **class**: the class of the finding by the class codes of Rulebook §10, given as you give its severity. You code it once; it is not second-coded at the window.
>
> **Step 2**, after the list of finding types: "Give each finding also its **class** by the Rulebook §10 class codes (Report, Findings table)."

*[open: V5-6]* The rule does not yet say (a) which class the per-window figure uses when two or more reviewers raise one finding with different classes, or (b) whether the per-window figure counts all raised findings or only confirmed ones. The drafted reviewer text needs neither answer: each raising reviewer gives its own class. Only the figure's computation waits for the Principal's decision.

## S11. Each coder records a reason for each code

*Implements:* Rulebook v1.6 §10, *Reconciliation* (decision 2026-12-03T08:04:21Z, A7). A7 bullet 11.
*Placed in:* **Coding findings** (S4), first paragraph (already referenced there); and the integration review's coding table.

> Each code you give carries its **reason** in your coding table. If you are the integration review coding as first coder, your coding table gives the reasons; your codes stand after your report and are not reopened.

*[open: V5-2]* The rule still says "the two coders' reasons for each disagreement are recorded" while also allowing a code without a recorded reason. This text requires a reason for every code, which removes the case in practice; the rule's sentence stays as the Principal decides.

## Consequential edits (not A7 duties; follow from v1.6's text)

- **C-1.** **Consolidation integration review, additionally**, the X-2 bullet ("If experiment X-2 runs: check the settlement-edit rows …"): **removed**. X-2 ended as an experiment; its column continues as v1.5 working practice only until the v1.6 transition, and the settlement verifier (S1) takes its place (Rulebook v1.6 §6.5, RQ-01).
- **C-2.** The X-3 bullet ("If experiment X-3 runs: tag each confirmed finding …"): replaced by "As first coder, code every confirmed finding of the consolidation's scope by Rulebook §10, the reconstruction-miss class included (Coding findings)". X-3 ended; the class stands in §10 from v1.6.
- **C-3.** The same list gains "State in one line whether the developments reported in the span were confirmed, contested or unreviewed (Rulebook §10, *what knowledge was developed*, RQ-13)" and "List the open development candidates in scope by their IDs, and the gaps found in review (Rulebook §12, *the development agenda*, RQ-04)".

## What this proposal does not do

It does not edit `REVIEWER-INSTRUCTIONS.md`, decide any V5-n, or change F1–F4, the critical grade or the definitions of high and normal (A6 stays a separate, proposed amendment).
