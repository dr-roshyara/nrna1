# **S0066 — Source Study**

**Readiness declaration**

Source identity: S0066 — matched metadata supplied by the user.

Primary source: `developer-guide-set-up-ai-agents-with-knowledgeos.md`

Reading coverage: the uploaded document's extracted content covers the full guide, including its 23 sections, ending with the final mental model.

Dependency status: the guide references other repository documents, scripts, configurations and KnowledgeOS authorities. These are contextual references. Whether any are essential to reconstruct the guide's own principal contribution must be assessed from the guide's purpose and content.

Access limitation: I have the uploaded guide, but not direct access to the repository's referenced files in this turn. I can reconstruct and study the guide itself; I cannot verify the actual referenced repository artifacts.

**Study scope: S0066 itself, without treating prior KnowledgeOS discussions as evidence for the source's claims.**

# **1. Reconstruction of S0066**

**The guide's central contribution is an architecture for integrating multiple AI engineering agents into one existing engineering knowledge system without allowing agent-specific harnesses to become competing sources of engineering authority.**

The guide is not primarily a technical tutorial for installing Claude or Codex. It defines the relationship between:

- Project Engineering Truth.
- KnowledgeOS.
- Governance.
- Architecture.
- DDD.
- ADRs.
- Shared scripts.
- Agent-specific execution harnesses.
- The common codebase.

The intended architecture is a multi-agent engineering environment in which execution tools are replaceable, but the underlying engineering knowledge and authority remain shared.

Evidence: [S0066 L7–L49], [S0066 L53–L99], [S0066 L886–L918]

## **1.1 The fundamental architectural thesis**

# **One project engineering truth. Multiple AI execution harnesses.**

**KnowledgeOS and the project engineering system establish engineering authority.**

### **Claude**

.claude/

Agent-specific execution machinery

### **Codex**

AGENTS.md / .codex/

Agent-specific execution machinery

**Both operate against the same codebase and engineering truth.**

This is the guide's foundational architectural proposition.

The AI agents may differ in:

- Runtime.
- Configuration.
- Hooks.
- Skills.
- Operating contract.
- Agent-specific mechanisms.

They must not differ in the underlying authoritative engineering knowledge they consume.

Evidence: [S0066 L19–L49], [S0066 L263–L265], [S0066 L886–L918]

# **2. The ownership model**

The guide establishes an explicit separation of responsibilities.

## **2.1 Agent harness owns execution**

The agent harness determines how the agent operates.

Its responsibilities include:

| Responsibility         | Meaning in the source                                 |
| ---------------------- | ----------------------------------------------------- |
| Operating instructions | How the agent should operate                          |
| Scope                  | What it may modify                                    |
| Process                | What process it must follow                           |
| Navigation             | Where it finds project knowledge                      |
| Verification           | How it invokes verification                           |
| Stop conditions        | When it must stop                                     |
| Runtime mechanisms     | Agent-specific configuration and execution mechanisms |

Evidence: [S0066 L53–L69]

## **2.2 Engineering system owns engineering knowledge**

The engineering system contains authoritative information about:

- Architecture.
- DDD.
- Governance.
- ADRs.
- Engineering standards.
- Domain knowledge.
- Project decisions.
- Implementation methodology.

This is owned by KnowledgeOS and the project engineering system, rather than the agent harness.

Evidence: [S0066 L71–L99]

## **2.3 Reconstructed ownership relationship**

