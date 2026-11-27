# EKS-75 — The risk classifier fails open on absolute paths

**Raised:** 2026-11-27 · **Source:** EKS-73 run 1 (both case-2 arms found it independently at `b151b4c24`); **re-verified at HEAD 2026-11-27** · **Class:** engineering-path correctness defect
**Status:** **OPEN — recorded only; not authorised.**

## Finding (verified at HEAD)

`npm run engineering-path:classify` / `eks_path.py classify` matches rules against the path exactly as given. An **absolute** path matches no rule and falls to the default tier:

```
python3 scripts/knowledgeos/governance/engineering_path/eks_path.py classify --rules pks/engineering-path/risk_rules.yaml "$PWD/app/Models/Vote.php"
→ R1  …/app/Models/Vote.php  ← default (no rule matched)      (relative path: R3)
```

Claude Code usually works with absolute paths, so an AI-run classification can **understate** the tier with no warning (fail-open on the highest-risk files).

## Acceptance (when authorised; TDD)

- RED first: an absolute path under the repository root classifies exactly as its relative form; a path outside the root, or containing `..`, is refused (exit 1) instead of defaulting.
- GREEN in the adapter layer only (the domain stays pure); boundary guards unchanged; `rules check` still passes.
- Developer guide `developer_guide/engineering_path/` updated.

**Traceability:** EKS-73 run 1 report §6 · related EKS-59, EKS-71.
