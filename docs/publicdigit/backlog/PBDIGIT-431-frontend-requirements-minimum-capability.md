# PBDIGIT-431: Frontend requirements for the minimum capability (Newsletter R1, root Forum R1, "My membership")

**Status:** **DONE (2026-11-29): document delivered; Principal review and answers (Q-1, Q-2) pending** · **Context:** frontend (consumer of Membership, Communication, Deliberation) · **Kind:** consumer requirements (documentation only) · **Session:** B · authorised by the Principal ("go ahead with the requirements document", 2026-11-29)

## Why
Session B's scope is the minimum capability only (D-423; Principal, 2026-11-29). Its screens wait for backend contracts (Principal decision P-14). The document states what each screen needs, so that the S-7 Newsletter and root-Forum contracts are designed for real screens.

## Deliverable
`docs/publicdigit/frontend/2026-11-29-frontend-requirements-minimum-capability.md`:
- **§1:** which screens the journey needs;
- **§2:** frontend rules;
- **§3–§5:** Newsletter write and send, Newsletter opt-out, root Forum (D-445: posting and the moderation minimum in one slice);
- **§6:** "My membership" (M-S1, conditional);
- **§8:** questions Q-1 … Q-9.

## Findings recorded in the document
- **M-S1 proposes a JSON `GET` route.** An Inertia page needs the answer as page props (project rule against raw `fetch` on Inertia pages).
- **"My membership" is not in D-442's order** → Q-1 (is it in the minimum target?).
- **S-5 (import) has no screen defined** → Q-2 (a screen or a command for the pilot?).
- **The 2026-11-29 summary to the Principal was corrected:** the Forum R1 includes posting (D-445), and S-3 / S-4 / GB-4 are accepted.

## Acceptance criteria
- [x] covers only D-423's target; grounded in recorded decisions (sources listed);
- [x] each screen: journey, what is shown, what the backend must supply, what is excluded;
- [x] open questions listed, not answered on the Principal's behalf;
- [ ] the Principal's answers to Q-1 and Q-2 (pending).

**Traceability:** D-423 · D-442 · D-445 · D-351 · PBDIGIT-365 (superseded for the Membership screens) · PBDIGIT-405, 406.
