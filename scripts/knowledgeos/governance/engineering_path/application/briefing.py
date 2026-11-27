"""Use case: prepare an Engineering Briefing (EKS-82, S3.1).

Application layer: sequences ports and domain functions, holds no I/O itself.
The context-schema loader and the package loader are injected; the real ones
are in adapters/package_files.py. Every failure ends in a Refusal (fail
closed); nothing here guesses, widens scope or resolves a conflict.
"""
from __future__ import annotations

from typing import Any, Callable, Iterable

from ..domain.briefing import (
    Briefing, MalformedPackage, Package, Refusal, RefusalReason, ScopeRequest, SourceError,
    build_briefing, parse_context_map, parse_package, resolve_scope,
)


def prepare_briefing(request: ScopeRequest,
                     load_contexts: Callable[[], Any],
                     load_packages: Callable[[], Iterable[Any]]) -> Briefing | Refusal:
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
    return build_briefing(request, context, trace, packages[context])
