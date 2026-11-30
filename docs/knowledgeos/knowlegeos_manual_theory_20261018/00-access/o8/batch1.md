# O-8 cross-check, batch 1: S0042, S0066, S0081

Read-only comparison of BOOK (manual-theory manuscript) and ALT (chatgpt extraction workspace) against the sources themselves. ROOT = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1`.

Conventions:
- **ALT** locators: `C` = `S<nnnn>-chatgpt.md`, `R` = `R<nnnn>.md`, with line numbers.
- **BOOK** locators: section plus file line.
- **Src** = the corpus source, with line numbers.
- **Beyond-source** = ALT content taken from repository files that are not on CORPUS-ALLOWED.tsv. I did not open those files, so this content cannot be checked against the source. It is counted separately and **not** counted as a BOOK miss.

---

## S0042: `docs/knowledgeos/README.md` (19 lines)

**Files read**
- Source: `docs/knowledgeos/README.md`, L1–19, in full.
- ALT: `research/R0042/S0042-chatgpt.md`, L1–404, in full; `research/R0042/R0042.md`, L1–174, in full. There is no `R0042-chatgpt-review.md`. The `history/` folder was not opened.
- BOOK, window section: `chapter_09/09.03-say-no-and-learn.md`, L1–56, in full. No other manuscript passage cites S0042.

**Note on the window section.** S0042's window section is §9.3 (Window C8), not a Ch. 8 section. The book uses S0042 for one claim only, C5, as a "weak lexical signal".

| # | Idea | ALT | BOOK | Status | Source check | Qualifier | Relevance (ALT-ONLY) |
|---|---|---|---|---|---|---|---|
| 1 | The README declares the canonical documentation root of the KnowledgeOS domain | C L79–87, L117–125; R L107 | §9.3 C5 L41 ("documentation root"; "canonical" not used) | BOTH | Src L1–3 | SAME | — |
| 2 | The root holds documentation classified `scope: product-specific` · `domain: knowledgeos` | C L89–97; R L107 | §9.3 C5 L41 | BOTH | Src L7 (BOOK quote exact) | SAME | — |
| 3 | The owner is the KnowledgeOS domain | C L105; R L107 | §9.3 C5 L41–42 | BOTH | Src L8 | DIFFERENT SCOPE: BOOK L42 reads "owner" as "the owner of the root's layout". Src L8 names the owner of the root; layout ownership is L9. A minor conflation; BOOK's conclusion (a different object from the kernel's owner) is unaffected | — |
| 4 | The internal layout is domain-owned, and changing it needs no ADR amendment (a zone of change without a governance act) | C L107–113, L137–145, L291–293; R L67 (law 8) | — | ALT-ONLY | SUPPORTED, Src L9 | — | THEORY-RELEVANT (weak): it marks a class of change that needs no act, which bears on authority |
| 5 | "Placement is derived, never chosen"; resolve the path, do not hard-code it | C L48–52, L147–159; R L61 (law 2), L108 | — | ALT-ONLY | SUPPORTED, Src L19 | — | THEORY-RELEVANT: it is the source's central principle, and it bears on whether location carries meaning or standing. A real BOOK omission, though the book used the source only lexically |
| 6 | Policy, configuration and resolver are named as three separate references | C L196–221; R L83–89 | — | ALT-ONLY | SUPPORTED, Src L13–17, as pointers only | — | NOT RELEVANT as S0042 states it (tool pointers). R0042's why/what/how reading of the split comes from non-corpus files |
| 7 | The source does not establish enforcement, a resolver contract or validation evidence | C L251–267, L299–315 | — | ALT-ONLY | SUPPORTED by absence (Src L1–19) | — | UNCLEAR: an evidence-status remark, not a theory claim |
| 8 | The S0042 terms classify **documentation**; they are a different object from the kernel and from S0037's "owner", so they are at most a lexical signal of the F14 homonyms | — | §9.3 C5 L42 | BOOK-ONLY | PARTLY: Src L1 ("Documentation Root") supports "documentation". The comparison with S0037 and F14 cannot be checked here | — | — |
| 9 | Three spaces and two maps: classify is a judgement, place is a computation, and the reverse direction (location to classification) is forbidden | R §2 L27–41 | — | ALT-ONLY, mostly beyond source | PARTLY: Src L7, L17 and L19 together support "location is computed from classification". "Classify is a judgement" and "reverse forbidden" are not in S0042; R cites [2–5] | — | THEORY-RELEVANT |
| 10 | Laws 3, 4, 7 and 11: location is never evidence; identity is independent of location; PENDING ("do not guess"); never a copy | R L62–70; R §5 L74–79 ("authority belongs to the record, not the address") | — | ALT-ONLY, beyond source | NOT IN S0042. R cites the ADR, the YAML, the PHP resolver and ES-005 [2–5], none of them on CORPUS-ALLOWED | — | THEORY-RELEVANT, but not a miss for S0042 |
| 11 | Laws 5, 6, 9 and 10 (domains as data; first match wins; three concerns; existence by artifact), the scope, maturity and steward attributes, the placement litmus, and the resolver contract and current rules | R §3, L64–69, §6 L91–99 | — | ALT-ONLY, beyond source | NOT IN S0042 (Src L17 shows only the `--scope` and `--domain` flags) | — | mostly NOT RELEVANT (mechanism); the litmus is UNCLEAR |
| 12 | Contradictions between the ADR, the configuration and ES-005; "derived, never chosen" is not enforced; the mechanism rests on a proposal | R §8 L118–132 | — | ALT-ONLY, beyond source | NOT checkable (non-corpus files) | — | UNCLEAR. "Holds by discipline, not by construction" would be relevant if verified |

**Counts, S0042**
- BOTH: 3.
- ALT-ONLY within the source: 4 (relevant 2: #4, #5; not relevant 1: #6; unclear 1: #7).
- ALT-ONLY beyond the source: 4 rows (#9–12), not counted as BOOK misses.
- BOOK-ONLY: 1.
- Qualifier mismatches: 1 DIFFERENT SCOPE (BOOK, #3); 0 ALT STRONGER; 0 BOOK STRONGER.

**Errors, S0042**
- **ALT (ChatGPT).** Its §5 L163–174 reconstruction is labelled [A] (source evidence) but is its own composition. R0042 L160 flags this correctly. C §14 L375–383 is headed "Related corpus documents", but none of the three files is on CORPUS-ALLOWED (I verified this by grepping the list). R0042 L161 flags this correctly.
- **ALT (R0042).** The title and §1–§10 present a "complete theory" as the theory of S0042, but most of it rests on four non-corpus files. The file states this (L11, L174), so it is disclosed, not hidden. Still, a reader of R0042 alone would over-attribute: about 8 of the 11 "laws" are not in S0042.
- **BOOK.** The minor owner/layout conflation (#3). The locator "L7–8" is correct.

**Which process does better here**
- ALT (ChatGPT) gives the faithful, complete reading of S0042 itself: all of its ideas are present, with correct locators.
- ALT (R0042) extracts a rich, theory-relevant placement model, but from dependencies outside the corpus. Its value cannot be checked against S0042.
- BOOK is deliberately minimal. It records only the classification line and correctly refuses to read it as evidence about the kernel. It misses the source's one substantive principle (#5) and the act-free layout zone (#4).

---

## S0066: `docs/knowledgeos/developer_guide/developer-guide-set-up-ai-agents-with-knowledgeos.md` (918 lines)

**Files read**
- Source: L1–918, in full (blank lines filtered from L330–918).
- ALT: `research/R0066/S0066-chatgpt.md`, L1–918, in full (blank lines and the CSS dump at L113 skimmed); `research/R0066/R0066.md`, L1–174, in full. There is no `R0066-chatgpt-review.md`.
- BOOK, window section: `chapter_06/06.06-agent-harnesses-linked-not-copied.md`, L1–103, in full.
- BOOK, other citing passages:
  - `chapter_06/06.07…md`, L13, L64, L104, L120 (whole file read under S0081);
  - `chapter_10/10.04-context-map.md`, L37–41, L70–73, L106–109;
  - `chapter_08/08.100-…md`, L36–40;
  - `chapter_01/TODO.md`, L24.

| # | Idea | ALT | BOOK | Status | Source check | Qualifier | Relevance (ALT-ONLY) |
|---|---|---|---|---|---|---|---|
| 1 | Navigate and consume KnowledgeOS; do not copy it into the harness. "Linked, not copied"; a copy "creates a competing source of truth" | C §3 L119–141; R L21, L47 (law 3) | §6.6 C1 L38 | BOTH | Src L5, L105–107, L142, L146, L916 | SAME on the source statement. Interpretations diverge: R §4 L77 says "a copy is a fork of authority" (every copy), while BOOK C1 L40 restricts the rule to copies used as authoritative (CON-0139 invalid as stated). The source states the rule unconditionally (L107), so the BOOK restriction is a marked Ded, not a misreading | — |
| 2 | One project engineering truth, several harnesses; the contracts "must reference the same engineering truth" | C L37–68; R L36, L45 | §6.6 C2 L46 | BOTH | Src L49, L263–265 | SAME | — |
| 3 | Two responsibilities: execution belongs to the harness, engineering knowledge to KnowledgeOS | C §2 L72–117; R §2 L25–30 | §6.6 C9 L77 | BOTH | Src L55–83 | SAME | — |
| 4 | The harness/knowledge line is blurred inside the source: the authority statement, the process steps and the stop conditions are written into the contract | — | §6.6 C9 L77 | BOOK-ONLY | PARTLY. Src L59–68 itself assigns "what process to follow" and "when it must stop" to the harness, so process steps and stop conditions in the contract fit the source. Only the authority statement (L286–287) and the DDD mindset (L332–334) cross the line. BOOK overstates | — | — |
| 5 | Direction: harness → KnowledgeOS → truth; "Never reverse this relationship" | C L111–117; R L32, L46 (law 2) | §6.6 C8 L73–74; §10.4 L39, L72 (R19), L108 | BOTH | Src L87–99 | SAME (BOOK adds "Scope: S0066 gives the direction as a rule") | — |
| 6 | Inconsistent placement of KnowledgeOS: above the engineering truth (§1–§2) and also inside it (§23) | R §6 L109 | — | ALT-ONLY | SUPPORTED: Src L21–25 and L92–96 against L892–894 | — | THEORY-RELEVANT: is KnowledgeOS the truth or the way to it? This bears on the canonical home and on authority. A BOOK miss |
| 7 | One entry point: the harness holds a pointer to the portal; "do not guess which documentation is authoritative" | C §4.1 L145–165; R L48 (law 4) | §6.6 C1 L43 (the pointer, L178) | BOTH | Src L152–178 (no-guess rule at L162) | SAME; BOOK omits L162 | — |
| 8 | A path pointer is a live reference; the source does not say how the agent learns that the target changed, so the distribution problem of §9.5 stays open | — | §6.6 C1 L43; open question L82 | BOOK-ONLY | SUPPORTED by absence (Src L105–178 has no change-detection mechanism) | — | — |
| 9 | Standing harm versus currency harm; copied scripts are second implementations of a rule | — (C §8 L363–386 has the script point) | §6.6 C1 L41 | BOTH (scripts); BOOK-ONLY (harm split, a Ded) | SUPPORTED, Src L473–509 ("multiple implementations of the same engineering rule", L509) | SAME | — |
| 10 | Shared, agent-neutral scripts: one implementation per rule | C §8 L363–386; R L55 (law 8) | §6.6 C1 L41 | BOTH | Src L471–509 | SAME | — |
| 11 | The operating contract has five parts (identity, authority, navigation, operating behaviour, safety) and a ten-step process | C §5 L196–254; R L49 (law 5) | (§6.6 C9 L77 cites L281–326 only as evidence of the blur) | ALT-ONLY | SUPPORTED, Src L269–326 | — | NOT RELEVANT: harness-configuration detail. The "Authority" part is covered by #13 |
| 12 | Authority hierarchy (KnowledgeOS/Governance → … → Verification), against implementation treated as architectural authority (the bounded-context anti-pattern) | C §7 L321–361; R L50 (law 6), L78 ("implementation can never promote itself") | §6.6 C3 L51–54; TODO T1-01 (S0066 L415, "sense c") | BOTH | Src L415–467 | ALT STRONGER. R presents "Authority flows down, never up" as a law. The source frames it as "The agent should operate under an explicit hierarchy" (L417), and BOOK C3 L54 marks it "a source proposal", asking whether it is an author's ranking or an enacted precedence. R does qualify the guide's standing elsewhere (§6 item 8), so the overstatement is local | — |
| 13 | "Authority" homonym at the top node: KnowledgeOS/governance "establish engineering authority" means canonical home, not standing conferred by an act | — | §6.6 C3 L53; §6.7 C6 L64; TODO L24 | BOOK-ONLY | SUPPORTED as a reading of Src L286–287 and L420 (the source uses "authority" for knowledge sources). The homonym classification is BOOK's own Int | — | — |
| 14 | A linear order does not settle every conflict | R §6 item 5 L110; C §20.2 L811–812 | §6.6 C3 L54; open question L84 | BOTH | SUPPORTED by absence (Src L417–433 gives no conflict rule) | DIFFERENT SCOPE: ALT means conflicts between records of the same kind (two ADRs); BOOK means whether a total order of authorities is sound (§3.8, four orders) | — |
| 15 | The guide's own standing: it opens as an AI reply and has no adopting act, so its rules are proposals | R §6 item 8 L123 | §6.6 lineage L11 | BOTH | SUPPORTED, Src L1 | SAME (R adds a Decision Model quote from a non-corpus file) | — |
| 16 | Start from the responsibility and boundary, not the class; the DDD ownership questions; constructs "only where the existing domain model supports" them | C §6 L256–319; R L51–54 (law 7) | (§6.6 C4 cites L338–358 only for the normative order) | ALT-ONLY | SUPPORTED, Src L330–411 (qualifier at L399) | — | UNCLEAR: an engineering method, though "who owns the invariant" touches ownership |
| 17 | Harnesses are peers; do not modify the first agent's harness; agent-specific machinery stays in its own harness | C §9 L388–426; R L56 (law 9) | §6.6 C2 L46, L48 | BOTH | Src L513–571 | SAME | — |
| 18 | Using KnowledgeOS ≠ changing it; changes are governed separately; identifying missing knowledge is permitted | C §10 L428–461; R L57 (law 10) | §6.6 C6 L65–66 | BOTH | Src L576–598 | SAME | — |
| 19 | Nine stop conditions, then the protocol (identify, cite, explain, stop, ask) | C §11 L463–497; R L58 (law 11), L79 | §6.6 C9 L78 | BOTH | Src L602–640 | SAME on content. The interpretations differ: ALT reads "stopping is a feature"; BOOK reads the conditions as the refusal half only and the protocol as the only must-do | — |
| 20 | Authorized, implemented, verified and completed are separate states; proposal ≠ approval; code exists ≠ authorized; tests pass ≠ completed | C §12 L499–524; R L59–65 (law 12) | §6.6 C4 L57–58; §8.100 L38 | BOTH | Src L644–673 | SAME. BOOK omits "proposal ≠ approval" (L660–662). BOOK alone adds the descriptive/normative point (the source also orders the states as a norm, L338–358, L417–433). Both process map the states to act / occurrence / evidence / closure kinds (ALT via C L522) | — |
| 21 | Agent memory is not authoritative truth; six questions for any state artifact; do not migrate memory before ownership is established | C §13 L526–559; R L66 (law 13) | §6.6 C5 L61–62 | BOTH | Src L677–704, L851–853 | SAME. The source has "automatically" at L681 and is unqualified at L853. BOOK adds CON-0140 (the questions as a candidate attribute list), marked Hyp | — |
| 22 | Read-only cold-boot qualification after installation | C §14 L561–595; R L67 (law 14) | — | ALT-ONLY | SUPPORTED, Src L708–734 | — | UNCLEAR: onboarding procedure. It touches "evidence before acting" only loosely |
| 23 | Independent verification: the harness maker is not the only reviewer | C §15 L597–621; R L67 | §6.6 C7 L69–70 | BOTH | Src L738–763 | SAME (BOOK adds that "another agent" may share the first agent's model) | — |
| 24 | The definition of done, grouped into four kinds of checkable property | C §18 L683–725; R L69–73 | — | ALT-ONLY | SUPPORTED, Src L859–883 (the grouping is ChatGPT's) | — | NOT RELEVANT: a checklist |
| 25 | Principles without mechanisms: no permission enforcement, script versioning, cold-boot protocol, reviewer-independence criterion, state model, change workflow or failure classification | C §20.2 L805–824; R §6 item 6 L111–118 | (BOOK #8 for change detection only) | ALT-ONLY | SUPPORTED by absence | — | UNCLEAR: mostly operational. "No change workflow" and "no reviewer-independence criterion" lean relevant |
| 26 | Hexagonal reading: the truth is the core, harnesses are adapters; "execution is replaceable, authority is not" | R §2 L38–41, §8 L138 | §6.6 C2 L47 ("an analogy for several applications on one kernel, and no more"; not K3) | BOTH (as interpretation) | PARTLY: Src L563 ("peer execution adapters"), L918 ("evolve independently") | ALT STRONGER: it asserts the pattern; BOOK restricts it to an analogy because the harnesses share one worktree | — |
| 27 | "An agent executes; it never becomes the authority it executes" (AI evaluates, governance decides) | R §4 L81–86 | (§6.6 C3 Ded A1, implementation confers no standing) | ALT-ONLY (the main support is beyond source) | PARTLY: Src L435, L847–849 ("Do not make Claude/Codex the owner of project architecture"). The decision-principle quotes come from non-corpus files [5, 6] | — | THEORY-RELEVANT |
| 28 | Repository realisation and contradictions: the Codex bootstrap uses a `.claude/` script; project state comes from `.claude/CONTEXT.md`; AGENTS.md copies the Session Completion template; the top of the hierarchy rests on PROPOSED/DRAFT documents | R §5 L88–97, §6 items 1–3 and 7 | — | ALT-ONLY, beyond source | NOT checkable (AGENTS.md, .codex, STANDARDS_INDEX and the Decision Model are not on CORPUS-ALLOWED) | — | mostly NOT RELEVANT (repository facts). Item 7 (the hierarchy top is unadopted) would be relevant |
| 29 | Harnesses are not independent applications: one worktree and one git identity, so not a case of K3 | — | §6.6 C2 L47 | BOOK-ONLY | PARTLY: Src L44 and L911 ("SAME CODEBASE"). "One git identity" comes from §6.5, not S0066 | — | — |
| 30 | The recommended layout lists `docs/` twice | R §6 item 9 L124 | — | ALT-ONLY | SUPPORTED, Src L785, L800 | — | NOT RELEVANT |

**Counts, S0066**
- BOTH: 17 (#1, 2, 3, 5, 7, 9, 10, 12, 14, 15, 17, 18, 19, 20, 21, 23, 26). #9 counts as BOTH for the scripts point; its harm split is BOOK-only.
- ALT-ONLY within the source: 8 (#6, 11, 16, 22, 24, 25, 27, 30): relevant 2 (#6, #27); not relevant 3 (#11, #24, #30); unclear 3 (#16, #22, #25).
- ALT-ONLY beyond the source: 1 row (#28).
- BOOK-ONLY: 4 (#4, #8, #13, #29).
- Qualifier mismatches: ALT STRONGER 2 (#12, #26); BOOK STRONGER 0; DIFFERENT SCOPE 1 (#14).

**Errors, S0066**
- **ALT (ChatGPT).** C L41 gives a bold "thesis", "KnowledgeOS and the project engineering system establish engineering authority". It is not in the source. Src L286–287 lists KnowledgeOS, governance, architecture, DDD principles, approved ADRs and approved designs; "the project engineering system" occurs only in the ownership context (L83). This is a paraphrase presented as the thesis.
- **ALT (ChatGPT).** C L33 ("execution tools are replaceable") is interpretation inside the reconstruction section. The source says "evolve independently" (L918).
- **ALT (R0066).** Law 6 drops the "should" (#12). The Sources table counts dependencies as essential after the fact; R L172 discloses this.
- **BOOK.**
  - C9 overstates the blur (#4).
  - `chapter_01/TODO.md` L24 cites "S0066 L415" for the hierarchy. L415 is the heading; the hierarchy is at L417–433. A minor locator issue.
  - All other §6.6 locators that I checked are correct: L5, L49, L99, L142, L146, L178, L265, L286–287, L420–435, L509, L555, L583–598, L594, L606–616, L621–629, L649–671, L686–691, L740–742, L853.
  - The file time "2026-08-17 16:17Z" matches the TSV timestamp 1786983422.

**Which process does better here**
- ALT (ChatGPT) gives the most complete, section-by-section reconstruction, with correct locators throughout. It covers every operational element.
- ALT (R0066) adds the one theory-relevant source-internal inconsistency that BOOK missed (#6: where KnowledgeOS sits) and the guide's provenance, which BOOK also has.
- BOOK is stronger on theory. It qualifies "linked, not copied" (restricted form, two harms, the live-pointer distribution gap), separates the senses of "authority", refuses to over-read the harnesses as K3, and states the descriptive versus normative order of the four states. It skips the onboarding and procedure material, by design.

---

## S0081: `docs/knowledgeos/architecture/README.md` (12 lines)

**Files read**
- Source: `docs/knowledgeos/architecture/README.md`, L1–12, in full.
- Companion files. Both processes treat the five files as one set, and all are on CORPUS-ALLOWED:
  - S0083 `01-system-context.puml` (27 lines);
  - S0086 `02-container-architecture.puml` (38 lines);
  - S0085 `03-component-knowledgeos.puml` (39 lines);
  - S0084 `04-contract-neutrality-fact-model.puml` (25 lines);
  - all read in full.
- ALT: `research/R0081/S0081-chatgpt.md`, L1–677, in full (CSS lines skipped); `research/R0081/R0081.md`, L1–340, in full. There is no `R0081-chatgpt-review.md`. `history/R0081-v1.md` and `diagrams/*.png` were not opened.
- BOOK, window section: `chapter_06/06.07-a-platform-drawn-without-its-kernel.md`, L1–123, in full. Other S0081 hits: `chapter_01/01.99-change-log.md` L47, which only names a review folder and is not substantive.

**Note on scope.** S0081 itself carries 3 ideas (#1–#3). The rest of the table compares the processes on the set (S0083–S0086) because both window and ALT record treat the set as S0081's content. The set rows are marked "set".

| # | Idea | ALT | BOOK | Status | Source check | Qualifier | Relevance (ALT-ONLY) |
|---|---|---|---|---|---|---|---|
| 1 | The set is a proposal "until the corresponding PO/ARB decisions are accepted into the authoritative model" | R L15; C §7 L637–656 | §6.7 C1 L26–27 | BOTH | S0081 L3 | SAME. BOOK adds that the files do not say which acts these are, whether any exist, or where "the authoritative model" is. ALT (ChatGPT) adds "not ratified" | — |
| 2 | Origin given only as "the KnowledgeOS / AI Engineering Platform discussions"; who drew the files is not shown; one line of support, so agreement between views is consistency, not confirmation | C L643 (origin restated only) | §6.7 lineage L5 | BOOK-ONLY (authorship and independence point) | SUPPORTED, S0081 L3 | — | — |
| 3 | The fourth diagram is not a classical C4 level; it is a detail view of the L3→L5 contract-neutrality boundary | R finding 12 L105; C §3 L296–298 | — | ALT-ONLY | SUPPORTED, S0081 L10, L12 | — | NOT RELEVANT: notation status |
| 4 | (set) AI executes, humans authorise: PO/ARB is the human decision authority; KOS bootstraps and constrains AI; AI executes under grants | R L17–20 ([D] "Authority … never flows from the AI"); C L50–52 | §6.7 C4 L46–53; C5 L60 | BOTH | S0083 L5, L16, L23–24 | ALT STRONGER. R [D] asserts "never". BOOK C4 concludes the views are ambiguous about where the act happens and who holds authority, since the Governance Engineer also holds "Authority" (S0083 L6) | — |
| 5 | (set) The PO/ARB arrow targets a different element in each view | R finding 3 L73–76; v2 relates PO to the system | §6.7 C4 L47–52 | BOTH | S0083 L16, S0086 L20, S0085 L22 | ALT STRONGER. R treats it as a defect to correct; BOOK (b) notes it may be a notation artefact (persons relate to containers and components at C4 L2/L3) | — |
| 6 | (set) "Governance Communication" is a person in the context view and a capability elsewhere | R finding 1 L71 ("it is a capability") | §6.7 C6 L65 ("a role and a capability carry one name") | BOTH | S0083 L7; S0086 L10; S0085 L16 | ALT STRONGER: R decides that the person reading is wrong; BOOK records a homonym. The source permits either (L7 describes a communication role) | — |
| 7 | (set) The system boundary differs between views: the repository is external (S0083), the store is outside (S0085), the estate is inside (S0086); the AI runtime is external in two views, while S0086 types "Session Orchestration" as "Agent runtime" | R finding 5 L80 (Agent-runtime duplication only) | §6.7 C2 L32–34; §6.7.4 L98 | BOTH (AI runtime); BOOK-ONLY (repository/estate boundary) | SUPPORTED: S0083 L13–14; S0085 L19–20; S0086 L15, L17 | SAME on the AI-runtime part | — |
| 8 | (set) The three C4 views draw no kernel/application partition; S0084 draws an adapter/core line | — | §6.7 C2 L36–38 | BOOK-ONLY | SUPPORTED: S0083/S0085/S0086 have no partition; S0084 L7–8 | — | — |
| 9 | (set) Grants and handoffs have two homes in the container view and one in the component view; policy has two places | R finding 7 L84–89 (as naming drift: "Governance Engine becomes Workflow Engine"); R "Across the levels" L93–100; C §5.3 L527–546 | §6.7 C3 L41–44 | BOTH (different framing); BOOK-ONLY (policy in two places) | SUPPORTED: S0086 L9, L15, L29–30, L35; S0085 L10 | DIFFERENT SCOPE. ALT reads one renamed element and merges Governance and Workflow Engine in v2 (marked hypothesis). BOOK reads one capability with two writers (S0086 L9 and L15 both carry grants and handoffs). R's "becomes" mapping is not stated in the source | — |
| 10 | (set) The state model is undeclared: which recorded state is authoritative is not said | R L93–100; C §5.5 L558–579 | §6.7 C6 L63–64 ("authoritative" = canonical source of a state, not standing) | BOTH | S0086 L30, L35; S0085 L26, L32 | DIFFERENT SCOPE: ALT asks which store is authoritative; BOOK reads "authoritative" as a homonym | — |
| 11 | (set) Relation labels mix data flow, control, authority and use, so the direction law needs a partition and typed relations (CON-0147) | — | §6.7 C5 L55–60 | BOOK-ONLY | SUPPORTED: S0085 L28, L32; S0083 L16, L23–24; S0086 L26 | — | — |
| 12 | (set) Verification never reaches acceptance; "preserves role separation" has no enforcing relation, so producer ≠ verifier has a role but no mechanism | R L22–25 and C §5.1 D present separation as a strength; C Q21–Q23 L621–624 ask about guarantees and acceptance only | §6.7 C8 L78–81 | BOOK-ONLY (ALT has only questions) | SUPPORTED: S0085 L22–36 and S0086 L20–35 contain no verification/review → governance/workflow relation | ALT STRONGER on role separation (R L22–25 presents it as achieved) | — |
| 13 | (set) The lifecycle has no REJECT, REVOKE, SUPERSEDE or RETRACT; ACCEPT has no negative | R L27–30 lists the lifecycle as a feature; C Q12 L604 ("How are permissions revoked?") | §6.7 C9 L84–85 | BOOK-ONLY (ALT partial) | SUPPORTED, S0086 L9 | — | — |
| 14 | (set) Contract neutrality: L0–L5 layers; "Metric alone is insufficient"; "Qualifier kind is preserved, not inferred from final metric" | R L41–52, L64; C §3 L294–422 | §6.7 C7 L68–75 | BOTH | S0084 L7–11, L21–22 | ALT STRONGER. R [D] generalises to "every derived value must stay traceable to the facts it was derived from"; C says "the metric is downstream of preserved facts". BOOK refutes its own general form (CON-0146 invalid as stated) and restates exactly: an output check confirms only when the fibre is a singleton, intermediate levels are sufficient but not necessary, and a property is readable when it is constant on fibres. The source supports only the two local constraints (L21–22) | — |
| 15 | (set) S0084 is a specification of a contract that was not implemented | (R and C: the set is a "proposal" only) | §6.7 C7 L69 (via S0079 L32) | BOOK-ONLY | NOT checkable here (S0079 not opened). S0081 L3 supports "proposal" | — | — |
| 16 | (set) The L3 facts include stable identity, method identity and determinability; who declares the expectations is not stated | C §3.2 L346–358 (attributes) | §6.7 C7 L76 | BOTH (attributes); BOOK-ONLY (who declares) | SUPPORTED, S0084 L8, L11 | SAME | — |
| 17 | (set) The conformance arrows are ambiguous about what is checked against what; the invariants are drawn as `Rel_U` relations | R findings 10–11 L103–104 | — | ALT-ONLY | SUPPORTED, S0084 L18–22 | — | NOT RELEVANT: notation |
| 18 | (set) The platform is defined as a "Governed engineering operating system for evidence, architecture, implementation, verification and knowledge lifecycle" | C §2.1 L37–41 | §6.7 C2 L35 | BOTH | S0083 L12 | SAME | — |
| 19 | (set) Axes: authority, knowledge, engineering, assurance, plus coordination and persistence; "consistent at the level of concerns" | R L54–62; C §4.2–4.4 L435–470 | (§6.7 C2 L36 instead splits kernel candidates from application candidates, Hyp) | ALT-ONLY | PARTLY: it is a reconstruction (C L455 says so) | — | UNCLEAR: it partitions concerns, but it is not a kernel/application test |
| 20 | (set) The component view decomposes the whole platform, not one container | R finding 6 L83 | §6.7 C3 L44 | BOTH | S0085 L7 | SAME | — |
| 21 | (set) Further C4 notation defects: most "containers" are capabilities; the Composition Root is C4 L4; the workbenches disappear at L3; no people except PO/ARB in the component view; the roles are modelled twice (roles produce, and AI executes) | R findings 2, 4, 7 (part), 8, 9 L72, L79, L88–91; C §5.4 L548–556 (workbenches) | — | ALT-ONLY | SUPPORTED: S0086 L9–17; S0085 L5, L8; S0083 L19–20, L24 | — | NOT RELEVANT (notation), except "roles modelled twice" (who acts: a human role or an AI session), which is UNCLEAR |
| 22 | (set) What the set does not establish: enforcement, contracts, persistence consistency, security, failure handling, verification standards, contract-neutrality details | R §4 L289–298; C §5.2 L506–525, §6 Q1–31 | (open questions §6.7.3 L89–93, partial) | ALT-ONLY | SUPPORTED by absence | — | UNCLEAR: enforcement and verification standards lean relevant; security and failure handling are NOT RELEVANT |
| 23 | (set) Optimised v2 diagrams with a correction/decision status table | R §3 L107–287 | — | ALT-ONLY | Not source content (RPA proposal; R marks "proposed" and "hypothesis" correctly) | — | NOT RELEVANT |
| 24 | (set) "AI inside the system" (§0.2) against "AI runtime outside": no tension, because the sense of "AI" is not stated | — | §6.7 C2 L37 | BOOK-ONLY | SUPPORTED as far as the set goes (S0083 L14; S0086 L15) | — | — |

**Counts, S0081** (README rows #1–3 and set rows #4–24)
- BOTH: 11 (#1, 4, 5, 6, 7, 9, 10, 14, 16, 18, 20). README only: 1 (#1).
- ALT-ONLY: 6 (#3, 17, 19, 21, 22, 23): relevant 0; not relevant 4 (#3, #17, #21, #23); unclear 2 (#19, #22). Within #21, the "roles modelled twice" item is unclear. README only: 1, not relevant (#3).
- BOOK-ONLY: 7 (#2, 8, 11, 12, 13, 15, 24), plus the BOOK-only halves of #7, #9 and #16. README only: 1 (#2).
- Qualifier mismatches: ALT STRONGER 5 (#4, #5, #6, #12, #14); BOOK STRONGER 0; DIFFERENT SCOPE 2 (#9, #10).

**Errors, S0081**
- **ALT (ChatGPT).**
  - C L284 calls the L2 store "Knowledge / Workflow Store". S0086 L17 says "Estate". R0081 L320 is correct.
  - C L390 calls the constraints "two undirected constraints". They are directed `Rel_U` (S0084 L21–22). R0081 L319 is correct.
  - There are no `[S008x Lnnnn]` locators anywhere in C (grep count 0). R0081 L318 is correct.
- **ALT (R0081).**
  - L23 lists Governance among "the producing roles". S0083 L6 and L17 give it authority, lifecycle, grants and acceptance, not production. PARTLY supported.
  - Finding 7 states "Governance Engine becomes Workflow Engine" as a fact. The correspondence is ALT's assumption; S0086 L15 also carries grants and handoffs in Session Orchestration.
  - The [D] generalisation in #14 is marked as interpretation, so it is not an outright error, but it is stronger than the source.
- **BOOK.**
  - All set locators I checked are correct: C1–C9 and §6.7.4.
  - The lineage gives file times "16:27–16:32" on 2026-08-18. The TSV timestamps convert to 14:27:48Z (S0081) … 14:32:19Z (S0084), so BOOK's times are apparently UTC+2 with no zone marked. §6.6 writes "16:17Z" in UTC, so the two sections are inconsistent in time notation. This is minor.

**Which process does better here**
- ALT (R0081) is strongest on C4 notation (container versus capability, decomposition, naming traceability) and produces repair proposals with an honest status table. Most of that is not theory-relevant.
- ALT (ChatGPT) gives a complete inventory and a long list of open questions, but no locators and two small misreadings.
- BOOK is stronger on every theory-relevant point. It finds the missing kernel/application partition, the relation-type mixture that blocks the direction law, verification never reaching acceptance, the lifecycle with no refusal or withdrawal verbs, and an exact (fibre) statement of what an output-only check can confirm. It consistently keeps qualifiers that ALT drops (notation artefact, homonym rather than error, analogy rather than pattern).

---

## Overall summary (S0042, S0066, S0081)

- **Coverage of source-internal ideas.** ALT, mainly the ChatGPT files, is near-exhaustive. BOOK is selective, as designed.
  - S0042: BOOK uses 2 lines lexically.
  - S0066: BOOK shares 17 of the 25 source-internal ideas that ALT has.
  - S0081 set: BOOK shares 11 ideas and adds 7 of its own.
- **Theory-relevant ideas that only ALT has, and that are in the source:** 4 in total.
  - S0042 #4 and #5. "Placement is derived, never chosen" is the clearest BOOK omission, though the book read S0042 only for its classification line.
  - S0066 #6 (KnowledgeOS is both above and inside the engineering truth) and #27 (partly).
  - None for S0081.
- **Theory content that only BOOK has:** 12 ideas, all supported or partly supported by the sources. Among them:
  - the live-pointer distribution gap;
  - the "authority" homonym;
  - not-K3;
  - the missing partition and typed relations;
  - verification not reaching acceptance;
  - the missing refusal verbs;
  - the fibre statement.
- **Qualifiers.** ALT is STRONGER 7 times (S0066: 2; S0081: 5). BOOK is never stronger. There are 4 DIFFERENT SCOPE cases (S0042: 1, BOOK; S0066: 1; S0081: 2).
  - ALT's typical pattern: it turns a source recommendation, a diagram label or a two-line constraint into a "law" or a general principle (law 6; the [D] "never flows from the AI"; "every derived value must stay traceable"). It also decides an ambiguity (person versus capability) that BOOK records as open.
- **Beyond-source content.** R0042 and R0066 draw heavily on non-corpus repository files: the ADR, the YAML, the PHP resolver, ES-005, AGENTS.md, .codex, STANDARDS_INDEX and the Decision Model. Both disclose this. Still, for S0042 most of R0042's "theory" (8 of its 11 laws) is not in the source and cannot be checked under the access rules. It must not be read as S0042's content. R0081 stays within the corpus set.
- **Errors.**
  - ALT: 6. ChatGPT: [A] mislabel and "corpus documents" heading (S0042); thesis paraphrase (S0066); "Store" misname, "undirected" and no locators (S0081). R records: "becomes" mapping and Governance as a producing role (S0081). Most of the ChatGPT errors were already caught by the R records.
  - BOOK: 4, all minor. Owner/layout conflation (S0042); C9 blur overstated and an L415 heading locator (S0066); inconsistent time-zone notation (S0081).
  - Every BOOK locator I checked was correct.

---

## Files opened (all under ROOT unless absolute)

1. `docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv` (grep only, rows S0042, S0066, S0081, S0083–S0086, plus a dependency-path check)
2. `docs/knowledgeos/README.md` (S0042)
3. `docs/knowledgeos/developer_guide/developer-guide-set-up-ai-agents-with-knowledgeos.md` (S0066)
4. `docs/knowledgeos/architecture/README.md` (S0081)
5. `docs/knowledgeos/architecture/01-system-context.puml` (S0083)
6. `docs/knowledgeos/architecture/02-container-architecture.puml` (S0086)
7. `docs/knowledgeos/architecture/03-component-knowledgeos.puml` (S0085)
8. `docs/knowledgeos/architecture/04-contract-neutrality-fact-model.puml` (S0084)
9. `docs/knowledgeos/knowledgeos_theory_extraction_chatgpt_20261127/research/R0042/S0042-chatgpt.md`
10. `…/research/R0042/R0042.md`
11. `…/research/R0066/S0066-chatgpt.md` (through a tool-output file, `/home/nab-raj.roshyara@dg-nexolution.de/.claude/projects/…/tool-results/b2l14p320.txt`, which is my own command output)
12. `…/research/R0066/R0066.md`
13. `…/research/R0081/S0081-chatgpt.md`
14. `…/research/R0081/R0081.md`
15. `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/manuscript/chapter_09/09.03-say-no-and-learn.md`
16. `…/manuscript/chapter_06/06.06-agent-harnesses-linked-not-copied.md`
17. `…/manuscript/chapter_06/06.07-a-platform-drawn-without-its-kernel.md`
18. `…/manuscript/chapter_10/10.04-context-map.md` (L37–41, L70–73, L106–109)
19. `…/manuscript/chapter_08/08.100-…md` (L36–40)
20. `…/manuscript/chapter_01/TODO.md` (L24)
21. `…/manuscript/chapter_01/01.99-change-log.md` (L47, context around the S0081 mention)
22. `docs/knowledgeos/knowlegeos_manual_theory_20261018/06-theory/RESEARCH-PURPOSE.md` (L1–80)

ALT folders listed (`ls`), with contents not opened: `R0042/history/`, `R0066/` (no extra files), `R0081/history/`, `R0081/diagrams/`. Nothing under chronological-read, 00-access, review/, or SEALED/HOLDOUT/QUARANTINE/P3B/_batch_input/knowledge_tranfer paths was opened. No non-corpus dependency file was opened.

## Commands run (summary)

1. `grep -P "\tS00(42|66|81|83|84|85|86)\t" CORPUS-ALLOWED.tsv`; `ls` of the research root and of R0042, R0066, R0081.
2. `wc -l` and `cat -n` of the three sources.
3. `cat -n` of S0042-chatgpt.md and R0042.md.
4. In the manuscript folder: `ls`; `grep -rn --include=*.md "<id>" chapter_*` for S0042, S0066, S0081, S0083, S0084, S0085, S0086.
5. `cat -n` of chapter_09/09.03.
6. `cat -n` of S0066 L1–330, and of L330–918 with blank lines filtered.
7. `cat -n` of chapter_06/06.06.
8. `sed -n` excerpts of chapter_01/TODO.md L24, chapter_10/10.04 (three ranges), chapter_08/08.100 L36–40, and chapter_01/01.99 L47. One failed `grep -o` with a long context, then a python3 extraction of the same line's context.
9. `cat -n` of chapter_06/06.07.
10. `cat -n` of R0066.md; `cat -n` of S0066-chatgpt.md, blank lines filtered, read through the saved tool output.
11. `cat -n` of S0081 and S0083–S0086.
12. `ls` of R0081/diagrams and R0081/history; `cat -n` of R0081.md.
13. `wc -l`, then `cat -n` with blank and CSS lines filtered, of S0081-chatgpt.md, in two parts.
14. `sed -n 1,80p RESEARCH-PURPOSE.md`.
15. `date -u -d @<ts>` for 5 TSV timestamps.
16. `grep -c` and `grep` of CORPUS-ALLOWED.tsv for the dependency paths (2 unrelated hits: S0006, S0017).
17. `grep -c "\[S008" S0081-chatgpt.md`, which returned 0.
18. `mkdir -p` of the output folder.

No git commands, no web access, no repository file modified.
