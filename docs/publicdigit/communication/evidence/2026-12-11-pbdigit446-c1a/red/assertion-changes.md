# Assertion changes in `tests/Architecture/CommunicationBoundaryTest.php` (recorded BEFORE the change; plan §7 (3), PR-D)

Base file: `<scratch>/red/CommunicationBoundaryTest.base.php` (= `git show e7eff1cae:tests/Architecture/CommunicationBoundaryTest.php`).
C-0's regex helpers `forbiddenIn()` / `otherContextsIn()` and the `is_dir` folder check are removed (plan §5.4 "Removed"); every
existing assertion is re-pointed at `CommunicationDependencyScan`. Classification: **kept** (same verdict), **remapped** (same
verdict, new rule name / new harness), **inverted** (deliberate tightening, with the reason).

## Harness changes (apply to all rows)
- The scan needs a path because the layer decides the verdict (§7 (3)). Planted cases are scanned unchanged at the virtual path
  `app/Contexts/Communication/Infrastructure/Planted.php` (the most permissive layer: what is flagged there is flagged everywhere).
  The planted snippets declare no namespace, so the scan also reports `rule 0: namespace` for each; the assertion is on the
  specific remapped rule, never on "some violation", so rule 0 cannot satisfy it.
- `Eloquent $table = members (C0R-1)` (`protected $table = 'members';` at top level) is not valid PHP: the scan reports
  `rule 0: unparseable` **and** the table text rule; the assertion is on the table rule.
- Positive ("allowed") sources are scanned with one line `namespace <layer namespace>;` inserted after `<?php`, so that rule 0
  is satisfied and the assertion can stay an exact `[]`; the inserted namespace changes no qualified name in those snippets.

