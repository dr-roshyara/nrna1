Review of both artefacts: Rules.md v3 and the ChatGPT Deep-Study Instruction v2
My assessment: the prompt is substantially better and is close to usable, but I would not issue it unchanged.

The RPA has done a good job translating the corpus-study rules into an executable instruction for a source-by-source study. The prompt is much more disciplined than a general "analyse this document" instruction: it establishes source boundaries, coverage reporting, sequential study, evidence classification, external research transparency and a completion assessment.

But I see several important issues across the rulebook and the prompt together. Some are prompt-specific, some are rulebook governance gaps, and a few are subtle risks that could compromise the research workflow.

I am treating the prompt as an implementation of Rules.md v3, not as an independent authority. The stated precedence rule is correct.
Part I — Review of the ChatGPT instruction itself
1. What the prompt gets right
I would retain the following elements without substantive change.
Element	Assessment
One source per turn	Strong  Prevents batch-level synthesis
Batch as transport only	Strong  Correct separation of transport and research unit
Readiness declaration	Strong  Makes coverage visible
Sequential study	Strong  Prevents premature conclusions
Reconciling the whole source	Strong  Essential for long sources
Adaptive analytical dimensions	Strong  Prevents artificial analytical structure
Explicit claims vs evidence	Strong  Preserves epistemic integrity
A/B/C evidence layers	Strong  Provides analytical provenance
Source line locators	Strong  Enables RPA verification
External research transparency	Strong  Enables independent verification
Completion assessment	Strong  Creates a quality gate
Related corpus documents	Strong  Controlled relationship identification
No knowledge placement decision	Strong  Preserves the K development governance boundary
RPA saves the original reply verbatim	Strong  Protects analytical provenance
RPA verifies before consolidating	Strong  Separates analysis and verification

These are the core strengths. I would not weaken or remove them.

Part II — Gaps in the ChatGPT prompt
P-01 — The prompt does not explicitly prohibit fabricated or unverified coverage declarations
Critical
The readiness declaration requires:
- Source ID.
- Path.
- Extent.
- Lines read.
- Missing/unreadable material.
- Classification.
This is good, but the instruction still leaves an important operational risk.

The model must not infer reading coverage from the batch metadata or from a claimed source length.

For example, a model could claim:
Fully read, L0001–L0150 of 150.

without having actually inspected every line.
Proposed amendment
Add:
The coverage declaration must reflect actual reading performed in this session, not inferred coverage, file metadata, a previous analysis, or an assumed reading. Do not claim that any line, section, diagram, table or other content was read unless it was actually examined. If actual coverage cannot be reliably established, state that coverage is uncertain and do not declare the source fully read.

This should be a mandatory rule.

P-02 — "Fully read" and "complete source" are not adequately distinguished
High
The prompt currently asks for a classification:
- Fully read.
- Partially read.
- Incomplete source.
- Technically unreadable.
These categories are useful, but they mix two different dimensions.
Dimension	Question
Reading coverage	Did the researcher actually examine all available source content?
Source completeness	Is the available source itself complete, or is material known to be missing?

A source can be:
- Fully read but known to be incomplete.
- Fully read and apparently complete.
- Partially read and complete as a file.
- Partially read and incomplete as a source.
- Fully read but contain unreadable diagrams.
Example
A 100-line draft document may be fully read, but it may state that Chapters 4–7 are forthcoming.

That is:

Reading coverage: complete.

Source completeness: incomplete.

These are not contradictory.
Proposed amendment
The readiness declaration should have two independent classifications:

Reading coverage
- Complete.
- Partial.
- Unable to establish.
Source condition
- Apparently complete.
- Known to be incomplete.
- Technically impaired.
- Uncertain.
The prompt can still use a concise declaration, but the conceptual separation matters.

P-03 — No explicit protection against line-numbering or source-header boundary errors
High
The batch specification states that each source begins with a header and that lines are numbered.

