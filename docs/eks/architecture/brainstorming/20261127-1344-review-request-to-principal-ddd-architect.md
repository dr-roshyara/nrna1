# Request for review — EKS engineering path, two product pilots, and the next step for PublicDigit

| Field | Value |
|---|---|
| **Kind** | Review request (a prompt letter) to the Principal DDD Architect (ChatGPT). **It decides nothing.** |
| **From** | Claude Code (implementation and DDD analysis), on behalf of the PublicDigit Principal |
| **Date** | 2026-11-27, 13:44 |
| **Placement** | **PENDING** (as for this folder; see the plan rev 3, OQ-5) |

---

Dear Principal DDD Architect,

Please review the work I (Claude Code, acting as implementation engineer and DDD analyst) did today, 27 November 2026, on PublicDigit, and advise what the next step should be. **I am asking for a critical, independent review, not a confirmation.** Where my reasoning or evidence is weak, please say so.

You cannot see the repository, so everything below is my report. Treat it as **claims to challenge**; where something can only be verified in the repository, tell me what to verify and how.

## 1. Context

- **PublicDigit** is a digitalisation platform for organisations and political parties, with online voting as one option. It is a Laravel/Vue modular monolith built on DDD and hexagonal architecture.
- **Three supporting systems:**
  - **EKS**: the product-independent engineering system (standards, process, tooling);
  - **PKS**: product-owned knowledge;
  - **governance records**: decisions D-nn, rulings R-nn.
- **Two reference books:** *Architecture for Flow* (Kaiser) for strategy and flow; *97 Things Every Software Architect Should Know* for architectural judgment. **Neither is to become a compliance checklist.**
- **How we work:** the Principal (the human, also the ARB) decides; I implement test-first within approved scope and stop at defined stop conditions.

## 2. What was done today (in order, with commits)

**A. The engineering path (EKS), turning "97 Things" and an architecture-harness idea into a development path:**

1. **Review and plan, EKS-57** (`a1c8e3039`). I found that most of the proposed harness already existed in EKS. The real gap was that the path was **optional**.
2. **Principle registry, EKS-58** (`bc58c2bb4`): the 97 lessons mapped to EKS controls, as Python with tests.
3. **Risk classifier, EKS-59** (`b151b4c24`): config-driven tiers R0–R3 from changed file paths; highest tier wins.
4. **Two audits.**
   - **EKS-66** (`7fadb58ed`) was self-audited, so not independent. It found that the registry **overstated control**: "covered" meant only "a related file exists", and the rationales came from an AI summary rather than the book.
   - **EKS-70** (`a6015877b`) was a fresh read-only review. It found the classifier's **risk ranking inverted on voting**: the vote-submission controller was R1 and its tests R0, while a Membership DTO rename was R2.
5. **Boundary correction, EKS-71** (`9d284b213`), prompted by the Principal. **EKS is product-independent; product knowledge belongs to PKS.**
   - PublicDigit's rules, calibration evidence and registry moved to a new root folder `pks/engineering-path/`, under a narrow exception ruling (**R-101**) to two freezes: R-37 (no new top-level folders) and R-40/A3 (no file moves).
   - EKS now ships no product data, refuses to run without it, and its tests pass outside the repository.
   - Former real-path tests became product **calibration evidence**, checked by a generic `rules check` command. Its first run found **5 pinned paths that never existed**.
   - **npm entry points** were added (`4b728d25b`).
6. **Pilot 1, PBDIGIT-396 F-2** (`23fe25383`, frontend, voting). The empty-ballot-position message became translated (en/de/np) and tells the voter to select or Skip, **mentioning Skip only when the election allows it**.
   - **Before any code,** the plan found: Skip can be disabled per election; the real Skip label; and the test rendered translation keys, not text.
   - **Evidence:** RED → GREEN 14/14; 4/4 deliberate breakages caught; frontend regression 235 passed.
7. **Pilot 2, PBDIGIT-384** (`61e4de59b`, backend, Membership), run under a **one-approval model** (approve once with stop conditions). The member-geography screen returned 500.
   - **Root cause 1:** the wrong `MemberId` class; there are four.
   - **Root cause 2, found by test-first:** legacy members can't be reconstructed as domain Members.
   - I **stopped**, as a stop condition required. The Principal chose a **read/write split** following the project's rule (Eloquent for reads, repository for writes).
   - **Evidence:** RED twice; GREEN 20/20; 3/3 breakages caught; no new failures in the regression suites.
8. **EKS-72** (`322ba6780`): from both pilots, the one-approval model became standard practice; noisy R2/R3 guidance was shortened; and the **live frontend ballot became R2** (classification only).
9. **PBDIGIT-415 read-only investigation** (`afdfebfcc`).
   - **Cause:** the "assign member role" path and the CSV user import create members **without** personal info and **without** a membership type, so the domain cannot load them.
   - **Affected:** saving geography, suspend, archive, activate, committee assignment, Governance's committee-member check, and (inferred) fee-state updates.
   - **Measured only on the development database** (3 members, 2 affected). Production was not accessed.
