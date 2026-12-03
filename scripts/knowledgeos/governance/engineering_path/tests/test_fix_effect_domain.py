"""EKS-122 K-2 S1: the pure fix-effect domain. RED first.

Tests named `test_guard_*` are GUARDS: they already hold against the conservative
stubs (every unknown stays unknown) and must keep holding. All others are RED.
"""
from __future__ import annotations

import itertools

import pytest

from knowledgeos.governance.engineering_path.domain.fix_effect import (
    CarrierPolicy,
    Component,
    ContentEvidence,
    DependencyRole as R,
    Effect as E,
    IdentityRecord,
    IdentityState as I,
    ObservedCheckout,
    Provenance as P,
    Requirement as Q,
    Verdict as V,
    WitnessObservation,
    WitnessOutcome as W,
    classify_witness,
    effect_of,
    provenance_of,
    requirement_for,
    resolve_identities,
    should_run_witnesses,
    verdict,
)

# --- compliance: exhaustive truth table against an independent oracle -------------------

def oracle(i, q, e, p):
    """Written as one defining formula per verdict, NOT as the production if-chain."""
    ok = i is I.OK
    holds = {
        V.COMPLIANT: ok and q is Q.REQUIRED and e is E.IN_EFFECT and p is P.ACCEPTED_IMPLEMENTATION,
        V.VIOLATION: ok and q is Q.REQUIRED and e is E.NOT_IN_EFFECT,
        V.EXCLUDED: ok and q is Q.EXCLUDED,
        V.NO_REQUIREMENT: ok and q is Q.NO_REQUIREMENT,
    }
    holds[V.UNKNOWN] = not any(holds.values())
    chosen = [v for v, h in holds.items() if h]
    assert len(chosen) == 1, f"oracle is not a partition at {(i, q, e, p)}: {chosen}"
    return chosen[0]


ALL = list(itertools.product(I, Q, E, P))


def test_the_table_has_192_combinations():
    # review F4: a requirement is UNKNOWN unless the identity is OK, so Requirement has 4 values
    assert {q.name for q in Q} == {"REQUIRED", "NO_REQUIREMENT", "EXCLUDED", "UNKNOWN"}
    assert len(ALL) == 4 * 4 * 4 * 3 == 192


@pytest.mark.parametrize("i,q,e,p", ALL, ids=lambda x: x.name)
def test_verdict_matches_the_oracle(i, q, e, p):
    assert verdict(i, q, e, p) is oracle(i, q, e, p)


def test_guard_unknown_evidence_never_becomes_compliant():
    for i, q, e, p in ALL:
        if i is not I.OK or e is not E.IN_EFFECT or p is not P.ACCEPTED_IMPLEMENTATION:
            assert verdict(i, q, e, p) is not V.COMPLIANT, (i, q, e, p)


def test_compliant_exactly_when_all_four_conditions_hold():
    compliant = [c for c in ALL if verdict(*c) is V.COMPLIANT]
    assert compliant == [(I.OK, Q.REQUIRED, E.IN_EFFECT, P.ACCEPTED_IMPLEMENTATION)]


def test_violation_needs_valid_identity_requirement_and_not_in_effect():
    for p in P:
        assert verdict(I.OK, Q.REQUIRED, E.NOT_IN_EFFECT, p) is V.VIOLATION
    for i in (I.UNIDENTIFIED, I.CONFLICT, I.DRIFT):
        assert verdict(i, Q.REQUIRED, E.NOT_IN_EFFECT, P.ACCEPTED_IMPLEMENTATION) is V.UNKNOWN


def test_no_requirement_is_never_a_violation():
    for e, p in itertools.product(E, P):
        assert verdict(I.OK, Q.NO_REQUIREMENT, e, p) is V.NO_REQUIREMENT


def test_identity_drift_outranks_exclusion():
    assert verdict(I.DRIFT, Q.EXCLUDED, E.NOT_EVALUATED, P.UNKNOWN_PROVENANCE) is V.UNKNOWN
    assert verdict(I.OK, Q.EXCLUDED, E.NOT_EVALUATED, P.UNKNOWN_PROVENANCE) is V.EXCLUDED


