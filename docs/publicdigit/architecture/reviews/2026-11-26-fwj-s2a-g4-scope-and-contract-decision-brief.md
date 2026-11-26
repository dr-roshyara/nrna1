# First working journey S-2a (G-4): scope and contract decision brief

| | |
|---|---|
| **Status** | **DECISION BRIEF. Decides nothing; S-2a is NOT authorised.** |
| **Author** | Session A (read-only; same model family as the plan's author: **not an independent review**) |
| **Subject** | candidate `docs/plans/20261126-2106-first-working-journey-s2a-g4-register-package-attestation-plan.md` (unchanged apart from a status pointer); parent plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` (approved, D-393; unchanged) |
| **Baseline** | `election-flow-updated` at `68428d655`, verified |
| **Resolution status (2026-11-26)** | **RESOLVED and recorded**, so U-1 … U-4 are no longer open:<br>• **U-4 = B → D-396**;<br>• **U-1 = (a) → D-397**;<br>• **U-2 = TD-1 and TD-2 → D-398**;<br>• **U-3 = defer, challengeability preserved → D-399**.<br>Register §11.210; parent plan rev 3; candidate plan rev 3.<br>The analysis below is kept as the decision record's basis. **S-2a-1 is still NOT AUTHORISED** |

**Corrections and disagreements, stated first:**
1. **The published lookup was never in the approved S-2a bundle.** The parent plan's S-2a row is:
   - the G-4 part type;
   - the AuthorityCheck act for attested recording;
   - the D-391 citation check and notice event.

   The lookup comes from TC-9 #1, as an S-5 dependency. The review table lists it as a parent-plan element; that is inaccurate.
2. **The AuthorityCheck act should not move to S-4.** I recommend keeping it in Governance, together with the lookup, as **S-2a-2, "G-4 read side"**. Both answer from the recorded attestation, and Governance owns the answer. S-4 is only its consumer.
3. **No commit:** the standing instruction asks for one at each step, but this task forbids it, and I follow the task.

## A. What S-2a should contain (RECOMMENDATION)
**Recording G-4 only (S-2a-1).** The other parent-plan items become explicit slices with their own goes (§B, option B).

## B. U-4: the scope options
| | **A. Keep the parent bundle** | **B. Narrow S-2a and name the follow-on slices** (RECOMMENDED) | C. One Governance G-4 slice: recording and read side together |
|---|---|---|---|
| **Contents** | the part type; the AuthorityCheck act; the D-391 citation check and notice | **S-2a-1:** recording.<br>**S-2a-2:** read side (published lookup **and** the `record-attested-membership` AuthorityCheck act, both under D-357 / D-366).<br>**G-2 slice:** the D-391 citation check and notice | S-2a-1 + S-2a-2 in one slice |
| **Business impact** | none sooner: nothing consumes G-4 until S-4 and S-5 | none: each step can be accepted on its own | none |
| **Architecture** | mixes a write-side part type, a read-side answer and a G-2 safeguard | **each slice has one responsibility.** The read side follows the query-boundary rules (close, then read; one knowledge boundary) | one responsibility per class, but larger |
| **Testing** | three concerns in one review | small, separate reviews | moderate |
| **Complexity** | medium | **small per slice** | medium |
| **Risk** | the D-391 notice has no consumer and no designated recipient model yet | low; S-2a-1 changes only the new part type's path | the read side drags in the query boundary early |
| **Dependencies** | S-4/S-5 wait for the whole bundle | S-5 needs S-2a-2; S-4 needs S-2a-2's act | as B |
| **Further goes** | none | **S-2a-2** and the **G-2** slice each need a go | one go |

**Does the narrowing change an accepted decision? No.** D-387 … D-393 are untouched. Only the parent plan's slicing changes, and that needs your approval (U-4).

**Does it leave a broken journey?** No more than now: the journey already needs S-3 … S-5 before anything is imported.

## C. U-1: more than one attestation of the same package
| Scenario | What the facts say | Harmless? |
|---|---|---|
| same package id, same fingerprint, same snapshot, two resolutions | two attestations of the same thing | **as facts, yes**; but which one an execution cites must be explicit |
| same package id, **different fingerprint** | the package changed under the same id | **no**: package identity is broken. Organisation must never reuse an id for different content (an S-5 invariant), and a consumer must refuse |
| same package, **different snapshot** (different executable rows) | two attested executable sets | not by itself; executing both is still add-only (D-388), but **which set was intended** is a business question |
| different reference dates | the organ declared the register true as of two dates | needs interpretation |
| a later resolution contradicts an earlier one | no supersession mechanism exists | **cannot be resolved by S-2a** |

**Options:**
- **(a)** S-2a-1 records attestations as facts, with **no multiplicity rule**. The **consumption contract (S-2a-2 / S-5) requires each execution to cite exactly one attesting part (resolution id + part id)**. S-5 refuses a package id whose fingerprints differ across attestations.
- (b) Refuse a second attestation of the same package id at recording. This needs a lookup inside the decision transaction, and it decides a business rule now.
- (c) Make (package, snapshot) unique.

**RECOMMENDATION: (a).** **Neither "harmless" nor "unique" is claimed in S-2a-1.**
- **Deferred to you, with S-2a-2:** whether a later attestation of the same package supersedes an earlier one; how contradictions are handled.

## D. U-2: the technical contract
**TD-1 (fingerprint format), proposed: `sha256:<64 lowercase hex>`**

| Aspect | Owner and rule |
|---|---|
| **package fingerprint** | over the package's **canonical serialisation** (rows in row-id order, fields in a fixed order, normalised text). **Defined and computed by Organisation (S-5).** Governance never sees the rows |
| **snapshot fingerprint** | over the snapshot's canonical serialisation (validation version, and each row id with its outcome). Computed by Organisation |
| **at recording (Governance)** | **format only.** A format check proves nothing about content. That is deliberate: Governance holds no personal data (D-389) |
| **verification** | **S-5 recomputes both** from the stored package and snapshot, and refuses execution on any mismatch |

**The hash format alone does not define integrity: the canonical serialisation does.** That serialisation is an S-5 contract item, recorded in S-5's plan.

**TD-2 (reference date), proposed: ISO `YYYY-MM-DD`**
- **Meaning:** the date **as of which the organisation declares the register true** (D-387 register truth). It is a civil date as the organisation states it, with **no time zone and no PL-13 conversion**.
- **Independent of Governance's `Day`**, whose origin (PQ-2) is approved but unrecorded.
- **Validation:** shape and a real calendar date.
- **Not checked in S-2a-1:** that the reference date is no later than the resolution's decision date. Comparing them needs the `Day` origin.

**Both are technical choices** that do not change business meaning.

## E. U-3: challenge, correction, withdrawal
**Existing principles:**
- D-148: "recorded from evidence … can be challenged";
- recorded resolutions are never changed;
- **annulment is not implemented** (D-357, Q-S3D-4).

**Proposed wording for the S-2a-1 plan and guide:** *"S-2a-1 records the attestation as an immutable resolution part. It does not implement withdrawal, supersession or challenge, and does not remove them: challenge stays available through the organisation's processes (D-148), and any platform mechanism for annulment or supersession is outside this slice."*

## F. The G-4 field contract (part content, all strings)
| Field | Meaning | Rule |
|---|---|---|
| `package` | Organisation's id of the immutable package | 1–128 characters, no whitespace |
| `packageFingerprint` | TD-1 over the canonical package | `sha256:` + 64 lowercase hex |
| `referenceDate` | TD-2 register-truth date | ISO, a valid date |
| `snapshot` | Organisation's id of the validation snapshot | as `package` |
| `snapshotFingerprint` | TD-1 over the canonical snapshot | as `packageFingerprint` |
| `validationVersion` | the validation rules version | non-empty, no whitespace |

- **Provenance:** the resolution itself (organ, sitting, recorder, recording authority) and the part's competence evaluation.
- **Organisation ownership:** the ids are Organisation's.
- **Governance ownership:** the fact of attestation.
- **Not in G-4:** names, contacts, member numbers (D-392), row data, an organisation id (implied by the resolution).
- **Sufficient:** the fields bind exactly one package and one snapshot. A row count is not needed (it is implied by the snapshot).

## G. The smallest implementation boundary (S-2a-1)
- **Changes:**
  - `PartType::AttestRegisterPackage`;
  - a `RegisterAttestation` value object (the D-361 `EditorDesignation` pattern);
  - one check in `Resolution::record`, refusing with `Violation::RegisterAttestationIncomplete`;
  - the `PartInput` docblock.
- **No port, adapter, migration or decoder change.** The decoder already takes any `PartType`, and `parts` is `jsonb` with no type constraint (VERIFIED).
- **This is the smallest slice:** it exactly mirrors an accepted pattern.

## H. Test plan (RED first)
- **`RegisterAttestationTest`:**
  - complete fields → read back;
  - **each field missing** → null;
  - malformed values: uppercase or short hex, wrong algorithm, `2023-02-29`, whitespace in an id;
  - another part type → null.
- **`ResolutionTest`:** recording refuses an incomplete attest part (the whole resolution); **reconstitution does not re-check**.
- **`RecordResolutionTest`:**
  - an attest part is recorded through the handler;
  - with G-1 and an in-memory registrar, the authorised, refused and waiting paths;
  - **isolation:** organisation B cannot see A's resolution.
- **PostgreSQL** (`PostgresGovernanceStoreTest`, isolated harness): the attest part round-trips.
- **Guard:** `RegisterAttestation` has exactly the six fields (reflection).
- **Regression:**
  - Governance Organisational unit suite;
  - `RecordingPipelineTest`;
  - the G-1 tests;
  - ratchet;
  - **full Architecture suite in the main tree after merge: only the 4 known failures.**

## I. Risks
| Kind | Risk | Handling |
|---|---|---|
| business | multiple or contradictory attestations | U-1 (a); interpretation deferred |
| architecture | a write-side capability without a reader | S-2a-2 named and sequenced |
| security | tampering, row substitution | fingerprints plus S-5 recomputation |
| security | an unauthorised attest | G-1 and competence evaluation; binding later |
| privacy | personal data in Governance | none by contract; field guard |

## J. Dependencies on G-4
- **S-2a-2** (lookup and act) → **S-4** (attested recording authority) and **S-5** (execution).
- **S-2b** (G-5) cites G-4 rows.
- **Newsletter R1**, indirectly through the audience.

## K. Authorisation status
- **S-2a is NOT authorised for implementation.**
- No implementation code was changed; no branch or worktree was created; no commit or push was made; no later slice was started.

**Decisions for you:**
- **U-4:** B recommended.
- **U-1:** (a) recommended.
- **U-2:** TD-1 and TD-2.
- **U-3:** the boundary wording.

After these, a revised candidate plan, then a go.