\#chatgpt-mermaid-\_r_a8q\_ :is(.node,.pele-node).blue :is(rect,circle,ellipse,polygon,path):where(:not(.label \*)) {fill:#deefff;stroke:#9cc4fc}#chatgpt-mermaid-\_r_a8q\_ :is(.node,.pele-node).blue [fill="none"]\:where(:not(.label \*)) {fill:none}#chatgpt-mermaid-\_r_a8q\_ :is(.node,.pele-node).blue [stroke="none"]\:where(:not(.label \*)) {stroke:none}#chatgpt-mermaid-\_r_a8q\_ :is(.node,.pele-node).blue :where(text,.label,.nodeLabel) {fill:#2c67c5;color:#2c67c5}#chatgpt-mermaid-\_r_a8q\_ :is(.node,.pele-node).green :is(rect,circle,ellipse,polygon,path):where(:not(.label \*)) {fill:#daf4e4;stroke:#9dd8a5}#chatgpt-mermaid-\_r_a8q\_ :is(.node,.pele-node).green [fill="none"]\:where(:not(.label \*)) {fill:none}#chatgpt-mermaid-\_r_a8q\_ :is(.node,.pele-node).green [stroke="none"]\:where(:not(.label \*)) {stroke:none}#chatgpt-mermaid-\_r_a8q\_ :is(.node,.pele-node).green :where(text,.label,.nodeLabel) {fill:#2c6732;color:#2c6732}#chatgpt-mermaid-\_r_a8q\_{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;fill:rgb(13, 13, 13);}@keyframes edge-animation-frame{from{stroke-dashoffset:0;}}@keyframes dash{to{stroke-dashoffset:0;}}#chatgpt-mermaid-\_r_a8q\_ .edge-animation-slow{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 50s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_a8q\_ .edge-animation-fast{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 20s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_a8q\_ .error-icon{fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_a8q\_ .error-text{fill:rgb(13, 13, 13);stroke:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_a8q\_ .edge-thickness-normal{stroke-width:1px;}#chatgpt-mermaid-\_r_a8q\_ .edge-thickness-thick{stroke-width:3.5px;}#chatgpt-mermaid-\_r_a8q\_ .edge-pattern-solid{stroke-dasharray:0;}#chatgpt-mermaid-\_r_a8q\_ .edge-thickness-invisible{stroke-width:0;fill:none;}#chatgpt-mermaid-\_r_a8q\_ .edge-pattern-dashed{stroke-dasharray:3;}#chatgpt-mermaid-\_r_a8q\_ .edge-pattern-dotted{stroke-dasharray:2;}#chatgpt-mermaid-\_r_a8q\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_a8q\_ .marker.cross{stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_a8q\_ svg{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;}#chatgpt-mermaid-\_r_a8q\_ p{margin:0;}#chatgpt-mermaid-\_r_a8q\_ .label{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_a8q\_ .cluster-label text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_a8q\_ .cluster-label span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_a8q\_ .cluster-label span p{background-color:transparent;}#chatgpt-mermaid-\_r_a8q\_ .label text,#chatgpt-mermaid-\_r_a8q\_ span{fill:rgb(13, 13, 13);color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_a8q\_ .node rect,#chatgpt-mermaid-\_r_a8q\_ .node circle,#chatgpt-mermaid-\_r_a8q\_ .node ellipse,#chatgpt-mermaid-\_r_a8q\_ .node polygon,#chatgpt-mermaid-\_r_a8q\_ .node path{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_a8q\_ .rough-node .label text,#chatgpt-mermaid-\_r_a8q\_ .node .label text,#chatgpt-mermaid-\_r_a8q\_ .image-shape .label,#chatgpt-mermaid-\_r_a8q\_ .icon-shape .label{text-anchor:middle;}#chatgpt-mermaid-\_r_a8q\_ .node .katex path{fill:#000;stroke:#000;stroke-width:1px;}#chatgpt-mermaid-\_r_a8q\_ .rough-node .label,#chatgpt-mermaid-\_r_a8q\_ .node .label,#chatgpt-mermaid-\_r_a8q\_ .image-shape .label,#chatgpt-mermaid-\_r_a8q\_ .icon-shape .label{text-align:center;}#chatgpt-mermaid-\_r_a8q\_ .node.clickable{cursor:pointer;}#chatgpt-mermaid-\_r_a8q\_ .root .anchor path{fill:rgb(143, 143, 143)!important;stroke-width:0;stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_a8q\_ .arrowheadPath{fill:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_a8q\_ .edgePath .path{stroke:rgb(143, 143, 143);stroke-width:1px;}#chatgpt-mermaid-\_r_a8q\_ .flowchart-link{stroke:rgb(143, 143, 143);fill:none;}#chatgpt-mermaid-\_r_a8q\_ .edgeLabel{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_a8q\_ .edgeLabel p{background-color:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_a8q\_ .edgeLabel rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_a8q\_ .labelBkg{background-color:rgba(252, 252, 252, 0.5);}#chatgpt-mermaid-\_r_a8q\_ .cluster rect{fill:rgb(243, 243, 243);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_a8q\_ .cluster text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_a8q\_ .cluster span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_a8q\_ div.mermaidTooltip{position:absolute;text-align:center;max-width:200px;padding:2px;font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:12px;background:rgb(243, 243, 243);border:1px solid rgba(0, 0, 0, 0.1);border-radius:2px;pointer-events:none;z-index:100;}#chatgpt-mermaid-\_r_a8q\_ .flowchartTitleText{text-anchor:middle;font-size:18px;fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_a8q\_ rect.text{fill:none;stroke-width:0;}#chatgpt-mermaid-\_r_a8q\_ .icon-shape,#chatgpt-mermaid-\_r_a8q\_ .image-shape{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_a8q\_ .icon-shape p,#chatgpt-mermaid-\_r_a8q\_ .image-shape p{background-color:rgb(252, 252, 252);padding:2px;}#chatgpt-mermaid-\_r_a8q\_ .icon-shape .label rect,#chatgpt-mermaid-\_r_a8q\_ .image-shape .label rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_a8q\_ .label-icon{display:inline-block;height:1em;overflow:visible;vertical-align:-0.125em;}#chatgpt-mermaid-\_r_a8q\_ .node .label-icon path{fill:currentColor;stroke:revert;stroke-width:revert;}#chatgpt-mermaid-\_r_a8q\_ .node .neo-node{stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].node rect,#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].cluster rect,#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].node polygon{stroke:url(#chatgpt-mermaid-\_r_a8q\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].swimlane.cluster rect{filter:none;}#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].node path{stroke:url(#chatgpt-mermaid-\_r_a8q\_-gradient);stroke-width:1px;}#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].node .outer-path{filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].node .neo-line path{stroke:rgb(83, 154, 248);filter:none;}#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].node circle{stroke:url(#chatgpt-mermaid-\_r_a8q\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].node circle .state-start{fill:#000000;}#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].icon-shape .icon{fill:url(#chatgpt-mermaid-\_r_a8q\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_a8q\_ [data-look="neo"].icon-shape .icon-neo path{stroke:url(#chatgpt-mermaid-\_r_a8q\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_a8q\_ .node text{font-size:14px;font-weight:600;letter-spacing:normal;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_a8q\_ .edgeLabels text{font-size:13px;font-weight:600;letter-spacing:-0.08px;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_a8q\_ .node tspan[font-weight="normal"],#chatgpt-mermaid-\_r_a8q\_ .edgeLabels tspan[font-weight="normal"]{font-weight:600;}#chatgpt-mermaid-\_r_a8q\_ .edgeLabel .label rect{opacity:1;rx:13px;ry:13px;fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-width:1px;}#chatgpt-mermaid-\_r_a8q\_ .node rect,#chatgpt-mermaid-\_r_a8q\_ .node circle,#chatgpt-mermaid-\_r_a8q\_ .node ellipse,#chatgpt-mermaid-\_r_a8q\_ .node polygon,#chatgpt-mermaid-\_r_a8q\_ .node path{fill:rgb(229, 243, 255);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_a8q\_ .node rect{rx:16px;ry:16px;}#chatgpt-mermaid-\_r_a8q\_ .mermaid-decision .label-container{fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-dasharray:2,2;}#chatgpt-mermaid-\_r_a8q\_ .edgePaths .flowchart-link{stroke:rgb(143, 143, 143);stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;}#chatgpt-mermaid-\_r_a8q\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_a8q\_ :root{--mermaid-font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";}Agent HarnessNavigation and OperatingRulesKnowledgeOSProject Engineering Truth

