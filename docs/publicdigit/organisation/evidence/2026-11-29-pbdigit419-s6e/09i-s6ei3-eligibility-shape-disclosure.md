# 09i — S6EI-3: disclosed deviation in the shape of the extracted rule (accepted by D-453 (2))

**Approved shape (plan Rev 2.1 §5.2; D-452 D-S1):** two steps — `holderOf(TenantId, PersonRef)` and `commencedAndFiled(FoundingRegistrar, Day)`.

**Implemented shape:** `FoundingRegistrarEligibility` exposes four step methods — `registrarOf`, `isHolder`, `hasCommenced`, `firstUnfiledDocument` — plus `isEligible` (the query's composition). `FoundingRegistrarRecordingAuthority::check` composes the steps itself with its office check between holder and commencement.

**Why:** the finer steps let GB-1's authority keep its exact order of checks, reasons and reads (pinned by the characterisation tests, evidence 01–02) without a result type that would have added a path outside plan §8.

**Consequence (from the review):** the ORDER of the steps lives in two places (`isEligible` and `check`); a later change to the rule (e.g. a third document) must touch both, and only the characterisation tests and the query tests would catch a divergence.

**Behaviour:** preserved — verified line by line by the independent implementation review (S6EI-3) and by the unchanged characterisation tests. **No code change** (D-453 (2)).