def test_excluded_checkouts_do_not_run_witnesses_but_unresolved_identities_do():
    assert should_run_witnesses(I.OK, Q.EXCLUDED) is False
    assert should_run_witnesses(I.OK, Q.REQUIRED) is True
    assert should_run_witnesses(I.OK, Q.NO_REQUIREMENT) is True
    for i in (I.UNIDENTIFIED, I.CONFLICT, I.DRIFT):
        assert should_run_witnesses(i, Q.EXCLUDED) is True  # exclusion cannot be established


# --- dependency semantics: one witness, stage by stage ------------------------------------

COMPS = (
    Component("fix/a.py", R.REQUIRED_OWNED),
    Component("lib/b.py", R.REQUIRED_DEPENDENCY),
    Component("python3", R.ENVIRONMENT),
    Component("extra/c.py", R.OPTIONAL),
)
HEALTHY = dict(isolation_ok=True, environment_ok=True)


@pytest.mark.parametrize("obs,expected", [
    (WitnessObservation(**HEALTHY, exit_code=0), W.PASS),
    (WitnessObservation(**HEALTHY, exit_code=1), W.FAIL),
    (WitnessObservation(**HEALTHY, absent=frozenset({"fix/a.py"}), exit_code=0), W.ABSENT_REQUIRED),
    (WitnessObservation(**HEALTHY, absent=frozenset({"lib/b.py"})), W.ABSENT_REQUIRED),
    (WitnessObservation(**HEALTHY, load_failed=frozenset({"lib/b.py"}), exit_code=0), W.BROKEN_REQUIRED),
    (WitnessObservation(**HEALTHY, load_failed=frozenset({"fix/a.py"})), W.BROKEN_REQUIRED),
    (WitnessObservation(**HEALTHY, absent=frozenset({"extra/c.py"}), exit_code=0), W.PASS),
    (WitnessObservation(**HEALTHY, load_failed=frozenset({"extra/c.py"}), exit_code=0), W.PASS),
    (WitnessObservation(**HEALTHY, loaded_outside_copy=True, exit_code=0), W.LOADED_OUTSIDE_COPY),
    # review F8: exit 2 is "interrupted or collection error", not a diagnosis of an undeclared dependency
    (WitnessObservation(**HEALTHY, exit_code=2), W.INVALID_RUN),
    (WitnessObservation(**HEALTHY, exit_code=4), W.INVALID_RUN),
    (WitnessObservation(**HEALTHY, exit_code=-9), W.INVALID_RUN),
    (WitnessObservation(**HEALTHY, load_failed=frozenset({"vendor/x.py"}), exit_code=0), W.UNDECLARED_DEPENDENCY),
    (WitnessObservation(**HEALTHY, exit_code=5), W.INVALID_RUN),
    (WitnessObservation(**HEALTHY, exit_code=3), W.INVALID_RUN),
    (WitnessObservation(**HEALTHY, timed_out=True, exit_code=0), W.INVALID_RUN),
    # environment and isolation are judged before anything about the repository
    (WitnessObservation(isolation_ok=True, environment_ok=False, absent=frozenset({"fix/a.py"}), exit_code=1),
     W.ENVIRONMENT_FAILURE),
    (WitnessObservation(**HEALTHY, absent=frozenset({"python3", "fix/a.py"})), W.ENVIRONMENT_FAILURE),
    (WitnessObservation(isolation_ok=False, environment_ok=True, exit_code=1), W.ISOLATION_FAILURE),
    (WitnessObservation(witness_valid=False, **HEALTHY, exit_code=0), W.INVALID_WITNESS),
], ids=lambda x: x.name if isinstance(x, W) else "")
def test_witness_outcome_by_declared_role_not_by_message(obs, expected):
    assert classify_witness(obs, COMPS) is expected


def test_guard_only_an_isolated_healthy_run_can_be_a_behavioural_failure():
    """F9's condition: a counterexample counts only if its own isolation and environment checks passed."""
    negative = {W.FAIL, W.ABSENT_REQUIRED, W.BROKEN_REQUIRED}
    for iso, env in itertools.product((None, False, True), repeat=2):
        if iso is True and env is True:
            continue
        for code in (None, 0, 1, 2, 5):
            for absent in (frozenset(), frozenset({"fix/a.py"})):
                obs = WitnessObservation(isolation_ok=iso, environment_ok=env, absent=absent, exit_code=code)
                assert classify_witness(obs, COMPS) not in negative, obs


