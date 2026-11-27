# EKS-62 — Trusted approval channel: approval that an AI session cannot fabricate

**Raised:** 2026-11-27 · **Source:** review §6 · Principal review §6 (OQ-3)
**Status:** BLOCKED: needs a Principal decision on the trust channel · **Class:** security / authority design

## The problem, in business terms

The engineering path depends on knowing that a change was **really** approved by someone with authority. Today any approval written into a repository file can be written by an AI session running as the same OS user. A gate that reads such a file proves nothing. Without a trusted channel, "mandatory" enforcement would be theatre.

## What is asked (investigation, then decision)

Evaluate, against existing EKS authority records:
- (a) protected-branch PR approval by a different GitHub account, read by CI;
- (b) signed approval commits verified in CI against human keys not available to the agent;
- (c) an approval register outside the repository.

Each option is assessed for: binding to the change id **and** contract digest, replay protection, revocation, failure behaviour, and human-developer workflow.

## Acceptance criteria

- [ ] Options assessed with evidence; recommendation written.
- [ ] Principal decision recorded (D-nn).
- [ ] Only after the decision: an implementation story is created.

**Related:** EKS-60 (reports approval as "declared, unverified" until this closes) · EKS-64.
