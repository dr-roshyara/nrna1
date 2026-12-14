# PBDIGIT-457: no release before the live server runs PHP 8.5; deployment guide brought up to date (backlog)

**Status:** PROPOSED · prepared by PDGE on the Principal's decision D-608 (4), 2026-12-14; not authorised. It needs a plan by its owner, review by tier, and the Principal's Build Authorisation.

| Field | Value |
|---|---|
| Origin | RV-20261214-08, finding F-3 and question 14 (`docs/publicdigit/reviews/2026-12-14-RV-20261214-08-pbdigit452-ci-repair-plan-review-report.md`) |
| Owner when authorised | to be named by the Principal. The server upgrade itself is an operations act by the Principal (D-606) |
| Business objective | A release of code that needs PHP 8.5 can never reach a server running anything older. This protects the live elections' availability |
| Q1 · Minimum-capability step (D-423) | **none: supporting work.** It is a precondition of the first release of any step after PBDIGIT-452 |
| Q2 · Authorising decision | D-608 (4) authorises preparing this item, not the work |
| Q3 · Dependency it satisfies | D-606: "The Principal upgrades the live server to 8.5 before the first release of this code" |
| Q4 · Evidence of completion | a recorded check that the live server's PHP is 8.5 for both the command line and the web server (FPM), taken before the first release; and a deployment guide that matches the real procedure |

## What the review found (F-3, question 14; source: the report, not restated as fact)
- `developer_guide/DEPLOY_TO_PRODUCTION.md:27-51`: git pull, cache commands, then a restart of php8.1-fpm. There is no composer step and no version check.
- The `^8.5` floor is enforced only by `composer install`, which checks the command-line PHP and not the web server's.
- Ways round it: `--ignore-platform-reqs`, a platform override, a manual upload of a vendor directory built elsewhere, a direct push to the deploy branch.
- Staging is unknown (H-5).

## Open questions (the Principal)
- H-1: is the deployment guide's procedure and branch still the real one?
- H-2: the live server's current PHP (command line and FPM) and operating system.
- H-5: is there a staging server?

## Evidence added 2026-12-14 (PBDIGIT-452 plan Rev 1.2, `ca19f398b`; source-read, not a run)
Session A reports that Composer 2.10.3's source includes the root package's `php` constraint in the runtime platform check (`vendor/composer/platform_check.php`). If so, after the `^8.5` floor a web server (FPM) below 8.5 **fails at runtime**. That is an outage, not a refused release, which makes the pre-release version check more important, not less.

**Traceability:** D-606, D-608 (4); RV-20261214-08 F-3; PBDIGIT-452 (the CI repair, kept separate).
