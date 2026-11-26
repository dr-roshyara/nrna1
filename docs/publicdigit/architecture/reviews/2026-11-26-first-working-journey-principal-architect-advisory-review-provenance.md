# First working journey: the Principal DDD Architect's advisory review (provenance record)

| | |
|---|---|
| **What this is** | a concise, faithful **excerpt** of an advisory review that the Principal pasted into the Session A conversation on 2026-11-26, saved so that decisions D-383 … D-386 have a durable source (verification finding F-1) |
| **What it is not** | not a Principal decision, not a formally approved document and not an external review. The review was written by an AI architecture adviser used by the Principal; it had no title of its own. **The decisions are the register's §11.205, not this text** |
| **Reviewed document** | Session C's `2026-11-26-first-working-journey-principal-decision-brief.md` |
| **Provenance** | conversation only (2026-11-26). Session A excerpted it; the wording is kept close to the original, and headings and tables are condensed |

## 1. The advisory review (excerpt)

**Overall:**
- "A good and useful architecture analysis."
- "Stop the architecture-review cycle on these four questions and move into Principal decision-making and delivery preparation."

**DM-1, attested import, is the correct conceptual model.**
- "The existing membership register represents historical facts. Creating new admissions for those members would potentially falsify their history."
- **Three different business events:**
  - admission, a new membership event;
  - attested recording of an existing membership from organisational evidence;
  - migration of legacy PublicDigit records.

**DM-4, own register versus legacy migration.**
- "An organisation joining PublicDigit may establish its starting ledger using its own existing membership register. That does not authorise migration of an existing PublicDigit organisation's legacy database."
- "This is a boundary that must be preserved in the business decision, implementation contract, tests and architecture guards where appropriate."

**I-6: an existing design, not a new design exercise.**
- **What is wanted:**
  - implement the accepted bootstrap mechanism;
  - complete the Platform founding step;
  - respect the one-bootstrap invariant;
  - bind the account to the canonical person reference;
  - keep identity binding separate from constitutional authority;
  - restrict the pilot risk acceptance to the explicitly named pilot organisation;
  - stay within development and test.
- "The pilot organisation must be explicitly identified before the risk acceptance can be treated as a concrete Principal decision."

**Qualifications:**
- **A. DM-6, the bootstrap circularity.**
  - "The implementation must not silently assume that the founding registrar can exercise `manage-claims` merely because they have a bootstrap claim. The bootstrap establishes identity binding. It does not automatically establish constitutional authority."
  - "The design must establish the exact chain of evidence and authority by which the founding registrar can record the first designation. That is a concrete implementation contract to examine during the implementation plan, not a reason to reopen all of Identity."
- **B. DM-1, the empty newsletter audience.** "The import cannot be considered successful merely because the rows were inserted." The acceptance criteria must establish standing from evidence, including the statutory basis where membership does not expire.
- **C.** DM-2, DM-3 and DM-5 are separate decisions, to be resolved in a focused package before the import is implemented.
- **D. D-346.** The statute basis needs a concrete design. "We should not assume that every organisation has the same statute, nor hardcode the common German association pattern as a universal rule."

**Recommendation (its §5):**
- "I would accept Session C's recommendations for DM-4 and DM-1, and accept I-6 and DM-6 in principle with the safeguards above, but I would explicitly identify the pilot organisation before accepting the I-6 risk."
- Decision recording follows as a separate task; it records only accepted decisions and implies no implementation go.

## 2. The Principal's acceptance (separate)
The Principal (human), in the same conversation, 2026-11-26: **"I accept the recommendations written in the document."**

**Read as:** acceptance of the review's recommendations above. No pilot organisation was named.

**Recorded as:** D-383 … D-386 (register §11.205).

**Traceability:** register §11.205 · Session C's brief · Session A's DM brief · the recording report and its independent verification (2026-11-26).