However, it does not explicitly prohibit the researcher from:
- Treating lines from a neighbouring source as part of the selected source.
- Counting header lines incorrectly.
- Using the batch's overall line count instead of the selected source's line count.
- Assuming that a source ends at a particular point without checking the next source header.
Proposed amendment
Add:
Determine the selected source's boundaries from its source header and the next source header, or from the batch end where no subsequent source exists. Count and cite only the numbered lines belonging to the selected source. Do not use content from another source in the batch during this study.

This reinforces the one-source isolation principle.

P-04 — The prompt does not explicitly prohibit cross-source contamination from memory
Critical
This is a subtle but important issue.

The prompt says:
Study only the source I name.

And:
If the source points to something you have not seen, record it as an open question.

However, the assistant may already have knowledge from:
- Earlier sources studied in this corpus.
- Previous sessions.
- Prior research.
- General training knowledge.
- Existing K documents.
- Other corpus studies.
The prompt does not explicitly establish what is permitted during the source-specific study.
Why this matters
If S0001 is being studied as an independent source, the analysis could unintentionally incorporate conclusions from S0002 or earlier research.

That may contaminate the source-specific R record.
Proposed amendment
I recommend:
The source-specific research must primarily reconstruct the selected source from the material available within that source. Do not use findings, interpretations or conclusions from other corpus sources to establish what this source means unless the selected source itself establishes that relationship or the Principal explicitly authorises cross-source research. Prior knowledge may help formulate questions, but it must not be silently attributed to the selected source. Where prior corpus knowledge materially influences analysis, identify that influence separately and do not present it as evidence from the selected source.

This protects the integrity of S→R research without requiring the model to pretend it has no prior knowledge.

I consider this one of the most important prompt amendments.

P-05 — "Label the evidence layer of every substantive statement" may create excessive tagging
High
The prompt says:
Label the evidence layer of every substantive statement.

This is rigorous in principle, but could become impractical.

Imagine a paragraph containing:
- A source fact.
- A derived implication.
- A critique.
- A recommendation.
The model may attach multiple labels to every sentence, resulting in an unreadable report.
Risk
The tagging requirement could become a formatting exercise rather than an epistemic discipline.
Proposed refinement
Instead of requiring labels mechanically on every sentence, require:
Clearly distinguish substantive corpus evidence [A], research analysis [B] and external research [C] throughout the report. Use explicit labels where necessary to prevent ambiguity, especially for important claims, conclusions, interpretations, critiques and recommendations. A paragraph or clearly delineated section may carry a consistent evidence-layer designation where its content is uniformly of that layer. Mixed-layer content must be explicitly distinguished.

This maintains rigor while improving readability.


P-06 — Claim/evidence classification is potentially ambiguous
High
The prompt correctly distinguishes:
- Claim.
- Evidence.
- Inference.
- Assumption.
- Unsupported.
But it does not clearly explain that these categories are analytical classifications and can coexist.

For example:
The author proposes a five-stage model based on three case studies.

This contains:
- A claim about what the author proposes.
- A claim about the supporting evidence.
- A potential evaluation of whether the evidence supports the model.
Proposed refinement
The prompt should require the researcher to distinguish these concepts when materially relevant, rather than treat them as mutually exclusive classifications.

The researcher should also avoid automatically classifying a claim as unsupported merely because the source-specific study cannot establish its support.

A more precise classification might be:
- Supported by evidence presented in the source.
- Supported through reasoning or argument.
- Supported by cited evidence that has not been independently examined.
- Evidence insufficient in the source.
- Support not established within the source.
- Contradicted by evidence examined.
- Uncertain.
"Not established within this source" is not equivalent to "false" or "unsupported in the wider literature."

I would refine this rather than introduce a mandatory taxonomy everywhere.

P-07 — Source citations are good, but the citation protocol needs one more safeguard
High
The prompt says:
Cite lines as [S0001 L0012] or [S0001 L0012–L0018].

Excellent.

But it doesn't explicitly say:
- Don't cite an entire section if only one sentence supports the claim.
- Don't cite a line that contains only a heading when the substantive claim comes from elsewhere.
- Don't create a locator for text not present.
- Don't use approximate line references.
- Don't use the locator as evidence of a claim that the cited lines don't support.
Proposed amendment
Use source locators that identify the smallest practical range of numbered lines supporting the relevant statement. Locators must be accurate and must not be inferred, fabricated or used to imply support that the cited material does not provide. Where support is distributed, cite the relevant ranges separately.

