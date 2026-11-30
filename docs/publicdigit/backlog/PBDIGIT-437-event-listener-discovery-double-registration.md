# PBDIGIT-437: event listeners are registered more than once platform-wide (`withEvents(discover: [])` falls back to discovery)

**Status:** `OPEN — not authorised` · created 2026-11-30 from the PBDIGIT-209 independent review (finding 1) · **Context:** platform bootstrap (`bootstrap/app.php`, `app/Providers/EventServiceProvider.php`)

## Finding (from the independent review: code reading plus a runtime listener dump, test environment)
- `bootstrap/app.php:9` calls `->withEvents(discover: [])`.
- In the framework's `Illuminate/Foundation/Support/Providers/EventServiceProvider.php:168`, `static::$eventDiscoveryPaths ?: [app_path('Listeners')]` treats the empty array as false. **The framework's own provider therefore auto-discovers `app/Listeners`.**
- The app provider's `shouldDiscoverEvents(): false` applies only to the app subclass (`:138`, `get_class($this) === __CLASS__`).
- **Effect** (listener dump): listeners declared in `$listen` or by `Event::listen` are registered again by discovery:
  - `MembershipFeePaid` → `CreateIncomeForMembershipFee` ×3, `RecalculateMemberFeeStatus` ×2;
  - `Login` → `RecordLastLoginTimestamp` ×2;
  - `Registered` → `CreateUserOrganisationRole` ×2.

## What is needed (model first; platform-wide behaviour)
1. Decide the intended registration mechanism: explicit `$listen`, or discovery, not both.
2. Fix the bootstrap call accordingly. Remove the redundant `Event::listen` registrations.
3. Add a test that each event's listener set has no duplicates.

Effects on the Login and Registered handlers (side effects running twice) are to be assessed in the story.

**Related:** PBDIGIT-436 (the income ×3 consequence).