Reconstruction of the relationship described in S0066 L87–L99.

The harness is a consumer and execution adapter. It is not the owner of the engineering truth.

# **3. Linked, not copied**

**The principle: Linked, not copied.**

The guide explicitly rejects the duplication of authoritative knowledge inside agent-specific instruction files.

## **Correct approach**

The harness contains a pointer to KnowledgeOS, including the portal entry point and instructions to consult the relevant knowledge.

## **Incorrect approach**

The harness contains copied architecture, DDD and governance documentation, potentially creating a competing source of truth.

The source identifies the duplication problem as an architectural problem: copies can become independent and competing representations of the same engineering knowledge.

Evidence: [S0066 L103–L147]

### **Extracted architectural principle**

**Knowledge replication into agent harnesses is discouraged because the harness should reference authoritative knowledge rather than reproduce it.**

The guide does not merely recommend shorter agent instructions. It establishes an ownership boundary.

# **4. KnowledgeOS discovery and authority navigation**

## **4.1 Entry-point discovery**

The guide requires the agent integration to locate the canonical KnowledgeOS entry point before configuring the agent.

The example given is:

`docs/knowledge/portal/INDEX.md`

The agent should not guess which documentation is authoritative.

The portal is described as navigating toward different knowledge areas, including:

- By role.
- By domain.
- Knowledge packages.
- Governance.
- Methodology.
- Architecture.
- ADRs.