This would strengthen the verification process.

P-08 — External research needs an explicit proportionality and independence safeguard
High
The prompt's external research section is good.

However, the external research requirement may unintentionally create a pressure to search externally on every source or to find supporting material rather than genuinely investigate.
Missing principles
- Research should be driven by questions.
- Search scope should be proportionate.
- External research should not merely seek confirmation.
- Negative and conflicting evidence should be considered where relevant.
- External research must not be represented as exhaustive unless it genuinely was.
- The model should not invent bibliographic information.
- Search results are not automatically reliable evidence.
Proposed amendment
Add:
External research must be question-driven and proportionate. Where an important claim is investigated externally, the research should consider relevant counterevidence or competing interpretations rather than only confirmation. Do not claim an exhaustive review unless the search scope and methodology justify it. Do not invent references, publication details, URLs, findings or citations. Distinguish the reliability of the source from the content of the claim it makes.

I would not require systematic-review methodology for ordinary corpus study. This is a research protocol, not a universal literature review.

P-09 — External research could overshadow the original source
High
The prompt says:
External knowledge may challenge or strengthen the source, but it never silently replaces the source's position.

This is excellent.

But I would add a more explicit priority.

The primary purpose of R0001 is to understand S0001.
Proposed amendment
The primary objective is source-specific reconstruction. External research is supplementary and must not displace the reconstruction of the source. External findings should be integrated only where they materially clarify, validate, challenge, contextualise or extend the analysis, and must remain separately identifiable.

Otherwise, a researcher could spend most of the analysis discussing modern interpretations of the author's ideas rather than studying the source.

P-10 — The prompt lacks an explicit distinction between source analysis and evaluation of the source's quality
Moderate
The prompt correctly includes critical reconstruction:
- Strengths.
- Weaknesses.
- Assumptions.
- Limitations.
- Trade-offs.
- Alternative interpretations.
- Contradictions.
But a source can be understood deeply without the researcher agreeing with it.

The prompt could better protect against a bias where every source is subjected to a modern architectural or technical critique.
Proposed amendment
Reconstruct the source's intellectual contribution on its own terms before evaluating it. Criticism must be grounded in the source, clearly identified reasoning or relevant external evidence. Do not judge the source merely by whether it conforms to current KnowledgeOS preferences, current architectural practices or the researcher's preferred framework.

This is especially important for historical, theoretical, philosophical and context-dependent sources.

P-11 — The research completion assessment could be too subjective
High
Rule 25 appears to introduce a completion assessment.

The prompt asks the researcher to judge whether the source has been studied enough.

The current assessment is useful, but the criteria could be interpreted as a subjective declaration.
Proposed refinement
The completion assessment should explicitly distinguish:

Adequacy of the research

from

Certainty about the source.

A source may be studied adequately while important uncertainty remains.

The assessment should answer:
1. Has the principal contribution been reconstructed?
2. Are central concepts and reasoning understood?
3. Have important claims been separated from interpretation?
4. Is evidence adequately preserved?
5. Are material limitations identified?
6. Are important unresolved questions recorded?
7. Are source access or reading limitations still material?
Proposed amendment
Research completion does not require resolving all uncertainty, validating every claim, agreeing with the source, establishing universal applicability, or completing external research. It requires an adequate, transparent and proportionate reconstruction of the source's contribution, with material limitations and unresolved issues identified.

This prevents "completion" from being confused with "certainty."

P-12 — No explicit prohibition on premature knowledge synthesis in the research conclusion
Moderate
The prompt correctly says:
Knowledge derivation: possible contributions to KnowledgeOS knowledge. Do not decide where they belong.

But the researcher might still:
- Write a proposed K0001 structure.
- Recommend a specific K document.
- Consolidate several concepts into a KnowledgeOS theory.
- Declare the source foundational.
- Propose ratification.
Proposed amendment
Identify potential knowledge contributions, topics, concepts, principles, questions or relationships. Do not create, approve, ratify, consolidate or assign a contribution to a K domain or K document. Knowledge development is governed by the separate K-Series process.