## The 67 planted cases (`planted()` / `test_each_rule_detects_its_planted_case`) — all **remapped**, all still flagged
| line | case | C-0 rule | C-1a rule asserted |
|---|---|---|---|
| 153 | Membership import | a Membership type | rule 3: prohibited: `app\contexts\membership\domain\organisational\member` |
| 154 | Membership FQCN in a string | a Membership type | rule 3: prohibited: `app\contexts\membership\application\organisational\coverageknownat` |
| 155 | legacy Member model | a membership or login-address model | rule 3: prohibited: `app\models\member` |
| 156 | User model (login address) | a membership or login-address model | rule 3: prohibited: `app\models\user` |
| 157 | legacy newsletter model | a legacy newsletter class | rule 3: prohibited: `app\models\organisationnewsletter` |
| 158 | legacy newsletter service | a legacy newsletter class | rule 3: prohibited: `app\services\newsletterservice` |
| 159 | ledger table | a membership ledger table | §5.4: ledger table |
| 160 | members table, query builder | a forbidden table, quoted | §5.4: table, quoted |
| 161 | users table, query builder | a forbidden table, quoted | §5.4: table, quoted |
| 162 | legacy recipients table | a forbidden table, quoted | §5.4: table, quoted |
| 163 | members table, raw SQL | a forbidden table, in SQL | §5.4: table, in SQL |
| 164 | users table, raw SQL join | a forbidden table, in SQL | §5.4: table, in SQL |
| 166 | grouped Membership import (C0R-1) | a grouped or aliased import | rule 3: prohibited: `app\contexts\membership\domain\x` |
| 167 | grouped import of any context (C0R-1) | a grouped or aliased import | rule 4: another context: `app\contexts\organisation\application\published\membersofscopeasat` |
| 168 | namespace alias of the contexts root (C0R-1) | a grouped or aliased import | rule 4: another context: `app\contexts\governance\x` |
| 169 | namespace import of a context (C0R-1) | a grouped or aliased import | rule 4: another context: `app\contexts\organisation` |
| 170 | namespace alias of a context (C0R-1) | a grouped or aliased import | rule 4: another context: `app\contexts\organisation` |
| 172 | another context's Domain (C0R-6) | another context's Domain or Infrastructure | rule 4: another context: `app\contexts\organisation\domain\person\personrecord` |
| 173 | another context's Infrastructure (C0R-6) | another context's Domain or Infrastructure | rule 4: another context: `app\contexts\governance\infrastructure\x` |
| 175 | legacy freeze class (C0R-9) | a legacy newsletter class | rule 3: prohibited: `app\services\legacynewsletterfreeze` |
| 176 | legacy job (C0R-2) | a legacy newsletter class | rule 3: prohibited: `app\jobs\sendnewsletterbatchjob` |
| 177 | legacy dispatch job (C0R-2) | a legacy newsletter class | rule 3: prohibited: `app\jobs\dispatchnewsletterbatchjob` |
| 178 | legacy mailable (C0R-2) | a legacy newsletter class | rule 3: prohibited: `app\mail\organisationnewslettermail` |
| 179 | legacy event (C0R-2) | a legacy newsletter class | rule 3: prohibited: `app\events\newsletter\newsletteremailsent` |
| 180 | legacy listener (C0R-2) | a legacy newsletter class | rule 3: prohibited: `app\listeners\newsletter\updatenewslettercounters` |
| 181 | legacy controller (C0R-2) | a legacy newsletter class | rule 3: prohibited: `app\http\controllers\membership\organisationnewslettercontroller` |
| 182 | legacy unsubscribe controller (C0R-2) | a legacy newsletter class | rule 3: prohibited: `app\http\controllers\newsletterunsubscribecontroller` |
| 183 | legacy exception (C0R-2) | a legacy newsletter class | rule 3: prohibited: `app\exceptions\invalidnewsletterstateexception` |
| 184 | legacy recipient model (C0R-2) | a legacy newsletter class | rule 3: prohibited: `app\models\newsletterrecipient` |
| 186 | ElectionMembership model (C0R-4) | a membership or login-address model | rule 3: prohibited: `app\models\electionmembership` |
| 187 | MembershipFee model (C0R-4) | a membership or login-address model | rule 3: prohibited: `app\models\membershipfee` |
| 188 | MemberImportJob model (C0R-4) | a membership or login-address model | rule 3: prohibited: `app\models\memberimportjob` |
| 189 | CommitteeMemberProjection model (C0R-4) | a membership or login-address model | rule 3: prohibited: `app\models\committeememberprojection` |
| 190 | OrganisationUser model (C0R-4) | a membership or login-address model | rule 3: prohibited: `app\models\organisationuser` |
| 191 | UserOrganisationRole model (C0R-4) | a membership or login-address model | rule 3: prohibited: `app\models\userorganisationrole` |
| 192 | User ::class (C0R-1) | a membership or login-address model | rule 3: prohibited: `app\models\user` |
| 194 | users with an alias (C0R-3) | a forbidden table, quoted | §5.4: table, quoted |
| 195 | schema-qualified users in SQL (C0R-3) | a forbidden table, in SQL | §5.4: table, in SQL |
| 196 | schema-qualified members, quoted (C0R-3) | a forbidden table, quoted | §5.4: table, quoted |
| 197 | Eloquent $table = members (C0R-1) | a forbidden table, quoted | §5.4: table, quoted |
| 198 | Schema::table members (C0R-1) | a forbidden table, quoted | §5.4: table, quoted |
| 199 | election_memberships (C0R-9) | a forbidden table, quoted | §5.4: table, quoted |
| 200 | backtick-quoted users (C0R-9) | a forbidden table, quoted | §5.4: table, quoted |
| 201 | INTO members (C0R-9) | a forbidden table, in SQL | §5.4: table, in SQL |
| 202 | UPDATE users (C0R-9) | a forbidden table, in SQL | §5.4: table, in SQL |
| 203 | TABLE organisation_newsletters (C0R-9) | a forbidden table, in SQL | §5.4: table, in SQL |
| 204 | membership_fees table (C0R-4) | a forbidden table, quoted | §5.4: table, quoted |
| 205 | member_directories table (C0R-4) | a forbidden table, in SQL | §5.4: table, in SQL |
| 206 | organisation_users table (C0R-4) | a forbidden table, quoted | §5.4: table, quoted |
| 207 | user_organisation_roles table (C0R-4) | a forbidden table, quoted | §5.4: table, quoted |
| 208 | committee_member_projection table (C0R-4) | a forbidden table, quoted | §5.4: table, quoted |
| 209 | newsletter_audit_logs table (C0R-4) | a forbidden table, quoted | §5.4: table, quoted |
| 211 | prose that reads like SQL fails closed (C0R-5) | a forbidden table, in SQL | §5.4: table, in SQL |
| 213 | grouped model import (C0bR-1) | a grouped or aliased import | rule 3: prohibited: `app\models\user` |
| 214 | grouped model import, leading slash (C0bR-1) | a grouped or aliased import | rule 3: prohibited: `app\models\user` |
| 215 | aliased models namespace (C0bR-1) | a grouped or aliased import | rule 3: prohibited: `app\models\user` |
| 216 | models namespace import (C0bR-1) | a grouped or aliased import | rule 3: prohibited: `app\models\user` |
| 217 | grouped legacy job import (C0bR-1) | a grouped or aliased import | rule 3: prohibited: `app\jobs\sendnewsletterbatchjob` |
| 218 | grouped legacy service import (C0bR-1) | a grouped or aliased import | rule 3: prohibited: `app\services\newsletterservice` |
| 219 | deeper namespace import (C0bR-1) | a grouped or aliased import | rule 3: prohibited: `app\http\controllers\newsletterunsubscribecontroller` |
| 220 | aliased deeper namespace (C0bR-1) | a grouped or aliased import | rule 5: default deny: `app\http\controllers` |
| 222 | nested grouped import below a context (C0bR-2) | a grouped or aliased import | rule 4: another context: `app\contexts\organisation\domain\person\personrecord` |
| 224 | lower-case Membership (C0bR-3) | a Membership type | rule 3: prohibited: `app\contexts\membership\application\x` |
| 225 | lower-case Domain layer (C0bR-3) | another context's Domain or Infrastructure | rule 4: another context: `app\contexts\organisation\domain\x` |
| 226 | lower-case models (C0bR-3) | a membership or login-address model | rule 3: prohibited: `app\models\user` |
| 227 | lower-case root (C0bR-3) | a Membership type | rule 3: prohibited: `app\contexts\membership\x` |
| 228 | lower-case legacy job (C0bR-3) | a legacy newsletter class | rule 3: prohibited: `app\jobs\sendnewsletterbatchjob` |