Evidence: [S0066 L150–L178]

## **4.2 Authority navigation**

The guide provides a navigation model for different engineering authorities.

| Authority / knowledge area | Source's navigation examples                                              |
| -------------------------- | ------------------------------------------------------------------------- |
| Governance                 | `engineering/governance/STANDARDS_INDEX.md`                               |
| Architecture               | `engineering/architecture/reference/Engineering_Decision_Model.md`        |
| DDD                        | `engineering/knowledge/methodology/DDD_Tactical_Governance_Principles.md` |
| DDD principles             | `docs/architecture/governance/DDD_PRINCIPLES.md`                          |
| ADR navigation             | `docs/knowledge/portal/adr-index.md`                                      |

Evidence: [S0066 L182–L220]

**These are locations and examples presented by the source. I have not verified that these files currently exist or that their contents are authoritative in the actual repository.**

## **4.3 Architectural interpretation**

The source implies a navigation-oriented integration model:

- The harness does not contain the knowledge.
- The harness knows where the knowledge is.
- The agent retrieves the knowledge when required.
- Authority remains outside the harness.

This makes the harness a knowledge consumer rather than a knowledge repository.

Evidence: [S0066 L150–L220]

# **5. The agent operating contract**

The guide requires each agent to have an agent-specific operating contract.

The mechanism differs by agent, but the architectural relationship must remain consistent.

| Agent  | Mechanism described       |
| ------ | ------------------------- |
| Claude | `.claude/`                |
| Codex  | `AGENTS.md` and `.codex/` |

The contracts may use different runtime syntax and mechanisms. They must reference the same engineering truth.

Evidence: [S0066 L224–L265]

## **5.1 Five categories of operating contract**

The guide identifies five categories that should be contained in the operating contract.

### **1. Identity**

Defines the agent's role as an AI engineering agent operating within the repository.

### **2. Authority**

Defines the authorities that establish engineering truth, including KnowledgeOS, governance, architecture, DDD principles, approved ADRs and designs.

### **3. Navigation**

Points the agent to the canonical KnowledgeOS entry point.

### **4. Operating behaviour**

Defines the process the agent must follow before substantive engineering work.

### **5. Safety**

Defines when the agent must stop and ask for clarification.

Evidence: [S0066 L269–L328]

## **5.2 The operating process**

The source provides the following sequence:

1. Understand the task.
2. Consult relevant KnowledgeOS.
3. Check governance.
4. Check architecture.
5. Apply DDD reasoning.
6. Check relevant ADRs.
7. Inspect implementation and tests.
8. Define the authorized change boundary.
9. Implement.
10. Verify.

Evidence: [S0066 L300–L318]

**The operating contract therefore acts as a procedural interface between the agent and the project engineering system.**

# **6. The DDD mindset**

The source proposes a reasoning sequence for domain changes:

### **Problem**

### **Domain meaning**

### **Ubiquitous language**

### **Bounded context**

### **Responsibility / ownership**

### **Invariants**

### **Architecture**

### **ADR / approved design**

### **Implementation**

### **Verification**

Evidence: [S0066 L330–L363]

## **6.1 The central DDD instruction**

> Start with the responsibility and boundary being changed—not with the class to edit.

This is an explicit anti-code-first instruction.

The source is attempting to prevent the implementation structure from prematurely dictating the domain model.

The agent should begin with the domain responsibility and then establish ownership and boundaries.