I would make the boundary explicit.

P-13 — Related corpus documents could accidentally become cross-source research
Moderate
The instruction is:
Related corpus documents the source itself names or plainly depends on.

This is a good restriction.

However, the prompt should explicitly state:
- If the referenced source has not been studied, don't claim that it supports or challenges the source.
- A source's citation of another document establishes a citation relationship, not necessarily a substantive relationship.
- "Depends on" should not be inferred solely because a bibliography contains a reference.
Proposed refinement
Record only relationships that are directly evidenced by the selected source. Distinguish a source's reference or citation to another document from a demonstrated substantive relationship. Where the referenced document has not been studied, record the relationship as provisional and based solely on the selected source's description.

This prevents the related-document list from creating false corpus knowledge.

P-14 — The prompt does not explicitly define how diagrams, tables, code or non-textual content are analysed
High
The readiness declaration correctly requires anything unreadable, missing, truncated or not rendered to be identified.

But the analysis method is not explicit.
Examples
A source might contain:
- Architecture diagrams.
- Graphs.
- Tables.
- UML.
- Mathematical notation.
- Images.
- Code.
- Screenshots.
- Flowcharts.
- Footnotes.
Proposed amendment
Treat non-textual material as part of the source where it materially contributes to its meaning. Examine and reconstruct diagrams, tables, figures, code, mathematical notation and other non-textual elements where they are accessible and relevant. Do not infer their contents from captions alone. If they cannot be examined adequately, report the limitation and its effect on the analysis.

This is important for technical, architectural and scientific sources.


Part III — Review of the RPA instructions following the ChatGPT study
The section titled Notes for the RPA (not part of the instruction) is equally important. It governs what happens after my analysis.

I found several issues here.
RPA-01 — "Verified, challenge pending" should not be unconditional
Critical
The RPA instruction says:
stage "Verified, challenge pending"

This stage appears to be prescribed regardless of what verification finds.

Imagine verification identifies:
- A critical source misrepresentation.
- Missing half the source.
- A fabricated quotation.
- A major unsupported conclusion.
- An incomplete source reading.
It would be misleading to label the record simply:

Verified, challenge pending

without indicating the verification outcome.
Recommendation
The lifecycle should separate verification status from verification findings.

For example:
Verification status	Meaning
Verification completed	Verification process completed
Verification completed with findings	Findings require attention or disposition
Verification incomplete	Verification could not adequately be completed
Verification blocked	Required evidence was inaccessible or unavailable

Then the record can separately show:
- Finding severity.
- Finding disposition.
- Corrections.
- Remaining unresolved issues.
The stage could still be:
Verification completed; Principal-led challenge pending.

But this should not imply that the research is free of material verification findings.

RPA-02 — Version 1 of R0001 is built before the adversarial review, but its versioning convention is unclear
High
The instruction says:
Build R0001.md, version 1.

This is reasonable.

But the lifecycle should distinguish:
- R0001 v1 — consolidated initial research after independent verification.
- R0001 v2 — after challenge and justified revisions.
- R0001 v3 — subsequent revisions.
Recommendation
Make revision history explicit and immutable/recoverable.

The RPA must not overwrite the original ChatGPT analysis or verification report when building later R versions.

RPA-03 — The verification target is not clearly version-bound
High
The RPA says:
Write research/R0001/rpa-verification.md.

But it does not explicitly state which exact artefact/version is being verified.

This is important because the RPA may:
- Verify the ChatGPT analysis.
- Then revise it.
- Then build R0001.
- Then later revise R0001.
The verification report must identify the exact target.
Proposed amendment
Each verification report must identify:
- R identifier.
- Source identifier.
- Batch identifier and source hash.
- Exact ChatGPT analysis version or hash.
- Verification date.
- Scope.
- Limitations.
Where RPA verification later examines the consolidated R record rather than the original analysis, that must be identified as a separate verification target.

