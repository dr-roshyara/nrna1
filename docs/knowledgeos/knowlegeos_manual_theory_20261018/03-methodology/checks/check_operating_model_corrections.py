#!/usr/bin/env python3
"""GE check of the corrections to PROPOSAL-RESEARCH-OPERATING-MODEL-AND-REGISTER-20261208.md asked for by the Principal's instruction
recorded at 2026-12-08T21:24:27Z (written before the corrections).
C1 technical and intellectual coverage distinguished; an extraction-completeness safeguard (attestation, source record, verifier,
   mandatory, sampled, omissions recorded); no claim that a line count proves completeness
C2 verification outcomes: the six named outcomes, each with its consequence; objects distinguished (interpretation, argument, proof,
   evidence, proposition); the old rule "rejects the claim" gone
C3 Phase 1 challenge covers substantive extensions, alternatives, new candidates, contradictions and unresolved claims
C4 phase boundary: Phase 2 after complete coverage; no "by concept when needed"; any exception reserved to the Principal
C5 authority: register = research record; canonical theory = presentation; disagreement rule stated
C6 trial: S0732 explained; blindness limits stated; comparison categories; no direct productivity comparison
C7 pilot criteria: sampling unit and selection method; sample cannot bypass mandatory; no "zero procedural questions" criterion
C8 decisions staged A/B/C; a change and integrity report section
Usage: python3 -I 03-methodology/checks/check_operating_model_corrections.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
t = (M / "PROPOSAL-RESEARCH-OPERATING-MODEL-AND-REGISTER-20261208.md").read_text(encoding="utf-8")
has = lambda *ss: [s for s in ss if s not in t]
c1 = has("technical coverage", "intellectual coverage", "attests", "omission") + (["line-count claim"] if re.search(r"line count (proves|establishes)", t) else [])
c2 = has("supported within the stated scope", "unsupported by the presented evidence", "reasoning or derivation invalid",
         "contradicted by identified evidence", "inconclusive", "partially verified", "underlying proposition") + (["old rule"] if "rejects **the claim**" in t else [])
c3 = has("substantive extension", "alternative approach", "unresolved")
c4 = has("Phase 2 begins only after") + (["by concept when needed"] if "by concept when needed" in t else [])
c5 = has("authoritative research record", "approved theoretical presentation", "disagree")
c6 = has("S0732", "Blindness limits", "omitted ideas", "cannot be compared")
c7 = has("sampling unit", "selection method", "cannot replace a mandatory") + (["zero procedural"] if re.search(r"zero procedural questions to the Principal", t) else [])
c8 = [s for s in ("Stage A", "Stage B", "Stage C") if s not in t] + ([] if re.search(r"^## .*Change and integrity report", t, re.M) else ["integrity section"])
R = [("C1", c1, "coverage"), ("C2", c2, "outcomes"), ("C3", c3, "Phase 1 challenge"), ("C4", c4, "phase boundary"), ("C5", c5, "authority"),
     ("C6", c6, "trial"), ("C7", c7, "pilot criteria"), ("C8", c8, "staged decisions, integrity report")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
