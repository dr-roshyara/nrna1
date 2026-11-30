# Briefing 2 — narrowed to the one planned path under a context code_path (Membership migration)

Run at: 2026-11-30T15:51:18Z

Note: the migration file does not exist yet; it is the planned path.

```bash
npm run eks:briefing -- --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant/2026_12_01_000001_add_currency_reference_income_to_membership_payments_table.php --task "PBDIGIT-209: membership fee payment cannot be recorded; additive migration so membership_payments holds the columns the payment service writes (currency, payment_reference, income_id)" --format markdown
```

## Output (stdout+stderr)

````

> eks:briefing
> python3 scripts/knowledgeos/governance/engineering_path/eks_path.py briefing --schema docs/knowledge/schema/bounded-contexts.yaml --observations engineering/verification/observations/briefing.jsonl --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant/2026_12_01_000001_add_currency_reference_income_to_membership_payments_table.php --task PBDIGIT-209: membership fee payment cannot be recorded; additive migration so membership_payments holds the columns the payment service writes (currency, payment_reference, income_id) --format markdown

# Engineering Briefing: membership

- **Briefing ID:** `0675c0e412d148eab00092dc5e056ef7`
- **Repository commit:** `e104862c5757c8a2b64844f15dd8c8d46708ebe9`
- **Package sources:** `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
- **Package:** `membership-governing-knowledge` (PKG-MEMBERSHIP-GOVERNING-PILOT), status: draft-validation-instance (NOT authoritative), reviewed at `4d165e7d9`

## Notices

- Absent from the extract does not mean inapplicable.
- Being marked critical does not make a decision authoritative; each item's authority is as its source states it.
- An extract is a verbatim selection, not the complete decision; read the source for every critical item.
- Conflicts are surfaced, never resolved; their resolution is not this briefing's.

## Resolution

- app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant/2026_12_01_000001_add_currency_reference_income_to_membership_payments_table.php -> membership (code_path app/Contexts/Membership)

## Critical items (16)

### D-25 (authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:491` at `4d165e7d9`

> B-4: the Principal approves Change Requests to the ratified Membership architecture; the Principal Reviewer is advisory.

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §9 status line (record line 473): 'PROPOSED discovery evidence, like the rest of this record. Working decisions only; none is ratified, none changes a ratified or frozen record, and none authorises implementation.'; Capacity / date provenance label: 'as reported' (a decision that reached the recorder only through a pasted analysis, then endorsed by 'I accept the recommendation'; defined at record line 473; line 25 adds 'The Principal may correct any (as reported) item'). The legend's [D] is not used in this row. Unresolved (conflict K-1); D-106 (record line 851) states 'Working decisions D-1 … D-30 … remain provisional'; this item's authority is provisional by the record's own words, and its criticality depends on K-1

### D-75 (ownership rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:670` at `4d165e7d9`

> a different opaque `PersonRef` per organisation, resolvable only by Identity
> Person ≠ Account, no linking or takeover by matching email or name
> membership end, access removal, suspension and deletion are separate acts

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1); the row begins 'ARB.', the exception named in the §11 status line ('except where marked ARB': rulings by the Principal as human ARB Chief); its act is cited in the row (`2026-11-09-identity-xd3-arb-act.md`, present at 4d165e7d9); D-94 (record line 794) states that the earlier ARB acts 'including D-67, D-72 to D-75, D-77' 'stand as recorded'

### D-101 (ownership rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:831` at `4d165e7d9`

> Settles address ownership (previously a recommendation in the Geography baseline §2a and §C.2): the organisation-local person profile, within Organisation.
> Membership does not own it (staff and guests have addresses, V-54).

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-103 (invariant)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:843` at `4d165e7d9`

> The affiliation capacity "Member" reflects Membership's facts; it never establishes membership.
> Whether, and since when, a person is a member is stated only by Membership (RAT), which Organisation consumes through the ratified CR-01 contract (C1 `MembershipCoverageResolved`, C2 `CoverageKnownAt`; D-73, D-77).

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'via paste, accepted' (the Principal accepted a pasted review that recommended the option; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-111 (ownership rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:866` at `4d165e7d9`

> Each Organisation's business data belongs to that organisation: its people records and profiles, affiliations and voter-related relationships, workspace-access decisions, its membership records, its election records and its finance records and transactions.
> No other organisation sees them, and PublicDigit does not become their owner by providing the login.

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'via paste, accepted' (the Principal accepted a pasted review that recommended the option; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1); its Capacity / date column calls it an 'accepted working architecture direction (WD)'

### D-143 (invariant (ubiquitous language))

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:966` at `4d165e7d9`

> "ElectionMembership" (ratified, act §11) means an entry in one election's electorate, not Membership; new texts say "electorate entry", with ElectionMembership as its synonym.

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1); its subsection status (record line 960) labels D-141 … D-143 'Working directions (WD), not ratified.'

### D-160 (scope rule (with a prohibition clause))

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1068` at `4d165e7d9`

> Release 1 (D-146, D-147) serves only organisations whose authoritative membership store is the ratified membership ledger (D-6 / R10, gate C-1).
> New organisations start on the ledger from joining (no data migration); existing organisations join release 1 after their cutover (gate C-1 … C-10).
> No interim adapter over the legacy store.

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-162 (design acceptance with a build-order condition (prohibition on starting otherwise))

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1082` at `4d165e7d9`

> Condition: when implementation is separately approved, it starts with the ledger-clock concurrency proof tests (A1–A3); if they fail, the design returns to the Principal.
> No implementation authorised by this act.

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-164 (invariant (architectural principle))

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1102` at `4d165e7d9`