Evidence: [S0066 L360–L363]

## **6.2 Ownership questions**

The guide requires the agent to examine:

- What business/domain responsibility is changing?
- Who owns that responsibility?
- What invariant must remain true?
- What boundary owns the invariant?
- What architecture already exists?

It suggests determining the relevant domain constructs where supported by the existing model, such as:

- Bounded context.
- Aggregate.
- Entity.
- Value object.
- Domain service.
- Application service.
- Policy.
- Domain event.

Evidence: [S0066 L368–L413]

**The guide does not instruct agents to introduce every DDD construct. It explicitly qualifies the list with "Only where the existing domain model supports those concepts."**

This qualification matters because the guide is trying to prevent unnecessary modelling and structural invention.

# **7. The authority hierarchy**

The guide presents an explicit authority sequence:

### **KnowledgeOS / Governance**

### **Architecture**

### **DDD principles**

### **Approved ADRs**

### **Approved design**

### **Implementation**

### **Verification**

Evidence: [S0066 L415–L435]

## **7.1 The prohibited authority inversion**

The guide rejects this pattern:

1. The AI decides to create a new bounded context.
2. The AI implements it.
3. The AI claims the architecture now contains a new bounded context.

The proposed alternative is:

1. Engineering problem.
2. Architecture/DDD analysis.
3. Governance/architectural decision.
4. Approved design.
5. Implementation.

Evidence: [S0066 L437–L468]

**The underlying principle is that implementation must not retroactively create its own authority.**

This is one of the most important governance-oriented principles in the source.

# **8. Shared scripts and agent neutrality**

The guide proposes that engineering scripts should be agent-neutral.

It illustrates shared scripts such as:

- `scripts/check-domain-purity.sh`
- `scripts/structure-check.sh`
- `scripts/observations/observe.php`
- `scripts/observations/doctor.php`

Both Claude and Codex should invoke the shared scripts.

It rejects duplicating scripts inside agent-specific directories when a shared implementation already exists.

Evidence: [S0066 L471–L509]

## **8.1 Reconstructed principle**

### **Shared engineering capability, agent-specific invocation**

The engineering capability should be implemented once in the project and consumed by the different agent harnesses, rather than duplicated per agent.

The source illustrates this principle through scripts, but it is consistent with its broader architecture: agent-specific adapters, shared engineering infrastructure.

# **9. Agent-specific machinery and protected boundaries**

## **9.1 Separation of harness mechanisms**

The source identifies agent-specific machinery as belonging to the respective harness.

For Claude, the example includes:

- Settings.
- Hooks.
- Claude-specific skills.
- Sessions.
- Claude runtime mechanisms.

For Codex, the source identifies:

- `AGENTS.md`.
- `.codex/`.

The specific structures depend on the agent.

Evidence: [S0066 L513–L548]

## **9.2 Harness protection**

The source requires protection of existing agent harnesses.

For example:

- Codex should not modify `.claude/**` simply because it studies Claude's configuration.
- Claude changes should not automatically modify `.codex/**`.

The source conceptualizes them as peer execution adapters.

Evidence: [S0066 L553–L571]

**Peer harnesses, not hierarchical harnesses.**

Neither agent is made the owner of the other's configuration, nor the owner of project architecture.

# **10. KnowledgeOS protection and change authority**

The source explicitly distinguishes:

> Using KnowledgeOS ≠ Changing KnowledgeOS.

An agent may:

- Search KnowledgeOS.
- Read KnowledgeOS.
- Reason from KnowledgeOS.
- Cite KnowledgeOS.
- Identify missing knowledge.

Without automatically changing it.

Knowledge changes should be governed separately.

Evidence: [S0066 L576–L598]

## **10.1 Reconstructed implication**

The source treats the engineering knowledge system as a protected authority.

Agent access for knowledge consumption does not automatically grant authority to alter that system.

The source therefore introduces an implicit separation between:

- **Knowledge consumption**
- **Knowledge modification**

The latter is subject to a separate governance process.

Evidence: [S0066 L576–L598]

# **11. Stop conditions**

The guide defines stop conditions for an agent.

The agent should stop when:

