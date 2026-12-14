# INPUT (as received): the principal reviewer's "PublicDigit – Engineering Governance Automation Context Map"

**What this file is:** the text the Principal pasted into the PD-Architect session on 2026-12-14, with the instruction *"can you review this architecture and record it in proper place and inform pdge?"*. The author is the Principal's reviewer (ChatGPT). **It is an input, not an adopted architecture.** PD-Architect's review is in `2026-12-14-engineering-governance-automation-architecture-DRAFT.md` (same folder).

**Fidelity note:**
- The two diagrams arrived as **rendered output**: browser style text plus their labels run together, **not as Mermaid source**. The style text is omitted here. The labels are kept exactly as received, in order.
- **Their edges, meaning which label connects to which, cannot be recovered** from the paste and are not reconstructed.
- Everything else below is the received text, unchanged.

---

Yes. I recommend modelling this as a **DDD context map for PublicDigit Engineering Governance Automation**.

The most important architectural principle is:

**Automation maintains and verifies project records; it does not make business, architectural or delivery decisions.**

The automation is an engineering-governance capability around PublicDigit. It is **not a fourteenth PublicDigit bounded context** and must not become a dependency of the product.

# **PublicDigit – Engineering Governance Automation Context Map**

## **1. Overall context map**

> *[Diagram 1, received as rendered output. Labels as received, in order:]* PublicDigit Product — 13 Bounded Contexts · Shared Engineering Integration · Engineering Governance Automation — Outside Product Domain · Human Governance and Engineering Roles · Identity · Organisation · Membership · Governance · Other Product Contexts · Session-end Hooks · Check-only · Deliberate Apply Command · Explicit authorised update · Git / Commit Evidence · CI / GitHub Workflows · Tests and architecture checks · Decision Register · Authoritative decisions and delivery order · Backlog / Work Item Records · Requirements and work descriptions · Roadmap and Delivery Path · Derived or recorded view · Delivery Records Automation · Status, blockers, start records, next-actor recommendations · Validation and Safety Checks · Provenance, transitions, scope, consistency and stop conditions · Audit Journal and Recovery · Effect identity, execution evidence · PDGE · Governance Engineer · Coordinates process and records · PD-Architect · Domain and architecture authority · PD-Implementation-Engineer · Plans and implements authorised work · PD-Reviewer · Independent read-only assurance · Principal / Product Owner · Decision and authorisation authority · Decisions, priority, order, risk acceptance, authorisation · Accepts plans and reviews · Build Authorisation · Domain and architecture design · Design confirmation · Implementation plans and evidence · Coordinates and maintains rules · Independent findings · Commit and merge evidence · Permitted record updates · Checks only; no application · Authorises policy and hook changes · Deliberately invokes update · Pass/fail evidence · No direct database or source-code reads · No dependency or business-rule authority

*The diagram is a proposed logical architecture based on the process and decisions described in the reports. It is not evidence that every component has already been implemented.*

## **2. Context boundaries and responsibilities**

| Context / capability        | Responsibility                                                                     | Must not do                                   |
| --------------------------- | ---------------------------------------------------------------------------------- | --------------------------------------------- |
| Principal governance        | Make decisions, set priorities, authorise work and accept risk                     | Delegate final authority to automation        |
| PDGE coordination           | Coordinate work, maintain process rules and deliberately operate permitted updates | Invent business decisions                     |
| PD-Architect                | Own domain requirements, DDD design and architecture                               | Authorise implementation                      |
| PD-Implementation-Engineer  | Prepare plans and implement authorised slices                                      | Change scope or architecture without approval |
| PD-Reviewer                 | Independently verify plans, controls and evidence                                  | Implement or approve its own findings         |
| Decision Register           | Store authoritative decisions and delivery order                                   | Become a general task log                     |
| Backlog                     | Own work-item descriptions and requirements                                        | Override decisions                            |
| Delivery Records Automation | Derive permitted status, blockers and recommendations                              | Decide priority, acceptance or authorisation  |
| Validation and Safety       | Enforce technical rules and stop unsafe updates                                    | Interpret business judgement                  |
| Git and CI                  | Supply commit, merge and test evidence                                             | Decide that a story is accepted               |
| Product contexts            | Own PublicDigit business capabilities and truth                                    | Depend on engineering governance tooling      |

## **3. How information flows through the automation**

> *[Diagram 2, received as rendered output. Labels as received, in order:]* 1. Business need or technical improvement identified · 2. PD-Architect defines requirements and design · 3. Principal records decision and authorisation · 4. Implementation Engineer prepares test-first plan · 5. Architect confirms design coverage · 6. Principal grants Build Authorisation · 7. Engineer implements using strict TDD · 8. Git and CI provide technical evidence · 9. Records automation validates evidence · 10. PDGE deliberately runs permitted update · 11. Reviewer independently verifies where required · 12. Principal accepts work and authorises merge/release · STOP / BLOCKED / Escalate · Missing evidence or unsafe state · Conflicting or stale records · Review findings

The distinction between steps 8–10 is especially important:

- Git and CI provide evidence.
- Automation checks whether that evidence permits a record update.
- PDGE deliberately operates the update.
- The Principal remains the authority for decisions and acceptance.

## **4. Three separate automation capabilities**

I would keep these three work items separate.

PBDIGIT-455

**Automatic delivery records**

Maintains delivery status, start records, blockers, decision-effect provenance, roadmap/path consistency and audit evidence.

**Purpose:** make project progress trustworthy and visible.

PBDIGIT-456

**Post-commit tracked-write repair**

Addresses the existing behaviour that writes tracked observation files after a commit and can contaminate another session's changes.

**Purpose:** protect shared Git working-tree integrity.

PBDIGIT-452

**CI PHP 8.5 repair**

Aligns shared CI machines and project runtime requirements with the PHP 8.5 decision.

**Purpose:** restore reliable automated verification and unblock safe merges.

These are related engineering capabilities, but they should have separate plans, risks, review verdicts and Build Authorisations.

## **5. DDD and Hexagonal Architecture rules**

The automation should follow these boundaries:

1. **No new PublicDigit bounded context.** It is engineering-governance tooling, not a business capability.
2. **No product database access.** It must not read Membership, Organisation, Governance or other product databases.
3. **No product-code dependency.** Product contexts must never import or depend on governance automation.
4. **Ports and adapters where appropriate.** Git, filesystem, CI and hooks are external adapters. Core validation rules should be independently testable.
5. **Explicit authority boundaries.** Machine-verifiable conditions may be automated; human judgement remains with the authorised role.
6. **Strict TDD.** Every machine-enforceable acceptance condition and stop condition needs a RED test, a GREEN implementation and negative/planted-fault verification.

## **6. My architectural recommendation**

I would establish one umbrella capability:

**PublicDigit Engineering Governance Automation**

with three independently controlled workstreams:

- Delivery Records Automation — PBDIGIT-455.
- Git Working-Tree Integrity — PBDIGIT-456.
- Continuous Integration Environment Alignment — PBDIGIT-452.

The umbrella describes their architectural relationship; it does not merge their work items or authority.

The most important unresolved architectural question is ownership of shared engineering tooling maintenance. The current decisions distinguish the builder of records scripts, PDGE's ownership of rules and your approval of shared hook changes. They do not yet establish a permanent day-to-day maintainer. That should remain an explicit governance decision, not an invented role.

**Next step:** ask PD-Architect to review this context map against Protocol Revision 4 and the three plans, particularly the context boundary, dependencies, ownership and Hexagonal Architecture rules. PD-Reviewer should then independently verify the approved architecture and its implementation plans.
