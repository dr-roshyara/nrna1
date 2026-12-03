# EKS-123 — Project start with an empty PKS: a start-up interview, then growth by refusal

- **Raised:** 2026-12-03.
- **Source:** the Principal's brainstorming idea (2026-12-03), discussed with the Principal Reviewer (ChatGPT, relayed by the Principal) and the EKS engineer. The Principal approved the corrected text below and asked for it to be saved as EKS-123.
- **Owner:** EKS (mechanism); PKS content belongs to the product; the rules for when an answer becomes knowledge belong to KnowledgeOS.
- **Class:** research. **Status:** RECORDED, NOT AUTHORISED for design or implementation.
- **Basis:** R-101 §3 (`pks/engineering-path/README.md`: "A new product starts with an empty PKS"; EKS refuses without product rules, `scripts/knowledgeos/governance/engineering_path/adapters/cli.py`); FR-11 (`docs/eks/architecture/brainstorming/20261127-1800-eks-pks-knowledgeos-requirements-and-ddd-validation.md`, "empty at start; captured with each change"); R-102 (EKS supports PKS under human authority).

## Brainstorming idea (corrected): project start with an empty PKS

1. A new project starts with an empty PKS. This is already R-101 and FR-11.
2. A short start-up interview captures only what nobody can work out from code:
   - what the product is, and who has authority to decide;
   - the architecture style;
   - the language, framework, database and infrastructure.

   A stakeholder's answer becomes PKS knowledge only once it is decided and recorded with its source and authority.
3. After that, PKS grows with each real change. Each time EKS refuses for lack of product knowledge, that refusal becomes exactly one question to a stakeholder. The start-up PKS is complete when nothing refuses any more.
4. **Who owns what:**
   - **PKS** holds everything specific to the project, including its own engineering choices ("we use Laravel, PostgreSQL, hexagonal").
   - **EKS** holds the general principles and patterns, and the mechanisms that ask: refusals, gaps and conflicts.
   - **KnowledgeOS** sets the rules for when an answer becomes knowledge, and how its exact wording, provenance and authority are kept.
5. **Test:** a small practice project with an empty PKS. It shows whether the empty start works, which questions are really needed, and whether any PublicDigit-specific knowledge has leaked into EKS (a defect against R-101).
6. **Timing:** after the chain is proven on PublicDigit, not before.

## Corrections recorded with the idea
- The project's own engineering decisions (architecture style, stack) are product-specific and belong to PKS, not EKS (R-101); the Principal Reviewer's draft had placed them in EKS.
- The asking mechanism is EKS (refusals, briefing gaps and conflicts); KnowledgeOS governs how an answer becomes knowledge. KnowledgeOS is not a second engine.
- PublicDigit is not forced through an artificial empty start: it is the "PKS already exists" case.

## Out of scope
Any design or implementation before authorisation; any change to R-101, FR-11 or R-102; elections.

## Order
After EKS-122 closure, the K-1 decision, the retrospective replay and the briefing-to-outcome link.