- Architectural authority conflicts.
- Governance authority is unclear.
- Domain ownership is unclear.
- Bounded-context ownership is unclear.
- Implementation requires architectural redesign.
- Authorization is unclear.
- Required evidence is missing.
- Verification produces an unexplained failure.
- The requested change exceeds scope.

Evidence: [S0066 L602–L618]

## **11.1 The stop-and-escalate mechanism**

### **Identify conflict**

### **Cite evidence**

### **Explain impact**

### **STOP**

### **Ask for resolution**

Evidence: [S0066 L618–L639]

The source rejects silent guessing and implementation in the face of unresolved conflict.

This is a safety mechanism for architectural and governance ambiguity.

# **12. Authorization, implementation and verification states**

The guide explicitly distinguishes four states:

- Authorized.
- Implemented.
- Verified.
- Completed.

These are separate states.

The source gives examples of invalid equivalences:

| Incorrect equivalence                                | Source's distinction |
| ---------------------------------------------------- | -------------------- |
| Architecture proposal exists = architecture approved | Not equivalent       |
| Code exists = implementation authorized              | Not equivalent       |
| Tests pass = work completed                          | Not equivalent       |

Evidence: [S0066 L644–L673]

### **State separation**

The guide attempts to prevent the agent from conflating the existence of an artifact, the authority to create it, the verification of its behaviour and the completion of the work.

This is a governance and operational control against premature claims of completion.

# **13. Project state and agent memory**

The source treats project state as a special concern.

It does not assume that agent-specific memory is canonical project state.

For state artifacts, the guide requires questions such as:

- What does it represent?
- Who owns it?
- Who reads it?
- Who may write it?
- Is it authoritative or derived?
- Can multiple agents safely modify it?

The source examples include:

- `.claude/CONTEXT.md`
- `.claude/MEMORY.md`
- `.claude/memory/`

It specifically warns against automatically migrating or sharing these simply because another AI agent needs context.

Ownership must first be established.

Evidence: [S0066 L677–L704]

## **13.1 Extracted principle**

**Agent memory is not automatically project engineering truth.**

State artifacts require explicit ownership, authority and write-permission analysis before they are shared or migrated.

The source extends its ownership principle from documentation and architecture into project state and memory.

# **14. Agent installation qualification**

The guide introduces a read-only cold-boot qualification after installation.

The agent should demonstrate that it can identify:

- KnowledgeOS entry point.
- Governance authority.
- Architecture authority.
- DDD authority.
- ADR navigation.
- Project state.
- Verification mechanisms.

It should also demonstrate understanding of:

- Claude/Codex boundary.
- Shared script usage.
- DDD reasoning.
- Authorization model.
- Stop conditions.

The qualification should make no changes.

Evidence: [S0066 L708–L734]

## **14.1 What cold-boot qualification is intended to establish**

The guide's proposed qualification tests the agent's ability to orient itself within the engineering system without implementation.

It is a read-only qualification rather than an implementation test.

The intended demonstration is that an agent can navigate the authorities and boundaries before it is permitted to perform substantive engineering work.

Evidence: [S0066 L708–L734]

# **15. Independent architecture verification**

The guide proposes independent verification of the agent integration.

The agent that created its harness should not be the sole reviewer.

Verification should examine:

- Whether there is one engineering truth.
- Whether the Claude harness is appropriately bounded.
- Whether the Codex harness is appropriately bounded.
- Whether KnowledgeOS is duplicated.
- Whether DDD rules are duplicated.
- Whether architecture is duplicated.
- Whether governance is duplicated.
- Whether scripts are duplicated.
- Whether cross-harness modifications are unauthorized.
- Whether global configuration has been modified.
- Whether ownership boundaries are correct.

Evidence: [S0066 L738–L763]

**The guide separates installation from verification.**

Creating the integration is not sufficient. The resulting integration should undergo an independent review of its architectural boundaries.

# **16. The repository pattern**

The guide presents a recommended conceptual repository structure:

- `AGENTS.md`
- `.codex/`
- `.claude/`
- `docs/knowledge/portal/INDEX.md`
- `engineering/`
- `scripts/`
- `docs/`
- `tests/`
- `application/`

Evidence: [S0066 L767–L829]

## **16.1 Architectural interpretation**

