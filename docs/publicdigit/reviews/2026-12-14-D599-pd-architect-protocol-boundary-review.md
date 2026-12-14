# PD-Architect boundary review: Project Change and State Synchronisation Protocol, Revision 1

**For:** the Principal. **Author:** PD-Architect (AST-024). **Date:** 2026-12-14.
**Authority:** D-599 (1) and D-600 (register §11.369, §11.370), both read at HEAD. PDGE relayed the job; I checked the register myself.
**Subject:** `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT.md`, commit `3959f2f29`, sha256 `311aed36f5617e792db698f386acfece29102230ad2a770a91ee3db81de6454b`. The file at HEAD is identical.
**Mode:** read-only. I changed nothing in the protocol and implemented nothing. PDGE drafted the protocol, so I've treated its framing as non-independent and checked its claims against the register and the files.
**Filing:** first delivered to the Principal in the PD-Architect session. Filed on the Principal's standing instruction, 2026-12-14: *"alwayse save the report and commit"*.

## Verdict
The protocol is a sound foundation and mostly conforms to D-600. Its main safeguards are right:
- a script never decides what is a business rule;
- a status changes only through a recorded decision's effect;
- a commit never makes anything DONE;
- nothing is written after a commit.

**Two significant gaps would let automation decide something.** They concern who sets the delivery order (B-1) and how statuses change (B-2). Both should be fixed before the R3 review.

## Findings

**B-1 · MAJOR: three competing sources for the delivery order, so automation could end up setting it.**
- The protocol says "order: the roadmap" (§3.1). It also says the ordered path is "generated from the stories" (§3.4).
- The PBDIGIT-455 plan adds a per-story "path position" field to drive that generation (`docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md`:58, Q-455-4).
- The register says the Principal decides the order (D-351, D-423, D-568, D-588). Stage 3c Rev 2's D1 says the roadmap only records it.
- **Risk:** if the path is built from a field in each story, whoever writes that field sets the order. That contradicts D-600 ("may not decide … order").
- Some rows of today's path are not stories (1.1, a re-review; 1.2, rulings), so they cannot be generated from stories (plan :44).
- **Proposed correction:**
  - the order is decided only in the register;
  - the roadmap and path record it, in an order changed only by a decision's effect line;
  - the generator copies that recorded order and fills in only status, blockers and next actor from the stories;
  - a story's path position is set only by an effect line, never by the story's author;
  - rows that are not stories stay hand-maintained, inside their own markers.

**B-2 · MAJOR: the status transitions are incomplete, leaving choices to no one.**
- **No event sets IN PROGRESS.** EV-1 only checks.
- EV-7 sets "DONE (or the next status)" without saying who chooses.
- **CLOSED has no event.**
- One status, AUTHORISED, covers four different authorisations:
  - a design authorisation (D-581, D-597);
  - a planning authorisation (D-595);
  - a Build Authorisation (D-579);
  - an acceptance without merge (D-554: O-1 accepted, not merged).
- DONE after a design is accepted would show the story as finished while nothing is built.
- **Proposed correction:** a transition table giving, for each change:
  - the from-state and to-state;
  - the evidence that triggers it;
  - the record that carries it;
  - who writes that record.

  It also needs a fixed qualifier vocabulary for the stage reached (design, plan, build, accepted, merged), so that AUTHORISED and DONE always say which stage. Any transition not in the table is refused and reported (a new machine-detectable condition, M).

**B-3 · MODERATE: the engineering harness is placed correctly, but its owner is not named.**
- **Correctly placed:** the automation is engineering tooling outside all 13 product contexts (D-214). A search showed the scripts import no `app/` code, framework or database. They parse documents only. That keeps them out of the product's Hexagonal and Clean layers.
- **Owner not named:** the session-end hooks in `.claude/settings.json` run in every lane, KnowledgeOS included (E-7, confirmed: `session-log-reminder`, `dev-guide-reminder`, `development-status-sync`, `publicdigit-todo-sync`). A separate harness architecture plan exists in the EKS lane (`docs/plans/20261208-0959-project-and-common-harness-architecture-plan.md`). The protocol gives the implementation to PD-Implementation-Engineer, but doesn't say:
  - who owns the shared hook configuration;
  - how a change is cleared with the other lanes.
- **EV-10's role restriction** ("applies effects only in a session whose role holds the authority") assumes a script can tell which role a session holds. No such mechanism is shown. If it guesses, effects could be applied in the wrong session.
- **Proposed correction:**
  - name the owner of the PublicDigit records scripts, and separately the owner of the shared hook configuration;
  - require that changes to the shared configuration are cleared with the Principal;
  - define how a session proves its role, or make EV-10 check-only everywhere until a role-holding session runs the apply step explicitly.

**B-4 · MODERATE: the effect line is where human judgement enters, and the protocol doesn't protect it.**
- PDGE turns the Principal's words into effect lines that the scripts then apply without question (§1, D-598 (1)).
- If an effect line drifts from what the Principal said, the automation faithfully applies something nobody decided.
- PDGE also records effects on its own governance work (the risk Stage 3c §9 calls R-a).
- **Proposed correction:**
  - every effect line sits in the same register row as the Principal's verbatim provenance;
  - an effect that isn't evident from those words is a J condition and goes back to the Principal;
  - the R3 review samples effect lines against their provenance.

**B-5 · MODERATE: some machine checks are worded as if they judge content.**
- G-3 "fails the four D-593 questions" and EV-1 "a Build Authorisation names the base commit and allowlist": a script can check only that a field is **present and well-formed** (for example, that a cited D-number exists). It cannot check that an answer is true or adequate.
- **Proposed correction:** reword them as presence and form checks, and state that adequacy is judgement (J).
- The same applies to G-2: allowlists are machine-readable only inside Build Authorisations. No role-level allowlist exists.

**B-6 · MINOR: the generated "next actor" must stay advisory.**
- The Session Completion protocol says a next-actor recommendation assigns nothing.
- A generated "next step and its actor" (§3.4) should carry that label, so it is not read as an assignment.

## Answers to the six questions
1. **Harness ownership and context boundaries:** outside every product context, correctly. The owner of the shared configuration is not named (B-3).
2. **Business rules moved into automation:** none directly, by design (X-2, X-3, X-6). There are three openings: who sets order (B-1), status choices (B-2), and effect lines that aren't checked against the Principal's words (B-4).
3. **Authority of the records:** the register is right as the authority for decisions. "Order: the roadmap" must be subordinate to the register (B-1). The generated views correctly have no authority.
4. **Status transitions:** incomplete (B-2).
5. **Approved roadmap vs generated path:** not reconciled. There are two sources of order, plus a story field that could set it (B-1).
6. **Hexagonal and Clean boundaries:** these layers don't apply inside product code, because the tooling sits outside `app/` (verified by search). As requirements, the X-4 properties are sound: one entry point, idempotent, auditable, testable with fakes. Recommended: an architecture check that the records tooling never reads product code or databases, and that product code never depends on the records.

**D-600 conformance:** it conforms in principle and largely in design. It isn't fully assured until B-1, B-2 and B-4 are fixed.

## Limits
- I reviewed only the protocol and the parts of the PBDIGIT-455 plan it relies on, not the plan itself; Session A is revising that plan.
- I didn't run the scripts. The import check was a search.
- PDGE's E-1 … E-9 evidence is taken as stated, except E-7 (the session-end hooks), which I confirmed.
- I am not the independent reviewer; RV-20261214-07 remains the R3 review.

This assessment accepts, approves and authorises nothing.
