# PBDIGIT-433 S-5 slice 8.1b (the slice 8.1 review conditions): short independent check (D-523)

- **Commissioned by:** Session A, 2026-12-08.
- **Verifier:** an independent, read-only subagent that did not write the slice.
- **Object:** commits `e106a63e8` and `c32c5a4e4`; baseline `0620853af`; evidence 49.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: VERIFIED WITH OBSERVATIONS
All five D-523 conditions are met and no production file changed. R81-2 is met for only part of the right reason: its "witness" assertion cannot show what it claims, which a planted fault proves. The paired-commit disclosure is partial.

## Ran
- **Scope:** 5 files, none under `app/`; the executor hash is `015fc340…` unchanged; the worktree is clean.
- **Hashes:** the test file matches evidence 49 §A; `SHA256SUMS` all OK.
- **Unit:** the executor file `OK (80, 2787)`; the Organisation unit directory `OK (720, 4309)`.
- **Re-planted from the §D texts** (every run executed 80 tests):
  - **R1, R2, R5, R3p, R3i, R3x:** identical hashes and the claimed failing tests. Under R3x the combined test passes.
  - **Against the 0620853af test file:** R1 and R2 fail only older tests, and R5 passes all 77. This confirms the "survived before" claims.
  - **F81-1 … F81-6, X2 and X4,** rebuilt from §D, reproduce evidence 48's hashes exactly.

## Per condition
- **R81-1: MET.** `$attempts` is recorded before the throw. No existing test reads it. R1 and R2 now kill the pin.
- **R81-2: MET as worded, but the witness is unsound.**
  - **By reading,** the pre-send call (line 316) is the first `fingerprintOf` call in run 2.
  - **But `redundantFreezes === 0` cannot witness this.** If the executor ignored the kept intent, `newIntent`'s call (line 353) would throw first, before any `freeze`, with the same outcome.
  - **Proof:** under **F81-5** (`if (false)`, hash `72ebaff8…`), the R81-2 test **passes**. Only the three R53-5 tests and the property seeds fail.
  - **Overclaims:** the docblock, the assertion message and evidence 49 §B.
  - **A sound witness:** record the intents passed to `fingerprintOf`, and assert the throwing call carried the kept intent's stored fingerprint, not `PROVISIONAL_FINGERPRINT`.
- **R81-3: MET.** The helper's assertions are unchanged, and R3x proves the split was needed.
- **R81-4: MET.**
- **R81-5: MET.** All 14 §D texts reproduce their hashes.

## Overclaims
1. **R81-2's own text** (the docblock, the assertion message, evidence 49 §B). Guide part 6's row is true of the code, but the test does not establish it.
2. **The R2 hash note is probably wrong.** The review printed a malformed abbreviation (`0eff44f1…0ac425361`); `0ac425361` occurs inside our hash. "Differs" is unsupported; the hashes are almost certainly identical.
3. **The paired commit is only partly disclosed.** `e106a63e8`'s subject claims guide wording, but that commit has none. Evidence 49 §A lists guide part 6 without saying the edits are in `c32c5a4e4`; only that commit's message discloses it.

## Matters for the Principal
- **R81-2:** accept, or require a test-only touch-up (a discriminating witness, plus corrected wording).
- **Evidence 49:** correct §C's R2 note, and §A's silence about `c32c5a4e4`.
- **`bootstrap/cache/services.php`:** it is modified in the main tree (not in the worktree). Session A note: it was already modified at the start of this session, it is not Session A's change, and it is left untouched.