> Binding architectural principle (ARB act, D-94): one central platform database plus one separate database per organisation.
> Each organisation's own database holds all of its business data: people records and profiles, affiliations and capacities, workspace-access decisions, units and belonging, membership, governance, forums, newsletters, elections, finance, its outbox/inbox and audit.
> The central association never establishes membership, voter status, office, access or authority.

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1); its principle is labelled '(ARB act, D-94)' in the row, the exception named in the §11 status line ('except where marked ARB'); D-94 (record line 794) is the ARB-authority decision

### D-177 (design acceptance with a build-order condition (R-a: prohibition on starting otherwise))

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1172` at `4d165e7d9`

> Build gated: implementation starts with the ledger-clock and group-transaction proof tests (as D-162).
> No implementation authorised by this act.

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-210 (design acceptance with build gates (R-a: prohibition on starting otherwise))

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1433` at `4d165e7d9`

> (3) Build gates: MI-1 … MI-14 and A1 … A3 (not executed).
> (6) No implementation is authorised; implementation needs an EP-01-approved plan.
> Communication and Deliberation never read Membership: they receive standing through Organisation (CR-02 :37).
> (quoted from `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md:77` at `99dad696b`)

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-219 (invariant (enforcement of D-160))

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1510` at `4d165e7d9`

> In release 1, every organisation served through the Platform registry uses the Membership ledger.
> "Its authoritative store is the ledger" (D-160, gate C-1) is derived from registry service; no separate flag is stored.
> if the rule cannot be established, Membership fails closed (`SOURCE_NOT_LEDGER`).

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-284 (authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1856` at `4d165e7d9`

> The owner/admin role remains only legacy screen access (D-104), never Governance authority (D-167).

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-289 (context fact with a boundary (R-a: prohibition, the production-migration lock))

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1897` at `4d165e7d9`

> Membership is in the development phase: no Membership functionality is in production.
> Boundaries: D-288 stands. The baseline stays unsigned and production migrations stay locked.

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-331 (freeze)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2129` at `4d165e7d9`

> X-8 (option A): NEW FEATURE development is frozen in the legacy Membership, Fee and Newsletter screens.
> Not allowed without a new Principal decision: new business features in legacy screens; expanding legacy workflows; re-implementing new-model domain capabilities in legacy code.
> Not implied: no deletion of legacy code, no data migration, no disabling of screens, no change of production behaviour, no retirement date.

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'direct' (the Principal typed the answer; defined at record line 578). The legend's [D] is not used in this row. Unresolved (conflict K-1)

### D-413 (invariant)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2531` at `4d165e7d9`

> (DB-2, option A; D-392 (2)) Within one organisation, a member number belongs to at most one Organisation person record, for all time: it is never reused as identity.
> Unchanged: the member number is still never an identity, a `PersonRef`, a membership id, a matching key or merge authority (D-392).

Authority: as the source states it: the record header (line 3) reads 'PROPOSED discovery evidence. Not accepted, not ratified.'; the row's §11 status line (record line 578): 'PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'; Capacity / date provenance label: 'Principal, 2026-11-27: DB-2 option A' (no provenance label). The legend's [D] is not used in this row. Unresolved (conflict K-1)

## By reference (0)

- (none)

## Conflicts (1)

- K-1: UNRESOLVED; a separate Principal decision The source does not state its authority uniformly: its header and section status lines call every row a working decision, not ratified (except ARB), while the rows record the Principal's answers with provenance labels. The package surfaces this; it neither treats the record as uniformly authoritative nor as uniformly non-authoritative, and selection for critical delivery changes no item's authority.

## Gaps (6)

- G-1: Membership has one knowledge card (README, draft, provisional, unchanged since 2026-06-27); decisions are not cards.
- G-2: The decision record has no structured status or supersession; status and superseded_by cannot be stated as data, and the currency of dated facts (e.g. D-289) is not recorded.
- G-4: Conflict detection between decisions is not modelled; the conflicts list holds only what was found by inspection.
- G-5: Legacy Membership code (App\Models\Member, legacy screens and routes) lies outside code_path app/Contexts/Membership; the path-to-context mapping does not cover it.
- G-6: Execution status of the build gates set by D-162, D-177 and D-210 (proof tests A1–A3, MI-1 … MI-14) is not recorded as data; D-210 records them as '(not executed)' on 2026-11-12. Context: D-219 (0) (Membership slice 1 accepted) and D-287 (record line 1877, Membership S2 accepted with conditions) show implementation went ahead after the gates were set; whether the gates were executed is NOT RECORDED IN THE DECISION RECORD. Elsewhere: the S2 plan declares 'MI-13 and A1–A3 (done in slice 1)' and maps MI-1 … MI-4 and MI-10 to S2 steps, with MI-5 … MI-14 partly pending (S4–S6) [SOURCE-DECLARED, docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md:93]; tests/Feature/Contexts/Membership/Organisational/PostgresLedgerClockCloserTest.php:26 cites the LC-6 and A1/A2 proofs [VERIFIED as a citation only]. Documentary completion is not verified execution, and neither is operational or effective. The remaining gates (incl. LC-1 … LC-6) are unverified.
- G-7: The decision list is the EKS-73 card's selection plus D-413, not an exhaustive scan of the record for Membership; the package's completeness for Membership is not tested. Known instance: D-383 (record line 2382) qualifies how D-160 reads (residual R-5).

**Residuals:** residuals R-1 … R-9 are listed in the narrative; the list is non-exhaustive
EXIT CODE: 0
````
