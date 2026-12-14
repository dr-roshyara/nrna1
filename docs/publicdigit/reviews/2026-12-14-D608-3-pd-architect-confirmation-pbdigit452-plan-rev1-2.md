# PD-Architect: design confirmation of the PBDIGIT-452 plan Rev 1.2 (D-608 (3), three points only)

**Author:** PD-Architect (AST-024). **Date:** 2026-12-14. **Status:** design confirmation. It decides nothing: it is not a review verdict, an approval or a Build Authorisation.

**Commission:** D-608 (3) (register §11.378), relayed by PDGE: confirm **three points only**:
- (a) the supported-runtime policy;
- (b) the C-1a guard's environment coupling;
- (c) T4 as an architecture fitness rule.

Everything else in the plan is outside this confirmation: AC-7, the patch policy, PBDIGIT-453, the risks and PBDIGIT-457.

**Subject:** `docs/plans/20261214-0801-pbdigit452-ci-php-version-alignment-plan.md` **Rev 1.2**, commit `ca19f398b`, sha256 `f2b47b0c26e934c146bc722b5da51e3231197643dee35ca98367fd87325dcfef` (verified).

**Test first:** the checks in Appendix A failed before this report existed ("report does not exist"), and pass now.

**Plan:** none separate. This is a bounded three-point confirmation, so the scope above is the plan. Recorded in the session log.

---

## Summary

| Point | Verdict |
|---|---|
| (a) one PHP minor, set by the `^8.5` floor, enforced by T4 | **CONFIRMED**, with one evidence condition (A-1) and one option for the Principal (A-2) |
| (b) the C-1a guard's environment coupling (N17 `pcre.jit`, L8 locale) | **CONFIRMED as containment for this slice**, with one condition (B-1). **The root cause is not fixed here** (B-2, a separate item recommended) |
| (c) T4 as a fitness rule in `tests/Architecture` | **CONFIRMED** as a **precondition** of the Architecture suite, with wording and fail-closed conditions (C-1, C-2) |

---

### Point (a): the supported-runtime policy (one PHP minor)

**What the plan says:**
- The floor rises to `^8.5`.
- A runtime **below** 8.5 is refused by Composer's runtime platform check (exit 255).
- A runtime **above** the floor's minor (8.6+) is refused by T4, whose message is "re-pin L9/S_k and raise the floor in one reviewed change" (AC-4).

**Architectural analysis:**
1. **Why one minor is right here.** The accepted C-1a guard (D-561) pins reflection hit sets (L9, S_k) that change between PHP minors: L9 loses 4 hits on 8.4 (plan §2).
   - The guard's correctness is therefore tied to one PHP minor. A policy allowing several minors would make the merge gate's verdict depend on which machine ran it.
   - One minor, matching the live server (D-606), is the consistent choice.
2. **The policy is stricter than the declared constraint, and only T4 closes the gap.**
   - `^8.5` admits 8.6+.
   - I checked the local Composer 2.10.3 source (`AutoloadGenerator::getPlatformCheck`, read, **not run**). The runtime platform check computes **only the lowest required PHP version** (`getLowerBound`). It has **no upper bound**.
   - So the generated `platform_check.php` refuses 8.4 and below but **never** 8.6.
   - **T4 is therefore the only runtime guard above the floor.** It is not redundant, and that justifies its existence.
   - (At install time, `lcobucci/jwt`'s `~8.5.0` cap in the lock, AC-1's note, would also block `composer install` on 8.6. That is accidental, not policy.)
3. **Below the floor.** Session A's reading, from the same source, is that the root `^8.5` enters the platform check, so a php:8.4 run exits 255 before T4. My reading agrees: the root package is first in the package map passed to `getPlatformCheck`.
   - This is **source-read, not run**, and CI's Composer version is not pinned.
   - **A-1 (condition):** negative run N-1 (plan §6 step 6) must be **run** and its output kept as evidence before GREEN is accepted.
   - If a different Composer behaves differently, T4 still refuses 8.4, because it checks **equality** of minors, not "≤".
   - So the policy holds either way; only which message appears changes.