RPA-04 — Verification and persistence could be performed simultaneously without clear separation
High
The sequence is:
1. Save the ChatGPT reply verbatim.
2. Verify it.
3. Build R0001.md.
This sequence is good.

But the RPA could correct the ChatGPT analysis while saving it, or consolidate corrections immediately.
Recommendation
The sequence must be explicit:
A. Original analysis
Immutable, verbatim persistence.

B. Independent verification
Separate report identifying findings and limitations.

C. Initial R consolidation
Clearly identifies original analysis and verification. Corrections are documented rather than silently introduced.

This should be followed before adversarial review.

RPA-05 — The instruction to build the R record needs a stronger preservation requirement
High
The RPA is instructed to build R0001.md.

But the rule should explicitly say what happens if the RPA restructures the research.
Recommendation
The R record should be a consolidated research artefact, but:
- It must preserve the substance of the original analysis.
- It must not silently omit material findings.
- It must not silently change conclusions.
- Verification findings must remain traceable.
- Changes must be identified.
- The source-specific research must not become a summary-only artefact.
This is a subtle but important safeguard.

RPA-06 — No explicit handling of failed or incomplete verification
High
The instruction assumes verification will be performed.

But verification may fail because:
- The batch cannot be accessed.
- The source hash is wrong.
- Source line numbering is corrupt.
- The source is incomplete.
- The verification process itself is interrupted.
- Some evidence cannot be inspected.
Recommendation
The RPA must not produce an unqualified verified status when verification is incomplete.

It should document:
- What was verified.
- What was not verified.
- Why.
- The resulting verification status.
- Whether the R record can proceed to the next stage.
- Whether Principal direction is required.

Part IV — Cross-review: Prompt v2 against Rulebook v3
Now that I have also located and read Rules.md v3, I can review the prompt against the actual rules rather than just its claims of compliance.

The rulebook v3 is a substantial improvement. RPA has implemented nearly all the earlier gap recommendations, and the separation between Protocol A (S→R) and Protocol B (R→K) is a good architectural decision.

The prompt is largely faithful to the operational rules. However, I found several specific discrepancies and a few problems in Rulebook v3 itself that the prompt should not inherit blindly.
15. Prompt-to-rulebook conformance
Rulebook v3	Prompt v2	Assessment
Rule 17 — Source access/data handling	Not explicitly included in prompt	Gap
Rule 18 — Source identity/version	Batch header is used	Mostly aligned
Rule 19 — Principal-controlled study order	Names source per turn	Aligned
Rule 20 — Readiness gate	Explicit declaration	Aligned
Rule 21 — Sequential study	Explicit	Aligned
Rule 22 — Claim/evidence/inference	Explicit	Aligned
Rule 23 — Evidence locators	Explicit line citations	Aligned
Rule 24 — External research	Explicit methodology	Aligned
Rule 25 — Completion assessment	Explicit	Aligned
Rule 26 — Persistence/modification boundary	RPA note, not ChatGPT instruction	Correct separation
Rule 27 — Verification independence/severity	RPA note	Correct separation
Rule 28 — Lifecycle/disposition/versioning	RPA note	Needs refinement
Rule 29 — Challenge disposition/stop conditions	Later workflow	Correct separation
Rule 30 — Continuity/handover	Later workflow	Correct separation
Rule 31 — K development	Prompt says not to decide K placement	Correct boundary

The prompt is appropriately scoped. It should not become a complete reproduction of Rules 17–31.

However, Rule 17's source access restriction and Rule 18's identity/hash integrity must be satisfied before I begin studying a source. I should not be expected to independently validate every repository access-control mechanism, but the batch's source identity and integrity metadata must be trusted or explicitly flagged.

Part V — Problems I found in Rulebook v3 itself
These are not just prompt defects. They are rulebook-level issues that deserve attention.
RB-01 — Rule 20's classification mixes source condition with reading coverage
High
Rule 20 gives four classifications:
fully read · partially read · incomplete source · technically unreadable

These are not mutually exclusive.