def test_guard_unchecked_stages_mean_not_run():
    assert classify_witness(WitnessObservation(exit_code=0), COMPS) is W.NOT_RUN
    assert classify_witness(WitnessObservation(isolation_ok=True, exit_code=0), COMPS) is W.NOT_RUN


# --- effect aggregation over a fix's witnesses ---------------------------------------------

NEGATIVE = (W.FAIL, W.ABSENT_REQUIRED, W.BROKEN_REQUIRED)
NEUTRAL = (W.ENVIRONMENT_FAILURE, W.LOADED_OUTSIDE_COPY, W.UNDECLARED_DEPENDENCY,
           W.INVALID_RUN, W.INVALID_WITNESS, W.NOT_RUN)


def test_all_passing_witnesses_mean_in_effect():
    assert effect_of([W.PASS]) is E.IN_EFFECT
    assert effect_of([W.PASS, W.PASS]) is E.IN_EFFECT


@pytest.mark.parametrize("neg", NEGATIVE, ids=lambda x: x.name)
@pytest.mark.parametrize("other", (W.PASS,) + NEUTRAL, ids=lambda x: x.name)
def test_one_proven_failure_is_enough(neg, other):
    assert effect_of([other, neg]) is E.NOT_IN_EFFECT


@pytest.mark.parametrize("neutral", NEUTRAL, ids=lambda x: x.name)
def test_guard_a_neutral_outcome_blocks_in_effect(neutral):
    assert effect_of([W.PASS, neutral]) is E.UNDETERMINED


def test_guard_no_witness_is_undetermined():
    assert effect_of([]) is E.UNDETERMINED


@pytest.mark.parametrize("neg", NEGATIVE, ids=lambda x: x.name)
def test_guard_an_isolation_failure_voids_the_whole_run(neg):
    assert effect_of([neg, W.ISOLATION_FAILURE]) is E.UNDETERMINED
    assert effect_of([W.PASS, W.ISOLATION_FAILURE]) is E.UNDETERMINED


# --- provenance ----------------------------------------------------------------------------

def ev(path, working, committed, accepted=("a1",)):
    return ContentEvidence(path, working, committed, frozenset(accepted))


def test_clean_accepted_content_is_accepted():
    assert provenance_of([ev("x", "a1", "a1")]) is P.ACCEPTED_IMPLEMENTATION


def test_a_later_accepted_version_is_accepted():  # the EKS-119 -> EKS-120 case
    assert provenance_of([ev("x", "a2", "a2", ("a1", "a2"))]) is P.ACCEPTED_IMPLEMENTATION


def test_any_uncommitted_component_outranks_everything():
    assert provenance_of([ev("x", "a1", "a1"), ev("y", "zz", "a1")]) is P.UNCOMMITTED_IMPLEMENTATION
    assert provenance_of([ev("x", "zz", "a1"), ev("y", "q", "q")]) is P.UNCOMMITTED_IMPLEMENTATION
    assert provenance_of([ev("new", "n1", None)]) is P.UNCOMMITTED_IMPLEMENTATION
    assert provenance_of([ev("gone", None, "a1")]) is P.UNCOMMITTED_IMPLEMENTATION


def test_guard_committed_content_outside_the_accepted_set_is_unknown():
    assert provenance_of([ev("x", "q", "q")]) is P.UNKNOWN_PROVENANCE
    assert provenance_of([ev("x", None, None)]) is P.UNKNOWN_PROVENANCE


def test_guard_no_evidence_is_unknown():
    assert provenance_of([]) is P.UNKNOWN_PROVENANCE


# --- checkout identity --------------------------------------------------------------------

def rec(cid, uuid, gd, wt):
    return IdentityRecord(cid, uuid, gd, wt)


def obs(wt, gd, record=None, problem=None, stale=False, branch="b", head="h"):
    return ObservedCheckout(wt, gd, branch, head, stale, record, problem if record is None else None)