The structure is not intended to make all agents share the same runtime machinery.

It establishes a separation between:

| Layer                                    | Responsibility                                      |
| ---------------------------------------- | --------------------------------------------------- |
| Agent-specific harness                   | Runtime configuration and agent-specific mechanisms |
| KnowledgeOS / project engineering system | Engineering truth                                   |
| Shared scripts                           | Common engineering capabilities                     |
| Codebase                                 | Shared implementation                               |

The architecture is relationship-oriented rather than merely directory-oriented.

The important relationship is that the agent harnesses consume the engineering system and shared capabilities, while independently operating against the same codebase.

Evidence: [S0066 L767–L829]

# **17. Explicit prohibitions**

The guide enumerates prohibited or discouraged practices.

It rejects:

- Copying KnowledgeOS into `.codex/`.
- Copying KnowledgeOS into `.claude/`.
- Creating separate DDD rulebooks.
- Creating separate architecture rulebooks.
- Duplicating ADRs.
- Copying shared scripts into agent directories.
- Creating Codex versions of Claude hooks unnecessarily.
- Making Claude the owner of project architecture.
- Making Codex the owner of project architecture.
- Automatically migrating Claude memory into KnowledgeOS.
- Treating agent memory as authoritative engineering truth.
- Allowing silent resolution of governance conflicts.

Evidence: [S0066 L831–L855]

**These prohibitions are the negative boundary of the architecture.**

The earlier sections establish what agents should do; this section establishes what they must not do.

# **18. Definition of Done**

The guide defines an extensive completion checklist.

Evidence: [S0066 L859–L883]

The criteria can be reconstructed into four groups.

## **A. Integration infrastructure**

- Project-local agent harness exists.
- Agent operating contract exists.
- KnowledgeOS entry point is referenced.
- Governance authority is referenced.
- Architecture authority is referenced.
- DDD authority is referenced.
- ADR navigation is referenced.
- Shared scripts are discoverable.

## **B. Ownership and separation**

- Agent-specific runtime mechanisms remain agent-specific.
- KnowledgeOS has not been duplicated.
- Architecture has not been duplicated.
- DDD rules have not been duplicated.
- Governance has not been duplicated.
- Shared scripts have not been duplicated.
- Global configuration has not been modified.
- Existing agent harnesses remain protected.

## **C. Operational safeguards**

- Stop conditions are defined.
- Authorization states are distinguished.

## **D. Qualification and verification**

- Cold-boot qualification passes.
- Independent architecture verification passes.

**The source's Definition of Done is not simply "the agent can run."**

It requires navigation, ownership separation, safeguards, qualification and independent verification.

# **19. The final mental model**

The final section consolidates the entire guide into one architectural model:

## **Project Engineering Truth**

KnowledgeOS · Governance · Architecture · DDD · ADRs · Shared Scripts

## **Claude**

.claude/

Claude CLI

## **Codex**

AGENTS.md / .codex/

Codex CLI

**Both operate on the SAME CODEBASE.**

Reconstructed from [S0066 L886–L918]

The final sentence of the source summarizes its thesis:

> Configure AI agents to consume KnowledgeOS; never configure KnowledgeOS to belong to an AI agent.

Evidence: [S0066 L914–L918]

# **20. Critical evaluation of the source**

**The following section is my analysis of S0066, not claims made explicitly by the source.**

## **20.1 What is structurally strong**

### **A. It establishes a shared authority**

The guide consistently prevents the individual agent from becoming the owner of project architecture or engineering truth.

Strong principle

### **B. It addresses duplication at the architectural level**

The "Linked, not copied" principle applies across KnowledgeOS, DDD, architecture, governance, ADRs and shared scripts.

Strong principle

### **C. It separates execution machinery from engineering knowledge**

This makes the multi-agent design extensible. A future agent can potentially be introduced without changing the underlying engineering authority.

Strong architectural separation

### **D. It introduces explicit stop conditions**

The guide does not encourage agents to resolve every uncertainty autonomously. It explicitly requires escalation for important unresolved matters.

Strong governance safeguard

### **E. It distinguishes authorization from implementation and verification**

This is particularly important in a governed engineering system where successful code or tests cannot establish that a change was authorized.

Strong control principle