For example, a source may be:
- Fully read.
- Incomplete as a source.
- Contain an unreadable diagram.
All three can simultaneously be true.
Recommendation
Do not change Rule 20's readiness gate concept. Change the classification model.

Separate:
Dimension	Values
Reading coverage	Complete / Partial / Unable to establish
Source completeness	Apparently complete / Known incomplete / Uncertain
Rendering/access condition	Fully accessible / Material limitation / Technically impaired

This avoids misleading status declarations.

RB-02 — Rule 23's locator requirement is stronger than the actual prompt implementation
High
Rule 23 says:
Every substantive source-derived finding carries a locator precise enough for another researcher to check it without rereading the whole source.

Prompt v2 says:
Cite lines as [S0001 L0012] or [S0001 L0012–L0018].

But it does not explicitly enforce the locator quality requirement.
Recommendation
Add to the prompt:
Use the smallest practical source line range supporting the substantive finding. Locators must be exact and must not imply support beyond what the cited material establishes. Where support is distributed, cite the relevant ranges separately.

This is a direct implementation of Rule 23, not a new rule.

RB-03 — Rule 24's external research method is not fully operationalised in the prompt
Moderate
The prompt is generally faithful to Rule 24.

However, the rulebook says external research should include:
the sources consulted, with full citations

The prompt gives:
author, title, year, and section or URL.

This is good, but can be inadequate for some source types.

For example:
- Web pages without identifiable authors.
- Standards with version numbers.
- Institutional reports.
- Software documentation.
- Papers with DOI.
- Books with edition and page.
Recommendation
Don't make the citation format rigid. Change it to:
Provide sufficient bibliographic or URL information to identify and independently retrieve the source, appropriate to the source type. Do not invent missing metadata.

This is more robust.

RB-04 — Rule 28.2 and Rule 31.2 create a possible overstatement of "knowledge contribution"
High
Rule 28.2 says:
Approved for knowledge-development consideration.

Rule 31.2 says:
Only R records with the disposition "Approved for knowledge-development consideration" may contribute.

This is logically coherent if "contribute" means eligible to be considered.

But the wording could be interpreted to mean that approval of an R record automatically authorises its findings to become contributions.

That is not the intent of the surrounding Rule 31.
Recommendation
Clarify:
The disposition authorises the R record to be considered as a potential source of contributions to K development. It does not automatically admit, approve or incorporate any finding into a K document. Individual contributions remain subject to Rule 31.2 assessment and Principal-approved K development.

This distinction should be explicit.

RB-05 — Rule 31.7 defers the most intellectually important part of K development
High
Rule 31 is excellent as a governance framework.

However, it deliberately defers:
the detailed method for constructing a K document and judging synthesis quality

This is not a defect in the current S→R workflow.

But it is a genuine unresolved architectural issue for KnowledgeOS.

Protocol B is currently a governance protocol, not a complete knowledge synthesis methodology.

That is acceptable for now, because the rulebook says it will be developed when the first K proposal exists.

I would not attempt to resolve this before the first R records have been produced.


RB-06 — Rule 17's manual-theory lane exclusion is missing from the ChatGPT prompt
Critical
Rule 17.6 explicitly excludes:
the manual-theory lane's book, register and file summaries ... are not inputs to this study.

But the prompt v2 does not mention this restriction.

Given the explicit separation between corpus study and manual-theory work, I would include this in the prompt.
Proposed addition
Do not access, use, cite, import or rely upon the manual-theory lane's book, register or file summaries as inputs to this study. The source study is restricted to the selected source and permitted material under the corpus-study rules. Do not cross-integrate the manual-theory lane.

This is a mandatory boundary, not a stylistic preference.

RB-07 — The prompt does not explicitly state the source's SHA-256 identity
High
The batch header includes:
=== S0001 · docs/knowledgeos/…/file.md · <sha256> ===


But the readiness declaration requires only:
- ID.
- Path.
- Extent.
- Lines read.
- Missing/unreadable material.
- Classification.
I recommend including the hash in the readiness declaration.
Why?
The hash is the actual source instance identity under Rule 18.