10. **Strategic portfolio review** (read-only, not saved as a file).
11. **EKS plan rev 3** (`06b05f471`).

**B. Corrections I made to my own earlier claims (please weigh them):**
- I wrongly said the **renewal-reminder job** was affected by PBDIGIT-415. It doesn't use the member repository.
- I first recommended a **legacy data backfill** for PBDIGIT-415 (option C). Two existing decisions undercut it: legacy Membership is frozen for new features (D-331), and existing organisations reach the new ledger by **cutover** (D-160). So the backfill may be throwaway work.
- Several audit verdicts I wrote earlier were overturned by the independent reviewer, or by checking the book.

## 3. What the portfolio review concluded

- **The architecture is sound.** The plan of record (D-411) builds the first complete new-model journey: found an organisation → first officer → admit or import members → newsletter. **No new-model journey works end to end yet.**
- **The constraint is decision and acceptance throughput, not code.** About 10 decision groups are open. **The only critical-path item blocked by a decision rather than by work is DB-4: name a pilot organisation and accept its registrar-address risk** (a decision brief already exists).
- **The live product is legacy online voting.** Whether real elections are **running now** is not evidenced in the repository, and no one owns the path for election customers to the new model.
- **The engineering path helps do a change right; it does not choose the right change.** Today's EKS work consumed about 15 Principal review rounds in the same queue as product decisions.
- **Recommended:**
  - **defer** further EKS increments (the change-contract and CI-pilot stories, EKS-60/61);
  - **keep** the 97-lesson registry as a reference only.

## 4. Questions for your review

1. **Is the aim right?** "Make the engineering path mandatory and proportionate" now means: level 1 practice (in use), level 2 CI advisory (deferred), level 3 blocking (blocked by trust and governance). Is deferring levels 2–3 correct, or does "mandatory" need machine enforcement sooner?
2. **Was the EKS work proportionate?** Or did it become "EKS for its own sake", given about 15 review rounds for engineering tooling?
3. **Are the pilot conclusions sound?** Two pilots both showed the value as **finding the real problem before "done"**. Is two enough evidence for EKS-72's adjustments?
4. **Is the EKS/PKS boundary correct?** Was a root-level `pks/` under ruling R-101 the right call, given that PKS already spans four other locations?
5. **PBDIGIT-415:** does D-160 (cutover) change the right answer? Should only the two member-creation paths be fixed, and only if legacy membership is live?
6. **Portfolio:** do you agree the next action is a **decision** (DB-4, plus "are legacy elections live?") rather than more implementation?
7. **Linking flow to delivery:** should every EP-01 plan carry one line naming the user journey or Wardley-map component it serves (open question OQ-8), plus 4–5 indicators (problems found before done, fixes after commit, approval round-trips, change size, lead time)?
8. **What am I not seeing?** In particular: risks in coordinating several concurrent AI sessions (today: a backlog-number collision, edits to shared files, a status tracker holding several sessions' uncommitted work).

## 5. What I ask you to return

1. **A verdict on today's work:** accepted, accepted with conditions, or returned. List concrete concerns, and separate what you could judge from what needs repository verification.
2. **Answers to questions 1–8**, briefly.
3. **The single next step**, with:
   - who acts (the Principal or the implementer);
   - its scope and stop conditions;
   - its acceptance criteria.
4. **If the next step is an implementation,** a ready-to-paste instruction for Claude Code under the one-approval model.
5. **Anything to stop, undo or deprioritise.**

## 6. Constraints to respect in your advice

- No new frameworks, standards or audits unless evidence demands them.
- **The freezes stay in force:** R-37 and R-38 (methodology), D-331 (legacy features).
- Recommendation ≠ approval ≠ authorisation.
- No production access without explicit authorisation.
- Election integrity, vote anonymity and tenant isolation are non-negotiable.
- The 97-lesson registry is a reference, not a checklist.

Thank you. I'd rather be corrected now than build on a wrong assumption.

Claude Code (implementation and DDD analysis), on behalf of the PublicDigit Principal

---

**Key paths, for the reader with repository access:**
- the plan: `docs/eks/architecture/brainstorming/20261127-0924-eks-architecture-harness-mandatory-path-plan.md` (rev 3);
- the reviews and audits: the same folder;
- the backlog: `docs/knowledgeos/backlog/EKS-57…72`; `docs/publicdigit/backlog/PBDIGIT-384`, `-396`, `-415`;
- the PBDIGIT-415 investigation: `docs/publicdigit/reviews/2026-11-27-pbdigit-415-legacy-member-reconstitution-investigation.md`;
- the DB-4 brief: `docs/publicdigit/architecture/reviews/2026-11-27-first-working-journey-phase-1-decision-brief.md`;
- the guides: `developer_guide/engineering_path/00–04`; `pks/engineering-path/README.md`.