4. **A consequence outside the three points, noted only.** Composer's runtime check will make a production FPM below 8.5 fail at start-up. That is PBDIGIT-457's release precondition (D-608 (4)), not this slice.

**A-2 (option for the Principal, not a condition):** the declared constraint and the policy can be made the same:
- **A. Keep `^8.5` plus T4** (the plan). Conventional; the policy lives in T4 and the guide.
- **B. `~8.5.0` plus T4.** Install-time refusal of 8.6 becomes explicit, not accidental. Raising the minor needs the same single reviewed change either way.

*Recommendation: A.* It changes nothing the reviewed plan relies on. B is a valid strengthening if the Principal wants the manifest itself to state the one-minor policy.

**Verdict (a): CONFIRMED**, with A-1.

### Point (b): the C-1a guard's environment coupling (N17, L8)

**What the plan says:**
- `pcre.jit=0` on the merge gate's **Architecture step only** (D-608 (1)); Deptrac, PHPStan and GreenfieldCore keep the default.
- The workflow generates `de_DE.UTF-8`, with **no** `ini-values`.
- T3 pins all three.
- The locale in a container is **not yet shown** (§6.1 known gap).

**Architectural analysis:**
1. **Where the defect is.** An architecture guard's verdict should depend only on the code it inspects. N17 and L8 also depend on the **process environment** (a PCRE JIT setting and an installed locale). They are not **hermetic**.
   - That is a property of the C-1a guard tests, not of CI.
   - The plan **contains** the coupling by configuring the environment. It does not remove it.
   - That is right **for this slice**: the C-1a guard is accepted and frozen here, and the plan excludes changing it (§4).
2. **The containment is narrow and checked.**
   - The JIT setting is limited to the step that needs it.
   - T3 (a) refuses it anywhere else, with planted faults PF-3, PF-6 and PF-7.
   - The Architecture suite is file and reflection inspection, so running it without JIT makes no claim about product behaviour (§8, parity row). I agree.
3. **The locale is unproven.** The containment is only as good as AC-6's container run.
   - **B-1 (condition):** AC-6 must show **L8 passing in the derived container** (795/795), and the control must show **N17 alone failing** without `-d pcre.jit=0`, before GREEN is accepted.
   - If the locale cannot be shown, **stop and report**. Do not widen the JIT or locale scope to compensate.
4. **Developer experience.** Someone running `phpunit --testsuite=Architecture` directly, without the composer script, on a JIT-on PHP will see N17 fail **as if it were an architecture violation**. The guide (§4, R0) should say so in one line.

**B-2 (recommendation; separate item, not this slice):** make N17 and L8 **hermetic** in the C-1a guard's own lane (Communication). The test should either:
- establish what it needs itself, setting the locale and failing (never skipping) with an **environment** message when it is unavailable; or
- assert its preconditions first ("pcre.jit must be 0 for this test"), so an environment problem is never reported as an architecture violation.

This is for PDGE to put to the Principal as a backlog item. I create none.

**Verdict (b): CONFIRMED as containment for this slice**, with B-1. The root cause is recorded as B-2.

### Point (c): T4 as a fitness rule in `tests/Architecture`

**What the plan says:**
- A new file `tests/Architecture/SupportedPhpVersionTest.php` holds T1 … T6.
- Pure file and runtime inspection: no database, no Laravel boot.
- T4: the running PHP minor equals the floor's minor.

**Architectural analysis:**
1. **What T4 is.** It is not a rule about the product's structure (dependencies, layers, boundaries). It is a **precondition of the Architecture suite's own validity**: the pinned C-1a guard tests are only meaningful on the minor they were pinned on.
   - Placing it **in the same suite** is right: it runs in the same PHP process as the pins it protects, and the merge gate runs that suite first, fail-fast (`composer.json` `merge-gate`).
   - A different suite could pass on one runtime while the pins run on another.