A path and ID alone are insufficient when a source has been modified.
Proposed amendment
Readiness declaration should include:
- Source ID.
- Path.
- SHA-256 as provided in the batch.
- Source extent.
- Actual coverage.
- Source condition.
- Reading coverage.
This does not mean I independently calculate the hash. It means I identify the source instance that the batch claims to represent.

Part VI — The combined architecture of the workflow
The workflow now has a sound architectural shape.
S-Series
Source integrity and identity
Rule 1–2, 17–19

Protocol A: S → R
Deep source research
Rules 3–6, 20–25
- Readiness
- Sequential study
- Evidence
- Analysis
- External research
- Completion assessment


R-Series
Research persistence and verification
Rules 7–11, 26–28
- Original analysis
- Verification
- Consolidated R record
- Versioning
- Lifecycle


Adversarial review
Challenge → Evaluation → Revision
Rules 12–13, 29

Protocol B: R → K
Refined knowledge development
Rules 14, 31
- Contribution eligibility
- Topic proposal
- Principal approval
- Synthesis
- Conflict handling
- Verification
- Knowledge evolution


The architectural separation is correct. I would preserve it.

Part VII — Final decision recommendations
I would make only a controlled set of changes now.
Rulebook v3
Retain Rulebook v3 substantially as written.

I would not reopen Rules 1–16, nor rewrite the new Protocol A and Protocol B architecture.

I recommend these specific refinements:
ID	Proposed action	Priority
RB-01	Separate reading coverage, source completeness and technical accessibility	High
RB-02	Strengthen evidence locator precision	High
RB-03	Improve external citation identification	Moderate
RB-04	Clarify eligibility for K consideration vs admission to K	High
RB-05	Leave K synthesis methodology deferred until the first K proposal	Deliberate
RB-06	Include manual-theory exclusion in the prompt	Critical
RB-07	Include SHA-256 identity in the readiness declaration	High

ChatGPT instruction v2
I recommend a Version 3 of the prompt, with these additions/refinements:
ID	Amendment
P-01	Actual reading coverage must not be inferred or claimed falsely
P-02	Separate reading coverage from source completeness
P-03	Explicitly respect source header boundaries
P-04	Prevent silent cross-source/memory contamination
P-05	Make evidence-layer labelling rigorous but readable
P-06	Clarify claim/evidence classifications
P-07	Improve evidence locator precision
P-08	Add external research proportionality and integrity safeguards
P-09	Keep external research supplementary to source reconstruction
P-10	Reconstruct the source on its own terms before critique
P-11	Clarify research completion vs certainty
P-12	Prohibit premature K decisions
P-13	Clarify relationships to referenced corpus documents
P-14	Explicitly handle diagrams, tables, figures, code and non-textual content
RB-06	Explicitly exclude manual-theory lane
RB-07	Include source hash

I would not append all 14 items as separate sections. Most can be incorporated into existing prompt sections in a compact way.
Final verdict
Rulebook v3: Strong and structurally sound
I recommend preserving its architecture and making targeted refinements, not another wholesale rewrite.

Deep-study prompt v2: Nearly ready
I recommend a prompt v3 before BATCH001 is used.

K-Series protocol: Correctly separated
Keep the detailed synthesis methodology deferred until the first K proposal. The current governance framework is sufficient to begin source research, provided the Principal-approved boundaries are respected.

My most important concerns are these five:
1. Source isolation: prevent silent contamination from other corpus sources and the manual-theory lane.
2. Source identity: include the hash and distinguish reading coverage from source completeness.
3. Evidence discipline: improve locator precision and distinguish claims from what the source actually establishes.
4. Research independence: reconstruct the source on its own terms before external criticism.
5. K admission: eligibility for knowledge development must not be mistaken for automatic contribution acceptance.
The revised Rulebook v3 is considerably better than the previous version and has a coherent research architecture. My remaining objections are mostly execution safeguards rather than fundamental architectural objections. 
Eingefügter Text(20261128-150710).txt

I recommend that we now produce ChatGPT Deep-Study Instruction v3 as a clean, consolidated copy-and-paste prompt, incorporating these corrections without expanding it unnecessarily.