MAIN = obs("/r", "/r/.git", rec("main", "u0", "/r/.git", "/r"))
S5 = obs("/w5", "/r/.git/worktrees/w5", rec("pd-s5", "u5", "/r/.git/worktrees/w5", "/w5"))
POLICY_UUIDS = {"main": "u0", "pd-s5": "u5"}


def states(observed, uuids=POLICY_UUIDS):
    return [(r.state, r.checkout_id) for r in resolve_identities(observed, uuids)]


def test_main_and_a_linked_worktree_resolve_separately():
    assert states([MAIN, S5]) == [(I.OK, "main"), (I.OK, "pd-s5")]


def test_branch_rename_and_detached_head_do_not_matter():
    renamed = obs("/w5", "/r/.git/worktrees/w5", S5.record, branch="other/name")
    detached = obs("/w5", "/r/.git/worktrees/w5", S5.record, branch=None, head="abc")
    assert states([MAIN, renamed]) == [(I.OK, "main"), (I.OK, "pd-s5")]
    assert states([MAIN, detached]) == [(I.OK, "main"), (I.OK, "pd-s5")]


def test_moved_worktree_or_copied_repository_is_drift():
    moved = obs("/elsewhere", "/r/.git/worktrees/w5", S5.record)
    copied = obs("/copy", "/copy/.git", rec("main", "u0", "/r/.git", "/r"))
    assert states([moved])[0] == (I.DRIFT, "pd-s5")
    assert states([copied])[0] == (I.DRIFT, "main")


def test_duplicate_id_or_uuid_is_a_conflict_for_every_checkout_involved():
    twin_id = obs("/w6", "/r/.git/worktrees/w6", rec("pd-s5", "u6", "/r/.git/worktrees/w6", "/w6"))
    assert [s for s, _ in states([MAIN, S5, twin_id])] == [I.OK, I.CONFLICT, I.CONFLICT]
    twin_uuid = obs("/w7", "/r/.git/worktrees/w7", rec("pd-s7", "u5", "/r/.git/worktrees/w7", "/w7"))
    assert [s for s, _ in states([S5, twin_uuid], {**POLICY_UUIDS, "pd-s7": "u5"})] == [I.CONFLICT, I.CONFLICT]


def test_uuid_that_differs_from_the_policy_is_a_conflict():
    assert states([S5], {"pd-s5": "other"})[0] == (I.CONFLICT, "pd-s5")


def test_provisioned_id_unknown_to_the_policy_is_still_a_valid_identity():
    assert states([S5], {})[0] == (I.OK, "pd-s5")


@pytest.mark.parametrize("problem", ["missing", "malformed", "unreadable"])
def test_guard_missing_malformed_or_unreadable_identity_is_unidentified(problem):
    r = resolve_identities([obs("/w", "/r/.git/worktrees/w", None, problem)], POLICY_UUIDS)[0]
    assert r.state is I.UNIDENTIFIED and r.checkout_id is None


def test_unidentified_reports_its_reason_and_stale_worktrees_are_unidentified():
    r = resolve_identities([obs("/w", "/r/.git/worktrees/w", None, "malformed")], POLICY_UUIDS)[0]
    assert r.reason == "malformed"
    stale = resolve_identities([obs("/gone", None, None, "missing", stale=True)], POLICY_UUIDS)[0]
    assert (stale.state, stale.reason) == (I.UNIDENTIFIED, "stale")


# --- carrier policy lookup ----------------------------------------------------------------

POLICY = CarrierPolicy(
    checkouts={"main": "u0", "pd-s5": "u5", "kos": "uk"},
    required={"EKS-113": frozenset({"main", "pd-s5"})},
    excluded={"EKS-113": frozenset({"kos"})},
)


def test_requirement_lookup():
    assert requirement_for(POLICY, "pd-s5", "EKS-113") is Q.REQUIRED
    assert requirement_for(POLICY, "kos", "EKS-113") is Q.EXCLUDED


def test_guard_unlisted_means_no_requirement():
    assert requirement_for(POLICY, "pd-s5", "EKS-999") is Q.NO_REQUIREMENT
    assert requirement_for(POLICY, "unknown", "EKS-113") is Q.NO_REQUIREMENT
