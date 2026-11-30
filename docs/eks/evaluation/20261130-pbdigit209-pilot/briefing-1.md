# Briefing 1 — legacy production paths named in the plan

Run at: 2026-11-30T15:51:07Z

```bash
npm run eks:briefing -- --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Services/MembershipPaymentService.php --path app/Models/MembershipPayment.php --path app/Listeners/CreateIncomeForMembershipFee.php --task "PBDIGIT-209: membership fee payment cannot be recorded; align MembershipPaymentService, MembershipPayment model and CreateIncomeForMembershipFee listener with the membership_payments table" --format markdown
```

## Output (stdout+stderr)

````

> eks:briefing
> python3 scripts/knowledgeos/governance/engineering_path/eks_path.py briefing --schema docs/knowledge/schema/bounded-contexts.yaml --observations engineering/verification/observations/briefing.jsonl --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Services/MembershipPaymentService.php --path app/Models/MembershipPayment.php --path app/Listeners/CreateIncomeForMembershipFee.php --task PBDIGIT-209: membership fee payment cannot be recorded; align MembershipPaymentService, MembershipPayment model and CreateIncomeForMembershipFee listener with the membership_payments table --format markdown

# Engineering Briefing: REFUSED

- **Briefing ID:** `73c4981a1db74e5bae239b755e77c512`
- **Repository commit:** `e104862c5757c8a2b64844f15dd8c8d46708ebe9`
- **Package sources:** `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`

**Reason:** `UNRESOLVED_PATH`

path 'app/Services/MembershipPaymentService.php' lies under no context's code_path

## Candidates

- `adjudication`: Challenge determination, determination state machine, outcomes.
- `committee`: Committee read models (application layer).
- `contestation`: Challenge submission, admission, routing workflow.
- `election`: Election-wide aggregate, constitution, state machine, ballot security (root app/Domain/Election).
- `elections`: Voting eligibility, voter policies, voter repositories.
- `finance`: Financial domain events (incomplete).
- `geography`: Regional/administrative units, hierarchies, spatial data.
- `global`: Knowledge that applies across the whole platform, owned by no single context.
- `governance`: Authority models, approval workflows, committee hierarchy.
- `identity`: Platform identity: Person (registered people only), Account, login address, authentication, sessions, account lifecycle, PersonRef issuance and resolution, claims, bindings.
- `membership`: Member lifecycle, applications, fees, committee structures.
- `organisation`: The organisation's people and structure: organisation-local person records and profiles; affiliations and capacities (User, Member, Worker, Guest); units; belonging and placement; workspace grants; case grants once recorded locally. Decides no right (K-4); does not own membership truth (D-103).
- `platform`: Organisations as tenants: organisation registry, database locator, platform status and schemaState, service-operation grant records, D-170 pending case-grant records.
- `reference-geography`: The shared official map: official reference units (ReferenceUnitId, minted once, never reused), revisions, approvals; its own stewardship roles. Release [DEF] (D-147).
- `shared`: Cross-context events, value objects, orchestration.
- `trust`: Trust attestation domain events (incomplete).
EXIT CODE: 1
````
