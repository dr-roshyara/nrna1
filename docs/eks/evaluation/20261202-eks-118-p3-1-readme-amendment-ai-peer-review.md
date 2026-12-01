**P3-1 peer review of commit 001a2da68 (`docs/knowledge/portal/packages/README.md`, v1.0 → v1.1)**

**Disclosure.** This is an AI review. I am the same model family as the author. The conflicted author (the EKS drafting session) launched me. My access was read-only by instruction only. I wrote no files, committed nothing, ran no `session-bootstrap.php`, and claim no role. This review is an AI review, not human approval, and it does not stand in for the ARB / Chief Architect act.

**Scope check**
- [V] The commit changes only `docs/knowledge/portal/packages/README.md`: `version: 1.0` → `1.1` (l.10) and a new section at l.41–70. The rest of the front matter is unchanged. `Knowledge-Constitution.md` and `schema/statuses.yaml` are untouched.
- [V] The new section matches plan Annex C.2 word for word (`docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md` §15).
- [V] `npm run -s knowledge-lint` passes: 37 documents, no errors.

**Criteria (Annex B, P3-1 "What")**
- (a) [V] Met. l.41–55 admit a briefing index as a second package kind in this folder, for the EKS-118 Organisation pilot only (`organisation.yaml`). Further packages need a separate decision.
- (b) [V] Met. l.57–70 say the leading word of `status` is the lifecycle status from `statuses.yaml` (pilot: `draft`, `discovery`, `reviewed`), that the text after the first `;` is an annotation, and that `approved` is not used.
- No new status value: [V] none added. The three pilot words are in `statuses.yaml`.

**Factual claims**
- [V] Command form (l.45): `package.json:31` defines `eks:briefing`, and `adapters/briefing_cli.py:99` has a repeatable `--package` option.
- [V] "knowledge-lint registers its `knowledge_id` only; it does not validate the S2 v1 shape" (l.50). `scripts/knowledge-lint.php` l.369–373 registers YAML package ids and l.564–570 checks `includes` only. The `status` enum check (l.406) covers `.md` files only.
- [V] S2 v1 has no package-level `authority` and no `approval` field (l.53–54). The S2 contract §2.3 element table (`docs/eks/architecture/brainstorming/20261127-2130-eks-s2-pks-assessment-and-knowledge-package-contract-v1.md` l.76–89) has neither, and item authority is "as the source states it" (element 3). Revision 3.1 E-7 says the same.
- [V] l.59: Constitution l.43 says "Every doc has a `status` and moves through a governed state machine."
- [D] l.67–68: the display-only act lets the reviewed index be supplied to the briefing but does not approve its content. This matches revision 3.1 §12, as stated there. I did not check it against the ARB ruling, which does not exist yet.

**Overclaiming:** none found. The text denies package authority (l.53–55) and approval (l.67–68).

**Material defects:** none.

**Minor observations (not blocking; for a later owner edit if wanted)**
1. [I] l.69–70: "Tooling … must read only the leading word" is a written convention that nothing enforces. Lint does not read a YAML package's `status`, and the briefing prints it verbatim (`adapters/briefing_output.py` l.153, l.178). Annex C.3 records this gap, but the README does not. One sentence saying so would stop readers assuming lint enforces it.
2. [I] l.64–66: the quoted string is called "the annotation", but it is the whole `status` value, leading word included. Wording only.
3. [I] l.62 says "leading word" and l.64 says "after the first `;`". The two agree only when the leading word is followed by `;` with no space. Saying "the text before the first `;`" would be exact.
4. [V] l.50 names only knowledge-lint. `scripts/knowledge-graph.php` l.60–67 also registers the id, as a `package` node with no edges. This is consistent with revision 3.1 §16 (iii) and is not a contradiction.
5. [I] l.18 still defines a package only as a "context bundle". The new section qualifies that, but the opening definition is not updated.
6. [I] Sequencing: the README keeps `status: approved` / `authority: authoritative` while v1.1 is committed and its peer review and ARB act are still pending. The plan intends this order (owner commit, then review, then act), but nothing in the README tells a reader that v1.1 is pending. Note too that the front matter has no `reviewed_by`, which lifecycle §3 expects for `approved`. That gap predates this commit, and lint passes. The ARB act is where this should be settled; it is outside P3-1's text criteria.
7. Out of scope of P3-1, nothing further found. Constitution, `statuses.yaml` and `lifecycle.md` are unchanged, and "Available packages" is unchanged as Annex C.1(3) specifies.

VERDICT: ACCEPT
