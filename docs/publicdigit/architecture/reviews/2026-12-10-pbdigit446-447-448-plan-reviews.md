# Independent reviews of C-1 Rev 2.4.2, G-1 Rev 1 and O-1 Rev 1 (summary record)

## C-1 plan Rev 2.4.2 (PBDIGIT-446) — focused review: REVISE (text-only) → Rev 2.4.3
- **C1P242-1 (medium):** the F10 denylist was exact but not complete. Dozens of clock, file, network, output and environment functions in the approved extensions were unlisted. Option (i), an exact Domain function allowlist, is the only form that fails closed — put to the Principal as Q-C1-10.
- **C1P242-2 (medium):** language constructs bypassed F10 (shell backtick, `exit`, `echo`/`print`, inline HTML, superglobals).
- **C1P242-3 (medium):** callable references reached conditional or refused functions without their arguments.
- **C1P242-4 (medium):** more ways to construct a date — `*_from_format`, `createFromFormat` called on an instance, `extends DateTimeImmutable`.
- **C1P242-5 (medium):** F11 (6) flagged ordinary data arrays, contradicting F-P8.
- **C1P242-6 … 10:** a null held in a variable; timezone dependence; `strftime`; stale text; the Q-C1-9 row overstated the ruling; non-determinism (`shuffle`).
- **Rev 2.4.3:**
  - F10 rebuilt: an exact allowlist (Appendix A, 140 functions, all verified to exist in approved extensions — L6), date construction closed, constructs refused, callable references refused;
  - only `gmdate`, `gmmktime`, `checkdate` among the date functions;
  - F11 narrowed;
  - an explicit order of evaluation;
  - Q-C1-9 split; Q-C1-10.

## O-1 plan Rev 1 (PBDIGIT-448): ACCEPT WITH CONDITIONS → Rev 1.1
- **O1P-1 (major):** the application-clock fault cannot be caught by O-T7, because the databases share one cluster clock. It moves to O-T1, with a fixed fake clock; a PostgreSQL routing case is added.
- **O1P-2 (major):** the history read is the only tenant binding of the clock. Stated, made a stop condition, and O-T6 made concrete.
- **O1P-3:** O-T8 is a data change, not a RED.
- **O1P-4:** Q-O1-2 amends S-7 §8, the list is global, and publication would be partial. All six types are now recommended for listing.
- **O1P-5 … 9:** Q-O1-1 options; no-Domain-type test; the exact answer API; two test gaps; files named.

## G-1 plan Rev 1 (PBDIGIT-447): REVISE (text-only) → Rev 2
- **G1P-1/2 (major):** Session A's Q-G1-1 recommendation departed from D-548's approved shape (no unit argument) without saying so. Withdrawn; (b) is now the default. `UnitRef` is two UUIDs.
- **G1P-3/4/5:** G-1c was undefined; Q-G1-3's options overlap. A designate-editor part is itself a committee decision; a series-creation decision needs a new part type, so stop. Drafting must not reuse `sendNewsletter`.
- **G1P-6 (major):** Q-G1-4 is answerable now — R, by extending D-433 Q-6.
- **G1P-7 (major):** F6 includes the belonging/scope statement.
- **G1P-8 (major):** malformed input throws, per the precedent.
- **G1P-9 … 15:** the day contract; the allowlist (`ParticipationRuleAsAt` and its tests); `ParticipationVerdict` and `AuthorityBasisKind` listed; who lists (D-408); names; G-T5 scope; isolation.
- **Rev 2** applies all of them; the decisions are Q-G1-1 … Q-G1-7.
