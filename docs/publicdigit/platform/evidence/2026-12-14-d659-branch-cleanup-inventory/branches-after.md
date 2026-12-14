# Local branch inventory, after the D-660 clean-up (read-only, 2026-12-14)

Captured by PDGE at HEAD `4b49ff0ed`. Same columns as branches-before.md.

```
eks130/s2a-domain                                c6fb81829  2026-12-11 WT  M
election-flow-updated                            4b49ff0ed  2026-12-14 WT  M
election-review                                  a23d83d11  2026-08-24 -   M
enhance-election-only                            3d295a590  2026-06-27 -   M
feature/laravel-12-upgrade                       1c6a4cb5a  2026-10-19 -   -
governance/gb4-by-package-conflict-read          791669867  2026-12-01 -   -
identity/pbdigit-349-i3                          b5d74762e  2026-11-16 -   M
knowelegeos-modelling                            153ad7bf6  2026-10-15 -   M
kos-v11-ddd-refinement                           fd329239b  2026-12-01 WT  -
kos/trial-8196-delta-verification                7917eeae2  2026-12-11 WT  -
main                                             e698cfdbb  2026-08-05 -   M
membership/pbdigit429-b0-c2-attested-evidence    dfad60c36  2026-12-01 -   -
organisation/s3-person-record                    3143cd460  2026-12-01 -   -
organisation/s6e-calendar-recording-authority    2e419ccf8  2026-12-01 -   -
pks                                              1e8eae31b  2026-08-01 -   M
platform/pbdigit455-1                            dcbf00e27  2026-12-14 WT  M
platform/pbdigit456-hook                         b2ed7b66b  2026-12-14 -   M
s-series/s5-r7-v29-repair                        14c48a97f  2026-12-01 -   -
```

**Verification (PDGE):** before minus after = exactly the 8 branches of README §A; each former head (78418c0c0, e66666c76, 02c7ae6a4, 21876577d, d75dbe391, 49d6ca4d1, c0ed33a18, 75f84d1f2) is still reachable from `election-flow-updated`; 26 → 18 local branches. Executed by Session A under D-660 (no --force, `git branch -d`, no remote, no push).