### **F. It protects peer harnesses**

The guide avoids unnecessary coupling between the agent-specific environments.

Good isolation

### **G. It introduces cold-boot qualification**

The installation is expected to demonstrate its orientation and understanding without making changes.

Good qualification concept

## **20.2 Potential weaknesses and ambiguities**

These are analytical observations, not documented source defects established through repository verification.

| Issue                        | Analytical observation                                                                                                                                  |
| ---------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Authority hierarchy**      | The hierarchy is presented as a linear sequence. Real authority conflicts may not be resolved by simple ordering alone.                                 |
| **KnowledgeOS authority**    | The guide uses KnowledgeOS and governance together at the top, but does not fully explain conflict resolution between individual authoritative records. |
| **Agent permissions**        | It says what an agent may modify and when it should stop, but does not define a concrete permission-enforcement mechanism.                              |
| **Shared scripts**           | Agent-neutral scripts are recommended, but the guide does not specify how scripts are versioned, governed or validated.                                 |
| **Cold-boot qualification**  | It specifies what should be demonstrated, but not a detailed standardized qualification protocol or scoring criteria.                                   |
| **Independent verification** | It requires independent review but does not specify reviewer independence criteria or a formal evidence protocol.                                       |
| **Project state**            | It correctly asks ownership questions but does not establish a complete project-state model.                                                            |
| **Agent capabilities**       | Different agent capabilities and their corresponding authorization boundaries are not deeply formalized.                                                |
| **Change governance**        | The distinction between using and modifying KnowledgeOS is established, but the full change workflow is not described.                                  |
| **Verification failure**     | The guide requires stopping on unexplained failures but does not establish a failure-classification and remediation protocol.                           |

[B] Analytical assessment based on the structure and coverage of S0066.

These are possible areas for further development, not grounds to reject the guide's central architecture.

# **21. Knowledge extracted from S0066**

The following is the compact conceptual reconstruction of the knowledge contained in this source.

# **Multi-agent KnowledgeOS integration model**

**1. Authority**

One project engineering truth is authoritative.

**2. Consumption**

Agents navigate and consume engineering knowledge instead of reproducing it.

**3. Execution**

Agent-specific harnesses provide the execution machinery.

**4. Shared infrastructure**

Common engineering scripts and the same codebase support the different agents.

**5. DDD reasoning**

Agents reason from domain responsibility, ownership, boundaries and invariants rather than beginning with code.

**6. Governance**

Architecture and governance authority precede implementation decisions.

**7. Safety**

Agents stop, cite evidence and escalate unresolved conflicts.

**8. Separation**

Agent harnesses, KnowledgeOS, project state and shared infrastructure have distinct ownership boundaries.

**9. Qualification**

Integration must be qualified read-only and independently verified.

[A] Reconstruction from S0066, especially L53–L99, L103–L147, L330–L468, L471–L704 and L708–L883.

# **22. Research questions arising from the source**

These questions arise from the source itself and its incompletely formalized aspects. They are not decisions.

1. How should conflicting authorities within KnowledgeOS be resolved without relying on a simple linear hierarchy?
2. What formal authorization mechanism should govern agent write access?
3. Should cold-boot qualification have a standardized evidence record?
4. What formal ownership model should govern shared project state?
5. How should shared engineering scripts be governed and versioned?
6. What minimum independent-verification criteria should be mandatory?
7. How should agents report authorization, implementation, verification and completion as separate states?
8. How should agent capabilities be mapped to explicit permitted and prohibited actions?

# **23. Completion assessment**

**Primary source reconstruction**

Complete

**Conceptual extraction**

Complete

**Architecture reconstruction**

Complete — conceptual model

**Critical evaluation**

Complete

**Evidence-based locators**

Applied

**Referenced repository artifacts**

Not verified

**External research**

Not undertaken

**This study reconstructs the conceptual architecture described in S0066. It does not certify the actual repository implementation or the current existence, content or authority of the referenced files.**

The source is sufficiently complete for reconstructing its principal contribution: the proposed architecture and operating principles for integrating AI agents with KnowledgeOS.

**S0066 study: Complete within the declared source-only scope.**

developer-guide-set-up-ai-agents-with-knowledgeos(1).md