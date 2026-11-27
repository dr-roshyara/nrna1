# EKS-68 — Should the test-presence observer see engineering tooling (Python under `scripts/`)?

**Raised:** 2026-11-27 · **Source:** EKS-66 audit §11
**Status:** BACKLOG · **needs a governance decision first** · **Class:** verification-instrument scope

## The problem, in business terms

EKS is meant to govern itself. Its own code (Python under `scripts/knowledgeos/governance/`) is invisible to the advisory test-presence observer. FACT, from `scripts/observations/TestPresenceCollector.php` lines 33–41: only `*.php` files count, with `app/**` as production and `tests/**` as tests. Both EKS commits were reported as "production files changed: 0 · test files changed: 0".

**This is not a bug.** The observer does exactly what its scope says. The question is whether that scope is still right now that governance tooling has behaviour of its own.

## What is asked

1. Decide: does engineering tooling count as "production behaviour" for this observer? Options: (a) no, keep the scope; (b) yes, with language-neutral rules (production/test globs per language, held in config); (c) a separate observer for engineering tooling.
2. Only after the decision: an implementation story (TDD), owned by the observer's steward.

## Acceptance criteria

- [ ] Decision recorded by the Principal or the observer's steward.