## The other assertions
| line | test | assertion | class | C-1a assertion / reason |
|---|---|---|---|---|
| 118–122 | `test_the_communication_context_exists_so_the_guard_is_never_vacuous` | folder exists, ≥ 1 file | kept | unchanged |
| 124–134 | `test_no_communication_file_references_membership_the_login_address_or_the_legacy_newsletter` | tree: `forbiddenIn` = [] per file | remapped | tree: `(new CommunicationDependencyScan(null, CONSUMER_ALLOWLIST))->scanTree()` = [] (every rule) |
| 136–148 | `test_only_communication_infrastructure_imports_another_context` | tree: `otherContextsIn` = [] outside Infrastructure | remapped | tree: no `rule 4` and no `§5.1: layer` violation in `scanTree()` |
| 240 | `test_allowed_sources_are_not_flagged` | `use …Organisation\Application\Published\MembersOfScopeAsAt;` allowed | **inverted** | flagged `rule 4: another context: …membersofscopeasat` at an Infrastructure path: not in `CONSUMER_ALLOWLIST`, not in `published-language.json` (C1P2-4; §2.3 (1)). C-0 allowed it only for Infrastructure-path code (its `otherContextsIn` already reported it elsewhere, line 250) |
| 241 | same | prose "members of the scope" allowed | kept | `[]` |
| 242 | same | own table string allowed | kept | `[]` |
| 250 | `test_the_adapter_only_rule_detects_another_context_and_allows_shared` | `otherContextsIn(use …MembersOfScopeAsAt)` = [Organisation] | remapped | at an Application path: `rule 4: another context: …membersofscopeasat` |
| 251 | same | `new \…\Governance\Application\Organisational\X()` = [Governance] | remapped | at an Application path: `rule 4: another context: app\contexts\governance\application\organisational\x` |
| 252 | same | Shared TenantId + Communication Issue = [] | kept | `[]` at an Application path |
| 254 | same | `use App\Contexts\Organisation;` = [Organisation] | remapped | `rule 4: another context: app\contexts\organisation` |
| 255 | same | string `'App\\Contexts\\Organisation\\Application\\Published\\X'` = [Organisation] | remapped | `rule 4: another context: app\contexts\organisation\application\published\x` |
| 261 | `test_allowed_context_references_are_not_flagged_by_the_layer_or_import_rules` | Shared TenantId allowed | kept | `[]` |
| 262 | same | Communication Issue allowed | kept | `[]` |
| 263 | same | `use …Published\PersonContactQuery;` allowed | **inverted** | `rule 4` (not allowlisted, not published; C1P2-4) — the only violation |
| 264 | same | own tables allowed | kept | `[]` |
| 265 | same | `use …Governance\Application\Organisational\FunctionalAct; FunctionalAct::sendNewsletter('s', $u);` allowed | **inverted** | `rule 4: another context: …functionalact` (not in `published-language.json`; C1P2-4) — the only violation: the act name `sendNewsletter` is still not a legacy-newsletter hit (P6 keeps the non-class string) |
| 266 | same | own columns allowed | kept | `[]` |
| 267 | same | own and Shared groupings/aliases allowed | kept | `[]` |
| 268 | same | `use …MembersOfScopeAsAt; $x = $q->membersOf($t, $u, 1);` allowed | **inverted** | `rule 4` on the import — the only violation (`membersOf` is still not a table) |

Totals: 67 planted remapped; 3 tree/existence (1 kept, 2 remapped); 16 further assertions: 4 inverted (240, 263, 265, 268),
4 remapped (250, 251, 254, 255), 8 kept (241, 242, 252, 261, 262, 264, 266, 267).