2. **C-1 (condition, wording):** the test's docblock and the guide should classify T4 as **"the Architecture suite's runtime precondition"**, so it is not cited later as a product architecture rule. The ratified baseline's fitness rules stay what they are.
3. **C-2 (condition, fail closed):** T4 parses the floor from `composer.json`. If the constraint is not one simple caret or tilde range (for example `^8.5 || ^9.0`), T4 must **fail with a message**, never guess a minor. Add one planted fault for it.
4. **Observation (outside the three points):** T1, T2, T3, T5 and T6 check build manifests and CI configuration, not architecture. There is **no precedent** in `tests/Architecture` for such checks (searched 2026-12-14).
   - Hosting them there is acceptable, because the Architecture suite is the merge gate's first PHPUnit step and a new suite would widen the plan's allowlist (`phpunit.xml`).
   - The docblock should name them "platform and build consistency checks, hosted in the Architecture suite because it is the merge gate's first step". No change to the plan is required.

**Verdict (c): CONFIRMED**, with C-1 and C-2.

---

## Conditions and recommendations, for Session A (planning only; the plan stays Session A's)

| # | Kind | What |
|---|---|---|
| A-1 | condition | run N-1 (php:8.4, exit 255) and keep its output; the Composer behaviour is source-read only |
| A-2 | option for the Principal | `^8.5` (recommended) or `~8.5.0`, both with T4 |
| B-1 | condition | AC-6 must show L8 passing in the derived container, and the control must show N17 alone failing; otherwise stop |
| B-2 | recommendation, separate item | make N17 and L8 hermetic in the C-1a guard's lane |
| C-1 | condition | T4 classified as the Architecture suite's runtime precondition; T1–T3, T5, T6 as platform and build checks |
| C-2 | condition | T4 fails closed on a floor it cannot parse as one range; plus a planted fault |

## Review requirement
- **Artefacts:** this report; plan Rev 1.2 (`ca19f398b`) §2, §4, §5 AC-1 … AC-4, §6, §6.1, §8, §10; `composer.json` `merge-gate`; Composer 2.10.3's `AutoloadGenerator::getPlatformCheck`.
- **Challenge points:**
  1. Is the claim that Composer's runtime check has **no upper bound** right? (source-read)
  2. Is containment, not repair, the right call for N17 and L8 in this slice?
  3. Is "a precondition of the suite" the right classification for T4?
  4. Are A-1, B-1, C-1 and C-2 necessary, and are they enough?
- **Route:** PDGE, then the Principal, within any re-review of Rev 1.2 that the Principal commissions (RV-08 §13).

## Appendix A · The acceptance checks (written before this report)

```python
"""Acceptance checks for PD-Architect's D-608 (3) confirmation of the PBDIGIT-452 plan Rev 1.2. Written BEFORE the report."""
import sys, re
try: r = open(sys.argv[1]).read().split("## Appendix A")[0]
except FileNotFoundError: print("FAIL: report does not exist"); sys.exit(1)
f = []
def need(c, m):
    if not c: f.append(m)
need("ca19f398b" in r and "f2b47b0c" in r, "subject pinned by commit and hash")
need("D-608 (3)" in r and "three points only" in r, "scope stated as the three points only")
for k in ["(a)", "(b)", "(c)"]:
    need(re.search(rf"### .*{re.escape(k)}", r), f"section for point {k}")
need(len(re.findall(r"\*\*Verdict", r)) >= 3, "a verdict per point")
need("not run" in r and "source" in r, "(a) Composer platform-check evidence labelled source-read")
need("upper bound" in r, "(a) whether anything but T4 refuses 8.6+")
need("hermetic" in r and "C-1a" in r, "(b) root cause located in the C-1a guard, not the environment")
need("locale" in r and "AC-6" in r, "(b) unproven container locale tied to AC-6")
need("tests/Architecture" in r and "precondition" in r, "(c) T4's classification")
need("decides nothing" in r or "decide nothing" in r, "no decision claimed")
need("Review requirement" in r, "review requirement")
print("\n".join("FAIL: "+x for x in f) if f else "PASS: all checks"); sys.exit(1 if f else 0)
```
