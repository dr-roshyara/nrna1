# **Yes — we can turn the 97 architectural principles into an Architecture Harness for Claude Code CLI**

**Instead of asking Claude Code to "behave like a good software architect," we should build a system that makes architectural discipline part of its workflow.**

This is a much stronger approach than putting 97 rules into `CLAUDE.md`.

The idea is to build an **Architectural Engineering Harness (AEH)** for Claude Code that guides and constrains how Claude explores a domain, proposes architecture, makes decisions, implements changes, and verifies results.

Claude Code already provides the mechanisms needed for such a system: `CLAUDE.md`, path-specific rules, skills, subagents, hooks and MCP. The official guidance distinguishes persistent context, procedural workflows, delegated work and deterministic enforcement.&#x20;

[image](https://www.google.com/s2/favicons?domain=https://claude.com\&sz=32)

Claude by Anthropic+1



# **1. The fundamental idea**

We don't want this:

\#chatgpt-mermaid-\_r_3mu\_{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;fill:rgb(13, 13, 13);}@keyframes edge-animation-frame{from{stroke-dashoffset:0;}}@keyframes dash{to{stroke-dashoffset:0;}}#chatgpt-mermaid-\_r_3mu\_ .edge-animation-slow{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 50s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3mu\_ .edge-animation-fast{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 20s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3mu\_ .error-icon{fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_3mu\_ .error-text{fill:rgb(13, 13, 13);stroke:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mu\_ .edge-thickness-normal{stroke-width:1px;}#chatgpt-mermaid-\_r_3mu\_ .edge-thickness-thick{stroke-width:3.5px;}#chatgpt-mermaid-\_r_3mu\_ .edge-pattern-solid{stroke-dasharray:0;}#chatgpt-mermaid-\_r_3mu\_ .edge-thickness-invisible{stroke-width:0;fill:none;}#chatgpt-mermaid-\_r_3mu\_ .edge-pattern-dashed{stroke-dasharray:3;}#chatgpt-mermaid-\_r_3mu\_ .edge-pattern-dotted{stroke-dasharray:2;}#chatgpt-mermaid-\_r_3mu\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mu\_ .marker.cross{stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mu\_ svg{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;}#chatgpt-mermaid-\_r_3mu\_ p{margin:0;}#chatgpt-mermaid-\_r_3mu\_ .label{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mu\_ .cluster-label text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mu\_ .cluster-label span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mu\_ .cluster-label span p{background-color:transparent;}#chatgpt-mermaid-\_r_3mu\_ .label text,#chatgpt-mermaid-\_r_3mu\_ span{fill:rgb(13, 13, 13);color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mu\_ .node rect,#chatgpt-mermaid-\_r_3mu\_ .node circle,#chatgpt-mermaid-\_r_3mu\_ .node ellipse,#chatgpt-mermaid-\_r_3mu\_ .node polygon,#chatgpt-mermaid-\_r_3mu\_ .node path{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_3mu\_ .rough-node .label text,#chatgpt-mermaid-\_r_3mu\_ .node .label text,#chatgpt-mermaid-\_r_3mu\_ .image-shape .label,#chatgpt-mermaid-\_r_3mu\_ .icon-shape .label{text-anchor:middle;}#chatgpt-mermaid-\_r_3mu\_ .node .katex path{fill:#000;stroke:#000;stroke-width:1px;}#chatgpt-mermaid-\_r_3mu\_ .rough-node .label,#chatgpt-mermaid-\_r_3mu\_ .node .label,#chatgpt-mermaid-\_r_3mu\_ .image-shape .label,#chatgpt-mermaid-\_r_3mu\_ .icon-shape .label{text-align:center;}#chatgpt-mermaid-\_r_3mu\_ .node.clickable{cursor:pointer;}#chatgpt-mermaid-\_r_3mu\_ .root .anchor path{fill:rgb(143, 143, 143)!important;stroke-width:0;stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mu\_ .arrowheadPath{fill:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mu\_ .edgePath .path{stroke:rgb(143, 143, 143);stroke-width:1px;}#chatgpt-mermaid-\_r_3mu\_ .flowchart-link{stroke:rgb(143, 143, 143);fill:none;}#chatgpt-mermaid-\_r_3mu\_ .edgeLabel{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_3mu\_ .edgeLabel p{background-color:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3mu\_ .edgeLabel rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3mu\_ .labelBkg{background-color:rgba(252, 252, 252, 0.5);}#chatgpt-mermaid-\_r_3mu\_ .cluster rect{fill:rgb(243, 243, 243);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_3mu\_ .cluster text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mu\_ .cluster span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mu\_ div.mermaidTooltip{position:absolute;text-align:center;max-width:200px;padding:2px;font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:12px;background:rgb(243, 243, 243);border:1px solid rgba(0, 0, 0, 0.1);border-radius:2px;pointer-events:none;z-index:100;}#chatgpt-mermaid-\_r_3mu\_ .flowchartTitleText{text-anchor:middle;font-size:18px;fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mu\_ rect.text{fill:none;stroke-width:0;}#chatgpt-mermaid-\_r_3mu\_ .icon-shape,#chatgpt-mermaid-\_r_3mu\_ .image-shape{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_3mu\_ .icon-shape p,#chatgpt-mermaid-\_r_3mu\_ .image-shape p{background-color:rgb(252, 252, 252);padding:2px;}#chatgpt-mermaid-\_r_3mu\_ .icon-shape .label rect,#chatgpt-mermaid-\_r_3mu\_ .image-shape .label rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3mu\_ .label-icon{display:inline-block;height:1em;overflow:visible;vertical-align:-0.125em;}#chatgpt-mermaid-\_r_3mu\_ .node .label-icon path{fill:currentColor;stroke:revert;stroke-width:revert;}#chatgpt-mermaid-\_r_3mu\_ .node .neo-node{stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].node rect,#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].cluster rect,#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].node polygon{stroke:url(#chatgpt-mermaid-\_r_3mu\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].swimlane.cluster rect{filter:none;}#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].node path{stroke:url(#chatgpt-mermaid-\_r_3mu\_-gradient);stroke-width:1px;}#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].node .outer-path{filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].node .neo-line path{stroke:rgb(83, 154, 248);filter:none;}#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].node circle{stroke:url(#chatgpt-mermaid-\_r_3mu\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].node circle .state-start{fill:#000000;}#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].icon-shape .icon{fill:url(#chatgpt-mermaid-\_r_3mu\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mu\_ [data-look="neo"].icon-shape .icon-neo path{stroke:url(#chatgpt-mermaid-\_r_3mu\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mu\_ .node text{font-size:14px;font-weight:600;letter-spacing:normal;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_3mu\_ .edgeLabels text{font-size:13px;font-weight:600;letter-spacing:-0.08px;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_3mu\_ .node tspan[font-weight="normal"],#chatgpt-mermaid-\_r_3mu\_ .edgeLabels tspan[font-weight="normal"]{font-weight:600;}#chatgpt-mermaid-\_r_3mu\_ .edgeLabel .label rect{opacity:1;rx:13px;ry:13px;fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-width:1px;}#chatgpt-mermaid-\_r_3mu\_ .node rect,#chatgpt-mermaid-\_r_3mu\_ .node circle,#chatgpt-mermaid-\_r_3mu\_ .node ellipse,#chatgpt-mermaid-\_r_3mu\_ .node polygon,#chatgpt-mermaid-\_r_3mu\_ .node path{fill:rgb(229, 243, 255);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_3mu\_ .node rect{rx:16px;ry:16px;}#chatgpt-mermaid-\_r_3mu\_ .mermaid-decision .label-container{fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-dasharray:2,2;}#chatgpt-mermaid-\_r_3mu\_ .edgePaths .flowchart-link{stroke:rgb(143, 143, 143);stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;}#chatgpt-mermaid-\_r_3mu\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mu\_ :root{--mermaid-font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";}User asks ClaudeClaude writes codeTestsDone

This is too simplistic for architectural work.

Instead:

\#chatgpt-mermaid-\_r_3mv\_{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;fill:rgb(13, 13, 13);}@keyframes edge-animation-frame{from{stroke-dashoffset:0;}}@keyframes dash{to{stroke-dashoffset:0;}}#chatgpt-mermaid-\_r_3mv\_ .edge-animation-slow{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 50s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3mv\_ .edge-animation-fast{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 20s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3mv\_ .error-icon{fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_3mv\_ .error-text{fill:rgb(13, 13, 13);stroke:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mv\_ .edge-thickness-normal{stroke-width:1px;}#chatgpt-mermaid-\_r_3mv\_ .edge-thickness-thick{stroke-width:3.5px;}#chatgpt-mermaid-\_r_3mv\_ .edge-pattern-solid{stroke-dasharray:0;}#chatgpt-mermaid-\_r_3mv\_ .edge-thickness-invisible{stroke-width:0;fill:none;}#chatgpt-mermaid-\_r_3mv\_ .edge-pattern-dashed{stroke-dasharray:3;}#chatgpt-mermaid-\_r_3mv\_ .edge-pattern-dotted{stroke-dasharray:2;}#chatgpt-mermaid-\_r_3mv\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mv\_ .marker.cross{stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mv\_ svg{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;}#chatgpt-mermaid-\_r_3mv\_ p{margin:0;}#chatgpt-mermaid-\_r_3mv\_ .label{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mv\_ .cluster-label text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mv\_ .cluster-label span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mv\_ .cluster-label span p{background-color:transparent;}#chatgpt-mermaid-\_r_3mv\_ .label text,#chatgpt-mermaid-\_r_3mv\_ span{fill:rgb(13, 13, 13);color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mv\_ .node rect,#chatgpt-mermaid-\_r_3mv\_ .node circle,#chatgpt-mermaid-\_r_3mv\_ .node ellipse,#chatgpt-mermaid-\_r_3mv\_ .node polygon,#chatgpt-mermaid-\_r_3mv\_ .node path{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_3mv\_ .rough-node .label text,#chatgpt-mermaid-\_r_3mv\_ .node .label text,#chatgpt-mermaid-\_r_3mv\_ .image-shape .label,#chatgpt-mermaid-\_r_3mv\_ .icon-shape .label{text-anchor:middle;}#chatgpt-mermaid-\_r_3mv\_ .node .katex path{fill:#000;stroke:#000;stroke-width:1px;}#chatgpt-mermaid-\_r_3mv\_ .rough-node .label,#chatgpt-mermaid-\_r_3mv\_ .node .label,#chatgpt-mermaid-\_r_3mv\_ .image-shape .label,#chatgpt-mermaid-\_r_3mv\_ .icon-shape .label{text-align:center;}#chatgpt-mermaid-\_r_3mv\_ .node.clickable{cursor:pointer;}#chatgpt-mermaid-\_r_3mv\_ .root .anchor path{fill:rgb(143, 143, 143)!important;stroke-width:0;stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mv\_ .arrowheadPath{fill:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mv\_ .edgePath .path{stroke:rgb(143, 143, 143);stroke-width:1px;}#chatgpt-mermaid-\_r_3mv\_ .flowchart-link{stroke:rgb(143, 143, 143);fill:none;}#chatgpt-mermaid-\_r_3mv\_ .edgeLabel{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_3mv\_ .edgeLabel p{background-color:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3mv\_ .edgeLabel rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3mv\_ .labelBkg{background-color:rgba(252, 252, 252, 0.5);}#chatgpt-mermaid-\_r_3mv\_ .cluster rect{fill:rgb(243, 243, 243);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_3mv\_ .cluster text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mv\_ .cluster span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mv\_ div.mermaidTooltip{position:absolute;text-align:center;max-width:200px;padding:2px;font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:12px;background:rgb(243, 243, 243);border:1px solid rgba(0, 0, 0, 0.1);border-radius:2px;pointer-events:none;z-index:100;}#chatgpt-mermaid-\_r_3mv\_ .flowchartTitleText{text-anchor:middle;font-size:18px;fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3mv\_ rect.text{fill:none;stroke-width:0;}#chatgpt-mermaid-\_r_3mv\_ .icon-shape,#chatgpt-mermaid-\_r_3mv\_ .image-shape{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_3mv\_ .icon-shape p,#chatgpt-mermaid-\_r_3mv\_ .image-shape p{background-color:rgb(252, 252, 252);padding:2px;}#chatgpt-mermaid-\_r_3mv\_ .icon-shape .label rect,#chatgpt-mermaid-\_r_3mv\_ .image-shape .label rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3mv\_ .label-icon{display:inline-block;height:1em;overflow:visible;vertical-align:-0.125em;}#chatgpt-mermaid-\_r_3mv\_ .node .label-icon path{fill:currentColor;stroke:revert;stroke-width:revert;}#chatgpt-mermaid-\_r_3mv\_ .node .neo-node{stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].node rect,#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].cluster rect,#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].node polygon{stroke:url(#chatgpt-mermaid-\_r_3mv\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].swimlane.cluster rect{filter:none;}#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].node path{stroke:url(#chatgpt-mermaid-\_r_3mv\_-gradient);stroke-width:1px;}#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].node .outer-path{filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].node .neo-line path{stroke:rgb(83, 154, 248);filter:none;}#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].node circle{stroke:url(#chatgpt-mermaid-\_r_3mv\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].node circle .state-start{fill:#000000;}#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].icon-shape .icon{fill:url(#chatgpt-mermaid-\_r_3mv\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mv\_ [data-look="neo"].icon-shape .icon-neo path{stroke:url(#chatgpt-mermaid-\_r_3mv\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3mv\_ .node text{font-size:14px;font-weight:600;letter-spacing:normal;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_3mv\_ .edgeLabels text{font-size:13px;font-weight:600;letter-spacing:-0.08px;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_3mv\_ .node tspan[font-weight="normal"],#chatgpt-mermaid-\_r_3mv\_ .edgeLabels tspan[font-weight="normal"]{font-weight:600;}#chatgpt-mermaid-\_r_3mv\_ .edgeLabel .label rect{opacity:1;rx:13px;ry:13px;fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-width:1px;}#chatgpt-mermaid-\_r_3mv\_ .node rect,#chatgpt-mermaid-\_r_3mv\_ .node circle,#chatgpt-mermaid-\_r_3mv\_ .node ellipse,#chatgpt-mermaid-\_r_3mv\_ .node polygon,#chatgpt-mermaid-\_r_3mv\_ .node path{fill:rgb(229, 243, 255);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_3mv\_ .node rect{rx:16px;ry:16px;}#chatgpt-mermaid-\_r_3mv\_ .mermaid-decision .label-container{fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-dasharray:2,2;}#chatgpt-mermaid-\_r_3mv\_ .edgePaths .flowchart-link{stroke:rgb(143, 143, 143);stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;}#chatgpt-mermaid-\_r_3mv\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3mv\_ :root{--mermaid-font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";}Architectural RequestUnderstand ContextUnderstand DomainIdentify ConstraintsExplore AlternativesArchitectural EvaluationDecision required?Human Architect ReviewImplementation PlanIncremental ImplementationAutomated VerificationArchitecture ReviewEvidence and DecisionRecordsClose or ContinueYesApproved

**Claude should not automatically jump from a request to code.**

It should first determine whether the request is:

- A business/domain change.
- An architectural change.
- An implementation task.
- A technical investigation.
- A defect.
- A refactoring.
- An operational change.

Each category requires a different architectural process.

# **2. Architecture Harness architecture**

I would design the harness itself as a small governance system.

\#chatgpt-mermaid-\_r_3n0\_{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;fill:rgb(13, 13, 13);}@keyframes edge-animation-frame{from{stroke-dashoffset:0;}}@keyframes dash{to{stroke-dashoffset:0;}}#chatgpt-mermaid-\_r_3n0\_ .edge-animation-slow{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 50s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3n0\_ .edge-animation-fast{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 20s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3n0\_ .error-icon{fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_3n0\_ .error-text{fill:rgb(13, 13, 13);stroke:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3n0\_ .edge-thickness-normal{stroke-width:1px;}#chatgpt-mermaid-\_r_3n0\_ .edge-thickness-thick{stroke-width:3.5px;}#chatgpt-mermaid-\_r_3n0\_ .edge-pattern-solid{stroke-dasharray:0;}#chatgpt-mermaid-\_r_3n0\_ .edge-thickness-invisible{stroke-width:0;fill:none;}#chatgpt-mermaid-\_r_3n0\_ .edge-pattern-dashed{stroke-dasharray:3;}#chatgpt-mermaid-\_r_3n0\_ .edge-pattern-dotted{stroke-dasharray:2;}#chatgpt-mermaid-\_r_3n0\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3n0\_ .marker.cross{stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3n0\_ svg{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;}#chatgpt-mermaid-\_r_3n0\_ p{margin:0;}#chatgpt-mermaid-\_r_3n0\_ .label{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3n0\_ .cluster-label text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3n0\_ .cluster-label span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3n0\_ .cluster-label span p{background-color:transparent;}#chatgpt-mermaid-\_r_3n0\_ .label text,#chatgpt-mermaid-\_r_3n0\_ span{fill:rgb(13, 13, 13);color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3n0\_ .node rect,#chatgpt-mermaid-\_r_3n0\_ .node circle,#chatgpt-mermaid-\_r_3n0\_ .node ellipse,#chatgpt-mermaid-\_r_3n0\_ .node polygon,#chatgpt-mermaid-\_r_3n0\_ .node path{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_3n0\_ .rough-node .label text,#chatgpt-mermaid-\_r_3n0\_ .node .label text,#chatgpt-mermaid-\_r_3n0\_ .image-shape .label,#chatgpt-mermaid-\_r_3n0\_ .icon-shape .label{text-anchor:middle;}#chatgpt-mermaid-\_r_3n0\_ .node .katex path{fill:#000;stroke:#000;stroke-width:1px;}#chatgpt-mermaid-\_r_3n0\_ .rough-node .label,#chatgpt-mermaid-\_r_3n0\_ .node .label,#chatgpt-mermaid-\_r_3n0\_ .image-shape .label,#chatgpt-mermaid-\_r_3n0\_ .icon-shape .label{text-align:center;}#chatgpt-mermaid-\_r_3n0\_ .node.clickable{cursor:pointer;}#chatgpt-mermaid-\_r_3n0\_ .root .anchor path{fill:rgb(143, 143, 143)!important;stroke-width:0;stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3n0\_ .arrowheadPath{fill:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3n0\_ .edgePath .path{stroke:rgb(143, 143, 143);stroke-width:1px;}#chatgpt-mermaid-\_r_3n0\_ .flowchart-link{stroke:rgb(143, 143, 143);fill:none;}#chatgpt-mermaid-\_r_3n0\_ .edgeLabel{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_3n0\_ .edgeLabel p{background-color:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3n0\_ .edgeLabel rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3n0\_ .labelBkg{background-color:rgba(252, 252, 252, 0.5);}#chatgpt-mermaid-\_r_3n0\_ .cluster rect{fill:rgb(243, 243, 243);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_3n0\_ .cluster text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3n0\_ .cluster span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3n0\_ div.mermaidTooltip{position:absolute;text-align:center;max-width:200px;padding:2px;font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:12px;background:rgb(243, 243, 243);border:1px solid rgba(0, 0, 0, 0.1);border-radius:2px;pointer-events:none;z-index:100;}#chatgpt-mermaid-\_r_3n0\_ .flowchartTitleText{text-anchor:middle;font-size:18px;fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3n0\_ rect.text{fill:none;stroke-width:0;}#chatgpt-mermaid-\_r_3n0\_ .icon-shape,#chatgpt-mermaid-\_r_3n0\_ .image-shape{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_3n0\_ .icon-shape p,#chatgpt-mermaid-\_r_3n0\_ .image-shape p{background-color:rgb(252, 252, 252);padding:2px;}#chatgpt-mermaid-\_r_3n0\_ .icon-shape .label rect,#chatgpt-mermaid-\_r_3n0\_ .image-shape .label rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3n0\_ .label-icon{display:inline-block;height:1em;overflow:visible;vertical-align:-0.125em;}#chatgpt-mermaid-\_r_3n0\_ .node .label-icon path{fill:currentColor;stroke:revert;stroke-width:revert;}#chatgpt-mermaid-\_r_3n0\_ .node .neo-node{stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].node rect,#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].cluster rect,#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].node polygon{stroke:url(#chatgpt-mermaid-\_r_3n0\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].swimlane.cluster rect{filter:none;}#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].node path{stroke:url(#chatgpt-mermaid-\_r_3n0\_-gradient);stroke-width:1px;}#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].node .outer-path{filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].node .neo-line path{stroke:rgb(83, 154, 248);filter:none;}#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].node circle{stroke:url(#chatgpt-mermaid-\_r_3n0\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].node circle .state-start{fill:#000000;}#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].icon-shape .icon{fill:url(#chatgpt-mermaid-\_r_3n0\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3n0\_ [data-look="neo"].icon-shape .icon-neo path{stroke:url(#chatgpt-mermaid-\_r_3n0\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3n0\_ .node text{font-size:14px;font-weight:600;letter-spacing:normal;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_3n0\_ .edgeLabels text{font-size:13px;font-weight:600;letter-spacing:-0.08px;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_3n0\_ .node tspan[font-weight="normal"],#chatgpt-mermaid-\_r_3n0\_ .edgeLabels tspan[font-weight="normal"]{font-weight:600;}#chatgpt-mermaid-\_r_3n0\_ .edgeLabel .label rect{opacity:1;rx:13px;ry:13px;fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-width:1px;}#chatgpt-mermaid-\_r_3n0\_ .node rect,#chatgpt-mermaid-\_r_3n0\_ .node circle,#chatgpt-mermaid-\_r_3n0\_ .node ellipse,#chatgpt-mermaid-\_r_3n0\_ .node polygon,#chatgpt-mermaid-\_r_3n0\_ .node path{fill:rgb(229, 243, 255);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_3n0\_ .node rect{rx:16px;ry:16px;}#chatgpt-mermaid-\_r_3n0\_ .mermaid-decision .label-container{fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-dasharray:2,2;}#chatgpt-mermaid-\_r_3n0\_ .edgePaths .flowchart-link{stroke:rgb(143, 143, 143);stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;}#chatgpt-mermaid-\_r_3n0\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3n0\_ :root{--mermaid-font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";}Human ArchitectArchitecture GovernanceHarnessArchitectural PrinciplesContext DiscoveryArchitecture WorkflowReview & VerificationPrinciple RulesDomain & ArchitectureEvidenceArchitecture SkillsSpecialist AgentsDeterministic HooksClaude CodeArchitecture ArtifactsADRsDomain ModelsImplementation PlansTest EvidenceArchitecture Review

The harness has six primary components:

| Component                   | Responsibility                                    |
| --------------------------- | ------------------------------------------------- |
| Architectural Constitution  | Permanent principles and boundaries               |
| Architecture Context Engine | Gather existing architectural and domain facts    |
| Workflow Skills             | Enforce process for different tasks               |
| Specialist Agents           | Independent analysis and review                   |
| Enforcement Hooks           | Deterministic controls                            |
| Evidence Repository         | Decisions, assumptions, analysis and verification |

# **3. The 97 Things should not become 97 instructions**

This is probably the most important design decision.

**If we place 97 principles in Claude's context, we risk creating an instruction-heavy system that is less effective, not more effective.**

We should transform the 97 lessons into four different kinds of controls.

### **A. Hard invariants**

Enforce

Rules that must not be violated.

Examples: no unauthorised production changes, no bypassing required domain invariants, no destructive operation without permission.

### **B. Decision heuristics**

Evaluate

Rules that guide architectural judgment.

Examples: simplicity, performance, cost, trade-offs, avoiding premature generalisation.

### **C. Workflow gates**

Process

Steps that must happen before certain activities.

Examples: domain discovery before design, alternatives before decision, approval before implementation.

### **D. Review heuristics**

Critique

Questions used to evaluate work.

Examples: maintainability, complexity, operational readiness, user acceptance, data integrity.

## **Mapping the book to the harness**

| Principles from the book             | Harness mechanism                            |
| ------------------------------------ | -------------------------------------------- |
| Simplify essential complexity        | Architecture review checklist                |
| Business drives                      | Domain discovery skill                       |
| Understand the business domain       | Mandatory context discovery workflow         |
| Seek value in requested capabilities | Requirements analysis skill                  |
| Record your rationale                | ADR workflow                                 |
| Challenge assumptions                | Independent reviewer agent                   |
| Start with a walking skeleton        | Implementation planning rule                 |
| Architects must be hands-on          | Evidence from code and tests                 |
| Everything will ultimately fail      | Resilience review                            |
| Quantify                             | Quality attribute analysis                   |
| Scope is the enemy of success        | Scope-control workflow                       |
| Avoid cleverness                     | Code simplification reviewer                 |
| Focus on support and maintenance     | Operational readiness review                 |
| Architecture is about balancing      | Decision matrix and trade-off analysis       |
| Don't be a problem solver            | Ask before expanding scope                   |
| You can't future-proof solutions     | Explicit assumptions and evolutionary design |
| Great software is grown              | Incremental implementation workflow          |

# **4. Proposed repository structure**

I would create a reusable Claude Code architectural harness that could be applied to PublicDigit, Bhumi Market, or another software project.

```
project/
│
├── CLAUDE.md
│
├── docs/
│   └── architecture/
│       ├── architecture-context.md
│       ├── domain-map.md
│       ├── quality-attributes.md
│       ├── architectural-constraints.md
│       ├── decision-index.md
│       ├── architecture-principles.md
│       └── governance/
│           ├── approvals.md
│           └── change-authorisation.md
│
├── architecture/
│   ├── decisions/
│   │   ├── ADR-001.md
│   │   └── ...
│   ├── models/
│   ├── assessments/
│   ├── plans/
│   └── reviews/
│
├── .claude/
│   │
│   ├── rules/
│   │   ├── architecture.md
│   │   ├── domain-driven-design.md
│   │   ├── implementation.md
│   │   ├── testing.md
│   │   ├── security.md
│   │   └── documentation.md
│   │
│   ├── skills/
│   │   ├── architecture-discovery/
│   │   │   └── SKILL.md
│   │   ├── architecture-review/
│   │   │   └── SKILL.md
│   │   ├── domain-discovery/
│   │   │   └── SKILL.md
│   │   ├── architecture-decision/
│   │   │   └── SKILL.md
│   │   ├── implementation-planning/
│   │   │   └── SKILL.md
│   │   ├── vertical-slice/
│   │   │   └── SKILL.md
│   │   ├── change-impact-analysis/
│   │   │   └── SKILL.md
│   │   ├── quality-attributes/
│   │   │   └── SKILL.md
│   │   └── release-readiness/
│   │       └── SKILL.md
│   │
│   ├── agents/
│   │   ├── architecture-reviewer.md
│   │   ├── domain-reviewer.md
│   │   ├── security-reviewer.md
│   │   ├── performance-reviewer.md
│   │   ├── maintainability-reviewer.md
│   │   └── test-verifier.md
│   │
│   └── settings.json
│
└── scripts/
    └── architecture/
        ├── validate-adr.sh
        ├── validate-architecture.sh
        └── verify-scope.sh
```

**The objective is not to build a large framework. The objective is to create a small, reusable architectural control system.**

# **5. CLAUDE.md — the architectural constitution**

The root `CLAUDE.md` should be deliberately short.

It should not contain every workflow or every architectural principle.

It should function as the entry point to the architecture harness.

For example:

```

# Architectural Engineering Harness

## Role

Act as an engineering collaborator operating under architectural
governance.

Do not assume that a requested implementation is architecturally
correct merely because it is technically feasible.

## Architectural Discipline

Before material architectural changes:

1. Discover the relevant business domain and existing architecture.
2. Identify applicable decisions, constraints and invariants.
3. Identify the problem and intended business value.
4. Assess whether the change affects architecture or domain boundaries.
5. Identify risks and alternatives.
6. Respect the required human approval gates.

## Decision Principles

- Prefer simplicity over unnecessary generality.
- Preserve essential domain complexity.
- Do not introduce accidental complexity.
- Do not invent domain rules.
- Challenge assumptions, including your own.
- Make trade-offs explicit.
- Design for maintainability and evolution.
- Remain hands-on and verify implementation.
- Do not future-proof through speculative abstractions.

## Governance

Existing accepted decisions are authoritative within their scope.

Do not silently change accepted decisions.

Do not treat proposals, assumptions or recommendations as approved.

Do not perform an implementation beyond the authorised scope.

## Evidence

Architectural conclusions must distinguish:

- Facts
- Existing decisions
- Assumptions
- Proposals
- Risks
- Unresolved questions

## Workflow

Use the relevant architecture skill before undertaking
major architectural work.

Use independent review when the change affects
domain invariants, boundaries, security or data integrity.

Verify implementation through actual tests and evidence.

```

This is the persistent constitutional layer.

# **6. The Architectural Decision Protocol (ADP)**

I would make this the core workflow of the harness.

Every architectural task passes through an appropriate subset of this protocol.

**ADP — Architectural Decision Protocol**

\#chatgpt-mermaid-\_r_3o3\_{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;fill:rgb(13, 13, 13);}@keyframes edge-animation-frame{from{stroke-dashoffset:0;}}@keyframes dash{to{stroke-dashoffset:0;}}#chatgpt-mermaid-\_r_3o3\_ .edge-animation-slow{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 50s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3o3\_ .edge-animation-fast{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 20s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3o3\_ .error-icon{fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_3o3\_ .error-text{fill:rgb(13, 13, 13);stroke:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3o3\_ .edge-thickness-normal{stroke-width:1px;}#chatgpt-mermaid-\_r_3o3\_ .edge-thickness-thick{stroke-width:3.5px;}#chatgpt-mermaid-\_r_3o3\_ .edge-pattern-solid{stroke-dasharray:0;}#chatgpt-mermaid-\_r_3o3\_ .edge-thickness-invisible{stroke-width:0;fill:none;}#chatgpt-mermaid-\_r_3o3\_ .edge-pattern-dashed{stroke-dasharray:3;}#chatgpt-mermaid-\_r_3o3\_ .edge-pattern-dotted{stroke-dasharray:2;}#chatgpt-mermaid-\_r_3o3\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3o3\_ .marker.cross{stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3o3\_ svg{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;}#chatgpt-mermaid-\_r_3o3\_ p{margin:0;}#chatgpt-mermaid-\_r_3o3\_ .label{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3o3\_ .cluster-label text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3o3\_ .cluster-label span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3o3\_ .cluster-label span p{background-color:transparent;}#chatgpt-mermaid-\_r_3o3\_ .label text,#chatgpt-mermaid-\_r_3o3\_ span{fill:rgb(13, 13, 13);color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3o3\_ .node rect,#chatgpt-mermaid-\_r_3o3\_ .node circle,#chatgpt-mermaid-\_r_3o3\_ .node ellipse,#chatgpt-mermaid-\_r_3o3\_ .node polygon,#chatgpt-mermaid-\_r_3o3\_ .node path{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_3o3\_ .rough-node .label text,#chatgpt-mermaid-\_r_3o3\_ .node .label text,#chatgpt-mermaid-\_r_3o3\_ .image-shape .label,#chatgpt-mermaid-\_r_3o3\_ .icon-shape .label{text-anchor:middle;}#chatgpt-mermaid-\_r_3o3\_ .node .katex path{fill:#000;stroke:#000;stroke-width:1px;}#chatgpt-mermaid-\_r_3o3\_ .rough-node .label,#chatgpt-mermaid-\_r_3o3\_ .node .label,#chatgpt-mermaid-\_r_3o3\_ .image-shape .label,#chatgpt-mermaid-\_r_3o3\_ .icon-shape .label{text-align:center;}#chatgpt-mermaid-\_r_3o3\_ .node.clickable{cursor:pointer;}#chatgpt-mermaid-\_r_3o3\_ .root .anchor path{fill:rgb(143, 143, 143)!important;stroke-width:0;stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3o3\_ .arrowheadPath{fill:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3o3\_ .edgePath .path{stroke:rgb(143, 143, 143);stroke-width:1px;}#chatgpt-mermaid-\_r_3o3\_ .flowchart-link{stroke:rgb(143, 143, 143);fill:none;}#chatgpt-mermaid-\_r_3o3\_ .edgeLabel{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_3o3\_ .edgeLabel p{background-color:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3o3\_ .edgeLabel rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3o3\_ .labelBkg{background-color:rgba(252, 252, 252, 0.5);}#chatgpt-mermaid-\_r_3o3\_ .cluster rect{fill:rgb(243, 243, 243);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_3o3\_ .cluster text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3o3\_ .cluster span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3o3\_ div.mermaidTooltip{position:absolute;text-align:center;max-width:200px;padding:2px;font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:12px;background:rgb(243, 243, 243);border:1px solid rgba(0, 0, 0, 0.1);border-radius:2px;pointer-events:none;z-index:100;}#chatgpt-mermaid-\_r_3o3\_ .flowchartTitleText{text-anchor:middle;font-size:18px;fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3o3\_ rect.text{fill:none;stroke-width:0;}#chatgpt-mermaid-\_r_3o3\_ .icon-shape,#chatgpt-mermaid-\_r_3o3\_ .image-shape{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_3o3\_ .icon-shape p,#chatgpt-mermaid-\_r_3o3\_ .image-shape p{background-color:rgb(252, 252, 252);padding:2px;}#chatgpt-mermaid-\_r_3o3\_ .icon-shape .label rect,#chatgpt-mermaid-\_r_3o3\_ .image-shape .label rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3o3\_ .label-icon{display:inline-block;height:1em;overflow:visible;vertical-align:-0.125em;}#chatgpt-mermaid-\_r_3o3\_ .node .label-icon path{fill:currentColor;stroke:revert;stroke-width:revert;}#chatgpt-mermaid-\_r_3o3\_ .node .neo-node{stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].node rect,#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].cluster rect,#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].node polygon{stroke:url(#chatgpt-mermaid-\_r_3o3\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].swimlane.cluster rect{filter:none;}#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].node path{stroke:url(#chatgpt-mermaid-\_r_3o3\_-gradient);stroke-width:1px;}#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].node .outer-path{filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].node .neo-line path{stroke:rgb(83, 154, 248);filter:none;}#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].node circle{stroke:url(#chatgpt-mermaid-\_r_3o3\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].node circle .state-start{fill:#000000;}#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].icon-shape .icon{fill:url(#chatgpt-mermaid-\_r_3o3\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3o3\_ [data-look="neo"].icon-shape .icon-neo path{stroke:url(#chatgpt-mermaid-\_r_3o3\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3o3\_ .node text{font-size:14px;font-weight:600;letter-spacing:normal;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_3o3\_ .edgeLabels text{font-size:13px;font-weight:600;letter-spacing:-0.08px;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_3o3\_ .node tspan[font-weight="normal"],#chatgpt-mermaid-\_r_3o3\_ .edgeLabels tspan[font-weight="normal"]{font-weight:600;}#chatgpt-mermaid-\_r_3o3\_ .edgeLabel .label rect{opacity:1;rx:13px;ry:13px;fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-width:1px;}#chatgpt-mermaid-\_r_3o3\_ .node rect,#chatgpt-mermaid-\_r_3o3\_ .node circle,#chatgpt-mermaid-\_r_3o3\_ .node ellipse,#chatgpt-mermaid-\_r_3o3\_ .node polygon,#chatgpt-mermaid-\_r_3o3\_ .node path{fill:rgb(229, 243, 255);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_3o3\_ .node rect{rx:16px;ry:16px;}#chatgpt-mermaid-\_r_3o3\_ .mermaid-decision .label-container{fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-dasharray:2,2;}#chatgpt-mermaid-\_r_3o3\_ .edgePaths .flowchart-link{stroke:rgb(143, 143, 143);stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;}#chatgpt-mermaid-\_r_3o3\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3o3\_ :root{--mermaid-font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";}Task ReceivedClassify TaskGather EvidenceDiscover DomainIdentify ConstraintsDefine ProblemExplore OptionsEvaluate Trade-offsProduce RecommendationHuman approval needed?Await approvalAuthorised actionPlanImplementVerifyIndependent ReviewDocument OutcomeYesNo

## **Phase 0 — Task classification**

Claude first determines the nature of the task.

| Task type        | Example                         | Process                           |
| ---------------- | ------------------------------- | --------------------------------- |
| Exploration      | How does Membership work?       | Investigate and explain           |
| Domain discovery | How should contestation work?   | Domain analysis                   |
| Architecture     | Should we use modular monolith? | Decision process                  |
| Change impact    | What does this change affect?   | Dependency and invariant analysis |
| Implementation   | Implement approved requirement  | Implementation process            |
| Refactoring      | Simplify service layer          | Scope and regression verification |
| Defect           | Why does this transaction fail? | Diagnosis and evidence            |
| Operations       | Deploy this migration           | Operational authorisation         |

This prevents Claude from treating every request as a code-generation task.

## **Phase 1 — Evidence discovery**

Before proposing a new design, Claude must discover existing evidence.

The harness should instruct it to inspect:

- Existing architecture.
- Existing ADRs.
- Domain documentation.
- Relevant source code.
- Tests.
- Database schemas.
- Existing contracts.
- Relevant architectural constraints.
- Git history when relevant.
- Existing implementation patterns.

**Rule: Don't design what already exists without first discovering what already exists.**

## **Phase 2 — Domain discovery**

Claude must answer:

1. What is the business problem?
2. Who is the actor?
3. What business outcome is expected?
4. What domain concepts are involved?
5. What is the terminology?
6. What rules must remain invariant?
7. What state changes occur?
8. Who owns the authority for each fact?
9. What contexts are involved?
10. What is not yet known?

The harness should explicitly prohibit the agent from inventing domain facts to fill gaps.

## **Phase 3 — Architectural analysis**

Before deciding, Claude should evaluate:

- Simplicity.
- Essential versus accidental complexity.
- Domain alignment.
- Coupling.
- Cohesion.
- Data ownership.
- Security.
- Performance.
- Reliability.
- Scalability.
- Maintainability.
- Operational complexity.
- Team impact.
- Cost.
- Reversibility.
- Future change.

Not every decision needs a 15-dimensional analysis. The analysis should scale with the risk.

# **7. Architecture risk classification — how much process is required?**

We should not force the same process on every change.

I recommend four risk levels.

R0

**Routine**

Formatting, typo corrections, small isolated fixes. Minimal process; verification only.

R1

**Local engineering change**

A contained implementation change with no domain invariant, contract, security or architectural boundary impact.

R2

**Architectural change**

Changes domain logic, interfaces, data structures, dependencies, transaction behaviour, or architectural boundaries.

R3

**Critical or governance-sensitive**

Security, constitutional/domain invariants, sensitive data, production deployment, destructive operations, irreversible migrations or formal authority.

## **The gates**

| Risk | Discovery | Alternatives | Human approval          | Implementation           | Independent review |
| ---- | --------- | ------------ | ----------------------- | ------------------------ | ------------------ |
| R0   | Minimal   | No           | Usually no              | Yes                      | Basic verification |
| R1   | Targeted  | Optional     | Usually no              | Yes                      | Targeted           |
| R2   | Required  | Required     | Depending on governance | Only within authority    | Required           |
| R3   | Required  | Required     | Explicit                | Only after authorisation | Required           |

**The harness must not interpret a recommendation as authorisation.**

This is especially important in governance-oriented systems where architectural decisions and implementation authorisation are separate concepts.

# **8. Create architecture skills**

Skills should contain the actual procedures. The root constitution should not be overloaded.

Claude Code skills can be invoked as reusable workflows. The current Claude Code documentation describes skills as suitable for procedural work and subagents as useful for isolated or parallel tasks.&#x20;

[image](https://www.google.com/s2/favicons?domain=https://claude.com\&sz=32)

Claude by Anthropic+1



## **Skill 1:&#x20;**`/architecture-discovery`

This skill is used when:

- Starting a new project.
- Investigating an unfamiliar architecture.
- Beginning an architectural change.
- Understanding an existing subsystem.

### **Example&#x20;**`SKILL.md`

```

---
name: architecture-discovery
description: Discover the existing architecture, domain,
constraints, decisions and implementation evidence before
architectural design or significant changes.
---

# Architecture Discovery

Do not propose a solution before discovering the existing system.

## 1. Discover

Inspect:

- Repository structure
- Architecture documentation
- Existing ADRs
- Domain models
- Relevant code
- Tests
- Database schema
- Interfaces and contracts
- Dependency relationships

## 2. Separate evidence

Classify findings:

- FACT
- DECISION
- ASSUMPTION
- PROPOSAL
- UNKNOWN
- CONSTRAINT

Do not promote assumptions to facts.

## 3. Identify domain

Describe:

- Business problem
- Actors
- Business outcomes
- Domain concepts
- Rules and invariants
- State transitions
- Authority and ownership
- Relevant bounded contexts

## 4. Identify architectural concerns

Evaluate only concerns relevant to the task:

- Boundaries
- Coupling
- Cohesion
- Data ownership
- Transactions
- Security
- Performance
- Reliability
- Observability
- Maintainability
- Operational concerns

## 5. Output

Produce:

1. Architecture context
2. Domain context
3. Existing decisions
4. Relevant constraints
5. Dependencies
6. Risks
7. Unknowns
8. Recommended next step

Do not implement.

```

## **Skill 2:&#x20;**`/architecture-decision`

This is the skill that embodies the architect's decision discipline.

```

---
name: architecture-decision
description: Evaluate an architectural problem, explore
alternatives and prepare a decision proposal with trade-offs.
---

# Architectural Decision Workflow

## Step 1: Define the problem

Describe the problem independently of the solution.

## Step 2: Establish evidence

Use existing architecture, domain evidence and constraints.

## Step 3: Define decision drivers

Identify the factors that matter.

Examples:

- Business value
- Domain correctness
- Complexity
- Security
- Performance
- Reliability
- Maintainability
- Cost
- Team capability
- Reversibility

## Step 4: Generate alternatives

Provide at least two viable options when meaningful.

Do not manufacture artificial alternatives when one
solution is clearly constrained by existing decisions.

## Step 5: Evaluate

For each option:

- Benefits
- Costs
- Risks
- Complexity
- Operational implications
- Consequences
- Reversibility

## Step 6: Challenge

Challenge:

- Hidden assumptions
- Premature abstractions
- Overengineering
- Vendor-driven choices
- Technology preferences
- Unnecessary complexity

## Step 7: Recommend

Present:

- Recommendation
- Rationale
- Trade-offs
- Risks
- Unresolved questions

## Step 8: Approval

Do not implement an architectural decision
unless implementation is authorised.

## Step 9: Record

Prepare an ADR draft.

The ADR is a proposal until formally accepted.

```

## **Skill 3:&#x20;**`/implementation-planning`

Before coding an architectural change:

```

---
name: implementation-planning
description: Prepare a scoped, dependency-aware implementation
plan for an approved architectural or engineering change.
---

# Implementation Planning

## Preconditions

Confirm:

- Requirement is understood.
- Applicable architectural decisions are identified.
- Required approvals are present.
- Scope is authorised.

## Plan

Identify:

1. Files and components affected.
2. Dependencies.
3. Domain invariants.
4. Data changes.
5. API or interface changes.
6. Migration implications.
7. Testing strategy.
8. Security implications.
9. Rollback or recovery strategy.
10. Observability implications.

## Incremental Delivery

Prefer vertical slices.

Each slice should:

- Deliver meaningful behaviour.
- Be testable.
- Have explicit scope.
- Avoid unrelated changes.
- Preserve existing invariants.

## Output

Produce:

- Scope
- Non-scope
- Dependency map
- Implementation sequence
- Verification plan
- Risks
- Acceptance criteria

Do not begin implementation unless authorised.

```

## **Skill 4:&#x20;**`/architecture-review`

This skill should be invoked after architectural work or when the human architect requests an independent review.

```

---
name: architecture-review
description: Independently review a proposed or implemented
architectural change for correctness, complexity, risks and
alignment with architectural decisions.
---

# Independent Architecture Review

Do not assume the original implementation is correct.

## Review

Evaluate:

- Domain correctness
- Decision alignment
- Boundary integrity
- Coupling
- Cohesion
- Complexity
- Data integrity
- Security
- Performance
- Reliability
- Maintainability
- Testing
- Observability
- Operational readiness

## Principle Review

Ask:

- Is essential complexity being addressed?
- Has accidental complexity been introduced?
- Is the solution simpler than viable alternatives?
- Are abstractions justified?
- Are assumptions explicitly identified?
- Does the solution respect the domain?
- Is the solution reversible where possible?
- Are failures handled?
- Can the system be maintained?
- Is the change within scope?

## Findings

Classify:

- BLOCKER
- CRITICAL
- MAJOR
- MINOR
- OBSERVATION

Every finding must include:

- Evidence
- Impact
- Recommendation

Do not modify the implementation during
an independent review unless explicitly requested.

```

# **9. Use specialist subagents as independent architectural reviewers**

I would not use one single Claude agent to design, implement, and approve everything.

That creates a confirmation-bias problem.

Instead, the main Claude Code session acts as the architect/orchestrator and invokes focused reviewers.

## **Proposed agent structure**

**Principal Architecture Agent**

Main Claude Code session

**Domain Reviewer**

Domain rules, invariants, terminology, authority and bounded contexts.

**Architecture Reviewer**

Boundaries, dependencies, trade-offs, complexity and architecture.

**Security Reviewer**

Threats, access, data protection, misuse and attack surfaces.

**Performance Reviewer**

Concurrency, capacity, bottlenecks, resource constraints and query efficiency.

**Maintainability Reviewer**

Complexity, code clarity, technical debt and evolution.

**Verification Agent**

Tests, acceptance criteria, evidence and regression risk.

### **Example: Architecture Reviewer agent**

```

---
name: architecture-reviewer
description: Independently evaluate architectural decisions,
implementation proposals and changes.
---

You are an independent software architecture reviewer.

Do not assume that the proposed design is correct.

Your responsibilities:

1. Identify architectural boundaries.
2. Detect unnecessary complexity.
3. Identify coupling.
4. Identify hidden assumptions.
5. Examine decision trade-offs.
6. Evaluate maintainability.
7. Identify risks.
8. Challenge proposed abstractions.
9. Evaluate alignment with existing architecture.
10. Recommend simplification.

You must distinguish evidence from speculation.

Do not implement changes.

Return:

- Summary
- Architectural strengths
- Problems
- Evidence
- Risks
- Recommendations
- Approval recommendation

Approval recommendation is advisory and does not
replace human architectural authority.

```

### **Why independent agents?**

The main architect agent can become attached to its own design.

An independent reviewer is asked to challenge it.

This implements several lessons:

- Challenge assumptions.
- If there is only one solution, get a second opinion.
- Don't be clever.
- Simplify.
- There can be more than one solution.
- Take responsibility for decisions.

# **10. Hooks — turn architectural discipline into deterministic enforcement**

**A prompt is not a security control.**

If Claude is told:

> Don't modify production files without approval.

That is an instruction. It is not necessarily a deterministic enforcement mechanism.

The architectural harness should use Claude's reasoning for judgment and hooks/permissions for deterministic controls. Claude Code's documented hook mechanism can intercept tool operations and reject them when configured with appropriate blocking behaviour.&#x20;

[image](https://www.google.com/s2/favicons?domain=https://claude.com\&sz=32)

Claude by Anthropic+1



## **What should be enforced?**

| Control                                    | Mechanism                      |
| ------------------------------------------ | ------------------------------ |
| Prevent forbidden commands                 | Permissions / hooks            |
| Prevent unauthorised production deployment | Explicit operational guardrail |
| Require tests before certain actions       | Hook or verification workflow  |
| Validate ADR structure                     | Script                         |
| Validate required architecture artefacts   | Script                         |
| Block prohibited paths                     | Permissions / hook             |
| Validate formatting                        | Hook                           |
| Validate code                              | CI / test scripts              |
| Evaluate domain correctness                | Claude + human review          |
| Evaluate architectural trade-offs          | Claude + independent review    |
| Approve constitutional decisions           | Human authority                |

**The distinction is critical: deterministic controls should enforce deterministic rules. LLMs should evaluate things requiring judgment.**

## **Example hook concept**

We can configure hooks to validate changes or block prohibited actions.

For example, a pre-tool hook could inspect whether a command or file operation is permitted under the current authorised scope.

A simplified conceptual policy:

```
IF command attempts production deployment
    AND deployment authorisation absent
THEN BLOCK

IF migration is destructive
    AND migration approval absent
THEN BLOCK

IF change touches protected architectural files
    AND change scope is not authorised
THEN BLOCK

OTHERWISE
    ALLOW
```

I would implement this with real Claude Code hooks and permission controls, not merely with text instructions.

# **11. Create an architecture change contract**

Every R2 or R3 task should produce a compact contract before implementation.

I suggest the following format.

```

# Architectural Change Contract

## 1. Change ID

ARCH-YYYY-NNN

## 2. Request

What has been requested?

## 3. Business Purpose

Why is this change needed?

## 4. Current Architecture

What currently exists?

## 5. Domain Context

Which concepts, rules, authorities and invariants are involved?

## 6. Scope

What is authorised to change?

## 7. Non-Scope

What must not change?

## 8. Constraints

Existing decisions, policies, technologies and limitations.

## 9. Assumptions

Explicitly list unresolved assumptions.

## 10. Alternatives

A. Option

B. Option

C. Option, if relevant

## 11. Decision

Proposed or accepted decision.

## 12. Risks

Domain, technical, operational and security risks.

## 13. Implementation Plan

Ordered implementation steps.

## 14. Verification

Tests, acceptance criteria and evidence.

## 15. Authorisation

Who or what authorised implementation?

## 16. Outcome

Completed, blocked, partially completed or rejected.

## 17. Evidence

Files, tests, commits, decisions and review results.

```

This contract is important because it prevents Claude from losing the distinction between:

- The original request.
- The architectural interpretation.
- The recommendation.
- The approved decision.
- The authorised implementation.
- The verified outcome.

# **12. The harness should operate as a state machine**

I would go further and model the architectural process itself.

**This is the feature that would make the harness substantially more mature.**

\#chatgpt-mermaid-\_r_3q6\_{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;fill:rgb(13, 13, 13);}@keyframes edge-animation-frame{from{stroke-dashoffset:0;}}@keyframes dash{to{stroke-dashoffset:0;}}#chatgpt-mermaid-\_r_3q6\_ .edge-animation-slow{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 50s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3q6\_ .edge-animation-fast{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 20s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_3q6\_ .error-icon{fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_3q6\_ .error-text{fill:rgb(13, 13, 13);stroke:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3q6\_ .edge-thickness-normal{stroke-width:1px;}#chatgpt-mermaid-\_r_3q6\_ .edge-thickness-thick{stroke-width:3.5px;}#chatgpt-mermaid-\_r_3q6\_ .edge-pattern-solid{stroke-dasharray:0;}#chatgpt-mermaid-\_r_3q6\_ .edge-thickness-invisible{stroke-width:0;fill:none;}#chatgpt-mermaid-\_r_3q6\_ .edge-pattern-dashed{stroke-dasharray:3;}#chatgpt-mermaid-\_r_3q6\_ .edge-pattern-dotted{stroke-dasharray:2;}#chatgpt-mermaid-\_r_3q6\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3q6\_ .marker.cross{stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3q6\_ svg{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;}#chatgpt-mermaid-\_r_3q6\_ p{margin:0;}#chatgpt-mermaid-\_r_3q6\_ defs [id$="-barbEnd"]{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3q6\_ g.stateGroup text{fill:rgb(83, 154, 248);stroke:none;font-size:10px;}#chatgpt-mermaid-\_r_3q6\_ g.stateGroup text{fill:rgb(13, 13, 13);stroke:none;font-size:10px;}#chatgpt-mermaid-\_r_3q6\_ g.stateGroup .state-title{font-weight:bolder;fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3q6\_ g.stateGroup rect{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_3q6\_ g.stateGroup line{stroke:rgb(143, 143, 143);stroke-width:1;}#chatgpt-mermaid-\_r_3q6\_ .transition{stroke:rgb(143, 143, 143);stroke-width:1;fill:none;}#chatgpt-mermaid-\_r_3q6\_ .stateGroup .composit{fill:transparent;border-bottom:1px;}#chatgpt-mermaid-\_r_3q6\_ .stateGroup .alt-composit{fill:#e0e0e0;border-bottom:1px;}#chatgpt-mermaid-\_r_3q6\_ .state-note{stroke:rgb(107, 198, 127);fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_3q6\_ .state-note text{fill:rgb(13, 13, 13);stroke:none;font-size:10px;}#chatgpt-mermaid-\_r_3q6\_ .stateLabel .box{stroke:none;stroke-width:0;fill:rgb(222, 234, 251);opacity:0.5;}#chatgpt-mermaid-\_r_3q6\_ .edgeLabel .label rect{fill:rgb(222, 234, 251);opacity:0.5;}#chatgpt-mermaid-\_r_3q6\_ .edgeLabel{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_3q6\_ .edgeLabel p{background-color:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3q6\_ .edgeLabel rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_3q6\_ .edgeLabel .label text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3q6\_ .label div .edgeLabel{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3q6\_ .stateLabel text{fill:rgb(13, 13, 13);font-size:10px;font-weight:bold;}#chatgpt-mermaid-\_r_3q6\_ .node circle.state-start{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3q6\_ .node .fork-join{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3q6\_ .node circle.state-end{fill:rgb(83, 154, 248);stroke:transparent;stroke-width:1.5;}#chatgpt-mermaid-\_r_3q6\_ .end-state-inner{fill:transparent;stroke-width:1.5;}#chatgpt-mermaid-\_r_3q6\_ .node rect{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_3q6\_ .node polygon{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_3q6\_ [id$="-barbEnd"]{fill:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_3q6\_ .statediagram-cluster rect{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_3q6\_ .cluster-label,#chatgpt-mermaid-\_r_3q6\_ .nodeLabel{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3q6\_ .statediagram-cluster rect.outer{rx:5px;ry:5px;}#chatgpt-mermaid-\_r_3q6\_ .statediagram-state .divider{stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_3q6\_ .statediagram-state .title-state{rx:5px;ry:5px;}#chatgpt-mermaid-\_r_3q6\_ .statediagram-cluster.statediagram-cluster .inner{fill:transparent;}#chatgpt-mermaid-\_r_3q6\_ .statediagram-cluster.statediagram-cluster-alt .inner{fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_3q6\_ .statediagram-cluster .inner{rx:0;ry:0;}#chatgpt-mermaid-\_r_3q6\_ .statediagram-state rect.basic{rx:5px;ry:5px;}#chatgpt-mermaid-\_r_3q6\_ .statediagram-state rect.divider{stroke-dasharray:10,10;fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_3q6\_ .note-edge{stroke-dasharray:5;}#chatgpt-mermaid-\_r_3q6\_ .statediagram-note rect{fill:rgb(243, 243, 243);stroke:rgb(107, 198, 127);stroke-width:1px;rx:0;ry:0;}#chatgpt-mermaid-\_r_3q6\_ .statediagram-note rect{fill:rgb(243, 243, 243);stroke:rgb(107, 198, 127);stroke-width:1px;rx:0;ry:0;}#chatgpt-mermaid-\_r_3q6\_ .statediagram-note text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3q6\_ .statediagram-note .nodeLabel{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3q6\_ .statediagram .edgeLabel{color:red;}#chatgpt-mermaid-\_r_3q6\_ [id$="-dependencyStart"],#chatgpt-mermaid-\_r_3q6\_ [id$="-dependencyEnd"]{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);stroke-width:1;}#chatgpt-mermaid-\_r_3q6\_ .statediagramTitleText{text-anchor:middle;font-size:18px;fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].statediagram-cluster rect{fill:rgb(222, 234, 251);stroke:url(#chatgpt-mermaid-\_r_3q6\_-gradient);stroke-width:1;}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].statediagram-cluster rect.outer{rx:5px;ry:5px;filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3q6\_ .node .neo-node{stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].node rect,#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].cluster rect,#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].node polygon{stroke:url(#chatgpt-mermaid-\_r_3q6\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].swimlane.cluster rect{filter:none;}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].node path{stroke:url(#chatgpt-mermaid-\_r_3q6\_-gradient);stroke-width:1px;}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].node .outer-path{filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].node .neo-line path{stroke:rgb(83, 154, 248);filter:none;}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].node circle{stroke:url(#chatgpt-mermaid-\_r_3q6\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].node circle .state-start{fill:#000000;}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].icon-shape .icon{fill:url(#chatgpt-mermaid-\_r_3q6\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3q6\_ [data-look="neo"].icon-shape .icon-neo path{stroke:url(#chatgpt-mermaid-\_r_3q6\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_3q6\_ :root{--mermaid-font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";}REQUESTEDDISCOVERYANALYSISPROPOSALREVIEWREJECTEDAPPROVEDREVISION_REQUIREDAUTHORISEDIMPLEMENTATIONVERIFICATIONREVIEW_IMPLEMENTATIONREWORKCOMPLETED

## **Suggested states**

| State                   | Meaning                            |
| ----------------------- | ---------------------------------- |
| `REQUESTED`             | Request received                   |
| `DISCOVERY`             | Context and evidence gathering     |
| `ANALYSIS`              | Domain and architectural analysis  |
| `PROPOSAL`              | Proposed solution                  |
| `REVIEW`                | Review pending                     |
| `REVISION_REQUIRED`     | Proposal requires changes          |
| `APPROVED`              | Decision accepted                  |
| `AUTHORISED`            | Implementation authority granted   |
| `IMPLEMENTATION`        | Work is being performed            |
| `VERIFICATION`          | Tests and evidence being collected |
| `REVIEW_IMPLEMENTATION` | Independent implementation review  |
| `REWORK`                | Corrections required               |
| `COMPLETED`             | Verified and closed                |
| `REJECTED`              | Request rejected                   |

**APPROVED and AUTHORISED must be different states.**

Someone may approve a design without authorising implementation.

This distinction should be enforced particularly in projects where architecture governance is formal.

# **13. Build an Architecture Principle Evaluation Engine**

I would also create a lightweight principle evaluation checklist that the architecture-review skill uses.

Not a rigid scoring system that pretends architecture is mathematics, but a structured assessment.

## **Example review dimensions**

| Dimension          | Question                                               |
| ------------------ | ------------------------------------------------------ |
| Business value     | Does this solve the actual business problem?           |
| Domain correctness | Does it correctly represent domain rules?              |
| Simplicity         | Is the solution unnecessarily complex?                 |
| Boundaries         | Are responsibilities clearly separated?                |
| Coupling           | Does this create unwanted dependencies?                |
| Data               | Are ownership and integrity preserved?                 |
| Security           | Are security risks addressed?                          |
| Performance        | Is performance appropriate for the use case?           |
| Reliability        | How does it fail?                                      |
| Maintainability    | Can developers understand and change it?               |
| Evolution          | Can the system adapt without speculative abstractions? |
| Operations         | Can it be deployed, monitored and supported?           |
| Cost               | Is the complexity justified by the value?              |
| Reversibility      | Can we change our mind later?                          |
| Evidence           | Are conclusions supported by evidence?                 |

For each dimension, the reviewer might report:

**Simplicity**

Pass

No unnecessary abstraction was introduced. The implementation addresses the required behaviour directly.

**Data ownership**

Concern

The proposed service reads another bounded context's internal table. A stable contract is preferable.

**Operational readiness**

Fail

No recovery strategy has been defined for partial execution.

The result should not be an arbitrary total score such as 87/100.

**Architecture should not be reduced to a weighted score that can conceal a critical failure.**

A critical domain or security violation should not be offset by high scores in other dimensions.

# **14. How I would implement this in Claude Code CLI**

I would implement this in five phases, deliberately avoiding building too much too early.

## **Phase 1 — Foundation**

Start here

Create:

- `CLAUDE.md`
- `.claude/rules/`
- `.claude/skills/architecture-discovery/`
- `.claude/skills/architecture-decision/`
- `.claude/skills/implementation-planning/`
- `.claude/skills/architecture-review/`
- `docs/architecture/architecture-principles.md`

**Goal:** Claude consistently discovers, analyses, proposes and reviews before architectural implementation.

## **Phase 2 — Governance**

Add:

- Architecture change contract.
- Risk classification.
- Approval states.
- Decision records.
- Authorisation boundaries.
- Scope validation.

**Goal:** Claude cannot confuse a proposal, approval, authorisation or completion.

## **Phase 3 — Independent review**

Add:

- Architecture reviewer.
- Domain reviewer.
- Security reviewer.
- Maintainability reviewer.
- Test verifier.

**Goal:** Claude is challenged rather than simply agreeing with its own designs.

## **Phase 4 — Enforcement**

Add:

- Claude Code hooks.
- Permission rules.
- Protected files and paths.
- ADR validation.
- Change-scope checks.
- Automated verification.

**Goal:** Important procedural and operational constraints become deterministic where technically possible.

## **Phase 5 — Continuous architecture improvement**

Add:

- Architecture debt register.
- Architecture review history.
- Lessons learned.
- Principle exceptions.
- Metrics.
- Harness evaluation tests.

**Goal:** The harness itself evolves based on actual failures and experience.

# **15. My proposed final architecture for this harness**

I would call this:

# **Architectural Engineering Harness**

AEH — Architecture Engineering Harness for Claude Code

**Mission**

To ensure that AI-assisted software engineering operates under disciplined architectural reasoning, domain understanding, evidence-based decisions, controlled implementation, and independent verification.

**Core philosophy**

**Discover → Understand → Challenge → Decide → Authorise → Implement → Verify → Learn**

| Layer            | Responsibility                                     |
| ---------------- | -------------------------------------------------- |
| **Constitution** | Architectural principles and invariants            |
| **Context**      | Discover domain, code, architecture and decisions  |
| **Reasoning**    | Evaluate options, trade-offs, complexity and risks |
| **Workflow**     | Structured architectural processes                 |
| **Governance**   | Approval, authorisation and scope                  |
| **Execution**    | Controlled implementation                          |
| **Verification** | Tests, evidence and independent review             |
| **Learning**     | Feedback, debt and improvement                     |

## **My recommendation**

**I would not simply create a collection of prompts for Claude Code. I would build AEH as a reusable architectural harness, with the 97 Things serving as its intellectual foundation, DDD providing the domain methodology, and deterministic controls providing the governance mechanism.**

The book provides the architectural wisdom. DDD gives us the domain discipline. Claude Code provides the agent execution environment. AEH connects all three.

The next step should be to design **AEH v1.0 as a complete specification** — defining its architecture, principle taxonomy, workflow state machine, Claude Code file structure, skills, agents, hooks, permissions, approval model and validation strategy — before we start installing it into any particular repository.

That would be a genuinely useful engineering system, not just another large `CLAUDE.md` file.