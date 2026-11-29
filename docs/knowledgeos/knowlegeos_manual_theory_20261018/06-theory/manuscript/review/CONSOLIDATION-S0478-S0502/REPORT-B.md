CONSOLIDATION S0478–S0502: REPORT B

**Reviewer B. Object: the frozen copy `06-theory/manuscript/review/CONSOLIDATION-S0478-S0502/BOOK-UNDER-REVIEW/` (called "the copy" below). Scope: Ch. 8 §8.10–§8.19, the concepts homed there (SCOPE §2.2), pointers from these sections, R2 and R3.**

## 0. Starting context (D-T1)

| Item given to me | Used? |
|---|---|
| The reviewer-agent system prompt (role, fixed limits, read-only) | Yes. It is binding, and it governed the whole review |
| The dispatch message (commission path, scratch directory, report heading) | Yes |
| `~/.claude/CLAUDE.md` (the user's global notes on the AI SDK and models) | No |
| The project `CLAUDE.md` (product overview of the PublicDigit platform) | No |
| The project `.claude/CLAUDE.md` (engineering process, EKP, DDD rules, session rules) | No. It asks for plans, session logs and commits, and none of that applies to a read-only review. Its rule "the strongest statement must never exceed the evidence" is shared with the book (§8.10 C9 notes the shared wording). I did not use it as evidence |
| The git status snapshot (branch `election-flow-updated`, modified and untracked files) | No. I opened none of the files it names. I saw no `00-access/` name in the part shown |
| Five recent commit subjects (EKS-103; "consolidation S0478–S0502 frozen copy"; access record entries) | No, beyond knowing that a frozen copy exists |
| The commit-attribution reminder and the MCP-server notes | No |

## 1. Findings

Line numbers are the copy's. No finding is critical.

| ID | Section | Finding | Severity | Evidence | Correction | R3 lines (disposition) | Resolved when |
|---|---|---|---|---|---|---|---|
| B-01 | §8.15 C5 L69; register CON-0224 (meaning) and CON-0218 (basis, W-2) | **A refutation is kept unqualified next to its own qualification.** L69 says CAP-01 "refutes" repetition as the discriminator. L66 and §8.17 C2 L48 say that this counterexample needs an unshown premise (that CAP-01's recurrences are E6's "independent governed acts"). The source makes the premise unlikely. E6's own counterexamples exclude "one instance repeated by re-running the same act" (S0117 L159–169). S0117 L242 credits E6 itself with what shows ownership. So CAP-01 is not a demonstrated counterexample. CON-0224's meaning asserts it ("CAP-01 recurs and is incidental") and then undermines it in the same row. | high (contradiction) | S0117 L161–169, L175–178, L242 (read); copy §8.15 L66, L69; §8.17 L48 | L69: "is offered against this, on an unshown premise (L66)". CON-0224: drop the parenthesis or mark it as conditional. CON-0218 basis: mark W-2 "not demonstrated (N4, B F4)". CON-0218 stays INVALID on its first ground (§2) | §8.17 L16, L34–48: consistent, no change. THEORY-MAP L398, L506; §8.23 L117; §8.105 L42: unaffected. Register L219 and L225: amend | Text and both register rows amended |
| B-02 | §8.11 C1 heading and L28; register CON-0180 (term and meaning); THEORY-MAP L340 | **The concept still says "a continuation".** §8.12 C3 L87 says CON-0180 was "restated accordingly". But S0105 finds compaction NO and continuation and fork **NOT ATTESTED**; only inherited working context is established (S0105 L91–112, read). The heading, the register term and its meaning still call 4858c37c "a continuation". | high (a concept's term contradicts a settled result) | S0105 §5 table and L112; copy §8.12 L87–88 | "A process that inherited another's working context attributed an act in that context to itself." Keep the S0099 and S0105 channel note | §8.12 L26, L86–87, L197: keep. Register L181 and THEORY-MAP L340: amend. §8.105 L14, L53 and §1.14 L318, L554 cite only the claim and are unaffected | Term, heading and map line amended |
| B-03 | §8.10 C7 L70 | **The wrong process is named.** The list of instances says "§8.11 C2: a continuation that declines to decide whether it is barred (S0099 L80)". By the book's own lineage (§8.11 L7) and by S0099 L44, S0099 is written by `2da45a86`, the barred process, not by the continuation. | normal | S0099 L44, L76–80 (read) | "the barred process declines to decide whether its continuation is barred (S0099 L80)". Whether this is an instance of "its own compliance" should be qualified: it is an interested party | Of the 15 claim lines for §8.10 C7, none cites this instance. All unaffected | Amended |
| B-04 | §8.11 L24, L32, L34; §8.11.4 L98; CON-0180 "(the erratum's is unchecked)" | **"The erratum's self-declaration is not checked in the sources" is stale for the book's sources.** S0105 (window C19) tests an ERRATUM (`1f86623e`) whose content matches S0100's erratum. It gives the author as `4858c37c`, AUTHORED by write provenance, at 11:28:23Z (S0105 L33, L108–109). That is after the transcript end 10:42:21Z (S0099 L44). Limit: the row reads "loop over 2 files", and which two files is not stated, so the identification with S0100's erratum is likely, not certain. | normal | S0105 L33, L109; S0100 L142; S0101 L224 | Qualify: "unchecked in S0097–S0100; S0105 later attributes an erratum of this content to 4858c37c (AUTHORED), which also supports the resume reading." | Register L181 and §8.11.4 L98: amend | Amended |
| B-05 | §8.15 C2 heading L38 | **The heading states the withdrawn claim.** "A handoff only from the current owner can leave work unreachable." The body says S0121 withdrew "permanently unreachable", that the release was legitimate, and that the case "is not evidence against the rival rule at all". | normal | S0121 L127 (via §8.16 C2); copy L41 | "An unreachability claim from owner-only handoff, withdrawn by its author (§8.16 C2)" | §8.16 L15, L35, L40, L115: consistent. 08.00 L32 and 08.99 L119: unaffected | Amended |
| B-06 | §8.12.4 L200; register CON-0198 basis | **Contradicts §8.12 C6 L135 (C N3).** L200 and the basis say "not established" and NOT ATTESTED "share a definition". C6 L135 now says their identity is "Int, not shown" (different subjects). | normal | copy L135 vs L200; S0102 L522; S0103 L35 | Replace "share a definition" with "identified by the book (Int, not shown; C N3)". CON-0198 stays INVALID on its other grounds (§2) | The 11 concept lines for CON-0201 are unaffected. Register L199: amend | Amended |
| B-07 | §8.17 title L1; plain language L23 | **Not restricted as CON-0236 was.** The title and the plain language read "force from form or from the author". The index row and C7's heading carry the S0403–S0427 restriction (D-03, I-05: "in a governance channel"). | normal | 08.00 L33; copy L82, L86 | Title: "force from form in a governance channel, or from the author". The same qualifier in L23 | 08.00 L33 (already restricted), §8.20 L22, L226, §8.108, §8.109: unaffected | Amended |
| B-08 | §8.10 C10 L91; §8.10.3 L100 | **Stale, and a pointer is missing.** "A liveness question the book has not asked" is out of date. F33 is taken up as laws 20a and 20b (§9.11 L56–57). Under U5 (a) the halting case is placed in applications (§9.19.9 L394). The deadlock part is placed in applications by F36 (b), "unless F33 is a kernel law" (§10.3 L169). §8.10.3 gives no forward pointer. | normal | copy §9.11 L56–57, §9.19 L394, §10.3 L169 | Add "(taken up at §9.11 laws 20a, 20b; placed in applications by F36 (b), §10.3.3, unless F33 is a kernel law)" | §9.11 L56–57 and THEORY-MAP L152 cite C10 correctly. The map's F33 row also lacks the pointer (out of scope, one line in §6) | Pointer added |
| B-09 | §8.14.3 L76, L80 | **Open questions now resolved in part, with no pointer.** "Purpose-scoped standing" and "partition one act by claim" are answered in part at §9.18.4–.5: withdrawal and restoration are W's kinds, purpose-scoped ("Withdrawal for p leaves q refuted"; adopted 2026-10-31, T9-19). | normal | §9.18 L136–139; book search "purpose-scoped" | Add a pointer to §9.18.4–.5 | THEORY-MAP L500 still lists the partition as owed (out of scope, one line in §6) | Pointer added |
| B-10 | §8.14 C3 L39 | **Attribution is too strong.** The text says the source "lists 'receipt issued in error' among the triggers". S0114 L78 says "*Candidate triggers, recorded not decided*". | normal | S0114 L78 (read) | "among the candidate triggers, recorded not decided (S0114 L78)". CON-0210 stays INVALID (§2) | Of the 13 claim lines for §8.14 C3, none depends on "decided" | Amended |
| B-11 | §8.17 C5 L75 | **A garbled quantifier.** "within D, where every dependency is a citation, also only if (…)". The home, §9.15 L74, reads "and, within D, only if one of these holds". | normal | copy §9.15 L74 | Align with §9.15 K1's wording | §8.18 L17, L52; §8.19 L205; §8.21 L21, L145: unaffected | Amended |
| B-12 | References tables of §8.15, §8.17, §8.18, §8.19 | **Sources cited in the body are missing from the tables:** S0127 L30 (§8.15 C5); S0117 L161–177, L211, L242 and S0418 L58–112 (§8.17 C2, C7); S0300 L438–443 (§8.18 C20); S0131 L25, L121, S0991 L381–473 and S0142 L242 (§8.19 C1, C18). All are on the allowed list. | normal | Allowed-list rows checked | Add the rows | — | Tables completed |
| B-13 | Register CON-0227 basis | **The recorded grounds are faults of support only.** W-1 (semantic and invariant owners never differ in the data) shows distinctness is undecided. W-2 (completeness) defeats only a sufficiency the row does not state. The demonstrated defect is in the row's meaning: "R4a is already a split ownership", which reads S0122's "invariant owner" as the enforcer. §8.16 C3 L59 withdraws that reading. | normal | §8.16 L45–59; S0122 per §8.16 | Rebase the basis on the refuted R4a reading. Otherwise W11 would make the row PROVISIONAL | Register L228 only | Basis amended |
| B-14 | §8.12 title and C3 vs §8.11 C6 L64 | **R2 homonym.** "Settles" is defined at §8.11 C6 L64 (an analysis forecloses alternatives its commission kept open). §8.12 L1, L81 and L85 use it in the ordinary sense ("decides a question of fact"). | normal | R2 candidate "settle" | Qualify one of the two uses | — | Amended |

**SEQ order, §8.10–§8.19.** No concept is used before its home. Points noted:
- Glossaries used ahead of their homes are covered: C-5 and C-10 in the 08.00 index glossary; CE*, D and the K-list in Ch. 9.
- The C24 placement in §8.18 is explained (B-40).
- §8.15 C5 L65 uses "reading (ii)" one line before L66 defines it, and the reading is homed at §8.17 C2. This is a forward use inside a settlement note, normal; L66 could come first.
- §8.19 C4 cites C12 forward, inside the section. Acceptable.

## 2. Concept verdicts

Roles are proposed by the W8 criteria, applied in order. "Core" is given only where a settled result names the concept as a premise. All 66 role cells in the copy's register are empty.

**VALIDATED rows: my second verdict**

| ID | Verdict | Reason | Role |
|---|---|---|---|
| 0153 | VALIDATED | S0096 L13–22 states the distinction. The one-direction rule holds | supporting/notation |
| 0208 | VALIDATED | The authority's own words decide on non-realization (S0120 L15, read) | record of the estate |
| 0209 | VALIDATED | S0113 L18 (read); a definitional consequence | record of the estate |
| 0219 | VALIDATED | S0118 L51–53. Force is kept apart (W-12) | supporting/example (of §9.16 R2) |
| 0220 | VALIDATED | S0119 L33 is the source's resolution | record of the estate |
| 0225 | VALIDATED | S0120 L273; a deontic distinction | supporting/notation |
| 0226 | VALIDATED | S0121 L113–115; scoped to the engine | record of the estate |
| 0231 | VALIDATED | S0126 L34 and L73; the bounded review | **core** (premise at §10.1 L55, L91; §10.2 L89, L101) |
| 0232 | VALIDATED | S0127 L119 | supporting/lens (§10.3 L172 excludes it as a process rule) |
| 0239 | VALIDATED | S0131 L33, L130, L160; restated after W-03 | **core** (§9.17 L41, L63, L88: K2-d presupposition) |
| 0240 | VALIDATED, with its premises (one decoder; a byte-preserving medium, §8.19 C6, C15) | S0131 L64–66 | **core** (§9.17 L270) |
| 0242 | VALIDATED | S0133 L9–11, L38; "only" withdrawn | **core** (§10.2.3 L197, "hence no guarantee"); borderline, could be supporting |
| 0245 | VALIDATED, as possibility | S0136 L120 and L149 (quotes found by the tool); S0137 L53, L299: derived from the code. The 23/30 rate is not reproduced | supporting/example (§9.17 L293, a challenge row) |

**PROVISIONAL rows**

| ID | Verdict | Reason | Role |
|---|---|---|---|
| 0154 | PROVISIONAL | One source; the standing reading is Hyp | supporting/lens |
| 0156 | **VALIDATED** (proposed), scoped to its premises (i)–(ii) | Valid as a conditional. Note: if the finding is indexed to recording time u, premise (ii) can be dropped, and the claim then holds even under a "void from the start" annulment | supporting/lens |
| 0158 | PROVISIONAL | Estate policy; one line | supporting/lens (excluded at §10.3) |
| 0178 | PROVISIONAL | An analogy | supporting/viewpoint |
| 0179 | PROVISIONAL | One case under assumptions | supporting/example |
| 0180 | PROVISIONAL; restate per B-02 and B-04 | The attribution clause is confirmed (S0105); the "continuation" is not attested | record of the estate |
| 0181 | PROVISIONAL | Scope stated; falsifier given | supporting/lens |
| 0195 | PROVISIONAL | A faithful report of S0103 L20–38; the gaps are Int | record of the estate |
| 0196 | PROVISIONAL | S0105 L15–19; assumptions stated | supporting/notation |
| 0199 | PROVISIONAL | Hyp; ground ① fails the trivial-solution test | application (C-5) |
| 0200 | PROVISIONAL | Definitions PROPOSED in the estate | supporting/notation |
| 0201 | PROVISIONAL | Two levels are Int | supporting/notation (§10.2 L106 candidate) |
| 0203 | PROVISIONAL | A performer gap | supporting/notation |
| 0204 | PROVISIONAL | S0108 L38–39 | supporting/lens |
| 0206 | PROVISIONAL | The no-link half follows from I-7 by contrapositive; "the first stands until disposed" is estate policy | supporting/lens |
| 0207 | PROVISIONAL | S0108 L7–8 vs S0109 L28 | supporting/lens |
| 0211 | PROVISIONAL | S0114 L19; S0115 L71–76 | supporting/lens |
| 0212 | PROVISIONAL | The §9.18 appeal was withdrawn; boundary test owed | supporting/lens |
| 0213 | PROVISIONAL | The registrar's reading (S0112 L14; S0120 L37, read) | record of the estate |
| 0214 | PROVISIONAL | S0114 L15, L85; scope stated | **core** (§9.18 L93, L112 kinds; §10.2.3 L203) |
| 0215 | PROVISIONAL | S0116 L98–100 is deontic | record of the estate |
| 0216 | PROVISIONAL | S0116 L156–158 | supporting/lens |
| 0217 | PROVISIONAL | Orthogonality not shown | supporting/notation |
| 0221 | PROVISIONAL | Scope: M4 only | **core** (§9.18.5 (iii) L144). Note: §10.3 and §10.5 L185 decline to ground on it |
| 0222 | PROVISIONAL | Partial move; qualification 2 open | supporting/lens |
| 0223 | PROVISIONAL | S0120 L492–616 | supporting/notation |
| 0224 | PROVISIONAL; amend per B-01 | The fork is unresolved | application (C-10 levels) |
| 0228 | PROVISIONAL | One design; a tension with I15 | application |
| 0229 | PROVISIONAL | S0124 L7–9 | supporting/lens |
| 0230 | PROVISIONAL | Three roles shown | supporting/notation |
| 0233 | PROVISIONAL | Figures not reproduced; an interested producer | record of the estate |
| 0236 | PROVISIONAL | Restricted at D-03; see B-07 | supporting/lens |
| 0237 | PROVISIONAL | The detector limb is homed at §9.15 K1 | **core** (law 30 and K1 per §10.3 L172 note; §9.15 L74) |
| 0238 | PROVISIONAL | Three senses | supporting/notation |
| 0241 | PROVISIONAL | Holds by analogy only (W-04) | supporting/lens |
| 0243 | PROVISIONAL | Corollary of K1 | **core** (§9.17 R3, R4 L160–276; §10.4 L110) |
| 0244 | PROVISIONAL | Premise A-16 stated | supporting/lens |
| 0248 | PROVISIONAL | S0136 L49, L84; S0137 L182–186 | application |
| 0249 | PROVISIONAL | Premises stated (A-16) | supporting/lens |

**INVALID rows: the core checked as restated, and the W11 status rule**

| ID | Verdict | Proposed status | Reason | Role |
|---|---|---|---|---|
| 0155 | INVALID | stays INVALID | Refuted reading: identifiers were used (S0092 L83) | as CON-0179 |
| 0157 | INVALID | stays | Refuted (S0100 L105; S0105 L108) | as CON-0180 |
| 0159 | INVALID | stays | Contradicts §1.14.5-3 | as CON-0181 |
| 0197 | INVALID | stays | The identification with the K-list is shown false: bypass and timing are not in it | as CON-0200 |
| 0198 | INVALID | stays | "A definite negative finding" misreads S0102 L522; "refuted" is missing. The "share a definition" ground is stale (B-06) | as CON-0201 |
| 0202 | INVALID | stays | Counterexample: D's targets and application names | as CON-0238 |
| 0205 | INVALID | stays | Counterexample at S0109 L28 | as CON-0207 |
| 0210 | INVALID | stays | One operation, refuted by the source's own candidate trigger. The basis should say "candidate" (B-10) | as CON-0214 |
| 0218 | INVALID | stays | Ground 1 is a demonstrated non sequitur: "not at an instant, so permanently". Ground 2 is not demonstrated (B-01) | as CON-0224 |
| 0227 | INVALID | stays only on the refuted R4a reading | W-1 and W-2 are faults of support (B-13) | as CON-0230 |
| 0234 | INVALID | stays | Countermodel: take-one-side and a truncated tail both leave the sequence dense | as CON-0237 |
| 0235 | INVALID | stays | The same source reads force from form | as CON-0236 |
| 0246 | INVALID | stays | The path form in its meaning is shown to fail (S0137 L322, mkdir) | as CON-0248 |
| 0247 | INVALID | stays | Necessity refuted by an alternative sufficient means (an identity log); the trivial predicate | as CON-0249 |

## 3. Coverage: pointers and open rows

| Pointer or row | Status | Home |
|---|---|---|
| §8.18 header and C4 (a)–(d), C5, C14, W-17 "pending S0300" | resolved | §8.60 C1 L33–41 (checked) |
| §8.18.3 and §8.19.3: the design's acceptance `ae451db9`; OPEN-M6 | **still open** | §8.60 C1 L47 |
| §8.18.3 C15, interpreter recorded | resolved in part | §8.19 C8 L92; §8.60 L45 |
| §8.18.3: identity of the record; the anchor's cut | resolved | §9.17 R1, R2, R4 (CON-0261, CON-0265) |
| §8.18.3: two levels of identity (K5) | open | — |
| §8.19.3: membership at write time | resolved | §9.17 R3 (c), CON-0264 |
| §8.19.3: RD residuals; the plan after AMD5 | resolved as reported | §8.60 L46, L51 |
| §8.19 C18: α reachability | refined | §8.20 C2, C8 (as the text says) |
| §8.10.3: F33 | **resolved in part; pointer missing** (B-08) | §9.11 laws 20a/20b; §10.3 L169 |
| §8.10.3: C7 kernel law; DB-4 | open | BOOK-OUTLINE L156; 08.00 L154 |
| §8.11.3 and §8.12.3: F32; the inheritance channel | open | THEORY-MAP L151 |
| §8.11.3: owner of a bar written by name | open | F35 |
| §8.12.3: bypass and timing in §9.15 | open (nothing found for §9.15 by this search) | — |
| §8.13.3: correction kind for attribution; P-perf; required reference without referent | open | BOOK-OUTLINE L239 |
| §8.14.3: purpose-scoped standing; partition by claim | **resolved in part; no pointer** (B-09) | §9.18.4–.5 |
| §8.14.3: failed read; dispute as mark | open | BOOK-OUTLINE L239 |
| §8.15.3 and §8.17.3: snapshot vs record-up-to-t; E10 fork; force field | open; force answered in part | §8.17 C7 |
| §8.16.3: all items | open | — |
| TODO rows | My commission names none. I opened no TODO file | — |

## 4. R2 (undefined-words tool, scope 08.10–08.19)

The tool found no tier A, B or C candidates in scope. It listed tier D candidates, all judged:

| Word | Judgement |
|---|---|
| settle / settles / settling | **Homonym** (B-14) |
| durable | Homonym, qualified at §8.19 C9. Suggest the qualifier also in §8.17 C4 and §8.18 C8 |
| record-relative | Acceptable as §9.8's s; a pointer would help |
| foreclose / foreclosure | Defined at §8.11 L64 |
| answerability | Defined at §8.12 C5 (S0102 L815) |
| quiescence | Defined in place (§8.19 C2) |
| unbound | Defined at §8.19 C4 (S0136 L356) |
| incumbent | Explained at §8.15 C8 |
| interpreter | Defined by quotation at §8.18 C15 (the book notes the source leaves it undefined) |
| possession | Defined at §8.10 C4 |
| discriminator | S0117's term, quoted |
| self-declaration / self-declared / self-asserted | Defined in context (INV-ATTR-2) |
| canonicaliser, serialisation, byte-verified, conjunctive, granularity, orthogonality | Standard technical terms, explained where used |

Every other in-scope word is ordinary English used in its ordinary sense, with no defect: additively, hardest, loser, repoint, self-falsification, stuck, succeeded, achievable, arose, attesting, conformant, conversion, materialise, outlast, presumed, relocating, conditioned, decision-prep, episode, forbade, forked, lagging, misattribution, reformulated, relocated, self-satisfying, significance, unprovable, writable, arriving, discoverable, travel, ahead, overlooked, unconditionally, waived, associated, delegate, drive, inheritance, promoting, balance, corroborated, formed, provable, released, clearance, overstatement, absorbed, anomaly, invite, presumption, unattested, discriminate, repetition, retroactive, collide, safely, destructive, encoded, loose, diagnosi, likelihood, organisational, recur, outrank, constrained, parsing, unreachable, catch, containing, possibility, self-review, answerable, implicit, precisely, combination, dropping, manifest, offered, bring, grounded, hide, whom, delta, gets, import, mirror, receive, address, amend, credit, answering, inherit, referenced, retraction, raise, read-only, sees, conclude, rationale, anyone, covering, enforcer, using, marker, verifie, amended, honest, implement, bearing, short, scale, told, annotation, exceed, unchecked, begin, erratum, incomplete, differently, disclosure, establishe, slice, universal, falsified, decline, repeated, weaker, meant, violate, parent, snapshot, exercised, missed, select, worked, relie, gloss, eligible, judged, manufacture, violation, opposite, frozen, claimed, prove, reache, original, well, producing, supplied, repeat, branch, everything, perform, deterministic, contradict, judgement, data, problem, plus, asked, govern, quote, produced, route, qualified, exclude, adopt, beside, plain, place, come, once, leave, rest, still, because, keep, agree.

## 5. Coverage of sections

§8.10, §8.11, §8.12, §8.13, §8.14, §8.15, §8.16, §8.17, §8.18 and §8.19 were each read in full, in one read.
- **Source checks** were spot checks, not exhaustive. I read the cited lines of S0099, S0100, S0101 (L218–224), S0105, S0112, S0113, S0114, S0117, S0120, S0138 and S0140.
- **The quote tool** found every bolded quotation in all ten files (0 not found).
- **Not checked line by line:** the "in meaning" paraphrases of S0092–S0098, S0102–S0104, S0106–S0111, S0115, S0116, S0118, S0119, S0121–S0137 and S0139.
- **Mechanical checks:** 711 references resolved, 0 unresolved, 0 duplicates. The tool counts 216 other address forms without checking them (line anchors, external IDs). I did not check them either.

## 6. Out-of-scope observations (one line each)

- THEORY-MAP L152 (F33) lacks the pointer to F36 (b) and §9.11.
- THEORY-MAP L500 lists "partition by claim" as owed, although §9.18 resolves it in part.
- CON-0243 (PROVISIONAL) is a premise of CON-0265 (VALIDATED), whose verdict belongs to §9.17's rotation.
- The R2 tool crashes with a ValueError when `--scope` is given file paths instead of section numbers.

## 7. Summary (15 lines or fewer)

1. §8.10–§8.19 are reliable within their stated scopes, and no finding is critical.
2. Two high findings. B-01: CAP-01's "refutation" of repetition is kept unqualified next to the note that it needs an unshown premise. B-02: CON-0180 still says "continuation", though S0105 marks that NOT ATTESTED.
3. Normal findings are of three kinds.
4. Stale text: B-04, B-05, B-07, B-08, B-09.
5. Attribution: B-03, B-10.
6. Internal contradiction: B-06. Grammar and quantifier: B-11. References tables: B-12. A homonym: B-14.
7. All 14 INVALID rows stay INVALID.
8. Two of them, CON-0218 and CON-0227, hold only on a ground other than the recorded one, so their bases should be amended (B-01, B-13).
9. I propose CON-0156 as VALIDATED, scoped to its premises. All other PROVISIONAL rows stay PROVISIONAL.
10. Proposed core roles: CON-0231, 0239, 0240, 0242, 0243, 0214, 0221, 0237. All other rows are supporting, application or record of the estate.
11. Two pointers to later results are missing (F33; purpose-scoped standing). One item is still open: the design's acceptance.

**Process independence:** independence here is process independence, not personal independence. I saw no other reviewer's report.

## 8. Files opened, and commands and searches run

**Access disclosure**
- **My first listing used a directory listing and a glob over the copy** (`ls $C; ls $C/*/`). The commission forbids this. It showed only the copy's top-level names (`06-theory`, `tmp`, and the files of `06-theory/`). I relied on nothing from it. A minor deviation (A6).
- `ls -la` of the consolidation folder showed the file names COMMISSION-A, C–F and INTEGRATION-COMMISSION. I did not open them.
- The harness saved one large tool output to `/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/16a0ac97-2df1-4d21-8fca-c43f5de5b1e2/tool-results/br40a448q.txt`, outside the repository, and I read it.
- **Nothing I am forbidden to read was reached:** no item-5 file, no git command, no `00-access/` file, nothing sealed.

**Files opened.** Under W = `docs/knowledgeos/knowlegeos_manual_theory_20261018/`, with C = W + `06-theory/manuscript/review/CONSOLIDATION-S0478-S0502/`:
- Review instructions: C `REVIEWER-NOTE.md`, `COMMISSION-B.md`, `SCOPE.md`; W `03-methodology/REVIEWER-INSTRUCTIONS.md`, `03-methodology/WORKING-INSTRUCTIONS-IN-FORCE.md`; W `06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md`.
- Copy, Ch. 8: `chapter_08/08.00-index.md` (L1–60); `08.10`, `08.11`, `08.12`, `08.13`, `08.14`, `08.15`, `08.16`, `08.17`, `08.18`, `08.19` (all in full); `08.60` (L28–48).
- Copy, Ch. 9 and Ch. 10: `09.17` (L41, 63, 88, 270, 293); `09.18` (L136–146, 166); `09.15` (L74); `09.13` (L48); `09.19` (L394); `10.01` (L55, 62, 91); `10.02` (L89, 101, 105, 106, 108, 151, 171, 197, 203, 216); `10.03` (L169, 172); `10.04` (L110); `10.05` (L185).
- Copy, other files: `THEORY-MAP.md` (L115, 151–155); `CONCEPT-REGISTER.tsv` (header and in-scope rows, via awk).
- Tool source headers: W `tmp/tools/undefined_terms.py` (grep), the copy's `tmp/tools/book_search.py` (L1–40), W `tmp/tools/inbound_citations.py` (L1–40).
- `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv`.
- Corpus, cited lines only, all on the allowed list: S0099, S0100, S0101, S0105, S0112, S0113, S0114, S0117, S0120, S0138, S0140.

**Commands.** Tool outputs are in the scratch directory `…/scratchpad/cons-S0478-S0502/B/`. Every tool run used `--root <copy>` where the tool takes it.
- `register_home_check.py`. Result: 242 rows, 0 flags.
- `undefined_terms.py --no-corpus --scope <files>`: crashed. Then a call with `--help` plus `--root`, which ran in full. Then `--scope 08.10-08.19`.
- `corpus_quote_check.py` on the ten section files.
- `mechanical_checks.py --files` on the ten section files.
- `book_search.py`: 66 concept IDs one by one; "C4 \(b\)", "OPEN-M2", "RD-2", "α"; "ae451db9", "OPEN-M6", "\bF33\b", "\bF25\b", "\bF32\b", "DB-4"; "bypass", "purpose-scoped", "failed read", "correction kind|corrects a recorded attribution".
- `inbound_citations.py`: first on 14 phrases (no homes found), then on §8.10 C7, §8.11 C1, §8.15 C2, §8.15 C5, §8.12 C6, §8.17 C7, §8.10 C10, §8.14 C3, §8.17 C5, CON-0180, CON-0218, CON-0224, CON-0198, CON-0236, CON-0227, CON-0210.
- Reading tools: `cat`, `sed -n`, `awk`, `grep -c`, `wc`, `head`, `cut`, on named files only.
- No git command, no `diff` or `cmp`, no recursive search.
