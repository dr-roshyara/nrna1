"""Use case: prepare an Engineering Briefing (EKS-82, S3.1).

Application layer: sequences ports and domain functions, holds no I/O itself.
The context-schema loader and the package loader are injected; the real ones
are in adapters/package_files.py. Every failure ends in a Refusal (fail
closed); nothing here guesses, widens scope or resolves a conflict.
"""
from __future__ import annotations

from typing import Any, Callable, Iterable

from ..domain.briefing import (
    Briefing, ClauseCheck, ExtractStatus, MalformedPackage, Package, Refusal, RefusalReason, ScopeRequest,
    SourceError, SourceLines, build_briefing, check_clause, clause_provenance, parse_context_map, parse_package,
    resolve_scope,
)


def verify_extracts(package: Package, source_lines: SourceLines) -> tuple[ClauseCheck, ...]:
    """EKS-110: check every critical clause against the line it cites, at the commit it
    cites, in package order. Checks THAT the text is quoted exactly, never what it means.
    VerificationUnavailable from the port propagates: the check never silently skips."""
    checks = []
    for item in package.items:
        if not item.critical:
            continue
        for n, clause in enumerate(item.extract, start=1):
            prov = clause_provenance(item, clause)
            status = check_clause(clause.text, source_lines(prov.file, prov.commit, prov.line))
            checks.append(ClauseCheck(item.id, n, prov, status))
    return tuple(checks)


def _failed_checks_refusal(checks: tuple[ClauseCheck, ...], request: ScopeRequest) -> Refusal | None:
    def named(c: ClauseCheck) -> str:
        return f"{c.item_id} clause {c.index} ({c.provenance.file}:{c.provenance.line} at {c.provenance.commit})"
    unavailable = [named(c) for c in checks if c.status is ExtractStatus.SOURCE_UNAVAILABLE]
    if unavailable:   # a cited source that does not exist is invalid source content (EKS-83 convention)
        return Refusal(RefusalReason.SOURCE_UNAVAILABLE,
                       "cited source line not found at its commit: " + "; ".join(unavailable), (), request)
    mismatched = [named(c) for c in checks if c.status is ExtractStatus.MISMATCH]
    if mismatched:
        return Refusal(RefusalReason.EXTRACT_NOT_VERBATIM,
                       "extract text is not verbatim at the cited source line: " + "; ".join(mismatched), (),
                       request)
    return None


def prepare_briefing(request: ScopeRequest,
                     load_contexts: Callable[[], Any],
                     load_packages: Callable[[], Iterable[Any]],
                     *, source_lines: SourceLines) -> Briefing | Refusal:
    """`source_lines` is required (EKS-110): no briefing is issued with an unverified quote."""
    try:
        context_map = parse_context_map(load_contexts())
        raw_packages = list(load_packages())
    except SourceError as exc:
        return Refusal(RefusalReason.SOURCE_UNAVAILABLE, str(exc), (), request)

    packages: dict[str, Package] = {}
    for raw in raw_packages:
        try:
            package = parse_package(raw)
        except MalformedPackage as exc:
            return Refusal(RefusalReason.MALFORMED_PACKAGE, str(exc), (), request)
        if package.context not in context_map:
            return Refusal(RefusalReason.MALFORMED_PACKAGE,
                           f"package {package.package!r} names unknown context {package.context!r}", (), request)
        if package.context in packages:
            return Refusal(RefusalReason.MALFORMED_PACKAGE,
                           f"two packages claim context {package.context!r}", (package.context,), request)
        packages[package.context] = package

    resolved = resolve_scope(request, context_map, packages)
    if isinstance(resolved, Refusal):
        return resolved
    context, trace = resolved
    refusal = _failed_checks_refusal(verify_extracts(packages[context], source_lines), request)
    if refusal is not None:
        return refusal
    return build_briefing(request, context, trace, packages[context])
